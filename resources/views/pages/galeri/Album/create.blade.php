@extends('components.main')

@section('title-content')
   Tambah Album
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


<div class="card">
    <div class="card-header bg-gradient-primary text-white">
        <h5 class="mb-0 text-white">Tambah Album</h5>
    </div>

    <div class="card-body">

        {{-- ERROR VALIDATION --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('galeri.album.store') }}" method="POST">
            @csrf

            {{-- NAMA ALBUM --}}
            <div class="mb-3">
                <label>Nama Album</label>
                <input type="text" name="nama_album" class="form-control"
                    value="{{ old('nama_album') }}" required>
            </div>

            {{-- TAHUN --}}
            <div class="mb-3">
                <label>Tahun</label>
                <input type="number" name="tahun" class="form-control"
                    value="{{ old('tahun') }}" required>
            </div>

            <div class="text-end">
                <a href="{{ route('galeri.album.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>
            </div>

        </form>

    </div>
</div>
```

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))

<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 2000
    });
</script>

@endif

@endsection
