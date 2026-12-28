<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    protected $table = 'dokter';
    protected $primaryKey = 'id_dokter';
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['tgl_expired_sip' => 'date'];

    public function admin() { return $this->belongsTo(AdminKlinik::class, 'id_admin'); }
    public function poli() { return $this->belongsTo(Poli::class, 'id_poli'); }
    public function sesiJadwal() { return $this->hasMany(SesiJadwal::class, 'id_dokter'); }
}