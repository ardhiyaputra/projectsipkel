@extends('layouts.app')
@section('title','Laporan Piket')
@section('page-title','Laporan Piket')
@section('page-sub','Pantau semua laporan piket siswa')

@section('content')
<div class="card">
    <div class="card-header fw-bold" style="font-size:14px;">
        <i class="bi bi-file-earmark-text me-2 text-primary"></i>Semua Laporan
        <span class="badge bg-secondary ms-2" style="font-size:11px;">{{ $laporan->total() }}</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Tanggal</th>
                        <th>Checklist</th>
                        <th>Foto</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan as $lap)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,#1e40af,#3b82f6);display:flex;align-items:center;justify-content:center;color:#fff;font-size:11px;font-weight:700;flex-shrink:0;">
                                    {{ strtoupper(substr($lap->user->name,0,1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold" style="font-size:13px;">{{ $lap->user->name }}</div>
                                    <div class="text-muted" style="font-size:11px;">No. {{ $lap->user->no_absen ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:13px;">{{ $lap->tanggal->isoFormat('D MMM YY') }}</td>
                        <td>
                            @php $done = $lap->checklists->where('selesai',true)->count(); $total = $lap->checklists->count(); @endphp
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress" style="height:6px;border-radius:3px;width:50px;">
                                    <div class="progress-bar bg-success" style="width:{{ $total > 0 ? ($done/$total)*100 : 0 }}%"></div>
                                </div>
                                <span style="font-size:12px;color:#64748b;">{{ $done }}/{{ $total }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge" style="background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;font-size:11px;">
                                <i class="bi bi-images me-1"></i>2 Foto
                            </span>
                        </td>
                        <td>
                            <span class="badge" style="background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;font-size:11px;">
                                <i class="bi bi-check2-circle me-1"></i>Terkirim
                            </span>
                        </td>
                        <td>
                            <a href="/admin/laporan/{{ $lap->id }}" class="btn btn-sm"
                               style="background:#eff6ff;color:#1e40af;font-size:12px;border-radius:7px;">
                                <i class="bi bi-eye me-1"></i>Lihat
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox" style="font-size:36px;display:block;margin-bottom:8px;color:#cbd5e1;"></i>
                            Belum ada laporan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($laporan->hasPages())
            <div class="p-3 border-top">{{ $laporan->links() }}</div>
        @endif
    </div>
</div>
@endsection