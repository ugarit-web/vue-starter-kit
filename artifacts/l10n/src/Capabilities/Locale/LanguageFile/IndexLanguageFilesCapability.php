<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Capabilities\Locale\LanguageFile;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Capabilities\CapabilityException;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\L10n\Contracts\Repositories\LanguageFile\LanguageFileRepositoryInterface;
use Ugarit\Artifacts\L10n\Enums\Locale\Capabilities\LanguageFile\IndexLanguageFilesResult;
use Ugarit\Artifacts\L10n\Models\Locale;
use Ugarit\Artifacts\L10n\Outcomes\Locale\LanguageFileOutcome;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\LanguageFile\IndexLanguageFilesParcel;
use UnexpectedValueException;

/**
 * Lists the language files of a locale's language.
 */
#[Authorize('view', Locale::class)]
class IndexLanguageFilesCapability extends Capability
{
    public function __construct(protected LanguageFileRepositoryInterface $files) {}

    protected function perform(?IndexLanguageFilesParcel $data = null): Outcome
    {
        $locale = $data?->getModel();

        if (! $locale instanceof Locale) {
            throw new CapabilityException(['locale' => 'Choose a locale.']);
        }

        try {
            return LanguageFileOutcome::fromResult(IndexLanguageFilesResult::SUCCESS, $this->files->catalog($locale));
        } catch (UnexpectedValueException $e) {
            throw new CapabilityException(['locale' => $e->getMessage()], $e->getMessage(), $e);
        }
    }

    protected function failed(Throwable $e): Outcome
    {
        $outcome = LanguageFileOutcome::fromResult(IndexLanguageFilesResult::FAILED);

        return $e instanceof CapabilityException ? $outcome->withErrors($e->errors()) : $outcome;
    }
}
