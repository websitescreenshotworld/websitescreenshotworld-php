<?php

declare(strict_types=1);

namespace WebsiteScreenshotWorld;

/**
 * Render links: signed URLs of an Instant Snap key that are themselves a screenshot.
 */
final class RenderLink
{
    public const DEFAULT_BASE_URL = 'https://api.websitescreenshotworld.com';

    private const PATH_PREFIX = '/instant-snap/v1/render/';
    private const FORMATS = ['png', 'jpeg', 'webp'];

    private function __construct() {}

    /**
     * Builds a render link: a signed URL that is itself a screenshot, for an <img> tag, an email or a social
     * preview. It is made here, locally - nothing is sent, and no client or API key is needed. Every view of the
     * link that is not already cached makes one Instant Snap capture. An option left null is not in the link.
     *
     * @param string $renderSecret The key's render secret (wsw_rsk_...), shown on the API Keys page once render
     *     links are on for the key.
     * @param string $keyPrefix The key's 12-character prefix: the part after wsw_api_ and before the next _.
     * @param string $url The page to capture.
     * @param string $format png (the default), jpeg or webp.
     * @param int|null $ttl Seconds a capture of the link is served from cache, 3600 to 2592000; the server uses
     *     86400 (a day) when it is null.
     * @param string|null $hide The capture's selectors.hide; $xpath, $click and $hover likewise.
     * @param string|null $country The capture's proxy.country.
     * @param int|null $thumbWidth Shrink the image to this width after the capture (16 to 3840).
     *
     * @throws \InvalidArgumentException When the render secret, key prefix or URL is empty, the key prefix is
     *     not 12 lower-case hex characters, or the format is not png, jpeg or webp.
     */
    public static function build(
        #[\SensitiveParameter]
        string $renderSecret,
        string $keyPrefix,
        string $url,
        string $format = 'png',
        ?string $baseUrl = null,
        ?int $ttl = null,
        ?int $width = null,
        ?int $height = null,
        ?float $deviceScaleFactor = null,
        ?string $deviceCategory = null,
        ?string $emulatedDevice = null,
        ?string $scrollMode = null,
        ?bool $autoHeight = null,
        ?int $maxHeight = null,
        ?int $zoom = null,
        ?bool $blockAds = null,
        ?bool $blockPopUps = null,
        ?bool $pressEscape = null,
        ?int $pageTimeoutMs = null,
        ?int $scrollingDelayMs = null,
        ?string $locale = null,
        ?string $timeZone = null,
        ?string $hide = null,
        ?string $xpath = null,
        ?string $click = null,
        ?string $hover = null,
        ?string $country = null,
        ?int $thumbWidth = null,
    ): string {
        if ($renderSecret === '') {
            throw new \InvalidArgumentException('The render secret is required.');
        }
        if (preg_match('/^[0-9a-f]{12}$/D', $keyPrefix) !== 1) {
            throw new \InvalidArgumentException("The key prefix must be the key's 12-character prefix (lower-case hex).");
        }
        if ($url === '') {
            throw new \InvalidArgumentException('The URL is required.');
        }
        if (!\in_array($format, self::FORMATS, true)) {
            throw new \InvalidArgumentException('The format must be png, jpeg or webp.');
        }

        $parameters = [
            'url' => $url,
            'ttl' => $ttl,
            'width' => $width,
            'height' => $height,
            'device_scale_factor' => $deviceScaleFactor,
            'device_category' => $deviceCategory,
            'emulated_device' => $emulatedDevice,
            'scroll_mode' => $scrollMode,
            'auto_height' => $autoHeight,
            'max_height' => $maxHeight,
            'zoom' => $zoom,
            'block_ads' => $blockAds,
            'block_pop_ups' => $blockPopUps,
            'press_escape' => $pressEscape,
            'page_timeout_ms' => $pageTimeoutMs,
            'scrolling_delay_ms' => $scrollingDelayMs,
            'locale' => $locale,
            'time_zone' => $timeZone,
            'hide' => $hide,
            'xpath' => $xpath,
            'click' => $click,
            'hover' => $hover,
            'country' => $country,
            'thumb_width' => $thumbWidth,
        ];

        $pairs = [];
        foreach ($parameters as $name => $value) {
            if ($value !== null) {
                $pairs[rawurlencode($name)] = rawurlencode(self::wireValue($value));
            }
        }
        ksort($pairs, SORT_STRING);

        $query = [];
        foreach ($pairs as $name => $value) {
            $query[] = $name . '=' . $value;
        }
        $canonical = self::PATH_PREFIX . $keyPrefix . '/' . $format . '?' . implode('&', $query);
        $signature = hash_hmac('sha256', $canonical, $renderSecret);

        return rtrim($baseUrl ?? self::DEFAULT_BASE_URL, '/') . $canonical . '&sig=' . $signature;
    }

    /** Booleans as true/false, numbers in their shortest decimal form (2, 1.5), strings as given. */
    private static function wireValue(string|int|float|bool $value): string
    {
        if (\is_bool($value)) {
            return $value ? 'true' : 'false';
        }
        if (\is_float($value)) {
            $text = json_encode($value, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION);

            return str_ends_with($text, '.0') ? substr($text, 0, -2) : $text;
        }

        return (string) $value;
    }
}
