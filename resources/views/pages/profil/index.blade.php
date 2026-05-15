@extends('components.main')

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="/dashboard">Dashboard</a>
    </li>
    <li class="breadcrumb-item text-sm text-dark active">
        Profil Saya
    </li>
</ol>

<h6 class="font-weight-bolder mb-0">Profil Saya</h6>
@endsection

@section('content')

<div class="container-fluid py-4">

    <div class="card shadow border-0">

        {{-- HEADER --}}
        <div class="card-header bg-primary text-white py-3">
            <h4 class="mb-0 text-white">
                <i class="fa fa-user-circle me-2"></i>
                Profil Saya
            </h4>
        </div>

        {{-- BODY --}}
        <div class="card-body">

            <div class="row g-4 align-items-start">

                {{-- FOTO --}}
                <div class="col-lg-4 text-center">

                    @if(auth()->user()->role == 'guru' && isset($myData))
                        <img
                            src="{{ $myData->foto
                                ? asset('storage/' . $myData->foto)
                                : asset('storage/default_img.png') }}"
                            class="img-fluid rounded-4 shadow"
                            style="max-height:350px; width:100%; object-fit:cover;">
                    @else
                        <img
                            src="https://ui-avatars.com/api/?name={{ auth()->user()->username }}&background=0D8ABC&color=fff&size=200"
                            class="rounded-circle shadow"
                            width="180">
                    @endif

                    <div class="mt-3">
                        <h5 class="fw-bold mb-1">
                            @if(auth()->user()->role == 'guru' && isset($myData))
                                {{ $myData->nama ?? '-' }}
                            @else
                                {{ auth()->user()->username }}
                            @endif
                        </h5>

                        <span class="badge bg-primary px-3 py-2">
                            {{ strtoupper(auth()->user()->role) }}
                        </span>
                    </div>

                </div>

                {{-- BIODATA --}}
                <div class="col-lg-8">

                    <div class="table-responsive">

                        <table class="table table-bordered align-middle">

                            <tbody>

                                @if(auth()->user()->role == 'guru' && isset($myData))

                                    <tr>
                                        <th width="35%" class="bg-light">NIP</th>
                                        <td>{{ $myData->nip ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th class="bg-light">Nama</th>
                                        <td>{{ $myData->nama ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th class="bg-light">Jenis Kelamin</th>
                                        <td class="text-capitalize">
                                            {{ $myData->jenis_kelamin ?? '-' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th class="bg-light">Tempat, Tanggal Lahir</th>
                                        <td>
                                            {{ $myData->tempat_lahir ?? '-' }},
                                            @if($myData->tanggal_lahir)
                                                {{ \Carbon\Carbon::parse($myData->tanggal_lahir)->format('d-m-Y') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>

                                    <tr>
                                        <th class="bg-light">No Telepon</th>
                                        <td>{{ $myData->no_telp ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th class="bg-light">Agama</th>
                                        <td class="text-capitalize">
                                            {{ $myData->agama ?? '-' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th class="bg-light">Alamat</th>
                                        <td>
                                            @php
                                                $alamat = $myData->alamat ? json_decode($myData->alamat) : null;
                                            @endphp

                                            @if($alamat)
                                                {{ $alamat->provinsi ?? '' }},
                                                {{ $alamat->kelurahan ?? '' }},
                                                {{ $alamat->kecamatan ?? '' }},
                                                {{ $alamat->lanjutan ?? '' }}
                                            @else
                                                {{ $myData->alamat ?? '-' }}
                                            @endif
                                        </td>
                                    </tr>

                                    <tr>
                                        <th class="bg-light">Wali Kelas</th>
                                        <td>{{ $myData->kelas->nama_kelas ?? '-' }}</td>
                                    </tr>

                                @else

                                    {{-- PROFIL ADMIN --}}
                                    <tr>
                                        <th width="35%" class="bg-light">Nama User</th>
                                        <td>{{ auth()->user()->username }}</td>
                                    </tr>

                                    <tr>
                                        <th class="bg-light">Email</th>
                                        <td>{{ auth()->user()->email ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th class="bg-light">Role</th>
                                        <td>
                                            <span class="badge bg-primary">
                                                {{ strtoupper(auth()->user()->role) }}
                                            </span>
                                        </td>
                                    </tr>

                                    <tr>
                                        <th class="bg-light">Status</th>
                                        <td>
                                            @if(auth()->user()->is_online)
                                                <span class="badge bg-success">Online</span>
                                            @else
                                                <span class="badge bg-secondary">Offline</span>
                                            @endif
                                        </td>
                                    </tr>

                                    <tr>
                                        <th class="bg-light">Last Online</th>
                                        <td>
                                            @if(auth()->user()->last_online)
                                                {{ \Carbon\Carbon::parse(auth()->user()->last_online)->translatedFormat('d F Y - H:i:s') }}
                                            @else
                                                Belum ada data login
                                            @endif
                                        </td>
                                    </tr>

                                @endif

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection