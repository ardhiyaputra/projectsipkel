@extends('layouts.app')
@section('title','Riwayat Piket')
@section('page-title','Riwayat Piket')
@section('page-sub','Semua laporan piket yang sudah kamu kirim')

@section('content')
<div class="card">
    <div class="card-header fw-bold" style="font-size:14px;">
        <i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Laporan
        <span class="badge bg-secondary ms-2" style="font-size:11px;">{{ $laporan->total() }}</span>
    </div>
    <div class="card-body p-0">
        @forelse($laporan as $lap)
        <div class="px-4 py-3 border-bottom d-flex align-items-center gap-3 flex-wrap">
            <div style="width:42px;height:42px;border-radius:10px;background:linear-gradient(135deg,#eff6ff,#dbeafe);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-calendar-check" style="color:#1e40af;font-size:18px;"></i>
            </div>
            <div style="min-width:140px;">
                <div class="fw-semibold" style="font-size:13.5px;">{{ $lap->tanggal->isoFormat('dddd, D MMMM YYYY') }}</div>
                <div style="font-size:11px;color:#64748b;">Dikirim pukul {{ $lap->submitted_at?->format('H:i') }} WIB</div>
            </div>
            <div class="ms-auto d-flex align-items-center gap-3 flex-wrap">
                @php $done = $lap->checklists->where('selesai',true)->count(); $total = $lap->checklists->count(); @endphp
                <div class="text-center">
                    <div style="font-size:16px;font-weight:800;color:#1e40af;">{{ $done }}/{{ $total }}</div>
                    <div style="font-size:10px;color:#94a3b8;">Checklist</div>
                </div>
                <div class="d-flex gap-2">
                    <img src="{{ asset('storage/'.$lap->foto_sebelum) }}"
                         style="width:42px;height:42px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;" alt="Before">
                    <img src="{{ asset('storage/'.$lap->foto_sesudah) }}"
                         style="width:42px;height:42px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;" alt="After">
                </div>
                <span class="badge" style="background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;font-size:11px;">
                    <i class="bi bi-check2-circle me-1"></i>Terkirim
                </span>
            </div>
        </div>
        @empty
        <div class="text-center py-5">
            <i class="bi bi-inbox" style="font-size:48px;color:#cbd5e1;display:block;"></i>
            <p class="mt-3 text-muted">Kamu belum pernah mengirim laporan piket.</p>
            <a href="/piket" class="btn btn-primary btn-sm fw-semibold">Buat Laporan Sekarang</a>
        </div>
        @endforelse
    </div>
    @if($laporan->hasPages())
        <div class="card-footer bg-white border-top">{{ $laporan->links() }}</div>
    @endif
</div>
@endsection