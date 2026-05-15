@extends('components.main')

@section('title-content')
    Data Konten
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

<style>
/* HEADER */
.custom-table thead {
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: white;
}

/* HOVER */
.custom-table tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.08);
}

/* IMAGE */
.img-konten {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
}
</style>

<div class="container-fluid py-4">

    <div class="card shadow-lg border-0">

        <!-- HEADER -->
        <div class="card-header bg-gradient-primary text-white">
            <h5 class="mb-0 text-white">Data Konten</h5>
        </div>

        <div class="card-body">

            <!-- BUTTON DI BAWAH HEADER -->
            <div class="mb-3">
                <a href="{{ route('konten.create') }}" class="btn btn-primary">
                    + Tambah Konten
                </a>
            </div>
        </div>

        <!-- BODY -->
        <div class="card-body">

            <!-- TABLE -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped text-center align-middle">

                    <thead class="bg-gradient-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama Konten</th>
                            <th>Album</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($kontens as $konten)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <!-- FOTO -->
                            <td>
                                <img src="{{ asset('storage/' . $konten->foto) }}" class="img-konten">
                            </td>

                            <!-- NAMA -->
                            <td class="fw-bold">{{ $konten->nama_konten }}</td>

                            <!-- ALBUM -->
                            <td>
                                {{ $konten->album->nama_album ?? '-' }}
                            </td>

                            <!-- AKSI -->
                            <td>
                                <a href="{{ route('konten.edit', $konten->id) }}" 
                                   class="btn btn-warning btn-sm text-white">
                                    Edit
                                </a>

                                <form action="{{ route('konten.destroy', $konten->id) }}" 
                                      method="POST" 
                                      class="d-inline form-delete">
                                    @csrf
                                    @method('DELETE')

                                    <button type="button" class="btn btn-danger btn-sm btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5">Belum ada data konten</td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

<!-- SWEETALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// =====================
// SUCCESS ALERT
// =====================
@if(session('success'))
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '{{ session('success') }}',
    showConfirmButton: false,
    timer: 2000
});
@endif

// =====================
// DELETE CONFIRM
// =====================
document.querySelectorAll('.btn-delete').forEach(function(button) {
    button.addEventListener('click', function() {

        let form = this.closest('.form-delete');

        Swal.fire({
            title: 'Yakin hapus?',
            text: "Data tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });

    });
});
</script>

@endsection