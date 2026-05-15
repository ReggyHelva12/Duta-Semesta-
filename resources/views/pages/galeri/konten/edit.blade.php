@extends('components.main')

@section('title-content')
    Edit Konten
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
            <h5 class="mb-0 text-white">Edit Konten Album</h5>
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
            <form action="{{ route('konten.update', $konten->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- NAMA KONTEN -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Konten</label>
                    <input 
                        type="text" 
                        name="nama_konten" 
                        class="form-control @error('nama_konten') is-invalid @enderror"
                        value="{{ old('nama_konten', $konten->nama_konten) }}"
                        required
                    >
                </div>

                <!-- PILIH ALBUM -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Pilih Album</label>
                    <select name="album_id" class="form-control" required>
                        <option value="">-- Pilih Album --</option>
                        @foreach($albums as $album)
                            <option 
                                value="{{ $album->id }}"
                                {{ $konten->album_id == $album->id ? 'selected' : '' }}>
                                {{ $album->nama_album }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- FOTO LAMA -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Foto Saat Ini</label><br>
                    <img src="{{ asset('storage/' . $konten->foto) }}" 
                         class="img-thumbnail shadow-sm" 
                         width="200">
                </div>

                <!-- UPLOAD FOTO BARU -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Ganti Foto (Opsional)</label>
                    <input 
                        type="file" 
                        name="foto" 
                        class="form-control"
                        accept="image/*"
                        onchange="previewImage(event)"
                    >
                </div>

                <!-- PREVIEW FOTO BARU -->
                <div class="mb-3">
                    <img id="preview" class="img-thumbnail d-none" width="200">
                </div>

                <!-- BUTTON -->
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('konten.index') }}" class="btn btn-secondary">
                        ← Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        💾 Update Konten
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<!-- SCRIPT PREVIEW -->
<script>
function previewImage(event) {
    const image = document.getElementById('preview');
    image.src = URL.createObjectURL(event.target.files[0]);
    image.classList.remove('d-none');
}
</script>

@endsection