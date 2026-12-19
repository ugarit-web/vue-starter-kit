<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Enums\Locale\Capabilities\LanguageFile;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Concerns\ResolvesResultFeedback;

/**
 * The results of listing the language files of a locale.
 */
enum IndexLanguageFilesResult: int implements ResultContract
{
    use ResolvesResultFeedback;

    const FEEDBACK = 'indexed';

    case SUCCESS = 1;

    case FAILED = 2;
}
