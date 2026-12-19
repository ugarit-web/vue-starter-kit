<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Outcomes\Locale;

use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\L10n\Localization\LanguageFile;

/**
 * The outcome of the language-file capabilities.
 */
readonly class LanguageFileOutcome extends Outcome
{
    /**
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('l10n::locale.files.name'),
            'model_singular' => trans('l10n::locale.files.name'),
            'model_plural' => trans('l10n::locale.files.plural'),
            'model_plural_definite' => trans('l10n::locale.files.plural'),
            'entity' => $subject instanceof LanguageFile ? $subject->label() : null,
        ];
    }
}
