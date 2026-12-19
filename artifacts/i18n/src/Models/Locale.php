<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Models;

/**
 * Backwards compatibility bridge for the Locale model.
 * The canonical Locale model now resides in Ugarit\Artifacts\L10n\Models\Locale.
 *
 * @deprecated Use \Ugarit\Artifacts\L10n\Models\Locale directly.
 */
class Locale extends \Ugarit\Artifacts\L10n\Models\Locale
{
}
