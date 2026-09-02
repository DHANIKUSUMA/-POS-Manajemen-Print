<?php

// Deteksi HTTPS untuk Vercel / Reverse Proxy atau fallback ke HTTP lokal
$isHttps = (
    (isset($_SERVER['HTTPS']) && ($_SERVER['HTTPS'] === 'on' || $_SERVER['HTTPS'] == 1)) ||
    (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') ||
    (isset($_SERVER['HTTP_X_FORWARDED_SSL']) && $_SERVER['HTTP_X_FORWARDED_SSL'] === 'on') ||
    (getenv('VERCEL') !== false)
);
$protocol = $isHttps ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

if ($host === 'localhost' || strpos($host, '127.0.0.1') !== false) {
    define('BASEURL', 'http://localhost/PrintLab/public');
} else {
    define('BASEURL', getenv('BASEURL') ?: ($protocol . $host));
}


define('DB_HOST', getenv('DB_HOST') ?: 'aws-0-ap-northeast-1.pooler.supabase.com');
define('DB_PORT', getenv('DB_PORT') ?: '6543');
define('DB_NAME', getenv('DB_NAME') ?: 'postgres');
define('DB_USER', getenv('DB_USER') ?: 'postgres.cwcqlfxkhpojjnxnghti');
define('DB_PASS', getenv('DB_PASS') ?: 'PrintLab2026');

define('SUPABASE_URL', getenv('SUPABASE_URL') ?: 'https://cwcqlfxkhpojjnxnghti.supabase.co');
define('SUPABASE_KEY', getenv('SUPABASE_KEY') ?: 'sb_secret_uidiMXEdr5Jb0xz4U6x5Pw_x5Q0tdK3');

?>