@php
    $defaultActive = request()->routeIs('home') ? 'home' : 'directory';
@endphp

<nav class="bottom-navigation fixed-bottom" aria-label="Navigasi utama" data-default-active="{{ $defaultActive }}">
    <div class="bottom-navigation-inner d-flex justify-content-center align-items-stretch">
        <a class="bottom-nav-item {{ $defaultActive === 'home' ? 'is-active' : '' }}" href="{{ route('home') }}" data-bottom-nav="home" @if($defaultActive === 'home') aria-current="page" @endif>
            <i class="bi bi-house-door-fill" aria-hidden="true"></i><span>Beranda</span>
        </a>
        <a class="bottom-nav-item {{ $defaultActive === 'directory' ? 'is-active' : '' }}" href="{{ route('umkm.index') }}" data-bottom-nav="directory" @if($defaultActive === 'directory') aria-current="page" @endif>
            <i class="bi bi-shop-window" aria-hidden="true"></i><span>Direktori UMKM</span>
        </a>
    </div>
</nav>
