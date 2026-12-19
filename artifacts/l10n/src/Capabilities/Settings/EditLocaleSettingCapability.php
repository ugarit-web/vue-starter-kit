<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Capabilities\Settings;

use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Heritage\Parcels\Parcel;
use Throwable;
use Ugarit\Artifacts\L10n\Contracts\Repositories\Locale\LocaleRepositoryInterface;
use Ugarit\Artifacts\L10n\Enums\Settings\Capabilities\EditLocaleSettingResult;
use Ugarit\Artifacts\L10n\Models\Locale;

/**
 * Encapsulates an atomic domain execution capability.
 */
class EditLocaleSettingCapability extends Capability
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
     * @param  Parcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?Parcel $data = null): Outcome
    {
        $locales = $this->locales->all()->filter(fn (Locale $locale) => $locale->active)->values();

        return Outcome::fromResult(EditLocaleSettingResult::SUCCESS, $locales, $this->context());
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return Outcome::fromResult(EditLocaleSettingResult::FAILED, null, $this->context());
    }

    /**
     * The placeholders of the feedback messages: the locale settings.
     *
     * @return array<string, string>
     */
    protected function context(): array
    {
        $name = trans('l10n::locale.settings.title');

        return ['model' => $name, 'model_singular' => $name, 'entity' => $name];
    }
}
