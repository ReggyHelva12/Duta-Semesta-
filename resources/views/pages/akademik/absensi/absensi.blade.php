@extends('components.main')

@section('breadcrumbs')
    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
        <li class="breadcrumb-item text-sm">
            <a class="opacity-5 text-dark" href="/dashboard">Dashboard</a>
        </li>
        <li class="breadcrumb-item text-sm text-dark active" aria-current="page">
            Absensi Murid
        </li>
    </ol>
    <h6 class="font-weight-bolder mb-0">Absensi Murid</h6>
@endsection

@section('content')
<div class="container-fluid py-4">

    <div class="row">
        <div class="col-12">

            <div class="card my-4">

                {{-- Header --}}
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">
                            Form Absensi Murid
                        </h6>
                    </div>
                </div>

                {{-- Body --}}
                <div class="card-body px-4 pb-4">

                    {{-- Success Message --}}
                    @if(session('success'))
                        <div class="alert alert-success text-white">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Validation Error --}}
                    @if ($errors->any())
                        <div class="alert alert-danger text-white">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Form Absensi --}}
                    <form action="{{ route('absensi.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">

                            {{-- Pilih Siswa --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Murid</label>
                                <select name="id_siswa" class="form-control" required>
                                    <option value="">-- Pilih Murid --</option>
                                    @foreach($siswas as $siswa)
                                        <option value="{{ $siswa->id }}">
                                            {{ $siswa->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Pilih Guru --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Guru</label>
                                <select name="id_guru" class="form-control" required>
                                    <option value="">-- Pilih Guru --</option>
                                    @foreach($gurus as $guru)
                                        <option value="{{ $guru->id }}">
                                            {{ $guru->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Tanggal --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal</label>
                                <input
                                    type="date"
                                    name="tanggal"
                                    class="form-control"
                                    value="{{ date('Y-m-d') }}"
                                    required
                                >
                            </div>

                            {{-- Status Absen --}}
                            <select name="status_absen" class="form-control" required>
    <option value="">-- Pilih Status --</option>
    <option value="hadir">Hadir</option>
    <option value="sakit">Sakit</option>
    <option value="izin">Izin</option>
    <option value="tidak hadir">Tidak Hadir</option>
</select>

                            {{-- Upload Bukti --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Upload File (Opsional)</label>
                                <input
                                    type="file"
                                    name="file_path"
                                    class="form-control"
                                >
                            </div>

                        </div>

                        {{-- Button --}}
                        <div class="text-end">
                            <a href="/akademik/data-absensi" class="btn btn-secondary">
                                Kembali
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Simpan Absensi
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection