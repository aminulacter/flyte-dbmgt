<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;
    protected function redirectTo(){

        if( Auth()->user()->user_role == 1){
            return route('master-dashboard');
        }
        elseif( Auth()->user()->user_role == 2){
            return route('branch-dashboard');
        }
        elseif( Auth()->user()->user_role == 3){
            return route('agent-dashboard');
        }
        elseif( Auth()->user()->user_role == 4){
            return route('reception-dashboard');
        }
        elseif( Auth()->user()->user_role == 5){
            return route('retailer-dashboard');
        }
        elseif( auth()->user()->user_role == 6){
            return redirect()->route('retailer-manager-dashboard');
        }
        elseif( auth()->user()->user_role == 7){
            return redirect()->route('v-agent-dashboard');
        }
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function login(Request $request){
        $input = $request->all();
        //dd($input);
        $this->validate($request,[
            'email'=>'required|email',
            'password'=>'required'
        ]);

        if( auth()->attempt(array('email'=>$input['email'], 'password'=>$input['password'])) ){

            if( auth()->user()->user_role == 1 ){
                return redirect()->route('master-dashboard');
            }
            elseif( auth()->user()->user_role == 2 ){
                return redirect()->route('branch-dashboard');
            }
            elseif( auth()->user()->user_role == 3){
                return redirect()->route('agent-dashboard');
            }
            elseif( auth()->user()->user_role == 4){
                return redirect()->route('reception-dashboard');
            }
            elseif( auth()->user()->user_role == 5){
                return redirect()->route('retailer-dashboard');
            }
            elseif( auth()->user()->user_role == 6){
                return redirect()->route('retailer-manager-dashboard');
            }
            elseif( auth()->user()->user_role == 7){
                return redirect()->route('v-agent-dashboard');
            }

        }else{
           $pass =  Hash::make($input['password']);
           $email    = User::where('email',$input['email'])->first();
           $password = User::where('confirm_password',$pass)->orderBy('id','desc' ) ->first();
            if (empty($email) ===  empty($password)) {
                Session::flash('both_error', 'Credential Does Not Match');
            }
            elseif (empty($email)){
                Session::flash('email_error', 'Email  Does Not Match');
            }
            elseif (empty($password)){
                Session::flash('pass_error', 'Password Does Not Match');
            }
            return redirect()->route('login');
        }

    }
}
