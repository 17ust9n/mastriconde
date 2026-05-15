<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gender extends Model
{
    protected $fillable = ['name'];

    public function shoes(): HasMany
    {
        return $this->hasMany(Shoe::class, 'gender_fk');
    }

    public function userprofiles(): HasMany
    {
        return $this->hasMany(UserProfile::class, 'gender_fk');
    }
}
