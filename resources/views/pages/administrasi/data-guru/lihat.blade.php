@extends('components.main')

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="/dashboard">Dashboard</a>
    </li>
    <li class="breadcrumb-item text-sm text-dark active">Pengajar</li>
</ol>
<h6 class="font-weight-bolder mb-0">Lihat Data</h6>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">

            <div class="card-header bg-gradient-primary text-white">
                <h6 class="mb-0">Data Pengajar</h6>
            </div>

            <div class="card-body">
                <div class="table-responsive">

                    <table class="table text-center">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>No Telepon</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                        @foreach ($guru as $g)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $g->nip }}</td>
                                <td>{{ $g->nama }}</td>
                                <td>{{ $g->no_telp }}</td>
                                <td>
                                    <button 
                                        class="btn btn-info btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailModal{{ $g->id }}">
                                        Detail
                                    </button>
                                </td>
                            </tr>

                            {{-- MODAL --}}
                            <div class="modal fade" id="detailModal{{ $g->id }}">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content ">

                                        <div class="card-header bg-gradient-primary" style="color: white !important;">
                                            <h6 class="mb-0" style="color: white !important;">
                                                Data Pengajar
                                            </h6>
                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="row">

                                                {{-- FOTO --}}
                                                <div class="col-md-4">
                                                    <img 
                                                        src="{{ $g->foto ? asset('storage/' . $g->foto) : asset('assets/img/thumbnail.png') }}"
                                                        class="img-fluid rounded">
                                                </div>

                                                {{-- DATA --}}
                                                <div class="col-md-8">

                                                    @php
                                                        $alamat = json_decode($g->alamat, true);
                                                    @endphp

                                                    <ul class="list-group">

                                                        <li class="list-group-item">
                                                            <b>NIK:</b> {{ $g->nip }}
                                                        </li>

                                                        <li class="list-group-item">
                                                            <b>Nama:</b> {{ $g->nama }}
                                                        </li>

                                                        <li class="list-group-item">
                                                            <b>Jenis Kelamin:</b> {{ $g->jenis_kelamin }}
                                                        </li>

                                                        <li class="list-group-item">
                                                            <b>TTL:</b> 
                                                            {{ $g->tempat_lahir }},
                                                            {{ \Carbon\Carbon::parse($g->tanggal_lahir)->format('d/m/Y') }}
                                                        </li>

                                                        <li class="list-group-item">
                                                            <b>No Telepon:</b> {{ $g->no_telp }}
                                                        </li>

                                                        <li class="list-group-item">
                                                            <b>Agama:</b> {{ $g->agama }}
                                                        </li>

                                                        <li class="list-group-item">
                                                            <b>Status:</b> {{ $g->status }}
                                                        </li>

                                                        <li class="list-group-item">
                                                            <b>Alamat:</b><br>
                                                            Provinsi: {{ $alamat['provinsi'] ?? '-' }} <br>
                                                            Kelurahan: {{ $alamat['kelurahan'] ?? '-' }} <br>
                                                            Kecamatan: {{ $alamat['kecamatan'] ?? '-' }} <br>
                                                            Detail: {{ $alamat['lanjutan'] ?? '-' }}
                                                        </li>

                                                    </ul>

                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">
                                                Tutup
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        @endforeach
                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection