<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SesiJadwal extends Model
{
    protected $table = 'sesi_jadwal';
    protected $primaryKey = 'id_sesi';
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['tanggal_praktik' => 'date'];

    public function dokter() { return $this->belongsTo(Dokter::class, 'id_dokter'); }
    public function admin() { return $this->belongsTo(AdminKlinik::class, 'id_admin'); }
}