<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenilaianHarian extends Model
{
    protected $guarded = ['id'];

    public function murid()
    {
        return $this->belongsTo(Murid::class);
    }

    public function indikator()
    {
        return $this->belongsTo(Indikator::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
