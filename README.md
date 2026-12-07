# SCAN UMKM AKT

Direktori UMKM Kelurahan Antasan Kecil Timur. Halaman publik dirancang untuk ponsel; halaman admin dipakai untuk mengelola nama usaha, jenis usaha, lokasi, dan foto.

## Menjalankan di Laragon

1. Nyalakan MySQL dari Laragon.
2. Pilih PHP 8.3 di Laragon, lalu buka terminal Laragon di folder proyek ini.
3. Jalankan `php artisan serve --host=0.0.0.0 --port=8000`.
4. Buka `http://127.0.0.1:8000`. Dari ponsel pada Wi-Fi yang sama, gunakan alamat IP komputer dengan port `8000`.

Vite sudah dibuild ke `public/build`. Jika stylesheet diubah, jalankan `npm run build`.

## Akun administrator

Login admin menggunakan kolom `username`, `nama`, dan `password_hash` (bcrypt). Pada Laragon, `ADMIN_DB_CONNECTION=legacy_umkm` membaca akun dari `umkmakt.admin_users`; di deployment, tabel `admin_users` dibuat di database aplikasi oleh migrasi dan akun dapat dibuat dengan `php artisan admin:create`.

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

## Deploy ke Vercel

Proyek ini memakai Laravel dan PHP 8.3. Vercel menjalankannya sebagai container HTTP melalui `Dockerfile.vercel`; runtime container Vercel saat ini masih beta. Database dan penyimpanan foto harus memakai layanan eksternal karena filesystem container tidak cocok untuk menyimpan data aplikasi secara permanen.

1. Hubungkan repository ini ke proyek Vercel. Biarkan Root Directory di root repository dan gunakan `Dockerfile.vercel` sebagai entrypoint container bila pengaturan proyek meminta pilihan runtime.
2. Siapkan database MySQL yang dapat diakses dari Vercel. Tambahkan environment variables `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`. Buat `APP_KEY` dengan `php artisan key:generate --show`; jangan commit atau kirim nilainya ke chat.
3. Set `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`, dan `UMKM_PHOTO_DISK=s3`. Atur `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_URL`, dan bila perlu `AWS_ENDPOINT`, `AWS_USE_PATH_STYLE_ENDPOINT`, serta `AWS_DEFAULT_VISIBILITY` untuk bucket S3 yang dapat menyajikan foto publik. Jangan set `ADMIN_DB_CONNECTION` di Vercel; akun admin akan memakai database aplikasi.
4. Setelah environment database siap, jalankan `php artisan migrate --force` satu kali pada database aplikasi. Buat akun admin dengan `php artisan admin:create`. Foto dan data lama dapat diimpor dari lingkungan yang masih memiliki database `umkmakt` dan folder foto sumber dengan `php artisan umkm:import-legacy`; arahkan environment database target ke database aplikasi dan `UMKM_PHOTO_DISK=s3` agar foto ikut tersalin ke bucket.
5. Deploy sebagai Preview terlebih dahulu, cek halaman publik dan `/login`, lalu promosikan hasil yang sudah dicek ke Production.

Perintah migrasi, pembuatan akun, dan impor dijalankan dari lingkungan dengan PHP 8.3 yang dapat menjangkau database tujuan; tidak dijalankan otomatis saat container web mulai, supaya beberapa instance Vercel tidak berlomba memigrasikan database.
