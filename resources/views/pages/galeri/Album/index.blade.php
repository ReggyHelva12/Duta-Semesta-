@extends('components.main')

@section('title-content')
    Data Album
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
    <div class="card shadow-sm">

        <!-- HEADER -->
        <div class="card-header bg-gradient-primary text-white">
            <h5 class="mb-0 text-white">Data Album</h5>
        </div>

        <div class="card-body">

            <!-- BUTTON TAMBAH -->
            <div class="mb-3">
                <a href="{{ route('galeri.album.create') }}" 
                   class="btn btn-primary btn-sm shadow-sm">
                    <i class="fas fa-plus"></i> Tambah Album
                </a>
            </div>

            <!-- TABLE -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped text-center align-middle">

                    <thead class="bg-gradient-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>Nama Album</th>
                            <th>Tahun</th>
                            <th width="200">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($albums as $album)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $album->nama_album ?? '-' }}</td>
                            <td>{{ $album->tahun }}</td>
                            <td>

                                <!-- EDIT -->
                                <a href="{{ route('galeri.album.edit', $album->id) }}"
                                   class="btn btn-warning btn-sm text-white">
                                    Edit
                                </a>

                                <!-- DELETE BUTTON -->
                                <button type="button"
                                        class="btn btn-danger btn-sm btn-delete"
                                        data-id="{{ $album->id }}">
                                    Hapus
                                </button>

                                <!-- FORM DELETE -->
                                <form id="delete-{{ $album->id }}"
                                      action="{{ route('galeri.album.destroy', $album->id) }}"
                                      method="POST"
                                      class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>

                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">Belum ada data album</td>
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

        let id = this.getAttribute('data-id');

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
                document.getElementById('delete-' + id).submit();
            }
        });

    });
});
</script>

@endsection