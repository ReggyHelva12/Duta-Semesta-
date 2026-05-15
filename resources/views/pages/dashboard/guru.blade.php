@extends('components.main')

@section('content')

<style>
    body {
        background: #f5f7fb;
    }

    .dashboard-wrapper {
        padding: 20px;
    }

    .welcome-box h2 {
        font-weight: 700;
        color: #102a5c;
    }

    .welcome-box p {
        color: #6b7280;
    }

    .stat-card {
        border-radius: 18px;
        border: none;
        box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        height: 100%;
    }

    .stat-card .card-body {
        padding: 22px;
    }

    .icon-box {
        width: 60px;
        height: 60px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: white;
        flex-shrink: 0;
    }

    .bg-blue { background: linear-gradient(135deg,#2563eb,#1d4ed8); }
    .bg-green { background: linear-gradient(135deg,#10b981,#059669); }
    .bg-yellow { background: linear-gradient(135deg,#f59e0b,#d97706); }
    .bg-purple { background: linear-gradient(135deg,#7c3aed,#6d28d9); }

    .content-card {
        border: none;
        border-radius: 18px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        height: 100%;
    }

    .schedule-item {
        padding: 16px 0;
        border-bottom: 1px solid #eee;
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7,1fr);
        gap: 10px;
        text-align: center;
    }

    .calendar-day {
        padding: 10px;
        border-radius: 50%;
    }

    .active-day {
        background: #2563eb;
        color: white;
        font-weight: bold;
    }

    .announcement-item {
        border-bottom: 1px solid #eee;
        padding: 14px 0;
    }
</style>

<div class="dashboard-wrapper">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="welcome-box">
            <h2>Selamat datang, {{ auth()->user()->username }} 👋</h2>
            <p>Semangat mengajar hari ini!</p>
        </div>
    </div>

    {{-- CARD STATISTIK --}}
    <div class="row mb-4">

        <div class="col-md-3 mb-3">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-box bg-blue">🏫</div>
                    <div>
                        <small>Total Kelas</small>
                        <h2>{{ $totalKelas }}</h2>
                        <small>Kelas tersedia</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-box bg-green">👥</div>
                    <div>
                        <small>Total Murid</small>
                        <h2>{{ $totalMurid }}</h2>
                        <small>Murid keseluruhan</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-box bg-yellow">📋</div>
                    <div>
                        <small>Kehadiran</small>
                        <h2>{{ $kehadiranHariIni }}%</h2>
                        <small>{{ $totalHadir }} / {{ $totalAbsensiHariIni }} hadir</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-box bg-purple">📚</div>
                    <div>
                        <small>Total Mata Pelajaran</small>
                        <h2>{{ $totalMapel }}</h2>
                        <small>Mapel tersedia</small>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- JADWAL + KALENDER --}}
    <div class="row">

        {{-- JADWAL --}}
        <div class="col-md-6 mb-4">
            <div class="card content-card">
                <div class="card-body">
                    <h5 class="fw-bold mb-4">📅 Jadwal Hari Ini</h5>

                    @forelse($jadwalHariIni as $jadwal)
    <div class="schedule-item d-flex justify-content-between align-items-center">

        <div style="width: 160px;">
            <strong class="text-primary">
                {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}
                -
                {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
            </strong>
        </div>

        <div style="flex:1;">
            <strong>{{ $jadwal->mapel->nama_mapel ?? '-' }}</strong><br>
            <small class="text-muted">
                {{ $jadwal->jadwal->kelas->nama_kelas ?? '-' }}
            </small>
        </div>

        <div style="width:120px;" class="text-muted text-end">
            {{ ucfirst($jadwal->jadwal->hari ?? '-') }}
        </div>

    </div>
@empty
    <div class="text-center py-5">
        <h6 class="text-muted">
            Tidak ada jadwal mengajar hari ini
        </h6>
    </div>
@endforelse

                </div>
            </div>
        </div>

        {{-- KALENDER --}}
        <div class="col-md-6 mb-4">
            <div class="card content-card">
                <div class="card-body">
                    <h5 class="fw-bold mb-4">📆 Kalender Akademik</h5>

                    <div class="calendar-grid mt-4">
                        @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $day)
                            <strong>{{ $day }}</strong>
                        @endforeach

                        @for($i=1; $i<=31; $i++)
                            <div class="calendar-day {{ $i == date('j') ? 'active-day' : '' }}">
                                {{ $i }}
                            </div>
                        @endfor
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- PENGUMUMAN --}}
    <div class="card content-card mt-2">
        <div class="card-body">
            <h5 class="fw-bold mb-4">📢 Pengumuman</h5>

            @forelse($pengumuman as $p)
                <div class="announcement-item">
                    <div class="d-flex justify-content-between align-items-start">

                        <div>
                            <h6 class="fw-bold mb-1">
                                {{ $p->title }}
                            </h6>

                            <p class="mb-1 text-muted">
                                {{ $p->message }}
                            </p>
                        </div>

                        <small class="text-secondary">
                            {{ $p->created_at->format('d M Y') }}
                        </small>

                    </div>
                </div>
            @empty
                <div class="text-center py-4">
                    <p class="text-muted mb-0">
                        Belum ada pengumuman
                    </p>
                </div>
            @endforelse

        </div>
    </div>

</div>

@endsection