@extends('components.main')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">
                Detail Rekap Absensi Pengajar
            </h3>
            <p class="text-muted mb-0">
                {{ $guru->nama }} • {{ $bulanDipilih->translatedFormat('F Y') }}
            </p>
        </div>

        <div class="d-flex gap-2">
            <form method="GET" action="">
                <input
                    type="month"
                    name="bulan"
                    class="form-control"
                    value="{{ $bulanDipilih->format('Y-m') }}"
                    onchange="this.form.submit()">
            </form>

            <a href="{{ route('absensi.guru.rekap') }}"
                class="btn btn-secondary rounded-pill">
                <i class="material-icons">arrow_back</i>
                Kembali
            </a>
        </div>
    </div>

    {{-- INFO CARD --}}
    <div class="row mb-4">

        <div class="col-md-3 mb-3">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body text-center">
                    <i class="material-icons text-primary" style="font-size:40px;">
                        school
                    </i>
                    <h6 class="mt-2 mb-0">Nama Pengajar</h6>
                    <strong>{{ $guru->nama }}</strong>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body text-center">
                    <i class="material-icons text-success" style="font-size:40px;">
                        calendar_month
                    </i>
                    <h6 class="mt-2 mb-0">Bulan</h6>
                    <strong>{{ $bulanDipilih->translatedFormat('F Y') }}</strong>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body text-center">
                    <i class="material-icons text-info" style="font-size:40px;">
                        fact_check
                    </i>
                    <h6 class="mt-2 mb-0">Total Kehadiran</h6>
                    <strong>{{ $detailAbsensi->count() }}</strong>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body text-center">
                    <i class="material-icons text-warning" style="font-size:40px;">
                        query_stats
                    </i>
                    <h6 class="mt-2 mb-0">Persentase Hadir</h6>

                    @php
                        $hadir = $detailAbsensi->where('status', 'hadir')->count();
                        $total = $detailAbsensi->count();
                        $persen = $total > 0 ? round(($hadir / $total) * 100, 2) : 0;
                    @endphp

                    <strong>{{ $persen }}%</strong>
                </div>
            </div>
        </div>

    </div>

    {{-- TABLE --}}
    <div class="card shadow border-0 rounded-4">
        <div class="card-header bg-white border-0 pt-4">
            <h5 class="fw-bold">Riwayat Absensi</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Bukti</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($detailAbsensi as $index => $absen)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($absen->tanggal)->format('d-m-Y') }}
                                </td>

                                <td>
                                    @if($absen->status == 'hadir')
                                        <span class="badge bg-success">Hadir</span>

                                    @elseif($absen->status == 'izin')
                                        <span class="badge bg-warning text-dark">Izin</span>

                                    @elseif($absen->status == 'sakit')
                                        <span class="badge bg-info">Sakit</span>

                                    @else
                                        <span class="badge bg-danger">Alfa</span>
                                    @endif
                                </td>

                                <td>
                                    @if($absen->file_path)
                                        <a href="{{ asset('storage/' . $absen->file_path) }}"
                                            target="_blank"
                                            class="btn btn-sm btn-primary rounded-pill">
                                            Lihat File
                                        </a>
                                    @else
                                        <span class="text-muted">Tidak ada</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    Tidak ada data absensi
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