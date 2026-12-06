@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
<section class="hero" style="--hero-background-image: url('{{ asset('images/background-masjid.jpg') }}')">
    <div class="hero-copy">
        <h1><span>SCAN</span><em>UMKM AKT</em></h1>
        <p class="hero-subtitle">Sistem Cepat Akses Niaga UMKM</p>
        <p class="hero-tagline">“Scan Mudah, UMKM Makin Dikenal.”</p>
        <p class="hero-meaning">Masyarakat cukup memindai QR Code untuk menemukan produk dan lokasi UMKM.</p>
        <h2>KELURAHAN ANTASAN KECIL TIMUR</h2>
        <a class="button button-yellow hero-action" href="{{ route('umkm.index') }}">
            Jelajahi direktori <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
    </div>
    <div class="hero-brand">
        <img src="{{ asset('images/scan-umkm-brand.png') }}" alt="SCAN UMKM AKT — Direktori UMKM Kelurahan Antasan Kecil Timur" width="1363" height="539">
    </div>
</section>

<section class="category-section" id="kategori" aria-labelledby="category-heading">
    <div class="category-heading">
        <div><span class="eyebrow">Temukan usaha sesuai kebutuhan</span>
            <h2 id="category-heading">Jelajahi kategori</h2>
        </div>
        <span class="category-count">{{ count($jenisList) }} jenis usaha</span>
    </div>
    <nav class="category-grid" aria-label="Kategori usaha">
        @foreach($jenisList as $category)
        <a class="category-tile" href="{{ route('umkm.index', ['jenis' => $category]) }}">
            <span class="category-icon"><x-category-icon :name="config('umkm.category_icons.'.$category, 'grid')" /></span>
            <span class="category-label">{{ $category }}</span>
        </a>
        @endforeach
    </nav>
</section>

@if ($featuredUmkms->isNotEmpty())
<section class="home-featured-section" aria-labelledby="featured-heading">
    <div class="home-featured-heading">
        <div>
            <span class="eyebrow">Terbaru ditambahkan</span>
            <h2 id="featured-heading">Usaha terbaru</h2>
        </div>
        <a class="home-featured-link" href="{{ route('umkm.index') }}">
            Lihat semua <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
    </div>
    <div class="business-grid home-business-grid">
        @foreach($featuredUmkms as $umkm)
        <x-business-card :umkm="$umkm" :featured="true" />
        @endforeach
    </div>
</section>
@endif
@endsection