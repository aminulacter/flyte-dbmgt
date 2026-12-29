<?php

namespace App\Http\Controllers;

use App\Models\ServiceType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class ServiceTypeController extends Controller
{
    public function addService()
    {
        return view('uber.service.addservice');
    }

    public function listService()
    {
        $this->data['allService'] = ServiceType::all();
        return view('uber.service.listservice', $this->data);
    }

    public function saveService(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', Rule::unique('service_types')->ignore($request->id), 'max:255'],
            'amount' => 'required',
            'description' => ['required', 'max:250'],
        ]);
        if ($validatedData) {
            if (!empty($request->id)) {
                $issue = ServiceType::find($request->id);
            } else {
                $issue = new ServiceType();
            }
            $issue->user_id = Auth::user()->id;
            $issue->name = $request->name;
            $issue->amount = $request->amount;
            $issue->description = $request->description;
            $issue->status = $request->status;
            $issue->save();
        }
        if ($request->id) {
            Session::flash('store_data', 'Data Updated Successfully');
        } else {
            Session::flash('store_data', 'Data Added Successfully');
        }
        return redirect()->route('list-service');


    }

    public function editService($id)
    {
        $this->data['edit'] = 'edit';
        $this->data['SingleService'] = ServiceType::find($id);
        return view('uber.service.addservice', $this->data);
    }

    public function editStatus($id)
    {
        $data = ServiceType::find($id);
        $data->status = $data->status ? 0 : 1;
        $data->save();
        if ($data) {
            Session::flash('store_data', 'Status Changed Successfully');
        }
        return redirect()->back();

    }

    public function deleteService($id)
    {
        ServiceType::find($id)->delete();
        return redirect()->back();
    }
}
