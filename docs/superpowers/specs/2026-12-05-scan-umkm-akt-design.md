# SCAN UMKM AKT — Rancangan Produk

Tanggal: 2026-12-05
Status: Disetujui; implementasi awal selesai

## Tujuan

Membuat situs SCAN UMKM AKT sebagai direktori usaha UMKM Kelurahan Antasan Kecil Timur. Pengunjung memindai satu QR umum dan langsung membuka direktori, terutama dari ponsel. Situs membantu warga menemukan usaha lokal serta membuka rute menuju lokasinya.

## Pengguna dan kebutuhan

- **Pengunjung:** tanpa login; menjelajah direktori, mencari dan menyaring UMKM, melihat nama usaha, jenis usaha, foto, dan lokasi, lalu membuka rute berdasarkan koordinat.
- **Admin:** login; mengelola data UMKM melalui antarmuka yang nyaman digunakan di desktop.

## Cakupan versi pertama

- Beranda direktori mobile-first dengan identitas SCAN UMKM AKT dan tagline “Scan Mudah, UMKM Makin Dikenal.” Logo utama direncanakan memakai gambar pertama yang dikirim; gambar keempat dipakai sebagai latar.
- Daftar UMKM dalam kartu yang mudah dipindai, pencarian nama usaha/lokasi/jenis, dan filter jenis usaha.
- Halaman detail satu usaha menampilkan hanya nama usaha, lokasi, foto, dan jenis usaha. Koordinat dipakai untuk tombol rute, bukan sebagai informasi teks terpisah.
- Tombol peta/rute memakai koordinat usaha. Pilihan penyedia peta dan bentuk tautan akan diputuskan saat implementasi setelah memastikan koordinat yang tersedia.
- Area admin terautentikasi untuk menambah, mengubah, dan menghapus data UMKM. Form admin tahap awal memakai nama usaha, jenis usaha, alamat, koordinat, dan foto.
- Tampilan responsif: alur pengunjung diprioritaskan untuk ponsel; pengelolaan admin dioptimalkan untuk desktop, tetapi tetap responsif.

## Data UMKM dari referensi


Kolom yang tampak pada gambar: `id`, `tahun_rakorbang`, `rt`, `kategori`, `nama_tempat`, `jenis_umkm`, `nama_pemilik`, `gender_pemilik`, `no_hp`, `alamat`, `titik_koordinat`, `foto`, `keterangan`, `created_at`. Database hasil impor tersedia sebagai `umkmakt.data_ekonomi` dan dibaca tanpa mengubah tabel sumber. Sebanyak 62 baris kategori UMKM disalin ke database aplikasi `scan_umkm_akt`; hanya nama, jenis, alamat, koordinat, dan foto yang dipetakan. Koordinat aktual berbentuk `latitude,longitude`; 62 foto JPG tersedia di folder aset lama dan telah disalin ke storage publik aplikasi. Data kualitas: 57 alamat kosong, 1 jenis usaha kosong, dan 3 koordinat kosong. Nilai yang kosong tetap nullable dan ditandai di tampilan; tombol rute hanya muncul bila koordinat tersedia. Antarmuka publik hanya menampilkan nama usaha, lokasi, foto, dan jenis usaha. Tahap admin mengelola nama, jenis, alamat, koordinat, dan foto. Kolom pemilik/kontak dan keterangan dari sumber tidak disalin atau ditampilkan.

## Bukan cakupan

- Akun atau login untuk pengunjung.
- QR unik untuk masing-masing UMKM; versi pertama memakai satu QR menuju direktori.
- Katalog produk per usaha.
- Favorit dan info/promosi.
- Dashboard analitik atau transaksi.

## Pendekatan yang dipilih

1. **PHP + MySQL sederhana:** paling ringan di Laragon, tetapi struktur autentikasi, validasi, dan pengelolaan akan lebih manual.
2. **Laravel + MySQL (dipilih):** menyediakan struktur aplikasi, routing, validasi, autentikasi admin, serta pola migrasi dan model yang lebih mudah dikembangkan. Tradeoff-nya adalah menyiapkan framework dan dependensinya.

Laravel dipilih oleh pengguna. Implementasi menggunakan Laravel 13, Blade, Fortify, dan MySQL Laragon. Database aplikasi dipisahkan dari database impor dan sinkronisasi data dilakukan melalui perintah `umkm:import-legacy`.

## Batasan dan asumsi

- Folder proyek yang diperiksa saat ini kosong; belum ada implementasi atau konfigurasi framework yang perlu dipertahankan.
- Lingkungan CLI saat diperiksa memakai PHP 8.1.10; Composer tersedia di bundel Laragon tetapi tidak ada di `PATH`, dan Node.js/npm tersedia. Laravel 13 membutuhkan PHP 8.3 atau lebih baru, sehingga rencana mengasumsikan penambahan versi PHP Laragon 8.3+ secara berdampingan, tanpa mengganti versi 8.1 yang ada.
- Gambar struktur tabel menjadi acuan awal. Jangan mengasumsikan tabel aktual atau isi datanya cocok persis sebelum diperiksa.
- Pengunjung tidak perlu memasang aplikasi; QR membuka situs web biasa.
- Admin membutuhkan autentikasi; peran admin tunggal cukup untuk versi pertama kecuali kebutuhan berbeda ditemukan.
- Foto dapat kosong karena kolom `foto` nullable; tampilan harus tetap layak tanpa foto.
- Penghapusan data dilakukan permanen setelah konfirmasi di antarmuka admin; data terhapus dapat dimasukkan kembali oleh admin.
- Tahap pertama berjalan lokal di Laragon. Publikasi ke domain/hosting berada di luar cakupan saat ini.

## Kriteria berhasil

- QR umum membuka halaman direktori yang nyaman di layar ponsel.
- Pengunjung dapat menemukan UMKM dengan pencarian nama/lokasi/jenis usaha dan filter jenis usaha.
- Tombol rute dapat membawa pengunjung ke lokasi yang benar dari koordinat yang tersimpan.
- Admin dapat masuk dan melakukan CRUD data tanpa membuat katalog produk.
- Tidak ada menu favorit atau promo di alur publik.

## Asumsi implementasi untuk disetujui

- “Lokasi” pada direktori berarti alamat yang bisa dibaca; titik koordinat tetap diperlukan untuk rute.
- Gambar pertama digunakan sebagai logo utama. Gambar keempat digunakan sebagai latar. Dua gambar lain tidak dipakai di tampilan awal.
- Pencarian mencakup nama usaha, alamat/lokasi, dan jenis usaha; jenis usaha menjadi filter.
- Impor nanti hanya memetakan data yang diperlukan untuk cakupan awal (nama, jenis, alamat, koordinat, foto) dan tidak mengubah sumber lama.
- Verifikasi versi PHP, Laravel, mesin database, tabel aktual, serta tipe/format koordinat sebelum migrasi dan impor.
- Pilih tautan peta/rute eksternal tanpa API berbayar jika format koordinat mendukung.
- Tentukan cara upload/penyimpanan foto setelah memeriksa infrastruktur yang tersedia.
