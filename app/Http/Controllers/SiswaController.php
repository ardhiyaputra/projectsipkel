<?php
namespace App\Http\Controllers;

use App\Models\ChecklistPiket;
use App\Models\JadwalPiket;
use App\Models\LaporanPiket;
use Illuminate\Http\Request;

class SiswaController extends Controller {

    const JOBS = [
        'Sapu Lantai',
        'Pel Lantai',
        'Bersihkan Kolong Meja',
        'Hapus Papan Tulis',
        'Rapihkan Bangku',
    ];

    public function dashboard() {
        $user = auth()->user();
        $hariIni = $this->hariIni();

        $jadwalku    = JadwalPiket::where('user_id', $user->id)->where('hari', $hariIni)->first();
        $sudahLapor  = LaporanPiket::where('user_id', $user->id)->whereDate('tanggal', today())->first();
        $riwayat     = LaporanPiket::where('user_id', $user->id)->with('checklists')->latest()->take(5)->get();
        $jadwalSemua = JadwalPiket::where('user_id', $user->id)->get();

        return view('siswa.dashboard', compact('jadwalku','sudahLapor','riwayat','jadwalSemua','hariIni'));
    }

    public function piketForm() {
        $user       = auth()->user();
        $hariIni    = $this->hariIni();
        $jadwal     = JadwalPiket::where('user_id', $user->id)->where('hari', $hariIni)->first();
        $sudahLapor = LaporanPiket::where('user_id', $user->id)->whereDate('tanggal', today())->first();
        $jobs       = self::JOBS;

        return view('siswa.piket', compact('jadwal','sudahLapor','jobs','hariIni'));
    }

    public function submitPiket(Request $request) {
        $request->validate([
            'foto_sebelum' => 'required|image|max:5120',
            'foto_sesudah' => 'required|image|max:5120',
            'checklist'    => 'required|array|min:4',
            'checklist.*'  => 'in:' . implode(',', self::JOBS),
            'catatan'      => 'nullable|string|max:500',
        ]);

        $user = auth()->user();

        if (LaporanPiket::where('user_id', $user->id)->whereDate('tanggal', today())->exists()) {
            return back()->with('error', 'Kamu sudah mengirim laporan piket hari ini.');
        }

        $sebelum = $request->file('foto_sebelum')->store('piket/sebelum', 'public');
        $sesudah = $request->file('foto_sesudah')->store('piket/sesudah', 'public');

        $laporan = LaporanPiket::create([
            'user_id'      => $user->id,
            'tanggal'      => today(),
            'foto_sebelum' => $sebelum,
            'foto_sesudah' => $sesudah,
            'catatan'      => $request->catatan,
            'status'       => 'submitted',
            'submitted_at' => now(),
        ]);

        foreach (self::JOBS as $job) {
            ChecklistPiket::create([
                'laporan_id' => $laporan->id,
                'nama_tugas' => $job,
                'selesai'    => in_array($job, $request->checklist),
            ]);
        }

        return redirect('/dashboard')->with('success', '✅ Laporan piket berhasil dikirim!');
    }

    public function riwayat() {
        $laporan = LaporanPiket::where('user_id', auth()->id())
            ->with('checklists')
            ->latest()
            ->paginate(10);

        return view('siswa.riwayat', compact('laporan'));
    }

    private function hariIni() {
        $days = [
            'Sunday'   => 'Minggu',
            'Monday'   => 'Senin',
            'Tuesday'  => 'Selasa',
            'Wednesday'=> 'Rabu',
            'Thursday' => 'Kamis',
            'Friday'   => 'Jumat',
            'Saturday' => 'Sabtu',
        ];
        return $days[now()->format('l')] ?? 'Senin';
    }
}