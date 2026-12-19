<?php

namespace Ugarit\Artifacts\L10n\Http\Controllers\Locale\Capabilities;

use Heritage\Routing\Controller;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Ugarit\Artifacts\L10n\Capabilities\Locale\LanguageFile\ImportLanguageFileCapability;
use Ugarit\Artifacts\L10n\Capabilities\Locale\LanguageFile\IndexLanguageFilesCapability;
use Ugarit\Artifacts\L10n\Capabilities\Locale\LanguageFile\ShowLanguageFileCapability;
use Ugarit\Artifacts\L10n\Http\Requests\Locale\Capabilities\LanguageFile\ImportLanguageFileRequest;
use Ugarit\Artifacts\I18n\Http\Resources\Locale\LanguageFile\LanguageFileResource;
use Ugarit\Artifacts\I18n\Http\Resources\Locale\LocaleResource;
use Ugarit\Artifacts\L10n\Localization\LanguageFile;
use Ugarit\Artifacts\L10n\Models\Locale;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\LanguageFile\ImportLanguageFileParcel;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\LanguageFile\IndexLanguageFilesParcel;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\LanguageFile\ShowLanguageFileParcel;

/**
 * Handles listing, showing, downloading and importing a locale's language files.
 */
class LanguageFileController extends Controller
{
    /**
     * List the language files of the locale's language.
     */
    public function index(Locale $locale)
    {
        return $this->page(
            IndexLanguageFilesCapability::class,
            (new IndexLanguageFilesParcel())->setModel($locale),
            'l10n::locale/files/Index',
            LanguageFileResource::class,
            ['locale' => LocaleResource::make($locale)->resolve()],
        );
    }

    /**
     * Show one language file and its lines.
     */
    public function show(Locale $locale, string $file)
    {
        return $this->page(
            ShowLanguageFileCapability::class,
            (new ShowLanguageFileParcel(key: $file))->setModel($locale),
            'l10n::locale/files/Show',
            LanguageFileResource::class,
            ['locale' => LocaleResource::make($locale)->resolve()],
        );
    }

    /**
     * Download the file as the JSON document an upload sends back.
     */
    public function download(Locale $locale, string $file): StreamedResponse
    {
        $outcome = $this->run(
            ShowLanguageFileCapability::class,
            (new ShowLanguageFileParcel(key: $file))->setModel($locale),
        );

        $languageFile = $outcome->data();

        if ($outcome->isFailure() || ! $languageFile instanceof LanguageFile) {
            abort(404);
        }

        $document = $languageFile->document();

        return response()->streamDownload(function () use ($document) {
            echo json_encode($document, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
        }, $languageFile->filename(), [
            'Content-Type' => 'application/json; charset=UTF-8',
        ]);
    }

    /**
     * Replace the file's overlay from an uploaded JSON document.
     */
    public function upload(ImportLanguageFileRequest $request, Locale $locale, string $file)
    {
        $decoded = json_decode((string) file_get_contents($request->file('file')->getRealPath()), true);

        if (! is_array($decoded)) {
            return back()->withErrors(['file' => 'The file is not JSON.']);
        }

        $lines = isset($decoded['lines']) && is_array($decoded['lines']) ? $decoded['lines'] : $decoded;

        if (isset($decoded['lines']) && is_array($decoded['lines'])) {
            $current = $this->run(
                ShowLanguageFileCapability::class,
                (new ShowLanguageFileParcel(key: $file))->setModel($locale),
            )->data();

            if ($current instanceof LanguageFile) {
                $namespace = $decoded['namespace'] ?? null;
                $group = $decoded['group'] ?? null;
                $code = $decoded['locale'] ?? null;

                if (($namespace !== null && $namespace !== $current->namespace)
                    || ($group !== null && $group !== $current->group)
                    || ($code !== null && $code !== $current->locale)) {
                    return back()->withErrors(['file' => 'This JSON belongs to another language file.']);
                }
            }
        }

        return $this->back(
            ImportLanguageFileCapability::class,
            (new ImportLanguageFileParcel(key: $file, lines: $lines))->setModel($locale),
            LanguageFileResource::class,
        );
    }
}
