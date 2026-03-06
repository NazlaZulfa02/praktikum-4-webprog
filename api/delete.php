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

$contactId = (int) $id;

$stmt = $conn->prepare('DELETE FROM contacts WHERE id = ?');
$stmt->bind_param('i', $contactId);

if (!$stmt->execute()) {
    kirim_json([
        'sukses' => false,
        'pesan' => 'Gagal menghapus kontak.',
        'error' => $stmt->error
    ], 500);
}

if ($stmt->affected_rows === 0) {
    kirim_json([
        'sukses' => false,
        'pesan' => 'Kontak tidak ditemukan.'
    ], 404);
}

kirim_json([
    'sukses' => true,
    'pesan' => 'Kontak berhasil dihapus.'
]);
