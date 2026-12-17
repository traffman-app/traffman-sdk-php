<?php

declare(strict_types=1);

namespace Traffman\Sdk\Model;

use Traffman\Sdk\Enum\ContentLanguageMode;
use Traffman\Sdk\Internal\Data;

/**
 * Settings of the client, which {@see \Traffman\Sdk\Resource\ClientResourceInterface::updateSettings()} changes.
 */
final class ClientSettings extends ResponseModel
{
    /**
     * @internal Build the model with {@see self::fromArray()}: the constructor arguments may change
     *           in a minor version.
     *
     * @param string[] $contentTopicTags
     * @param string[] $blacklistDomains
     * @param string[] $blacklistWords
     */
    public function __construct(
        /**
         * Which language of the targeted content is accepted; null for a mode of a later API version
         * (its value is in `$raw['contentLanguage']`).
         */
        public readonly ?ContentLanguageMode $contentLanguage,
        /** Preferred topics of the targeted content. */
        public readonly array $contentTopicTags,
        /** Domains whose content is never shown. */
        public readonly array $blacklistDomains,
        /** Content with these words is never shown. */
        public readonly array $blacklistWords,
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
            ContentLanguageMode::tryFrom($data->int('contentLanguage')),
            $data->stringList('contentTopicTags'),
            $data->stringList('blacklistDomains'),
            $data->stringList('blacklistWords'),
            $data->all(),
        );
    }
}
