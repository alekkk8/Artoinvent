<?php

// Pastikan direktori sementara di Vercel (/tmp) tersedia untuk view & cache
foreach (['/tmp/views', '/tmp/cache', '/tmp/sessions'] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

// Deteksi otomatis file CA bundle Linux untuk koneksi TLS ke TiDB Cloud
$caCandidates = [
    getenv('MYSQL_ATTR_SSL_CA') ?: '',
    '/etc/ssl/certs/ca-certificates.crt',
    '/etc/pki/tls/certs/ca-bundle.crt',
    '/etc/ssl/certs/ca-bundle.crt',
    '/etc/ssl/cert.pem',
];

foreach ($caCandidates as $ca) {
    if ($ca !== '' && file_exists($ca)) {
        putenv("MYSQL_ATTR_SSL_CA={$ca}");
        $_ENV['MYSQL_ATTR_SSL_CA'] = $ca;
        $_SERVER['MYSQL_ATTR_SSL_CA'] = $ca;
        break;
    }
}

require __DIR__.'/../public/index.php';
