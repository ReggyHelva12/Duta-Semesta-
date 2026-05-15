@extends('components.main')

@section('title-content')
    Input Raport
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
        <li class="breadcrumb-item text-sm">
            <a class="opacity-5 text-dark" href="/dashboard">Dashboard</a>
        </li>
        <li class="breadcrumb-item text-sm">
            <a class="opacity-5 text-dark" href="{{ route('rapor.index') }}">Rapot Pembelajaran</a>
        </li>
    </ol>
    <h6 class="font-weight-bolder mb-0">Input Nilai</h6>
@endsection

@section('content')
<div class="row">

    <div class="col-md-6 mb-3">
        <a href="{{ route('rapor.index') }}" class="btn btn-secondary btn-sm">
            <i class="material-icons">arrow_back</i> Kembali
        </a>
    </div>

    <div class="col-12">
        <div class="card">

            {{-- HEADER --}}
            <div class="card-header">
                <h6 class="mb-0">
                    NIK : {{ $siswa->nik }} <br>
                    Nama : {{ $siswa->nama }} <br>
                    Kelas : {{ $siswa->kelas->nama_kelas ?? '-' }} <br>
                    Angkatan : Batch {{ $siswa->angkatan ?? '-' }}
                </h6>
            </div>

            <div class="card-body">

                {{-- ALERT --}}
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- VALIDATION --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORM --}}
                <form action="{{ route('rapor.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="id_siswa" value="{{ $siswa->id }}">

                    {{-- Jika login sebagai guru, otomatis kirim id guru --}}
                    @if(auth()->user()->role == 'guru')
                        <input type="hidden" name="id_guru" value="{{ auth()->user()->guru->id ?? '' }}">
                    @endif

                    <div class="row g-3">

                        {{-- MAPEL --}}
                        <div class="col-md-3">
                            <label class="form-label">Mata Pelajaran</label>
                            <select name="mapel_id" class="form-control" required>
                                <option value="">-- Pilih Mapel --</option>
                                @foreach ($mapel as $m)
                                    <option value="{{ $m->id }}">
                                        {{ $m->nama_mapel }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- ADMIN PILIH GURU --}}
                        @if(auth()->user()->role == 'admin')
                        <div class="col-md-3">
                            <label class="form-label">Guru Penginput</label>
                            <select name="id_guru" class="form-control" required>
                                <option value="">-- Pilih Guru --</option>
                                @foreach ($gurus as $guru)
                                    <option value="{{ $guru->id }}">
                                        {{ $guru->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        {{-- NILAI TUGAS --}}
                        <div class="col-md-2">
                            <label class="form-label">Nilai Tugas</label>
                            <input type="number"
                                   name="nilai_tugas"
                                   class="form-control"
                                   required>
                        </div>

                        {{-- NILAI SIKAP --}}
                        <div class="col-md-2">
                            <label class="form-label">Nilai Sikap</label>
                            <select name="nilai_sikap" class="form-control" required>
                                <option value="">-- Pilih --</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                            </select>
                        </div>

                        {{-- ABSENSI --}}
                        <div class="col-md-2">
                            <label class="form-label">Absensi</label>
                            <input type="number"
                                   name="absen"
                                   class="form-control"
                                   required>
                        </div>

                        {{-- TAHUN AJARAN --}}
                        <div class="col-md-3">
                            <label class="form-label">Tahun Ajaran</label>
                            <input type="text"
                                   name="tahun_ajaran"
                                   class="form-control"
                                   placeholder="Contoh: 2025/2026"
                                   required>
                        </div>

                        {{-- CATATAN --}}
                        <div class="col-md-9">
                            <label class="form-label">Catatan</label>
                            <textarea name="catatan"
                                      class="form-control"
                                      rows="2"></textarea>
                        </div>

                    </div>

                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="material-icons">save</i>
                            Simpan Nilai
                        </button>
                    </div>
                </form>

                <hr>

                {{-- TABEL RAPOR --}}
                <table class="table table-bordered mt-3">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>No</th>
                            <th>Mapel</th>
                            <th>Guru Penginput</th>
                            <th>Nilai Tugas</th>
                            <th>Nilai Sikap</th>
                            <th>Absensi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($rapor as $r)
                            <tr class="text-center">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $r->mapel->nama_mapel ?? '-' }}</td>
                                <td>{{ $r->guru->nama ?? '-' }}</td>
                                <td>{{ $r->nilai_tugas }}</td>

                                <td>
                                    <span class="badge bg-info">
                                        {{ $r->nilai_sikap }}
                                    </span>
                                </td>

                                <td>{{ $r->nilai_absensi }}</td>

                                <td>
                                    <a href="{{ route('rapor.show', $r->id) }}"
                                       class="btn btn-info btn-sm text-white">
                                        <i class="material-icons">visibility</i>
                                    </a>

                                    <a href="{{ route('rapor.cetak', $r->id) }}"
                                       class="btn btn-danger btn-sm">
                                        PDF
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Belum ada data rapor
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
@endsection