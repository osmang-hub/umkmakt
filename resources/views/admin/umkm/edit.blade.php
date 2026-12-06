@extends('layouts.admin')
@section('title','Ubah UMKM')@section('crumb','Ubah UMKM')
@section('content')<div class="admin-page-heading"><div><span class="eyebrow">DIREKTORI USAHA WARGA</span><h1>Ubah data UMKM</h1><p>Perbarui informasi {{ $umkm->nama_tempat }}.</p></div></div><section class="admin-form-card"><form action="{{ route('admin.umkm.update',$umkm) }}" method="POST" enctype="multipart/form-data">@csrf @method('PUT') @include('admin.umkm._form',['submitLabel'=>'Simpan perubahan'])</form></section>@endsection
