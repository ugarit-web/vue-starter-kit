<?php

namespace Ugarit\Artifacts\I18n\Http\Resources\Locale\LanguageFile;

use Heritage\Http\Request;
use Heritage\Http\Resources\Json\JsonResource;
use Ugarit\Artifacts\I18n\Localization\LanguageFile;

/**
 * JSON resource representing a language file. Lines are included only when the file was loaded
 * for its page.
 */
class LanguageFileResource extends JsonResource
{
    public static $wrap = null;

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var LanguageFile $file */
        $file = $this->resource;

        return [
            'key' => $file->key,
            'namespace' => $file->namespace,
            'group' => $file->group,
            'locale' => $file->locale,
            'label' => $file->label(),
            'filename' => $file->filename(),
            'lines_count' => count($file->lines()),
            'overridden_count' => count($file->override),
            'lines' => $this->when($file->detailed, fn () => $file->rows()),
            'document' => $this->when($file->detailed, fn () => $file->document()),
        ];
    }
}
