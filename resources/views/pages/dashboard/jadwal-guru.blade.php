@extends('components.main')

@section('title-content')
    Jadwal Mengajar
@endsection

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="{{ route('dashboard.guru') }}">
            Dashboard
        </a>
    </li>
    <li class="breadcrumb-item text-sm text-dark active">
        Jadwal Mengajar
    </li>
</ol>

<h6 class="font-weight-bolder mb-0">Jadwal Mengajar</h6>
@endsection

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold text-dark mb-1">📚 Jadwal Mengajar</h1>
            <p class="text-muted mb-0">
                Jadwal pelajaran reguler dan kelas tambahan
            </p>
        </div>

        <a href="{{ route('guru.jadwal.hariini') }}"
           class="btn btn-primary rounded-4 shadow-sm">
            <i class="material-icons align-middle me-1">today</i>
            JADWAL HARI INI
        </a>
    </div>

    <div class="card border-0 shadow rounded-4">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table align-middle table-hover">

                    <thead style="background:#d9e6f7;">
                        <tr>
                            <th>No</th>
                            <th>Hari</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Jam</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($jadwals as $jadwal)

                            @php
    $catatan = strtolower(trim($jadwal->jadwal->catatan ?? ''));

    $isTambahan =
        !empty($catatan) &&
        $catatan !== '-';
@endphp

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    {{ ucfirst($jadwal->jadwal->hari ?? '-') }}
                                </td>

                                <td>
                                    <span class="badge bg-info text-white px-3 py-2">
                                        {{ $jadwal->jadwal->kelas->nama_kelas ?? '-' }}
                                    </span>
                                </td>

                                <td class="fw-bold">
                                    {{ $jadwal->mapel->nama_mapel ?? '-' }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}
                                    -
                                    {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                                </td>

                                <td>
                                    {{ $jadwal->jadwal->catatan ?? '-' }}
                                </td>

                                <td>
                                    @if($isTambahan)
                                        <span class="badge bg-warning text-dark px-3 py-2">
                                            KELAS TAMBAHAN
                                        </span>
                                    @else
                                        <span class="badge bg-success px-3 py-2">
                                            JADWAL REGULER
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="material-icons mb-2" style="font-size:48px;">
                                            event_busy
                                        </i>
                                        <p class="mb-0">
                                            Belum ada jadwal mengajar
                                        </p>
                                    </div>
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