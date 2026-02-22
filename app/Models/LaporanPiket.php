<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanPiket extends Model {
    protected $table = 'laporan_piket';
    protected $fillable = ['user_id','tanggal','foto_sebelum','foto_sesudah','catatan','status','submitted_at'];
    protected $casts = ['tanggal' => 'date', 'submitted_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function checklists() { return $this->hasMany(ChecklistPiket::class, 'laporan_id'); }
}