<?php

namespace App\Http\Controllers;

use App\Models\Counter;
use App\Models\Issue;
use App\Models\RetailerCamp;
use App\Models\RetailerPoint;
use App\Models\ServicePoint;
use App\Models\ServiceType;
use App\Models\ServingTime;
use App\Models\SiteName;
use App\Models\TokenEntry;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
//use Illuminate\Support\Carbon\Carbon;
use DateTime;

class AdminController extends Controller
{
    public function dashboard(){
        $this->data['totalAdmin'] = User::where([['user_role',1],['status',0]])->get();
        $this->data['totalManager'] = User::where([['user_role',2],['status',0]])->get();
        $this->data['totalAgent'] = User::where([['user_role',3],['status',0]])->get();
        $this->data['totalRecep'] = User::where([['user_role',4],['status',0]])->get();

        $this->data['totalServicePoint'] = ServicePoint::where('status',0)->get();
        $this->data['totalCounter'] = Counter::where([['status',0]])->get();

        $this->data['totalIssue'] = Issue::where('status',0)->get();
        $this->data['totalServiceType'] = ServiceType::where('status',0)->get();

        $this->data['totalToken'] = TokenEntry::whereDate('created_at', Carbon::today())->get();
        $this->data['totalSolvedToken'] = TokenEntry::whereDate('created_at', Carbon::today())->where('status',0)->get();
        $this->data['totalAmount'] = TokenEntry::where('status',0)->whereDate('created_at', Carbon::today())->sum('service_amount');
        $this->data['totalUnSolvedToken'] = TokenEntry::whereDate('created_at', Carbon::today())->where('status',1)->get();
        $this->data['totalCar'] = TokenEntry::where('flow','Car')->whereDate('created_at', Carbon::today())->count();
        $this->data['totalTaxi'] = TokenEntry::where('flow','Taxi')->whereDate('created_at', Carbon::today())->count();
        $this->data['totalMoto'] = TokenEntry::where('flow','Moto')->whereDate('created_at', Carbon::today())->count();
        return view('uber.dashboard.home',$this->data);
    }
    public function servicePoint(){
        $points = ServicePoint::where('status',0)->get();
        foreach ($points as $point){
            $data = [
                'id' => $point->id,
                'name' => $point->point_name,
                'totalToken' => TokenEntry::whereDate('created_at', Carbon::today())
                    ->where([['service_point_id',$point->id]])
                    ->count(),
                'completeToken' => TokenEntry::whereDate('created_at', Carbon::today())
                    ->where([['service_point_id',$point->id],['status',0]])
                    ->count(),
                'IncompleteToken' => TokenEntry::whereDate('created_at', Carbon::today())
                    ->where([['service_point_id',$point->id],['status',1]])
                    ->count(),
                'totalAmount' => TokenEntry::whereDate('created_at', Carbon::today())
                    ->where([['service_point_id',$point->id],['status',0]])
                    ->sum('service_amount'),
                'totalAgent' => User::where([['service_point',$point->id],['user_role',3],['status',0]])
                    ->count(),
                'totalRecep' => User::where([['service_point',$point->id],['user_role',4],['status',0]])
                    ->count(),
                'totalCounter' => Counter::where([['service_point',$point->id],['status',0]])
                    ->count(),
            ];
            $data2[] = $data;
        }
        $this->data['serviceP'] = $data2;
      return view('uber.dashboard.servicePointList',$this->data);
    }
    public function retailerCamp(){
        $points = RetailerCamp::where('status',0)->get();
        foreach ($points as $point){
            $data = [
                'id' => $point->id,
                'name' => $point->retailer_camp_name,
                'totalToken' => TokenEntry::whereDate('created_at', Carbon::today())
                    ->where([['retailer_camp_id',$point->id]])
                    ->count(),
                'completeToken' => TokenEntry::whereDate('created_at', Carbon::today())
                    ->where([['retailer_camp_id',$point->id],['status',0]])
                    ->count(),
                'IncompleteToken' => TokenEntry::whereDate('created_at', Carbon::today())
                    ->where([['retailer_camp_id',$point->id],['status',1]])
                    ->count(),
                'totalAmount' => TokenEntry::whereDate('created_at', Carbon::today())
                    ->where([['retailer_camp_id',$point->id],['status',0]])
                    ->sum('service_amount'),
                'totalAgent' => User::where([['retailer_camp',$point->id],['user_role',5],['status',0]])
                    ->count(),
                'totalCounter' => RetailerPoint::where([['retailer_camp_id',$point->id],['status',0]])
                    ->count(),
            ];
            $data2[] = $data;
        }
        $this->data['serviceP'] = $data2;
        return view('uber.dashboard.retailerCampList',$this->data);
    }

    public function singleServicePoint($id){
        $this->data['pointName'] = ServicePoint::where('id',$id)->first();
        $this->data['totalAgent'] = User::where([['service_point',$id],['status',0]])->whereIn('user_role',[2,3])->get();
        $this->data['totalRecep'] = User::where([['service_point',$id],['user_role',4],['status',0]])->get();

        $this->data['totalCounter'] = Counter::where([['service_point',$id],['status',0]])->get();

        $this->data['totalIssue'] = Issue::where('status',0)->get();
        $this->data['totalServiceType'] = ServiceType::where('status',0)->get();

        $this->data['totalToken'] = TokenEntry::whereDate('created_at', Carbon::today())->where('service_point_id',$id)->get();
        $this->data['totalSolvedToken'] = TokenEntry::whereDate('created_at', Carbon::today())->where([['service_point_id',$id],['status',0]])->get();
        $this->data['totalAmount'] = TokenEntry::where([['service_point_id',$id],['status',0]])->whereDate('created_at', Carbon::today())->sum('service_amount');
        $this->data['totalUnSolvedToken'] = TokenEntry::whereDate('created_at', Carbon::today())->where([['service_point_id',$id],['status',1]])->get();

        foreach ($this->data['totalAgent']  as $agent){
            $data = [
                'id' => $agent->id,
                'name' => $agent->first_name.' '.$agent->last_name,
                'date' => Carbon::today()->format('m-d-y'),

                'total_token' => TokenEntry::whereDate('created_at', Carbon::today())
                    ->where([['agent_id',$agent->id],['service_point_id',$agent->service_point]])
                    ->count(),

                'complete_token' => TokenEntry::whereDate('created_at', Carbon::today())
                    ->where([['agent_id',$agent->id],['service_point_id',$agent->service_point],['status',0]])
                    ->count(),

                'incomplete_token' => TokenEntry::whereDate('created_at', Carbon::today())
                    ->where([['agent_id',$agent->id],['service_point_id',$agent->service_point],['status',1]])
                    ->count(),

                'total_amount' => TokenEntry::where([['agent_id',$agent->id],['service_point_id',$agent->service_point],['status',0]])
                    ->whereDate('created_at', Carbon::today())
                    ->sum('service_amount'),

                'total_time' => ServingTime::whereDate('created_at', Carbon::today())
                    ->where([['agent_id',$agent->id],['service_point_id',$agent->service_point]])
                    ->get()
                    ->map(function ($user) {
                        return $user->updated_at->getTimestamp() - $user->created_at->getTimestamp();
                    })
                    ->sum(),
            ];

            $data2[] = $data;
        }

        $this->data['data2'] = empty($data2) ? [] : $data2  ;


        return view('uber.dashboard.singleServicePoint',$this->data);
    }

    public function singleRetailerCamp($id){
        $this->data['pointName'] = RetailerCamp::where('id',$id)->first();
        $this->data['totalAgent'] = User::where([['retailer_camp',$id],['user_role',5],['status',0]])->get();
        $this->data['totalRecep'] = User::where([['retailer_camp',$id],['user_role',5],['status',0]])->get();

        $this->data['totalCounter'] = RetailerPoint::where([['retailer_camp_id',$id],['status',0]])->get();

        $this->data['totalIssue'] = Issue::where('status',0)->get();
        $this->data['totalServiceType'] = ServiceType::where('status',0)->get();

        $this->data['totalToken'] = TokenEntry::whereDate('created_at', Carbon::today())->where('retailer_camp_id',$id)->get();
        $this->data['totalSolvedToken'] = TokenEntry::whereDate('created_at', Carbon::today())->where([['retailer_camp_id',$id],['status',0]])->get();
        $this->data['totalAmount'] = TokenEntry::where([['retailer_camp_id',$id],['status',0]])->whereDate('created_at', Carbon::today())->sum('service_amount');
        $this->data['totalUnSolvedToken'] = TokenEntry::whereDate('created_at', Carbon::today())->where([['retailer_camp_id',$id],['status',1]])->get();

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


        return view('uber.dashboard.singleRetailerCamp',$this->data);
    }


    public function singleServicePointAgent($id){
        $this->data['user'] = User::find($id);
        $agent = User::find($id);
        $this->data['allToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',$id],['service_point_id',$agent->service_point]])
            ->get();

        $this->data['solveToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',$id],['service_point_id',$agent->service_point],['status',0]])
            ->count();
        $this->data['unSolveToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',$id],['service_point_id',$agent->service_point],['status',1]])
            ->count();
        $this->data['totalAmount'] = TokenEntry::where([['agent_id',$id],['service_point_id',$agent->service_point],['status',0]])
            ->whereDate('created_at', Carbon::today())
            ->sum('service_amount');

        $totalNumberOfSeconds = ServingTime::whereDate('created_at', Carbon::today())
            ->where([['agent_id',$id],['service_point_id',$agent->service_point]])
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
        $this->data['totalServingTime'] = $h.' h : '.$m.' m : '.$s.' s';

        //Avg Serving Time
        $countToken = $this->data['allToken']->count();
        $tokenList = ($countToken==0)?1:$countToken;
        $avgSecWithToken = $totalNumberOfSeconds / $tokenList;
        $avg_s = $avgSecWithToken%60;
        $avg_m = floor(($avgSecWithToken%3600)/60);
        $avg_h = floor(($avgSecWithToken%86400)/3600);
        $this->data['avgServingTime'] = $avg_h.' h : '.$avg_m.' m : '.$avg_s.' s';

        return view('uber.dashboard.singleAgent',$this->data);
    }
    public function singleRetailerCampAgent($id){
        $this->data['user'] = User::find($id);
        $agent = User::find($id);
        $this->data['allToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',$id],['retailer_camp_id',$agent->retailer_camp]])
            ->get();

        $this->data['solveToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',$id],['retailer_camp_id',$agent->retailer_camp],['status',0]])
            ->count();
        $this->data['unSolveToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',$id],['retailer_camp_id',$agent->retailer_camp],['status',1]])
            ->count();
        $this->data['totalAmount'] = TokenEntry::where([['agent_id',$id],['retailer_camp_id',$agent->retailer_camp],['status',0]])
            ->whereDate('created_at', Carbon::today())
            ->sum('service_amount');

        $totalNumberOfSeconds = ServingTime::whereDate('created_at', Carbon::today())
            ->where([['agent_id',$id],['retailer_camp_id',$agent->retailer_camp]])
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
        $avg_M = floor($avgSecWithToken/2592000);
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

        return view('uber.dashboard.singleAgent',$this->data);
    }


    public function virtualAgentDetails(){
        $this->data['totalAgent'] = User::where([['user_role',7],['status',0]])->get();
        $this->data['totalIssue'] = Issue::where('status',0)->get();
        $this->data['totalServiceType'] = ServiceType::where('status',0)->get();

        $this->data['totalToken'] = DB::table('token_entries')
            ->join('users','token_entries.v_agent_id','users.id')
            ->select('token_entries.*')
            -> whereDate('token_entries.created_at', Carbon::today())
            ->get();


        foreach ($this->data['totalAgent']  as $agent){
            $data = [
                'id' => $agent->id,
                'name' => $agent->first_name.' '.$agent->last_name,
                'date' => Carbon::today()->format('m-d-y'),

                'total_token' => TokenEntry::whereDate('created_at', Carbon::today())
                    ->where([['v_agent_id',$agent->id]])
                    ->count(),

                'complete_token' => TokenEntry::whereDate('created_at', Carbon::today())
                    ->where([['v_agent_id',$agent->id],['status',0]])
                    ->count(),

                'incomplete_token' => TokenEntry::whereDate('created_at', Carbon::today())
                    ->where([['v_agent_id',$agent->id],['status',1]])
                    ->count(),

                'total_time' => ServingTime::whereDate('created_at', Carbon::today())
                    ->where([['v_agent_id',$agent->id]])
                    ->get()
                    ->map(function ($user) {
                         //$v_start = $user->v_start;
                         //$v_end = '.'.$user->v_end.'.';
                         //$date_start = date_create_from_format('Y-m-d H:i:s', $v_start);
                         //$date_end = date_create_from_format('Y-m-d H:i:s', $v_end);
                        return  (new DateTime($user->v_end))->getTimestamp() - (new DateTime($user->v_start))->getTimestamp();
                    })
                    ->sum(),
            ];

            $data2[] = $data;
        }

        $this->data['data2'] = empty($data2) ? [] : $data2  ;


        return view('uber.dashboard.virtualAgentDetails',$this->data);
    }
    public function singleVirtualAgent($id){
        $this->data['user'] = User::find($id);
        $agent = User::find($id);

        $this->data['allToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['v_agent_id',$id]])
            ->get();


        $totalNumberOfSeconds = ServingTime::whereDate('created_at', Carbon::today())
            ->where([['v_agent_id',$id]])
            ->get()
            ->map(function ($user) {
               // return $user->v_end->getTimestamp() - $user->v_start->getTimestamp();
               return  (new DateTime($user->v_end))->getTimestamp() - (new DateTime($user->v_start))->getTimestamp();
            })
            ->sum();

        //Total Serving Time
        $s = $totalNumberOfSeconds%60;
        $m = floor(($totalNumberOfSeconds%3600)/60);
        $h = floor(($totalNumberOfSeconds%86400)/3600);
        $d = floor(($totalNumberOfSeconds%2592000)/86400);
        $M = floor($totalNumberOfSeconds/2592000);
        $time = $M.'months'.' '.$d .'days'.' '.$h .'hours'.' '.$m.'minutes'.$s.' '.'seconds';

        $this->data['totalServingTime'] = $h.' h : '.$m.' m : '.$s.' s';

        //Avg Serving Time
        $countToken = $this->data['allToken']->count();
        $tokenList = ($countToken==0)?1:$countToken;
        $avgSecWithToken = $totalNumberOfSeconds / $tokenList;
        $avg_s = $avgSecWithToken%60;
        $avg_m = floor(($avgSecWithToken%3600)/60);
        $avg_h = floor(($avgSecWithToken%86400)/3600);
        $avg_M = floor($avgSecWithToken/2592000);
        $this->data['avgServingTime'] = $avg_h.' h : '.$avg_m.' m : '.$avg_s.' s';

        return view('uber.dashboard.singleVirtualAgent',$this->data);
    }

    public function clear(){
      Artisan::call('cache:clear');
      Artisan::call('view:clear');
      Artisan::call('config:cache');
      Artisan::call('route:clear');
      return back();
    }
    public function viewSiteName(){
        $this->data['name'] = SiteName::find(1);
        return view('uber.setting.sitename',$this->data);
    }
    public function saveSiteName(Request $request , $id){
        $data = SiteName::find($id);
        $data -> name = $request -> name;
        $data -> save();
         if ($data) {
             Session::flash('store_data','Name Changed Successfully');
         }
        return redirect()->back();
    }
}
