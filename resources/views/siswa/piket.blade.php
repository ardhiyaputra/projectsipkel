@extends('layouts.app')
@section('title','Form Piket')
@section('page-title','Form Laporan Piket')
@section('page-sub','Upload foto dan centang checklist tugas piketmu')

@section('content')

@if($sudahLapor)
    <div class="card" style="border-radius:16px;overflow:hidden;max-width:500px;margin:0 auto;">
        <div class="card-body text-center py-5">
            <div style="width:76px;height:76px;border-radius:50%;background:linear-gradient(135deg,#22c55e,#16a34a);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <i class="bi bi-check2-all" style="font-size:34px;color:#fff;"></i>
            </div>
            <h4 class="fw-bold" style="color:#1e293b;">Laporan Sudah Dikirim! 🎉</h4>
            <p class="text-muted" style="font-size:14px;">Kamu sudah mengirim laporan hari ini pukul <strong>{{ $sudahLapor->submitted_at?->format('H:i') }} WIB</strong>.</p>
            <a href="/dashboard" class="btn btn-primary fw-bold" style="border-radius:8px;">
                <i class="bi bi-house me-2"></i>Kembali ke Beranda
            </a>
        </div>
    </div>

@elseif(!$jadwal)
    <div class="card" style="border-radius:16px;max-width:500px;margin:0 auto;">
        <div class="card-body text-center py-5">
            <i class="bi bi-calendar-x" style="font-size:48px;color:#cbd5e1;"></i>
            <h5 class="mt-3 fw-bold" style="color:#64748b;">Tidak ada jadwal piket hari ini</h5>
            <p class="text-muted" style="font-size:13px;">Kamu tidak terjadwal piket hari {{ $hariIni }}. Istirahat dulu! 😊</p>
        </div>
    </div>

@else

    {{-- PROGRESS BAR --}}
    <div class="card mb-4" style="border:2px solid #e2e8f0;">
        <div class="card-body py-3 px-4">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:13px;font-weight:600;color:#1e293b;">Progress Pengisian</span>
                <span id="progressText" style="font-size:13px;font-weight:800;color:#3b82f6;">0%</span>
            </div>
            <div class="progress mb-2" style="height:8px;border-radius:4px;">
                <div class="progress-bar" id="progressBar" style="width:0%;background:linear-gradient(90deg,#1e40af,#3b82f6);transition:width .3s;"></div>
            </div>
            <div class="d-flex gap-3 flex-wrap" style="font-size:11px;">
                <span id="statusFotoSebelum" style="color:#94a3b8;"><i class="bi bi-circle me-1"></i>Foto Sebelum</span>
                <span id="statusFotoSesudah" style="color:#94a3b8;"><i class="bi bi-circle me-1"></i>Foto Sesudah</span>
                <span id="statusChecklist"   style="color:#94a3b8;"><i class="bi bi-circle me-1"></i>Checklist (min. 4)</span>
            </div>
        </div>
    </div>

    <form method="POST" action="/piket" enctype="multipart/form-data" id="piketForm">
        @csrf
        <div class="row g-3">

            {{-- FOTO SEBELUM --}}
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header fw-bold" style="font-size:14px;">
                        <i class="bi bi-camera me-2" style="color:#ea580c;"></i>Foto Sebelum Piket <span class="text-danger">*</span>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="upload-zone" id="zoneSebelum" onclick="document.getElementById('foto_sebelum').click()">
                            <i class="bi bi-cloud-upload upload-icon" id="iconSebelum"></i>
                            <div id="labelSebelum" style="font-size:13px;color:#64748b;font-weight:500;">
                                Klik untuk upload<br>
                                <span style="font-size:11px;color:#94a3b8;">JPG/PNG/WEBP · maks. 5MB</span>
                            </div>
                            <img id="previewSebelum" class="preview-img" alt="Preview">
                        </div>
                        <input type="file" name="foto_sebelum" id="foto_sebelum" accept="image/*" class="d-none" required>
                        <div class="text-center mt-2" style="font-size:11px;color:#94a3b8;">📸 Kondisi kelas <strong>sebelum</strong> dibersihkan</div>
                    </div>
                </div>
            </div>

            {{-- FOTO SESUDAH --}}
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header fw-bold" style="font-size:14px;">
                        <i class="bi bi-camera-fill me-2" style="color:#16a34a;"></i>Foto Sesudah Piket <span class="text-danger">*</span>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="upload-zone" id="zoneSesudah" onclick="document.getElementById('foto_sesudah').click()">
                            <i class="bi bi-cloud-upload upload-icon" id="iconSesudah"></i>
                            <div id="labelSesudah" style="font-size:13px;color:#64748b;font-weight:500;">
                                Klik untuk upload<br>
                                <span style="font-size:11px;color:#94a3b8;">JPG/PNG/WEBP · maks. 5MB</span>
                            </div>
                            <img id="previewSesudah" class="preview-img" alt="Preview">
                        </div>
                        <input type="file" name="foto_sesudah" id="foto_sesudah" accept="image/*" class="d-none" required>
                        <div class="text-center mt-2" style="font-size:11px;color:#94a3b8;">✨ Kondisi kelas <strong>sesudah</strong> dibersihkan</div>
                    </div>
                </div>
            </div>

            {{-- CHECKLIST --}}
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span class="fw-bold" style="font-size:14px;">
                            <i class="bi bi-list-check me-2 text-primary"></i>Checklist Tugas Piket
                        </span>
                        <span id="checkCount" style="font-size:13px;font-weight:700;color:#3b82f6;">0/5 dicentang</span>
                    </div>
                    <div class="card-body">
                        @php $icons = ['bi-brush','bi-droplet-fill','bi-box','bi-eraser-fill','bi-layout-text-window-reverse']; @endphp
                        <div class="row g-2">
                            @foreach($jobs as $job)
                            <div class="col-md-6 col-12">
                                <label class="checklist-item" for="job_{{ $loop->index }}">
                                    <input type="checkbox" name="checklist[]" value="{{ $job }}"
                                           id="job_{{ $loop->index }}" onchange="updateProgress()">
                                    <div>
                                        <i class="bi {{ $icons[$loop->index] ?? 'bi-check2' }} me-2" style="color:#3b82f6;"></i>
                                        <span style="font-size:13.5px;font-weight:500;color:#1e293b;">{{ $job }}</span>
                                    </div>
                                </label>
                            </div>
                            @endforeach
                        </div>
                        <div class="mt-3 p-3 rounded-3" style="background:#f8fafc;font-size:12px;color:#64748b;border-left:3px solid #3b82f6;">
                            <i class="bi bi-info-circle me-1"></i>
                            Minimal <strong>4 dari 5 tugas</strong> harus dicentang untuk bisa mengirim laporan.
                        </div>
                    </div>
                </div>
            </div>

            {{-- CATATAN --}}
            <div class="col-12">
                <div class="card">
                    <div class="card-header fw-bold" style="font-size:14px;">
                        <i class="bi bi-chat-text me-2 text-primary"></i>Catatan Tambahan
                        <span class="fw-normal text-muted" style="font-size:12px;">(opsional)</span>
                    </div>
                    <div class="card-body">
                        <textarea name="catatan" class="form-control" rows="3"
                                  placeholder="Contoh: Lantai sangat kotor, ada bangku rusak, dll."
                                  style="border-radius:8px;font-size:14px;"></textarea>
                    </div>
                </div>
            </div>

            {{-- SUBMIT --}}
            <div class="col-12">
                <div class="card" id="submitCard" style="border:2px solid #e2e8f0;transition:border-color .3s;">
                    <div class="card-body d-flex align-items-center justify-content-between gap-3 flex-wrap">
                        <div id="submitStatus" style="font-size:13px;color:#ef4444;">
                            <i class="bi bi-lock me-1"></i> Lengkapi semua persyaratan untuk mengirim laporan
                        </div>
                        <button type="submit" id="btnSubmit" class="btn btn-success fw-bold" disabled
                                style="border-radius:8px;padding:10px 22px;font-size:14px;opacity:.5;transition:opacity .3s;">
                            <i class="bi bi-send me-2"></i>Kirim Laporan
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </form>
@endif
@endsection

@push('scripts')
<script>
let hasFotoSebelum = false;
let hasFotoSesudah = false;

function setupUpload(inputId, previewId, zoneId, labelId, iconId, onDone) {
    document.getElementById(inputId).addEventListener('change', function () {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                const preview = document.getElementById(previewId);
                preview.src = e.target.result;
                preview.style.display = 'block';
                document.getElementById(zoneId).classList.add('has-file');
                const icon = document.getElementById(iconId);
                icon.className = 'bi bi-check-circle-fill upload-icon';
                icon.style.color = '#3b82f6';
                document.getElementById(labelId).innerHTML =
                    '<span style="color:#1e40af;font-weight:600;font-size:12px;">✓ ' + this.files[0].name + '</span>';
                onDone(true);
                updateProgress();
            };
            reader.readAsDataURL(this.files[0]);
        }
    });
}

setupUpload('foto_sebelum','previewSebelum','zoneSebelum','labelSebelum','iconSebelum', v => hasFotoSebelum = v);
setupUpload('foto_sesudah','previewSesudah','zoneSesudah','labelSesudah','iconSesudah', v => hasFotoSesudah = v);

document.querySelectorAll('.checklist-item input').forEach(cb => {
    cb.addEventListener('change', function () {
        this.closest('.checklist-item').classList.toggle('checked', this.checked);
    });
});

function updateProgress() {
    const checked = document.querySelectorAll('.checklist-item input:checked').length;
    document.getElementById('checkCount').textContent = checked + '/5 dicentang';

    const steps = [hasFotoSebelum, hasFotoSesudah, checked >= 4];
    const done  = steps.filter(Boolean).length;
    const pct   = Math.round((done / 3) * 100);

    document.getElementById('progressBar').style.width = pct + '%';
    document.getElementById('progressText').textContent = pct + '%';

    const ok = (el, txt) => { el.innerHTML = '<i class="bi bi-check-circle-fill me-1" style="color:#22c55e;"></i>' + txt; el.style.color = '#16a34a'; };
    const no = (el, txt) => { el.innerHTML = '<i class="bi bi-circle me-1"></i>' + txt; el.style.color = '#94a3b8'; };

    hasFotoSebelum ? ok(document.getElementById('statusFotoSebelum'), 'Foto Sebelum')
                   : no(document.getElementById('statusFotoSebelum'), 'Foto Sebelum');
    hasFotoSesudah ? ok(document.getElementById('statusFotoSesudah'), 'Foto Sesudah')
                   : no(document.getElementById('statusFotoSesudah'), 'Foto Sesudah');
    checked >= 4   ? ok(document.getElementById('statusChecklist'), 'Checklist (min. 4)')
                   : no(document.getElementById('statusChecklist'), 'Checklist (' + checked + '/4)');

    const canSubmit = hasFotoSebelum && hasFotoSesudah && checked >= 4;
    const btn    = document.getElementById('btnSubmit');
    const card   = document.getElementById('submitCard');
    const status = document.getElementById('submitStatus');

    btn.disabled      = !canSubmit;
    btn.style.opacity = canSubmit ? '1' : '.5';

    if (canSubmit) {
        card.style.borderColor = '#22c55e';
        status.innerHTML = '<i class="bi bi-unlock-fill me-1" style="color:#22c55e;"></i><span style="color:#16a34a;font-weight:600;">Semua persyaratan terpenuhi! Siap kirim. ✅</span>';
    } else {
        card.style.borderColor = '#e2e8f0';
        const missing = [];
        if (!hasFotoSebelum) missing.push('foto sebelum');
        if (!hasFotoSesudah) missing.push('foto sesudah');
        if (checked < 4)    missing.push('checklist (' + (4 - checked) + ' lagi)');
        status.innerHTML = '<i class="bi bi-lock me-1"></i><span style="color:#ef4444;">Belum lengkap: ' + missing.join(', ') + '</span>';
    }
}
</script>
@endpush