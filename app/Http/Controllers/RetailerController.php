<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\ServiceType;
use App\Models\ServingTime;
use App\Models\TokenEntry;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class RetailerController extends Controller
{

    public function retailerDashboard(){
        $this->data['allToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',Auth::user()->id],['retailer_camp_id',Auth::user()->retailer_camp]])
            ->count();
        $this->data['retailerAllToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',Auth::user()->id],['retailer_camp_id',Auth::user()->retailer_camp]])
            ->get();

        $this->data['solveToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',Auth::user()->id],['retailer_camp_id',Auth::user()->retailer_camp],['status',0]])
            ->count();
        $this->data['unSolveToken'] = TokenEntry::whereDate('created_at', Carbon::today())
            ->where([['agent_id',Auth::user()->id],['retailer_camp_id',Auth::user()->retailer_camp],['status',1]])
            ->count();
        $this->data['totalAmount'] = TokenEntry::where([['agent_id',Auth::user()->id],['retailer_camp_id',Auth::user()->retailer_camp],['status',0]])
            ->whereDate('created_at', Carbon::today())
            ->sum('service_amount');

        $totalNumberOfSeconds = ServingTime::whereDate('created_at', Carbon::today())
            ->where([['agent_id',Auth::user()->id],['retailer_camp_id',Auth::user()->retailer_camp]])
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

        $tokenList = ($this->data['allToken']==0)?1:$this->data['allToken'];
        $avgSecWithToken = $totalNumberOfSeconds / $tokenList;

        $avg_s = $avgSecWithToken%60;
        $avg_m = floor(($avgSecWithToken%3600)/60);
        $avg_h = floor(($avgSecWithToken%86400)/3600);

       /*
        if( $avg_h == 0 && $avg_m >= 0 ){
            $this->data['avgServingTime'] = $avg_m.':'.$avg_s;
        }elseif ($avg_h == 0 && $avg_m == 0 ){
            $this->data['avgServingTime'] = '0';
        }
        else{
            $this->data['avgServingTime'] = $avg_h.':'.$avg_m.':'.$avg_s;
        }
       */
        $this->data['avgServingTime'] = $avg_h.' h : '.$avg_m.' m : '.$avg_s.' s';

        return view('uber.retailer.retailerDashboard',$this->data);
    }


    public function tokenList(){
        return view('uber.retailer.tokenList');
    }
    public function tokenEntry(){
        $agent = User::with('retailercamp')->where('id',Auth::user()->id)->first();
        if ($agent->status == 1  || $agent->retailer_camp == 0 || $agent->retailer_point == 0 || $agent -> retailercamp -> status  == 1 || $agent->retailerpoint -> status  == 1 ){
            Session::flash('store_data', 'You Have No Permission For Token Entry');
            return redirect()->route('retailer-dashboard');
        }else{
            $this->data['allIssueType'] = Issue::where('status',0)->get();
            return view('uber.retailer.entryToken',$this->data);
        }

    }

    public function tokenSave(Request $request){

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
            $tokenNumber = TokenEntry::where('retailer_camp_id',Auth::user()->retailer_camp)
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
            $token_entry -> service_point_id  = 0;
            $token_entry -> retailer_camp_id  = Auth::user()->retailer_camp;
            $token_entry -> retailer_point_id = Auth::user()->retailer_point;
            $token_entry -> save();

            Session::flash('store_data', 'Token Added Successfully');
            return redirect()->route('retailer-queue-token');
        }

    }


    public function issueList(){
        return view('uber.retailer.retailerIssueType');
    }
    public function queueList(){
        $this->data['altoken'] = TokenEntry::where([['retailer_camp_id',Auth::user()->retailer_camp],['retailer_point_id',Auth::user()->retailer_point]])
            ->whereDate('created_at', Carbon::today())
            ->orderBy('id','desc')
            ->get();
        if (count($this->data['altoken']) != 0){
            return view('uber.retailer.queueList',$this->data);
        }else{
            Session::flash('store_data', 'Please Entry Token First');
            return redirect()->route('retailer-dashboard');
        }

    }
    public function serving($id){
        $token = TokenEntry::find($id);
        
        $token -> claim    = 0;
        $token -> agent_id = Auth::user()->id;
        $token -> save();

        $serving = new ServingTime();
        $serving -> token_entry_id    = $token -> id;
        $serving -> agent_id          = Auth::user()->id;
        $serving -> retailer_camp_id  = Auth::user()->retailer_camp;
        $serving -> service_point_id  = 0;
        $serving -> save();

        $service = ServiceType::all();
        
        // return view('uber.retailer.serving',compact(['token',$token],['service',$service]));
        return view('uber.retailer.serving', compact('token', 'service'));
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
                $token -> v_agent_id = 'va01';
                $token -> claim    = 0;
                $token -> save();
                $service = ServiceType::all();
                return view('uber.retailer.virtualServicingToken',compact(['token',$token],['service',$service]));
            }else{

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
                $token -> status           = $request -> status;
                $token -> save();

                $serving =  ServingTime::where([['token_entry_id',$token->id],['agent_id',Auth::user()->id]])->first();
                $serving -> status            =  $token -> status == 0 ? 0:1;
                $serving -> save();
                if ($token -> status == 0){
                    Session::flash('store_data', 'Issue Solved Successfully');
                }else{
                    Session::flash('store_data', 'Issue Unsuccessful');
                }

                return redirect()->route('retailer-dashboard');
            }
        }

    }

    public function retailerVirtualTokenServed(Request $request,$id){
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
        $token -> status           = $request -> status;
        $token -> save();

        $serving =  ServingTime::where('token_entry_id',$token->id)->first();
        $serving -> status            =  $token -> status == 0 ? 0:1;
        $serving -> save();

        if ($token -> status == 0){
            Session::flash('store_data', 'Issue Solved Successfully');
        }else{
            Session::flash('store_data', 'Issue Unsuccessful');
        }

        return redirect()->route('retailer-dashboard');
    }
    public function receiveMessage($id){
        $token = TokenEntry::where('id',$id)->get();
        return response()->json($token);
    }
}
