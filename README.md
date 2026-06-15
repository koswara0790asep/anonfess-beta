# 📮 MENFES APP — Panduan Instalasi

Aplikasi Menfes (Message Confession) anonim berbasis PHP Native + MySQL dengan desain Neo-Brutalism.

---

## 📁 Struktur File

```
menfes/
├── index.php       ← Halaman utama (tampil semua menfes)
├── create.php      ← Halaman form kirim menfes
├── config.php      ← Konfigurasi database & helper functions
├── style.css       ← Semua styling Neo-Brutalism
├── script.js       ← Interaksi JS (QR Code, counter, preview, dll)
├── setup.sql       ← Script buat database & tabel
└── README.md       ← File ini
```

---

## 🚀 Cara Install (XAMPP / Laragon)

### Langkah 1 — Copy File
Salin folder `menfes/` ke dalam:
- **XAMPP:** `C:\xampp\htdocs\menfes\`
- **Laragon:** `C:\laragon\www\menfes\`

### Langkah 2 — Setup Database
1. Buka **phpMyAdmin** di browser: `http://localhost/phpmyadmin`
2. Klik tab **SQL** di atas
3. Buka file `setup.sql`, copy semua isinya, paste ke kolom SQL
4. Klik **Go / Jalankan**

   ✅ Database `menfes_db` dan tabel `menfes` akan otomatis terbuat lengkap dengan sample data.

### Langkah 3 — Edit Config (jika perlu)
Buka `config.php` dan sesuaikan:

```php
define('DB_HOST', 'localhost');  // biasanya localhost
define('DB_USER', 'root');       // username MySQL
define('DB_PASS', '');           // password MySQL (kosong di XAMPP default)
define('DB_NAME', 'menfes_db');  // nama database
define('SITE_URL', 'http://localhost/menfes'); // URL aplikasi
```

### Langkah 4 — Buka di Browser
```
http://localhost/menfes/
```

---

## 🎮 Fitur Aplikasi

| Fitur | Keterangan |
|-------|------------|
| 🔒 100% Anonim | Tanpa login, tanpa akun |
| ✏ Kirim Menfes | Form dengan validasi lengkap |
| 👁 Live Preview | Preview kartu sebelum kirim |
| 📊 Karakter Counter | Bar progress 300 karakter |
| 🚫 Filter Kata Kasar | Otomatis disensor bintang |
| 🛡 Anti-Spam | Max 3 kiriman per 10 menit |
| 📱 QR Code | Float button generate QR ke form |
| 📄 Pagination | 9 menfes per halaman |
| 🎨 Neo-Brutalism UI | Desain bold, kontras, mencolok |
| 📱 Responsive | Mobile-friendly |

---

## 🗄️ Struktur Database

```sql
CREATE TABLE menfes (
    id         INT UNSIGNED    AUTO_INCREMENT PRIMARY KEY,
    nickname   VARCHAR(50)     NULL,         -- nama samaran (opsional)
    message    TEXT            NOT NULL,     -- isi pesan
    created_at TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    is_visible TINYINT(1)      DEFAULT 1     -- 0 = disembunyikan admin
);
```

---

## 🔧 Kontrol Admin (via phpMyAdmin)

Karena tidak ada panel admin, pengelolaan dilakukan langsung lewat database:

### Hapus Menfes
```sql
DELETE FROM menfes WHERE id = 5;
```

### Sembunyikan tanpa hapus
```sql
UPDATE menfes SET is_visible = 0 WHERE id = 5;
```

### Tampilkan kembali
```sql
UPDATE menfes SET is_visible = 1 WHERE id = 5;
```

### Lihat semua menfes
```sql
SELECT * FROM menfes ORDER BY created_at DESC;
```

---

## 🔒 Keamanan yang Diterapkan

- ✅ **PDO Prepared Statement** — mencegah SQL Injection
- ✅ **htmlspecialchars()** — mencegah XSS
- ✅ **strip_tags()** — menghapus HTML dari input
- ✅ **Session-based spam limit** — max 3 kirim / 10 menit
- ✅ **Filter kata kasar** — kata sensitif diganti `***`
- ✅ **Validasi panjang input** — nickname max 50, pesan max 300 karakter

---

## 💡 Tips & Troubleshooting

**Error: "Koneksi database gagal"**
→ Pastikan MySQL sudah jalan di XAMPP/Laragon, dan setting di `config.php` sudah benar.

**QR Code tidak muncul**
→ Butuh koneksi internet untuk load library qrcode.js dari CDN. Jika offline, tampilkan URL manual.

**Kata kasar tidak difilter**
→ Tambahkan kata di array `$badWords` di `config.php`.

---

## 📚 Teknologi yang Digunakan

- **PHP 7.4+** (Native, tanpa framework)
- **MySQL 5.7+** (via PDO)
- **CSS3** (Grid, Flexbox, Custom Properties, Animations)
- **Vanilla JavaScript** (ES6+)
- **QRCode.js** (CDN, generate QR tanpa API eksternal)
- **Google Fonts** (Syne, Space Grotesk, Bebas Neue)

---

*Dibuat untuk pembelajaran siswa SMK — clean, readable, production-ready.*
