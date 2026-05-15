@extends('components.main')

@section('title-content')
    Detail Nilai
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">

        {{-- Dashboard --}}
        <li class="breadcrumb-item text-sm">
            <a class="opacity-5 text-dark" href="/dashboard">
                Dashboard
            </a>
        </li>

        {{-- Data Nilai --}}
        <li class="breadcrumb-item text-sm">
            <a class="opacity-5 text-dark"
               href="{{ url('/data-nilai/' . auth()->user()->id) }}">
                Data Nilai
            </a>
        </li>

        {{-- Active --}}
        <li class="breadcrumb-item text-sm text-dark active" aria-current="page">
            Detail Nilai
        </li>

    </ol>

    <h6 class="font-weight-bolder mb-0">
        Detail Nilai Tugas
    </h6>
@endsection


@section('content')
<div class="row">
    <div class="col-lg-8 col-md-10 col-12">

        <div class="card my-4">

            {{-- Header --}}
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2 bg-transparent">
                <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                    <h6 class="text-white text-capitalize ps-3">
                        Detail Nilai Siswa
                    </h6>
                </div>
            </div>

            {{-- Body --}}
            <div class="card-body">

                <ul class="list-group">

                    {{-- Nama Siswa --}}
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-md-5">
                                <span class="fw-bold">Nama Siswa</span>
                            </div>

                            <div class="col-md-1 text-center">:</div>

                            <div class="col-md-6">
                                {{ $nilai->siswa->nama ?? '-' }}
                            </div>
                        </div>
                    </li>

                    {{-- Nama Guru --}}
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-md-5">
                                <span class="fw-bold">Nama Guru</span>
                            </div>

                            <div class="col-md-1 text-center">:</div>

                            <div class="col-md-6">
                                {{ $nilai->guru->nama ?? '-' }}
                            </div>
                        </div>
                    </li>

                    {{-- Akademik --}}
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-md-5">
                                <span class="fw-bold">Tahun Akademik</span>
                            </div>

                            <div class="col-md-1 text-center">:</div>

                            <div class="col-md-6">
                                {{ $nilai->akademik->tahun_ajaran ?? '-' }}
                            </div>
                        </div>
                    </li>

                    {{-- Mata Pelajaran --}}
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-md-5">
                                <span class="fw-bold">Mata Pelajaran</span>
                            </div>

                            <div class="col-md-1 text-center">:</div>

                            <div class="col-md-6">
                                {{ $nilai->nama_mapel ?? '-' }}
                            </div>
                        </div>
                    </li>

                    {{-- Skor Tugas --}}
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-md-5">
                                <span class="fw-bold">Skor Tugas</span>
                            </div>

                            <div class="col-md-1 text-center">:</div>

                            <div class="col-md-6">
                                {{ $nilai->skor_tugas ?? '0' }}
                            </div>
                        </div>
                    </li>

                    {{-- Tanggal Input --}}
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-md-5">
                                <span class="fw-bold">Tanggal Input</span>
                            </div>

                            <div class="col-md-1 text-center">:</div>

                            <div class="col-md-6">
                                {{ $nilai->tgl_input ?? '-' }}
                            </div>
                        </div>
                    </li>

                </ul>

                {{-- Button --}}
                <div class="mt-4 text-end">
    <a href="{{ route('data.nilai.index') }}"
       class="btn btn-secondary">

        <i class="fa fa-arrow-left"></i>
        Kembali
    </a>
</div>

            </div>
        </div>

    </div>
</div>
@endsection