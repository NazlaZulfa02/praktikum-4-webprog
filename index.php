<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kontak</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="wrapper">
        <header>
            <h1>📇 Manajemen Kontak</h1>
            <p>Simpan dan kelola daftar kontak Anda</p>
        </header>

        <main>
            <section class="form-section">
                <h2 id="form-title">Tambah Kontak Baru</h2>
                <form id="contactForm">
                    <input type="hidden" id="contactId">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nama">Nama</label>
                            <input type="text" id="nama" placeholder="Nama lengkap" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" placeholder="email@contoh.com" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="telepon">Telepon</label>
                            <input type="tel" id="telepon" placeholder="081234567890" required>
                        </div>
                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <input type="text" id="alamat" placeholder="Alamat lengkap">
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <button type="button" class="btn btn-secondary" id="btnReset">Reset</button>
                    </div>
                </form>
            </section>

            <section class="list-section">
                <h2>Daftar Kontak</h2>
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Cari kontak...">
                </div>
                <div id="contactList" class="contact-list">
                    <p class="loading">Memuat data...</p>
                </div>
            </section>
        </main>

        <footer>
            <p>&copy; 2026 Manajemen Kontak - Nazla Project</p>
        </footer>
    </div>

    <script>
        const API = 'api';
        const form = document.getElementById('contactForm');
        const listEl = document.getElementById('contactList');
        const searchInput = document.getElementById('searchInput');
        const formTitle = document.getElementById('form-title');
        const btnReset = document.getElementById('btnReset');

        let allContacts = [];

        // Load semua kontak
        async function loadContacts() {
            try {
                const res = await fetch(`${API}/read.php`);
                const json = await res.json();
                if (json.sukses) {
                    allContacts = json.data;
                    renderContacts(allContacts);
                }
            } catch (err) {
                listEl.innerHTML = '<p class="error">Gagal memuat data kontak.</p>';
            }
        }

        // Render daftar kontak
        function renderContacts(contacts) {
            if (contacts.length === 0) {
                listEl.innerHTML = '<p class="empty">Belum ada kontak tersimpan.</p>';
                return;
            }

            listEl.innerHTML = contacts.map(c => `
                <div class="contact-card" data-id="${c.id}">
                    <div class="contact-info">
                        <h3>${c.nama}</h3>
                        <p><span>📧</span> ${c.email}</p>
                        <p><span>📱</span> ${c.telepon}</p>
                        ${c.alamat ? `<p><span>📍</span> ${c.alamat}</p>` : ''}
                    </div>
                    <div class="contact-actions">
                        <button class="btn btn-edit" onclick="editContact(${c.id})">Edit</button>
                        <button class="btn btn-delete" onclick="deleteContact(${c.id})">Hapus</button>
                    </div>
                </div>
            `).join('');
        }

        // Cari kontak
        searchInput.addEventListener('input', (e) => {
            const keyword = e.target.value.toLowerCase();
            const filtered = allContacts.filter(c => 
                c.nama.toLowerCase().includes(keyword) ||
                c.email.toLowerCase().includes(keyword) ||
                c.telepon.includes(keyword)
            );
            renderContacts(filtered);
        });

        // Submit form (create/update)
        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const id = document.getElementById('contactId').value;
            const payload = {
                nama: document.getElementById('nama').value,
                email: document.getElementById('email').value,
                telepon: document.getElementById('telepon').value,
                alamat: document.getElementById('alamat').value
            };

            const endpoint = id ? 'update.php' : 'create.php';
            if (id) payload.id = parseInt(id);

            try {
                const res = await fetch(`${API}/${endpoint}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const json = await res.json();
                
                alert(json.pesan);
                if (json.sukses) {
                    resetForm();
                    loadContacts();
                }
            } catch (err) {
                alert('Terjadi kesalahan saat menyimpan data.');
            }
        });

        // Edit kontak
        async function editContact(id) {
            try {
                const res = await fetch(`${API}/read.php`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                });
                const json = await res.json();

                if (json.sukses) {
                    const c = json.data;
                    document.getElementById('contactId').value = c.id;
                    document.getElementById('nama').value = c.nama;
                    document.getElementById('email').value = c.email;
                    document.getElementById('telepon').value = c.telepon;
                    document.getElementById('alamat').value = c.alamat || '';
                    formTitle.textContent = 'Edit Kontak';
                    form.scrollIntoView({ behavior: 'smooth' });
                }
            } catch (err) {
                alert('Gagal mengambil data kontak.');
            }
        }

        // Hapus kontak
        async function deleteContact(id) {
            if (!confirm('Yakin ingin menghapus kontak ini?')) return;

            try {
                const res = await fetch(`${API}/delete.php`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                });
                const json = await res.json();
                
                alert(json.pesan);
                if (json.sukses) loadContacts();
            } catch (err) {
                alert('Gagal menghapus kontak.');
            }
        }

        // Reset form
        function resetForm() {
            form.reset();
            document.getElementById('contactId').value = '';
            formTitle.textContent = 'Tambah Kontak Baru';
        }

        btnReset.addEventListener('click', resetForm);

        // Init
        loadContacts();
    </script>
</body>
</html>
