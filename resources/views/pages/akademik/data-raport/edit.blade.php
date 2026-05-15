@extends('components.main')

@section('title-content')
    Edit Raport
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
        <li class="breadcrumb-item text-sm">
            <a class="opacity-5 text-dark" href="{{ route('rapor.index') }}">
                Data Raport
            </a>
        </li>
        <li class="breadcrumb-item text-sm text-dark active">
            Edit
        </li>
    </ol>

    <h6 class="font-weight-bolder mb-0">
        Edit Nilai Raport
    </h6>
@endsection

@section('content')
<div class="row">

    {{-- tombol kembali --}}
    <div class="col-md-6 mb-3">
        <a href="{{ route('rapor.index') }}" class="btn btn-secondary btn-sm">
            <i class="material-icons">arrow_back</i>
            Kembali
        </a>
    </div>

    <div class="col-12">
        <div class="card shadow border-0">

            {{-- HEADER --}}
            <div class="card-header bg-gradient-primary text-white">
                <h5 class="mb-0 text-white">
                    Nama : {{ $rapor->siswa->nama }} <br>
                    Kelas : {{ $rapor->kelas->nama_kelas ?? '-' }} <br>
                    Angkatan : Batch {{ $rapor->siswa->angkatan ?? '-' }}
                </h6>
            </div>

            {{-- BODY --}}
            <div class="card-body">

                {{-- VALIDATION ERROR --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('rapor.update', $rapor->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="id_siswa" value="{{ $rapor->id_siswa }}">

                    <div class="row g-3">

                        {{-- MAPEL --}}
                        <div class="col-md-4">
                            <label class="form-label">Mata Pelajaran</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $rapor->mapel->nama_mapel }}"
                                   readonly>
                        </div>

                        {{-- GURU PENGINPUT --}}
                        <div class="col-md-4">
                            <label class="form-label">Guru Penginput</label>
                            <select name="id_guru" class="form-control" required>
                                <option value="">-- Pilih Guru --</option>

                                @foreach ($gurus as $guru)
                                    <option value="{{ $guru->id }}"
                                        {{ $rapor->id_guru == $guru->id ? 'selected' : '' }}>
                                        {{ $guru->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- TAHUN AJARAN --}}
                        <div class="col-md-4">
                            <label class="form-label">Tahun Ajaran</label>
                            <input type="text"
                                   name="tahun_ajaran"
                                   class="form-control"
                                   value="{{ $rapor->tahun_ajaran }}"
                                   required>
                        </div>

                        {{-- NILAI TUGAS --}}
                        <div class="col-md-4">
                            <label class="form-label">Nilai Tugas</label>
                            <input type="number"
                                   name="nilai_tugas"
                                   class="form-control"
                                   value="{{ $rapor->nilai_tugas }}"
                                   required>
                        </div>

                        {{-- NILAI SIKAP --}}
                        <div class="col-md-4">
                            <label class="form-label">Nilai Sikap</label>
                            <select name="nilai_sikap" class="form-control" required>
                                <option value="A" {{ $rapor->nilai_sikap == 'A' ? 'selected' : '' }}>A</option>
                                <option value="B" {{ $rapor->nilai_sikap == 'B' ? 'selected' : '' }}>B</option>
                                <option value="C" {{ $rapor->nilai_sikap == 'C' ? 'selected' : '' }}>C</option>
                                <option value="D" {{ $rapor->nilai_sikap == 'D' ? 'selected' : '' }}>D</option>
                            </select>
                        </div>

                        {{-- ABSENSI --}}
                        <div class="col-md-4">
                            <label class="form-label">Absensi</label>
                            <input type="number"
                                   name="absen"
                                   class="form-control"
                                   value="{{ $rapor->nilai_absensi }}"
                                   required>
                        </div>

                        {{-- CATATAN --}}
                        <div class="col-md-12">
                            <label class="form-label">Catatan</label>
                            <textarea name="catatan"
                                      class="form-control"
                                      rows="4">{{ $rapor->catatan }}</textarea>
                        </div>

                    </div>

                    {{-- BUTTON --}}
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="material-icons">save</i>
                            Update
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
@endsection