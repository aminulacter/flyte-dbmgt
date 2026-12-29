<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TokenEntry extends Model
{
    use HasFactory;
    public function issuename(){
        return $this->belongsTo(Issue::class,'issue_type_id','id');
    }
    public function servicetype(){
        return $this->belongsTo(ServiceType::class,'service_type','id');
    }
    public function servicepoint(){
        return $this->belongsTo(ServicePoint::class,'service_point_id','id');
    }
    public function retailerpoint(){
        return $this->belongsTo(RetailerCamp::class,'retailer_camp_id','id');
    }
    public function agentname(){
        return $this->belongsTo(User::class,'agent_id','id');
    }
    public function vagentname(){
        return $this->belongsTo(User::class,'v_agent_id','id');
    }
    public function servingtime(){
        return $this->hasOne(ServingTime::class,'token_entry_id','id');
    }
    public function servingtimevirtual(){
        return $this->hasOne(ServingTime::class,'v_agent_id','v_agent_id');
    }
    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('m-d-y ,   g:i A');
    }
    protected $appends = ['formattedDate'];


}
