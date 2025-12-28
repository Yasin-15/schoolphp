<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Current Academic Year
    |--------------------------------------------------------------------------
    |
    | The current academic year for the school system
    |
    */
    'current_academic_year' => env('CURRENT_ACADEMIC_YEAR', date('Y')),

    /*
    |--------------------------------------------------------------------------
    | School Settings
    |--------------------------------------------------------------------------
    */
    'default_timezone' => env('SCHOOL_TIMEZONE', 'UTC'),
    
    'attendance' => [
        'late_threshold_minutes' => 15,
        'auto_mark_absent_after' => '10:00',
    ],

    'grading' => [
        'system' => 'percentage', // percentage, gpa, letter
        'pass_percentage' => 40,
        'grade_scale' => [
            'A+' => ['min' => 90, 'max' => 100],
            'A' => ['min' => 80, 'max' => 89],
            'B+' => ['min' => 70, 'max' => 79],
            'B' => ['min' => 60, 'max' => 69],
            'C' => ['min' => 50, 'max' => 59],
            'D' => ['min' => 40, 'max' => 49],
            'F' => ['min' => 0, 'max' => 39],
        ],
    ],

    'fees' => [
        'late_fee_percentage' => 5,
        'late_fee_grace_days' => 7,
    ],

    'reports' => [
        'logo_path' => 'storage/logos/',
        'header_color' => '#4A5568',
        'footer_text' => 'Powered by School Management System',
    ],

    'notifications' => [
        'channels' => ['database', 'mail'], // database, mail, sms
        'sms_provider' => env('SMS_PROVIDER', 'twilio'),
    ],

    'subscription' => [
        'trial_days' => 30,
        'plans' => [
            'basic' => [
                'name' => 'Basic Plan',
                'price' => 99,
                'max_students' => 100,
                'max_teachers' => 10,
            ],
            'standard' => [
                'name' => 'Standard Plan',
                'price' => 199,
                'max_students' => 500,
                'max_teachers' => 50,
            ],
            'premium' => [
                'name' => 'Premium Plan',
                'price' => 499,
                'max_students' => -1, // unlimited
                'max_teachers' => -1,
            ],
        ],
    ],

    'file_uploads' => [
        'max_size' => 5120, // KB
        'allowed_types' => ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx'],
    ],
];
