@extends('components.main')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Rekap Bulanan Absensi Pengajar</h3>
            <p class="text-muted mb-0">Monitoring kehadiran pengajar per bulan</p>
        </div>

        <form method="GET" action="{{ route('absensi.guru.rekap') }}">
            <input
                type="month"
                name="bulan"
                class="form-control"
                value="{{ $bulanDipilih->format('Y-m') }}"
                onchange="this.form.submit()">
        </form>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="row mb-4">

        {{-- TOTAL GURU --}}
        <div class="col-md-3 mb-3">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-primary rounded-4 p-3 me-3">
                        <i class="material-icons text-white">groups</i>
                    </div>
                    <div>
                        <small class="text-muted">Total Pengajar</small>
                        <h2 class="fw-bold mb-0">{{ $totalGuru }}</h2>
                    </div>
                </div>
            </div>
        </div>

        {{-- HADIR --}}
        <div class="col-md-3 mb-3">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-success rounded-4 p-3 me-3">
                        <i class="material-icons text-white">check_circle</i>
                    </div>
                    <div>
                        <small class="text-muted">Total Hadir</small>
                        <h2 class="fw-bold mb-0">{{ $totalHadir }}</h2>
                    </div>
                </div>
            </div>
        </div>

        {{-- IZIN --}}
        <div class="col-md-3 mb-3">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-warning rounded-4 p-3 me-3">
                        <i class="material-icons text-white">person</i>
                    </div>
                    <div>
                        <small class="text-muted">Total Izin</small>
                        <h2 class="fw-bold mb-0">{{ $totalIzin }}</h2>
                    </div>
                </div>
            </div>
        </div>

        {{-- SAKIT --}}
        <div class="col-md-3 mb-3">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-danger rounded-4 p-3 me-3">
                        <i class="material-icons text-white">medical_services</i>
                    </div>
                    <div>
                        <small class="text-muted">Total Sakit/Alpha</small>
                        <h2 class="fw-bold mb-0">{{ $totalSakit + $totalAlpha }}</h2>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- CHART SECTION --}}
    <div class="row mb-4">

        {{-- BAR CHART --}}
        <div class="col-lg-8 mb-4">
            <div class="card shadow border-0 rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4">
                    <h5 class="fw-bold">Grafik Absensi Harian</h5>
                </div>
                <div class="card-body">
                    <canvas id="barChart" height="120"></canvas>
                </div>
            </div>
        </div>

        {{-- DONUT --}}
        <div class="col-lg-4 mb-4">
            <div class="card shadow border-0 rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4">
                    <h5 class="fw-bold">Distribusi Status Absensi</h5>
                </div>
                <div class="card-body">
                    <canvas id="donutChart"></canvas>
                </div>
            </div>
        </div>

    </div>

    {{-- TABLE --}}
    <div class="card shadow border-0 rounded-4">
        <div class="card-header bg-white border-0 pt-4">
            <h5 class="fw-bold">Rekap Absensi Per Pengajar</h5>
        </div>

        <div class="card-body">
        <form method="GET" action="{{ route('absensi.guru.rekap') }}">
    
    <input type="hidden" name="bulan" value="{{ request('bulan') }}">

    <div class="d-flex gap-2">

        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cari nama pengajar..."
            value="{{ request('search') }}">

        <button class="btn btn-primary px-3" type="submit">
            CARI
        </button>

        @if(request('search'))
            <a href="{{ route('absensi.guru.rekap', ['bulan' => request('bulan')]) }}"
               class="btn btn-secondary px-3">
                RESET
            </a>
        @endif

    </div>
</form>

            <div class="table-responsive">
                <table class="table align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Pengajar</th>
                            <th>Total Hari Kerja</th>
                            <th>Hadir</th>
                            <th>Izin</th>
                            <th>Sakit</th>
                            <th>Alpha</th>
                            <th>Persentase</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($rekapGuru as $index => $guru)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $guru->nama }}</td>
                                <td>{{ $guru->total_hari_kerja }}</td>

                                <td>
                                    <span class="badge bg-success">
                                        {{ $guru->hadir_count }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge bg-warning text-dark">
                                        {{ $guru->izin_count }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge bg-info">
                                        {{ $guru->sakit_count }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge bg-danger">
                                        {{ $guru->alpha_count }}
                                    </span>
                                </td>

                                <td style="min-width: 220px;">
    <div class="d-flex align-items-center gap-3">

        <div class="progress flex-grow-1" style="height: 10px; border-radius: 20px;">
            <div
                class="progress-bar bg-success"
                role="progressbar"
                style="width: {{ $guru->persentase }}%; border-radius: 20px;">
            </div>
        </div>

        <span class="fw-bold text-dark" style="min-width: 55px;">
            {{ number_format($guru->persentase, 1) }}%
        </span>

    </div>
</td>

                                <td>
                                    <a href="{{ route('absensi.guru.rekap.detail', $guru->id) }}"
                                        class="btn btn-primary btn-sm rounded-pill">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">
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

{{-- BAR CHART --}}
<script>
const barCtx = document.getElementById('barChart');

new Chart(barCtx, {
    type: 'bar',
    data: {
        labels: @json($chartLabels),
        datasets: [
            {
                label: 'Hadir',
                data: @json($chartHadir),
                backgroundColor: '#0d6efd'
            },
            {
                label: 'Izin',
                data: @json($chartIzin),
                backgroundColor: '#ffc107'
            },
            {
                label: 'Sakit',
                data: @json($chartSakit),
                backgroundColor: '#20c997'
            },
            {
                label: 'Alpha',
                data: @json($chartAlpha),
                backgroundColor: '#dc3545'
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>

{{-- DONUT --}}
<script>
const donutCtx = document.getElementById('donutChart');

new Chart(donutCtx, {
    type: 'doughnut',
    data: {
        labels: ['Hadir', 'Izin', 'Sakit', 'Alpha'],
        datasets: [{
            data: [
                {{ $totalHadir }},
                {{ $totalIzin }},
                {{ $totalSakit }},
                {{ $totalAlpha }}
            ],
            backgroundColor: [
                '#198754',
                '#ffc107',
                '#0dcaf0',
                '#dc3545'
            ]
        }]
    },
    options: {
        responsive: true
    }
});
</script>

@endsection