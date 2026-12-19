<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Capabilities\Locale\Translation;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use InvalidArgumentException;
use Throwable;
use Ugarit\Artifacts\L10n\Contracts\Repositories\Locale\LocaleTranslationRepositoryInterface;
use Ugarit\Artifacts\L10n\Enums\Locale\Capabilities\Translation\DestroyLocaleTranslationResult;
use Ugarit\Artifacts\L10n\Models\Locale;
use Ugarit\Artifacts\L10n\Outcomes\Locale\LocaleOutcome;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\Translation\DestroyLocaleTranslationParcel;

/**
 * Deletes the translation of a Locale: an attached translation model, or the
 * translation of translated_locale_id + locale code.
 */
#[Authorize('translate', Locale::class)]
class DestroyLocaleTranslationCapability extends Capability
{
    /**
     * @param  LocaleTranslationRepositoryInterface  $translations  Locale translation data access.
     */
    public function __construct(protected LocaleTranslationRepositoryInterface $translations)
    {
        // Resolved by the container and promoted to $this->translations.
    }

    /**
     * Delete a translation row.
     *
     * @param  DestroyLocaleTranslationParcel  $data  The attached translation model, or translated_locale_id + locale.
     * @return Outcome Successful outcome, also when the locale had no translation.
     *
     * @throws InvalidArgumentException When the parcel addresses no translation (reported, then failed()).
     */
    protected function perform(DestroyLocaleTranslationParcel $data): Outcome
    {
        if (! $data->getModel() && ($data->translated_locale_id === null || $data->locale === null)) {
            throw new InvalidArgumentException('A translation is addressed by an attached model or by translated_locale_id and locale.');
        }

        // Deleting a locale without a translation is a no-op, not a failure.
        $data->getModel()
            ? $this->translations->destroy($data)
            : $this->translations->destroyForLocale($data->translated_locale_id, $data->locale);

        return LocaleOutcome::fromResult(DestroyLocaleTranslationResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws.
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return LocaleOutcome::fromResult(DestroyLocaleTranslationResult::FAILED);
    }
}
