<?php declare(strict_types=1);

namespace VincentBourgonje\UltimateCmsTools\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Shopware\Core\Content\Media\MediaEntity;
use VincentBourgonje\UltimateCmsTools\Core\ImageDisplay;

require_once __DIR__ . '/../../src/Core/ImageDisplay.php';

final class ImageDisplayTest extends TestCase
{
    public function testDefaultsEmitNothingSoExistingPagesKeepTheirThemeLook(): void
    {
        foreach ([[null, null, null], ['default', 'default', 'default'], ['', '', '']] as $input) {
            $display = (new ImageDisplay())->resolve(...$input);
            self::assertSame('', $display['style']);
            self::assertSame('default', $display['fit']);
            self::assertSame('cover', $display['backgroundSize']);
            self::assertSame('center center', $display['backgroundPosition']);
        }
    }

    public function testValidSettingsBecomeCssCustomProperties(): void
    {
        $display = (new ImageDisplay())->resolve('contain', 'top-left', '1-1');
        self::assertSame('--uct-image-fit: contain; --uct-image-bg-size: contain; --uct-image-position: left top; --uct-image-ratio: 1 / 1;', $display['style']);
        self::assertSame('contain', $display['sourceFit']);

        $stretch = (new ImageDisplay())->resolve('fill', 'bottom');
        self::assertStringContainsString('--uct-image-bg-size: 100% 100%;', $stretch['style']);
        self::assertSame('100% 100%', $stretch['backgroundSize']);
        self::assertSame('center bottom', $stretch['backgroundPosition']);
        self::assertSame('contain', (new ImageDisplay())->resolve('scale-down')['backgroundSize']);
    }

    public function testOriginalRatioUsesPerImageFramesAndWholeImageSources(): void
    {
        $display = (new ImageDisplay())->resolve('cover', null, 'original');
        self::assertSame('original', $display['ratio']);
        self::assertStringNotContainsString('--uct-image-ratio', $display['style']);
        self::assertSame('contain', $display['sourceFit']);
    }

    public function testRejectsUnknownAndInjectedValues(): void
    {
        $display = (new ImageDisplay())->resolve('cover; background:url(x)', 'center;}</style>', '1 / 1; color: red');
        self::assertSame('', $display['style']);
        self::assertSame('default', $display['ratio']);
        self::assertSame('', (new ImageDisplay())->resolve(['cover'], 7, true)['style']);
        self::assertSame('', (new ImageDisplay())->resolve('none')['style']);
    }

    public function testMediaRatioFromMetadata(): void
    {
        $media = new MediaEntity();
        $media->setMetaData(['width' => 1200, 'height' => 1200]);
        self::assertSame('1200 / 1200', (new ImageDisplay())->mediaRatio($media));

        $media->setMetaData(['width' => 0, 'height' => 600]);
        self::assertSame('', (new ImageDisplay())->mediaRatio($media));
        self::assertSame('', (new ImageDisplay())->mediaRatio(null));
    }
}
