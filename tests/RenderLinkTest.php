<?php

declare(strict_types=1);

namespace WebsiteScreenshotWorld\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use WebsiteScreenshotWorld\RenderLink;
use WebsiteScreenshotWorld\Tests\Support\Json;

final class RenderLinkTest extends TestCase
{
    /**
     * @return iterable<string, array{array<string, mixed>}>
     */
    public static function vectors(): iterable
    {
        $vectors = Json::file(Json::SPEC_DIR . '/render-link-vectors.json');
        foreach (Json::list($vectors['cases']) as $case) {
            $case = Json::object($case);
            yield Json::string($case['name']) => [$case];
        }
    }

    /**
     * @param array<string, mixed> $case
     */
    #[DataProvider('vectors')]
    public function testVector(array $case): void
    {
        $arguments = [
            'renderSecret' => $case['render_secret'],
            'keyPrefix' => $case['key_prefix'],
        ];
        if (isset($case['format'])) {
            $arguments['format'] = $case['format'];
        }
        if (isset($case['base_url'])) {
            $arguments['baseUrl'] = $case['base_url'];
        }
        foreach (Json::object($case['options']) as $name => $value) {
            $arguments[lcfirst(str_replace('_', '', ucwords($name, '_')))] = $value;
        }

        self::assertSame($case['url'], self::build($arguments));
    }

    /**
     * @return iterable<string, array{array<string, string>}>
     */
    public static function invalid(): iterable
    {
        yield 'no secret' => [['renderSecret' => '']];
        yield 'upper-case prefix' => [['keyPrefix' => '0123456789AB']];
        yield 'whole key' => [['keyPrefix' => 'wsw_api_0123']];
        yield 'no url' => [['url' => '']];
        yield 'pdf' => [['format' => 'image_pdf']];
    }

    /**
     * @param array<string, string> $change
     */
    #[DataProvider('invalid')]
    public function testRefusesWhatCannotBeALink(array $change): void
    {
        $this->expectException(\InvalidArgumentException::class);
        self::build([...self::valid(), ...$change]);
    }

    public function testLeavesOutAnOptionThatIsNotSet(): void
    {
        $link = RenderLink::build(
            renderSecret: 'wsw_rsk_x',
            keyPrefix: '0123456789ab',
            url: 'https://example.com',
            width: null,
            blockAds: false,
        );

        self::assertStringContainsString('block_ads=false', $link);
        self::assertStringNotContainsString('width=', $link);
        self::assertMatchesRegularExpression('/&sig=[0-9a-f]{64}$/', $link);
    }

    /**
     * Calls RenderLink::build with named arguments read from JSON, which only the method itself can check.
     *
     * @param array<string, mixed> $arguments
     */
    private static function build(array $arguments): mixed
    {
        return (new \ReflectionMethod(RenderLink::class, 'build'))->invokeArgs(null, $arguments);
    }

    /**
     * @return array<string, string>
     */
    private static function valid(): array
    {
        return ['renderSecret' => 'wsw_rsk_x', 'keyPrefix' => '0123456789ab', 'url' => 'https://example.com'];
    }
}
