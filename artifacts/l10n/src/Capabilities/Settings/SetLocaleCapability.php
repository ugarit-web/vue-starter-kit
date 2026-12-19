<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Capabilities\Settings;

use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Heritage\Support\Facades\Cookie;
use Heritage\Translation\Locales;
use Throwable;
use Ugarit\Artifacts\L10n\Enums\Settings\Capabilities\SetLocaleResult;
use Ugarit\Artifacts\L10n\Parcels\Settings\Capabilities\SetLocaleParcel;
use Ugarit\Artifacts\L10n\Signals\LocaleChangedSignal;

/**
 * Encapsulates an atomic domain execution capability.
 */
class SetLocaleCapability extends Capability
{
    /**
     * Inject the repository contracts this capability needs, e.g.
     * `protected BranchRepositoryInterface $branches`.
     */
    public function __construct()
    {
        // Promoted constructor parameters are resolved by the container.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  SetLocaleParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(SetLocaleParcel $data): Outcome
    {
        $code = (string) $data->code;

        if (! Locales::resolver()->isAvailable($code)) {
            return Outcome::fromResult(SetLocaleResult::FAILED, null, $this->context());
        }

        $previous = app()->getLocale();

        session(['locale' => $code]);
        Cookie::queue(Cookie::forever('locale', $code));

        event(new LocaleChangedSignal($code, $previous));

        return Outcome::fromResult(SetLocaleResult::SUCCESS, ['code' => $code], $this->context());
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return Outcome::fromResult(SetLocaleResult::FAILED, null, $this->context());
    }

    /**
     * The placeholders of the feedback messages: the locale entity.
     *
     * @return array<string, string>
     */
    protected function context(): array
    {
        $name = trans('l10n::locale.singular');

        return ['model' => $name, 'model_singular' => $name, 'entity' => $name];
    }
}
