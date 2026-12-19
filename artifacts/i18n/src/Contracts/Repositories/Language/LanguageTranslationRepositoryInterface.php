<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Contracts\Repositories\Language;

use Heritage\Contracts\Repositories\TranslationRepositoryInterface;

/**
 * Contract for the persistence of Language translations, addressed by locale code.
 */
interface LanguageTranslationRepositoryInterface extends TranslationRepositoryInterface
{
    // Define translation-specific retrieval methods when required.
}
