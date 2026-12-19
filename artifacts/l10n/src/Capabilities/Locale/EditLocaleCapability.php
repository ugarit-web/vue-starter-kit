<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Capabilities\Locale;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\L10n\Contracts\Repositories\Locale\LocaleRepositoryInterface;
use Ugarit\Artifacts\L10n\Enums\Locale\Capabilities\EditLocaleResult;
use Ugarit\Artifacts\L10n\Models\Locale;
use Ugarit\Artifacts\L10n\Outcomes\Locale\LocaleOutcome;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\EditLocaleParcel;

/**
 * Loads a Locale with its translations for its edit form.
 */
#[Authorize('update', Locale::class)]
class EditLocaleCapability extends Capability
{
    /**
     * @param  LocaleRepositoryInterface  $locales  Data access for this capability.
     */
    public function __construct(protected LocaleRepositoryInterface $locales)
    {
        // Resolved by the container and promoted to $this->locales.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  EditLocaleParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(EditLocaleParcel $data): Outcome
    {
        $locale = $data->getModel() ?? $this->locales->find($data->id);

        if (! $locale) {
            return LocaleOutcome::fromResult(EditLocaleResult::FAILED);
        }

        return LocaleOutcome::fromResult(EditLocaleResult::SUCCESS, $locale->loadMissing(['translations']));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return LocaleOutcome::fromResult(EditLocaleResult::FAILED);
    }
}
