<?php

namespace App\Http\Controllers;

use App\Models\Counter;
use App\Models\Issue;
use App\Models\ServicePoint;
use App\Models\ServiceType;
use App\Models\ServingTime;
use App\Models\TokenEntry;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ManagerController extends Controller
{
    public function branchDashboard(){

        $this->data['totalAgent'] = User::where([['service_point',Auth::user()->service_point],['status',0]])->whereIn('user_role',[2,3])->get();
        $this->data['totalRecep'] = User::where([['service_point',Auth::user()->service_point],['user_role',4],['status',0]])->get();

        $this->data['totalCounter'] = Counter::where([['service_point',Auth::user()->service_point],['status',0]])->get();

        $this->data['totalIssue'] = Issue::where('status',0)->get();
        $this->data['totalServiceType'] = ServiceType::where('status',0)->get();

        $this->data['totalToken'] = TokenEntry::whereDate('created_at', Carbon::today())->where('service_point_id',Auth::user()->service_point)->get();
        $this->data['totalSolvedToken'] = TokenEntry::whereDate('created_at', Carbon::today())->where([['service_point_id',Auth::user()->service_point],['status',0]])->get();
        $this->data['totalAmount'] = TokenEntry::where([['service_point_id',Auth::user()->service_point],['status',0]])->whereDate('created_at', Carbon::today())->sum('service_amount');
        $this->data['totalUnSolvedToken'] = TokenEntry::whereDate('created_at', Carbon::today())->where([['service_point_id',Auth::user()->service_point],['status',1]])->get();
        $this->data['totalCar'] = TokenEntry::where([['service_point_id',Auth::user()->service_point],['flow','Car']])->whereDate('created_at', Carbon::today())->count();
        $this->data['totalTaxi'] = TokenEntry::where([['service_point_id',Auth::user()->service_point],['flow','Taxi']])->whereDate('created_at', Carbon::today())->count();
        $this->data['totalMoto'] = TokenEntry::where([['service_point_id',Auth::user()->service_point],['flow','Moto']])->whereDate('created_at', Carbon::today())->count();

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


      return view('uber.branchDashboard.branchDashboard',$this->data);
    }
    public function singleAgent($id){
        $this->data['user'] = User::find($id);
        $this->data['allToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',$id],['service_point_id',Auth::user()->service_point]])
            ->get();

        $this->data['solveToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',$id],['service_point_id',Auth::user()->service_point],['status',0]])
            ->count();
        $this->data['unSolveToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',$id],['service_point_id',Auth::user()->service_point],['status',1]])
            ->count();
        $this->data['totalAmount'] = TokenEntry::where([['agent_id',$id],['service_point_id',Auth::user()->service_point],['status',0]])
            ->whereDate('created_at', Carbon::today())
            ->sum('service_amount');

        $totalNumberOfSeconds = ServingTime::whereDate('created_at', Carbon::today())
            ->where([['agent_id',$id],['service_point_id',Auth::user()->service_point]])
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
        $avg_M = floor($avgSecWithToken/2592000);
        $this->data['avgServingTime'] = $avg_h.' h : '.$avg_m.' m : '.$avg_s.' s';

        return view('uber.branchDashboard.singleAgent',$this->data);
    }
    public function display(){

      return view('uber.branchDashboard.branchDisplay');
    }
    public function waitingDisplay(){
        $allToken = TokenEntry::whereDate('created_at', Carbon::today())->where([['service_point_id',Auth::user()->service_point],['claim',1]])
            ->limit(17)->get();
        return response()->json($allToken);
    }
    public function listDynamicView1(){
        $allIssue = Issue::orderBy('id','DESC')->where('status',0)->get();
        return response()->json($allIssue);

    }
    /*
     * Manager Work Like Agent
     */
    public function agentDashboardManager(){
        $this->data['agent'] = User::with('servicepoint','countername')->where('id',Auth::user()->id)->first();
        $this->data['allToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',Auth::user()->id],['service_point_id',Auth::user()->service_point],['claim',0]])
            ->count();
        return view('uber.branchDashboard.agent.agentDashboard',$this->data);
    }
    /*
    * Queue Token
    */
    public function agentQueueTokenList(){
        $queueToken = TokenEntry::whereDate('created_at', Carbon::today())->where([['service_point_id',Auth::user()->service_point],['claim',1]])
            ->get();
        return response()->json($queueToken);
    }
    public function agentTokenList(){
        $this->data['allToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',Auth::user()->id],['service_point_id',Auth::user()->service_point]])
            ->get();
        return view('uber.branchDashboard.agent.tokenList',$this->data);
    }
    public function agentUnsuccessfulTokenList(){
        $this->data['allToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',Auth::user()->id],['service_point_id',Auth::user()->service_point],['claim',0]])
            ->get();
        return view('uber.branchDashboard.agent.unsuccessfullTokenList',$this->data);
    }
    public function performance(){
        $this->data['allToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',Auth::user()->id],['service_point_id',Auth::user()->service_point]])
            ->count();

        $this->data['solveToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',Auth::user()->id],['service_point_id',Auth::user()->service_point],['status',0]])
            ->count();
        $this->data['unSolveToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',Auth::user()->id],['service_point_id',Auth::user()->service_point],['status',1]])
            ->count();
        $this->data['totalAmount'] = TokenEntry::where([['agent_id',Auth::user()->id],['service_point_id',Auth::user()->service_point],['status',0]])
            ->whereDate('created_at', Carbon::today())
            ->sum('service_amount');

        $totalNumberOfSeconds = ServingTime::whereDate('created_at', Carbon::today())
            ->where([['agent_id',Auth::user()->id],['service_point_id',Auth::user()->service_point]])
            ->get()
            ->map(function ($user) {
                return $user->updated_at->getTimestamp() - $user->created_at->getTimestamp();
            })
            ->sum();

        $s = $totalNumberOfSeconds%60;
        $m = floor(($totalNumberOfSeconds%3600)/60);
        $h = floor(($totalNumberOfSeconds%86400)/3600);
        $d = floor(($totalNumberOfSeconds%2592000)/86400);
        $M = floor($totalNumberOfSeconds/2592000);
        $time = $M.'months'.' '.$d .'days'.' '.$h .'hours'.' '.$m.'minutes'.$s.' '.'seconds';
        $this->data['totalServingTime'] = $h.' h : '.$m.' m : '.$s.' s';

        $tokenList = ($this->data['allToken']==0)?1:$this->data['allToken'];
        $avgSecWithToken = $totalNumberOfSeconds / $tokenList;

        $avg_s = $avgSecWithToken%60;
        $avg_m = floor(($avgSecWithToken%3600)/60);
        $avg_h = floor(($avgSecWithToken%86400)/3600);
        $avg_M = floor($avgSecWithToken/2592000);
        $this->data['avgServingTime'] = $avg_h.' h : '.$avg_m.' m : '.$avg_s.' s';

        return view('uber.branchDashboard.agent.performance',$this->data);
    }

    public function tokenServicing($id){
        $token = TokenEntry::find($id);
        $token -> claim    = 0 ;
        $token -> agent_id = Auth::user()->id;
        $token -> counter_id = Auth::user()->counter;
        $token -> save();

        $serving = new ServingTime();
        $serving -> token_entry_id    = $token -> id;
        $serving -> agent_id          = Auth::user()->id;
        $serving -> service_point_id  = Auth::user()->service_point;
        $serving -> save();

        $service = ServiceType::all();
        $issues = Issue::all();
        //return view('uber.branchDashboard.agent.servicingToken',compact(['token',$token],['service',$service],['issues',$issues]));
        return view('uber.branchDashboard.agent.servicingToken',compact('token','service','issues'));
    }

    public function tokenServed(Request $request,$id){
        if (!empty($request->s_agent)) {
            $validatedData = $request->validate([
                's_agent' => 'required',
            ],[
                's_agent.required' => 'Service agent message is required'
            ]);
        }else{
            $validatedData = $request->validate([
                'service_type' => 'required',
                'status' => 'required',
            ],[
                'service_type.required' => 'Service type field is required.',
                'status.required' => 'Status field is required'
            ]);
        }
        if ($validatedData) {
            if (!empty($request->s_agent)){
                $token = TokenEntry::find($id);
                $token -> s_agent    = $request->s_agent;
                $token -> issue_type_id    = $request  -> issue_type_id;
                $token -> v_agent_id = 'va01';
                $token -> claim    = 0;
                $token -> save();
                $service = ServiceType::all();
                $issues = Issue::all();
                return view('uber.branchDashboard.agent.virtualServicingToken',compact(['token',$token],['service',$service],['issues',$issues]));
            }else{

                //$service = ServiceType::find($request -> service_type);
                $services = $request -> service_type;
                foreach ($services as $service){
                    $service = ServiceType::find($service);
                    $data = $service->name;
                    $data2[] = $data;
                }
                $token = TokenEntry::find($id);
                $token -> claim    = 2 ;
                $token -> service_type     = implode(",", $data2);
                $token -> service_amount   = $request  -> amount;
                $token -> issue_type_id    = $request  -> issue_type_id;
                $token -> status           = $request -> status;
                $token -> save();

                $serving =  ServingTime::where([['token_entry_id',$token->id],['agent_id',Auth::user()->id]])->first();
                $serving -> status            =  $token -> status == 0 ? 0:1;
                $serving -> agent_id          = Auth::user()->id;
                $serving -> service_point_id  = Auth::user()->service_point;
                $serving -> save();

                if ($token -> status == 0){
                    Session::flash('store_data', 'Issue Solved Successfully');
                }else{
                    Session::flash('store_data', 'Issue Unsuccessful');
                }

                return redirect()->route('manager-agent-dashboard');
            }
        }

    }

    public function virtualTokenServed(Request $request,$id){
        // $service = ServiceType::find($request -> service_type);
        $services = $request -> service_type;
        foreach ($services as $service){
            $service = ServiceType::find($service);
            $data = $service->name;
            $data2[] = $data;
        }
        $token = TokenEntry::find($id);
        $token -> claim            = 2;
        $token -> service_type     = implode(",", $data2);
        $token -> service_amount   = $request  -> amount;
        $token -> issue_type_id    = $request  -> issue_type_id;
        $token -> status           = $request -> status;
        $token -> save();

        $serving =  ServingTime::where('token_entry_id',$token->id)->first();
        $serving -> status            =  $token -> status == 0 ? 0:1;
        $serving -> agent_id          = Auth::user()->id;
        $serving -> service_point_id  = Auth::user()->service_point;
        $serving -> save();

        if ($token -> status == 0){
            Session::flash('store_data', 'Issue Solved Successfully');
        }else{
            Session::flash('store_data', 'Issue Unsuccessful');
        }

        return redirect()->route('manager-agent-dashboard');
    }

    public function receiveMessage($id){
        $token = TokenEntry::where('id',$id)->get();
        return response()->json($token);
    }




}
