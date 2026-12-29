<?php

namespace App\Http\Controllers;

use App\Models\Counter;
use App\Models\Issue;
use App\Models\ServicePoint;
use App\Models\TokenEntry;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class ReceptionController extends Controller
{
    public function receptionDashboard(){
        $this->data['allToken'] = TokenEntry::whereDate('created_at', Carbon::today())->where('service_point_id',Auth::user()->service_point)->get();
     return view('uber.reception.receptionDashboard',$this->data);
    }
    public function receptionTokenList(){
        return view('uber.reception.receptionIssueType');
    }
    public function receptionTokenEntry(){
        $agent = User::with('servicepoint')->where('id',Auth::user()->id)->first();
        if ($agent->status == 1  || $agent->service_point == 0 || $agent -> servicepoint -> status  == 1){
            Session::flash('store_data', 'You Have No Permission For Token Entry');
            return redirect()->route('reception-dashboard');
        }else{
            $this->data['allIssueType'] = Issue::where('status',0)->get();
            return view('uber.reception.entryToken',$this->data);
        }

    }
    public function receptionTokenSave(Request $request){

        $validatedData = $request->validate([
            'name' => 'required',
            'flow' => 'required',
            'issue_type_id' => 'required',

        ],[
            'name.required'=>'Driver name is required.',
            'flow.required'=>'Driver flow is required.',
            'issue_type_id.required'=>'Issue type is required',
        ]);
        if ($validatedData) {
            if (Auth::user()->service_point == 0) {
                Session::flash('store_data', 'You are not allow to entry token');
                return redirect()->back();
            }else{
                $tokenNumber = TokenEntry::where('service_point_id',Auth::user()->service_point)
                    ->orderBy('id','desc')
                    ->first();

                $token_entry =  new TokenEntry();
                $token_entry -> name              = $request -> name;
                $token_entry -> mobile            = $request -> mobile;
                $token_entry -> token_number      = !empty($tokenNumber)?$tokenNumber->token_number+1:1;
                $token_entry -> vehicle_number    = $request -> vehicle_number;
                $token_entry -> flow              = $request -> flow;
                $token_entry -> issue_type_id     = $request -> issue_type_id;
                $token_entry -> reception_id      = Auth::user()->id;
                $token_entry -> service_point_id  = Auth::user()->service_point;
                $token_entry -> save();
                Session::flash('store_data', 'Token Added Successfully');
                return redirect()->route('reception-dashboard');
            }

        }

    }

    public function customerDisplay(){

        return view('uber.reception.display');
    }
    public function customerWaitingDisplay(){
        $allToken = TokenEntry::whereDate('created_at', Carbon::today())->where([['service_point_id',Auth::user()->service_point],['claim',1]])
            ->limit(17)->get();
        return response()->json($allToken);
    }
    public function customerDisplayCounter(){
        $counterTest = DB::table('counters')

            ->leftJoin('token_entries',function ($join){
                $join->on('counters.id','=', 'token_entries.counter_id')
                    ->where(function ($query){
                        $query->where('token_entries.claim',0);
                        $query->where('service_point_id',Auth::user()->service_point);

                    });


            })
            ->select('counters.id','counters.counter_name','token_entries.token_number')
            ->where([['counters.service_point',Auth::user()->service_point], ['counters.status',0]])
            ->orderBy('id','asc')
            ->get();


        return response()->json($counterTest);




    }

}
