<?php

return [
    'brand' => 'SchoolAI',

    'home' => [
        'title' => 'SchoolAI',
        'kicker' => 'SchoolAI',
        'heading' => 'مرحبًا بك',
        'note' => 'الصفحة الرئيسية متصلة بالفعل بملفات CSS وJavaScript عبر Vite.',
    ],

    'auth' => [
        'navigation' => [
            'login' => 'تسجيل الدخول',
            'toggle' => 'فتح خيارات تسجيل الدخول',
            'guru' => 'المعلم',
            'guru_description' => 'تسجيل الدخول بحساب Google مسجل.',
            'murid' => 'الطالب',
            'murid_description' => 'تسجيل الدخول بمعرّف الطالب وكلمة المرور.',
        ],
        'portal' => [
            'title' => 'تسجيل الدخول',
            'heading' => 'اختر نوع الحساب',
            'description' => 'اختر المعلم أو الطالب للانتقال إلى صفحة تسجيل الدخول المناسبة.',
            'choices_label' => 'خيارات نوع الحساب',
            'back_choices' => 'العودة إلى خيارات تسجيل الدخول',
        ],
        'login' => [
            'title' => 'تسجيل الدخول',
            'heading' => 'تسجيل الدخول',
            'description' => 'سجّل الدخول باستخدام حساب Google للمتابعة.',
            'google_button' => 'المتابعة باستخدام Google',
            'back_home' => 'العودة إلى الصفحة الرئيسية',
        ],

        'guru_login' => [
            'title' => 'تسجيل دخول المعلم',
            'heading' => 'تسجيل دخول المعلم',
            'description' => 'استخدم حساب Google الذي سجلته المدرسة مسبقًا.',
            'google_button' => 'المتابعة باستخدام Google',
            'loading' => 'جارٍ الاتصال…',
        ],

        'student_login' => [
            'title' => 'تسجيل دخول الطالب',
            'heading' => 'تسجيل دخول الطالب',
            'description' => 'استخدم معرّف الطالب وكلمة المرور المقدمة من المدرسة.',
            'student_id' => 'معرّف الطالب',
            'password' => 'كلمة المرور',
            'submit' => 'تسجيل الدخول',
            'loading' => 'جارٍ التحقق…',
            'locked_countdown' => 'أعد المحاولة بعد :seconds ثانية',
        ],

        'account' => [
            'title' => 'المحتوى غير متاح حتى الآن',
            'status' => 'مستخدم عادي',
            'heading' => 'المحتوى غير متاح هنا حتى الآن',
            'description' => 'تم تسجيل دخولك بنجاح كمستخدم عادي. لوحة الإدارة غير متاحة لهذا الحساب.',
            'logout' => 'تسجيل الخروج',
        ],

        'errors' => [
            'google_failed' => 'فشل تسجيل الدخول باستخدام Google. يرجى المحاولة مرة أخرى.',
            'google_missing_email' => 'لا يحتوي حساب Google على عنوان بريد إلكتروني صالح للاستخدام.',
            'google_unverified_email' => 'لم يتم التحقق من عنوان البريد الإلكتروني في حساب Google.',
            'google_identity_conflict' => 'هوية Google لا تتطابق مع الحساب المسجل. يرجى التواصل مع المسؤول.',
            'account_disabled' => 'تم تعطيل هذا الحساب. يرجى التواصل مع المسؤول.',
            'access_unavailable' => 'هذا الحساب غير مسجل أو لا يملك صلاحية الوصول.',
            'student_credentials' => 'معرّف الطالب أو كلمة المرور غير صحيحة.',
            'student_locked' => 'محاولات كثيرة جدًا. أعد المحاولة بعد دقيقة.',
            'login_failed' => 'فشل تسجيل الدخول. يرجى المحاولة مرة أخرى.',
            'network' => 'تعذر الاتصال بالخدمة. يرجى المحاولة مرة أخرى.',
        ],

        'success' => [
            'logged_in' => 'تم تسجيل الدخول بنجاح.',
            'logged_out' => 'تم تسجيل الخروج بنجاح.',
        ],

        'erapor' => [
            'label' => 'e-Rapor SD',
            'cta' => 'فتح e-Rapor SD',
        ],
    ],

    'dashboard' => [
        'title' => 'لوحة التحكم',
        'heading' => 'مرحبًا بك',
        'logout' => 'تسجيل الخروج',
    ],
];
