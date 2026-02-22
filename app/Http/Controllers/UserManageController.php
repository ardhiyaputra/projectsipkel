<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManageController extends Controller {

    public function index() {
        $kelas = auth()->user()->kelas;
        $siswa = User::where('role','siswa')
            ->where('kelas', $kelas)
            ->withCount('laporanPiket')
            ->orderBy('no_absen')
            ->paginate(20);

        return view('admin.users.index', compact('siswa'));
    }

    public function store(Request $request) {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'no_absen' => 'nullable|string|max:10',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'siswa',
            'kelas'    => auth()->user()->kelas,
            'no_absen' => $request->no_absen,
        ]);

        return back()->with('success', 'Akun siswa berhasil dibuat!');
    }

    public function destroy($id) {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }
        $user->delete();
        return back()->with('success', 'Akun siswa berhasil dihapus.');
    }
}