<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Capabilities\Language;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\I18n\Enums\Language\Capabilities\CreateLanguageResult;
use Ugarit\Artifacts\I18n\Models\Language;
use Ugarit\Artifacts\I18n\Outcomes\Language\LanguageOutcome;
use Ugarit\Artifacts\I18n\Parcels\Language\Capabilities\CreateLanguageParcel;

/**
 * Prepares the Language creation form (no persistence).
 */
#[Authorize('create', Language::class)]
class CreateLanguageCapability extends Capability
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
     * @param  CreateLanguageParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?CreateLanguageParcel $data = null): Outcome
    {
        return LanguageOutcome::fromResult(CreateLanguageResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return LanguageOutcome::fromResult(CreateLanguageResult::FAILED);
    }
}
