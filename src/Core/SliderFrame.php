<?php declare(strict_types=1);

namespace VincentBourgonje\UltimateCmsTools\Core;

use Shopware\Core\Content\Media\MediaEntity;

/**
 * Shape (width / height) of a Common Slider per breakpoint, taken from its first slide.
 *
 * Mirrors the <picture> element of the slider: from 992px the desktop image (or the
 * tablet image, or the fallback), from 768px the tablet image (or the fallback), below
 * that the fallback image (mobile, else desktop, else tablet). Used to give the slider
 * a steady frame and to size grid columns so sliders side by side are equally tall.
 */
final class SliderFrame
{
    public const BREAKPOINTS = ['sm', 'md', 'lg'];

    private const MIN_RATIO = 0.1;
    private const MAX_RATIO = 10.0;

    /**
     * @param mixed $items the resolved sliderItems (media entities under mediaDesktop/mediaTablet/mediaMobile)
     *
     * @return array{sm: float, md: float, lg: float}|null null when the first slide has no usable image size
     */
    public function ratios(mixed $items): ?array
    {
        if (!\is_iterable($items)) {
            return null;
        }
        $first = null;
        foreach ($items as $item) {
            $first = $item;
            break;
        }
        if (!\is_array($first)) {
            return null;
        }

        $desktop = $this->media($first['mediaDesktop'] ?? null);
        $tablet = $this->media($first['mediaTablet'] ?? null);
        $mobile = $this->media($first['mediaMobile'] ?? null);
        $fallback = $mobile ?? $desktop ?? $tablet;

        $ratios = [
            'sm' => $this->ratio($fallback),
            'md' => $this->ratio($tablet ?? $fallback),
            'lg' => $this->ratio($desktop ?? $tablet ?? $fallback),
        ];

        return \in_array(null, $ratios, true) ? null : $ratios;
    }

    /**
     * CSS custom properties for the slider frame, e.g. "--uct-slider-ratio-sm: 0.8; ...".
     */
    public function style(mixed $items): string
    {
        $ratios = $this->ratios($items);
        if ($ratios === null) {
            return '';
        }

        $style = '';
        foreach ($ratios as $breakpoint => $ratio) {
            $style .= '--uct-slider-ratio-' . $breakpoint . ': ' . self::format($ratio) . '; ';
        }

        return trim($style);
    }

    public static function format(float $ratio): string
    {
        return rtrim(rtrim(number_format($ratio, 4, '.', ''), '0'), '.');
    }

    private function media(mixed $media): ?MediaEntity
    {
        return $media instanceof MediaEntity ? $media : null;
    }

    private function ratio(?MediaEntity $media): ?float
    {
        $meta = $media?->getMetaData() ?? [];
        $width = (int) ($meta['width'] ?? 0);
        $height = (int) ($meta['height'] ?? 0);
        if ($width <= 0 || $height <= 0) {
            return null;
        }

        return max(self::MIN_RATIO, min(self::MAX_RATIO, $width / $height));
    }
}
