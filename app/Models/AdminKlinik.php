<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminKlinik extends Model
{
    protected $table = 'admin_klinik';
    protected $primaryKey = 'id_admin';
    public $timestamps = false;
    protected $guarded = [];

    public function dokter() { return $this->hasMany(Dokter::class, 'id_admin'); }
    public function sesiJadwal() { return $this->hasMany(SesiJadwal::class, 'id_admin'); }
}