<?php declare(strict_types=1);

namespace VincentBourgonje\UltimateCmsTools\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;
use VincentBourgonje\UltimateCmsTools\Core\ImageDisplay;
use VincentBourgonje\UltimateCmsTools\Core\MediaImageSourceBuilder;

final class MediaImageExtension extends AbstractExtension
{
    public function __construct(
        private readonly MediaImageSourceBuilder $sources,
        private readonly ImageDisplay $imageDisplay,
    ) {
    }

    public function getFilters(): array
    {
        return [
            new TwigFilter('uct_image_candidates', $this->sources->build(...)),
            new TwigFilter('uct_media_ratio', $this->imageDisplay->mediaRatio(...)),
        ];
    }

    public function getFunctions(): array
    {
        return [new TwigFunction('uct_image_display', $this->imageDisplay->resolve(...))];
    }
}
