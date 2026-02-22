<?php
namespace App\Http\Controllers;

use App\Models\LaporanPiket;

class LaporanAdminController extends Controller {

    public function index() {
        $kelas   = auth()->user()->kelas;
        $laporan = LaporanPiket::whereHas('user', fn($q) => $q->where('kelas', $kelas))
            ->with(['user','checklists'])
            ->latest()
            ->paginate(15);

        return view('admin.laporan.index', compact('laporan'));
    }

    public function show($id) {
        $laporan = LaporanPiket::with(['user','checklists'])->findOrFail($id);
        return view('admin.laporan.show', compact('laporan'));
    }
}