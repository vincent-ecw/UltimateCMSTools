<?php declare(strict_types=1);

namespace VincentBourgonje\UltimateCmsTools\Tests\Unit;

use League\Flysystem\FilesystemOperator;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\Uuid\Uuid;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use VincentBourgonje\UltimateCmsTools\Core\CustomAssetsRestorer;

require_once __DIR__ . '/../../src/Core/CustomAssetsService.php';
require_once __DIR__ . '/../../src/Core/CustomAssetsRestorer.php';

final class CustomAssetsRestorerTest extends TestCase
{
    public function testRewritesOnlyMissingFilesFromStoredCode(): void
    {
        $css = '.test { color: red; }';
        $js = 'console.log(1);';
        $cssPath = $this->path($css, 'css');
        $jsPath = $this->path($js, 'js');
        $filesystem = $this->createMock(FilesystemOperator::class);
        $filesystem->method('fileExists')->willReturnMap([[$cssPath, false], [$jsPath, true]]);
        $filesystem->expects(self::once())->method('write')->with($cssPath, $css);

        $restored = $this->restorer($filesystem)->restore(['css' => $css, 'js' => $js, 'cssPath' => $cssPath, 'jsPath' => $jsPath]);

        self::assertSame(1, $restored);
    }

    public function testIgnoresPathsThatDoNotMatchTheStoredCode(): void
    {
        $filesystem = $this->createMock(FilesystemOperator::class);
        $filesystem->expects(self::never())->method('write');
        $restorer = $this->restorer($filesystem);

        self::assertSame(0, $restorer->restore(['css' => 'a{}', 'cssPath' => '../../index.php']));
        self::assertSame(0, $restorer->restore(['css' => 'a{}', 'cssPath' => $this->path('b{}', 'css')]));
        self::assertSame(0, $restorer->restore(['js' => 'x()', 'jsPath' => $this->path('x()', 'css')]));
    }

    public function testStorefrontCheckIsCachedAndNeverThrows(): void
    {
        $css = '.cached {}';
        $value = ['css' => $css, 'cssPath' => $this->path($css, 'css')];
        $filesystem = $this->createMock(FilesystemOperator::class);
        $filesystem->expects(self::once())->method('fileExists')->willThrowException(new \RuntimeException('Storage down'));
        $restorer = $this->restorer($filesystem);

        $restorer->ensure($value);
        $restorer->ensure(null);

        $filesystem = $this->createMock(FilesystemOperator::class);
        $filesystem->expects(self::once())->method('fileExists')->willReturn(true);
        $restorer = $this->restorer($filesystem);
        $restorer->ensure($value);
        $restorer->ensure($value);
    }

    private function restorer(FilesystemOperator $filesystem): CustomAssetsRestorer
    {
        return new CustomAssetsRestorer($this->createMock(EntityRepository::class), $filesystem, new ArrayAdapter(), new NullLogger());
    }

    private function path(string $code, string $extension): string
    {
        return 'uct-custom-assets/' . Uuid::randomHex() . '/' . hash('sha256', $code) . '.' . $extension;
    }
}
