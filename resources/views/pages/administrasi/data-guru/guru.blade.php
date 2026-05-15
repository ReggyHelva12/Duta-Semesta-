@extends('components.main')

@section('title-content')
    Data Pengajar
@endsection

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="{{ route('dashboard.admin') }}">
            Dashboard
        </a>
    </li>

    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">
        Data Pengajar
    </li>
</ol>

<h6 class="font-weight-bolder mb-0">
    Data Pengajar
</h6>
@endsection

@push('styles')
<style>
/* HEADER TABLE BIRU */
.custom-table thead {
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: white;
}

/* HOVER */
.custom-table tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.08);
    transition: 0.3s;
}

/* BORDER + ALIGN */
.custom-table th, 
.custom-table td {
    vertical-align: middle;
    text-align: center;
    font-weight: 500;
}

/* TABLE STYLE */
.custom-table {
    border-radius: 8px;
    overflow: hidden;
}

/* semua icon dalam tombol */
.btn i {
    font-size: 16px;
}

/* khusus tombol kuning */
.btn-warning i {
    color: #000 !important;
}

/* opsional: tombol lain tetap putih */
.btn-info i,
.btn-danger i {
    color: #fff;
}
</style>
@endpush

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card my-4">

            <!-- HEADER -->
            <div class="card-header bg-gradient-primary text-white">
                <h6 class="text-white fw-bold">Data Pengajar</h6>
            </div>

            <div class="card-body">

                <a href="{{ url('/administrasi/guru-tambah') }}" 
                    class="btn btn-primary">
                    + Tambah
                </a>

                <div class="row mt-3 mb-2">
                    <div class="col-md-4">
                        <input type="text" id="searchInput" class="form-control" placeholder="🔍 Cari pengajar...">
                    </div>
                </div>

                <!-- TABLE -->
                <table id="tableGuru" class="table table-bordered table-striped text-center align-items-center">
                    <thead class="bg-gradient-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>No Telepon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($gurus as $guru)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $guru->nip }}</td>
                            <td>{{ $guru->nama }}</td>
                            <td>{{ $guru->no_telp }}</td>
                            <td>

                                <button 
                                    class="btn btn-info btn-sm text-white"
                                    data-bs-toggle="modal"
                                    data-bs-target="#detailModal"
                                    nip="{{ $guru->nip }}"
                                    nama="{{ $guru->nama }}"
                                    jk="{{ $guru->jenis_kelamin }}"
                                    ttl="{{ $guru->tempat_lahir }}, {{ \Carbon\Carbon::parse($guru->tanggal_lahir)->format('d/m/Y') }}"
                                    telp="{{ $guru->no_telp }}"
                                    agama="{{ $guru->agama }}"
                                    status="{{ $guru->status }}"
                                    alamat='{{ $guru->alamat }}'
                                    foto="{{ $guru->foto ? asset('storage/' . $guru->foto) : asset('assets/img/thumbnail.png') }}"
                                    onclick="showDetail(this)">
                                     <i class="material-icons">visibility</i>
                                </button>

                                <a href="/administrasi/guru-update/{{ $guru->id }}" 
                                   class="btn btn-warning btn-sm text-white">
                                    <i class="material-icons">edit</i>
                                </a>

                                <a href="/administrasi/guru-hapus/{{ $guru->id }}"
                                   onclick="return confirm('Yakin hapus?')"
                                   class="btn btn-danger btn-sm">
                                    <i class="material-icons">delete</i>
                                </a>

                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>

{{-- ================= MODAL ================= --}}
<div class="modal fade" id="detailModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Detail Pengajar</h6>
                    </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="row">

                    <div class="col-md-4">
                        <img id="foto" class="img-fluid rounded">
                    </div>

                    <div class="col-md-8">
                        <ul class="list-group">

                            <li class="list-group-item"><b>NIK:</b> <span id="nip"></span></li>
                            <li class="list-group-item"><b>Nama:</b> <span id="nama"></span></li>
                            <li class="list-group-item"><b>Jenis Kelamin:</b> <span id="jk"></span></li>
                            <li class="list-group-item"><b>TTL:</b> <span id="ttl"></span></li>
                            <li class="list-group-item"><b>No Telepon:</b> <span id="telp"></span></li>
                            <li class="list-group-item"><b>Agama:</b> <span id="agama"></span></li>
                            <li class="list-group-item"><b>Status:</b> <span id="status"></span></li>

                            <li class="list-group-item">
                                <b>Alamat:</b>
                                <pre id="alamat" style="white-space: pre-wrap;"></pre>
                            </li>

                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

{{-- ================= JS ================= --}}
<script>
function showDetail(el) {
    document.getElementById('nip').innerText = el.getAttribute('nip');
    document.getElementById('nama').innerText = el.getAttribute('nama');
    document.getElementById('jk').innerText = el.getAttribute('jk');
    document.getElementById('ttl').innerText = el.getAttribute('ttl');
    document.getElementById('telp').innerText = el.getAttribute('telp');
    document.getElementById('agama').innerText = el.getAttribute('agama');
    document.getElementById('status').innerText = el.getAttribute('status');

    document.getElementById('foto').src = el.getAttribute('foto');

    let alamatData = JSON.parse(el.getAttribute('alamat'));

    document.getElementById('alamat').innerText =
        'Provinsi: ' + alamatData.provinsi + '\n' +
        'Kelurahan: ' + alamatData.kelurahan + '\n' +
        'Kecamatan: ' + alamatData.kecamatan + '\n' +
        'Detail: ' + alamatData.lanjutan;
}
</script>

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#tableGuru tbody tr");

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
</script>

@endsection