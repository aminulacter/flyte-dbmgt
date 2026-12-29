<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RetailerCamp extends Model
{
    use HasFactory;
    public function campUser(){
        return $this->hasMany(User::class,'retailer_camp','id');
    }
    public function campPoint(){
        return $this->hasMany(RetailerPoint::class,'retailer_camp_id','id');
    }
}
