<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poli extends Model
{
    protected $table = 'poli';
    protected $primaryKey = 'id_poli';
    public $timestamps = false;
    protected $guarded = [];

    public function dokter() { return $this->hasMany(Dokter::class, 'id_poli'); }
}