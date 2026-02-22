<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalPiket extends Model {
    protected $table = 'jadwal_piket';
    protected $fillable = ['hari','user_id','created_by'];

    public function user() { return $this->belongsTo(User::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}