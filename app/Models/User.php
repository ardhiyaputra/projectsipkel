<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    use Notifiable;

    protected $fillable = ['name','email','password','role','sub_role','kelas','no_absen'];
    protected $hidden = ['password','remember_token'];

    public function jadwalPiket() { return $this->hasMany(JadwalPiket::class); }
    public function laporanPiket() { return $this->hasMany(LaporanPiket::class); }
    public function isAdmin() { return $this->role === 'admin'; }
    public function getRoleLabelAttribute() {
        if ($this->role === 'admin') {
            return $this->sub_role === 'ketua_kelas' ? 'Ketua Kelas' : 'Wali Kelas';
        }
        return 'Siswa';
    }
}