# CRUD Kontak API (PHP + MySQL)

Aplikasi manajemen kontak sederhana dengan API backend dan frontend responsif.

## Endpoint API

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| `GET` | `/api/read.php` | Ambil semua kontak |
| `POST` | `/api/read.php` | Ambil 1 kontak (body: `id`) |
| `POST` | `/api/create.php` | Tambah kontak baru |
| `POST` | `/api/update.php` | Update kontak (body: `id` + data) |
| `POST` | `/api/delete.php` | Hapus kontak (body: `id`) |

## Struktur Project

```
Nazla/
├── connection.php          # Konfigurasi database
├── database.sql        # Schema & sample data
├── index.php           # Frontend UI
├── style.css           # Styling
├── README.md           # Dokumentasi
├── api/
│   ├── connection.php   # API bootstrap & CORS
│   ├── read.php        # Endpoint read
│   ├── create.php      # Endpoint create
│   ├── update.php      # Endpoint update
│   └── delete.php      # Endpoint delete
└── includes/
    └── helpers.php     # Helper functions
```

## Cara Instalasi

1. Pastikan XAMPP/Laragon sudah aktif (Apache + MySQL)
2. Copy folder `Nazla` ke `htdocs`
3. Import `database.sql` ke phpMyAdmin
4. Sesuaikan kredensial di `connection.php` jika perlu
5. Buka browser: `http://localhost/Nazla/`

## Contoh Request API

### Create Kontak

```http
POST /api/create.php
Content-Type: application/json

{
    "nama": "John Doe",
    "email": "john@email.com",
    "telepon": "081234567890",
    "alamat": "Jl. Contoh No. 123"
}
```

Response:
```json
{
    "sukses": true,
    "pesan": "Kontak berhasil ditambahkan.",
    "id": 4
}
```

### Read Semua Kontak

```http
GET /api/read.php
```

Response:
```json
{
    "sukses": true,
    "pesan": "Daftar kontak berhasil diambil.",
    "data": [...]
}
```

### Read 1 Kontak

```http
POST /api/read.php
Content-Type: application/json

{
    "id": 1
}
```

Response:
```json
{
    "sukses": true,
    "pesan": "Data kontak ditemukan.",
    "data": {
        "id": 1,
        "nama": "Budi Santoso",
        "email": "budi@email.com",
        "telepon": "081234567890",
        "alamat": "Jl. Merdeka No. 10, Jakarta",
        "created_at": "2026-03-06 10:00:00",
        "updated_at": "2026-03-06 10:00:00"
    }
}
```

### Update Kontak

```http
POST /api/update.php
Content-Type: application/json

{
    "id": 1,
    "nama": "Budi Santoso Updated",
    "email": "budi.new@email.com",
    "telepon": "089876543210",
    "alamat": "Alamat baru"
}
```

Response:
```json
{
    "sukses": true,
    "pesan": "Kontak berhasil diperbarui."
}
```

### Delete Kontak

```http
POST /api/delete.php
Content-Type: application/json

{
    "id": 1
}
```

Response:
```json
{
    "sukses": true,
    "pesan": "Kontak berhasil dihapus."
}
```

## Field Validasi

| Field | Aturan |
|-------|--------|
| `nama` | Wajib diisi |
| `email` | Wajib, format email valid |
| `telepon` | Wajib, 10-15 digit angka |
| `alamat` | Opsional |

## Testing dengan Thunder Client

1. Install extension **Thunder Client** di VS Code
2. Base URL: `http://localhost/Nazla`
3. Untuk endpoint yang butuh body, pilih tab **Body** → **JSON**
4. Kirim request dan cek response

## Error Codes

| Code | Deskripsi |
|------|-----------|
| `200` | Sukses |
| `201` | Data berhasil dibuat |
| `400` | Format JSON tidak valid |
| `404` | Data tidak ditemukan |
| `422` | Validasi gagal |
| `500` | Server error |

---

**Nazla Project** - 2026
