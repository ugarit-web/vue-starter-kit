<?php

declare(strict_types=1);

use Heritage\Support\Facades\Route;
use Ugarit\Artifacts\I18n\Http\Controllers\Artifact\ArtifactController;
use Ugarit\Artifacts\I18n\Http\Controllers\Language\Capabilities\LanguageController as LanguageCapabilitiesController;
use Ugarit\Artifacts\I18n\Http\Controllers\Language\Capabilities\LanguageTranslationController as LanguageTranslationCapabilitiesController;
use Ugarit\Artifacts\I18n\Http\Controllers\Language\Features\LanguageController as LanguageFeaturesController;

Route::middleware(['web', 'auth'])->prefix('panel/artifact/i18n')->group(function () {
    Route::get('/', [ArtifactController::class, 'show'])->name('i18n.artifact.show');

    Route::resource('language', LanguageCapabilitiesController::class);

    Route::resource('language-feature', LanguageFeaturesController::class)
        ->only(['store', 'update'])
        ->parameters(['language-feature' => 'language']);

    Route::resource('{language}/language-translation', LanguageTranslationCapabilitiesController::class)
        ->only(['store', 'update', 'destroy'])
        ->scoped(['language_translation' => 'id']);
});
