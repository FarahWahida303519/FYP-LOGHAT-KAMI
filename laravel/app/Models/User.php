<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'USER_ACCOUNT';

    protected $primaryKey = 'user_id';

    public $timestamps = false;

    protected $fillable = ['speaker_id', 'full_name', 'email', 'password_hash', 'role', 'date'];

    protected $hidden = ['password_hash'];

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function expert()
    {
        return $this->hasOne(LanguageExpert::class, 'user_id', 'user_id');
    }

    public function isExpert(): bool
    {
        return $this->role === 'expert' && (bool) $this->expert?->eligibility_verified;
    }
}
