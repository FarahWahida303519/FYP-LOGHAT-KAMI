<?php

namespace App\Models;

class District extends Record
{
    protected $table = 'DISTRICT';

    protected $primaryKey = 'district_id';

    public function area()
    {
        return $this->belongsTo(DialectArea::class, 'area_id', 'area_id');
    }
}
