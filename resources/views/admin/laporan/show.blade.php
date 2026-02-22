@extends('layouts.app')
@section('title','Detail Laporan')
@section('page-title','Detail Laporan Piket')
@section('page-sub', $laporan->user->name . ' — ' . $laporan->tanggal->isoFormat('D MMMM YYYY'))

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header fw-bold" style="font-size:14px;">
                <i class="bi bi-person me-2 text-primary"></i>Info Siswa
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div style="width:50px;height:50px;border-radius:50%;background:linear-gradient(135deg,#1e40af,#3b82f6);display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px;font-weight:800;flex-shrink:0;">
                        {{ strtoupper(substr($laporan->user->name,0,1)) }}
                    </div>
                    <div>
                        <div class="fw-bold" style="font-size:15px;">{{ $laporan->user->name }}</div>
                        <div class="text-muted" style="font-size:12px;">{{ $laporan->user->kelas }} · No. {{ $laporan->user->no_absen ?? '-' }}</div>
                    </div>
                </div>
                <table style="font-size:13px;width:100%;">
                    <tr>
                        <td class="text-muted pb-1" style="width:90px;">Tanggal</td>
                        <td class="fw-semibold pb-1">{{ $laporan->tanggal->isoFormat('D MMMM YYYY') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Dikirim</td>
                        <td class="fw-semibold">{{ $laporan->submitted_at ? $laporan->submitted_at->format('H:i').' WIB' : '-' }}</td>
                    </tr>
                </table>
                @if($laporan->catatan)
                    <div class="mt-3 p-2 rounded-3" style="background:#f8fafc;font-size:12px;color:#64748b;border-left:3px solid #3b82f6;">
                        <i class="bi bi-chat-text me-1"></i>{{ $laporan->catatan }}
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header fw-bold" style="font-size:14px;">
                <i class="bi bi-check2-all me-2 text-primary"></i>Checklist Tugas
            </div>
            <div class="card-body pb-2">
                @foreach($laporan->checklists as $c)
                    <div class="d-flex align-items-center gap-2 py-2 border-bottom">
                        @if($c->selesai)
                            <i class="bi bi-check-circle-fill" style="color:#22c55e;font-size:16px;flex-shrink:0;"></i>
                            <span style="font-size:13px;font-weight:500;color:#1e293b;">{{ $c->nama_tugas }}</span>
                        @else
                            <i class="bi bi-x-circle-fill" style="color:#ef4444;font-size:16px;flex-shrink:0;"></i>
                            <span style="font-size:13px;color:#94a3b8;text-decoration:line-through;">{{ $c->nama_tugas }}</span>
                        @endif
                    </div>
                @endforeach
                @php $done = $laporan->checklists->where('selesai',true)->count(); $total = $laporan->checklists->count(); @endphp
                <div class="mt-3 p-2 rounded-3 text-center" style="background:{{ $done >= 4 ? '#f0fdf4':'#fef2f2' }};">
                    <span style="font-size:14px;font-weight:700;color:{{ $done >= 4 ? '#16a34a':'#dc2626' }};">{{ $done }}/{{ $total }} Tugas Selesai</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header fw-bold" style="font-size:14px;">
                <i class="bi bi-images me-2 text-primary"></i>Foto Dokumentasi
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-center mb-2">
                            <span class="badge" style="background:#fff7ed;color:#ea580c;border:1px solid #fed7aa;font-size:12px;">
                                <i class="bi bi-camera me-1"></i>Sebelum Piket
                            </span>
                        </div>
                        <img src="{{ asset('storage/'.$laporan->foto_sebelum) }}"
                             class="img-fluid rounded-3 shadow-sm"
                             style="width:100%;max-height:280px;object-fit:cover;" alt="Sebelum">
                    </div>
                    <div class="col-6">
                        <div class="text-center mb-2">
                            <span class="badge" style="background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;font-size:12px;">
                                <i class="bi bi-camera-fill me-1"></i>Sesudah Piket
                            </span>
                        </div>
                        <img src="{{ asset('storage/'.$laporan->foto_sesudah) }}"
                             class="img-fluid rounded-3 shadow-sm"
                             style="width:100%;max-height:280px;object-fit:cover;" alt="Sesudah">
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-3">
            <a href="/admin/laporan" class="btn fw-semibold" style="background:#f1f5f9;color:#374151;border-radius:8px;">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>
</div>
@endsection