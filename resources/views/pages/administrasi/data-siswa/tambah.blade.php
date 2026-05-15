@extends('components.main')

@section('title', 'Tambah Siswa')

@section('content')

<div class="container-fluid py-4">
    <div class="card shadow-lg border-0">

        <!-- HEADER -->
        <div class="card-header bg-gradient-primary text-white">
            <h5 class="mb-0 text-white">Tambah Data Murid</h5>
        </div>

        <!-- BODY -->
        <div class="card-body">

            {{-- ERROR --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FORM -->
            <form action="/administrasi/siswa-tambah" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">

                    <!-- NIK -->
                    <div class="col-md-6 mb-3">
                        <label>NIK</label>
                        <input type="text" name="nik" class="form-control" required>
                    </div>

                    <!-- NAMA -->
                    <div class="col-md-6 mb-3">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <!-- TEMPAT LAHIR -->
                    <div class="col-md-4 mb-3">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control" required>
                    </div>

                    <!-- TANGGAL LAHIR -->
                    <div class="col-md-4 mb-3">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" required>
                    </div>

                    <!-- JK -->
                    <div class="col-md-4 mb-3">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="">-- pilih --</option>
                            <option value="laki-laki">Laki-laki</option>
                            <option value="perempuan">Perempuan</option>
                        </select>
                    </div>

                    <!-- AGAMA -->
                    <div class="col-md-4 mb-3">
                        <label>Agama</label>
                        <select name="agama" class="form-control" required>
                            <option value="">-- pilih --</option>
                            <option value="islam">Islam</option>
                            <option value="kristen">Kristen</option>
                            <option value="buddha">Buddha</option>
                            <option value="hindu">Hindu</option>
                            <option value="konghucu">Konghucu</option>
                        </select>
                    </div>

                    <!-- NO TELP -->
                    <div class="col-md-4 mb-3">
                        <label>No Telepon</label>
                        <input type="text" name="no_telp" class="form-control" required>
                    </div>

                    <!-- STATUS -->
                    <div class="col-md-4 mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="">-- pilih --</option>
                            <option value="yatim">Yatim</option>
                            <option value="dhuafa">Dhuafa</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Angkatan Batch</label>
                            <div class="input-group">
                                <span class="input-group-text">Batch</span>
                                <input type="number" 
                                    name="angkatan" 
                                    class="form-control"
                                    placeholder="1, 2, 3..."
                                    min="1"
                                    required>
                            </div>
                    </div>

                    <!-- KELAS -->
                    <div class="col-md-6 mb-3">
                        <label>Kelas</label>
                        <select name="kelas" class="form-control" required>
                            <option value="">-- pilih kelas --</option>
                            @foreach($list_kelas as $kelas)
                                <option value="{{ $kelas->id }}">{{ $kelas->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- ORTU -->
                    <div class="col-md-6 mb-3">
                        <label>Nama ortu</label>
                        <input type="text" name="nama_ortu" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Pekerjaan Ortu</label>
                        <input type="text" name="pekerjaan_ortu" class="form-control">
                    </div>

                    <!-- ALAMAT -->
                    <div class="col-md-12 mb-3">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control" required></textarea>
                    </div>

                    <!-- FOTO -->
                    <div class="col-md-6 mb-3">
                        <label>Foto</label>
                        <input type="file" name="foto" class="form-control" required>
                    </div>

                </div>

                <!-- BUTTON -->
                <div class="text-end">
                    <a href="{{ route('siswa_main') }}" class="btn btn-secondary">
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

@endsection