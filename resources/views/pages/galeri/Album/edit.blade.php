@extends('components.main')

@section('title-content')
    Edit Album
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
        <li class="breadcrumb-item text-sm">
            <a class="opacity-5 text-dark" href="/dashboard">Dashboard</a>
        </li>
        <li class="breadcrumb-item text-sm">
            <a class="opacity-5 text-dark">Galeri</a>
        </li>
    </ol>
    <h6 class="font-weight-bolder mb-0">Data Album</h6>
@endsection

@section('content')
<div class="container-fluid py-4">

    <div class="card shadow-lg border-0">
        
        <!-- HEADER -->
        <div class="card-header bg-gradient-primary text-white">
        <h5 class="mb-0 text-white">Edit Album</h5>
        </div>

        <!-- BODY -->
        <div class="card-body">

            {{-- ERROR VALIDATION --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan!</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FORM -->
            <form action="{{ route('galeri.album.update', $album->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- NAMA ALBUM -->
                <div class="mb-3">
                    <label class="form-label">Nama Album</label>
                    <input 
                        type="text" 
                        name="nama_album" 
                        class="form-control"
                        value="{{ old('nama_album', $album->nama_album) }}"
                        required
                    >
                </div>

                <!-- TAHUN -->
                <div class="mb-3">
                    <label class="form-label">Tahun</label>
                    <input 
                        type="number" 
                        name="tahun" 
                        class="form-control"
                        value="{{ old('tahun', $album->tahun) }}"
                        required
                    >
                </div>

                <!-- BUTTON -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('galeri.album.index') }}" class="btn btn-secondary">
                        ← Kembali
                    </a>

                    <button type="submit" class="btn btn-warning text-white">
                        Update Album
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection