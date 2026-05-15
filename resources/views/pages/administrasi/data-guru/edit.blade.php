@extends('components.main')

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="/data-guru">Guru</a>
    </li>
    <li class="breadcrumb-item text-sm text-dark active">Edit</li>
</ol>
<h6 class="font-weight-bolder mb-0">Data Guru</h6>
@endsection

@section('content')
<div class="container-fluid py-4">
<div class="row">
<div class="col-12">
<div class="card my-4">

<div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
    <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
        <h6 class="text-white text-capitalize ps-3">Edit Data Pengajar</h6>
    </div>
</div>

<div class="card-body">

<form action="/administrasi/guru-update/{{ $guru->id }}" method="POST" enctype="multipart/form-data">
@csrf
@method('PUT')

{{-- ERROR --}}
@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">

{{-- ================= DATA ================= --}}

<div class="col-md-6">
    <label>NIP</label>
    <input type="text" name="nip" class="form-control"
        value="{{ $guru->nip }}" readonly>
</div>

<div class="col-md-6">
    <label>Nama</label>
    <input type="text" name="nama" class="form-control"
        value="{{ old('nama', $guru->nama) }}" required>
</div>

<div class="col-md-6">
    <label>No Telepon</label>
    <input type="text" name="no_telp" class="form-control"
        value="{{ $guru->no_telp }}" readonly>
</div>

<div class="col-md-6">
    <label>Agama</label>
    <select class="form-control" disabled>
        <option>{{ ucfirst($guru->agama) }}</option>
    </select>
    <input type="hidden" name="agama" value="{{ $guru->agama }}">
</div>

<div class="col-md-6">
    <label>Tempat Lahir</label>
    <input type="text" name="tempat_lahir"
        class="form-control"
        value="{{ $guru->tempat_lahir }}" readonly>
</div>

<div class="col-md-6">
    <label>Tanggal Lahir</label>
    <input type="date" name="tanggal_lahir"
        class="form-control"
        value="{{ $guru->tanggal_lahir }}" readonly>
</div>

{{-- ================= ALAMAT ================= --}}
@php
    $alamat = json_decode($guru->alamat, true);
@endphp

<div class="col-md-4">
    <label>Provinsi</label>
    <input type="text" name="alamat[provinsi]"
        class="form-control"
        value="{{ $alamat['provinsi'] ?? '' }}" required>
</div>

<div class="col-md-4">
    <label>Kelurahan</label>
    <input type="text" name="alamat[kelurahan]"
        class="form-control"
        value="{{ $alamat['kelurahan'] ?? '' }}" required>
</div>

<div class="col-md-4">
    <label>Kecamatan</label>
    <input type="text" name="alamat[kecamatan]"
        class="form-control"
        value="{{ $alamat['kecamatan'] ?? '' }}" required>
</div>

<div class="col-md-6">
    <label>Detail Alamat</label>
    <textarea name="alamat[lanjutan]" class="form-control">{{ $alamat['lanjutan'] ?? '' }}</textarea>
</div>

{{-- ================= JENIS KELAMIN ================= --}}
<div class="col-md-6">
    <label>Jenis Kelamin</label><br>

    <input type="radio" value="laki-laki"
        {{ $guru->jenis_kelamin == 'laki-laki' ? 'checked' : '' }} disabled> Laki-laki

    <input type="radio" value="perempuan"
        {{ $guru->jenis_kelamin == 'perempuan' ? 'checked' : '' }} disabled> Perempuan

    <input type="hidden" name="jenis_kelamin" value="{{ $guru->jenis_kelamin }}">
</div>

{{-- ================= FOTO ================= --}}
<div class="col-md-6 mt-3">
    <label>Foto</label><br>

    {{-- preview foto --}}
    <img src="{{ asset('storage/'.$guru->foto) }}"
        class="img-thumbnail mb-2"
        width="50%"
        id="preview">

    {{-- upload --}}
    <input type="file" name="foto" class="form-control"
        onchange="previewFoto(event)">
</div>

</div>

{{-- ================= BUTTON ================= --}}
<div class="text-end mt-4">
    <a href="/administrasi/guru" class="btn btn-danger">Kembali</a>
    <button type="submit" class="btn btn-primary">
        Simpan
    </button>
</div>

</form>
</div>
</div>
</div>
</div>
</div>

{{-- SCRIPT PREVIEW --}}
<script>
function previewFoto(event) {
    let preview = document.getElementById('preview');
    preview.src = URL.createObjectURL(event.target.files[0]);
}
</script>

@endsection