<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the locale is referred to across the UI and the feedback messages.
    */

    'name' => 'إعداد محلي',
    'singular' => 'إعداد محلي',
    'plural' => 'إعدادات محلية',
    'plural_definite' => 'الإعدادات المحلية',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    | The label and placeholder of each field in forms, tables and validation messages.
    */

    'attributes' => [
        'code' => [
            'label' => 'الرمز',
            'placeholder' => null,
        ],

        'language_id' => [
            'label' => 'اللغة',
            'placeholder' => null,
        ],

        'country_id' => [
            'label' => 'الدولة',
            'placeholder' => null,
        ],

        'default' => [
            'label' => 'افتراضي',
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

        'name' => [
            'label' => 'الاسم',
            'placeholder' => null,
        ],

        'updated_at' => [
            'label' => 'تاريخ التحديث',
            'placeholder' => null,
        ],

        'force' => [
            'label' => 'نهائياً',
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
        'name' => 'ملف لغة',
        'plural' => 'ملفات اللغات',
        'tab' => 'ملفات اللغات',
        'shared' => 'هذه الملفات تتبع اللغة :language. كل محليات هذه اللغة تستخدمها.',
        'empty' => 'لا توجد ملفات لهذه اللغة.',
        'lines' => 'الأسطر',
        'edited' => 'معدّل',
        'download' => 'تنزيل JSON',
        'upload' => 'استبدال من JSON',
        'save' => 'حفظ الأسطر',
        'key' => 'المفتاح',
        'value' => 'القيمة',
        'placeholders' => 'المتغيرات',
        'original' => 'الأصل',
        'search' => 'ابحث في المفاتيح أو النص',
        'search_hint' => 'تظهر الأسطر المعدّلة. ابحث لإظهار البقية.',
        'revert' => 'استخدم الأصل',
        'missing' => 'أبقِ كل المتغيرات. حذف اسم مثل :model يُرفض.',
        'plural_warning' => 'تغيّر عدد مقاطع الجمع.',
        'back' => 'العودة إلى المحلية',
    ],

    'settings' => [
        'title' => 'إعدادات اللغة',
        'description' => 'اختر لغة واجهة التطبيق واتجاهها',
        'nav' => 'اللغة',
        'current' => 'الحالية',
        'empty' => 'لا توجد محليات مفعّلة.',
    ],
];
