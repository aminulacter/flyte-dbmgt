<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServingTime extends Model
{
    use HasFactory;
    protected $dates = ['v_start','v_end',];
    
}
