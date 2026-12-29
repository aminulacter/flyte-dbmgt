<?php

namespace App\Http\Controllers;

use App\Models\ServiceType;
use App\Models\User;
use App\Services\DocumentStoreService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class UberUserController extends Controller
{
    public function addUser(){
        return view('uber.user.adduser');
    }
    public function listUser(){
       $this->data['allUser'] = User::with('servicepoint')->get();
       //return response()->json(['data'=>$this->data],200);
        return view('uber.user.listuser',$this->data);
    }

    public function saveUser(Request $request){
        if ($request->id){
            $validatedData = $request->validate([
                'first_name' => 'required',
                'last_name' => 'required',
                'email' => ['required', Rule::unique('users')->ignore($request->id)],
                'mobile' => ['required', Rule::unique('users')->ignore($request->id)],
                'user_type' => 'required',
                'user_role' => 'required|same:user_type',
            ]);
        }else{
            $validatedData = $request->validate([
                'first_name' => 'required',
                'last_name' => 'required',
                'email' => ['required', Rule::unique('users')->ignore($request->id)],
                'password' => 'required',
                'confirm_password' => 'required|same:password',
                'mobile' => ['required', Rule::unique('users')->ignore($request->id)],
                //'photo' => 'required|mimes:jpeg,png,jpg,gif,svg|max:1024',
                'user_type' => 'required',
                'user_role' => 'required|same:user_type',
            ]);
        }
        if ($validatedData) {
            if (!empty($request->id)) {
                $user = User::find($request->id);
            } else {
                $user = new User();
            }
            $user -> first_name       = $request -> first_name;
            $user -> last_name        = $request -> last_name;
            $user -> email            = $request -> email;
            if (!empty($request -> password)){
                $user -> password         = Hash::make($request -> password);
            }
            if (!empty($request -> confirm_password)){
                $user -> confirm_password = Hash::make($request -> confirm_password);
            }

            $user -> mobile           = $request -> mobile;
            if ($request->file('photo')){
                @unlink(public_path('uberimage/'.$user -> photo));
                $user -> photo            = DocumentStoreService::docStore($request->file('photo'));
            }
            $user -> user_type        = $request -> user_type;
            $user -> user_role        = $request -> user_role;
            $user -> save();
        }
        if ($request->id) {
            Session::flash('store_data', 'Data Updated Successfully');
        } else {
            Session::flash('store_data', 'Data Added Successfully');
        }
        return redirect()->route('list-user');


    }

    public function editUser($id)
    {
        $this->data['edit'] = 'edit';
        $this->data['SingleUser'] = User::find($id);
        return view('uber.user.adduser', $this->data);
    }

    public function editStatus($id)
    {
        $data = User::find($id);
        $data->status = $data->status ? 0 : 1;
        $data->save();
        if ($data) {
            Session::flash('store_data', 'Status Changed Successfully');
        }
        return redirect()->back();

    }

    public function deleteUser($id)
    {
        $user = User::find($id);
        @unlink(public_path('uberimage/'.$user -> photo));
        $user -> delete();
        return redirect()->back();
    }
}
