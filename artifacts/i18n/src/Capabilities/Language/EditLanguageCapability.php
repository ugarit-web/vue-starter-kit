<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Capabilities\Language;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\I18n\Contracts\Repositories\Language\LanguageRepositoryInterface;
use Ugarit\Artifacts\I18n\Enums\Language\Capabilities\EditLanguageResult;
use Ugarit\Artifacts\I18n\Models\Language;
use Ugarit\Artifacts\I18n\Outcomes\Language\LanguageOutcome;
use Ugarit\Artifacts\I18n\Parcels\Language\Capabilities\EditLanguageParcel;

/**
 * Loads a Language with its translations for its edit form.
 */
#[Authorize('update', Language::class)]
class EditLanguageCapability extends Capability
{
    /**
     * @param  LanguageRepositoryInterface  $languages  Data access for this capability.
     */
    public function __construct(protected LanguageRepositoryInterface $languages)
    {
        // Resolved by the container and promoted to $this->languages.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  EditLanguageParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(EditLanguageParcel $data): Outcome
    {
        $language = $data->getModel() ?? $this->languages->find($data->id);

        if (! $language) {
            return LanguageOutcome::fromResult(EditLanguageResult::FAILED);
        }

        return LanguageOutcome::fromResult(EditLanguageResult::SUCCESS, $language->loadMissing(['translations']));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return LanguageOutcome::fromResult(EditLanguageResult::FAILED);
    }
}
