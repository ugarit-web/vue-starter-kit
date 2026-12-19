<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Signals;

/**
 * Class LocaleChangedSignal
 *
 * Domain event signal dispatched when a user switches the active locale.
 */
readonly class LocaleChangedSignal
{
    /**
     * Initialize the signal with the new and the previous locale codes ("ar", "ar-SA").
     *
     * @param  string  $newLocale  The newly activated locale code.
     * @param  string|null  $previousLocale  The previously active locale code.
     */
    public function __construct(
        public string $newLocale,
        public ?string $previousLocale = null,
    ) {}
}
