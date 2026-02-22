<?php
namespace App\Http\Controllers;

use App\Models\JadwalPiket;
use App\Models\User;
use Illuminate\Http\Request;

class JadwalController extends Controller {

    public function index() {
        $kelas = auth()->user()->kelas;
        $hari  = ['Senin','Selasa','Rabu','Kamis','Jumat'];
        $jadwal = [];

        foreach ($hari as $h) {
            $jadwal[$h] = JadwalPiket::where('hari', $h)
                ->whereHas('user', fn($q) => $q->where('kelas', $kelas))
                ->with('user')->get();
        }

        $siswa = User::where('role','siswa')->where('kelas', $kelas)->orderBy('no_absen')->get();
        return view('admin.jadwal.index', compact('jadwal','siswa','hari'));
    }

    public function store(Request $request) {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'hari'    => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat',
        ]);

        $exists = JadwalPiket::where('hari', $request->hari)
            ->where('user_id', $request->user_id)->exists();

        if ($exists) {
            return back()->with('error', 'Siswa ini sudah ada di jadwal hari tersebut.');
        }

        JadwalPiket::create([
            'hari'       => $request->hari,
            'user_id'    => $request->user_id,
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', 'Jadwal piket berhasil ditambahkan!');
    }

    public function destroy($id) {
        JadwalPiket::findOrFail($id)->delete();
        return back()->with('success', 'Jadwal berhasil dihapus.');
    }
}