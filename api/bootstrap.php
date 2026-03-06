<?php

declare(strict_types=1);

// CORS headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Load dependencies
require_once dirname(__DIR__) . '/connection.php';
require_once dirname(__DIR__) . '/includes/helpers.php';

// Cek koneksi database
if (!isset($conn) || $conn->connect_error) {
    kirim_json([
        'sukses' => false,
        'pesan' => 'Koneksi database tidak tersedia.'
    ], 500);
}
