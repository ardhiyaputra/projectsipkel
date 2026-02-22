@extends('layouts.app')
@section('title','Jadwal Piket')
@section('page-title','Jadwal Piket')
@section('page-sub','Atur jadwal piket Senin – Jumat')

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card sticky-top" style="top:90px;">
            <div class="card-header fw-bold" style="font-size:14px;">
                <i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Jadwal
            </div>
            <div class="card-body">
                <form method="POST" action="/admin/jadwal">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">Hari</label>
                        <select name="hari" class="form-select" required>
                            <option value="">-- Pilih Hari --</option>
                            @foreach($hari as $h)
                                <option value="{{ $h }}" {{ old('hari')===$h ? 'selected':'' }}>{{ $h }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size:13px;">Siswa</label>
                        <select name="user_id" class="form-select" required>
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($siswa as $s)
                                <option value="{{ $s->id }}">{{ $s->no_absen ? $s->no_absen.'. ':'' }}{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold" style="border-radius:8px;">
                        <i class="bi bi-plus me-1"></i>Tambahkan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        @php $colors = ['Senin'=>'#1e40af','Selasa'=>'#7c3aed','Rabu'=>'#059669','Kamis'=>'#d97706','Jumat'=>'#dc2626']; @endphp
        @foreach($hari as $h)
        <div class="card mb-3">
            <div class="card-header d-flex align-items-center justify-content-between py-2">
                <span>
                    <span class="badge me-2" style="background:{{ $colors[$h] }};font-size:12px;padding:5px 10px;">{{ $h }}</span>
                    <span style="font-size:13px;color:#64748b;">{{ $jadwal[$h]->count() }} siswa</span>
                </span>
            </div>
            <div class="card-body p-0">
                @forelse($jadwal[$h] as $j)
                    <div class="d-flex align-items-center px-4 py-2 border-bottom">
                        <div style="width:30px;height:30px;border-radius:50%;background:{{ $colors[$h] }};display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:700;flex-shrink:0;">
                            {{ strtoupper(substr($j->user->name,0,1)) }}
                        </div>
                        <span class="ms-3" style="font-size:13px;font-weight:500;">{{ $j->user->name }}</span>
                        <span class="ms-2" style="font-size:12px;color:#94a3b8;">{{ $j->user->no_absen ? '(No. '.$j->user->no_absen.')':'' }}</span>
                        <form method="POST" action="/admin/jadwal/{{ $j->id }}" class="ms-auto">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm" style="background:#fef2f2;color:#ef4444;font-size:12px;border-radius:7px;"
                                    onclick="return confirm('Hapus jadwal ini?')">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="text-center py-3 text-muted" style="font-size:13px;">Belum ada jadwal hari {{ $h }}</div>
                @endforelse
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection