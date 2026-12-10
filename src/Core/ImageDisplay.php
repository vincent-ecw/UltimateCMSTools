<?php declare(strict_types=1);

namespace VincentBourgonje\UltimateCmsTools\Core;

use Shopware\Core\Content\Media\MediaEntity;

/**
 * Validated image display settings (fit, focal position, frame ratio) for CMS elements.
 *
 * Values are only emitted as CSS custom properties consumed by the element stylesheets.
 * 'default' (or any unknown value) emits nothing, so each element keeps its own theme default.
 */
final class ImageDisplay
{
    public const DEFAULT = 'default';
    public const RATIO_ORIGINAL = 'original';

    /** object-fit values; 'fill' is presented as "Stretch". */
    private const FITS = ['cover', 'contain', 'scale-down', 'fill'];

    /** Stored value => CSS position (x y). */
    private const POSITIONS = [
        'center' => 'center center',
        'top' => 'center top',
        'bottom' => 'center bottom',
        'left' => 'left center',
        'right' => 'right center',
        'top-left' => 'left top',
        'top-right' => 'right top',
        'bottom-left' => 'left bottom',
        'bottom-right' => 'right bottom',
    ];

    /** Stored value => CSS aspect-ratio of the image frame. */
    private const RATIOS = [
        '1-1' => '1 / 1',
        '4-3' => '4 / 3',
        '3-4' => '3 / 4',
        '3-2' => '3 / 2',
        '2-3' => '2 / 3',
        '16-9' => '16 / 9',
        '21-9' => '21 / 9',
    ];

    /** CSS backgrounds have no scale-down or fill keyword. */
    private const BACKGROUND_SIZES = [
        'cover' => 'cover',
        'contain' => 'contain',
        'scale-down' => 'contain',
        'fill' => '100% 100%',
    ];

    /**
     * @return array{fit: string, position: string, ratio: string, sourceFit: string, style: string, backgroundSize: string, backgroundPosition: string}
     */
    public function resolve(mixed $fit = null, mixed $position = null, mixed $ratio = null): array
    {
        $fit = \is_string($fit) && \in_array($fit, self::FITS, true) ? $fit : self::DEFAULT;
        $position = \is_string($position) && isset(self::POSITIONS[$position]) ? $position : self::DEFAULT;
        $ratio = \is_string($ratio) && (isset(self::RATIOS[$ratio]) || $ratio === self::RATIO_ORIGINAL) ? $ratio : self::DEFAULT;

        $style = '';
        if ($fit !== self::DEFAULT) {
            $style .= '--uct-image-fit: ' . $fit . '; --uct-image-bg-size: ' . self::BACKGROUND_SIZES[$fit] . '; ';
        }
        if ($position !== self::DEFAULT) {
            $style .= '--uct-image-position: ' . self::POSITIONS[$position] . '; ';
        }
        if (isset(self::RATIOS[$ratio])) {
            $style .= '--uct-image-ratio: ' . self::RATIOS[$ratio] . '; ';
        }

        return [
            'fit' => $fit,
            'position' => $position,
            'ratio' => $ratio,
            // A frame with the image's own ratio shows the full image, like contain.
            'sourceFit' => $ratio === self::RATIO_ORIGINAL ? 'contain' : $fit,
            'style' => trim($style),
            'backgroundSize' => self::BACKGROUND_SIZES[$fit] ?? 'cover',
            'backgroundPosition' => self::POSITIONS[$position] ?? 'center center',
        ];
    }

    /** Frame ratio for the 'original' option, from the media's own dimensions. Empty when unknown. */
    public function mediaRatio(?MediaEntity $media): string
    {
        $metadata = $media?->getMetaData() ?? [];
        $width = (int) ($metadata['width'] ?? 0);
        $height = (int) ($metadata['height'] ?? 0);

        return $width > 0 && $height > 0 ? $width . ' / ' . $height : '';
    }
}
