<?php

declare(strict_types=1);

require_once __DIR__ . '/connection.php';

$input = ambil_input_json();
$id = $input['id'] ?? null;

// Jika ada id, ambil satu kontak
if ($id !== null) {
    if (filter_var($id, FILTER_VALIDATE_INT) === false) {
        kirim_json([
            'sukses' => false,
            'pesan' => 'ID kontak tidak valid.'
        ], 422);
    }

    $contactId = (int) $id;
    $query = $conn->prepare('SELECT * FROM contacts WHERE id = ? LIMIT 1');
    $query->bind_param('i', $contactId);
    $query->execute();
    
    $hasil = $query->get_result();
    $kontak = $hasil->fetch_assoc();

    if (!$kontak) {
        kirim_json([
            'sukses' => false,
            'pesan' => 'Kontak tidak ditemukan.'
        ], 404);
    }

    kirim_json([
        'sukses' => true,
        'pesan' => 'Data kontak ditemukan.',
        'data' => $kontak
    ]);
}

// Ambil semua kontak
$query = $conn->query('SELECT * FROM contacts ORDER BY nama ASC');
$daftar = [];

while ($row = $query->fetch_assoc()) {
    $daftar[] = $row;
}

kirim_json([
    'sukses' => true,
    'pesan' => 'Daftar kontak berhasil diambil.',
    'data' => $daftar
]);
