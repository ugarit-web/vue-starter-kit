<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Enums\Locale\Capabilities\LanguageFile;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Concerns\ResolvesResultFeedback;

/**
 * The results of replacing a language file from an uploaded JSON document.
 */
enum ImportLanguageFileResult: int implements ResultContract
{
    use ResolvesResultFeedback;

    const FEEDBACK = 'saved';

    case SUCCESS = 1;

    case FAILED = 2;

    case FAILED_PLACEHOLDERS = 3;

    protected function feedbackKey(): string
    {
        return match ($this) {
            self::FAILED_PLACEHOLDERS => 'failed_saved',
            default => $this->conventionalFeedbackKey(),
        };
    }
}
