# SCAN UMKM AKT

Direktori UMKM Kelurahan Antasan Kecil Timur. Halaman publik dirancang untuk ponsel; halaman admin dipakai untuk mengelola nama usaha, jenis usaha, lokasi, dan foto.

## Menjalankan di Laragon

1. Nyalakan MySQL dari Laragon.
2. Pilih PHP 8.3 di Laragon, lalu buka terminal Laragon di folder proyek ini.
3. Jalankan `php artisan serve --host=0.0.0.0 --port=8000`.
4. Buka `http://127.0.0.1:8000`. Dari ponsel pada Wi-Fi yang sama, gunakan alamat IP komputer dengan port `8000`.

Vite sudah dibuild ke `public/build`. Jika stylesheet diubah, jalankan `npm run build`.

## Akun administrator

Login admin menggunakan akun pada tabel `umkmakt.admin_users`. Kolom login yang dipakai adalah `username`, `nama`, dan `password_hash` (bcrypt). Masukkan username dan kata sandi yang sudah tercatat di tabel tersebut.

Untuk membuat admin tambahan dari terminal Laragon:

```powershell
php artisan admin:create
```

Nama, username, dan kata sandi diminta secara interaktif. Kata sandi tidak dicetak dan tidak disimpan di source code. Halaman login ada di `/login`.

## Database dan impor

- Data direktori aplikasi memakai database `scan_umkm_akt`; migrasi tabel `umkms` sudah dijalankan di sana.
- Autentikasi admin memakai tabel `umkmakt.admin_users` yang sudah tersedia. Tabel akun aplikasi `scan_umkm_akt.users` tidak digunakan untuk login admin.
- Data impor berada di `umkmakt.data_ekonomi`. Aplikasi membaca tabel sumber itu saat perintah impor dijalankan, lalu menyimpan hanya kolom yang dipakai direktori ke database aplikasi. Tabel sumber tidak diubah.
- Jalankan ulang impor dengan `php artisan umkm:import-legacy`. Perintah ini memperbarui baris yang sudah terimpor berdasarkan ID sumber dan menyalin foto yang belum ada.
- Pratinjau jumlah data tanpa menyalin dengan `php artisan umkm:import-legacy --dry-run`.
- Foto sumber saat ini diambil dari `C:/laragon/www/e-musang/assets/data_ekonomi`, diatur melalui `LEGACY_UMKM_PHOTO_DIRECTORY` pada `.env`.
- Dari 62 UMKM, seluruh foto tersedia. Sebanyak 57 belum memiliki alamat, 1 belum memiliki jenis usaha, dan 3 belum memiliki koordinat. Isian kosong tetap ditandai; tombol rute hanya tampil saat koordinat tersedia. Admin dapat melengkapi data tersebut.

## Halaman

- `/` — beranda SCAN UMKM AKT dengan kategori usaha.
- `/direktori` — daftar UMKM; jadikan alamat ini tujuan QR umum agar pengunjung scan langsung masuk ke direktori.
- `/umkm/{id}` — informasi nama, jenis usaha, foto, dan lokasi satu UMKM.
- `/login` — login admin.
- `/admin/umkm` — daftar serta pengelolaan UMKM setelah admin masuk.

QR lokal hanya cocok untuk uji coba di jaringan yang sama. QR cetak memerlukan URL publik yang tetap.
