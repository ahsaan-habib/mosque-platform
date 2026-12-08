<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HijriMonthStart extends Model
{
    protected $fillable = ['hijri_year', 'hijri_month', 'starts_on'];

    protected function casts(): array
    {
        return [
            'hijri_year' => 'integer',
            'hijri_month' => 'integer',
            'starts_on' => 'immutable_date',
        ];
    }
}
