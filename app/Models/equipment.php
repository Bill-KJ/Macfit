<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class equipment extends Model
{
     protected $fillable =[
        'id',
        'name',
        'usage',
        'model_no',
        'value',
        'status'
    ];
}
