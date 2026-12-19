<?php

namespace Ugarit\Artifacts\L10n\Policies\Locale;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\L10n\Models\Locale;

/**
 * Who may do what with Locale records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class LocalePolicy
{
    /**
     * List Locale records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a Locale.
     *
     * @param  Actor  $actor
     * @param  Locale  $locale
     * @return bool
     */
    public function view(Actor $actor, Locale $locale): bool
    {
        return true;
    }

    /**
     * Create a Locale.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a Locale.
     *
     * @param  Actor  $actor
     * @param  Locale  $locale
     * @return bool
     */
    public function update(Actor $actor, Locale $locale): bool
    {
        return true;
    }

    /**
     * Save a Locale: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  Locale|null  $locale
     * @return bool
     */
    public function save(Actor $actor, ?Locale $locale = null): bool
    {
        return $locale === null ? $this->create($actor) : $this->update($actor, $locale);
    }

    /**
     * Delete a Locale.
     *
     * @param  Actor  $actor
     * @param  Locale  $locale
     * @return bool
     */
    public function delete(Actor $actor, Locale $locale): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted Locale.
     *
     * @param  Actor  $actor
     * @param  Locale  $locale
     * @return bool
     */
    public function restore(Actor $actor, Locale $locale): bool
    {
        return true;
    }

    /**
     * Permanently delete a Locale.
     *
     * @param  Actor  $actor
     * @param  Locale  $locale
     * @return bool
     */
    public function forceDelete(Actor $actor, Locale $locale): bool
    {
        return true;
    }

    /**
     * Add, edit or delete the translations of Locale records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function translate(Actor $actor): bool
    {
        return true;
    }
}
