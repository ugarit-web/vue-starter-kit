<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Capabilities\Locale\LanguageFile;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Capabilities\CapabilityException;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\L10n\Contracts\Repositories\LanguageFile\LanguageFileRepositoryInterface;
use Ugarit\Artifacts\L10n\Enums\Locale\Capabilities\LanguageFile\ShowLanguageFileResult;
use Ugarit\Artifacts\L10n\Models\Locale;
use Ugarit\Artifacts\L10n\Outcomes\Locale\LanguageFileOutcome;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\LanguageFile\ShowLanguageFileParcel;
use UnexpectedValueException;

/**
 * Loads one language file with its lines.
 */
#[Authorize('view', Locale::class)]
class ShowLanguageFileCapability extends Capability
{
    public function __construct(protected LanguageFileRepositoryInterface $files) {}

    protected function perform(ShowLanguageFileParcel $data): Outcome
    {
        $locale = $data->getModel();

        if (! $locale instanceof Locale || ! is_string($data->key) || $data->key === '') {
            throw new CapabilityException(['file' => 'This language file does not exist.']);
        }

        try {
            $file = $this->files->find($locale, $data->key);
        } catch (UnexpectedValueException $e) {
            throw new CapabilityException(['locale' => $e->getMessage()], $e->getMessage(), $e);
        }

        if ($file === null) {
            throw new CapabilityException(['file' => 'This language file does not exist.']);
        }

        return LanguageFileOutcome::fromResult(ShowLanguageFileResult::SUCCESS, $file);
    }

    protected function failed(Throwable $e): Outcome
    {
        $outcome = LanguageFileOutcome::fromResult(ShowLanguageFileResult::FAILED);

        return $e instanceof CapabilityException ? $outcome->withErrors($e->errors()) : $outcome;
    }
}
