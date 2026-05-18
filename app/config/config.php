<?php
// DB Params
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', 'pasya');
define('DB_DATABASE', 'billing_db');

// Midtrans Params
define('MIDTRANS_SERVER_KEY', 'SB-Mid-server-YOUR_SERVER_KEY_HERE');
define('MIDTRANS_CLIENT_KEY', 'SB-Mid-client-YOUR_CLIENT_KEY_HERE');
define('MIDTRANS_IS_PRODUCTION', false);

// WhatsApp Gateway (Fonnte) Params
// Ganti YOUR_FONNTE_TOKEN_HERE dengan token dari https://fonnte.com
define('WA_GATEWAY', 'fonnte'); // pilihan: 'fonnte'
define('WA_TOKEN', 'YOUR_FONNTE_TOKEN_HERE');
define('WA_ENABLED', false); // Set ke true jika token sudah diisi dan siap digunakan

// ============================================================
// MikroTik RouterOS API — Konfigurasi Router Utama
// ============================================================
// Sesuaikan dengan data router MikroTik Anda.
// Pengaturan di sini digunakan sebagai SUMBER UTAMA koneksi API.
// Jika menggunakan multi-router, konfigurasi tambahan disimpan di database.
define('MIKROTIK_HOST',      '10.5.50.1');       // IP Address Router MikroTik
define('MIKROTIK_USERNAME',  'zizan');            // Username API MikroTik
define('MIKROTIK_PASSWORD',  '');  // Password API MikroTik (ganti dengan password asli)
define('MIKROTIK_PORT',      8728);               // Port API (default: 8728, SSL: 8729)
define('MIKROTIK_INTERFACE', 'pppoe1');           // Interface PPPoE utama (pppoe1 / pppoe2)
define('MIKROTIK_PROFILE',   'pppoe-RUMAH');      // Profile PPPoE default untuk pelanggan baru
define('MIKROTIK_TIMEOUT',   3);                  // Timeout koneksi dalam detik
define('MIKROTIK_ENABLED',   true);               // Set false untuk menonaktifkan integrasi MikroTik

// App Root (directory of BILLING project root)
define('APPROOT', dirname(dirname(dirname(__FILE__))));
// URL Root (Tergantung struktur folder lokal, misal http://localhost/billing)
define('URLROOT', 'http://localhost:8000');
// Site Name
define('SITENAME', 'Billing App');
