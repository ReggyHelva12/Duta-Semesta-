@extends('components.main')

@section('breadcrumbs')
    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
        <li class="breadcrumb-item text-sm">
            <a class="opacity-5 text-dark" href="/dashboard">Kelola Murid</a>
        </li>
        <li class="breadcrumb-item text-sm">
            <a class="opacity-5 text-dark" href="/akademik/absensi">Absensi Murid</a>
        </li>
    </ol>

    <h6 class="font-weight-bolder mb-0">Data Absensi Murid</h6>
@endsection

@section('content')
<div class="container-fluid py-4">

    <div class="row">
        <div class="col-12">

            <div class="card my-4">

                {{-- Header --}}
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Data Absensi Murid</h6>
                    </div>
                </div>

                {{-- Body --}}
                <div class="card-body px-0 pb-2">
                    <div class="table-responsive p-3">

                        @if(session('success'))
                            <div class="alert alert-success text-white">
                                {{ session('success') }}
                            </div>
                        @endif

                        {{-- Tombol Tambah + Filter (dirapikan & didekatkan) --}}
                        <div class="row px-3 mb-4">

                            {{-- Tombol Tambah Absensi --}}
                            <div class="col-md-12 text-end mb-3">
                                <a href="/akademik/absensi" class="btn btn-primary">
                                    + Tambah Absensi
                                </a>
                            </div>

                            <form method="GET" action="{{ url('/akademik/data-absensi') }}">
                                <div class="row">

                                    {{-- Filter Tanggal --}}
                                    <div class="col-md-3">
                                        <label class="form-label">Tanggal</label>
                                        <input
                                            type="date"
                                            name="tanggal"
                                            class="form-control"
                                            value="{{ request('tanggal') }}"
                                        >
                                    </div>

                                    {{-- Filter Nama Siswa --}}
                                    <div class="col-md-3">
                                        <label class="form-label">Nama Murid</label>
                                        <input
                                            type="text"
                                            name="nama_siswa"
                                            class="form-control"
                                            placeholder="Cari nama murid..."
                                            value="{{ request('nama_siswa') }}"
                                        >
                                    </div>

                                    {{-- Filter Status --}}
                                    <div class="col-md-3">
                                        <label class="form-label">Status Absensi</label>
                                        <select name="status_absen" class="form-control">
                                            <option value="">Semua Status</option>
                                            <option value="hadir" {{ request('status_absen') == 'hadir' ? 'selected' : '' }}>
                                                Hadir
                                            </option>
                                            <option value="izin" {{ request('status_absen') == 'izin' ? 'selected' : '' }}>
                                                Izin
                                            </option>
                                            <option value="sakit" {{ request('status_absen') == 'sakit' ? 'selected' : '' }}>
                                                Sakit
                                            </option>
                                            <option value="tidak hadir" {{ request('status_absen') == 'tidak hadir' ? 'selected' : '' }}>
                                                Tidak Hadir
                                            </option>
                                        </select>
                                    </div>

                                    {{-- Tombol Filter --}}
                                    <div class="col-md-3 d-flex align-items-end">
                                        <button type="submit" class="btn btn-success me-2">
                                            Filter
                                        </button>

                                        <a href="{{ url('/akademik/data-absensi') }}"
                                           class="btn btn-secondary">
                                            Reset
                                        </a>
                                    </div>

                                </div>
                            </form>
                        </div>

                        {{-- Table --}}
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                        No
                                    </th>

                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                        Nama Murid
                                    </th>

                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                        Guru
                                    </th>

                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                        Tanggal
                                    </th>

                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                        Status
                                    </th>

                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                        File
                                    </th>

                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($absensis as $absensi)
                                    <tr>
                                        <td class="text-center">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="text-center">
                                            {{ $absensi->siswa->nama ?? '-' }}
                                        </td>

                                        <td class="text-center">
                                            {{ $absensi->guru->nama ?? '-' }}
                                        </td>

                                        <td class="text-center">
                                            {{ $absensi->tanggal }}
                                        </td>

                                        <td class="text-center">
                                            {{ $absensi->status_absen ?? '-' }}
                                        </td>

                                        <td class="text-center">
                                            @if($absensi->file_path)
                                                <a href="{{ asset('storage/' . $absensi->file_path) }}"
                                                   target="_blank"
                                                   class="btn btn-sm btn-info">
                                                    Lihat File
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            <form action="{{ route('absensi.destroy', $absensi->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus data absensi ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            Belum ada data absensi
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                    </div>
                </div>

            </div>

        </div>
    </div>

</div>
@endsection