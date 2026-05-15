@extends('components.main')

@section('title-content')
Data User
@endsection

@section('breadcrumbs')

<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="{{ route('dashboard.admin') }}">
            Dashboard
        </a>
    </li>

<li class="breadcrumb-item text-sm text-dark active">
    Data User
</li>


</ol>

<h6 class="font-weight-bolder mb-0">
    Data User
</h6>
@endsection

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card my-4">
        <!-- HEADER -->
        <div class="card-header bg-gradient-primary text-white">
            <h6 class="mb-0 text-white">Data User</h6>
        </div>

        <div class="card-body">

            <!-- BUTTON -->
            <div class="d-flex gap-2 mb-3">
                <a href="/administrasi/users/create" class="btn btn-primary btn-sm">
                    + Tambah User
                </a>
            </div>

            <!-- SEARCH -->
            <div class="mb-3">
                <input type="text" id="searchInput" class="form-control" placeholder="🔍 Cari User...">
            </div>

            <!-- TABLE -->
            <div class="table-responsive">
                <table class="table table-bordered text-center" id="tableUser">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>Nama User</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if($user->role == 'guru' && $user->guru)
                                    {{ $user->guru->nama }}
                                @else
                                    {{ $user->username }}
                                @endif
                            </td>

                            <td>{{ $user->role }}</td>

                            <td>
                                <!-- SET ROLE -->
                                <button 
                                    class="btn btn-warning btn-sm text-white"
                                    data-bs-toggle="modal"
                                    data-bs-target="#update-modal"
                                    onclick="showUpdateModal(this)"
                                    data-id="{{ $user->id }}"
                                    data-role="{{ $user->role }}">
                                    Set Role
                                </button>

                                <!-- RESET PASSWORD -->
                                <button 
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#reset-modal"
                                    onclick="showResetModal(this)"
                                    data-id="{{ $user->id }}">
                                    Reset
                                </button>

                                <!-- HAPUS -->
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-secondary btn-sm"
                                        onclick="return confirm('Yakin hapus?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>
```

</div>

<!-- ================= MODAL SET ROLE ================= -->

<div class="modal fade" id="update-modal">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('users.updateRole') }}">
            @csrf

```
        <input type="hidden" name="id_user" id="update_id">

        <div class="modal-content">
            <div class="modal-header">
                <h5>Set Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <select name="role" id="update_role" class="form-control">
                    <option value="admin">Admin</option>
                    <option value="guru">Pengajar</option>
                </select>
            </div>

            <div class="modal-footer">
                <button class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </form>
</div>
```

</div>

<!-- ================= MODAL RESET ================= -->

<div class="modal fade" id="reset-modal">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('users.resetPassword') }}">
            @csrf

```
        <input type="hidden" name="id_user" id="reset_id">

        <div class="modal-content">
            <div class="modal-header">
                <h5>Reset Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                Yakin reset password?
            </div>

            <div class="modal-footer">
                <button class="btn btn-danger">Reset</button>
            </div>
        </div>
    </form>
</div>
```

</div>

<!-- SCRIPT -->

<script>
function showUpdateModal(btn) {
    document.getElementById('update_id').value = btn.getAttribute('data-id');
    document.getElementById('update_role').value = btn.getAttribute('data-role');
}

function showResetModal(btn) {
    document.getElementById('reset_id').value = btn.getAttribute('data-id');
}

// SEARCH
document.getElementById('searchInput').addEventListener('keyup', function () {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#tableUser tbody tr");

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
</script>

@endsection
