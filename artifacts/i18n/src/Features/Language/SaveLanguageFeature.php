<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Features\Language;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Features\Feature;
use Heritage\Features\Flow\Call;
use Heritage\Features\Flow\FlowState;
use Heritage\Outcomes\Outcome;
use Heritage\Translation\Locales;
use Ugarit\Artifacts\I18n\Capabilities\Language\SaveLanguageCapability;
use Ugarit\Artifacts\I18n\Capabilities\Language\ShowLanguageCapability;
use Ugarit\Artifacts\I18n\Capabilities\Language\Translation\DestroyLanguageTranslationCapability;
use Ugarit\Artifacts\I18n\Capabilities\Language\Translation\SaveLanguageTranslationCapability;
use Ugarit\Artifacts\I18n\Enums\Language\Features\SaveLanguageResult;
use Ugarit\Artifacts\I18n\Models\Language;
use Ugarit\Artifacts\I18n\Outcomes\Language\LanguageOutcome;
use Ugarit\Artifacts\I18n\Parcels\Language\Capabilities\SaveLanguageParcel as SaveLanguageCapabilityParcel;
use Ugarit\Artifacts\I18n\Parcels\Language\Capabilities\ShowLanguageParcel;
use Ugarit\Artifacts\I18n\Parcels\Language\Capabilities\Translation\DestroyLanguageTranslationParcel;
use Ugarit\Artifacts\I18n\Parcels\Language\Capabilities\Translation\SaveLanguageTranslationParcel;
use Ugarit\Artifacts\I18n\Parcels\Language\Features\SaveLanguageParcel as SaveLanguageFeatureParcel;

/**
 * Saves a language with its translations.
 *
 * Flow, inside one transaction:
 * 1. language: SaveLanguageCapability saves the language's own columns.
 * 2. translations: for each locale of the payload (['ar' => ['name' => ...], 'en' => null]),
 *    SaveLanguageTranslationCapability creates or updates it, DestroyLanguageTranslationCapability
 *    deletes a locale sent as null. Omitted locales are left untouched.
 * 3. languageWithTranslations: ShowLanguageCapability loads the saved language with its translations.
 *
 * Any failed step rolls the whole save back and returns a LanguageOutcome with the step's result.
 */
#[Authorize('save', Language::class)]
class SaveLanguageFeature extends Feature
{
    /**
     * Save the language, then each locale of its translations payload, in one transaction.
     *
     * @param  SaveLanguageFeatureParcel  $data  The validated input; an attached language is updated.
     * @return Outcome SUCCESS (or SUCCESS_NO_TRANSLATION) with the saved language; on a failed step, the
     *                 step's result with its reason in `errors` (keyed `translations.{locale}` for a locale).
     */
    protected function perform(SaveLanguageFeatureParcel $data): Outcome
    {
        return $this->flow(LanguageOutcome::class, SaveLanguageResult::FAILED)
            ->step('language', SaveLanguageCapability::class, SaveLanguageCapabilityParcel::fromParcel($data),
                failWith: SaveLanguageResult::FAILED_MODEL_SAVE)

            ->each('translations', $data->translations ?? [],
                fn (?array $attributes, string $locale, FlowState $state) => $this->translationCall($state->language->id, $locale, $attributes),
                errorKey: 'translations.{key}',
                context: fn (FlowState $state, string $locale) => [
                    'entity' => $state->language->getRouteKey(),
                    'locale' => Locales::resolver()->label($locale),
                ])

            ->step('languageWithTranslations', ShowLanguageCapability::class,
                fn (FlowState $state) => new ShowLanguageParcel(id: $state->language->id))

            ->finish(fn (FlowState $state) => LanguageOutcome::fromResult(
                empty($data->translations) ? SaveLanguageResult::SUCCESS_NO_TRANSLATION : SaveLanguageResult::SUCCESS,
                $state->languageWithTranslations
            ));
    }

    /**
     * The call saving a locale, or deleting it when sent as null.
     *
     * @param  int  $languageId
     * @param  string  $locale
     * @param  array<string, mixed>|null  $attributes
     * @return Call
     */
    protected function translationCall(int $languageId, string $locale, ?array $attributes): Call
    {
        if ($attributes === null) {
            return Call::to(DestroyLanguageTranslationCapability::class, new DestroyLanguageTranslationParcel(language_id: $languageId, locale: $locale))
                ->failWith(SaveLanguageResult::FAILED_TRANSLATION_DESTROY);
        }

        return Call::to(SaveLanguageTranslationCapability::class, SaveLanguageTranslationParcel::fromArray([...$attributes, 'language_id' => $languageId, 'locale' => $locale]))
            ->failWith(SaveLanguageResult::FAILED_TRANSLATION_SAVE);
    }
}
