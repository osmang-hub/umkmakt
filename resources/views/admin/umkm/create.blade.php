@extends('layouts.admin')
@section('title','Tambah UMKM')@section('crumb','Tambah UMKM')
@section('content')<div class="admin-page-heading"><div><span class="eyebrow">DIREKTORI USAHA WARGA</span><h1>Tambah UMKM</h1><p>Lengkapi informasi usaha untuk ditampilkan di direktori publik.</p></div></div><section class="admin-form-card"><form action="{{ route('admin.umkm.store') }}" method="POST" enctype="multipart/form-data">@csrf @include('admin.umkm._form',['submitLabel'=>'Simpan UMKM'])</form></section>@endsection
