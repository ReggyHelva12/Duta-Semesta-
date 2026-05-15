@extends('components.main')

@section('title-content')
    Edit Nilai Sikap
@endsection

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="{{ route('dashboard.admin') }}">
            Dashboard
        </a>
    </li>

    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="{{ route('nilaisikap.index') }}">
            Data Nilai Sikap
        </a>
    </li>

    <li class="breadcrumb-item text-sm text-dark active">
        Edit Nilai Sikap
    </li>
</ol>

<h6 class="font-weight-bolder mb-0">
    Form Edit Nilai Sikap
</h6>
@endsection


@section('content')
<div class="row">
    <div class="col-lg-8 col-md-10 col-12">
        <div class="card my-4">

            {{-- 🔥 HEADER BIRU --}}
            <div class="card-header p-0 mt-n4 mx-3">
                <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3 px-3">
                    <h6 class="text-white mb-0">Edit Nilai Sikap</h6>
                </div>
            </div>

            {{-- BODY --}}
            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger text-white">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('nilaisikap.update', $nilaisikap->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Siswa --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Murid</label>
                        <select name="id_siswa" class="form-control" required>
                            <option value="">-- Pilih Murid --</option>
                            @foreach ($siswa as $item)
                                <option value="{{ $item->id }}"
                                    {{ old('id_siswa', $nilaisikap->id_siswa) == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Guru --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Pengajar</label>
                        <select name="id_guru" class="form-control" required>
                            <option value="">-- Pilih Pengajar --</option>
                            @foreach ($guru as $item)
                                <option value="{{ $item->id }}"
                                    {{ old('id_guru', $nilaisikap->id_guru) == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Akademik --}}
                    <div class="mb-3">
                        <label class="form-label">Tahun Akademik</label>
                        <select name="id_akademik" class="form-control" required>
                            <option value="">-- Pilih Tahun Akademik --</option>
                            @foreach ($akademik as $item)
                                <option value="{{ $item->id }}"
                                    {{ old('id_akademik', $nilaisikap->id_akademik) == $item->id ? 'selected' : '' }}>
                                    {{ $item->tahun_ajaran }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Nilai Sikap --}}
                    <div class="mb-3">
                        <label class="form-label">Nilai Sikap</label>
                        <select name="skor_sikap" class="form-control" required>

                            <option value="">-- Pilih Nilai --</option>

                            <option value="A" {{ old('skor_sikap', $nilaisikap->skor_sikap) == 'A' ? 'selected' : '' }}>
                                A - Sangat Baik
                            </option>

                            <option value="B" {{ old('skor_sikap', $nilaisikap->skor_sikap) == 'B' ? 'selected' : '' }}>
                                B - Baik
                            </option>

                            <option value="C" {{ old('skor_sikap', $nilaisikap->skor_sikap) == 'C' ? 'selected' : '' }}>
                                C - Cukup
                            </option>

                            <option value="D" {{ old('skor_sikap', $nilaisikap->skor_sikap) == 'D' ? 'selected' : '' }}>
                                D - Kurang
                            </option>

                        </select>
                    </div>

                    {{-- BUTTON --}}
                    <div class="d-flex justify-content-between">

                        <a href="{{ route('nilaisikap.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="material-icons text-sm">save</i>
                            Update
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