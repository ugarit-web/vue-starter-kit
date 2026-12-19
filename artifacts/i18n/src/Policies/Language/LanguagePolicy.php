<?php

namespace Ugarit\Artifacts\I18n\Policies\Language;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\I18n\Models\Language;

/**
 * Who may do what with Language records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class LanguagePolicy
{
    /**
     * List Language records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a Language.
     *
     * @param  Actor  $actor
     * @param  Language  $language
     * @return bool
     */
    public function view(Actor $actor, Language $language): bool
    {
        return true;
    }

    /**
     * Create a Language.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a Language.
     *
     * @param  Actor  $actor
     * @param  Language  $language
     * @return bool
     */
    public function update(Actor $actor, Language $language): bool
    {
        return true;
    }

    /**
     * Save a Language: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  Language|null  $language
     * @return bool
     */
    public function save(Actor $actor, ?Language $language = null): bool
    {
        return $language === null ? $this->create($actor) : $this->update($actor, $language);
    }

    /**
     * Delete a Language.
     *
     * @param  Actor  $actor
     * @param  Language  $language
     * @return bool
     */
    public function delete(Actor $actor, Language $language): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted Language.
     *
     * @param  Actor  $actor
     * @param  Language  $language
     * @return bool
     */
    public function restore(Actor $actor, Language $language): bool
    {
        return true;
    }

    /**
     * Permanently delete a Language.
     *
     * @param  Actor  $actor
     * @param  Language  $language
     * @return bool
     */
    public function forceDelete(Actor $actor, Language $language): bool
    {
        return true;
    }

    /**
     * Add, edit or delete the translations of Language records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function translate(Actor $actor): bool
    {
        return true;
    }
}
