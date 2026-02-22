<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — SipKel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f2167 0%, #1e40af 50%, #3b82f6 100%);
            display: flex; align-items: center; justify-content: center; padding: 20px;
        }
        .auth-card { background: #fff; border-radius: 20px; padding: 36px; width: 100%; max-width: 490px; box-shadow: 0 30px 70px rgba(0,0,0,.3); }
        .role-card {
            border: 2px solid #e2e8f0; border-radius: 12px; padding: 14px 12px;
            cursor: pointer; transition: all .18s; text-align: center;
        }
        .role-card:hover    { border-color: #3b82f6; background: #eff6ff; }
        .role-card.selected { border-color: #1e40af; background: #eff6ff; box-shadow: 0 0 0 3px rgba(59,130,246,.15); }
        .role-card i  { font-size: 26px; color: #3b82f6; }
        .role-card h6 { font-size: 13px; font-weight: 700; margin: 6px 0 2px; color: #1e293b; }
        .role-card p  { font-size: 11px; color: #64748b; margin: 0; }
        .form-label   { font-weight: 600; font-size: 13px; color: #374151; margin-bottom: 5px; }
        .form-control, .form-select {
            border-radius: 9px; border: 1.5px solid #e2e8f0;
            padding: 9px 13px; font-size: 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,.13);
        }
        .btn-register {
            background: linear-gradient(135deg, #1e40af, #3b82f6);
            border: none; border-radius: 9px; padding: 11px;
            font-weight: 700; font-size: 15px; color: #fff; width: 100%;
        }
        .btn-register:hover { color: #fff; box-shadow: 0 8px 22px rgba(59,130,246,.4); }
        #adminFields { display: none; }
    </style>
</head>
<body>
<div style="width:100%;max-width:490px;margin:auto;">
    <div class="auth-card">
        <div class="text-center mb-4">
            <div style="font-size:23px;font-weight:800;color:#1e3a8a;">📚 SipKel</div>
            <div style="font-size:13px;color:#64748b;margin-top:3px;">Buat akun baru</div>
        </div>

        @if($errors->any())
            <div class="mb-3 p-3 rounded-3" style="background:#fef2f2;border-left:3px solid #ef4444;">
                @foreach($errors->all() as $e)
                    <div style="font-size:12px;color:#991b1b;">
                        <i class="bi bi-exclamation-circle me-1"></i>{{ $e }}
                    </div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="/register">
            @csrf

            {{-- ROLE PICKER --}}
            <div class="mb-3">
                <label class="form-label">Daftar sebagai</label>
                <div class="row g-2">
                    <div class="col-6">
                        <div class="role-card {{ old('role','siswa') === 'siswa' ? 'selected' : '' }}"
                             onclick="pickRole('siswa', this)">
                            <i class="bi bi-person-fill"></i>
                            <h6>Siswa</h6>
                            <p>Member kelas</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="role-card {{ old('role') === 'admin' ? 'selected' : '' }}"
                             onclick="pickRole('admin', this)">
                            <i class="bi bi-person-badge-fill"></i>
                            <h6>Admin</h6>
                            <p>Ketua / Wali Kelas</p>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="role" id="roleInput" value="{{ old('role','siswa') }}">
            </div>

            {{-- SUB ROLE --}}
            <div id="adminFields" class="mb-3">
                <label class="form-label">Jabatan Admin</label>
                <select name="sub_role" class="form-select" onchange="checkSubRole()">
                    <option value="ketua_kelas" {{ old('sub_role') === 'ketua_kelas' ? 'selected' : '' }}>Ketua Kelas</option>
                    <option value="wali_kelas"  {{ old('sub_role') === 'wali_kelas'  ? 'selected' : '' }}>Wali Kelas</option>
                </select>
            </div>

            {{-- NAMA + NO ABSEN --}}
            <div class="row g-2 mb-3">
                <div class="col" id="colNama">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name') }}" placeholder="Nama lengkap" required>
                </div>
                <div class="col-4" id="colAbsen">
                    <label class="form-label">No. Absen</label>
                    <input type="text" name="no_absen" id="inputAbsen" class="form-control"
                           value="{{ old('no_absen') }}" placeholder="">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Kelas</label>
                <input type="text" name="kelas" class="form-control"
                       value="{{ old('kelas') }}" placeholder="" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email') }}" placeholder="Email aktif" required>
            </div>
            <div class="row g-2 mb-4">
                <div class="col-6">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control"
                           placeholder="Min. 6 karakter" required>
                </div>
                <div class="col-6">
                    <label class="form-label">Konfirmasi</label>
                    <input type="password" name="password_confirmation" class="form-control"
                           placeholder="Ulangi" required>
                </div>
            </div>

            <button type="submit" class="btn-register">
                <i class="bi bi-person-plus me-2"></i>Buat Akun
            </button>
        </form>

        <div class="text-center mt-3" style="font-size:14px;color:#64748b;">
            Sudah punya akun?
            <a href="/login" style="color:#2563eb;font-weight:700;text-decoration:none;">Masuk</a>
        </div>
    </div>
</div>

<script>
function pickRole(role, el) {
    document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('roleInput').value = role;
    document.getElementById('adminFields').style.display = role === 'admin' ? 'block' : 'none';

    if (role === 'siswa') {
        showAbsen(true);
    } else {
        const subRole = document.querySelector('select[name="sub_role"]').value;
        showAbsen(subRole !== 'wali_kelas');
    }
}

function checkSubRole() {
    const role    = document.getElementById('roleInput').value;
    const subRole = document.querySelector('select[name="sub_role"]').value;
    if (role === 'admin') {
        showAbsen(subRole !== 'wali_kelas');
    }
}

function showAbsen(show) {
    const col   = document.getElementById('colAbsen');
    const input = document.getElementById('inputAbsen');
    col.style.display = show ? '' : 'none';
    if (!show) input.value = '';
}

window.addEventListener('DOMContentLoaded', () => {
    const role = document.getElementById('roleInput').value;
    if (role === 'admin') {
        document.getElementById('adminFields').style.display = 'block';
        checkSubRole();
    }
});
</script>
</body>
</html>