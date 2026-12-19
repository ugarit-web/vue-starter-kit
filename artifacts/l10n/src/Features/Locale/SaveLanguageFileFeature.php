<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Features\Locale;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Features\Feature;
use Heritage\Features\Flow\Call;
use Heritage\Features\Flow\FlowState;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\L10n\Capabilities\Locale\LanguageFile\SaveLanguageLineCapability;
use Ugarit\Artifacts\L10n\Capabilities\Locale\LanguageFile\ShowLanguageFileCapability;
use Ugarit\Artifacts\L10n\Contracts\Repositories\LanguageFile\LanguageFileRepositoryInterface;
use Ugarit\Artifacts\L10n\Enums\Locale\Features\SaveLanguageFileResult;
use Ugarit\Artifacts\L10n\Models\Locale;
use Ugarit\Artifacts\L10n\Outcomes\Locale\LanguageFileOutcome;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\LanguageFile\SaveLanguageLineParcel;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\LanguageFile\ShowLanguageFileParcel;
use Ugarit\Artifacts\L10n\Parcels\Locale\Features\SaveLanguageFileParcel;

/**
 * Saves the lines a form changed, then reloads the file.
 *
 * Omitted keys stay as they are. A null value removes that key's overlay. Every line is
 * checked for placeholders before the first write. The writes are files, so the flow
 * does not open a database transaction.
 */
#[Authorize('update', Locale::class)]
class SaveLanguageFileFeature extends Feature
{
    public function __construct(protected LanguageFileRepositoryInterface $files) {}

    protected function perform(SaveLanguageFileParcel $data): Outcome
    {
        $locale = $data->getModel();

        if (! $locale instanceof Locale || ! is_string($data->key) || $data->key === '') {
            return LanguageFileOutcome::fromResult(SaveLanguageFileResult::FAILED)
                ->withErrors(['file' => 'This language file does not exist.']);
        }

        $lines = $this->lines($data->lines ?? []);
        $errors = $this->files->placeholderErrors($locale, $data->key, $lines);

        if ($errors !== []) {
            return LanguageFileOutcome::fromResult(SaveLanguageFileResult::FAILED_PLACEHOLDERS)->withErrors($errors);
        }

        return $this->flow(LanguageFileOutcome::class, SaveLanguageFileResult::FAILED)
            ->withoutTransaction()
            ->each('lines', $lines,
                fn (?string $value, string $line) => Call::to(
                    SaveLanguageLineCapability::class,
                    (new SaveLanguageLineParcel(key: $data->key, line: $line, value: $value))->setModel($locale),
                )->failWith(SaveLanguageFileResult::FAILED_LINE),
                errorKey: 'lines.{key}',
            )
            ->step('file', ShowLanguageFileCapability::class,
                fn () => (new ShowLanguageFileParcel(key: $data->key))->setModel($locale))
            ->finish(fn (FlowState $state) => LanguageFileOutcome::fromResult(
                SaveLanguageFileResult::SUCCESS,
                $state->file,
            ));
    }

    /**
     * @param  list<array<string, mixed>>|array<string, mixed>  $lines
     * @return array<string, string|null>
     */
    protected function lines(array $lines): array
    {
        $mapped = [];

        foreach ($lines as $key => $line) {
            if (is_array($line)) {
                $name = $line['key'] ?? null;
                $value = $line['value'] ?? null;
            } else {
                $name = $key;
                $value = $line;
            }

            if (! is_string($name) || $name === '') {
                continue;
            }

            $mapped[$name] = is_string($value) || $value === null ? $value : (is_scalar($value) ? (string) $value : null);
        }

        return $mapped;
    }
}
