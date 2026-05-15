<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nova extends Model
{
    protected $table = 'news';

    protected $primaryKey = 'new_id';

    protected $fillable = ['title', 'publicate_date', 'text'];

}
