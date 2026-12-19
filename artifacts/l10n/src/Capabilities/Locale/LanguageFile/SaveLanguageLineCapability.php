<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Capabilities\Locale\LanguageFile;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Capabilities\CapabilityException;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\L10n\Contracts\Repositories\LanguageFile\LanguageFileRepositoryInterface;
use Ugarit\Artifacts\L10n\Enums\Locale\Capabilities\LanguageFile\SaveLanguageLineResult;
use Ugarit\Artifacts\L10n\Models\Locale;
use Ugarit\Artifacts\L10n\Outcomes\Locale\LanguageFileOutcome;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\LanguageFile\SaveLanguageLineParcel;
use UnexpectedValueException;

/**
 * Saves one line of a language file. A null value removes the overlay for that key.
 */
#[Authorize('update', Locale::class)]
class SaveLanguageLineCapability extends Capability
{
    public function __construct(protected LanguageFileRepositoryInterface $files) {}

    protected function perform(SaveLanguageLineParcel $data): Outcome
    {
        $locale = $data->getModel();

        if (! $locale instanceof Locale || ! is_string($data->key) || $data->key === '' || ! is_string($data->line) || $data->line === '') {
            throw new CapabilityException(['line' => 'Choose a line.']);
        }

        try {
            $file = $this->files->saveLine($locale, $data->key, $data->line, $data->value);
        } catch (UnexpectedValueException $e) {
            throw new CapabilityException(
                ['lines.'.$data->line => $e->getMessage()],
                $e->getMessage(),
                $e,
            );
        }

        return LanguageFileOutcome::fromResult(SaveLanguageLineResult::SUCCESS, $file);
    }

    protected function failed(Throwable $e): Outcome
    {
        $outcome = LanguageFileOutcome::fromResult(SaveLanguageLineResult::FAILED);

        return $e instanceof CapabilityException ? $outcome->withErrors($e->errors()) : $outcome;
    }
}
