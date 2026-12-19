<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Features\Locale;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Features\Feature;
use Heritage\Features\Flow\Call;
use Heritage\Features\Flow\FlowState;
use Heritage\Outcomes\Outcome;
use Heritage\Translation\Locales;
use Ugarit\Artifacts\L10n\Capabilities\Locale\SaveLocaleCapability;
use Ugarit\Artifacts\L10n\Capabilities\Locale\ShowLocaleCapability;
use Ugarit\Artifacts\L10n\Capabilities\Locale\Translation\DestroyLocaleTranslationCapability;
use Ugarit\Artifacts\L10n\Capabilities\Locale\Translation\SaveLocaleTranslationCapability;
use Ugarit\Artifacts\L10n\Enums\Locale\Features\SaveLocaleResult;
use Ugarit\Artifacts\L10n\Models\Locale;
use Ugarit\Artifacts\L10n\Outcomes\Locale\LocaleOutcome;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\SaveLocaleParcel as SaveLocaleCapabilityParcel;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\ShowLocaleParcel;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\Translation\DestroyLocaleTranslationParcel;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\Translation\SaveLocaleTranslationParcel;
use Ugarit\Artifacts\L10n\Parcels\Locale\Features\SaveLocaleParcel as SaveLocaleFeatureParcel;

/**
 * Saves a locale with its translations.
 *
 * Flow, inside one transaction:
 * 1. locale: SaveLocaleCapability saves the locale's own columns.
 * 2. translations: for each locale of the payload (['ar' => ['name' => ...], 'en' => null]),
 *    SaveLocaleTranslationCapability creates or updates it, DestroyLocaleTranslationCapability
 *    deletes a locale sent as null. Omitted locales are left untouched.
 * 3. localeWithTranslations: ShowLocaleCapability loads the saved locale with its translations.
 *
 * Any failed step rolls the whole save back and returns a LocaleOutcome with the step's result.
 */
#[Authorize('save', Locale::class)]
class SaveLocaleFeature extends Feature
{
    /**
     * Save the locale, then each locale of its translations payload, in one transaction.
     *
     * @param  SaveLocaleFeatureParcel  $data  The validated input; an attached locale is updated.
     * @return Outcome SUCCESS (or SUCCESS_NO_TRANSLATION) with the saved locale; on a failed step, the
     *                 step's result with its reason in `errors` (keyed `translations.{locale}` for a locale).
     */
    protected function perform(SaveLocaleFeatureParcel $data): Outcome
    {
        return $this->flow(LocaleOutcome::class, SaveLocaleResult::FAILED)
            ->step('locale', SaveLocaleCapability::class, SaveLocaleCapabilityParcel::fromParcel($data),
                failWith: SaveLocaleResult::FAILED_MODEL_SAVE)

            ->each('translations', $data->translations ?? [],
                fn (?array $attributes, string $locale, FlowState $state) => $this->translationCall($state->locale->id, $locale, $attributes),
                errorKey: 'translations.{key}',
                context: fn (FlowState $state, string $locale) => [
                    'entity' => $state->locale->getRouteKey(),
                    'locale' => Locales::resolver()->label($locale),
                ])

            ->step('localeWithTranslations', ShowLocaleCapability::class,
                fn (FlowState $state) => new ShowLocaleParcel(id: $state->locale->id))

            ->finish(fn (FlowState $state) => LocaleOutcome::fromResult(
                empty($data->translations) ? SaveLocaleResult::SUCCESS_NO_TRANSLATION : SaveLocaleResult::SUCCESS,
                $state->localeWithTranslations
            ));
    }

    /**
     * The call saving a locale, or deleting it when sent as null.
     *
     * @param  int  $translatedLocaleId
     * @param  string  $locale
     * @param  array<string, mixed>|null  $attributes
     * @return Call
     */
    protected function translationCall(int $translatedLocaleId, string $locale, ?array $attributes): Call
    {
        if ($attributes === null) {
            return Call::to(DestroyLocaleTranslationCapability::class, new DestroyLocaleTranslationParcel(translated_locale_id: $translatedLocaleId, locale: $locale))
                ->failWith(SaveLocaleResult::FAILED_TRANSLATION_DESTROY);
        }

        return Call::to(SaveLocaleTranslationCapability::class, SaveLocaleTranslationParcel::fromArray([...$attributes, 'translated_locale_id' => $translatedLocaleId, 'locale' => $locale]))
            ->failWith(SaveLocaleResult::FAILED_TRANSLATION_SAVE);
    }
}
