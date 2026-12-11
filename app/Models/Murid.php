<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Murid extends Model
{
    protected $guarded = ['id'];

    public function penilaianHarians()
    {
        return $this->hasMany(PenilaianHarian::class, 'murid_id');
    }
}