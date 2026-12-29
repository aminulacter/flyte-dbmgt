<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\DocumentStoreService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function viewProfile(){
       return view('uber.profile.viewProfile');
    }
    public function editProfile(){
        $this->data['profile'] = User::find(Auth::user()->id);
        return view('uber.profile.editProfile',$this->data);
    }

    public function updateProfile(Request $request){
        //return $request ->all();
        $validatedData = $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => ['required', Rule::unique('users')->ignore($request->id)],
            'mobile' => ['required', Rule::unique('users')->ignore($request->id)],
            //'email' => 'required|unique:users,email',
            //'mobile' => 'required|unique:users,mobile',
            //'photo' => 'required|mimes:jpeg,png,jpg,gif,svg|max:1024',
        ]);

        if ($validatedData) {
            $user = User::find(Auth::user()->id);
            $user -> first_name       = $request -> first_name;
            $user -> last_name        = $request -> last_name;
            $user -> email            = $request -> email;
            $user -> mobile           = $request -> mobile;
            if ($request->file('photo')){
                @unlink(public_path('uberimage/'.$user -> photo));
                $user -> photo            = DocumentStoreService::docStore($request->file('photo'));
            }
            $user -> save();
        }
        Session::flash('store_data', 'Data Updated Successfully');
        return redirect()->route('view-profile');


    }
    public function index(){
        return 'hello';
    }
}
