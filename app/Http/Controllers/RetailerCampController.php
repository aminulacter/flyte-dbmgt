<?php

namespace App\Http\Controllers;

use App\Models\Counter;
use App\Models\RetailerCamp;
use App\Models\RetailerPoint;
use App\Models\ServicePoint;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class RetailerCampController extends Controller
{
    public function addRetailerCamp(){
        $this->data['allUser'] = User:: where([['retailer_camp',0],['status',0]])
            ->select('id','first_name','last_name','user_role')
            ->get();
        return view('uber.retailer.addretailer',$this->data);
    }
    public function listRetailerCamp(){
        $this->data['RetailerCamp']  = RetailerCamp::with('campUser')->get();
        return view('uber.retailer.listretailer',$this->data);
    }

    public function saveRetailerCamp(Request $request){
        $validatedData = $request->validate([
            'retailer_camp_name' => ['required', Rule::unique('retailer_camps')->ignore($request->id)],
            'retailer_camp_des' => 'required',
            'agent' => 'required',
            'manager' => 'required',
        ]);
        if ($validatedData) {
            $camp = new RetailerCamp();
            $camp -> user_id    = Auth::user()->id;
            $camp -> retailer_camp_name = $request -> retailer_camp_name;
            $camp -> retailer_camp_des  = $request -> retailer_camp_des;
            $camp -> save();

            if ($camp->id){

                //Manager
                $manager = User::find($request->manager);
                $manager -> retailer_camp = $camp -> id;
                $manager -> save();

                //Service Agent
                $agents = $request->agent;
                foreach ($agents as $agnt){
                    $agent = User::find($agnt);
                    $agent -> retailer_camp = $camp -> id;
                    $agent -> save();
                }
            }
        }

        Session::flash('store_data', 'Data Added Successfully');
        return redirect()->route('list-retailer-camp');
    }

    public function editRetailerCamp($id)
    {
        $this->data['point'] = RetailerCamp::find($id);
        $this->data['allUser'] = User::whereIn('retailer_camp', [0,$id])
            ->where([['status',0]])
            ->select('id','first_name','last_name','user_role','retailer_camp')
            ->get();

        return view('uber.retailer.editRetailerCamp', $this->data);
    }

    public function updateRetailerCamp(Request $request , $id){
        $validatedData = $request->validate([
            'retailer_camp_name' => ['required', Rule::unique('retailer_camps')->ignore($request->id)],
            'retailer_camp_des' => 'required',
            'agent' => 'required',
            'manager' => 'required',
        ]);
        if ($validatedData) {
            $camp =  RetailerCamp::find($id);
            $camp -> user_id    = Auth::user()->id;
            $camp -> retailer_camp_name = $request -> retailer_camp_name;
            $camp -> retailer_camp_des  = $request -> retailer_camp_des;
            $camp -> save();

            if ($camp->id){

                //Detach  All User
                $allServicePointUser = User::where('retailer_camp',$camp->id)->get();
                foreach ($allServicePointUser as $user){
                    $point = User::find($user->id);
                    $point -> retailer_camp = 0;
                    $point -> save();
                }

                //Manager
                $manager = User::find($request->manager);
                $manager -> retailer_camp = $camp -> id;
                $manager -> save();

                //Service Agent
                $agents = $request->agent;
                foreach ($agents as $agnt){
                    $agent = User::find($agnt);
                    $agent -> retailer_camp = $camp -> id;
                    $agent -> save();
                }
            }
        }

        Session::flash('store_data', 'Data Updated Successfully');
        return redirect()->route('list-retailer-camp');
    }

    public function editRetailerCampStatus($id)
    {
        $data = RetailerCamp::find($id);
        $data->status = $data->status ? 0 : 1;
        $data->save();
        if ($data) {
            Session::flash('store_data', 'Status Changed Successfully');
        }
        return redirect()->back();

    }

    public function deleteRetailerCamp($id)
    {

        $servicePoint = RetailerCamp::find($id);
        $allServicePointUser = User::where('retailer_camp',$servicePoint->id)->get();
        foreach ($allServicePointUser as $user){
            $point = User::find($user->id);
            $point -> retailer_camp = 0;
            $point -> retailer_point = 0;
            $point -> save();
        }
        $allCounter = RetailerPoint::where('retailer_camp_id',$servicePoint->id)->get();
        foreach ($allCounter as $counter){
            $count = RetailerPoint::find($counter->id);
            $count  -> delete();
        }
        $servicePoint -> delete();
        return redirect()->back();
    }

    public function agentRemovedRetailerCamp($id){
        $point = User::find($id);
        $point -> retailer_camp = 0;
        $point -> retailer_point = 0;
        $point -> save();
        $count = RetailerPoint::where('retailer_point_agent',$id)->first();
        if (!empty($count)){
            $count -> delete();
        }
        if ($point) {
            Session::flash('store_data', 'Agent Removed Successfully');
        }
        return redirect()->back();
    }
}
