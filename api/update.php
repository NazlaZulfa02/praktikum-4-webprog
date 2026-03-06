<?php

declare(strict_types=1);

require_once __DIR__ . '/connection.php';

$input = ambil_input_json();
$id = $input['id'] ?? null;

// Validasi ID
if (filter_var($id, FILTER_VALIDATE_INT) === false) {
    kirim_json([
        'sukses' => false,
        'pesan' => 'ID kontak tidak valid.'
    ], 422);
}

// Validasi data kontak
$hasil = validasi_kontak($input);

if (!empty($hasil['errors'])) {
    kirim_json([
        'sukses' => false,
        'pesan' => 'Validasi gagal.',
        'errors' => $hasil['errors']
    ], 422);
}

$d = $hasil['data'];
$contactId = (int) $id;

$stmt = $conn->prepare('UPDATE contacts SET nama = ?, email = ?, telepon = ?, alamat = ? WHERE id = ?');
$stmt->bind_param('ssssi', $d['nama'], $d['email'], $d['telepon'], $d['alamat'], $contactId);

if (!$stmt->execute()) {
    kirim_json([
        'sukses' => false,
        'pesan' => 'Gagal memperbarui kontak.',
        'error' => $stmt->error
    ], 500);
}

if ($stmt->affected_rows === 0) {
    kirim_json([
        'sukses' => false,
        'pesan' => 'Kontak tidak ditemukan atau tidak ada perubahan.'
    ], 404);
}

kirim_json([
    'sukses' => true,
    'pesan' => 'Kontak berhasil diperbarui.'
]);
