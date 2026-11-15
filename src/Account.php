<?php

declare(strict_types=1);

namespace WebsiteScreenshotWorld;

use WebsiteScreenshotWorld\Internal\Fields;

/**
 * Whose API key this is: the answer to {@see InstantSnap\InstantSnapService::account()} and
 * {@see AutoSchedule\AutoScheduleService::account()}. It never includes the key itself.
 */
final readonly class Account
{
    /** The name given to the key in the dashboard (Developer Tools, API Keys), or null. */
    public ?string $keyName;

    /** The key's public prefix, as the dashboard shows it. Not enough to use the key. */
    public string $keyPrefix;

    /** A {@see Webhook\Product} value: the product the key belongs to. */
    public string $product;

    /** The member who created the key, or null when they are no longer a member. */
    public ?string $email;

    /** @var array<mixed> */
    public array $raw;

    /**
     * @param array<mixed> $data The decoded JSON object, in the API's field names.
     */
    public function __construct(array $data)
    {
        $this->keyName = Fields::nullableString($data, 'key_name');
        $this->keyPrefix = Fields::string($data, 'key_prefix');
        $this->product = Fields::string($data, 'product');
        $this->email = Fields::nullableString($data, 'email');
        $this->raw = $data;
    }
}
