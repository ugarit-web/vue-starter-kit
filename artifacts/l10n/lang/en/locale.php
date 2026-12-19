<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the locale is referred to across the UI and the feedback messages.
    */

    'name' => 'Locale',
    'singular' => 'Locale',
    'plural' => 'Locales',
    'plural_definite' => 'The Locales',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    | The label and placeholder of each field in forms, tables and validation messages.
    */

    'attributes' => [
        'code' => [
            'label' => 'Code',
            'placeholder' => null,
        ],

        'language_id' => [
            'label' => 'Language',
            'placeholder' => null,
        ],

        'country_id' => [
            'label' => 'Country',
            'placeholder' => null,
        ],

        'default' => [
            'label' => 'Default',
            'placeholder' => null,
        ],

        'active' => [
            'label' => 'Active',
            'placeholder' => null,
        ],

        'name' => [
            'label' => 'Name',
            'placeholder' => null,
        ],

        'created_at' => [
            'label' => 'Created At',
            'placeholder' => null,
        ],

        'updated_at' => [
            'label' => 'Updated At',
            'placeholder' => null,
        ],

        'force' => [
            'label' => 'Force',
            'placeholder' => null,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Settings
    |--------------------------------------------------------------------------
    | The locale settings page of the user.
    */

    'files' => [
        'name' => 'Language file',
        'plural' => 'Language files',
        'tab' => 'Language files',
        'shared' => 'These files belong to :language. Every locale of that language uses them.',
        'empty' => 'No language files for this language.',
        'lines' => 'Lines',
        'edited' => 'Edited',
        'download' => 'Download JSON',
        'upload' => 'Replace from JSON',
        'save' => 'Save lines',
        'key' => 'Key',
        'value' => 'Value',
        'placeholders' => 'Placeholders',
        'original' => 'Original',
        'search' => 'Search keys or text',
        'search_hint' => 'The edited lines are listed. Search to open the others.',
        'revert' => 'Use the original',
        'missing' => 'Keep every placeholder. A removed :model or similar name is rejected.',
        'plural_warning' => 'The number of plural segments changed.',
        'back' => 'Back to the locale',
    ],

    'settings' => [
        'title' => 'Language settings',
        'description' => 'Choose the language and direction of the application interface',
        'nav' => 'Language',
        'current' => 'Current',
        'empty' => 'No active locales.',
    ],
];
