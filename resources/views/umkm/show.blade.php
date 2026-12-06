@extends('layouts.public')

@section('title', $umkm->nama_tempat)

@section('content')
<section class="detail-page" aria-labelledby="business-heading">
    <a href="{{ route('umkm.index') }}" class="back-link">← Kembali ke direktori</a>
    <article class="detail-card">
        <button class="detail-photo business-photo is-loading" type="button" data-image-viewer-trigger aria-label="Lihat foto lengkap {{ $umkm->nama_tempat }}">
            <img src="{{ $umkm->foto_path ? asset('storage/'.$umkm->foto_path) : asset('images/umkm-placeholder.svg') }}" alt="Foto {{ $umkm->nama_tempat }}" width="960" height="720" decoding="async" data-source="database" data-subject="{{ $umkm->nama_tempat }}">
            <span class="photo-zoom-icon" aria-hidden="true"><i class="bi bi-arrows-fullscreen"></i></span>
        </button>
        <div class="detail-content">
            <span class="type-pill category-badge category-badge--{{ config('umkm.category_badges.'.$umkm->jenis_umkm, 'lainnya') }}">{{ $umkm->jenis_umkm ?: 'UMKM Lainnya' }}</span>
            <h1 id="business-heading">{{ $umkm->nama_tempat }}</h1>
            <div class="address-block"><span class="address-icon" aria-hidden="true"><i class="bi bi-geo-alt-fill"></i></span><div><span class="eyebrow">Lokasi usaha</span><p>{{ $umkm->alamat ?: 'Lokasi belum diisi' }}</p></div></div>
            @if($coordinates = $umkm->coordinatesForMaps())
                <a class="button button-blue route-button" target="_blank" rel="noopener noreferrer" href="https://www.google.com/maps/dir/?api=1&amp;destination={{ urlencode($coordinates) }}">Buka rute di Google Maps <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
            @elseif($umkm->alamat)
                <a class="button button-blue route-button" target="_blank" rel="noopener noreferrer" href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($umkm->alamat) }}">Lihat di Google Maps <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
            @endif
        </div>
    </article>
</section>
@endsection
