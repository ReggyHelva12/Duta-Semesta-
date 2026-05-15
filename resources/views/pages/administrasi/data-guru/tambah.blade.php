@extends('components.main')

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="{{ url('/administrasi/guru') }}">
            Pengajar
        </a>
    </li>
    <li class="breadcrumb-item text-sm text-dark active">
        Tambah
    </li>
</ol>

<h6 class="font-weight-bolder mb-0">
    Data Pengajar
</h6>
@endsection

@section('content')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">

            <div class="card my-4">

                {{-- HEADER --}}
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                        <h6 class="text-white ps-3">
                            Tambah Data Pengajar
                        </h6>
                    </div>
                </div>

                <div class="card-body px-4 pb-4">

                    {{-- ERROR --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- FORM --}}
                    <form action="{{ url('/administrasi/guru-tambah') }}"
                          method="POST"
                          enctype="multipart/form-data"
                          class="row g-3">

                        @csrf

                        {{-- IDENTITAS --}}
                        <h6 class="mt-2">Identitas Pengajar</h6>

                        <div class="col-md-6">
                            <label class="form-label">NIK</label>

                            <input type="text"
                                   name="nip"
                                   class="form-control"
                                   maxlength="16"
                                   onkeypress="return hanyaAngka(event)"
                                   value="{{ old('nip') }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>

                            <input type="text"
                                   name="nama"
                                   class="form-control"
                                   value="{{ old('nama') }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">No Telepon</label>

                            <input type="text"
                                   name="no_telp"
                                   maxlength="13"
                                   onkeypress="return hanyaAngka(event)"
                                   class="form-control"
                                   value="{{ old('no_telp') }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Agama</label>

                            <select name="agama"
                                    class="form-select"
                                    required>

                                <option value="">
                                    -- Pilih Agama --
                                </option>

                                @foreach ($agamas as $agama)
                                    <option value="{{ $agama }}"
                                        {{ old('agama') == $agama ? 'selected' : '' }}>

                                        {{ ucfirst($agama) }}

                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Tempat Lahir</label>

                            <input type="text"
                                   name="tempat_lahir"
                                   class="form-control"
                                   value="{{ old('tempat_lahir') }}"
                                   required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Tanggal Lahir</label>

                            <input type="date"
                                   name="tanggal_lahir"
                                   class="form-control"
                                   value="{{ old('tanggal_lahir') }}"
                                   required>
                        </div>

                        {{-- ALAMAT --}}
                        <h6 class="mt-3">Alamat Lengkap</h6>

                        @foreach (['provinsi', 'kelurahan', 'kecamatan'] as $alamat_detail)

                        <div class="col-md-4">

                            <label class="form-label">
                                {{ ucfirst($alamat_detail) }}
                            </label>

                            <input type="text"
                                   name="alamat[{{ $alamat_detail }}]"
                                   class="form-control"
                                   value="{{ old('alamat.' . $alamat_detail) }}"
                                   required>

                        </div>

                        @endforeach

                        <div class="col-md-6">
                            <label class="form-label">
                                Detail Alamat
                            </label>

                            <textarea name="alamat[lanjutan]"
                                      class="form-control">{{ old('alamat.lanjutan') }}</textarea>
                        </div>

                        {{-- JENIS KELAMIN --}}
                        <div class="col-md-6">

                            <label class="form-label d-block">
                                Jenis Kelamin
                            </label>

                            @foreach (['laki-laki', 'perempuan'] as $gender)

                            <div class="form-check form-check-inline">

                                <input type="radio"
                                       name="jenis_kelamin"
                                       value="{{ $gender }}"
                                       class="form-check-input"
                                       {{ old('jenis_kelamin') == $gender ? 'checked' : '' }}
                                       required>

                                <label class="form-check-label">
                                    {{ ucfirst($gender) }}
                                </label>

                            </div>

                            @endforeach

                        </div>

                        {{-- FOTO --}}
                        <div class="col-md-6">

                            <label class="form-label">
                                Foto Pengajar
                            </label>

                            <input type="file"
                                   name="foto"
                                   class="form-control"
                                   accept="image/*"
                                   onchange="showPreviewposter(event)">

                            <img src="{{ asset('assets/img/thumbnail.png') }}"
                                 id="file-preview-poster"
                                 class="img-thumbnail mt-2"
                                 width="50%">
                        </div>

                        {{-- BUTTON --}}
                        <div class="col-12 text-end mt-3">

                            <a href="{{ url('/administrasi/guru') }}"
                               class="btn btn-danger">

                                Kembali

                            </a>

                            <button type="submit"
                                    class="btn btn-primary">

                                Simpan

                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection

@section('script')

<script>

function hanyaAngka(evt)
{
    let charCode = (evt.which) ? evt.which : event.keyCode;

    if (charCode > 31 && (charCode < 48 || charCode > 57))
    {
        return false;
    }

    return true;
}

function showPreviewposter(event)
{
    if (event.target.files.length > 0)
    {
        let src = URL.createObjectURL(event.target.files[0]);

        let preview = document.getElementById("file-preview-poster");

        preview.src = src;
        preview.style.display = "block";
    }
}

</script>

@endsection