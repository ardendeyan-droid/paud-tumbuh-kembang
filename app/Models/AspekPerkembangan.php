<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class AspekPerkembangan extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function indikators()
    {
        $fk = Schema::hasColumn('indikators', 'aspek_perkembangan_id')
            ? 'aspek_perkembangan_id'
            : 'aspek_id';

        return $this->hasMany(Indikator::class, $fk);
    }
}