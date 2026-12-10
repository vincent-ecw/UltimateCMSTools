<?php declare(strict_types=1);

namespace VincentBourgonje\UltimateCmsTools\Core;

use League\Flysystem\FilesystemOperator;
use Psr\Log\LoggerInterface;
use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;
use Shopware\Core\System\SystemConfig\SystemConfigEntity;
use Symfony\Contracts\Cache\CacheInterface;

/**
 * Recreates published Custom CSS + JS files from the code stored in the system configuration.
 *
 * The storefront only references the content-hashed files. When they disappear (for example
 * when a deployment replaces the public directory), they are written again without a theme compile.
 */
final class CustomAssetsRestorer
{
    private const DIRECTORY = 'uct-custom-assets/';

    public function __construct(
        private readonly EntityRepository $configRepository,
        private readonly FilesystemOperator $filesystem,
        private readonly CacheInterface $cache,
        private readonly LoggerInterface $logger,
    ) {}

    /**
     * Restores every missing file of every sales channel. Returns the number of files written.
     */
    public function restoreAll(): int
    {
        $criteria = (new Criteria())->addFilter(new EqualsFilter('configurationKey', CustomAssetsService::KEY));
        $restored = 0;
        foreach ($this->configRepository->search($criteria, Context::createCLIContext())->getEntities() as $config) {
            if ($config instanceof SystemConfigEntity && is_array($config->getConfigurationValue())) {
                $restored += $this->restore($config->getConfigurationValue());
            }
        }

        return $restored;
    }

    /**
     * Storefront safeguard: checks each file once per cache lifetime and never breaks rendering.
     *
     * @param mixed $value the stored `UltimateCmsTools.customAssets` configuration value
     */
    public function ensure(mixed $value): void
    {
        if (!is_array($value)) {
            return;
        }
        foreach (self::assets($value) as $path => $code) {
            try {
                $this->cache->get('uct-custom-asset-' . hash('sha256', $path), function () use ($path, $code): bool {
                    $this->restoreFile($path, $code);

                    return true;
                });
            } catch (\Throwable $e) {
                $this->logger->warning('Ultimate CMS Tools could not restore a Custom CSS + JS asset.', [
                    'path' => $path,
                    'exception' => $e,
                ]);
            }
        }
    }

    /**
     * @param array<mixed> $value
     */
    public function restore(array $value): int
    {
        $restored = 0;
        foreach (self::assets($value) as $path => $code) {
            $restored += $this->restoreFile($path, $code) ? 1 : 0;
        }

        return $restored;
    }

    /**
     * Only paths that the publisher could have produced for the stored code are accepted.
     *
     * @param array<mixed> $value
     *
     * @return array<string, string> path => code
     */
    private static function assets(array $value): array
    {
        $assets = [];
        foreach (['css', 'js'] as $extension) {
            $path = $value[$extension . 'Path'] ?? null;
            $code = $value[$extension] ?? null;
            if (!is_string($path) || !is_string($code) || trim($code) === '') {
                continue;
            }
            $pattern = '#^' . preg_quote(self::DIRECTORY, '#') . '[0-9a-f]{32}/'
                . hash('sha256', $code) . '\.' . $extension . '$#';
            if (preg_match($pattern, $path) === 1) {
                $assets[$path] = $code;
            }
        }

        return $assets;
    }

    private function restoreFile(string $path, string $code): bool
    {
        if ($this->filesystem->fileExists($path)) {
            return false;
        }
        $this->filesystem->write($path, $code);
        $this->logger->info('Ultimate CMS Tools restored a missing Custom CSS + JS asset.', ['path' => $path]);

        return true;
    }
}
