@extends('components.main')

@section('title-content')
    Detail Raport
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
        <li class="breadcrumb-item text-sm">
            <a class="opacity-5 text-dark" href="{{ route('rapor.index') }}">
                Data Raport
            </a>
        </li>
        <li class="breadcrumb-item text-sm text-dark active">
            Detail
        </li>
    </ol>

    <h6 class="font-weight-bolder mb-0">
        Detail Raport
    </h6>
@endsection

@section('content')
<div class="row">

    {{-- tombol kembali --}}
    <div class="col-md-6 mb-3">
        <a href="{{ route('rapor.index') }}" class="btn btn-secondary btn-sm">
            <i class="material-icons">arrow_back</i>
            Kembali
        </a>
    </div>

    <div class="col-12">
        <div class="card shadow border-0">

            {{-- HEADER --}}
            <div class="card-header bg-gradient-primary text-white">
                <h5 class="mb-0 text-white">
                    Detail Data Raport
                </h5>
            </div>

            {{-- BODY --}}
            <div class="card-body">

                {{-- DATA SISWA --}}
                <div class="mb-4">
                    <h6 class="fw-bold">Informasi Siswa</h6>

                    <table class="table table-bordered">
                        <tr>
                            <th width="220">Nama Siswa</th>
                            <td>{{ $rapor->siswa->nama ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Kelas</th>
                            <td>{{ $rapor->kelas->nama_kelas ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Angkatan</th>
                            <td>Batch {{ $rapor->siswa->angkatan ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Guru Penginput</th>
                            <td>
                                {{ $rapor->guru->nama ?? '-' }}
                            </td>
                        </tr>
                    </table>
                </div>

                {{-- DATA RAPORT --}}
                <div>
                    <h6 class="fw-bold">Nilai Raport</h6>

                    <table class="table table-bordered">

                        <tr>
                            <th width="220">Mata Pelajaran</th>
                            <td>{{ $rapor->mapel->nama_mapel ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Nilai Tugas</th>
                            <td>
                                <span class="badge bg-success fs-6">
                                    {{ $rapor->nilai_tugas }}
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <th>Nilai Sikap</th>
                            <td>
                                <span class="badge bg-info fs-6">
                                    {{ $rapor->nilai_sikap }}
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <th>Absensi</th>
                            <td>
                                <span class="badge bg-warning fs-6">
                                    {{ $rapor->nilai_absensi }}
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <th>Tahun Ajaran</th>
                            <td>{{ $rapor->tahun_ajaran }}</td>
                        </tr>

                        <tr>
                            <th>Catatan</th>
                            <td>{{ $rapor->catatan ?? '-' }}</td>
                        </tr>

                    </table>
                </div>

                {{-- BUTTON --}}
                <div class="mt-4">
                    <a href="{{ route('rapor.edit', $rapor->id) }}"
                       class="btn btn-warning btn-sm">
                        <i class="material-icons">edit</i>
                        Edit
                    </a>

                    <form action="{{ route('rapor.destroy', $rapor->id) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Yakin hapus data ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="material-icons">delete</i>
                            Hapus
                        </button>
                    </form>

                </div>

            </div>
        </div>
    </div>

</div>
@endsection