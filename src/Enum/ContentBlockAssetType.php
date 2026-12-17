<?php

declare(strict_types=1);

namespace Traffman\Sdk\Enum;

/**
 * Types of the content block assets known to this SDK version (the API may add more later).
 */
enum ContentBlockAssetType: string
{
    /** JavaScript, included after the blocks on the page. */
    case SCRIPT = 'script';

    /** CSS of the elements the script adds to the blocks. */
    case STYLE = 'style';
}
