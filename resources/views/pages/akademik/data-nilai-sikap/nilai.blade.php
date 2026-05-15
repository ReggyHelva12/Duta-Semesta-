@extends('components.main')

@section('title-content')
    Data Nilai
@endsection

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="{{ route('dashboard.admin') }}">
            Dashboard
        </a>
    </li>

    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="/dashboard">Kelola Murid</a>
    </li>
</ol>

<h6 class="font-weight-bolder mb-0">
     Nilai Sikap
</h6>
@endsection


@section('content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">

            {{-- Header --}}
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3 px-3">

                    <h6 class="text-white text-capitalize mb-0">
                        Data Nilai Sikap
                    </h6>
                </div>
                
            </div>

                    {{-- Tombol Tambah --}}
<div class="px-3 pt-2">
    <a href="{{ route('nilaisikap.create') }}"
        class="btn bg-gradient-success btn-sm text-white shadow">
        <i class="material-icons text-sm me-1">add</i>
        Tambah Nilai
    </a>
</div>

            {{-- Body --}}
            <div class="card-body px-0 pb-2">
                <div class="table-responsive pb-2 px-3">

                    <table id="example" class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                    No
                                </th>

                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                    Nama Murid
                                </th>

                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                    Nama Pengajar
                                </th>

                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                    Tahun Akademik
                                </th>

                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                    Skor Sikap
                                </th>

                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($nilaisikap as $u)
                                <tr>

                                    <td class="text-center">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="text-center">
                                        {{ $u->siswa->nama ?? '-' }}
                                    </td>

                                    <td class="text-center">
                                        {{ $u->guru->nama ?? '-' }}
                                    </td>

                                    <td class="text-center">
                                        {{ $u->akademik->tahun_ajaran ?? '-' }}
                                    </td>

                                    <td class="text-center">
                                        {{ $u->skor_sikap ?? '-' }}
                                    </td>

                                    <td class="text-center">

                                        {{-- Detail --}}
                                        <a href="{{ route('nilaisikap.show', $u->id) }}"
                                            class="btn btn-info btn-sm text-white"
                                            title="Lihat Detail">
                                                <i class="material-icons" style="color:white;">visibility</i>
                                        </a>

                                        {{-- Edit --}}
                                        <a href="{{ route('nilaisikap.edit', $u->id) }}"
                                           class="btn btn-warning btn-sm text-white">
                                            <i class="material-icons" style="color:white;">edit</i>
                                        </a>

                                        {{-- Hapus --}}
                                        <form
                                            action="{{ route('nilaisikap.destroy', $u->id) }}"
                                            method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                onclick="return confirm('Yakin ingin menghapus data ini?')"
                                                class="btn btn-danger btn-sm">
                                                <i class="material-icons" style="color:white;">delete</i>
                                            </button>
                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td class="text-center text-muted">-</td>
                                    <td class="text-center text-muted">-</td>
                                    <td class="text-center text-muted">-</td>
                                    <td class="text-center text-muted">-</td>
                                    <td class="text-center text-muted">-</td>
                                    <td class="text-center text-muted">
                                        Data nilai tugas belum tersedia
                                    </td>
                                </tr>

                            @endforelse
                        </tbody>

                    </table>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection