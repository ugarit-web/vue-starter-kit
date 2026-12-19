<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Capabilities\Locale\LanguageFile;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Capabilities\CapabilityException;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\L10n\Contracts\Repositories\LanguageFile\LanguageFileRepositoryInterface;
use Ugarit\Artifacts\L10n\Enums\Locale\Capabilities\LanguageFile\ImportLanguageFileResult;
use Ugarit\Artifacts\L10n\Models\Locale;
use Ugarit\Artifacts\L10n\Outcomes\Locale\LanguageFileOutcome;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\LanguageFile\ImportLanguageFileParcel;
use UnexpectedValueException;

/**
 * Replaces the overlay of one language file from an uploaded document.
 *
 * A line that matches the packaged text is not stored. A packaged line left out of the
 * document loses its overlay and shows the packaged text again.
 */
#[Authorize('update', Locale::class)]
class ImportLanguageFileCapability extends Capability
{
    public function __construct(protected LanguageFileRepositoryInterface $files) {}

    protected function perform(ImportLanguageFileParcel $data): Outcome
    {
        $locale = $data->getModel();

        if (! $locale instanceof Locale || ! is_string($data->key) || $data->key === '' || ! is_array($data->lines)) {
            throw new CapabilityException(['file' => 'Choose a JSON language file.']);
        }

        $errors = $this->files->placeholderErrors($locale, $data->key, $this->stringLines($data->lines));

        if ($errors !== []) {
            throw new CapabilityException($errors);
        }

        try {
            $file = $this->files->replace($locale, $data->key, $data->lines);
        } catch (UnexpectedValueException $e) {
            throw new CapabilityException(['file' => $e->getMessage()], $e->getMessage(), $e);
        }

        return LanguageFileOutcome::fromResult(ImportLanguageFileResult::SUCCESS, $file);
    }

    /**
     * @param  array<string, mixed>  $lines
     * @return array<string, string>
     */
    protected function stringLines(array $lines): array
    {
        $flat = [];

        $walk = function (array $tree, string $prefix = '') use (&$walk, &$flat): void {
            foreach ($tree as $key => $value) {
                $full = $prefix === '' ? (string) $key : $prefix.'.'.$key;

                if (is_array($value)) {
                    $walk($value, $full);

                    continue;
                }

                if (is_string($value) || is_int($value) || is_float($value)) {
                    $flat[$full] = (string) $value;
                }
            }
        };

        $walk($lines);

        return $flat;
    }

    protected function failed(Throwable $e): Outcome
    {
        $outcome = LanguageFileOutcome::fromResult(
            $e instanceof CapabilityException && $e->errors() !== [] && ! isset($e->errors()['file'])
                ? ImportLanguageFileResult::FAILED_PLACEHOLDERS
                : ImportLanguageFileResult::FAILED,
        );

        return $e instanceof CapabilityException ? $outcome->withErrors($e->errors()) : $outcome;
    }
}
