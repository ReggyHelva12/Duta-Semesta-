<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Raport PDF</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        .text-center {
            text-align: center;
        }

        .header {
            text-align: center;
        }

        .header img {
            display: block;
            margin: 0 auto;
        }

        .header h2 {
            margin: 0;
            margin-top: -50px;
            font-size: 18px;
        }

        .header p {
            margin: 3px 0;
            line-height: 1.4;
        }

        .line {
            border-bottom: 2px solid #2c5aa0;
            margin: 10px 0;
        }

        .address-line {
            border-top: 2px solid #2c5aa0;
            width: 60%;
            margin: 5px auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 8px;
            text-align: center;
        }

        .no-border td {
            border: none;
            text-align: left;
            padding: 4px;
        }

        .ttd td {
            text-align: center;
            border: none;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <div class="header">
        <img src="{{ public_path('images/LOGO DUTA1.png') }}" width="200">

        <h2>YAYASAN DUTA PELITA BANGSA</h2>

        <div class="address-line"></div>

        <p>
            Perumahan Aneka Elok, Cakung, No.4 <br>
            Blok A13, RT.15/RW.9, Penggilingan <br>
            Jakarta Timur, 13940
        </p>
    </div>

    <div class="line"></div>

    <h3 class="text-center">LAPORAN HASIL BELAJAR SISWA</h3>

    {{-- DATA SISWA --}}
    <table class="no-border">
        <tr>
            <td width="180">NIK</td>
            <td>: {{ $rapor->siswa->nik ?? '-' }}</td>
        </tr>

        <tr>
            <td>Nama Siswa</td>
            <td>: {{ $rapor->siswa->nama ?? '-' }}</td>
        </tr>

        <tr>
            <td>Kelas</td>
            <td>: {{ $rapor->kelas->nama_kelas ?? '-' }}</td>
        </tr>

        <tr>
            <td>Angkatan</td>
            <td>: Batch {{ $rapor->siswa->angkatan ?? '-' }}</td>
        </tr>

        <tr>
            <td>Tahun Ajaran</td>
            <td>: {{ $rapor->tahun_ajaran ?? '-' }}</td>
        </tr>

        <tr>
            <td>Pengajar</td>
            <td>: {{ $rapor->guru->nama ?? '-' }}</td>
        </tr>
    
    </table>

    {{-- NILAI --}}
<table>
    <thead>
        <tr>
            <th width="50">No.</th>
            <th>Penilaian</th>
            <th width="180">Hasil</th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td>1</td>
            <td>Absen</td>
            <td>{{ $rapor->nilai_absensi ?? '-' }}</td>
        </tr>

        <tr>
            <td>2</td>
            <td>Nilai Tugas</td>
            <td>{{ $rapor->nilai_tugas ?? '-' }}</td>
        </tr>

        <tr>
            <td>3</td>
            <td>Nilai Sikap</td>
            <td>{{ $rapor->nilai_sikap ?? '-' }}</td>
        </tr>

        {{-- PERINGKAT --}}
        <tr>
            <td colspan="3" style="text-align:center; font-weight:bold; font-size:16px; padding:12px;">
                Peringkat : {{ $peringkat }} DARI {{ \App\Models\Siswa::where('kelas_id', $rapor->id_kelas)->count() }}
            </td>
        </tr>
    </tbody>
</table>

    {{-- CATATAN --}}
    <br>
    <p>
        <strong>Catatan Wali Kelas:</strong>
        {{ $rapor->catatan ?? '-' }}
    </p>

    {{-- TTD --}}
    <br><br>

    <table class="ttd">
        <tr>
            <td>Orang Tua / Wali</td>
            <td>Jakarta, {{ date('d-m-Y') }}</td>
        </tr>

        <tr>
            <td style="height: 80px;"></td>
            <td>Pengajar</td>
        </tr>

        <tr>
            <td>(............................)</td>
            <td>
                ({{ $rapor->guru->nama ?? '............................' }})
            </td>
        </tr>
    </table>

</body>
</html>