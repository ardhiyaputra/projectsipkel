@extends('layouts.app')
@section('title','Kelola Siswa')
@section('page-title','Kelola Siswa')
@section('page-sub','Tambah dan kelola akun siswa kelas ' . auth()->user()->kelas)

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card sticky-top" style="top:90px;">
            <div class="card-header fw-bold" style="font-size:14px;">
                <i class="bi bi-person-plus me-2 text-primary"></i>Tambah Akun Siswa
            </div>
            <div class="card-body">
                <form method="POST" action="/admin/siswa">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Nama siswa" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">No. Absen</label>
                        <input type="text" name="no_absen" class="form-control" placeholder="01">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="email@siswa.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size:13px;">Password Awal</label>
                        <input type="text" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                        <div class="form-text" style="font-size:11px;">Bisa diganti sendiri oleh siswa nanti.</div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold" style="border-radius:8px;">
                        <i class="bi bi-plus me-1"></i>Tambah Siswa
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header fw-bold" style="font-size:14px;">
                <i class="bi bi-people me-2 text-primary"></i>Daftar Siswa
                <span class="badge bg-secondary ms-2" style="font-size:11px;">{{ $siswa->total() }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Laporan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($siswa as $s)
                            <tr>
                                <td style="font-size:13px;font-weight:600;color:#64748b;">{{ $s->no_absen ?? '-' }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,#1e40af,#3b82f6);display:flex;align-items:center;justify-content:center;color:#fff;font-size:11px;font-weight:700;flex-shrink:0;">
                                            {{ strtoupper(substr($s->name,0,1)) }}
                                        </div>
                                        <span style="font-size:13px;font-weight:500;">{{ $s->name }}</span>
                                    </div>
                                </td>
                                <td style="font-size:12px;color:#64748b;">{{ $s->email }}</td>
                                <td>
                                    <span class="badge" style="background:#eff6ff;color:#1e40af;border:1px solid #bfdbfe;font-size:11px;">
                                        {{ $s->laporan_piket_count }}x
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="/admin/siswa/{{ $s->id }}" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm"
                                                style="background:#fef2f2;color:#ef4444;font-size:12px;border-radius:7px;"
                                                onclick="return confirm('Hapus akun {{ $s->name }}? Data piketnya juga akan terhapus.')">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-people" style="font-size:36px;display:block;margin-bottom:8px;color:#cbd5e1;"></i>
                                    Belum ada siswa. Tambahkan lewat form di samping.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($siswa->hasPages())
                    <div class="p-3 border-top">{{ $siswa->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection