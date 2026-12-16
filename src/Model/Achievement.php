<?php

declare(strict_types=1);

namespace Traffman\Sdk\Model;

use DateTimeImmutable;
use Traffman\Sdk\Internal\Data;

/**
 * Achievement of the account.
 */
final class Achievement extends ResponseModel
{
    /**
     * @internal Build the model with {@see self::fromArray()}: the constructor arguments may change
     *           in a minor version.
     */
    public function __construct(
        public readonly string $description,
        /** Image URL. */
        public readonly string $image,
        public readonly DateTimeImmutable $createdAt,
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
            $data->string('description'),
            $data->string('image'),
            $data->dateTime('createdAt'),
            $data->all(),
        );
    }
}
