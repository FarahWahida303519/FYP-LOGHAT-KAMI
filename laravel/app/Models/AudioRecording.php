<?php

namespace App\Models;

class AudioRecording extends Record
{
    protected $table = 'AUDIO_RECORDING';

    protected $primaryKey = 'audio_id';

    protected $hidden = ['file_path'];

    public function entry()
    {
        return $this->belongsTo(DialectEntry::class, 'entry_id', 'entry_id');
    }
}
