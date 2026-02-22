<?php
namespace App\Http\Controllers;

use App\Models\JadwalPiket;
use App\Models\LaporanPiket;
use App\Models\User;

class AdminController extends Controller {

    public function dashboard() {
        $kelas = auth()->user()->kelas;

        $totalSiswa     = User::where('role','siswa')->where('kelas', $kelas)->count();
        $totalLaporan   = LaporanPiket::whereHas('user', fn($q) => $q->where('kelas', $kelas))->count();
        $laporanHariIni = LaporanPiket::whereDate('tanggal', today())
            ->whereHas('user', fn($q) => $q->where('kelas', $kelas))->count();
        $jadwalHariIni  = JadwalPiket::where('hari', $this->hariIni())
            ->whereHas('user', fn($q) => $q->where('kelas', $kelas))
            ->with('user')->get();
        $recentLaporan  = LaporanPiket::whereHas('user', fn($q) => $q->where('kelas', $kelas))
            ->with(['user','checklists'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalSiswa','totalLaporan','laporanHariIni','jadwalHariIni','recentLaporan'
        ));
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