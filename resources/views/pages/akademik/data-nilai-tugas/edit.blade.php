@extends('components.main')

@section('title-content')
    Edit Nilai Tugas
@endsection

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">

    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="{{ route('dashboard.admin') }}">
            Dashboard
        </a>
    </li>

    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark"
           href="{{ route('data.nilai.index') }}">
            Data Nilai
        </a>
    </li>

    <li class="breadcrumb-item text-sm text-dark active">
        Edit Nilai
    </li>

</ol>

<h6 class="font-weight-bolder mb-0">
    Edit Nilai Tugas
</h6>
@endsection


@section('content')
<div class="row">
    <div class="col-lg-8 col-md-10 col-12">
        <div class="card my-4">

            {{-- HEADER BIRU --}}
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">
                        Form Edit Nilai Tugas
                    </h6>
                </div>
            </div>

            {{-- BODY --}}
            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger text-white">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('data.nilai.update', $nilai->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Siswa --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Siswa</label>
                        <select name="id_siswa" class="form-control" required>
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($siswa as $item)
                                <option value="{{ $item->id }}"
                                    {{ $nilai->id_siswa == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_siswa ?? $item->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Guru --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Guru</label>
                        <select name="id_guru" class="form-control" required>
                            <option value="">-- Pilih Guru --</option>
                            @foreach($guru as $item)
                                <option value="{{ $item->id }}"
                                    {{ $nilai->id_guru == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_guru ?? $item->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Akademik --}}
                    <div class="mb-3">
                        <label class="form-label">Tahun Akademik</label>
                        <select name="id_akademik" class="form-control" required>
                            <option value="">-- Pilih Akademik --</option>
                            @foreach($akademik as $item)
                                <option value="{{ $item->id }}"
                                    {{ $nilai->id_akademik == $item->id ? 'selected' : '' }}>
                                    {{ $item->tahun_ajaran ?? $item->nama ?? 'Akademik' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Mapel --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Mata Pelajaran</label>
                        <input type="text" name="nama_mapel"
                               class="form-control"
                               value="{{ $nilai->nama_mapel }}" required>
                    </div>

                    {{-- Skor --}}
                    <div class="mb-3">
                        <label class="form-label">Skor Tugas</label>
                        <input type="number" name="skor_tugas"
                               class="form-control"
                               value="{{ $nilai->skor_tugas }}" required>
                    </div>

                    {{-- Tanggal --}}
                    <div class="mb-3">
                        <label class="form-label">Tanggal Input</label>
                        <input type="date" name="tgl_input"
                               class="form-control"
                               value="{{ $nilai->tgl_input }}" required>
                    </div>

                    {{-- BUTTON --}}
                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('data.nilai.index') }}"
                           class="btn btn-secondary">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="material-icons text-sm">save</i>
                            Update Nilai
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

{{-- STYLE BIRU --}}
<style>
.form-control:focus {
    border-color: #5e72e4;
    box-shadow: 0 0 0 0.2rem rgba(94,114,228,0.25);
}
</style>

@endsection