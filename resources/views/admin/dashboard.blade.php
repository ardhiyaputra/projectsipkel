@extends('layouts.app')
@section('title','Dashboard Admin')
@section('page-title','Dashboard')
@section('page-sub','Selamat datang, ' . auth()->user()->name . ' 👋')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#eff6ff,#dbeafe);">
            <div class="stat-icon" style="background:#1e40af;"><i class="bi bi-people text-white"></i></div>
            <div>
                <div class="stat-num" style="color:#1e40af;">{{ $totalSiswa }}</div>
                <div class="stat-label">Total Siswa Kelas</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);">
            <div class="stat-icon" style="background:#16a34a;"><i class="bi bi-file-check text-white"></i></div>
            <div>
                <div class="stat-num" style="color:#16a34a;">{{ $laporanHariIni }}</div>
                <div class="stat-label">Laporan Hari Ini</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#fff7ed,#fed7aa);">
            <div class="stat-icon" style="background:#ea580c;"><i class="bi bi-folder2 text-white"></i></div>
            <div>
                <div class="stat-num" style="color:#ea580c;">{{ $totalLaporan }}</div>
                <div class="stat-label">Total Laporan</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold" style="font-size:14px;color:#1e293b;">
                    <i class="bi bi-calendar-check me-2 text-primary"></i>Piket Hari Ini
                </span>
                <span class="badge bg-primary rounded-pill" style="font-size:11px;">{{ now()->isoFormat('dddd') }}</span>
            </div>
            <div class="card-body">
                @forelse($jadwalHariIni as $j)
                    @php $sudahLapor = \App\Models\LaporanPiket::where('user_id',$j->user_id)->whereDate('tanggal',today())->exists(); @endphp
                    <div class="d-flex align-items-center gap-3 p-2 rounded-3 mb-2" style="background:#f8fafc;">
                        <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#1e40af,#3b82f6);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:13px;flex-shrink:0;">
                            {{ strtoupper(substr($j->user->name,0,1)) }}
                        </div>
                        <div style="min-width:0;">
                            <div style="font-size:13px;font-weight:600;color:#1e293b;">{{ $j->user->name }}</div>
                            <div style="font-size:11px;color:#64748b;">No. {{ $j->user->no_absen ?? '-' }}</div>
                        </div>
                        @if($sudahLapor)
                            <span class="ms-auto badge" style="background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;font-size:10px;white-space:nowrap;">
                                <i class="bi bi-check2"></i> Sudah Lapor
                            </span>
                        @else
                            <span class="ms-auto badge" style="background:#fef2f2;color:#991b1b;border:1px solid #fecaca;font-size:10px;white-space:nowrap;">
                                <i class="bi bi-clock"></i> Belum
                            </span>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-calendar-x" style="font-size:34px;color:#cbd5e1;"></i>
                        <p class="mt-2 text-muted mb-2" style="font-size:13px;">Tidak ada jadwal hari ini</p>
                        <a href="/admin/jadwal" class="btn btn-sm btn-primary">Atur Jadwal</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold" style="font-size:14px;color:#1e293b;">
                    <i class="bi bi-clock-history me-2 text-primary"></i>Laporan Terbaru
                </span>
                <a href="/admin/laporan" class="btn btn-sm btn-outline-primary" style="font-size:12px;">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @forelse($recentLaporan as $lap)
                    <div class="d-flex align-items-center gap-3 px-4 py-3 border-bottom">
                        <div style="min-width:0;flex:1;">
                            <div style="font-size:13px;font-weight:600;color:#1e293b;">{{ $lap->user->name }}</div>
                            <div style="font-size:11px;color:#64748b;">{{ $lap->tanggal->isoFormat('D MMM YYYY') }}</div>
                        </div>
                        @php $done = $lap->checklists->where('selesai',true)->count(); @endphp
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress" style="height:5px;border-radius:3px;width:56px;">
                                <div class="progress-bar bg-success" style="width:{{ $lap->checklists->count() > 0 ? ($done/$lap->checklists->count())*100 : 0 }}%"></div>
                            </div>
                            <span style="font-size:11px;color:#64748b;">{{ $done }}/{{ $lap->checklists->count() }}</span>
                        </div>
                        <a href="/admin/laporan/{{ $lap->id }}" class="btn btn-sm" style="background:#eff6ff;color:#1e40af;font-size:12px;border-radius:7px;white-space:nowrap;">Detail</a>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size:36px;color:#cbd5e1;"></i>
                        <p class="mt-2 text-muted" style="font-size:13px;">Belum ada laporan masuk</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection