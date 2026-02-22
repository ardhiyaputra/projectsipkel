<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChecklistPiket extends Model {
    protected $table = 'checklist_piket';
    protected $fillable = ['laporan_id','nama_tugas','selesai'];
    protected $casts = ['selesai' => 'boolean'];

    public function laporan() { return $this->belongsTo(LaporanPiket::class, 'laporan_id'); }
}