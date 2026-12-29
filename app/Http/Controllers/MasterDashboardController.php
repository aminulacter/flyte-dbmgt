<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MasterDashboardController extends Controller
{
    public function dashboard(){
       return view('uber.dashboard.home');
    }
}
