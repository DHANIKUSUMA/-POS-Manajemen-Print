<?php

// Ambil URL dinamis dari Vercel atau fallback ke localhost
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('BASEURL', getenv('BASEURL') ?: $protocol . $host);

//define('BASEURL','http://localhost/PrintLab/public');

define('DB_HOST', 'aws-0-ap-northeast-1.pooler.supabase.com');
define('DB_PORT', '6543');
define('DB_NAME', 'postgres');
define('DB_USER', 'postgres.cwcqlfxkhpojjnxnghti');
define('DB_PASS', 'PrintLab2026');

define('SUPABASE_URL', 'https://cwcqlfxkhpojjnxnghti.supabase.co');
define('SUPABASE_KEY', 'sb_secret_uidiMXEdr5Jb0xz4U6x5Pw_x5Q0tdK3'); // Ini adalah kunci publik (anon key), aman digunakan di sisi server.

?>