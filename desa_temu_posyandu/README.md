# DDESA TEMU POSYANDU

Sistem Informasi Posyandu — PHP native + MySQL, dengan fitur tambah, edit, hapus (CRUD penuh) untuk data Balita, Ibu Hamil, dan Petugas.

## 📁 Struktur Folder
```
esa-temu-posyandu/
├── .env.example              # Template kredensial database (copy jadi .env)
├── config/
│   └── config.php            # Koneksi database (fleksibel: .env > env var > default localhost)
├── includes/
│   └── functions.php         # Fungsi bantu (auth, flash message, badge)
├── assets/
│   ├── tw-config.php         # Konfigurasi animasi custom Tailwind (reusable)
│   ├── header.php            # Head + layout shell (sidebar & topbar fixed, konten scroll)
│   ├── sidebar.php           # Menu sidebar
│   ├── footer.php            # Script JS (modal, dark mode, ripple, count-up)
│   └── style.css             # Semua styling & animasi
├── database/
│   └── esa_temu_posyandu.sql   # Import ini ke MySQL
├── index.php                 # Landing page (redirect ke dashboard kalau sudah login)
├── login.php / login_process.php / logout.php
├── dashboard.php
├── balita.php / balita_process.php        # CRUD Balita
├── ibu_hamil.php / ibu_process.php        # CRUD Ibu Hamil
├── petugas.php / petugas_process.php      # CRUD Petugas
├── jadwal.php / jadwal_process.php        # CRUD Jadwal Kegiatan (baru)
├── imunisasi.php / imunisasi_process.php  # CRUD Imunisasi Balita (baru)
├── gizi.php                  # Laporan gizi (chart real dari DB)
├── ekspor.php / export_csv.php / print_report.php  # Ekspor CSV & cetak PDF
```

## 🚀 Cara Install (localhost, hosting, atau cloud DB — bebas)

Konfigurasi database **otomatis fleksibel**: kalau ada file `.env`, sistem pakai kredensial dari situ; kalau tidak ada, otomatis fallback ke default localhost/XAMPP. Jadi bisa dipindah ke hosting/cloud manapun tanpa edit kode PHP.

1. **Copy folder** `esa-temu-posyandu` ke tempat project kamu (htdocs XAMPP, public_html hosting, dll).
2. **Buat database**: import `database/esa_temu_posyandu.sql` lewat phpMyAdmin (atau tool sejenis di hosting/cloud kamu). File ini otomatis bikin database, tabel, dan data contoh.
3. **(Opsional) Atur kredensial**: kalau pakai selain localhost default, copy `.env.example` jadi `.env`, lalu isi:
   ```
   DB_HOST=host_database_kamu
   DB_PORT=3306
   DB_NAME=nama_database
   DB_USER=username_database
   DB_PASS=password_database
   APP_URL=http://domain-kamu.com
   ```
   Kalau tidak bikin `.env`, sistem otomatis pakai localhost/root/kosong (default XAMPP).
4. **Nyalakan web server & MySQL**, lalu buka **`index.php`** sebagai halaman utama. Ini otomatis jadi halaman pembuka — kalau sudah login, langsung diarahkan ke dashboard.

## 🔑 Login Default
- Username: `admin`
- Password: `admin123`

Kolom login sengaja dikosongkan (tidak auto-fill) — isi manual. Password tersimpan ter-hash (bcrypt) di tabel `users`. Untuk mengganti akun, edit lewat phpMyAdmin (gunakan `password_hash()` PHP untuk membuat hash baru).

## ✨ Fitur
- Landing page + login dengan tema **indigo/violet premium**, grid pattern, dan animasi Tailwind (float, wiggle, fade-in-up, scale-in)
- Dashboard dengan angka statistik count-up dari database asli + widget "Jadwal Kegiatan Terdekat"
- **CRUD penuh** (Tambah / Edit / Hapus) untuk: Balita, Ibu Hamil, Petugas
- 🆕 **Jadwal Kegiatan Posyandu** — atur agenda (penimbangan, imunisasi rutin, kelas ibu hamil, dll) lengkap dengan tanggal, waktu, dan lokasi
- 🆕 **Imunisasi Balita** — catat riwayat & jadwal imunisasi per balita (BCG, Polio, DPT-HB-Hib, Campak/MR, dst) dengan filter status Sudah/Belum/Ditunda
- Pencarian data di tabel Balita & Ibu Hamil
- Laporan gizi dengan chart doughnut (Chart.js) dari data real
- Ekspor data ke CSV (bisa dibuka di Excel)
- Cetak laporan ke PDF (lewat dialog print browser)
- Dark / Light mode (sidebar selalu gelap by design, konten mengikuti toggle)
- **Sidebar & topbar tidak ikut scroll** — hanya konten utama yang scroll
- Topbar dengan search bar, ikon notifikasi, dan avatar chip petugas
- Animasi: fade-in bertahap (stagger), hover lift pada kartu, ripple pada tombol, modal pop-in, count-up angka, badge berdenyut, dot-grid background, dsb

## 🎨 Desain
Tema utama: **indigo → violet gradient** (ikon, tombol, sidebar aktif, header modal) dipadukan dengan aksen **amber** untuk highlight dan warna semantik (**emerald**=baik/sukses, **amber**=perhatian, **rose**=risiko/hapus). Sidebar berupa panel gelap (navy → indigo → violet) yang selalu konsisten baik di light maupun dark mode, sementara area konten mengikuti toggle Dark/Light.

## 🛠️ Kustomisasi lanjutan
- Warna tema: cari kelas `teal-` di seluruh file, atau ubah CSS variabel di `assets/style.css`.
- Animasi Tailwind custom: edit `assets/tw-config.php` (dipakai bersama di index, login, dan semua halaman dashboard).
- Tambah kolom baru: ubah query `CREATE TABLE` di file `.sql`, lalu sesuaikan form & proses terkait.
