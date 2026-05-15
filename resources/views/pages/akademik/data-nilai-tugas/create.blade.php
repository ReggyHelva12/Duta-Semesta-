@extends('components.main')

@section('title-content')
    Tambah Nilai Tugas
@endsection

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">

    {{-- Dashboard --}}
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="{{ route('dashboard.admin') }}">
            Dashboard
        </a>
    </li>

    {{-- Data Nilai --}}
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark"
           href="{{ url('/data-nilai/' . auth()->user()->id) }}">
            Data Nilai
        </a>
    </li>

    {{-- Active --}}
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">
        Tambah Nilai
    </li>

</ol>

<h6 class="font-weight-bolder mb-0">
    Tambah Nilai Tugas
</h6>
@endsection


@section('content')
<div class="row">
    <div class="col-lg-8 col-md-10 col-12">
        <div class="card my-4">

            {{-- Header --}}
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">
                        Form Tambah Nilai Tugas
                    </h6>
                </div>
            </div>

            {{-- Body --}}
            <div class="card-body">

                {{-- Success --}}
                @if(session('success'))
                    <div class="alert alert-success text-white">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Error --}}
                @if($errors->any())
                    <div class="alert alert-danger text-white">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- 
                    PENTING:
                    route lama Anda meminta parameter:
                    idjadwal / idsiswa / idmapel / semester

                    Jadi JANGAN pakai:
                    route('data.nilai.store')

                    karena pasti error Missing required parameters
                --}}

                <form action="{{ route('data.nilai.store') }}" method="POST">
                    @csrf

                    {{-- Nama Siswa --}}
                    <div class="mb-3">
                        <label class="form-label">
                            Nama Siswa
                        </label>

                        <select
                            name="id_siswa"
                            class="form-control"
                            required>

                            <option value="">
                                -- Pilih Siswa --
                            </option>

                            @foreach($siswa as $item)
                                <option
                                    value="{{ $item->id }}"
                                    {{ old('id_siswa') == $item->id ? 'selected' : '' }}>

                                    {{ $item->nama_siswa ?? $item->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    
                    {{-- Nama Guru --}}
<div class="mb-3">
    <label class="form-label">Nama Guru</label>

    @if(auth()->user()->role == 'admin')
        <select name="id_guru" class="form-control" required>
            <option value="">-- Pilih Guru --</option>

            @foreach($guru as $item)
                <option value="{{ $item->id }}">
                    {{ $item->nama }}
                </option>
            @endforeach
        </select>
    @else
        <input
            type="text"
            class="form-control"
            value="{{ $guru->nama }}"
            readonly>

        <input
            type="hidden"
            name="id_guru"
            value="{{ $guru->id }}">
    @endif
</div>


                    {{-- Akademik --}}
                    <div class="mb-3">
                        <label class="form-label">
                            Tahun Akademik
                        </label>

                        <select
                            name="id_akademik"
                            class="form-control"
                            required>

                            <option value="">
                                -- Pilih Akademik --
                            </option>

                            @foreach($akademik as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->tahun_ajaran }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    {{-- Mapel --}}
                    <div class="mb-3">
                        <label class="form-label">
                            Nama Mata Pelajaran
                        </label>

                        <input
                            type="text"
                            name="nama_mapel"
                            class="form-control"
                            placeholder="Masukkan nama mata pelajaran"
                            value="{{ old('nama_mapel') }}"
                            required>
                    </div>


                    {{-- Skor --}}
                    <div class="mb-3">
                        <label class="form-label">
                            Skor Tugas
                        </label>

                        <input
                            type="number"
                            name="skor_tugas"
                            class="form-control"
                            placeholder="Masukkan skor tugas"
                            value="{{ old('skor_tugas') }}"
                            required>
                    </div>


                    {{-- Tanggal --}}
                    <div class="mb-3">
                        <label class="form-label">
                            Tanggal Input
                        </label>

                        <input
                            type="date"
                            name="tgl_input"
                            class="form-control"
                            value="{{ old('tgl_input') }}"
                            required>
                    </div>


                    {{-- Button --}}
                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('data.nilai.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>

                        <button
                            type="submit"
                            class="btn btn-primary">

                            <i class="material-icons text-sm">
                                save
                            </i>

                            Simpan Nilai
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
@endsection