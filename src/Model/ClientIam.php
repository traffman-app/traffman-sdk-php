<?php

declare(strict_types=1);

namespace Traffman\Sdk\Model;

use DateTimeImmutable;
use Traffman\Sdk\Internal\Data;

/**
 * Information about the authenticated client (`GET /clients/iam`).
 */
final class ClientIam extends ResponseModel
{
    /**
     * @internal Build the model with {@see self::fromArray()}: the constructor arguments may change
     *           in a minor version.
     */
    public function __construct(
        public readonly string $id,
        public readonly ?string $description,
        public readonly Subscription $subscription,
        /** State of the content block on the site. */
        public readonly ContentBlock $contentBlock,
        public readonly ClientSettings $settings,
        public readonly DateTimeImmutable $createdAt,
        /** Set when the client type was passed to the request. */
        public readonly ?ClientVersion $version,
        /** @var array<mixed> All the fields of the response data, including the ones the SDK does not map. */
        public readonly array $raw = [],
    ) {
    }

    /**
     * @internal
     */
    public static function fromData(Data $data): static
    {
        return new static(
            $data->string('id'),
            $data->nullableString('description'),
            Subscription::fromData($data->object('subscription')),
            ContentBlock::fromData($data->object('contentBlock')),
            ClientSettings::fromData($data->object('settings')),
            $data->dateTime('createdAt'),
            ($version = $data->nullableObject('version')) !== null ? ClientVersion::fromData($version) : null,
            $data->all(),
        );
    }
}
