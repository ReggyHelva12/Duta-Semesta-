@extends('components.main')

@section('title-content')
    Data Raport
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
        <li class="breadcrumb-item text-sm">
            <a class="opacity-5 text-dark" href="/admin/dashboard">Dashboard</a>
        </li>
        <li class="breadcrumb-item text-sm">
            <a class="opacity-5 text-dark" href="/dashboard">Kelola Murid</a>
        </li>
    </ol>
    <h6 class="font-weight-bolder mb-0">
        Rapot Pembelajaran
    </h6>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">

            <!-- HEADER -->
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">
                        Data Siswa Kelas ({{ $kelas->nama_kelas ?? '-' }})
                    </h6>
                </div>
            </div>

            <!-- BODY -->
            <div class="card-body px-0 pb-2">
                <div class="table-responsive pb-2 px-3">

                    <table id="example" class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">No</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">NIK</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Nama</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($siswa as $s)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td class="text-center">{{ $s->nik ?? '-' }}</td>
                                    <td class="text-center">{{ $s->nama ?? '-' }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('rapor.input', $s->id) }}"
                                           class="btn btn-success btn-sm">
                                            Input Raport
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>

                    {{-- 🔥 PESAN JIKA KOSONG --}}
                    @if($siswa->count() == 0)
                        <div class="text-center text-muted mt-3">
                            Data siswa belum tersedia
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</div>
@endsection


@push('js')
<script>
    $(document).ready(function () {
        $('#example').DataTable({
            "paging": true,
            "searching": true,
            "info": true,
            "ordering": true
        });
    });
</script>
@endpush