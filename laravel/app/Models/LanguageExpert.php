<?php

namespace App\Models;

class LanguageExpert extends Record
{
    protected $table = 'LANGUAGE_EXPERT';

    protected $primaryKey = 'expert_id';

    protected $casts = ['spoken_dialect_since_childhood' => 'boolean', 'eligibility_verified' => 'boolean'];
}
