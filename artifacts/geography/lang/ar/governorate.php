<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the governorate is referred to across the UI and the feedback messages.
    */

    'name' => 'محافظة',
    'singular' => 'محافظة',
    'plural' => 'محافظات',
    'plural_definite' => 'المحافظات',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'country_id' => [
            'label' => 'الدولة',
            'placeholder' => null,
        ],
        'slug' => [
            'label' => 'المعرّف النصي',
            'placeholder' => null,
        ],
        'code' => [
            'label' => 'الرمز',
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

