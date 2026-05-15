@extends('components.main')

@section('title-content')
    Data Pengumuman
@endsection

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="{{ route('dashboard.admin') }}">
            Dashboard
        </a>
    </li>

    <li class="breadcrumb-item text-sm text-dark active">
        Pengumuman
    </li>
</ol>

<h6 class="font-weight-bolder mb-0">
    Data Pengumuman
</h6>
@endsection

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER TITLE --}}
    <div class="mb-4">
        <h2 class="fw-bold text-dark mb-1">
            Data Pengumuman
        </h2>

        <p class="text-muted mb-0">
            Kelola pengumuman untuk dashboard pengajar
        </p>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3 text-white">
            <i class="material-icons align-middle me-1">check_circle</i>
            {{ session('success') }}

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- MAIN CARD --}}
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

        {{-- CARD HEADER --}}
        <div class="card-header bg-gradient-primary d-flex justify-content-between align-items-center py-4 px-4 border-0">

            <div>
                <h4 class="text-white mb-1 fw-bold">
                    Data Pengumuman
                </h4>

            </div>

            <button class="btn btn-light rounded-3 shadow-sm fw-semibold"
                data-bs-toggle="modal"
                data-bs-target="#modalTambahPengumuman">

                <i class="material-icons align-middle me-1">add</i>
                Tambah Pengumuman
            </button>

        </div>

        {{-- TABLE --}}
        <div class="card-body bg-white p-4">

            <div class="table-responsive">
                <table class="table align-middle table-hover">

                    <thead>
                        <tr class="text-center border-bottom">
                            <th width="5%" class="text-secondary text-uppercase text-xs fw-bold">
                                No
                            </th>

                            <th class="text-secondary text-uppercase text-xs fw-bold">
                                Judul
                            </th>

                            <th class="text-secondary text-uppercase text-xs fw-bold">
                                Isi Pengumuman
                            </th>

                            <th width="15%" class="text-secondary text-uppercase text-xs fw-bold">
                                Tanggal
                            </th>

                            <th width="15%" class="text-secondary text-uppercase text-xs fw-bold">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($pengumumans as $item)
                            <tr>

                                <td class="text-center fw-bold">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <span class="fw-bold text-dark">
                                        {{ $item->title }}
                                    </span>
                                </td>

                                <td>
                                    <span class="text-muted">
                                        {{ $item->message }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    {{ $item->created_at->format('d M Y') }}
                                </td>

                                <td class="text-center">

                                    {{-- EDIT --}}
                                    <button class="btn btn-warning btn-sm rounded-3 shadow-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editPengumuman{{ $item->id }}">

                                        <i class="material-icons" style="font-size:16px;">
                                            edit
                                        </i>
                                    </button>

                                    {{-- DELETE --}}
                                    <form action="{{ route('pengumuman.destroy', $item->id) }}"
                                        method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-danger btn-sm rounded-3 shadow-sm"
                                            onclick="return confirm('Yakin hapus pengumuman ini?')">

                                            <i class="material-icons" style="font-size:16px;">
                                                delete
                                            </i>
                                        </button>
                                    </form>

                                </td>

                            </tr>

                            {{-- MODAL EDIT --}}
                            <div class="modal fade"
                                id="editPengumuman{{ $item->id }}"
                                tabindex="-1">

                                <div class="modal-dialog">
                                    <div class="modal-content rounded-4 border-0 shadow">

                                        <form action="{{ route('pengumuman.update', $item->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('PUT')

                                            <input type="hidden" name="role" value="guru">

                                            <div class="modal-header bg-gradient-primary border-0">
                                                <h5 class="modal-title fw-bold text-white">
                                                    Edit Pengumuman
                                                </h5>

                                                <button type="button"
                                                    class="btn-close btn-close-white"
                                                    data-bs-dismiss="modal">
                                                </button>
                                            </div>

                                            <div class="modal-body">

                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">
                                                        Judul
                                                    </label>

                                                    <input type="text"
                                                        name="title"
                                                        class="form-control rounded-3"
                                                        value="{{ $item->title }}"
                                                        required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">
                                                        Isi Pengumuman
                                                    </label>

                                                    <textarea name="message"
                                                        rows="5"
                                                        class="form-control rounded-3"
                                                        required>{{ $item->message }}</textarea>
                                                </div>

                                            </div>

                                            <div class="modal-footer border-0">
                                                <button type="button"
                                                    class="btn btn-secondary rounded-3"
                                                    data-bs-dismiss="modal">
                                                    Batal
                                                </button>

                                                <button type="submit"
                                                    class="btn btn-warning rounded-3">
                                                    Update
                                                </button>
                                            </div>

                                        </form>

                                    </div>
                                </div>

                            </div>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center py-5">

                                    <div class="d-flex flex-column align-items-center">
                                        <i class="material-icons text-secondary mb-2"
                                            style="font-size:60px;">
                                            campaign
                                        </i>

                                        <h5 class="text-muted">
                                            Belum ada pengumuman
                                        </h5>

                                        <small class="text-secondary">
                                            Tambahkan pengumuman baru untuk pengajar
                                        </small>
                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="modalTambahPengumuman" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">

            <form action="{{ route('pengumuman.store') }}" method="POST">
                @csrf

                <input type="hidden" name="role" value="guru">

                <div class="modal-header bg-gradient-primary border-0">
                    <h5 class="modal-title fw-bold text-white">
                        Tambah Pengumuman
                    </h5>

                    <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Judul Pengumuman
                        </label>

                        <input type="text"
                            name="title"
                            class="form-control rounded-3"
                            placeholder="Masukkan judul..."
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Isi Pengumuman
                        </label>

                        <textarea name="message"
                            rows="5"
                            class="form-control rounded-3"
                            placeholder="Masukkan isi pengumuman..."
                            required></textarea>
                    </div>

                </div>

                <div class="modal-footer border-0">
                    <button type="button"
                        class="btn btn-secondary rounded-3"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                        class="btn btn-primary rounded-3">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection