<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServicePoint extends Model
{
    use HasFactory;

    public function servicePointUser(){
        return $this->hasMany(User::class,'service_point','id');
    }
    public function servicePointCounter(){
        return $this->hasMany(Counter::class,'service_point','id');
    }
    public function token(){
        return $this->hasMany(TokenEntry::class,'service_point_id','id');
    }

}
