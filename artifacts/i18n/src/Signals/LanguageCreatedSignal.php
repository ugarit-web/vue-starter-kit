<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Signals;

use Ugarit\Artifacts\I18n\Models\Language;

/**
 * Class LanguageCreatedSignal
 *
 * Domain event signal dispatched upon the registration of a new Language entity.
 */
readonly class LanguageCreatedSignal
{
    /**
     * Initialize the signal with the created language.
     *
     * @param  Language  $language  The created language.
     */
    public function __construct(
        public Language $language
    ) {}
}
