<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Enums\Locale\Features;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Concerns\ResolvesResultFeedback;

/**
 * The results of saving the edited lines of a language file.
 */
enum SaveLanguageFileResult: int implements ResultContract
{
    use ResolvesResultFeedback;

    const FEEDBACK = 'saved';

    case SUCCESS = 1;

    case FAILED = 2;

    case FAILED_PLACEHOLDERS = 3;

    case FAILED_LINE = 4;

    protected function feedbackKey(): string
    {
        return match ($this) {
            self::FAILED_PLACEHOLDERS, self::FAILED_LINE => 'failed_saved',
            default => $this->conventionalFeedbackKey(),
        };
    }
}
