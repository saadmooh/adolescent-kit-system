<?php

$ratingOptions = [
    'ممتاز',
    'جيد',
    'متوسط',
    'دون المتوسط',
    'غير مرض',
];

return [
    /*
    |--------------------------------------------------------------------------
    | بلديات ولاية أدرار (01) — التقسيم الإداري الرسمي (16 بلدية / 6 دوائر)
    |--------------------------------------------------------------------------
    */
    'communes' => [
        ['code' => '0101', 'name' => 'أدرار', 'daira' => 'أدرار'],
        ['code' => '0103', 'name' => 'أولاد أحمد تيمي', 'daira' => 'أدرار'],
        ['code' => '0104', 'name' => 'بودة', 'daira' => 'أدرار'],

        ['code' => '0106', 'name' => 'تسابيت', 'daira' => 'تسابيت'],
        ['code' => '0107', 'name' => 'السبع', 'daira' => 'تسابيت'],

        ['code' => '0102', 'name' => 'تامست', 'daira' => 'فنوغيل'],
        ['code' => '0108', 'name' => 'فنوغيل', 'daira' => 'فنوغيل'],
        ['code' => '0110', 'name' => 'تامنطيت', 'daira' => 'فنوغيل'],

        ['code' => '0111', 'name' => 'زاوية كنتة', 'daira' => 'زاوية كنتة'],
        ['code' => '0112', 'name' => 'إن زغمير', 'daira' => 'زاوية كنتة'],

        ['code' => '0105', 'name' => 'رقان', 'daira' => 'رقان'],
        ['code' => '0114', 'name' => 'سالي', 'daira' => 'رقان'],

        ['code' => '0109', 'name' => 'أولف', 'daira' => 'أولف'],
        ['code' => '0113', 'name' => 'تيمقتن', 'daira' => 'أولف'],
        ['code' => '0115', 'name' => 'أقبلي', 'daira' => 'أولف'],
        ['code' => '0116', 'name' => 'تيت', 'daira' => 'أولف'],
    ],

    /*
    |--------------------------------------------------------------------------
    | البريد الإلكتروني الذي تُرسل إليه كل مشاركة جديدة
    |--------------------------------------------------------------------------
    */
    'notify_email' => env('SURVEY_NOTIFY_EMAIL', 'boudjemaa0180@gmail.com'),

    /*
    |--------------------------------------------------------------------------
    | المسار السري المعقد للوحة النتائج وتصدير البيانات (بدون تسجيل دخول)
    |--------------------------------------------------------------------------
    */
    'results_path' => env('SURVEY_RESULTS_PATH', 'r-906c2a930d113f0e1a8677e8cd833c91'),

    /*
    |--------------------------------------------------------------------------
    | إعدادات العمر المسموح به
    |--------------------------------------------------------------------------
    */
    'age' => [
        'min' => 10,
        'max' => 100,
    ],

    /*
    |--------------------------------------------------------------------------
    | خيارات التقييم المعتمدة
    |--------------------------------------------------------------------------
    */
    'rating_options' => $ratingOptions,

    /*
    |--------------------------------------------------------------------------
    | أسئلة الاستبيان — 5 محاور (20 عنصراً) + سؤال أخير مفتوح
    |--------------------------------------------------------------------------
    */
    'questions' => [
        // 1. التحضير والتنظيم
        [
            'key' => 'prep_plan_clarity',
            'section' => '1. التحضير والتنظيم',
            'title' => 'وضوح خطة الحركة الانتخابية قبل الانطلاق',
            'description' => null,
            'type' => 'single',
            'required' => true,
            'options' => $ratingOptions,
            'is_rating' => true,
        ],
        [
            'key' => 'prep_candidates_selection',
            'section' => '1. التحضير والتنظيم',
            'title' => 'اختيار المترشحين من حيث الكفاءة والقبول الشعبي',
            'description' => null,
            'type' => 'single',
            'required' => true,
            'options' => $ratingOptions,
            'is_rating' => true,
        ],
        [
            'key' => 'prep_tasks_distribution',
            'section' => '1. التحضير والتنظيم',
            'title' => 'توزيع المهام على المناضلين بوضوح',
            'description' => null,
            'type' => 'single',
            'required' => true,
            'options' => $ratingOptions,
            'is_rating' => true,
        ],
        [
            'key' => 'prep_logistics',
            'section' => '1. التحضير والتنظيم',
            'title' => 'توفر الإمكانيات المادية واللوجستية',
            'description' => null,
            'type' => 'single',
            'required' => true,
            'options' => $ratingOptions,
            'is_rating' => true,
        ],

        // 2. الحملة الانتخابية
        [
            'key' => 'camp_program_quality',
            'section' => '2. الحملة الانتخابية',
            'title' => 'جودة البرنامج الانتخابي وملاءمته لانشغالات المواطن',
            'description' => null,
            'type' => 'single',
            'required' => true,
            'options' => $ratingOptions,
            'is_rating' => true,
        ],
        [
            'key' => 'camp_field_activity',
            'section' => '2. الحملة الانتخابية',
            'title' => 'نشاط الحملة الميدانية (تجمعات، زيارات، لقاءات جوارية)',
            'description' => null,
            'type' => 'single',
            'required' => true,
            'options' => $ratingOptions,
            'is_rating' => true,
        ],
        [
            'key' => 'camp_social_media',
            'section' => '2. الحملة الانتخابية',
            'title' => 'استعمال وسائل التواصل الاجتماعي والإعلام',
            'description' => null,
            'type' => 'single',
            'required' => true,
            'options' => $ratingOptions,
            'is_rating' => true,
        ],
        [
            'key' => 'camp_design_message',
            'section' => '2. الحملة الانتخابية',
            'title' => 'تصميم الملصقات والمنشورات ووضوح الرسالة',
            'description' => null,
            'type' => 'single',
            'required' => true,
            'options' => $ratingOptions,
            'is_rating' => true,
        ],

        // 3. التواصل مع المواطن
        [
            'key' => 'comm_persuasion',
            'section' => '3. التواصل مع المواطن',
            'title' => 'قدرة المترشحين على الإقناع والحوار',
            'description' => null,
            'type' => 'single',
            'required' => true,
            'options' => $ratingOptions,
            'is_rating' => true,
        ],
        [
            'key' => 'comm_listening',
            'section' => '3. التواصل مع المواطن',
            'title' => 'الاستماع لانشغالات المواطنين والرد عليها',
            'description' => null,
            'type' => 'single',
            'required' => true,
            'options' => $ratingOptions,
            'is_rating' => true,
        ],
        [
            'key' => 'comm_presence',
            'section' => '3. التواصل مع المواطن',
            'title' => 'حضور الحركة في الأحياء والقصور',
            'description' => null,
            'type' => 'single',
            'required' => true,
            'options' => $ratingOptions,
            'is_rating' => true,
        ],
        [
            'key' => 'comm_youth_women',
            'section' => '3. التواصل مع المواطن',
            'title' => 'استقطاب الشباب والنساء',
            'description' => null,
            'type' => 'single',
            'required' => true,
            'options' => $ratingOptions,
            'is_rating' => true,
        ],

        // 4. انضباط المناضلين
        [
            'key' => 'disc_attendance',
            'section' => '4. انضباط المناضلين',
            'title' => 'التزام المناضلين بالحضور والمشاركة الفعلية',
            'description' => null,
            'type' => 'single',
            'required' => true,
            'options' => $ratingOptions,
            'is_rating' => true,
        ],
        [
            'key' => 'disc_ethics',
            'section' => '4. انضباط المناضلين',
            'title' => 'احترام أخلاقيات الحملة وعدم الإساءة للمنافسين',
            'description' => null,
            'type' => 'single',
            'required' => true,
            'options' => $ratingOptions,
            'is_rating' => true,
        ],
        [
            'key' => 'disc_teamwork',
            'section' => '4. انضباط المناضلين',
            'title' => 'العمل الجماعي وروح الفريق داخل الحركة',
            'description' => null,
            'type' => 'single',
            'required' => true,
            'options' => $ratingOptions,
            'is_rating' => true,
        ],
        [
            'key' => 'disc_conflicts',
            'section' => '4. انضباط المناضلين',
            'title' => 'التعامل مع الخلافات الداخلية أثناء الحملة',
            'description' => null,
            'type' => 'single',
            'required' => true,
            'options' => $ratingOptions,
            'is_rating' => true,
        ],

        // 5. يوم الاقتراع والنتائج
        [
            'key' => 'poll_monitoring',
            'section' => '5. يوم الاقتراع والنتائج',
            'title' => 'تنظيم مراقبة مكاتب التصويت',
            'description' => null,
            'type' => 'single',
            'required' => true,
            'options' => $ratingOptions,
            'is_rating' => true,
        ],
        [
            'key' => 'poll_mobilization',
            'section' => '5. يوم الاقتراع والنتائج',
            'title' => 'تعبئة الناخبين يوم الاقتراع',
            'description' => null,
            'type' => 'single',
            'required' => true,
            'options' => $ratingOptions,
            'is_rating' => true,
        ],
        [
            'key' => 'poll_results_appeals',
            'section' => '5. يوم الاقتراع والنتائج',
            'title' => 'سرعة جمع النتائج والتعامل مع الطعون إن وجدت',
            'description' => null,
            'type' => 'single',
            'required' => true,
            'options' => $ratingOptions,
            'is_rating' => true,
        ],
        [
            'key' => 'poll_satisfaction',
            'section' => '5. يوم الاقتراع والنتائج',
            'title' => 'رضاك العام عن النتيجة المحققة مقارنة بالإمكانيات',
            'description' => null,
            'type' => 'single',
            'required' => true,
            'options' => $ratingOptions,
            'is_rating' => true,
        ],

        // سؤال أخير مفتوح
        [
            'key' => 'open_lesson_suggestion',
            'section' => 'سؤال أخير مفتوح',
            'title' => 'ما هو أهم درس تعلمته من هذه المشاركة؟ وما اقتراحك للتحسين؟',
            'description' => 'شاركنا أهم الدروس المستفادة ومقترحاتك العملية للتطوير.',
            'type' => 'text',
            'required' => false,
            'placeholder' => 'اكتب إجابتك ومقترحاتك هنا...',
            'is_rating' => false,
        ],
    ],
];
