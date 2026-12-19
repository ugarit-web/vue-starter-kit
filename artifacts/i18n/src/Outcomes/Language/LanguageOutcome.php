<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Outcomes\Language;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\I18n\Enums\Language\Capabilities\SaveLanguageResult;
use Ugarit\Artifacts\I18n\Models\Language;

/**
 * The outcome of the Language capabilities.
 *
 * Supplies the Language placeholders of the feedback messages, naming the record from the data.
 */
readonly class LanguageOutcome extends Outcome
{
    /**
     * The Language placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('i18n::language.name'),
            'model_singular' => trans('i18n::language.singular'),
            'model_plural' => trans('i18n::language.plural'),
            'model_plural_definite' => trans('i18n::language.plural_definite'),
            'routeBase' => 'language',
            'entity' => $subject instanceof Language ? $subject->getRouteKey() : null,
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

        if ($this->result !== SaveLanguageResult::SUCCESS || ! $subject instanceof Language) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('language.show', $subject), __('actions.view')),
        ];
    }
}
