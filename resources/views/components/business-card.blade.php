@props(['umkm', 'featured' => false])

@php
    $photoUrl = $umkm->foto_path
        ? asset('storage/'.$umkm->foto_path)
        : asset('images/umkm-placeholder.svg');
    $category = $umkm->jenis_umkm ?: 'UMKM Lainnya';
    $mapQuery = $umkm->coordinatesForMaps() ?: $umkm->alamat;
@endphp

<article @class(['business-card', 'home-business-card' => $featured])>
    <button class="business-photo is-loading" type="button" data-image-viewer-trigger aria-label="Lihat foto lengkap {{ $umkm->nama_tempat }}">
        <img
            src="{{ $photoUrl }}"
            alt="Foto {{ $umkm->nama_tempat }}"
            width="640"
            height="480"
            loading="lazy"
            decoding="async"
            data-source="database"
            data-subject="{{ $umkm->nama_tempat }}"
        >
        <span class="type-pill category-badge category-badge--{{ config('umkm.category_badges.'.$umkm->jenis_umkm, 'lainnya') }}">{{ $category }}</span>
        <span class="photo-zoom-icon" aria-hidden="true"><i class="bi bi-arrows-fullscreen"></i></span>
    </button>
    <div class="business-info">
        <h3><a href="{{ route('umkm.show', $umkm) }}">{{ $umkm->nama_tempat }}</a></h3>
        <p>
            <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
            <span>{{ $umkm->alamat ?: 'Lokasi belum diisi' }}</span>
        </p>
        <a class="card-link" href="{{ route('umkm.show', $umkm) }}">
            Lihat detail usaha <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
        </a>
    </div>
    @if($mapQuery)
        <a class="business-map-link" href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($mapQuery) }}" target="_blank" rel="noopener noreferrer" aria-label="Lihat lokasi {{ $umkm->nama_tempat }} di Google Maps">
            <svg class="business-map-mark" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                <path d="m5 9 9-4 11 4 10-4v26l-10 4-11-4-9 4V9Z" fill="#E7F3FA" stroke="#78A7C2" stroke-width="1.5" stroke-linejoin="round" />
                <path d="M14 5v26m11-22v26" stroke="#78A7C2" stroke-width="1.5" />
                <path d="M25 10a6 6 0 0 0-6 6c0 4.2 6 10 6 10s6-5.8 6-10a6 6 0 0 0-6-6Z" fill="#4285F4" />
                <circle cx="25" cy="16" r="2.1" fill="#fff" />
                <path d="M7 27h6v5l-6 2v-7Z" fill="#34A853" />
                <path d="M27 30v3l8-3v-5h-4" fill="#FBBC04" />
            </svg>
            <span class="business-map-copy">
                <strong>Google Maps</strong>
                <span>{{ $umkm->alamat ?: 'Lihat lokasi usaha' }}</span>
            </span>
            <i class="bi bi-arrow-up-right business-map-arrow" aria-hidden="true"></i>
        </a>
    @endif
</article>
