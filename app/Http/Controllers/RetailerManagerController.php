<?php

namespace App\Http\Controllers;

use App\Models\Counter;
use App\Models\Issue;
use App\Models\RetailerCamp;
use App\Models\RetailerPoint;
use App\Models\ServiceType;
use App\Models\ServingTime;
use App\Models\TokenEntry;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class RetailerManagerController extends Controller
{
    public function retailerManagerDashboard(){

        $this->data['totalAgent'] = User::where([['retailer_camp',Auth::user()->retailer_camp],['user_role',5],['status',0]])->get();

        $this->data['totalRecep'] = 0;

        $this->data['totalCounter'] = RetailerPoint::where([['retailer_camp_id',Auth::user()->retailer_camp],['status',0]])->get();

        $this->data['totalIssue'] = Issue::where('status',0)->get();
        $this->data['totalServiceType'] = ServiceType::where('status',0)->get();

        $this->data['totalToken'] = TokenEntry::whereDate('created_at', Carbon::today())->where('retailer_camp_id',Auth::user()->retailer_camp)->get();
        $this->data['totalSolvedToken'] = TokenEntry::whereDate('created_at', Carbon::today())->where([['retailer_camp_id',Auth::user()->retailer_camp],['status',0]])->get();
        $this->data['totalAmount'] = TokenEntry::where([['retailer_camp_id',Auth::user()->retailer_camp],['status',0]])->whereDate('created_at', Carbon::today())->sum('service_amount');
        $this->data['totalUnSolvedToken'] = TokenEntry::whereDate('created_at', Carbon::today())->where([['retailer_camp_id',Auth::user()->retailer_camp],['status',1]])->get();

        foreach ($this->data['totalAgent']  as $agent){
            $data = [
                'id' => $agent->id,
                'name' => $agent->first_name.' '.$agent->last_name,
                'date' => Carbon::today()->format('m-d-y'),

                'total_token' => TokenEntry::whereDate('created_at', Carbon::today())
                    ->where([['agent_id',$agent->id],['retailer_camp_id',$agent->retailer_camp]])
                    ->count(),

                'complete_token' => TokenEntry::whereDate('created_at', Carbon::today())
                    ->where([['agent_id',$agent->id],['retailer_camp_id',$agent->retailer_camp],['status',0]])
                    ->count(),

                'incomplete_token' => TokenEntry::whereDate('created_at', Carbon::today())
                    ->where([['agent_id',$agent->id],['retailer_camp_id',$agent->retailer_camp],['status',1]])
                    ->count(),

                'total_amount' => TokenEntry::where([['agent_id',$agent->id],['retailer_camp_id',$agent->retailer_camp],['status',0]])
                    ->whereDate('created_at', Carbon::today())
                    ->sum('service_amount'),

                'total_time' => ServingTime::whereDate('created_at', Carbon::today())
                    ->where([['agent_id',$agent->id],['retailer_camp_id',$agent->retailer_camp]])
                    ->get()
                    ->map(function ($user) {
                        return $user->updated_at->getTimestamp() - $user->created_at->getTimestamp();
                    })
                    ->sum(),
            ];

            $data2[] = $data;
        }

        $this->data['data2'] = empty($data2) ? [] : $data2  ;


        return view('uber.retailerManager.retailerManagerDashboard',$this->data);
    }
    public function singleRetailAgent($id){
        $this->data['user'] = User::find($id);
        $this->data['allToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',$id],['retailer_camp_id',Auth::user()->retailer_camp]])
            ->get();

        $this->data['solveToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',$id],['retailer_camp_id',Auth::user()->retailer_camp],['status',0]])
            ->count();
        $this->data['unSolveToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',$id],['retailer_camp_id',Auth::user()->retailer_camp],['status',1]])
            ->count();
        $this->data['totalAmount'] = TokenEntry::where([['agent_id',$id],['retailer_camp_id',Auth::user()->retailer_camp],['status',0]])
            ->whereDate('created_at', Carbon::today())
            ->sum('service_amount');

        $totalNumberOfSeconds = ServingTime::whereDate('created_at', Carbon::today())
            ->where([['agent_id',$id],['retailer_camp_id',Auth::user()->retailer_camp]])
            ->get()
            ->map(function ($user) {
                return $user->updated_at->getTimestamp() - $user->created_at->getTimestamp();
            })
            ->sum();

        //Total Serving Time
        $s = $totalNumberOfSeconds%60;
        $m = floor(($totalNumberOfSeconds%3600)/60);
        $h = floor(($totalNumberOfSeconds%86400)/3600);
        $d = floor(($totalNumberOfSeconds%2592000)/86400);
        $M = floor($totalNumberOfSeconds/2592000);
        $time = $M.'months'.' '.$d .'days'.' '.$h .'hours'.' '.$m.'minutes'.$s.' '.'seconds';
        /*
        if ($h == 0 && $m == 0 ){
            $this->data['totalServingTime'] = '0';
        }elseif( $h == 0 ){
            $this->data['totalServingTime'] = $m.':'.$s;
        }else{
            $this->data['totalServingTime'] = $h.':'.$m.':'.$s;
        }
        */
        $this->data['totalServingTime'] = $h.' h : '.$m.' m : '.$s.' s';

        //Avg Serving Time
        $countToken = $this->data['allToken']->count();
        $tokenList = ($countToken==0)?1:$countToken;
        $avgSecWithToken = $totalNumberOfSeconds / $tokenList;
        $avg_s = $avgSecWithToken%60;
        $avg_m = floor(($avgSecWithToken%3600)/60);
        $avg_h = floor(($avgSecWithToken%86400)/3600);
        /*
        if ($avg_h == 0 && $avg_m == 0 ){
            $this->data['avgServingTime'] = '0';
        }elseif( $avg_h == 0 ){
            $this->data['avgServingTime'] = $avg_m.':'.$avg_s;
        }else{
            $this->data['avgServingTime'] = $avg_h.':'.$avg_m.':'.$avg_s;
        }
        */
        $this->data['avgServingTime'] = $avg_h.' h : '.$avg_m.' m : '.$avg_s.' s';

        return view('uber.retailerManager.singleAgent',$this->data);
    }

    public function addRetailerPoint(){
        $camp_id = Auth::user()->retailer_camp == 0 ? rand() : Auth::user()->retailer_camp;
        $this->data['allUser'] = User:: where([['retailer_camp',$camp_id],['status',0],['retailer_point',0]])
            ->select('id','first_name','last_name','user_role')->get();
        return view('uber.retailerManager.point.addPoint',$this->data);
    }

    public function listRetailerPoint(){
        $this->data['allCounter'] = RetailerPoint::where('retailer_camp_id',Auth::user()-> retailer_camp)->get();
        return view('uber.retailerManager.point.listPoint',$this->data);
    }

    public function saveRetailerPoint(Request $request){

        $validatedData = $request->validate([
            'retailer_point_name' => 'required',
            'counter_agent' => 'required'
        ]);
        if ($validatedData){
            $name = RetailerPoint::where([['retailer_point_name',$request ->  retailer_point_name],['retailer_camp_id',Auth::user()-> retailer_camp]])->first();
            if (empty($name)){
                $point = new RetailerPoint();
                $point -> retailer_point_name  =  $request ->  retailer_point_name;
                $point -> retailer_point_agent =  $request ->  counter_agent;
                $point -> retailer_camp_id     =  Auth::user()-> retailer_camp;
                $point -> save();

                $user = User::where('id', $point -> retailer_point_agent)->first();
                $user -> retailer_point = $point -> id;
                $user -> save();

                Session::flash('store_data', 'Data Added Successfully');
                return redirect()->route('list-retailer-point');
            }else{
                Session::flash('store_data', 'The Retailer Point name has already been taken.');
                return redirect()->back();
            }

        }
    }

    public function editRetailerPoint($id){

        $this->data['counter'] = RetailerPoint::find($id);
        $this->data['allUser'] = User:: where([['retailer_camp',Auth::user()->retailer_camp],['status',0]])->whereIn('retailer_point',[0,$id])
            ->select('id','first_name','last_name','user_role')->get();

        return view('uber.retailerManager.point.editPoint',$this->data);
    }

    public function updateRetailerPoint(Request $request,$id){
        $validatedData = $request->validate([
            'retailer_point_name' => ['required', Rule::unique('retailer_points')->ignore($id)],
            'counter_agent' => 'required'
        ]);
        if ($validatedData){
            $counter = RetailerPoint::find($id);
            $counter -> retailer_point_name  =  $request ->  retailer_point_name;
            $counter -> retailer_point_agent =  $request ->  counter_agent;
            $counter -> save();

            if ($counter -> id){

                //Reset Counter Agent
                $alluser = User::where('retailer_camp',$counter->retailer_camp_id)->get();
                foreach ($alluser as $user){
                    $us = User::find($user->id);
                    $us -> retailer_point = 0;
                    $us -> save();
                }

                //Assign Counter Agent
                $agent = User::where('id',$request ->  counter_agent)->first();
                $agent -> retailer_point = $counter -> id;
                $agent -> save();
            }
            Session::flash('store_data', 'Counter Update Successfully');
            return redirect()->route('list-retailer-point');

        }
    }

    public function statusRetailerPoint($id){
        $data = RetailerPoint::find($id);
        $data->status = $data->status ? 0 : 1;
        $data->save();
        if ($data) {
            Session::flash('store_data', 'Status Changed Successfully');
        }
        return redirect()->back();
    }

    public function deleteRetailerPoint($id){
        $data = RetailerPoint::find($id);
        $user = User::where('id',$data->retailer_point_agent)->first();
        $user -> retailer_point = 0;
        $user -> save();
        $data -> delete();
        Session::flash('store_data', 'Data Delete Successfully');
        return redirect()->back();
    }
}
