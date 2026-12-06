<!DOCTYPE html>
<html lang="id" data-type="software">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#073d78">
    <meta name="page-type" content="software">
    <meta name="site-kind" content="software">
    <meta name="description" content="Jelajahi direktori UMKM Kelurahan Antasan Kecil Timur. Temukan jenis usaha, alamat, foto, dan lokasi usaha warga.">
    <meta property="og:title" content="@yield('title', 'SCAN UMKM AKT') — SCAN UMKM AKT">
    <meta property="og:description" content="Direktori UMKM Kelurahan Antasan Kecil Timur, Banjarmasin.">
    <meta property="og:type" content="website">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Funnel+Display:wght@400..700&family=Funnel+Sans:wght@400..600&display=swap" rel="stylesheet">
    <script>
        (() => {
            let savedTheme = null;
            try { savedTheme = localStorage.getItem('umkm-public-theme'); } catch {}
            const theme = savedTheme || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.dataset.theme = theme;
        })();
    </script>
    <title>@yield('title', 'SCAN UMKM AKT') — SCAN UMKM AKT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="public-site">
    <a class="skip-link" href="#konten-utama">Lewati ke konten</a>
    <main class="site-shell {{ request()->routeIs('home') ? 'with-hero' : '' }}" id="konten-utama">
        <header class="site-header">
            <a href="{{ route('home') }}" class="government-marks" aria-label="Beranda SCAN UMKM AKT">
                <span class="government-city-group">
                    <img class="government-mark government-mark-city" src="{{ asset('images/LOGO_KOTA_BANJARMASIN_PNG.png') }}" alt="Logo Kota Banjarmasin">
                    <span class="government-city-copy">
                        <span>Kelurahan</span>
                        <span>Antasan Kecil Timur</span>
                        <span>Kecamatan Banjarmasin Utara</span>
                    </span>
                </span>
                <img class="government-mark government-mark-500" src="{{ asset('images/500-BJM-Footer.png') }}" alt="500 Tahun Banjarmasin">
                <img class="government-mark government-mark-motto" src="{{ asset('images/scan-umkm-logo.png') }}" alt="Banjarmasin Maju Sejahtera">
            </a>
            <button class="theme-toggle" type="button" data-theme-toggle aria-label="Aktifkan mode gelap" aria-pressed="false">
                <i class="bi bi-moon-stars-fill" data-theme-icon aria-hidden="true"></i>
                <span data-theme-label>Mode gelap</span>
            </button>
        </header>
        @yield('content')
        <footer class="site-footer">
            <span class="site-footer-tagline">Mendukung usaha lokal, menguatkan Antasan Kecil Timur.</span>
            <a class="footer-admin-link" href="{{ route('login') }}">
                <i class="bi bi-lock-fill" aria-hidden="true"></i>
                Admin
            </a>
        </footer>
    </main>
    <x-public-bottom-nav />
    <dialog class="photo-lightbox" data-photo-lightbox aria-label="Tampilan gambar penuh">
        <button class="photo-lightbox-close" type="button" data-photo-lightbox-close aria-label="Tutup tampilan gambar">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
        <figure>
            <img data-photo-lightbox-image alt="">
        </figure>
    </dialog>
    <div class="page-transition" aria-hidden="true"></div>
</body>
</html>
