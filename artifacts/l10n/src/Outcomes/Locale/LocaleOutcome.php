<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Outcomes\Locale;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\L10n\Enums\Locale\Capabilities\SaveLocaleResult;
use Ugarit\Artifacts\L10n\Models\Locale;

/**
 * The outcome of the Locale capabilities.
 *
 * Supplies the Locale placeholders of the feedback messages, naming the record from the data.
 */
readonly class LocaleOutcome extends Outcome
{
    /**
     * The Locale placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('l10n::locale.name'),
            'model_singular' => trans('l10n::locale.singular'),
            'model_plural' => trans('l10n::locale.plural'),
            'model_plural_definite' => trans('l10n::locale.plural_definite'),
            'routeBase' => 'locale',
            'entity' => $subject instanceof Locale ? $subject->getRouteKey() : null,
        ];
    }

    /**
     * Offer to view the record once it is saved.
     *
     * @return array<int, Action>
     */
    public function actions(): array
    {
        $subject = $this->subject();

        if ($this->result !== SaveLocaleResult::SUCCESS || ! $subject instanceof Locale) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('locale.show', $subject), __('actions.view')),
        ];
    }
}
