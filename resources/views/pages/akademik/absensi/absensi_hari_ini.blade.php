@extends('components.main')

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="{{ route('dashboard.admin') }}">
            Dashboard
        </a>
    </li>
    <li class="breadcrumb-item text-sm text-dark active">
        Kelola Pengajar
    </li>
</ol>
<h6 class="font-weight-bolder mb-0">Lihat Absen</h6>
@endsection

@section('content')
<div class="container-fluid py-4">

    <div class="card shadow">

        {{-- HEADER --}}
        <div class="card-header bg-gradient-primary text-white">
            <h6 class="mb-0 text-white">Data Absensi Pengajar</h6>
        </div>

        <div class="card-body">

            {{-- FILTER --}}
            <form method="GET" action="{{ route('absensi.guru.hariini') }}" class="row mb-4">

                <div class="col-md-4">
                    <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        value="{{ request('tanggal', $tanggalHariIni) }}">
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        Filter
                    </button>

                    <a href="{{ route('absensi.guru.hariini') }}" class="btn btn-secondary btn-sm">
                        Reset
                    </a>
                </div>

            </form>

            {{-- INFO TANGGAL --}}
            <div class="mb-3 text-sm text-muted">
                Menampilkan tanggal:
                <b>
                    {{ \Carbon\Carbon::parse(request('tanggal', $tanggalHariIni))->translatedFormat('l, d F Y') }}
                </b>
            </div>

            {{-- ALERT --}}
            @if(session('success'))
                <div class="alert alert-success text-white">
                    {{ session('success') }}
                </div>
            @endif

            {{-- TABLE --}}
            @if($absensiHariIni->count() > 0)

                <div class="table-responsive">
                    <table class="table table-bordered align-items-center">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Guru</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($absensiHariIni as $item)
                                <tr>

                                    <td>
                                        {{ $item->guru->nama ?? '-' }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('l, d M Y') }}
                                    </td>

                                    <td>
                                        <span class="badge
                                            {{
                                                $item->status == 'hadir' ? 'bg-success' :
                                                ($item->status == 'izin' ? 'bg-warning' :
                                                ($item->status == 'sakit' ? 'bg-info' : 'bg-danger'))
                                            }}">
                                            {{ strtoupper($item->status) }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <form
                                            action="{{ route('absensi.guru.delete', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus absensi ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="material-icons">delete</i>
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else

                <div class="alert alert-secondary text-center">
                    Tidak ada data absensi untuk tanggal ini
                </div>

            @endif

        </div>
    </div>

</div>
@endsection