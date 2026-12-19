<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Enums\Locale\Capabilities\LanguageFile;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Concerns\ResolvesResultFeedback;

/**
 * The results of showing one language file.
 */
enum ShowLanguageFileResult: int implements ResultContract
{
    use ResolvesResultFeedback;

    const FEEDBACK = 'showed';

    case SUCCESS = 1;

    case FAILED = 2;
}
