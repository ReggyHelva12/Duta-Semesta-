@extends('components.main')

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="{{ route('dashboard.admin') }}">
            Dashboard
        </a>
    </li>
    <li class="breadcrumb-item text-sm text-dark active">
        Absensi Pengajar
    </li>
</ol>
<h6 class="font-weight-bolder mb-0">Absensi Pengajar</h6>
@endsection

@section('content')
<div class="container-fluid py-4">

    <div class="card shadow border-0">

        {{-- HEADER --}}
        <div class="card-header bg-gradient-primary d-flex justify-content-between align-items-center py-3">
            <div>
                <h6 class="text-white mb-0">Form Absensi Pengajar</h6>
                <small class="text-white opacity-8">
                    {{ \Carbon\Carbon::parse($tanggalHariIni)->translatedFormat('l, d F Y') }}
                </small>
            </div>

            <a href="{{ route('absensi.guru.hariini') }}" class="btn btn-light btn-sm">
                LIHAT ABSEN
            </a>
        </div>

        {{-- BODY --}}
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success text-white">
                    {{ session('success') }}
                </div>
            @endif

            <div class="row">

                @foreach($gurus as $guru)
                    @php
                        $absen = $absensis->firstWhere('id_guru', $guru->id);
                    @endphp

                    <div class="col-md-4 mb-4">
                        <div class="card border shadow-sm h-100">
                            <div class="card-body">

                                {{-- NAMA GURU --}}
                                <h5 class="fw-bold text-dark mb-4">
                                    <i class="material-icons text-primary align-middle"
                                       style="font-size:20px;">
                                        person
                                    </i>
                                    {{ $guru->nama }}
                                </h5>

                                @if($absen)

                                    {{-- JIKA SUDAH ABSEN --}}
                                    <div class="alert alert-success text-center text-white mb-0">
                                        <i class="material-icons align-middle me-1 text-white">
                                            check_circle
                                        </i>

                                        <strong class="text-white">
                                            Absensi sudah dilakukan
                                        </strong>

                                        <br>

                                        <small class="text-white">
                                            Status:
                                            <strong class="text-white">
                                                {{ strtoupper($absen->status) }}
                                            </strong>
                                        </small>
                                    </div>

                                @else

                                    {{-- JIKA BELUM ABSEN --}}
                                    <form action="{{ route('absensi.guru.store') }}" method="POST">
                                        @csrf

                                        <input type="hidden" name="id_guru" value="{{ $guru->id }}">
                                        <input type="hidden" name="tanggal" value="{{ $tanggalHariIni }}">

                                        <div class="d-flex flex-wrap gap-2">

                                            <button type="submit"
                                                name="status"
                                                value="hadir"
                                                class="btn btn-success btn-sm">
                                                HADIR
                                            </button>

                                            <button type="submit"
                                                name="status"
                                                value="izin"
                                                class="btn btn-warning btn-sm text-white">
                                                IZIN
                                            </button>

                                            <button type="submit"
                                                name="status"
                                                value="sakit"
                                                class="btn btn-info btn-sm text-white">
                                                SAKIT
                                            </button>

                                            <button type="submit"
                                                name="status"
                                                value="alfa"
                                                class="btn btn-danger btn-sm">
                                                ALFA
                                            </button>

                                        </div>
                                    </form>

                                @endif

                            </div>
                        </div>
                    </div>

                @endforeach

            </div>

        </div>
    </div>

</div>
@endsection