<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RetailerPoint extends Model
{
    use HasFactory;

    public function campname(){
        return $this->belongsTo(RetailerCamp::class,'retailer_camp_id','id');
    }
    public function campagent(){
        return $this->belongsTo(User::class,'retailer_point_agent','id');
    }
}
