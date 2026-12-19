<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Localization;

/**
 * Backwards compatibility bridge for DatabaseLocaleResolver.
 * The canonical resolver is now Ugarit\Artifacts\L10n\Localization\DatabaseLocaleResolver.
 *
 * @deprecated Use \Ugarit\Artifacts\L10n\Localization\DatabaseLocaleResolver directly.
 */
class DatabaseLocaleResolver extends \Ugarit\Artifacts\L10n\Localization\DatabaseLocaleResolver
{
}
