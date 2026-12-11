<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Indikator extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function aspek()
    {
        $fk = Schema::hasColumn('indikators', 'aspek_perkembangan_id')
            ? 'aspek_perkembangan_id'
            : 'aspek_id';

        return $this->belongsTo(AspekPerkembangan::class, $fk);
    }
}