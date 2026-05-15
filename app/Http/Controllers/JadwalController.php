<?php

namespace App\Http\Controllers;

use App\Models\JadwalSiswa;
use App\Models\Akademik;
use App\Models\Detail_jadwal;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class JadwalController extends Controller
{
    public function showJadwalAdmin()
    {
        $kelas = Kelas::All();
        return view('pages.akademik.data-jadwal.jadwal', [
            'daftar_kelas'      => $kelas,
        ])->with('title', 'Data Jadwal');
    }

    public function showJadwalPremium()
{
    $daftar_kelas = Kelas::all();

    return view('pages.akademik.data-jadwal-premium.jadwal_premium', [
        'daftar_kelas' => $daftar_kelas
    ])->with('title', 'Data Kelas Premium');
}




    public function jadwalKelas(Request $request, Kelas $kelas)
{
    /*
    |--------------------------------------------------------------------------
    | Ubah status masuk / libur
    |--------------------------------------------------------------------------
    */

    if ($request->has('masuk')) {
        $jadwal = Jadwal::find($request->masuk);

        if ($jadwal) {
            $jadwal->update([
                'status' => 'masuk'
            ]);
        }
    }

    if ($request->has('libur')) {
        $jadwal = Jadwal::find($request->libur);

        if ($jadwal) {
            $jadwal->update([
                'status' => 'libur'
            ]);
        }
    }

    $hariList = ['sabtu', 'minggu'];

    $jadwals = collect();

    foreach ($hariList as $hari) {

        $jadwal = Jadwal::with([
            'detail_jadwal.mapel',
            'detail_jadwal.guru',
        ])
        ->where('id_kelas', $kelas->id)
        ->where('hari', $hari)
        ->first();

        /*
        |--------------------------------------------------------------------------
        | Jika belum ada data jadwal,
        | tetap tampilkan card kosong
        |--------------------------------------------------------------------------
        */

        if (!$jadwal) {
            $jadwal = (object) [
                'id' => null,
                'hari' => $hari,
                'status' => 'masuk',
                'catatan' => null,
                'detail_jadwal' => collect(),
            ];
        }

        $jadwals->push($jadwal);
    }

    return view('pages.akademik.data-jadwal.jadwal-kelas', [
        'kelas'   => $kelas,
        'jadwals' => $jadwals,
        'mapels'  => Mapel::all(),
        'gurus'   => Guru::all(),
        'siswas'  => $kelas->siswa,
    ])->with('title', 'Jadwal ' . $kelas->nama_kelas);
}

    public function store(Request $request)
{
    $request->validate([
        'id_kelas'     => 'required',
        'hari'         => 'required',
        'id_mapel'     => 'required',
        'id_guru'      => 'required',
        'jam_mulai'    => 'required',
        'jam_selesai'  => 'required',
    ], [
        'hari.required' => 'Hari wajib dipilih!',
        'id_mapel.required' => 'Mapel wajib dipilih!',
        'id_guru.required' => 'Guru wajib dipilih!',
    ]);

    /*
    |--------------------------------------------------------------------------
    | 1. Cek apakah hari sudah ada untuk kelas ini
    |--------------------------------------------------------------------------
    */

    $jadwal = Jadwal::where('id_kelas', $request->id_kelas)
        ->where('hari', strtolower($request->hari))
        ->first();

    /*
    |--------------------------------------------------------------------------
    | 2. Kalau belum ada → buat parent jadwal dulu
    |--------------------------------------------------------------------------
    */
    $akademik = Akademik::where('selected', 1)->first();
    if (!$akademik) {
        return redirect()->back()
            ->with('toast_error', 'Tahun akademik aktif belum dipilih!');
    }

    if (!$jadwal) {
    $jadwal = Jadwal::create([
        'id_kelas' => $request->id_kelas,
        'id_akademik' => $akademik->id,
        'hari' => strtolower($request->hari),
        'status' => 'masuk',
        'catatan' => $request->keterangan,
    ]);
} else {
    // update catatan jika sudah ada jadwalnya
    if ($request->keterangan) {
        $jadwal->update([
            'catatan' => $request->keterangan
        ]);
    }
}

    Detail_jadwal::create([
        'id_jadwal'    => $jadwal->id,
        'id_mapel'     => $request->id_mapel,
        'id_guru'      => $request->id_guru,
        'jam_mulai'    => $request->jam_mulai,
        'jam_selesai'  => $request->jam_selesai,

    ]);

    return redirect()
        ->route('jadwal.kelas', $request->id_kelas)
        ->with('success', 'Jadwal berhasil ditambahkan!');
}
    public function update(Request $request, Detail_jadwal $detail_jadwal)
    {
        $this->validate($request, [
            'jam_mulai' => [
                'required',
                'date_format:H:i',
            ],
            'jam_selesai' => [
                'required',
                'date_format:H:i',
            ],
            'id_mapel' => 'required',
            'id_guru' => 'required',
        ]);

        $toast_success_msg =  'Data berhasil diubah !';

        $jamMulai = \Carbon\Carbon::createFromFormat('H:i', $request->jam_mulai);
        $jamSelesai = \Carbon\Carbon::createFromFormat('H:i', $request->jam_selesai);

        $jadwal_api = Jadwal::find($detail_jadwal->id_jadwal);
        $jadwal_hari = $jadwal_api->hari;
        $jadwal_akademik_id = $jadwal_api->akademik->id;
        $apiGuruWithNotSameMapel = Detail_jadwal::where('id_guru', $request->guru)->where('id_jadwal', '!=', $jadwal_api->id)->whereHas('jadwal', function ($query) use ($jadwal_hari, $jadwal_akademik_id) {
            $query->where('hari', $jadwal_hari)->whereHas('akademik', function ($query) use ($jadwal_akademik_id) {
                $query->where('id', $jadwal_akademik_id);
            });
        })->get();

        if (count($apiGuruWithNotSameMapel) > 0) {
            foreach ($apiGuruWithNotSameMapel as $key => $value) {
                if ($value->id_mapel != $request->mapel) {
                    $existingJamMulai = \Carbon\Carbon::createFromFormat('H:i:s', $value['jam_mulai']);
                    $existingJamSelesai = \Carbon\Carbon::createFromFormat('H:i:s', $value['jam_selesai']);

                    if (($jamMulai >= $existingJamMulai && $jamMulai < $existingJamSelesai) ||
                        ($jamSelesai > $existingJamMulai && $jamSelesai <= $existingJamSelesai) || ($jamMulai == $existingJamMulai && $jamSelesai == $existingJamSelesai)
                    ) {
                        return redirect()->back()->with('toast_error', $value->guru->nama . ' telah mengajar mapel ' . $value->mapel->nama_mapel . ' dikelas ' . $value->jadwal->kelas->nama_kelas . ' pada waktu ' . $value->jam_mulai  . ' sampai ' . $value->jam_selesai);
                    }
                } else {
                    $request['jam_mulai'] = $value['jam_mulai'];
                    $request['jam_selesai'] = $value['jam_selesai'];
                    $toast_success_msg = 'Data berhasil diubah! kelas ini digabung dengan kelas ' . $value->jadwal->kelas->nama_kelas . ' karena memiliki guru dan mapel yang sama dan dengan waktu yang saling tumpang tindih';
                    break;
                }
            }
        }

        $apiData = Detail_jadwal::where('id_jadwal', $detail_jadwal->id_jadwal)->get();

        $selisihMenit = $jamSelesai->diffInMinutes($jamMulai);

        if ($jamSelesai->isBefore($jamMulai)) {
            return redirect()->back()->with('toast_error', "Jam mulai tidak valid");
        }
        if ($selisihMenit < 45 && $selisihMenit >= 0) {
            return redirect()->back()->with('toast_error', 'Durasi pelajaran minimal 45 menit.');
        }

        foreach ($apiData as $data) {
            if ($data['id'] != $detail_jadwal->id) {
                $existingJamMulai = \Carbon\Carbon::createFromFormat('H:i:s', $data['jam_mulai']);
                $existingJamSelesai = \Carbon\Carbon::createFromFormat('H:i:s', $data['jam_selesai']);

                if (($jamMulai >= $existingJamMulai && $jamMulai < $existingJamSelesai) ||
                    ($jamSelesai > $existingJamMulai && $jamSelesai <= $existingJamSelesai) || ($jamMulai == $existingJamMulai && $jamSelesai == $existingJamSelesai)
                ) {
                    return redirect()->back()->with('toast_error', 'Jam yang Anda masukkan tumpang tindih dengan jadwal yang sudah ada.');
                }
            }
        }

        $detail_jadwal->update([
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'id_mapel' => $request->id_mapel,
            'id_guru' => $request->id_guru,
        ]);

        $jadwal = Jadwal::find($detail_jadwal->id_jadwal);

        if ($request->keterangan) {
            $jadwal->update([
            'catatan' => $request->keterangan
            ]);
        }
        // return $jadwaldata;
        return Redirect::back()->with('toast_success', $toast_success_msg);
    }
    
    public function destroy($id)
    {
    $detail_jadwal = Detail_jadwal::find($id);

    if (!$detail_jadwal) {
        return redirect()->back()->with(
            'error',
            'Data jadwal tidak ditemukan'
        );
    }

    $detail_jadwal->delete();

    return redirect()->back()->with(
        'success',
        'Jadwal berhasil dihapus'
    );
}

    public function jadwalsiswa($id)
    {
        if ($id == 'null') {
            return back()->with('toast_warning', 'Fitur ini masih dikerjakan');
        }
        $kelasId = $id;
        // $detail_jadwal = Detail_jadwal::todaySchedule($guruId);
        $jadwal = Jadwal::with('detail_jadwal')->whereHas('akademik', function ($query) {
            $query->where('selected', 1);
        })->where('id_kelas', $kelasId)->whereHas('detail_jadwal', function ($query) {
            $query->with('mapel', 'ruang');
        })->get();

        $kelas = Kelas::find($id);
        $hari_list = array(
            'Minggu',
            'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu'
        );
        $hari_ini = strtolower($hari_list[Carbon::now()->dayOfWeek]);

        // $all_jadwal = Detail_jadwal::with('jadwal', 'mapel', 'ruang')
        //     ->whereHas('guru', function ($query) use ($guruId) {
        //         $query->where('id', $guruId);
        //     })
        //     ->whereHas('jadwal', function ($query) use ($hari_ini) {
        //         $query->where('hari', $hari_ini);
        //     })
        //     ->orderBy('jam_mulai', 'asc')
        //     ->get();

        return view('pages.akademik.data-jadwal-siswa.jadwalsiswa', [
            'jadwals'    => $jadwal,
            'kelas' => $kelas,
            'hari_ini' => $hari_ini

        ])->with('title', 'Jadwal Pelajaran');
    }


    ############   Premium Area     #############

    public function jadwalKelasPremium(Request $request, Kelas $kelas)
{

    if ($request->has('masuk')) {
        $jadwal = Jadwal::find($request->masuk);

        if ($jadwal) {
            $jadwal->update([
                'status' => 'masuk'
            ]);
        }
    }

    if ($request->has('libur')) {
        $jadwal = Jadwal::find($request->libur);

        if ($jadwal) {
            $jadwal->update([
                'status' => 'libur'
            ]);
        }
    }

    $hariList = [
        'senin',
        'selasa',
        'rabu',
        'kamis',
        'jumat',
    ];

    $jadwals = collect();

    foreach ($hariList as $hari) {

        $jadwal = Jadwal::with([
            'detail_jadwal.mapel',
            'detail_jadwal.guru',
        ])
        ->where('id_kelas', $kelas->id)
        ->where('hari', $hari)
        ->first();

        $siswaHari = JadwalSiswa::with('siswa')
            ->where('id_kelas', $kelas->id)
            ->where('hari', $hari)
            ->get();

        if (!$jadwal) {
            $jadwal = (object) [
                'id' => null,
                'hari' => $hari,
                'status' => 'masuk',
                'catatan' => null,
                'detail_jadwal' => collect(),
                'siswas' => $siswaHari,
            ];
        } else {

            $jadwal->siswas = $siswaHari;
        }

        $jadwals->push($jadwal);
    }

    return view(
        'pages.akademik.data-jadwal-premium.jadwal_kelas_premium',
        [
            'kelas'   => $kelas,
            'jadwals' => $jadwals,
            'mapels'  => Mapel::all(),
            'gurus'   => Guru::all(),
        ]
    )->with(
        'title',
        'Jadwal ' . $kelas->nama_kelas
    );
}

public function storePremium(Request $request)
{
    $request->validate([
        'id_kelas'    => 'required',
        'hari'        => 'required',
        'id_mapel'    => 'required',
        'id_guru'     => 'required',
        'jam_mulai'   => 'required',
        'jam_selesai' => 'required',
    ]);

    $jadwal = Jadwal::firstOrCreate([
        'id_kelas' => $request->id_kelas,
        'hari'     => strtolower($request->hari),
    ], [
        'status'   => 'masuk',
        'catatan'  => $request->keterangan
    ]);

    Detail_jadwal::create([
        'id_jadwal'   => $jadwal->id,
        'id_mapel'    => $request->id_mapel,
        'id_guru'     => $request->id_guru,
        'jam_mulai'   => $request->jam_mulai,
        'jam_selesai' => $request->jam_selesai,
    ]);
    return redirect()->route('jadwal.kelas.premium', $request->id_kelas)->with('success', 'Jadwal premium berhasil ditambahkan');
}

public function storeJadwalSiswa(Request $request)
{
    $request->validate([
        'id_kelas' => 'required',
        'id_siswa' => 'required',
        'hari'     => 'required',
    ]);

    JadwalSiswa::create([
        'id_kelas' => $request->id_kelas,
        'id_siswa' => $request->id_siswa,
        'hari'     => strtolower($request->hari),
    ]);

    return redirect()->back()->with(
        'success',
        'Siswa berhasil ditambahkan'
    );
}
}