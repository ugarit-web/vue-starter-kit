<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the user is referred to across the UI and the feedback messages.
    */

    'name' => 'مستخدم',
    'singular' => 'مستخدم',
    'plural' => 'مستخدمين',
    'plural_definite' => 'المستخدمين',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    | The label and placeholder of each field in forms, tables and validation messages.
    */

    'attributes' => [
        'name' => [
            'label' => 'الاسم',
            'placeholder' => null,
        ],

        'email' => [
            'label' => 'البريد الإلكتروني',
            'placeholder' => null,
        ],

        'password' => [
            'label' => 'كلمة المرور',
            'placeholder' => null,
        ],

        'email_verified_at' => [
            'label' => 'تاريخ التحقق من البريد',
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
