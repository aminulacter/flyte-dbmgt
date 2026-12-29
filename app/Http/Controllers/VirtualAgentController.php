<?php

namespace App\Http\Controllers;

use App\Models\ServiceType;
use App\Models\ServingTime;
use App\Models\TokenEntry;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use DateTime;

class VirtualAgentController extends Controller
{
    public function agentDashboard(){
        //return 'virtual agent dd';
        $this->data['agent'] = User::where('id',Auth::user()->id)->first();
        return view('uber.virtualAgent.agentDashboard',$this->data);
    }
    public function agentQueueToken(){
        $queueToken = TokenEntry::whereDate('created_at', Carbon::today())->where([['v_agent_id','va01'],['claim',0]])
            ->get();
        return response()->json($queueToken);
    }
    public function agentTokenList(){
        $this->data['allToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['v_agent_id',Auth::user()->id]])
            ->get();
        return view('uber.virtualAgent.tokenList',$this->data);
    }
    public function performance(){
        $this->data['allToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['v_agent_id',Auth::user()->id]])
            ->count();

        $this->data['solveToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['v_agent_id',Auth::user()->id],['status',0]])
            ->count();


        $this->data['unSolveToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',Auth::user()->id],['service_point_id',Auth::user()->service_point],['status',1]])
            ->count();
        $this->data['totalAmount'] = TokenEntry::where([['agent_id',Auth::user()->id],['service_point_id',Auth::user()->service_point],['status',0]])
            ->whereDate('created_at', Carbon::today())
            ->sum('service_amount');


        $totalNumberOfSeconds = ServingTime::whereDate('created_at', Carbon::today())
            ->where([['v_agent_id',Auth::user()->id]])
            ->get()
            ->map(function ($user) {
                //return $user->v_end->getTimestamp() - $user->v_start->getTimestamp();
                return  (new DateTime($user->v_end))->getTimestamp() - (new DateTime($user->v_start))->getTimestamp();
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

        return view('uber.virtualAgent.performance',$this->data);
    }

    public function tokenServicing($id){
        $token = TokenEntry::find($id);
       // $token -> claim    = 0 ;
        $token -> v_agent       = 'start';
        $token -> v_agent_id = Auth::user()->id;
        $token -> save();

        $serving =  ServingTime::where([['token_entry_id',$token->id]])->first();
        $serving -> token_entry_id    = $token -> id;
        $serving -> v_agent_id        = Auth::user()->id;
        $serving -> v_start           = Carbon::now();
        $serving -> service_point_id  = rand();
        $serving -> save();

        return view('uber.virtualAgent.servicingToken',compact(['token',$token]));
    }
    public function tokenServed(Request $request,$id){
        $token = TokenEntry::find($id);
       // $token -> claim         = 2 ;
        $token -> service_type  = $request -> service_type;
        $token -> v_agent       = $request -> v_agent;
        $token -> save();

        $serving =  ServingTime::where([['token_entry_id',$token->id],['v_agent_id',Auth::user()->id]])->first();
        $serving -> v_agent_id        = Auth::user()->id;
        $serving -> v_end             = Carbon::now();
        $serving -> service_point_id  = rand();
        $serving -> save();
        if ($token -> claim    = 2) {
            Session::flash('store_data', 'Data Passed Successfully');
        }

        return redirect()->route('v-agent-dashboard');
    }

    public function sendMessage(){
        $queueToken = TokenEntry::where('id',135)->get();
        return response()->json($queueToken);
    }
}
