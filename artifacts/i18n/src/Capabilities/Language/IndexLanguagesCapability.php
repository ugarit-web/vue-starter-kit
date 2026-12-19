<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Capabilities\Language;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\I18n\Contracts\Repositories\Language\LanguageRepositoryInterface;
use Ugarit\Artifacts\I18n\Enums\Language\Capabilities\IndexLanguagesResult;
use Ugarit\Artifacts\I18n\Models\Language;
use Ugarit\Artifacts\I18n\Outcomes\Language\LanguageOutcome;
use Ugarit\Artifacts\I18n\Parcels\Language\Capabilities\IndexLanguageParcel;

/**
 * Lists the Language records matching the criteria: filtered, searched and sorted, as one page or all.
 */
#[Authorize('viewAny', Language::class)]
class IndexLanguagesCapability extends Capability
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
     * @param  IndexLanguageParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?IndexLanguageParcel $data = null): Outcome
    {
        return LanguageOutcome::fromResult(IndexLanguagesResult::SUCCESS, $this->languages->browse($data ?? new IndexLanguageParcel));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return LanguageOutcome::fromResult(IndexLanguagesResult::FAILED);
    }
}
