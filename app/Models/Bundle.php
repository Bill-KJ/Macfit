<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bundle extends Model
{
     protected $fillable =[
        'name',
        'start_time',
        'duration',
        'value',
        'description',
        'category_id'
    ];
}
