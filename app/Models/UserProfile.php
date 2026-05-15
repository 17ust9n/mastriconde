<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class UserProfile extends Model
{
    protected $table = 'userprofiles';
    protected $primaryKey = 'user_id';

    protected $fillable = ['name', 'category', 'age', 'gender_fk', 'text'];

    public function gender()
    {
        return $this->belongsTo(Gender::class, 'gender_fk', 'gender_id');
    }
}
