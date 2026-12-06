@extends('layouts.public')

@section('title', 'Daftar UMKM')

@section('content')
<section class="directory directory-page" id="direktori" aria-labelledby="directory-heading">
    <div class="section-heading">
        <div>
            <span class="eyebrow">Kelurahan Antasan Kecil Timur</span>
            <h1 id="directory-heading">Direktori UMKM</h1>
            <p class="section-intro">Cari usaha warga menurut nama, lokasi, atau jenis usahanya.</p>
        </div>
        <span class="result-count"><strong>{{ $umkms->total() }}</strong> usaha</span>
    </div>
    <form class="filters" method="GET" action="{{ route('umkm.index') }}">
        <label class="search-box"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none">
                <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8" />
                <path d="m16 16 4.2 4.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
            </svg><input type="search" name="q" value="{{ $search }}" placeholder="Cari nama usaha atau lokasi" aria-label="Cari UMKM"></label>
        <select name="jenis" aria-label="Filter jenis usaha">
            <option value="">Semua jenis usaha</option>
            @foreach($jenisList as $jenis)
            <option value="{{ $jenis }}" @selected($selectedType===$jenis)>{{ $jenis }}</option>
            @endforeach
        </select>
        <button class="button button-blue" type="submit">Cari</button>
        @if($search || $selectedType)<a class="clear-filter" href="{{ route('umkm.index') }}">Hapus filter</a>@endif
    </form>

    @if($umkms->count())
    <div class="business-grid">
        @foreach($umkms as $umkm)
            <x-business-card :umkm="$umkm" />
        @endforeach
    </div>
    <div class="pagination pagination-desktop">{{ $umkms->links() }}</div>
    @if($umkms->hasPages())
    <nav class="pagination-mobile" aria-label="Navigasi halaman direktori UMKM">
        @if($umkms->onFirstPage())
            <span class="pagination-mobile-control is-disabled" aria-disabled="true"><i class="bi bi-arrow-left" aria-hidden="true"></i> Sebelumnya</span>
        @else
            <a class="pagination-mobile-control" href="{{ $umkms->previousPageUrl() }}" rel="prev"><i class="bi bi-arrow-left" aria-hidden="true"></i> Sebelumnya</a>
        @endif
        <span class="pagination-mobile-status">Halaman <strong>{{ $umkms->currentPage() }}</strong> dari <strong>{{ $umkms->lastPage() }}</strong></span>
        @if($umkms->hasMorePages())
            <a class="pagination-mobile-control" href="{{ $umkms->nextPageUrl() }}" rel="next">Selanjutnya <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        @else
            <span class="pagination-mobile-control is-disabled" aria-disabled="true">Selanjutnya <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
        @endif
    </nav>
    @endif
    @else
    <div class="empty-state">
        <i class="bi bi-shop-window" aria-hidden="true"></i>
        <h2>Belum ada usaha yang cocok</h2>
        <p>Coba kata pencarian atau jenis usaha yang berbeda.</p><a href="{{ route('umkm.index') }}">Lihat semua usaha</a>
    </div>
    @endif
</section>
@endsection
