<?php

declare(strict_types=1);

use Heritage\Support\Facades\Route;
use Ugarit\Artifacts\L10n\Http\Controllers\Artifact\ArtifactController;
use Ugarit\Artifacts\L10n\Http\Controllers\Locale\Capabilities\LanguageFileController as LanguageFileCapabilitiesController;
use Ugarit\Artifacts\L10n\Http\Controllers\Locale\Capabilities\LocaleController as LocaleCapabilitiesController;
use Ugarit\Artifacts\L10n\Http\Controllers\Locale\Capabilities\LocaleTranslationController as LocaleTranslationCapabilitiesController;
use Ugarit\Artifacts\L10n\Http\Controllers\Locale\Features\LanguageFileController as LanguageFileFeaturesController;
use Ugarit\Artifacts\L10n\Http\Controllers\Locale\Features\LocaleController as LocaleFeaturesController;
use Ugarit\Artifacts\L10n\Http\Controllers\Settings\LocaleController as SettingsLocaleController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('settings/locale', [SettingsLocaleController::class, 'edit'])->name('setting.locale.edit');
    Route::post('settings/locale', [SettingsLocaleController::class, 'set'])->name('setting.locale.set');
});

Route::middleware(['web', 'auth'])->prefix('panel/artifact/l10n')->group(function () {
    Route::get('/', [ArtifactController::class, 'show'])->name('l10n.artifact.show');

    Route::resource('locale', LocaleCapabilitiesController::class);

    Route::resource('locale-feature', LocaleFeaturesController::class)
        ->only(['store', 'update'])
        ->parameters(['locale-feature' => 'locale']);

    Route::resource('{locale}/locale-translation', LocaleTranslationCapabilitiesController::class)
        ->only(['store', 'update', 'destroy'])
        ->scoped(['locale_translation' => 'id']);

    Route::get('{locale}/language-file', [LanguageFileCapabilitiesController::class, 'index'])
        ->name('locale.language-file.index');

    Route::get('{locale}/language-file/{file}/export', [LanguageFileCapabilitiesController::class, 'download'])
        ->name('locale.language-file.download')
        ->where('file', '[A-Za-z0-9_.]+');

    Route::post('{locale}/language-file/{file}/import', [LanguageFileCapabilitiesController::class, 'upload'])
        ->name('locale.language-file.upload')
        ->where('file', '[A-Za-z0-9_.]+');

    Route::get('{locale}/language-file/{file}', [LanguageFileCapabilitiesController::class, 'show'])
        ->name('locale.language-file.show')
        ->where('file', '[A-Za-z0-9_.]+');

    Route::put('{locale}/language-file-feature/{file}', [LanguageFileFeaturesController::class, 'update'])
        ->name('locale.language-file-feature.update')
        ->where('file', '[A-Za-z0-9_.]+');
});
