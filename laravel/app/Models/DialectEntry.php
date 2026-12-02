<?php

namespace App\Models;

class DialectEntry extends Record
{
    protected $table = 'DIALECT_ENTRY';

    protected $primaryKey = 'entry_id';

    protected $casts = ['submitted_at' => 'datetime'];

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id', 'district_id');
    }

    public function recordings()
    {
        return $this->hasMany(AudioRecording::class, 'entry_id', 'entry_id');
    }

    public function screening()
    {
        return $this->hasOne(AIScreeningResult::class, 'entry_id', 'entry_id');
    }

    public function reviews()
    {
        return $this->hasMany(VerificationRecord::class, 'entry_id', 'entry_id');
    }
}
