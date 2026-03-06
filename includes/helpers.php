<?php

declare(strict_types=1);

/**
 * Kirim response JSON dan hentikan eksekusi
 */
function kirim_json(array $payload, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

/**
 * Ambil input JSON dari request body
 */
function ambil_input_json(): array
{
    $rawData = file_get_contents('php://input');

    if (empty(trim($rawData))) {
        return [];
    }

    $data = json_decode($rawData, true);

    if (!is_array($data)) {
        kirim_json([
            'sukses' => false,
            'pesan' => 'Format JSON tidak valid.'
        ], 400);
    }

    return $data;
}

/**
 * Bersihkan string input
 */
function bersihkan(string $teks): string
{
    return trim(htmlspecialchars($teks, ENT_QUOTES, 'UTF-8'));
}

/**
 * Validasi input kontak
 */
function validasi_kontak(array $input): array
{
    $errors = [];

    $nama = bersihkan((string) ($input['nama'] ?? ''));
    $email = bersihkan((string) ($input['email'] ?? ''));
    $telepon = bersihkan((string) ($input['telepon'] ?? ''));
    $alamat = bersihkan((string) ($input['alamat'] ?? ''));

    if ($nama === '') {
        $errors[] = 'Nama wajib diisi.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email tidak valid.';
    }

    if ($telepon === '' || !preg_match('/^[0-9]{10,15}$/', $telepon)) {
        $errors[] = 'Nomor telepon harus 10-15 digit angka.';
    }

    return [
        'errors' => $errors,
        'data' => compact('nama', 'email', 'telepon', 'alamat')
    ];
}
