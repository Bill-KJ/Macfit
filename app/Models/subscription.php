<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class subscription extends Model
{
        protected $fillable =[
        'id',
        'user_id',
        'bundles_id'
    ];
}
