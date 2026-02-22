@extends('layouts.app')
@section('title','Dashboard')
@section('page-title','Beranda')
@section('page-sub','Selamat datang, ' . auth()->user()->name . '!')

@section('content')

@if($jadwalku)
    @if($sudahLapor)
        <div class="alert alert-success mb-4 d-flex align-items-center gap-3" style="padding:16px 20px;">
            <i class="bi bi-check-circle-fill" style="font-size:28px;color:#22c55e;flex-shrink:0;"></i>
            <div>
                <div class="fw-bold" style="font-size:14px;">Laporan piket hari ini sudah terkirim! 🎉</div>
                <div style="font-size:12px;color:#166534;">Dikirim pukul {{ $sudahLapor->submitted_at?->format('H:i') }} WIB — Terima kasih sudah piket!</div>
            </div>
        </div>
    @else
        <div class="alert alert-warning mb-4" style="padding:16px 20px;">
            <div class="d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-exclamation-triangle-fill" style="font-size:26px;color:#f59e0b;flex-shrink:0;"></i>
                    <div>
                        <div class="fw-bold" style="font-size:14px;">Kamu piket hari ini! 🧹</div>
                        <div style="font-size:12px;color:#92400e;">Jangan lupa kirim laporan setelah selesai piket ya.</div>
                    </div>
                </div>
                <a href="/piket" class="btn btn-warning fw-bold btn-sm" style="border-radius:8px;white-space:nowrap;padding:8px 14px;">
                    <i class="bi bi-clipboard-check me-1"></i>Isi Laporan
                </a>
            </div>
        </div>
    @endif
@endif

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#eff6ff,#dbeafe);">
            <div class="stat-icon" style="background:#1e40af;"><i class="bi bi-file-check text-white"></i></div>
            <div>
                <div class="stat-num" style="color:#1e40af;">
                    {{ \App\Models\LaporanPiket::where('user_id',auth()->id())->count() }}
                </div>
                <div class="stat-label">Total Laporan</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);">
            <div class="stat-icon" style="background:#16a34a;"><i class="bi bi-calendar-check text-white"></i></div>
            <div>
                <div class="stat-num" style="color:#16a34a;">{{ $jadwalSemua->count() }}</div>
                <div class="stat-label">Hari Piket/Minggu</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header fw-bold" style="font-size:14px;">
                <i class="bi bi-calendar-week me-2 text-primary"></i>Jadwal Piketku
            </div>
            <div class="card-body pb-2">
                @php
                    $hariList = ['Senin','Selasa','Rabu','Kamis','Jumat'];
                    $colors   = ['Senin'=>'#1e40af','Selasa'=>'#7c3aed','Rabu'=>'#059669','Kamis'=>'#d97706','Jumat'=>'#dc2626'];
                @endphp
                @foreach($hariList as $h)
                    @php $ada = $jadwalSemua->where('hari', $h)->first(); @endphp
                    <div class="d-flex align-items-center gap-3 py-2 border-bottom">
                        <span class="badge" style="background:{{ $colors[$h] }};font-size:11px;width:58px;text-align:center;">{{ $h }}</span>
                        @if($ada)
                            <span style="font-size:13px;color:#1e293b;font-weight:500;">
                                <i class="bi bi-broom me-1" style="color:#3b82f6;"></i>Jadwal Piket
                            </span>
                        @else
                            <span style="font-size:13px;color:#94a3b8;">Tidak ada piket</span>
                        @endif
                        @if($h === $hariIni && $ada)
                            <span class="ms-auto badge" style="background:#fef9c3;color:#854d0e;border:1px solid #fde047;font-size:10px;">Hari ini</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold" style="font-size:14px;">
                    <i class="bi bi-clock-history me-2 text-primary"></i>Laporan Terakhir
                </span>
                <a href="/riwayat" class="btn btn-sm btn-outline-primary" style="font-size:12px;">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @forelse($riwayat as $lap)
                    <div class="d-flex align-items-center px-4 py-3 border-bottom">
                        <div>
                            <div style="font-size:13px;font-weight:600;">{{ $lap->tanggal->isoFormat('D MMM YYYY') }}</div>
                            <div style="font-size:11px;color:#64748b;">{{ $lap->submitted_at?->format('H:i') }} WIB</div>
                        </div>
                        @php $done = $lap->checklists->where('selesai',true)->count(); @endphp
                        <div class="ms-auto d-flex align-items-center gap-2">
                            <span style="font-size:12px;color:#64748b;">
                                <i class="bi bi-check2-square me-1"></i>{{ $done }}/{{ $lap->checklists->count() }}
                            </span>
                            <span class="badge" style="background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;font-size:10px;">
                                <i class="bi bi-check2"></i> Terkirim
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size:36px;color:#cbd5e1;"></i>
                        <p class="mt-2 text-muted mb-2" style="font-size:13px;">Belum ada riwayat laporan</p>
                        <a href="/piket" class="btn btn-primary btn-sm">Buat Laporan Sekarang</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection