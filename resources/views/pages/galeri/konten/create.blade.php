@extends('components.main')

@section('title-content')
    Tambah Konten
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
    <h6 class="font-weight-bolder mb-0">Data Konten</h6>
@endsection

@section('content')

<div class="container-fluid py-4">

    <div class="card shadow-lg border-0">

        <!-- HEADER -->
        <div class="card-header bg-gradient-primary text-white">
            <h5 class="mb-0 text-white">Tambah Konten </h5>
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
            <form action="{{ route('konten.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- NAMA KONTEN -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Konten</label>
                    <input 
                        type="text" 
                        name="nama_konten" 
                        class="form-control @error('nama_konten') is-invalid @enderror"
                        value="{{ old('nama_konten') }}"
                        placeholder="Masukkan nama konten"
                        required
                    >
                </div>

                <!-- PILIH ALBUM -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Pilih Album</label>
                    <select name="album_id" class="form-control @error('album_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Album --</option>
                        @foreach($albums as $album)
                            <option 
                                value="{{ $album->id }}"
                                {{ old('album_id') == $album->id ? 'selected' : '' }}>
                                {{ $album->nama_album }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- UPLOAD FOTO -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Upload Foto</label>
                    <input 
                        type="file" 
                        name="foto" 
                        class="form-control @error('foto') is-invalid @enderror"
                        accept="image/*"
                        onchange="previewImage(event)"
                        required
                    >
                </div>

                <!-- PREVIEW FOTO -->
                <div class="mb-3">
                    <img id="preview" 
                         src="#" 
                         class="img-thumbnail d-none shadow-sm" 
                         width="200">
                </div>

                <!-- BUTTON -->
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('konten.index') }}" class="btn btn-secondary">
                        ← Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        💾 Simpan Konten
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<!-- SCRIPT PREVIEW IMAGE -->
<script>
function previewImage(event) {
    const image = document.getElementById('preview');
    image.src = URL.createObjectURL(event.target.files[0]);
    image.classList.remove('d-none');
}
</script>


@endsection


