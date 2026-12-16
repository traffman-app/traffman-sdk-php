<?php

declare(strict_types=1);

namespace Traffman\Sdk\Model;

use Traffman\Sdk\Internal\Data;

/**
 * Model of the API response data.
 *
 * Each model is strict: a field it maps must be present and of its type, otherwise the response is rejected
 * as invalid, while the fields it does not map are kept in its own `raw` property, so the data the API adds
 * later is not lost.
 */
abstract class ResponseModel
{
    /**
     * @param array<mixed> $data Decoded API response.
     */
    final public static function fromArray(array $data): static
    {
        return static::fromData(new Data($data));
    }

    /**
     * @internal
     */
    abstract public static function fromData(Data $data): static;
}
