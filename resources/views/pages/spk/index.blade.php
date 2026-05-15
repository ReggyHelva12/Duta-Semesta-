@extends('components.main')

@section('title-content')
    Hasil SPK
@endsection

@push('styles')
<style>
    .stat-card {
        border-radius: 16px;
        padding: 18px;
        color: white;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        min-height: 130px;
    }

    .bg-green {
        background: linear-gradient(135deg, #10b981, #059669);
    }

    .bg-yellow {
        background: linear-gradient(135deg, #f59e0b, #d97706);
    }

    .bg-red {
        background: linear-gradient(135deg, #ef4444, #dc2626);
    }

    .bg-gold {
        background: linear-gradient(135deg, #facc15, #eab308);
        color: #111827;
    }

    .stat-title {
        font-size: 12px;
        font-weight: 600;
        opacity: 0.9;
        text-transform: uppercase;
    }

    .stat-value {
        font-size: 28px;
        font-weight: bold;
        margin-top: 10px;
    }

    .chart-card,
    .table-card {
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.06);
        border: none;
    }

    .table thead {
        background: #1e3a8a;
        color: white;
    }

    .table th {
        padding: 14px !important;
        font-size: 14px;
    }

    .table td {
        padding: 12px !important;
        vertical-align: middle;
        font-size: 14px;
    }

    .rank-1 {
        background: linear-gradient(90deg, #facc15, #f59e0b);
        font-weight: bold;
    }

    .rank-2 {
        background: #e5e7eb;
    }

    .rank-3 {
        background: #fed7aa;
    }

    .table tbody tr:hover {
        background: #f8fafc;
        transition: 0.2s;
    }

    .filter-card {
        border-radius: 16px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        border: none;
    }

    canvas {
        max-height: 300px !important;
    }
</style>
@endpush

@section('content')

{{-- BREADCRUMB --}}
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="/dashboard">Dashboard</a>
    </li>
    <li class="breadcrumb-item text-sm text-dark active">
        Hasil SPK
    </li>
</ol>

<h5 class="font-weight-bold mb-4">
    Sistem Pendukung Keputusan (SAW)
</h5>

<div class="container-fluid px-0">

    {{-- CARD STATISTIK --}}
    <div class="row g-4 mb-4">

        <div class="col-lg-3 col-md-6">
            <div class="stat-card bg-green">
                <div class="stat-title">Rata-rata Nilai Tugas</div>
                <div class="stat-value">
                    {{ number_format(collect($data)->avg('tugas'), 1) }}
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="stat-card bg-yellow">
                <div class="stat-title">Rata-rata Sikap</div>
                <div class="stat-value" style="font-size:20px;">
                    {{ collect($data)->avg('sikap') >= 0.8 ? 'Sangat Baik (A)' : 'Baik (B)' }}
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="stat-card bg-red">
                <div class="stat-title">Kehadiran</div>
                <div class="stat-value">
                    {{ number_format(collect($data)->avg('absensi'), 1) }}%
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="stat-card bg-gold">
                <div class="stat-title">Siswa Terbaik</div>
                <div class="stat-value" style="font-size:20px;">
                    {{ $top['nama'] ?? '-' }}
                </div>
                <small>Skor: {{ $top['skor'] ?? '-' }}</small>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="card filter-card mb-4">
        <div class="card-body">
            <form method="GET">
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Filter Kelas</label>
                        <select name="kelas_id" class="form-control">
                            <option value="">Semua Kelas</option>

                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}"
                                    {{ $kelasId == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">
                            Filter
                        </button>

                        <a href="{{ url()->current() }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row">

        {{-- CHART --}}
        <div class="col-lg-5">

            <div class="card chart-card p-4 mb-4">
                <h6 class="font-weight-bold mb-3">Grafik Perbandingan Parameter</h6>
                <canvas id="barChart"></canvas>
            </div>

            <div class="card chart-card p-4">
                <h6 class="font-weight-bold mb-3">Distribusi Kelayakan</h6>
                <canvas id="pieChart"></canvas>
            </div>

        </div>

        {{-- TABLE --}}
        <div class="col-lg-7">
            <div class="card table-card p-4">
                <h6 class="font-weight-bold mb-3">
                    🏆 Ranking Siswa Terbaik
                </h6>

                <div class="table-responsive">
                    <table class="table align-items-center">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Tugas</th>
                                <th>Sikap</th>
                                <th>Kehadiran</th>
                                <th>Skor</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($data as $d)
                            <tr class="
                                {{ $d['rank'] == 1 ? 'rank-1' : '' }}
                                {{ $d['rank'] == 2 ? 'rank-2' : '' }}
                                {{ $d['rank'] == 3 ? 'rank-3' : '' }}
                            ">
                                <td>
                                    @if($d['rank'] == 1)
                                        🥇
                                    @elseif($d['rank'] == 2)
                                        🥈
                                    @elseif($d['rank'] == 3)
                                        🥉
                                    @else
                                        #{{ $d['rank'] }}
                                    @endif
                                </td>

                                <td>{{ $d['nama'] }}</td>
                                <td>{{ $d['kelas'] }}</td>
                                <td>{{ number_format($d['tugas'],1) }}</td>
                                <td>{{ $d['sikap'] }}</td>
                                <td>{{ number_format($d['absensi'],1) }}%</td>
                                <td><strong>{{ $d['skor'] }}</strong></td>

                                <td>
                                    @if($d['kategori'] == 'Sangat Layak')
                                        <span class="badge bg-success">Sangat Layak</span>
                                    @elseif($d['kategori'] == 'Layak')
                                        <span class="badge bg-primary">Layak</span>
                                    @elseif($d['kategori'] == 'Cukup Layak')
                                        <span class="badge bg-warning text-dark">Cukup Layak</span>
                                    @else
                                        <span class="badge bg-danger">Tidak Layak</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    Data belum tersedia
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

<script id="spk-data" type="application/json">
    @json($data)
</script>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const data = JSON.parse(document.getElementById('spk-data').textContent);

const labels = data.map(d => d.nama);
const tugas = data.map(d => d.tugas);
const sikap = data.map(d => d.sikap);
const absensi = data.map(d => d.absensi);

// BAR CHART
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels,
        datasets: [
            {
                label: 'Tugas',
                data: tugas,
                backgroundColor: '#3b82f6'
            },
            {
                label: 'Sikap',
                data: sikap,
                backgroundColor: '#f59e0b'
            },
            {
                label: 'Absensi',
                data: absensi,
                backgroundColor: '#ef4444'
            }
        ]
    }
});

// PIE CHART
const kategori = {};

data.forEach(d => {
    kategori[d.kategori] = (kategori[d.kategori] || 0) + 1;
});

new Chart(document.getElementById('pieChart'), {
    type: 'doughnut',
    data: {
        labels: Object.keys(kategori),
        datasets: [{
            data: Object.values(kategori),
            backgroundColor: ['#22c55e','#3b82f6','#f59e0b','#ef4444']
        }]
    }
});
</script>
@endpush