<?php

namespace App\Http\Controllers;

use App\Models\Counter;
use App\Models\ServicePoint;
use App\Models\User;
use App\Services\DocumentStoreService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class ServicePointController extends Controller
{
    public function addServicePoint(){
        $this->data['allUser'] = User:: where([['service_point',0],['status',0]])
            ->select('id','first_name','last_name','user_role')->get();
        return view('uber.servicePoint.addservicePoint',$this->data);
    }
    public function listServicePoint(){
        $this->data['servicePoint']  = ServicePoint::with('servicePointUser')->get();
        //return response()->json(['data' => $this->data]);
        return view('uber.servicePoint.listservicePoint',$this->data);
    }

    public function saveServicePoint(Request $request){
        $validatedData = $request->validate([
            'point_name' => ['required', Rule::unique('service_points')->ignore($request->id)],
            'point_des' => 'required',
            'reception' => 'required',
            'agent' => 'required',
            'manager' => 'required',
        ]);
        if ($validatedData) {
            $service_point = new ServicePoint();
            $service_point -> user_id    = Auth::user()->id;
            $service_point -> point_name = $request -> point_name;
            $service_point -> point_des  = $request -> point_des;
            $service_point -> save();

            if ($service_point->id){

                //Receptionist
                $receptionist = User::find($request->reception);
                $receptionist -> service_point = $service_point -> id;
                $receptionist -> save();

                //Manager
                $manager = User::find($request->manager);
                $manager -> service_point = $service_point -> id;
                $manager -> save();

                //Service Agent
                $agents = $request->agent;
                foreach ($agents as $agnt){
                    $agent = User::find($agnt);
                    $agent -> service_point = $service_point -> id;
                    $agent -> save();
                }
            }
        }

        Session::flash('store_data', 'Data Added Successfully');
        return redirect()->route('list-service-point');
    }

    public function editServicePoint($id)
    {
        $this->data['point'] = ServicePoint::find($id);
        $this->data['allUser'] = User::whereIn('service_point', [0,$id])
            ->where([['status',0]])
            ->select('id','first_name','last_name','user_role','service_point')
            ->get();

        return view('uber.servicePoint.editServicePoint', $this->data);
    }

    public function updateServicePoint(Request $request , $id){
        $validatedData = $request->validate([
            'point_name' => ['required', Rule::unique('service_points')->ignore($id)],
            'point_des' => 'required',
            'reception' => 'required',
            'agent' => 'required',
            'manager' => 'required',
        ]);
        if ($validatedData) {
            $service_point =  ServicePoint::find($id);
            $service_point -> user_id    = Auth::user()->id;
            $service_point -> point_name = $request -> point_name;
            $service_point -> point_des  = $request -> point_des;
            $service_point -> save();

            if ($service_point->id){

                //Detach  Receptionist
                $allServicePointUser = User::where('service_point',$service_point->id)->get();
                foreach ($allServicePointUser as $user){
                    $point = User::find($user->id);
                    $point -> service_point = 0;
                    $point -> save();
                }

                //Attach Receptionist
                $receptionist = User::find($request->reception);
                $receptionist -> service_point = $service_point -> id;
                $receptionist -> save();

                //Manager
                $manager = User::find($request->manager);
                $manager -> service_point = $service_point -> id;
                $manager -> save();

                //Service Agent
                $agents = $request->agent;
                foreach ($agents as $agnt){
                    $agent = User::find($agnt);
                    $agent -> service_point = $service_point -> id;
                    $agent -> save();
                }
            }
        }

        Session::flash('store_data', 'Data Updated Successfully');
        return redirect()->route('list-service-point');
    }

    public function editStatus($id)
    {
        $data = ServicePoint::find($id);
        $data->status = $data->status ? 0 : 1;
        $data->save();
        if ($data) {
            Session::flash('store_data', 'Status Changed Successfully');
        }
        return redirect()->back();

    }

    public function deleteServicePoint($id)
    {

        $servicePoint = ServicePoint::find($id);
        $allServicePointUser = User::where('service_point',$servicePoint->id)->get();
        foreach ($allServicePointUser as $user){
            $point = User::find($user->id);
            $point -> service_point = 0;
            $point -> counter = 0;
            $point -> save();
        }
        $allCounter = Counter::where('service_point',$servicePoint->id)->get();
        foreach ($allCounter as $counter){
            $count = Counter::find($counter->id);
            $count  -> delete();
        }
        $servicePoint -> delete();
        return redirect()->back();
    }
    public function agentRemoved($id){
        $point = User::find($id);
        $point -> service_point = 0;
        $point -> counter = 0;
        $point -> save();
        $count = Counter::where('counter_agent',$id)->first();
        $count -> delete();
        if ($point) {
            Session::flash('store_data', 'Agent Removed Successfully');
        }
        return redirect()->back();
    }
}
