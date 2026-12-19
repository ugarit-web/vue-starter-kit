<?php

namespace Ugarit\Artifacts\L10n\Traits;

use Heritage\Database\Eloquent\Relations\BelongsTo;
use Ugarit\Artifacts\L10n\Models\Locale;

trait HasLocale
{
    /**
     * Get the locale associated with the model.
     */
    public function locale(): BelongsTo
    {
        return $this->belongsTo(Locale::class);
    }
}
