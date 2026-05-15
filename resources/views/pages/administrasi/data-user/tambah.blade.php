@extends('components.main')

@section('title', 'Tambah User')

@section('content')
<div class="container py-4">
    <div class="card shadow">

        <div class="card-header bg-gradient-primary text-white">
            <h6 class="mb-0 text-white">Tambah User</h6>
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

            {{-- FORM --}}
            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control"
                        value="{{ old('username') }}" required>
                </div>

                <div class="mb-3">
    <label class="form-label">Role</label>

    <div class="form-check">
        <input class="form-check-input"
               type="radio"
               name="role"
               value="admin"
               id="role_admin"
               {{ old('role') == 'admin' ? 'checked' : '' }}
               required>

        <label class="form-check-label" for="role_admin">
            Admin
        </label>
    </div>

    <div class="form-check">
        <input class="form-check-input"
               type="radio"
               name="role"
               value="guru"
               id="role_guru"
               {{ old('role') == 'guru' ? 'checked' : '' }}
               required>

        <label class="form-check-label" for="role_guru">
            Guru
        </label>
    </div>
</div>

                <div class="text-end">
                    <a href="/administrasi/users" class="btn btn-secondary">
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


{{-- ================= SWEET ALERT ================= --}}
@section('scripts')

{{-- CDN SweetAlert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 2000
    });
</script>
@endif

@endsection