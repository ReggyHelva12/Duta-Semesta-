@extends('components.main')

@section('title-content')
    Detail Nilai Sikap
@endsection

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="{{ route('dashboard.admin') }}">
            Dashboard
        </a>
    </li>

    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="{{ route('nilaisikap.index') }}">
            Data Nilai Sikap
        </a>
    </li>

    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">
        Detail Nilai Sikap
    </li>
</ol>

<h6 class="font-weight-bolder mb-0">
    Detail Nilai Sikap Siswa
</h6>
@endsection


@section('content')
<div class="row">
    <div class="col-lg-8 col-md-10 col-12">
        <div class="card my-4">

            {{-- Header --}}
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-info shadow-info border-radius-lg pt-4 pb-3 px-3">
                    <h6 class="text-white text-capitalize mb-0">
                        Detail Nilai Sikap
                    </h6>
                </div>
            </div>

            {{-- Body --}}
            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Siswa</label>
                    <input type="text"
                           class="form-control"
                           value="{{ $nilaisikap->siswa->nama ?? '-' }}"
                           readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Guru</label>
                    <input type="text"
                           class="form-control"
                           value="{{ $nilaisikap->guru->nama ?? '-' }}"
                           readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Tahun Akademik</label>
                    <input type="text"
                           class="form-control"
                           value="{{ $nilaisikap->akademik->tahun_ajaran ?? '-' }}"
                           readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Skor Sikap</label>
                    <input type="text"
                           class="form-control"
                           value="{{ $nilaisikap->skor_sikap ?? '-' }}"
                           readonly>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('nilaisikap.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection