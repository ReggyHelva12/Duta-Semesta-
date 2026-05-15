@extends('components.main')

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="/administrasi/siswa">Siswa</a>
    </li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">
        Edit
    </li>
</ol>
<h6 class="font-weight-bolder mb-0">Data Siswa</h6>
@endsection

@section('script')
<script>
    function hanyaAngka(evt) {
        let charCode = (evt.which) ? evt.which : event.keyCode;

        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
            return false;
        }

        return true;
    }

    function showPreviewposter(event) {
        if (event.target.files.length > 0) {
            let src = URL.createObjectURL(event.target.files[0]);
            let preview = document.getElementById("file-preview-poster");

            preview.src = src;
            preview.style.display = "block";
        }
    }
</script>
@endsection

@section('content')

<div class="row">
    <div class="col-12">

        <div class="card my-4">

            <!-- HEADER -->
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">
                        Edit Data Murid
                    </h6>
                </div>
            </div>

            <!-- BODY -->
            <div class="card-body px-0 pb-2">

                <form action="/administrasi/siswa-update/{{ $siswa->id }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="row g-3 py-1 px-4">

                    @csrf
                    @method('PUT')

                    <!-- NIK -->
                    <div class="col-md-6">
                        <label class="form-label">NIK</label>
                        <input type="text"
                               name="nik"
                               class="form-control rounded-3"
                               required
                               onkeypress="return hanyaAngka(event)"
                               value="{{ old('nik', $siswa->nik) }}">
                    </div>

                    <!-- NAMA -->
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text"
                               name="nama"
                               class="form-control rounded-3"
                               required
                               value="{{ old('nama', $siswa->nama) }}">
                    </div>

                    <!-- TEMPAT LAHIR -->
                    <div class="col-md-4">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text"
                               name="tempat_lahir"
                               class="form-control rounded-3"
                               required
                               value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}">
                    </div>

                    <!-- TANGGAL LAHIR -->
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date"
                               name="tanggal_lahir"
                               class="form-control rounded-3"
                               required
                               value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}">
                    </div>

                    <!-- JENIS KELAMIN -->
                    <div class="col-md-4">
                        <label class="form-label">Jenis Kelamin</label>

                        <select name="jenis_kelamin"
                                class="form-control rounded-3"
                                required>
                            <option value="">-- Pilih --</option>

                            <option value="laki-laki"
                                {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'laki-laki' ? 'selected' : '' }}>
                                Laki-laki
                            </option>

                            <option value="perempuan"
                                {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'perempuan' ? 'selected' : '' }}>
                                Perempuan
                            </option>
                        </select>
                    </div>

                    <!-- AGAMA -->
                    <div class="col-md-4">
                        <label class="form-label">Agama</label>

                        <select name="agama"
                                class="form-control rounded-3"
                                required>
                            <option value="">-- Pilih Agama --</option>

                            @foreach (['islam', 'kristen', 'hindu', 'buddha', 'konghucu'] as $agama)
                                <option value="{{ $agama }}"
                                    {{ old('agama', $siswa->agama) == $agama ? 'selected' : '' }}>
                                    {{ ucfirst($agama) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- NO TELP -->
                    <div class="col-md-4">
                        <label class="form-label">No Telepon</label>
                        <input type="text"
                               name="no_telp"
                               maxlength="13"
                               class="form-control rounded-3"
                               required
                               onkeypress="return hanyaAngka(event)"
                               value="{{ old('no_telp', $siswa->no_telp) }}">
                    </div>

                    <!-- STATUS -->
                    <div class="col-md-4">
                        <label class="form-label">Status</label>

                        <select name="status"
                                class="form-control rounded-3"
                                required>

                            <option value="">-- Pilih Status --</option>

                            <option value="yatim"
                                {{ old('status', $siswa->status) == 'yatim' ? 'selected' : '' }}>
                                Yatim
                            </option>

                            <option value="dhuafa"
                                {{ old('status', $siswa->status) == 'dhuafa' ? 'selected' : '' }}>
                                Dhuafa
                            </option>
                        </select>
                    </div>

                    <!-- NAMA ORTU -->
                    <div class="col-md-6">
                        <label class="form-label">Nama Ortu</label>
                        <input type="text"
                               name="nama_ortu"
                               class="form-control rounded-3"
                               required
                               value="{{ old('nama_ortu', $siswa->nama_ortu) }}">
                    </div>

                    <!-- PEKERJAAN ORTU -->
                    <div class="col-md-6">
                        <label class="form-label">Pekerjaan Ortu</label>
                        <input type="text"
                               name="pekerjaan_ortu"
                               class="form-control rounded-3"
                               value="{{ old('pekerjaan_ortu', $siswa->pekerjaan_ortu) }}">
                    </div>

                    <!-- ANGKATAN -->
                    <div class="col-md-6">
                        <label class="form-label">Angkatan Batch</label>
                        <input type="number"
                               name="angkatan"
                               min="1"
                               class="form-control rounded-3"
                               required
                               value="{{ old('angkatan', $siswa->angkatan) }}">
                    </div>

                    <!-- KELAS -->
                    <div class="col-md-6">
                        <label class="form-label">Kelas</label>

                        <select name="kelas"
                                class="form-control rounded-3"
                                required>

                            <option value="">-- Pilih Kelas --</option>

                            @foreach ($kelas_list as $kelas)
                                <option value="{{ $kelas->id }}"
                                    {{ old('kelas', $siswa->kelas_id) == $kelas->id ? 'selected' : '' }}>
                                    {{ $kelas->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- ALAMAT -->
                    <div class="col-md-12">
                        <label class="form-label">Alamat</label>

                        <textarea name="alamat"
                                  class="form-control rounded-3"
                                  rows="4"
                                  required>{{ old('alamat', $siswa->alamat) }}</textarea>
                    </div>

                    <!-- FOTO -->
                    <div class="col-md-6">
                        <label class="form-label">Foto</label>

                        <input type="file"
                               name="foto"
                               class="form-control rounded-3"
                               accept="image/*"
                               onchange="showPreviewposter(event)">

                        @if($siswa->foto)
                            <img src="{{ asset('storage/' . $siswa->foto) }}"
                                 id="file-preview-poster"
                                 class="img-thumbnail mt-3"
                                 width="250">
                        @else
                            <img id="file-preview-poster"
                                 class="img-thumbnail mt-3"
                                 width="250"
                                 style="display:none;">
                        @endif
                    </div>

                    <!-- BUTTON -->
                    <div class="col-12 text-end mt-4">

                        <a href="/administrasi/siswa"
                           class="btn btn-secondary rounded-3">
                            ← Kembali
                        </a>

                        <button type="submit"
                                onclick="return confirm('Yakin ingin menyimpan perubahan data siswa?')"
                                class="btn btn-primary rounded-3">
                            💾 Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection