@extends('components.main')

@section('title-content')
    Data Kelas
@endsection

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="{{ route('dashboard.admin') }}">
            Dashboard
        </a>
    </li>

    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">
        Data Kelas
    </li>
</ol>

<h6 class="font-weight-bolder mb-0">
    Data Kelas
</h6>
@endsection

@push('styles')
<style>
.card-header-custom {
    background: linear-gradient(90deg, #1e6091, #2c7da0);
    color: white;
    padding: 15px;
    border-radius: 10px 10px 0 0;
    font-weight: bold;
}

.btn-action {
    width: 38px;
    height: 38px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
}

.btn-warning i { color: black; }
.btn-danger i { color: white; }

.table thead {
    background: linear-gradient(90deg,#2c7da0,#1e6091);
    color: white;
}
</style>
@endpush

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm">

        {{-- HEADER --}}
        <div class="card-header-custom">
            Data Kelas
        </div>

        <div class="card-body">

            {{-- BUTTON TAMBAH --}}
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + TAMBAH
            </button>

            {{-- TABLE --}}
            <div class="table-responsive">
                <table class="table align-items-center">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kelas</th>
                            <th>Wali Kelas</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($daftar_kelas as $i => $k)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $k->nama_kelas }}</td>
                            <td>{{ $k->id_guru ? ($k->guru->nama ?? '-') : '-' }}</td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">

                                    {{-- EDIT --}}
                                    <button class="btn btn-warning btn-action"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEdit{{ $k->id }}">
                                        <i class="material-icons">edit</i>
                                    </button>

                                    {{-- DELETE --}}
                                    <a href="{{ route('hapus_kelas', $k->id) }}"
                                       class="btn btn-danger btn-action"
                                       onclick="return confirm('Yakin hapus data?')">
                                        <i class="material-icons">delete</i>
                                    </a>

                                </div>
                            </td>
                        </tr>

                        {{-- MODAL EDIT --}}
                        <div class="modal fade" id="modalEdit{{ $k->id }}">
                            <div class="modal-dialog">
                                <form action="{{ route('update_kelas', $k->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5>Edit Kelas</h5>
                                        </div>

                                        <div class="modal-body">

                                            <div class="mb-3">
                                                <label>Nama Kelas</label>
                                                <input type="text" name="nama_kelas" class="form-control"
                                                       value="{{ $k->nama_kelas }}" required>
                                            </div>

                                            <div class="mb-3">
                                                <label>Wali Kelas</label>
                                                <select name="id_guru" class="form-control" required>
                                                    @foreach($list_guru as $g)
                                                        <option value="{{ $g->id }}"
                                                            {{ $k->id_guru == $g->id ? 'selected' : '' }}>
                                                            {{ $g->nama }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                        </div>

                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button class="btn btn-primary">Simpan</button>
                                        </div>

                                    </div>
                                </form>
                            </div>
                        </div>

                        @empty
                        <tr>
                            <td colspan="4" class="text-center">
                                Data kelas belum ada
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
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog">
        <form action="{{ route('tambah_kelas') }}" method="POST">
            @csrf

            <div class="modal-content">
                <div class="modal-header">
                    <h5>Tambah Kelas</h5>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Nama Kelas</label>
                        <input type="text" name="nama_kelas" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Wali Kelas</label>
                        <select name="id_guru" class="form-control" required>
                            @foreach($guruTersedia as $g)
                                <option value="{{ $g->id }}">{{ $g->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary">Simpan</button>
                </div>

            </div>
        </form>
    </div>
</div>

@endsection