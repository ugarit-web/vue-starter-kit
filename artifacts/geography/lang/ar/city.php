<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the city is referred to across the UI and the feedback messages.
    */

    'name' => 'مدينة',
    'singular' => 'مدينة',
    'plural' => 'مدن',
    'plural_definite' => 'المدن',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'governorate_id' => [
            'label' => 'المحافظة',
            'placeholder' => null,
        ],
        'slug' => [
            'label' => 'المعرّف النصي',
            'placeholder' => null,
        ],
        'postal_code' => [
            'label' => 'الرمز البريدي',
            'placeholder' => null,
        ],
        'name' => [
            'label' => 'الاسم',
            'placeholder' => null,
        ],
        'active' => [
            'label' => 'نشط',
            'placeholder' => null,
        ],
        'created_at' => [
            'label' => 'تاريخ الإنشاء',
            'placeholder' => null,
        ],
        'updated_at' => [
            'label' => 'تاريخ التحديث',
            'placeholder' => null,
        ],
        'force' => [
            'label' => 'حذف نهائي',
            'placeholder' => null,
        ],
    ],
];

