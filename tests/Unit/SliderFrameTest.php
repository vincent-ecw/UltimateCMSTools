<?php declare(strict_types=1);

namespace VincentBourgonje\UltimateCmsTools\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Shopware\Core\Content\Media\MediaEntity;
use VincentBourgonje\UltimateCmsTools\Core\SliderFrame;

require_once __DIR__ . '/../../src/Core/SliderFrame.php';

final class SliderFrameTest extends TestCase
{
    private function media(int $width, int $height): MediaEntity
    {
        $media = new MediaEntity();
        $media->setMetaData(['width' => $width, 'height' => $height]);
        return $media;
    }

    public function testBreakpointsFollowThePictureFallbacks(): void
    {
        $frame = new SliderFrame();
        // desktop + tablet + mobile
        self::assertSame(['sm' => 0.5, 'md' => 1.0, 'lg' => 2.0], $frame->ratios([[
            'mediaDesktop' => $this->media(2000, 1000), 'mediaTablet' => $this->media(1000, 1000), 'mediaMobile' => $this->media(500, 1000),
        ]]));
        // desktop only: the same image everywhere
        self::assertSame(['sm' => 2.0, 'md' => 2.0, 'lg' => 2.0], $frame->ratios([['mediaDesktop' => $this->media(2000, 1000)]]));
        // tablet only fills desktop as well
        self::assertSame(['sm' => 0.75, 'md' => 0.75, 'lg' => 0.75], $frame->ratios([['mediaTablet' => $this->media(750, 1000)]]));
        // only the first slide counts
        self::assertSame(['sm' => 3.0, 'md' => 3.0, 'lg' => 3.0], $frame->ratios([['mediaDesktop' => $this->media(3000, 1000)], ['mediaDesktop' => $this->media(1, 1)]]));
    }

    public function testUnusableInputGivesNoFrame(): void
    {
        $frame = new SliderFrame();
        foreach ([null, [], 'x', [[]], [['mediaDesktop' => new MediaEntity()]], [['mediaDesktop' => $this->media(0, 100)]], [['mediaDesktop' => '/image.jpg']]] as $items) {
            self::assertNull($frame->ratios($items));
            self::assertSame('', $frame->style($items));
        }
    }

    public function testStyleIsCleanAndClamped(): void
    {
        $frame = new SliderFrame();
        self::assertSame(
            '--uct-slider-ratio-sm: 10; --uct-slider-ratio-md: 0.3333; --uct-slider-ratio-lg: 10;',
            $frame->style([['mediaDesktop' => $this->media(50000, 10), 'mediaTablet' => $this->media(1000, 3000)]])
        );
    }
}
