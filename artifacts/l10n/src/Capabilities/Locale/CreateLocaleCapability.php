<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Capabilities\Locale;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\L10n\Enums\Locale\Capabilities\CreateLocaleResult;
use Ugarit\Artifacts\L10n\Models\Locale;
use Ugarit\Artifacts\L10n\Outcomes\Locale\LocaleOutcome;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\CreateLocaleParcel;

/**
 * Prepares the Locale creation form (no persistence).
 */
#[Authorize('create', Locale::class)]
class CreateLocaleCapability extends Capability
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
     * @param  CreateLocaleParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?CreateLocaleParcel $data = null): Outcome
    {
        return LocaleOutcome::fromResult(CreateLocaleResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return LocaleOutcome::fromResult(CreateLocaleResult::FAILED);
    }
}
