<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Employee extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'willing_to_work',
        'languages_known',
    ];

    protected $casts = [
        'languages_known' => 'array',
    ];

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function languages()
    {
        return $this->hasMany(Language::class);
    }
}
