<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Capabilities\Language\Translation;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use InvalidArgumentException;
use Throwable;
use Ugarit\Artifacts\I18n\Contracts\Repositories\Language\LanguageTranslationRepositoryInterface;
use Ugarit\Artifacts\I18n\Enums\Language\Capabilities\Translation\DestroyLanguageTranslationResult;
use Ugarit\Artifacts\I18n\Models\Language;
use Ugarit\Artifacts\I18n\Outcomes\Language\LanguageOutcome;
use Ugarit\Artifacts\I18n\Parcels\Language\Capabilities\Translation\DestroyLanguageTranslationParcel;

/**
 * Deletes the translation of a Language: an attached translation model, or the
 * translation of language_id + locale code.
 */
#[Authorize('translate', Language::class)]
class DestroyLanguageTranslationCapability extends Capability
{
    /**
     * @param  LanguageTranslationRepositoryInterface  $translations  Language translation data access.
     */
    public function __construct(protected LanguageTranslationRepositoryInterface $translations)
    {
        // Resolved by the container and promoted to $this->translations.
    }

    /**
     * Delete a translation row.
     *
     * @param  DestroyLanguageTranslationParcel  $data  The attached translation model, or language_id + locale.
     * @return Outcome Successful outcome, also when the locale had no translation.
     *
     * @throws InvalidArgumentException When the parcel addresses no translation (reported, then failed()).
     */
    protected function perform(DestroyLanguageTranslationParcel $data): Outcome
    {
        if (! $data->getModel() && ($data->language_id === null || $data->locale === null)) {
            throw new InvalidArgumentException('A translation is addressed by an attached model or by language_id and locale.');
        }

        // Deleting a locale without a translation is a no-op, not a failure.
        $data->getModel()
            ? $this->translations->destroy($data)
            : $this->translations->destroyForLocale($data->language_id, $data->locale);

        return LanguageOutcome::fromResult(DestroyLanguageTranslationResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws.
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return LanguageOutcome::fromResult(DestroyLanguageTranslationResult::FAILED);
    }
}
