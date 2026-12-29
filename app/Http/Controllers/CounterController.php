<?php

namespace App\Http\Controllers;

use App\Models\Counter;
use App\Models\TokenEntry;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class CounterController extends Controller
{
    public function addCounter(){
        $camp_id = Auth::user()->service_point == 0 ? rand() : Auth::user()->service_point;
        $this->data['allUser'] = User:: where([['service_point',$camp_id],['status',0],['counter',0]])
            ->select('id','first_name','last_name','user_role')->get();
        $this->data['allCounter'] = Counter::where('service_point',Auth::user()->service_point)->get();
        return view('uber.branchDashboard.counter.addCounter',$this->data);
    }

    public function listCounter(){
        $this->data['allCounter'] = Counter::where('service_point',Auth::user()->service_point)->get();
        return view('uber.branchDashboard.counter.listCounter',$this->data);
    }

    public function saveCounter(Request $request){

        $validatedData = $request->validate([
            'counter_name' => 'required',
            'counter_agent' => 'required'
        ]);
        if ($validatedData){
           $name = Counter::where([['counter_name',$request ->  counter_name],['service_point',Auth::user()-> service_point]])->first();
           if (empty($name)){
               $counter = new Counter();
               $counter -> counter_name  =  $request ->  counter_name;
               $counter -> counter_agent =  $request ->  counter_agent;
               $counter -> service_point = Auth::user()-> service_point;
               $counter -> save();

               $user = User::where('id', $counter -> counter_agent)->first();
               $user -> counter = $counter -> id;
               $user -> save();

               Session::flash('store_data', 'Counter Added Successfully');
               return redirect()->route('list-counter');
           }else{
               Session::flash('store_data', 'The counter name has already been taken.');
               return redirect()->back();
           }

        }
    }

    public function editCounter($id){

        $this->data['counter'] = Counter::find($id);
        $this->data['allUser'] = User:: where([['service_point',Auth::user()->service_point],['status',0]])->whereIn('counter',[0,$id])
             ->select('id','first_name','last_name','user_role')->get();

        return view('uber.branchDashboard.counter.editCounter',$this->data);
    }

    public function updateCounter(Request $request,$id){
        $validatedData = $request->validate([
            //'counter_name' => ['required', Rule::unique('counters')->ignore($id)],
            'counter_name' => 'required',
            'counter_agent' => 'required'
        ]);
        if ($validatedData){
            $counter = Counter::find($id);
            //Reset Counter Agent
            $resetSingleUserCounter = User::where([['service_point',$counter->service_point],['counter',$counter->id]])->first();
            $resetSingleUserCounter -> counter = 0;
            $resetSingleUserCounter -> save();

            //Update Counter
            $counter -> counter_name =  $request ->  counter_name;
            $counter -> counter_agent = $request ->  counter_agent;
            $counter -> save();

            if ($counter -> id){

                //Reset Counter Agent
                /*
                $alluser = User::where('service_point',$counter->service_point)->get();
                foreach ($alluser as $user){
                    $us = User::find($user->id);
                    $us -> counter = 0;
                    $us -> save();
                }
                */

                //Assign Counter Agent
                $agent = User::where('id',$request ->  counter_agent)->first();
                $agent -> counter = $counter -> id;
                $agent -> save();
            }
            Session::flash('store_data', 'Counter Update Successfully');
            return redirect()->route('list-counter');

        }
    }

    public function statusCounter($id){
        $data = Counter::find($id);
        $data->status = $data->status ? 0 : 1;
        $data->save();
        if ($data) {
            Session::flash('store_data', 'Status Changed Successfully');
        }
        return redirect()->back();
    }

    public function deleteCounter($id){
        $data = Counter::find($id);
        $user = User::where('id',$data->counter_agent)->first();
        if (!empty($user)) {
            $user -> counter = 0;
            $user -> save();
        }
        $data -> delete();
        Session::flash('store_data', 'Counter Delete Successfully');
        return redirect()->route('list-counter');
    }

    public function displayCounter(){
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
