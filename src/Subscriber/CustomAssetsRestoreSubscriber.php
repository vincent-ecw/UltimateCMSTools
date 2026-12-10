<?php declare(strict_types=1);

namespace VincentBourgonje\UltimateCmsTools\Subscriber;

use Psr\Log\LoggerInterface;
use Shopware\Core\Framework\Plugin\Event\PluginPostActivateEvent;
use Shopware\Core\Framework\Plugin\Event\PluginPostUpdateEvent;
use Shopware\Core\Framework\Update\Event\UpdatePostFinishEvent;
use Shopware\Storefront\Event\ThemeCompilerConcatenatedStylesEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use VincentBourgonje\UltimateCmsTools\Core\CustomAssetsRestorer;

/**
 * Restores missing Custom CSS + JS files after events that typically follow a deployment or update:
 * every theme compile (theme:compile, theme changes, plugin lifecycle), plugin updates/activations
 * and Shopware updates.
 */
final class CustomAssetsRestoreSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly CustomAssetsRestorer $restorer,
        private readonly LoggerInterface $logger,
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [
            ThemeCompilerConcatenatedStylesEvent::class => 'restore',
            PluginPostUpdateEvent::class => 'restore',
            PluginPostActivateEvent::class => 'restore',
            UpdatePostFinishEvent::class => 'restore',
        ];
    }

    public function restore(): void
    {
        try {
            $this->restorer->restoreAll();
        } catch (\Throwable $e) {
            // Never let asset restoration break a theme compile, plugin update or Shopware update.
            $this->logger->error('Ultimate CMS Tools could not restore Custom CSS + JS assets.', ['exception' => $e]);
        }
    }
}
