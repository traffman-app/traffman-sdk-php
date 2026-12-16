<?php

declare(strict_types=1);

namespace Traffman\Sdk\Model;

use Traffman\Sdk\Internal\Data;

/**
 * Result of a client health check (the API calls the site back).
 */
final class HealthCheckResult extends ResponseModel
{
    /**
     * @internal Build the model with {@see self::fromArray()}: the constructor arguments may change
     *           in a minor version.
     */
    public function __construct(
        public readonly bool $status,
        /** Details of a failed check. */
        public readonly ?string $message,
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
            $data->bool('status'),
            $data->nullableString('message'),
            $data->all(),
        );
    }
}
