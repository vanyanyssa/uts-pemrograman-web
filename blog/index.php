<?php require_once 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Blog (CMS)</title>
    <style>
        /* Modern Design System */
        :root {
            --primary: #3b82f6; 
            --success: #22c55e;
            --danger: #ef4444;
            /* Palet Biru Lembut Baru */
            --soft-blue-dark: #1e40af;
            --soft-blue-light: #60a5fa;
            --header-gradient: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            --bg-light: #f8fafc;
            --sidebar-width: 270px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Inter', 'Segoe UI', Arial, sans-serif; 
            background: var(--bg-light); 
            color: #334155; 
        }

        /* HEADER */
        header { 
            background: var(--header-gradient); 
            color: white; 
            padding: 30px 20px; 
            text-align: center; 
            font-size: 1.8em; 
            font-weight: 700;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.2);
            position: relative;
        }

        header .subtitle {
            display: block;
            font-size: 0.4em;
            font-weight: 400;
            text-transform: uppercase;
            letter-spacing: 3px;
            opacity: 0.8;
            margin-top: 5px;
        }

        .container { display: flex; min-height: calc(100vh - 110px); }

        /* Sidebar Styling */
        .sidebar { 
            width: var(--sidebar-width); 
            background: white; 
            padding: 25px 15px; 
            border-right: 1px solid #e2e8f0; 
        }
        .sidebar ul { list-style: none; }
        .sidebar li { 
            padding: 12px 20px; 
            margin-bottom: 8px; 
            cursor: pointer; 
            border-radius: 10px; 
            font-size: 1em; 
            transition: all 0.2s ease;
            color: #64748b;
        }
        .sidebar li:hover { background: #f1f5f9; color: var(--primary); }
        .sidebar li.active { 
            background: var(--primary); 
            color: white; 
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }

        /* Content Area */
        .content { flex: 1; padding: 40px; overflow: auto; }
        
        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        /* Table Styling */
        .table-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        table { width: 100%; border-collapse: collapse; }
        th { 
            background: #f8fafc; 
            padding: 15px 20px; 
            text-align: left; 
            font-size: 0.85em; 
            text-transform: uppercase; 
            color: #64748b;
            border-bottom: 1px solid #e2e8f0;
        }
        td { 
            padding: 16px 20px; 
            border-bottom: 1px solid #f1f5f9; 
            font-size: 0.95em;
        }
        tr:hover td { background: #fbfcfd; }

        /* Buttons */
        .btn { 
            padding: 10px 18px; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            font-size: 0.9em; 
            font-weight: 500;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        .btn:active { transform: scale(0.98); }
        .btn-success { background: var(--success); color: white; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-danger  { background: var(--danger); color: white; }

        /* Modal Area */
        .modal { 
            display: none; 
            position: fixed; 
            top: 0; left: 0; 
            width: 100%; height: 100%; 
            background: rgba(15, 23, 42, 0.5); 
            backdrop-filter: blur(4px);
            justify-content: center; 
            align-items: center; 
            z-index: 1000; 
        }
        .modal-content { 
            background: white; 
            padding: 30px; 
            border-radius: 16px; 
            width: 90%; 
            max-width: 600px; 
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin: 8px 0 16px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.95em;
            outline: none;
        }

        .foto-cell img { 
            width: 48px; height: 48px; 
            object-fit: cover; 
            border-radius: 50%; 
            border: 2px solid #e2e8f0;
        }
        
        .kategori-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 600;
        }
    </style>
</head>
<body>

<header>
    Sistem Manajemen Blog
    <span class="subtitle">Administrator Control Panel</span>
</header>

<div class="container">
    <div class="sidebar">
        <ul>
            <li data-menu="penulis" class="active" onclick="showMenu('penulis')">Kelola Penulis</li>
            <li data-menu="artikel" onclick="showMenu('artikel')">Kelola Artikel</li>
            <li data-menu="kategori" onclick="showMenu('kategori')">Kelola Kategori Artikel</li>
        </ul>
    </div>
    <div class="content" id="main-content"></div>
</div>

<div id="modal" class="modal">
    <div class="modal-content" id="modal-body"></div>
</div>

<script>
// Fungsi JavaScript 
function showMenu(menu) {
    document.querySelectorAll('.sidebar li').forEach(li => {
        li.classList.toggle('active', li.dataset.menu === menu);
    });
    loadContent(menu);
}

function loadContent(menu) {
    document.getElementById('main-content').innerHTML = `<div style="text-align:center; padding:50px;"><h2>Memuat ${menu}...</h2></div>`;
    if (menu === 'penulis') loadPenulis();
    else if (menu === 'artikel') loadArtikel();
    else if (menu === 'kategori') loadKategori();
}

function closeModal() {
    document.getElementById('modal').style.display = 'none';
}

function htmlspecialchars(str) {
    if (!str) return "";
    return String(str).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
}

function previewImage(input) {
    const preview = document.getElementById('preview');
    if (input.files && input.files[0]) {
        preview.src = URL.createObjectURL(input.files[0]);
        preview.style.display = 'block';
        preview.className = 'preview';
        preview.style.maxWidth = "100%";
        preview.style.borderRadius = "8px";
        preview.style.marginTop = "10px";
    }
}

// CRUD PENULIS
function loadPenulis() {
    fetch('ambil_penulis.php')
        .then(r => r.json())
        .then(data => {
            let html = `
                <div class="content-header">
                    <h2>Kelola Penulis</h2>
                    <button class="btn btn-success" onclick="showTambahPenulis()">+ Tambah Penulis</button>
                </div>
                <div class="table-card">
                    <table>
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama Lengkap</th>
                                <th>Username</th>
                                <th>Password</th>
                                <th>Artikel</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>`;
            data.forEach(item => {
                const namaLengkap = htmlspecialchars(item.nama_depan + ' ' + item.nama_belakang);
                const fotoSrc = item.foto ? `uploads_penulis/${item.foto}` : 'uploads_penulis/default.png';
                html += `<tr>
                    <td class="foto-cell"><img src="${fotoSrc}" alt="foto"></td>
                    <td style="font-weight:600;">${namaLengkap}</td>
                    <td><code style="background:#f1f5f9; padding:2px 6px; border-radius:4px;">${htmlspecialchars(item.user_name)}</code></td>
                    <td style="color:#cbd5e1;">••••••</td>
                    <td><span class="kategori-badge" style="background:#eff6ff; color:#2563eb;">${item.jumlah_artikel || 0}</span></td>
                    <td>
                        <button class="btn btn-primary" style="padding:6px 12px; font-size:0.8em;" onclick="editPenulis(${item.id})">Edit</button>
                        <button class="btn btn-danger" style="padding:6px 12px; font-size:0.8em;" onclick="hapusPenulis(${item.id})">Hapus</button>
                    </td>
                </tr>`;
            });
            html += `</tbody></table></div>`;
            document.getElementById('main-content').innerHTML = html;
        });
}

function showTambahPenulis() {
    document.getElementById('modal-body').innerHTML = `
        <h3 style="margin-bottom:20px;">Tambah Penulis Baru</h3>
        <form id="formPenulis">
            <input type="text" id="nama_depan" placeholder="Nama Depan" required>
            <input type="text" id="nama_belakang" placeholder="Nama Belakang" required>
            <input type="text" id="user_name" placeholder="Username" required>
            <input type="password" id="password" placeholder="Password" required>
            <label style="font-size:0.85em; color:#64748b;">Foto Profil:</label>
            <input type="file" id="foto" accept="image/*" onchange="previewImage(this)">
            <img id="preview" style="display:none; margin-bottom:15px;">
            <div style="text-align:right;">
                <button type="button" class="btn" onclick="closeModal()">Batal</button>
                <button type="button" class="btn btn-success" onclick="simpanPenulis()">Simpan Penulis</button>
            </div>
        </form>`;
    document.getElementById('modal').style.display = 'flex';
}

function simpanPenulis() {
    const formData = new FormData();
    formData.append('nama_depan', document.getElementById('nama_depan').value.trim());
    formData.append('nama_belakang', document.getElementById('nama_belakang').value.trim());
    formData.append('user_name', document.getElementById('user_name').value.trim());
    formData.append('password', document.getElementById('password').value);
    const foto = document.getElementById('foto').files[0];
    if (foto) formData.append('foto', foto);

    fetch('simpan_penulis.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            alert(data.message);
            if (data.status === 'success') { closeModal(); loadPenulis(); }
        });
}

function editPenulis(id) {
    fetch(`ambil_satu_penulis.php?id=${id}`)
        .then(r => r.json())
        .then(data => {
            const fotoSrc = data.foto ? `uploads_penulis/${data.foto}` : 'uploads_penulis/default.png';
            document.getElementById('modal-body').innerHTML = `
                <h3>Edit Penulis</h3>
                <form id="formPenulis">
                    <input type="hidden" id="id" value="${data.id}">
                    <input type="text" id="nama_depan" value="${htmlspecialchars(data.nama_depan)}" required>
                    <input type="text" id="nama_belakang" value="${htmlspecialchars(data.nama_belakang)}" required>
                    <input type="text" id="user_name" value="${htmlspecialchars(data.user_name)}" required>
                    <input type="password" id="password" placeholder="Password baru (kosongkan jika tidak diubah)">
                    <label>Foto Profil saat ini:</label><br>
                    <img src="${fotoSrc}" style="width:80px; border-radius:8px; margin:10px 0;">
                    <input type="file" id="foto" accept="image/*" onchange="previewImage(this)">
                    <img id="preview" style="display:none; margin-bottom:15px;">
                    <div style="text-align:right;">
                        <button type="button" class="btn" onclick="closeModal()">Batal</button>
                        <button type="button" class="btn btn-success" onclick="updatePenulis()">Update Data</button>
                    </div>
                </form>`;
            document.getElementById('modal').style.display = 'flex';
        });
}

function updatePenulis() {
    const formData = new FormData();
    formData.append('id', document.getElementById('id').value);
    formData.append('nama_depan', document.getElementById('nama_depan').value.trim());
    formData.append('nama_belakang', document.getElementById('nama_belakang').value.trim());
    formData.append('user_name', document.getElementById('user_name').value.trim());
    formData.append('password', document.getElementById('password').value || '');
    const foto = document.getElementById('foto').files[0];
    if (foto) formData.append('foto', foto);

    fetch('update_penulis.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            alert(data.message);
            if (data.status === 'success') { closeModal(); loadPenulis(); }
        });
}

function hapusPenulis(id) {
    if (confirm('Yakin ingin menghapus penulis ini?')) {
        fetch('hapus_penulis.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `id=${id}`
        }).then(r => r.json()).then(data => {
            alert(data.message);
            if (data.status === 'success') loadPenulis();
        });
    }
}

// CRUD ARTIKEL
function loadArtikel() {
    fetch('ambil_artikel.php')
        .then(r => r.json())
        .then(data => {
            let html = `
                <div class="content-header">
                    <h2>Kelola Artikel</h2>
                    <button class="btn btn-success" onclick="showTambahArtikel()">+ Tambah Artikel</button>
                </div>
                <div class="table-card">
                    <table>
                        <thead>
                            <tr><th>Gambar</th><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Tanggal</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>`;
            data.forEach(item => {
                const gambar = `uploads_artikel/${item.gambar}`;
                let badgeColor = '#3b82f6'; 
                html += `<tr>
                    <td><img src="${gambar}" style="width:70px;height:45px;object-fit:cover;border-radius:6px;"></td>
                    <td style="font-weight:500;">${htmlspecialchars(item.judul)}</td>
                    <td>${htmlspecialchars(item.nama_depan)}</td>
                    <td><span class="kategori-badge" style="background:${badgeColor}20; color:${badgeColor};">${htmlspecialchars(item.nama_kategori || 'Umum')}</span></td>
                    <td style="font-size:0.85em; color:#64748b;">${item.hari_tanggal}</td>
                    <td>
                        <button class="btn btn-primary" style="padding:6px 10px;" onclick="editArtikel(${item.id})">Edit</button>
                        <button class="btn btn-danger" style="padding:6px 10px;" onclick="hapusArtikel(${item.id})">Hapus</button>
                    </td>
                </tr>`;
            });
            html += `</tbody></table></div>`;
            document.getElementById('main-content').innerHTML = html;
        });
}

function showTambahArtikel() {
    Promise.all([
        fetch('ambil_penulis.php').then(r => r.json()),
        fetch('ambil_kategori.php').then(r => r.json())
    ]).then(([penulis, kategori]) => {
        let pOpt = penulis.map(p => `<option value="${p.id}">${htmlspecialchars(p.nama_depan + ' ' + p.nama_belakang)}</option>`).join('');
        let kOpt = kategori.map(k => `<option value="${k.id}">${htmlspecialchars(k.nama_kategori)}</option>`).join('');

        document.getElementById('modal-body').innerHTML = `
            <h3>Tambah Artikel Baru</h3>
            <form id="formArtikel">
                <input type="text" id="judul" placeholder="Judul Artikel" required>
                <select id="id_penulis"><option value="">Pilih Penulis</option>${pOpt}</select>
                <select id="id_kategori"><option value="">Pilih Kategori</option>${kOpt}</select>
                <textarea id="isi" placeholder="Isi Artikel..." rows="6"></textarea>
                <label>Gambar Utama:</label>
                <input type="file" id="gambar" accept="image/*" onchange="previewImage(this)" required>
                <img id="preview" style="display:none; margin-bottom:15px;">
                <div style="text-align:right;">
                    <button type="button" class="btn" onclick="closeModal()">Batal</button>
                    <button type="button" class="btn btn-success" onclick="simpanArtikel()">Terbitkan</button>
                </div>
            </form>`;
        document.getElementById('modal').style.display = 'flex';
    });
}

function simpanArtikel() {
    const formData = new FormData();
    formData.append('judul', document.getElementById('judul').value);
    formData.append('id_penulis', document.getElementById('id_penulis').value);
    formData.append('id_kategori', document.getElementById('id_kategori').value);
    formData.append('isi', document.getElementById('isi').value);
    const gambarFile = document.getElementById('gambar').files[0];
    if (gambarFile) formData.append('gambar', gambarFile);

    fetch('simpan_artikel.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            alert(data.message);
            if (data.status === 'success') { closeModal(); loadArtikel(); }
        });
}

function editArtikel(id) {
    fetch(`ambil_satu_artikel.php?id=${id}`)
        .then(r => r.json())
        .then(data => {
            Promise.all([
                fetch('ambil_penulis.php').then(r => r.json()),
                fetch('ambil_kategori.php').then(r => r.json())
            ]).then(([penulis, kategori]) => {
                let pOpt = penulis.map(p => `<option value="${p.id}" ${p.id == data.id_penulis ? 'selected' : ''}>${p.nama_depan}</option>`).join('');
                let kOpt = kategori.map(k => `<option value="${k.id}" ${k.id == data.id_kategori ? 'selected' : ''}>${k.nama_kategori}</option>`).join('');

                document.getElementById('modal-body').innerHTML = `
                    <h3>Edit Artikel</h3>
                    <form id="formEditArtikel">
                        <input type="hidden" id="id" value="${data.id}">
                        <input type="text" id="judul" value="${htmlspecialchars(data.judul)}" required>
                        <select id="id_penulis">${pOpt}</select>
                        <select id="id_kategori">${kOpt}</select>
                        <textarea id="isi" rows="8">${htmlspecialchars(data.isi)}</textarea>
                        <label>Ganti Gambar:</label>
                        <input type="file" id="gambar" accept="image/*" onchange="previewImage(this)">
                        <img id="preview" style="display:none; margin-bottom:15px;">
                        <div style="text-align:right;">
                            <button type="button" class="btn" onclick="closeModal()">Batal</button>
                            <button type="button" class="btn btn-success" onclick="updateArtikel()">Simpan Perubahan</button>
                        </div>
                    </form>`;
                document.getElementById('modal').style.display = 'flex';
            });
        });
}

function updateArtikel() {
    const formData = new FormData();
    formData.append('id', document.getElementById('id').value);
    formData.append('judul', document.getElementById('judul').value);
    formData.append('id_penulis', document.getElementById('id_penulis').value);
    formData.append('id_kategori', document.getElementById('id_kategori').value);
    formData.append('isi', document.getElementById('isi').value);
    const gambarFile = document.getElementById('gambar').files[0];
    if (gambarFile) formData.append('gambar', gambarFile);

    fetch('update_artikel.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            alert(data.message);
            if (data.status === 'success') { closeModal(); loadArtikel(); }
        });
}

function hapusArtikel(id) {
    if (confirm('Hapus artikel ini?')) {
        fetch('hapus_artikel.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `id=${id}`
        }).then(r => r.json()).then(data => {
            alert(data.message);
            if (data.status === 'success') loadArtikel();
        });
    }
}

// CRUD KATEGORI
function loadKategori() {
    fetch('ambil_kategori.php')
        .then(r => r.json())
        .then(data => {
            let html = `
                <div class="content-header">
                    <h2>Kategori Artikel</h2>
                    <button class="btn btn-success" onclick="showTambahKategori()">+ Tambah Kategori</button>
                </div>
                <div class="table-card">
                    <table>
                        <thead>
                            <tr><th>Nama Kategori</th><th>Keterangan</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>`;
            data.forEach(item => {
                html += `<tr>
                    <td><span class="kategori-badge" style="background:#f1f5f9; color:#1e293b; padding:8px 15px;">${htmlspecialchars(item.nama_kategori)}</span></td>
                    <td style="color:#64748b;">${htmlspecialchars(item.keterangan || '-')}</td>
                    <td>
                        <button class="btn btn-primary" style="padding:6px 10px;" onclick="editKategori(${item.id})">Edit</button>
                        <button class="btn btn-danger" style="padding:6px 10px;" onclick="hapusKategori(${item.id})">Hapus</button>
                    </td>
                </tr>`;
            });
            html += `</tbody></table></div>`;
            document.getElementById('main-content').innerHTML = html;
        });
}

function showTambahKategori() {
    document.getElementById('modal-body').innerHTML = `
        <h3>Tambah Kategori</h3>
        <form id="formKategori">
            <input type="text" id="nama_kategori" placeholder="Nama Kategori" required>
            <textarea id="keterangan" placeholder="Keterangan singkat..." rows="3"></textarea>
            <div style="text-align:right;">
                <button type="button" class="btn" onclick="closeModal()">Batal</button>
                <button type="button" class="btn btn-success" onclick="simpanKategori()">Simpan</button>
            </div>
        </form>`;
    document.getElementById('modal').style.display = 'flex';
}

function simpanKategori() {
    const nama = document.getElementById('nama_kategori').value.trim();
    const ket = document.getElementById('keterangan').value.trim();
    fetch('simpan_kategori.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `nama_kategori=${encodeURIComponent(nama)}&keterangan=${encodeURIComponent(ket)}`
    }).then(r => r.json()).then(data => {
        alert(data.message);
        if (data.status === 'success') { closeModal(); loadKategori(); }
    });
}

function editKategori(id) {
    fetch(`ambil_satu_kategori.php?id=${id}`)
        .then(r => r.json())
        .then(data => {
            document.getElementById('modal-body').innerHTML = `
                <h3>Edit Kategori</h3>
                <form id="formKategori">
                    <input type="hidden" id="id" value="${data.id}">
                    <input type="text" id="nama_kategori" value="${htmlspecialchars(data.nama_kategori)}" required>
                    <textarea id="keterangan" rows="3">${htmlspecialchars(data.keterangan || '')}</textarea>
                    <div style="text-align:right;">
                        <button type="button" class="btn" onclick="closeModal()">Batal</button>
                        <button type="button" class="btn btn-success" onclick="updateKategori()">Update</button>
                    </div>
                </form>`;
            document.getElementById('modal').style.display = 'flex';
        });
}

function updateKategori() {
    const id = document.getElementById('id').value;
    const nama = document.getElementById('nama_kategori').value.trim();
    const ket = document.getElementById('keterangan').value.trim();
    fetch('update_kategori.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `id=${id}&nama_kategori=${encodeURIComponent(nama)}&keterangan=${encodeURIComponent(ket)}`
    }).then(r => r.json()).then(data => {
        alert(data.message);
        if (data.status === 'success') { closeModal(); loadKategori(); }
    });
}

function hapusKategori(id) {
    if (confirm('Hapus kategori ini?')) {
        fetch('hapus_kategori.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `id=${id}`
        }).then(r => r.json()).then(data => {
            alert(data.message);
            if (data.status === 'success') loadKategori();
        });
    }
}

// Inisialisasi awal
window.onload = () => showMenu('penulis');
</script>
</body>
</html>