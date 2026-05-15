<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Shoe extends Model
{
    protected $table = 'shoes';

    protected $primaryKey = 'shoe_id';

    protected $fillable = ['title', 'price', 'text', 'gender_fk', 'rating_fk',
    'cover', 'cover_description'];


    
    public function gender(): BelongsTo
    {
        return $this->belongsTo(Gender::class, 'gender_fk', 'gender_id');
    }

    

    public function rating(): BelongsTo
    {
        return $this->belongsTo(Rating::class, 'rating_fk', 'rating_id');
    }

}