<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Font Settings
    |--------------------------------------------------------------------------
    */
    'font_dir' => storage_path('fonts'), // Use forward slashes for Windows compatibility
    'font_cache' => storage_path('fonts'), // Font metrics cache directory
    'fontdata' => [
        'noto_sans_arabic' => [
            'R' => 'NotoSansArabic-Regular.ttf',
            'B' => 'NotoSansArabic-Bold.ttf',
        ],
    ],
    'default_font' => 'noto_sans_arabic',

    /*
    |--------------------------------------------------------------------------
    | General DOMPDF Options
    |--------------------------------------------------------------------------
    */
    'show_warnings' => false,
    'public_path' => null,
    'convert_entities' => true,
    'options' => [
        'font_dir' => storage_path('fonts'),
        'font_cache' => storage_path('fonts'),
        'temp_dir' => sys_get_temp_dir(),
        'chroot' => realpath(base_path()),
        'allowed_protocols' => [
            'file://' => ['rules' => []],
            'http://' => ['rules' => []],
            'https://' => ['rules' => []],
        ],
        'artifactPathValidation' => null,
        'log_output_file' => null,
        'enable_font_subsetting' => true,
        'pdf_backend' => 'CPDF',
        'default_media_type' => 'screen',
        'default_paper_size' => 'a4',
        'default_paper_orientation' => 'portrait',
        'dpi' => 96,
        'enable_php' => false,
        'enable_javascript' => true,
        'enable_remote' => true,
        'allowed_remote_hosts' => null,
        'font_height_ratio' => 1.1,
        'enable_html5_parser' => true,
        'isFontSubsettingEnabled' => true,
        'isRemoteEnabled' => true,
        'encoding' => 'UTF-8', // Explicitly set UTF-8 encoding
    ],
];