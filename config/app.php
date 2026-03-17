<?php
/**
 * Application Configuration
 * Textile & Mobile Shop ERP System
 */

return [
    'name'      => 'Texta ERP',
    'version'   => '1.0.0',
    'url'       => getenv('APP_URL') ?: 'http://localhost',
    'timezone'  => 'Asia/Kolkata',
    'debug'     => getenv('APP_DEBUG') ?: true,
    'currency'  => 'INR',
    'currency_symbol' => '₹',
    'date_format' => 'd-m-Y',
    'pagination' => 25,
    'upload_path' => __DIR__ . '/../storage/uploads/',
    'barcode_path' => __DIR__ . '/../storage/barcodes/',
    'log_path'   => __DIR__ . '/../storage/logs/',

    // Session
    'session_name'    => 'texta_erp_session',
    'session_lifetime' => 7200, // 2 hours

    // Tax defaults
    'default_tax_rate' => 18, // GST 18%

    // Business types
    'business_types' => [
        'textile' => 'Textile Shop / Garments',
        'mobile'  => 'Mobile Shop / Electronics',
        'hybrid'  => 'Hybrid (Both)',
    ],
];
