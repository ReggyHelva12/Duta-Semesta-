@extends('components.main')

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="{{ route('dashboard.admin') }}">
            Dashboard
        </a>
    </li>
    <li class="breadcrumb-item text-sm">
            <a class="opacity-5 text-dark" href="/dashboard">Kelola Murid</a>
    </li>
</ol>

<h6 class="font-weight-bolder mb-0">
    Atur Jadwal
</h6>
@endsection


@section('content')

<div class="row">
    <div class="col-12">

        {{-- Tombol Kembali --}}
        <a href="{{ route('jadwal.premium') }}"
           class="btn btn-secondary rounded-pill font-weight-bold text-xs text-white">
            <i class="material-icons opacity-10">arrow_back</i>
            KEMBALI
        </a>

        <div class="card my-4">

            {{-- Header --}}
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">
                        Atur Jadwal Pelajaran Kelas Tambahan :
                        {{ $kelas->nama_kelas }}
                    </h6>
                </div>
            </div>

            {{-- Body --}}
            <div class="card-body px-0 pb-2">
                <div class="container mt-4">
                    <div class="row">

                        @foreach ($jadwals as $jadwal)

                            @php
                                $status = $jadwal->status;
                            @endphp

                            <div class="col-md-4 mb-4">
                                <div class="card">

                                    {{-- Header Hari --}}
                                    <div class="card-header bg-info d-flex justify-content-between align-items-center">
                                        <b>{{ ucfirst($jadwal->hari) }}</b>

                                        @if(auth()->user()->hasRole('admin'))
                                            <button
                                                type="button"
                                                class="btn btn-primary btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#insert-modal"
                                                onclick="showInsertModalDialog(this)"
                                                id-kelas="{{ $kelas->id }}"
                                                id-jadwal="{{ $jadwal->id }}"
                                                hari="{{ $jadwal->hari }}">
                                                +
                                            </button>
                                        @endif
                                    </div>

                                    {{-- Isi Card --}}
                                    <div class="card-body">

                                        @if(strtolower($status) == 'libur')
                                            <h5>Libur</h5>
                                        @else

                                            @foreach ($jadwal->detail_jadwal as $detail_jadwal)

                                                @php
                                                    $timeMulai = \Carbon\Carbon::parse($detail_jadwal->jam_mulai)->format('H:i');
                                                    $timeSelesai = \Carbon\Carbon::parse($detail_jadwal->jam_selesai)->format('H:i');
                                                @endphp

                                                <div>
                                                    <div>
                                                        {{ $timeMulai }} - {{ $timeSelesai }}
                                                    </div>

                                                    <div>
                                                        <b>{{ $detail_jadwal->mapel->nama_mapel }}</b>
                                                        ({{ $detail_jadwal->guru->nama }})
                                                    </div>
                                                </div>

                                                @if(auth()->user()->hasRole('admin'))
                                                    <div class="d-flex justify-content-end gap-2 my-2">

                                                        {{-- Edit --}}
                                                        <button
                                                            type="button"
                                                            class="btn btn-warning btn-sm text-white"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#update-modal"
                                                            onclick="showUpdateModalDialog(this)"
                                                            id-detail-jadwal="{{ $detail_jadwal->id }}"
                                                            mapel="{{ $detail_jadwal->id_mapel }}"
                                                            guru="{{ $detail_jadwal->id_guru }}"
                                                            jam-mulai="{{ $timeMulai }}"
                                                            jam-selesai="{{ $timeSelesai }}"
                                                            keterangan="{{ $jadwal->catatan }}">
                                                            <i class="material-icons" style="color:white;">edit</i>
                                                        </button>

                                                        {{-- Hapus --}}
                                                        <form
                                                            action="{{ route('jadwal.destroy', $detail_jadwal->id) }}"
                                                            method="POST"
                                                            class="d-inline">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button
                                                                type="submit"
                                                                class="btn btn-danger btn-sm text-white"
                                                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                                <i class="material-icons" style="color:white;">delete</i>
                                                            </button>
                                                        </form>

                                                    </div>
                                                @endif

                                                <hr>

                                            @endforeach

                                        @endif

                                        {{-- Catatan --}}
                                        <p>
                                            <b>Catatan :</b>
                                            {{ $jadwal->catatan ?? '-' }}
                                        </p>

                                        <hr>

                                        {{-- Daftar Siswa --}}
                                        <p>
                                            <b>Daftar Siswa :</b>
                                        </p>

                                        @if(isset($jadwal->siswas) && $jadwal->siswas->count() > 0)
                                            <ul style="padding-left: 20px;">
                                                @foreach ($jadwal->siswas as $item)
                                                    <li>
                                                        {{ $item->siswa->nama }}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <p>Tidak ada siswa</p>
                                        @endif

                                        {{-- Tombol Tambah Siswa --}}
                                        @if(auth()->user()->hasRole('admin'))
                                            <div class="mt-3">
                                                <button
                                                    type="button"
                                                    class="btn btn-success btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#insert-siswa-modal"
                                                    onclick="showInsertSiswaModal(this)"
                                                    id-kelas="{{ $kelas->id }}"
                                                    hari="{{ $jadwal->hari }}">
                                                    + Tambah Siswa
                                                </button>
                                            </div>
                                        @endif

                                    </div> {{-- card-body --}}
                                </div> {{-- card --}}
                            </div> {{-- col-md-4 --}}

                        @endforeach

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


@if(auth()->user()->hasRole('admin'))

    {{-- ===================================== --}}
    {{-- MODAL TAMBAH JADWAL --}}
    {{-- ===================================== --}}
    <div class="modal fade" id="insert-modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title text-white">Tambah Jadwal</h5>
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">
                    <form action="{{ route('jadwal.store.premium') }}" method="POST">
                        @csrf

                        <input type="hidden" name="id_kelas">
                        <input type="hidden" name="id_jadwal">
                        <input type="hidden" name="hari">

                        <div class="mb-3">
                            <label>Mapel</label>
                            <select name="id_mapel" class="form-control" required>
                                <option value="">-- Pilih Mapel --</option>
                                @foreach($mapels as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->nama_mapel }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Guru</label>
                            <select name="id_guru" class="form-control" required>
                                <option value="">-- Pilih Guru --</option>
                                @foreach($gurus as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Jam Mulai</label>
                            <input
                                type="time"
                                name="jam_mulai"
                                class="form-control"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Jam Selesai</label>
                            <input
                                type="time"
                                name="jam_selesai"
                                class="form-control"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Keterangan</label>
                            <input
                                type="text"
                                name="keterangan"
                                class="form-control">
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Simpan
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>


    {{-- ===================================== --}}
    {{-- MODAL TAMBAH SISWA --}}
    {{-- ===================================== --}}
    <div class="modal fade" id="insert-siswa-modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title text-white">
                        Tambah Siswa ke Jadwal Tambahan
                    </h5>
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">
                    <form action="{{ route('jadwal.siswa.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="id_kelas">
                        <input type="hidden" name="hari">

                        <div class="mb-3">
                            <label>Pilih Siswa</label>

                            <select
                                name="id_siswa"
                                class="form-control"
                                required>

                                <option value="">
                                    -- Pilih Siswa --
                                </option>

                                @foreach($kelas->siswa as $siswa)
                                    <option value="{{ $siswa->id }}">
                                        {{ $siswa->nama }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button
                                type="submit"
                                class="btn btn-primary">
                                Simpan
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>


    {{-- ===================================== --}}
    {{-- MODAL EDIT --}}
    {{-- ===================================== --}}
    <div class="modal fade" id="update-modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title text-white">Edit Jadwal</h5>
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">
                    <form action="" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label>Mapel</label>
                            <select name="id_mapel" class="form-control" required>
                                <option value="">-- Pilih Mapel --</option>
                                @foreach($mapels as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->nama_mapel }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Guru</label>
                            <select name="id_guru" class="form-control" required>
                                <option value="">-- Pilih Guru --</option>
                                @foreach($gurus as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Jam Mulai</label>
                            <input
                                type="time"
                                name="jam_mulai"
                                class="form-control"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Jam Selesai</label>
                            <input
                                type="time"
                                name="jam_selesai"
                                class="form-control"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Keterangan</label>
                            <input
                                type="text"
                                name="keterangan"
                                class="form-control">
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button
                                type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal">
                                Tutup
                            </button>

                            <button
                                type="submit"
                                class="btn btn-primary">
                                Update
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>

@endif


<script>
    function showInsertModalDialog(element) {
        const modal = document.getElementById('insert-modal');

        modal.querySelector('input[name="id_kelas"]').value =
            element.getAttribute('id-kelas');

        modal.querySelector('input[name="id_jadwal"]').value =
            element.getAttribute('id-jadwal');

        modal.querySelector('input[name="hari"]').value =
            element.getAttribute('hari');
    }

    function showUpdateModalDialog(element) {
        const modal = document.getElementById('update-modal');
        const form = modal.querySelector('form');

        form.action =
            '/akademik/jadwal-update/' +
            element.getAttribute('id-detail-jadwal');

        modal.querySelector('select[name="id_mapel"]').value =
            element.getAttribute('mapel');

        modal.querySelector('select[name="id_guru"]').value =
            element.getAttribute('guru');

        modal.querySelector('input[name="jam_mulai"]').value =
            element.getAttribute('jam-mulai');

        modal.querySelector('input[name="jam_selesai"]').value =
            element.getAttribute('jam-selesai');

        modal.querySelector('input[name="keterangan"]').value =
            element.getAttribute('keterangan') || '';
    }

    function showInsertSiswaModal(element) {
        const modal = document.getElementById('insert-siswa-modal');

        modal.querySelector('input[name="id_kelas"]').value =
            element.getAttribute('id-kelas');

        modal.querySelector('input[name="hari"]').value =
            element.getAttribute('hari');
    }
</script>

@endsection