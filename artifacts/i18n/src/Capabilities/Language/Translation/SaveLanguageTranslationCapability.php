<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Capabilities\Language\Translation;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\I18n\Contracts\Repositories\Language\LanguageTranslationRepositoryInterface;
use Ugarit\Artifacts\I18n\Enums\Language\Capabilities\Translation\SaveLanguageTranslationResult;
use Ugarit\Artifacts\I18n\Models\Language;
use Ugarit\Artifacts\I18n\Outcomes\Language\LanguageOutcome;
use Ugarit\Artifacts\I18n\Parcels\Language\Capabilities\Translation\SaveLanguageTranslationParcel;

/**
 * Creates or updates the translation of a Language for one locale.
 *
 * A parcel without an attached model is addressed by language_id + locale code: the
 * translation of that locale is created, or updated when it exists.
 */
#[Authorize('translate', Language::class)]
class SaveLanguageTranslationCapability extends Capability
{
    /**
     * @param  LanguageTranslationRepositoryInterface  $translations  Language translation data access.
     */
    public function __construct(protected LanguageTranslationRepositoryInterface $translations)
    {
        // Resolved by the container and promoted to $this->translations.
    }

    /**
     * Persist a translation row.
     *
     * @param  SaveLanguageTranslationParcel  $data  The translated values, addressed by attached model or language_id + locale.
     * @return Outcome Successful outcome carrying the saved translation.
     */
    protected function perform(SaveLanguageTranslationParcel $data): Outcome
    {
        return LanguageOutcome::fromResult(SaveLanguageTranslationResult::SUCCESS, $this->translations->save($data));
    }

    /**
     * Build the outcome returned when perform() throws (an unknown locale included).
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return LanguageOutcome::fromResult(SaveLanguageTranslationResult::FAILED);
    }
}
