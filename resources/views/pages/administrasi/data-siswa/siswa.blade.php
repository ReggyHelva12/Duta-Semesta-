@extends('components.main')

@section('title-content')
    Data Murid
@endsection

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="{{ route('dashboard.admin') }}">
            Dashboard
        </a>
    </li>

    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">
        Data Murid
    </li>
</ol>

<h6 class="font-weight-bolder mb-0">
    Data Murid
</h6>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">

            <!-- HEADER -->
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">Data Murid</h6>
                </div>
            </div>

            <div class="card-body px-0 pb-2">
                <div class="table-responsive pb-2 px-3">

                    <!-- BUTTON -->
                    <div class="mb-3 d-flex gap-2">
                        <a href="/administrasi/siswa-tambah" class="btn btn-primary btn-sm">
                            + Tambah
                        </a>

                        <a href="{{ route('siswa.export') }}" class="btn btn-success btn-sm">
                            Export Data
                        </a>
                    </div>

                    <!-- SEARCH BAR -->
                    <form action="{{ route('siswa_main') }}" method="GET" class="d-flex" style="width: 300px;">
                        <input
                            type="text"
                            name="search"
                            class="form-control form-control-sm"
                            placeholder="Cari nama murid..."
                            value="{{ request('search') }}">

                        <button type="submit" class="btn btn-info ms-2 text-white px-4"style="white-space: nowrap; min-width: 90px;">
                            Cari
                        </button>
                    </form>

                    <!-- TABLE -->
                    <table class="table table-bordered align-items-center mb-0 text-center">

                        <thead class="bg-light">
                            <tr>
                                <th>No</th>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Angkatan</th>
                                <th>Status</th>
                                <th>Nama Ortu</th>
                                <th>No Telepon</th>
                                <th>Foto</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($siswas as $siswa)
                            <tr>

                                <!-- NO -->
                                <td>{{ $loop->iteration }}</td>

                                <!-- NIK -->
                                <td>{{ $siswa->nik ?? '-' }}</td>

                                <!-- NAMA -->
                                <td class="fw-bold">{{ $siswa->nama }}</td>

                                <!-- KELAS -->
                                <td>
                                    {{ optional($siswa->kelas)->nama_kelas ?? '-' }}
                                </td>

                                <!-- ANGKATAN -->
                                <td>
                                    Batch {{ $siswa->angkatan ?? '-' }}
                                </td>

                                <!-- STATUS -->
                                <td>
                                    {{ ucfirst($siswa->status) }}
                                </td>

                                <!-- NAMA ORTU -->
                                <td>
                                    {{ $siswa->nama_ortu ?? '-' }}
                                </td>

                                <!-- NO TELP -->
                                <td>
                                    {{ $siswa->no_telp ?? '-' }}
                                </td>

                                <!-- FOTO -->
                                <td>
                                    @if($siswa->foto)
                                        <img src="{{ asset('storage/' . $siswa->foto) }}"
                                             width="60"
                                             height="60"
                                             style="object-fit: cover; border-radius: 8px;">
                                    @else
                                        <span>-</span>
                                    @endif
                                </td>

                                <!-- AKSI -->
                                <td class="d-flex justify-content-center gap-2">

                                    <!-- DETAIL -->
                                    <button type="button"
                                        class="btn btn-info btn-sm text-white"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detail-modal"

                                        nama="{{ $siswa->nama }}"
                                        nik="{{ $siswa->nik }}"
                                        kelas="{{ optional($siswa->kelas)->nama_kelas ?? '-' }}"
                                        tempat_lahir="{{ $siswa->tempat_lahir }}"
                                        tanggal_lahir="{{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d/m/Y') }}"
                                        no_telp="{{ $siswa->no_telp }}"
                                        alamat="{{ $siswa->alamat }}"
                                        agama="{{ $siswa->agama }}"
                                        jenis_kelamin="{{ $siswa->jenis_kelamin }}"
                                        nama_ortu="{{ $siswa->nama_ortu }}"
                                        pekerjaan_ortu="{{ $siswa->pekerjaan_ortu }}"
                                        status="{{ $siswa->status }}"
                                        angkatan="{{ $siswa->angkatan }}"
                                        foto="{{ asset('storage/' . $siswa->foto) }}"

                                        onclick="showModalDetail(this)">

                                        <i class="material-icons" style="color:white;">visibility</i>
                                    </button>

                                    <!-- EDIT -->
                                    <a href="/administrasi/siswa-update/{{ $siswa->id }}"
                                       class="btn btn-warning btn-sm text-white">
                                        <i class="material-icons" style="color:white;">edit</i>
                                    </a>

                                    <!-- DELETE -->
                                    <form action="{{ route('siswa.destroy', $siswa->id) }}" 
                                        method="POST" 
                                        style="display:inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn btn-danger btn-sm text-white"
                                        onclick="return confirm('Yakin ingin menghapus data siswa ini?')">
                                        <i class="material-icons" style="color:white;">delete</i>
                                    </button>
                                </form>

                                </td>
                            </tr>

                            @empty
                            <tr>
                                <td colspan="10">Tidak ada data siswa</td>
                            </tr>
                            @endforelse
                        </tbody>

                    </table>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODAL DETAIL ================= -->
<div class="modal fade" id="detail-modal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="mb-0 text-white">Detail Murid</h5>
                <button type="button" class="btn-close bg-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="row">

                    <div class="col-md-4 text-center">
                        <img id="detail-foto"
                             src=""
                             width="100%"
                             style="border-radius: 10px;">
                    </div>

                    <div class="col-md-8">
                        <ul class="list-group">

                            <li class="list-group-item">
                                Nama : <span id="detail-nama"></span>
                            </li>

                            <li class="list-group-item">
                                NIK : <span id="detail-nik"></span>
                            </li>

                            <li class="list-group-item">
                                Kelas : <span id="detail-kelas"></span>
                            </li>

                            <li class="list-group-item">
                                TTL : <span id="detail-ttl"></span>
                            </li>

                            <li class="list-group-item">
                                Jenis Kelamin : <span id="detail-jk"></span>
                            </li>

                            <li class="list-group-item">
                                Agama : <span id="detail-agama"></span>
                            </li>

                            <li class="list-group-item">
                                No Telepon : <span id="detail-telp"></span>
                            </li>

                            <li class="list-group-item">
                                Nama Orang Tua : <span id="detail-ortu"></span>
                            </li>

                            <li class="list-group-item">
                                Pekerjaan Orang Tua : <span id="detail-pekerjaan"></span>
                            </li>

                            <li class="list-group-item">
                                Angkatan : Batch <span id="detail-angkatan"></span>
                            </li>

                            <li class="list-group-item">
                                Status : <span id="detail-status"></span>
                            </li>

                            <li class="list-group-item">
                                Alamat : <span id="detail-alamat"></span>
                            </li>

                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- SCRIPT -->
<script>
function showModalDetail(el) {
    document.getElementById('detail-nama').innerText = el.getAttribute('nama');
    document.getElementById('detail-nik').innerText = el.getAttribute('nik');
    document.getElementById('detail-kelas').innerText = el.getAttribute('kelas');
    document.getElementById('detail-ttl').innerText =
        el.getAttribute('tempat_lahir') + ', ' + el.getAttribute('tanggal_lahir');
    document.getElementById('detail-jk').innerText = el.getAttribute('jenis_kelamin');
    document.getElementById('detail-agama').innerText = el.getAttribute('agama');
    document.getElementById('detail-telp').innerText = el.getAttribute('no_telp');
    document.getElementById('detail-ortu').innerText = el.getAttribute('nama_ortu');
    document.getElementById('detail-pekerjaan').innerText = el.getAttribute('pekerjaan_ortu') ?? '-';
    document.getElementById('detail-angkatan').innerText = el.getAttribute('angkatan');
    document.getElementById('detail-status').innerText = el.getAttribute('status');
    document.getElementById('detail-alamat').innerText = el.getAttribute('alamat');
    document.getElementById('detail-foto').src = el.getAttribute('foto');
}
</script>

@endsection