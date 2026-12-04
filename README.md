# SIAKAD — Sistem Informasi Akademik

<p align="center">
  <strong>Aplikasi manajemen akademik sekolah berbasis web</strong><br/>
  Dibangun dengan PHP · CodeIgniter · MySQL
</p>

<p align="center">
  <img src="sistem-informasi-akademik/PAGE1.PNG" width="420" alt="Halaman Login SIAKAD"/>
  <img src="sistem-informasi-akademik/PAGE2.PNG" width="420" alt="Dashboard SIAKAD"/>
</p>
<p align="center">
  <img src="sistem-informasi-akademik/PAGE3.PNG" width="420" alt="Modul Transaksi"/>
  <img src="sistem-informasi-akademik/PAGE4.PNG" width="420" alt="Laporan & Raport"/>
</p>

---

## Ringkasan

**SIAKAD** membantu sekolah mengelola data akademik secara terpusat: data master, transaksi nilai & absensi, hingga laporan raport. Sistem mendukung multi-role (Admin, Guru/Wali Kelas, Siswa) sehingga setiap pengguna hanya melihat menu yang relevan.

| Item | Detail |
|------|--------|
| Framework | CodeIgniter 2.x |
| Bahasa | PHP |
| Database | MySQL / MariaDB |
| UI | Bootstrap 3 |
| Author | Rizq |

---

## Fitur Utama

### Autentikasi & Role
- Login multi-level (Admin, Kepala Sekolah, Guru, Wali Kelas, Siswa)
- Dashboard menyesuaikan hak akses
- Pengaturan ganti password

### Data Master
- User · Siswa · Guru · Kelas · Pelajaran
- Tahun Ajaran · Jenis Nilai · Ekstrakurikuler · Kepribadian

### Transaksi
- Penempatan siswa ke kelas (Tempati)
- Penunjukan Wali Kelas & Guru Bidang Studi
- Jadwal pelajaran
- Absensi siswa
- Nilai pelajaran, kepribadian, dan ekstrakurikuler
- Pengumuman akademik

### Laporan
- Laporan siswa, nilai, jadwal
- Cetak **Raport PDF** (TCPDF)
- Tampilan grafik nilai untuk siswa

---

## Struktur Proyek

```text
siakad/
├── README.md
├── .gitignore
└── sistem-informasi-akademik/     ← aplikasi utama
    ├── index.php
    ├── application/               ← controllers, models, views, config
    ├── assets/                    ← CSS, JS, images, TinyMCE
    ├── db/
    │   └── sekolah.sql            ← skema + data contoh
    ├── system/                    ← core CodeIgniter
    └── PAGE*.PNG                  ← screenshot
```

---

## Persyaratan

- PHP **5.6+** (disarankan 7.4 untuk shared hosting modern; uji dulu di server Anda)
- MySQL 5.6+ / MariaDB
- Apache dengan `mod_rewrite` (opsional)
- Ekstensi PHP: `mysqli`, `mbstring`, `gd`

---

## Instalasi Lokal (XAMPP)

1. Salin folder proyek ke `htdocs` (contoh: `C:\xampp\htdocs\siakad`).
2. Jalankan **Apache** dan **MySQL** di XAMPP.
3. Buat database `sekolah`, lalu import:

   ```text
   sistem-informasi-akademik/db/sekolah.sql
   ```

4. Salin konfigurasi database:

   ```bash
   cd sistem-informasi-akademik/application/config
   copy database.php.example database.php
   ```

   Sesuaikan `hostname`, `username`, `password`, dan `database` di `database.php`.

5. Buka di browser:

   ```text
   http://localhost/siakad/sistem-informasi-akademik/
   ```

---

## Akun Demo

Gunakan hanya untuk development / demo. **Ganti password segera** setelah instalasi.

| Role | Username | Password |
|------|----------|----------|
| Administrator | `admin` | `pass` |
| Wali Kelas | `wakel1` | `wakel1` |
| Guru | `guru1` | `guru1` |
| Siswa | `user2` | `user2` |

---

## Deploy ke Hosting

Checklist singkat sebelum go-live:

1. Upload isi folder `sistem-informasi-akademik` ke `public_html` (atau subfolder).
2. Buat database MySQL di panel hosting, lalu import `db/sekolah.sql`.
3. Buat `application/config/database.php` dari `database.php.example` dengan kredensial hosting.
4. Set di `index.php`:

   ```php
   define('ENVIRONMENT', 'production');
   ```

5. Pastikan `db_debug = FALSE` di `database.php`.
6. Ubah semua password akun demo.
7. Aktifkan **HTTPS** (SSL) di domain Anda.
8. Set `base_url` di `application/config/config.php` jika URL tidak terdeteksi otomatis, contoh:

   ```php
   $config['base_url'] = 'https://domain-anda.id/';
   ```

---

## Keamanan (Catatan Penting)

Proyek ini layak sebagai **portofolio / demo akademik**, tetapi untuk pemakaian produksi sekolah nyata perlu penguatan tambahan:

| Status | Item |
|--------|------|
| Perlu perhatian | Password masih di-hash **MD5** (sudah usang) |
| Perlu perhatian | CSRF protection default **OFF** |
| Perlu perhatian | Global XSS filtering default **OFF** |
| Perlu perhatian | `encryption_key` masih contoh lemah |
| Sudah lebih aman untuk publik | File demo berisi kredensial pribadi telah dihapus |
| Sudah lebih aman untuk publik | Template `database.php.example` + `.gitignore` disediakan |

Rekomendasi lanjutan sebelum produksi penuh: migrasi hash ke `password_hash()` / bcrypt, aktifkan CSRF, filter XSS, ganti encryption key, dan batasi upload berkas.

---

## Kontribusi & Lisensi

Proyek ini dikembangkan sebagai sistem informasi akademik sekolah. Silakan fork dan sesuaikan untuk kebutuhan institusi Anda dengan tetap memperhatikan aspek keamanan.

---

<p align="center">
  Dibuat dengan ❤️ oleh <strong>Rizq</strong>
</p>
