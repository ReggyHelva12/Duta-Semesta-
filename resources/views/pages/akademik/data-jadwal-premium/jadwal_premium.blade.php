@extends('components.main')

@section('title-content')
    Data Kelas Tambahan
@endsection

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="{{ route('dashboard.admin') }}">
            Dashboard
        </a>
    </li>

    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="/dashboard">Kurikulum</a>
    </li>
</ol>

<h6 class="font-weight-bolder mb-0">
     Kelas Tambahan
</h6>
@endsection

@section('content')

<div class="container-fluid py-4">

    <!-- Breadcrumb -->
    <div class="mb-4">
        <h3 class="font-weight-bold">
            Data Kelas Tambahan
        </h3>
    </div>

    <!-- Card Utama -->
    <div class="card shadow border-0">

        <!-- Header Card -->
        <div class="card-header text-white"
            style="background: linear-gradient(90deg, #2b7bbb, #1683c7); border-radius: 12px 12px 0 0;">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                        <h5 class="text-white text-capitalize ps-3">Data Kelas Tambahan</h6>
                    </div>
                </div>
        </div>

        <!-- Body Card -->
        <div class="card-body">

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-items-center mb-0" id="datatable">

                    <thead>
                        <tr>
                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                No
                            </th>

                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                Nama Kelas
                            </th>

                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($daftar_kelas as $index => $kelas)
                            <tr>

                                <!-- Nomor -->
                                <td class="text-center">
                                    {{ $index + 1 }}
                                </td>

                                <!-- Nama Kelas -->
                                <td class="text-center">
                                    {{ $kelas->nama_kelas }}
                                </td>

                                <!-- Tombol Atur Jadwal -->
                                <td class="text-center">
                                    <a href="{{ route('jadwal.kelas.premium', $kelas->id) }}"
                                        class="btn btn-success btn-sm">
                                        + ATUR JADWAL
                                    </a>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">
                                    Belum ada data kelas Tambahan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection