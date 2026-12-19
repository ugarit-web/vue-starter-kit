<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the district is referred to across the UI and the feedback messages.
    */

    'name' => 'حي',
    'singular' => 'حي',
    'plural' => 'أحياء',
    'plural_definite' => 'الأحياء',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    | The label and placeholder of each field in forms, tables and validation messages.
    */

    'attributes' => [
        'city_id' => [
            'label' => 'المدينة',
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
