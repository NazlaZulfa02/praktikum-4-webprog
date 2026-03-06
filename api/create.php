<?php

declare(strict_types=1);

require_once __DIR__ . '/connection.php';

$input = ambil_input_json();
$hasil = validasi_kontak($input);

if (!empty($hasil['errors'])) {
    kirim_json([
        'sukses' => false,
        'pesan' => 'Validasi gagal.',
        'errors' => $hasil['errors']
    ], 422);
}

$d = $hasil['data'];

$stmt = $conn->prepare('INSERT INTO contacts (nama, email, telepon, alamat) VALUES (?, ?, ?, ?)');
$stmt->bind_param('ssss', $d['nama'], $d['email'], $d['telepon'], $d['alamat']);

if (!$stmt->execute()) {
    kirim_json([
        'sukses' => false,
        'pesan' => 'Gagal menambahkan kontak.',
        'error' => $conn->error
    ], 500);
}

kirim_json([
    'sukses' => true,
    'pesan' => 'Kontak berhasil ditambahkan.',
    'id' => $conn->insert_id
], 201);
