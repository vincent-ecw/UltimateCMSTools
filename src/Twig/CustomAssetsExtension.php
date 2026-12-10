<?php declare(strict_types=1);

namespace VincentBourgonje\UltimateCmsTools\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;
use VincentBourgonje\UltimateCmsTools\Core\CustomAssetsRestorer;

final class CustomAssetsExtension extends AbstractExtension
{
    public function __construct(private readonly CustomAssetsRestorer $restorer) {}

    public function getFunctions(): array
    {
        return [new TwigFunction('uct_custom_assets', $this->customAssets(...))];
    }

    /**
     * Returns the stored configuration after making sure its files exist.
     */
    public function customAssets(mixed $value): mixed
    {
        $this->restorer->ensure($value);

        return $value;
    }
}
