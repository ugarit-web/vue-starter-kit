<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Capabilities\Locale\Translation;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\L10n\Contracts\Repositories\Locale\LocaleTranslationRepositoryInterface;
use Ugarit\Artifacts\L10n\Enums\Locale\Capabilities\Translation\SaveLocaleTranslationResult;
use Ugarit\Artifacts\L10n\Models\Locale;
use Ugarit\Artifacts\L10n\Outcomes\Locale\LocaleOutcome;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\Translation\SaveLocaleTranslationParcel;

/**
 * Creates or updates the translation of a Locale for one locale.
 *
 * A parcel without an attached model is addressed by translated_locale_id + locale code: the
 * translation of that locale is created, or updated when it exists.
 */
#[Authorize('translate', Locale::class)]
class SaveLocaleTranslationCapability extends Capability
{
    /**
     * @param  LocaleTranslationRepositoryInterface  $translations  Locale translation data access.
     */
    public function __construct(protected LocaleTranslationRepositoryInterface $translations)
    {
        // Resolved by the container and promoted to $this->translations.
    }

    /**
     * Persist a translation row.
     *
     * @param  SaveLocaleTranslationParcel  $data  The translated values, addressed by attached model or translated_locale_id + locale.
     * @return Outcome Successful outcome carrying the saved translation.
     */
    protected function perform(SaveLocaleTranslationParcel $data): Outcome
    {
        return LocaleOutcome::fromResult(SaveLocaleTranslationResult::SUCCESS, $this->translations->save($data));
    }

    /**
     * Build the outcome returned when perform() throws (an unknown locale included).
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return LocaleOutcome::fromResult(SaveLocaleTranslationResult::FAILED);
    }
}
