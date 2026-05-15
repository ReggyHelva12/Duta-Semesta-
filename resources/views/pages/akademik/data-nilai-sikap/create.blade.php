@extends('components.main')

@section('title-content')
    Tambah Nilai Sikap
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
        Tambah Nilai Sikap
    </li>
</ol>

<h6 class="font-weight-bolder mb-0">
    Form Tambah Nilai Sikap
</h6>
@endsection


@section('content')
<div class="row">
    <div class="col-lg-8 col-md-10 col-12">
        <div class="card my-4">

            {{-- Header --}}
            <div class="card-header p-0 mt-n4 mx-3">
                <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3 px-3">
                    <h6 class="text-white mb-0">Tambah Nilai Sikap</h6>
                </div>
            </div>

            {{-- Body --}}
            <div class="card-body">

                {{-- Error --}}
                @if ($errors->any())
                    <div class="alert alert-danger text-white">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('nilaisikap.store') }}" method="POST">
                    @csrf

                    {{-- Siswa --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Siswa</label>
                        <select name="id_siswa" class="form-control" required>
                            <option value="">-- Pilih Siswa --</option>
                            @foreach ($siswa as $item)
                                <option value="{{ $item->id }}"
                                    {{ old('id_siswa') == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Guru --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Guru</label>
                        <select name="id_guru" class="form-control" required>
                            <option value="">-- Pilih Guru --</option>
                            @foreach ($guru as $item)
                                <option value="{{ $item->id }}"
                                    {{ old('id_guru') == $item->id ? 'selected' : '' }}>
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
                                    {{ old('id_akademik') == $item->id ? 'selected' : '' }}>
                                    {{ $item->tahun_ajaran }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Nilai Sikap (FIX DISINI 🔥) --}}
                    <div class="mb-3">
                        <label class="form-label">Nilai Sikap</label>
                        <select name="skor_sikap" class="form-control" required>
                            <option value="">-- Pilih Nilai --</option>

                            <option value="A" {{ old('skor_sikap') == 'A' ? 'selected' : '' }}>
                                A - Sangat Baik
                            </option>

                            <option value="B" {{ old('skor_sikap') == 'B' ? 'selected' : '' }}>
                                B - Baik
                            </option>

                            <option value="C" {{ old('skor_sikap') == 'C' ? 'selected' : '' }}>
                                C - Cukup
                            </option>

                            <option value="D" {{ old('skor_sikap') == 'D' ? 'selected' : '' }}>
                                D - Kurang
                            </option>
                        </select>
                    </div>

                    {{-- Button --}}
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('nilaisikap.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Simpan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
@endsection