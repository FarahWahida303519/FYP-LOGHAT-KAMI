<?php

namespace App\Models;

class DialectArea extends Record
{
    protected $table = 'DIALECT_AREA';

    protected $primaryKey = 'area_id';

    public function districts()
    {
        return $this->hasMany(District::class, 'area_id', 'area_id');
    }
}
