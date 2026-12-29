<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Counter extends Model
{
    use HasFactory;
    public function agentname(){
        return $this->belongsTo(User::class,'counter_agent','id');
    }
    public function pointname(){
        return $this->belongsTo(ServicePoint::class,'service_point','id');
    }
    public function tokennum(){
        return $this->belongsTo(TokenEntry::class,'counter_agent','id');
    }
}
