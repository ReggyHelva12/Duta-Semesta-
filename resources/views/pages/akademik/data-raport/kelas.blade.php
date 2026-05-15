@extends('components.main')

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="/dashboard">Dashboard</a>
    </li>
    <li class="breadcrumb-item text-sm text-dark active">
        Data Rapor
    </li>
</ol>
<h6 class="font-weight-bolder mb-0">Data Kelas</h6>
@endsection

@section('content')
<div class="container-fluid py-4">

    <div class="card">

        {{-- HEADER --}}
        <div class="card-header bg-gradient-primary text-white">
            <h6 class="mb-0 text-white">Data Kelas</h6>
        </div>

        {{-- BODY --}}
        <div class="card-body">

            <div class="table-responsive">
                <table class="table align-items-center mb-0" id="table-kelas">
                    <thead>
                        <tr>
                            <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                No
                            </th>
                            <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                Nama Kelas
                            </th>
                            <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 text-center">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($kelas as $index => $k)
                        <tr>
                            <td class="text-sm">
                                {{ $index + 1 }}
                            </td>

                            <td>
                                <p class="text-sm font-weight-bold mb-0">
                                    {{ $k->nama_kelas }}
                                </p>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('rapor.siswa', $k->id) }}"
                                   class="btn btn-success btn-sm">
                                    LIHAT SISWA
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>
@endsection