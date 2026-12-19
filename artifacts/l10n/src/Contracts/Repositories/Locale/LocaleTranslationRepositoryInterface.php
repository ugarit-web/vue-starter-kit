<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Contracts\Repositories\Locale;

use Heritage\Contracts\Repositories\TranslationRepositoryInterface;

/**
 * Contract for the persistence of Locale translations, addressed by locale code.
 */
interface LocaleTranslationRepositoryInterface extends TranslationRepositoryInterface
{
    // Define translation-specific retrieval methods when required.
}
