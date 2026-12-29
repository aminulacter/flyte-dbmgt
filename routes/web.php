<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasterDashboardController;
use App\Http\Controllers\AdminDisplayController;
use App\Http\Controllers\IssuesController;
use App\Http\Controllers\RetailerController;
use App\Http\Controllers\ServicePointController;
use App\Http\Controllers\ServiceTypeController;
use App\Http\Controllers\UberUserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\CounterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\ReceptionController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RetailerManagerController;
use App\Http\Controllers\RetailerCampController;
use App\Http\Controllers\AttachReportController;
use App\Http\Controllers\VirtualAgentController;
use App\Http\Controllers\EmailListController;
use Illuminate\Support\Facades\Mail;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//CACHE CLEAR ROUTE
Route::get('/all-clear', function () {
    
    try{
        Mail::raw('Mail test from browser', function ($m) {
            $m->to('radissonshofiq@gmail.com')->subject('Mail Test');
        });
            
    }catch(\Exception $e){
        echo $e->getMessage();
    }
    

    $clearcache = Artisan::call('cache:clear');
    echo "Cache cleared<br>";

    $clearview = Artisan::call('view:clear');
    echo "View cleared<br>";

    $clearconfig = Artisan::call('config:cache');
    echo "Config cleared<br>";

    $clearconfig = Artisan::call('route:clear');
    echo "Route cleared<br>";
    echo "<br>";
    echo "<a href='/'>Back</a>";

});
Route::get('clear',[AdminController::class,'clear'])->name('admin-clear');


Route::get('home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/testuser', [ProfileController::class, 'index'])->name('testuser');

//Daily Report
Route::get('/daily-attach-report', [AttachReportController::class,'report'])->name('daily-report-xl');


Route::get('/', function () {

    if (Auth::check()) {

        if( Auth()->user()->user_role == 1){
            return redirect()->route('master-dashboard');
        }
        elseif( Auth()->user()->user_role == 2){
            return redirect()->route('branch-dashboard');
        }
        elseif( Auth()->user()->user_role == 3){
            return redirect()->route('agent-dashboard');
        }
        elseif( Auth()->user()->user_role == 4){
            return redirect()->route('reception-dashboard');
        }
        elseif( Auth()->user()->user_role == 5){
            return redirect()->route('retailer-dashboard');
        }
        elseif( Auth()->user()->user_role == 6 ){
            return redirect()->route('retailer-manager-dashboard');
        }
        elseif(  Auth()->user()->user_role == 7 ){
            return redirect()->route('v-agent-dashboard');
        }

    }else{
        return view('auth.login');
    }

});

Route::middleware(['middleware'=>'preventBackHistory'])->group(function () {
    //Auth::routes();
    Auth::routes([

        'register' => false, // Register Routes...

        'reset' => false, // Reset Password Routes...

        'verify' => false, // Email Verification Routes...

    ]);
});



//PROFILE ROUTES
Route::group(['middleware' => 'auth'],function (){
    Route::get('/view/profile',[ProfileController::class,'viewProfile'])->name('view-profile');
    Route::get('/edit/profile',[ProfileController::class,'editProfile'])->name('edit-profile');
    Route::post('/update/profile',[ProfileController::class,'updateProfile'])->name('update-profile');
});

//ADMIN DASHBOARD & ROUTES
Route::group(['prefix'=>'admin', 'middleware'=>['isAdmin','auth','preventBackHistory']], function(){

    Route::get('/dashboard',[AdminController::class,'dashboard'])->name('master-dashboard');
    Route::get('/service-point-list',[AdminController::class,'servicePoint'])->name('admin-service-point-list');
    Route::get('/service-point-details/{id}',[AdminController::class,'singleServicePoint'])->name('admin-single-service-point-list');
    Route::get('/single-service-point-details/single-agent-details/{id}',[AdminController::class,'singleServicePointAgent'])->name('admin-single-agent');

    Route::get('/retailer-camp-list',[AdminController::class,'retailerCamp'])->name('admin-retailer-camp-list');
    Route::get('/retailer-camp-details/{id}',[AdminController::class,'singleRetailerCamp'])->name('admin-single-retailer-camp-list');
    Route::get('/single-retailer-camp-details/single-agent-details/{id}',[AdminController::class,'singleRetailerCampAgent'])->name('admin-retailer-camp-single-agent');

    Route::get('/virtual-agent-details',[AdminController::class,'virtualAgentDetails'])->name('admin-virtual-agent-details');
    Route::get('/virtual-agent/single-virtual-agent-details/{id}',[AdminController::class,'singleVirtualAgent'])->name('admin-single-virtual-agent');

    //Setting-> Website Name
    Route::get('/setting/website-name',[AdminController::class,'viewSiteName'])->name('view-site-name');
    Route::post('/setting/website-name/save/{id}',[AdminController::class,'saveSiteName'])->name('save-site-name');
    //Setting-> Email
    Route::get('/setting/email-list',[EmailListController::class,'getEmail'])->name('view-email');
    Route::post('/setting/email-list',[EmailListController::class,'saveEmail'])->name('save-email');
    Route::get('/setting/email-delete/{id}',[EmailListController::class,'deleteEmail'])->name('delete-email');
    Route::get('/setting/email-status/{id}',[EmailListController::class,'statusEmail'])->name('status-email');
    // Route::post('/setting/email-send',[EmailListController::class,'sendEmail'])->name('send-email');
    Route::match(['get', 'post'], '/setting/email-send', [EmailListController::class, 'sendEmail'])->name('send-email');



    //ISSUE TYPE
    Route::get('issue/add',[IssuesController::class,'addIssue'])->name('add-issue');
    Route::get('issue/list',[IssuesController::class,'listIssue'])->name('list-issue');
    Route::get('/issue/dynamic',[IssuesController::class,'listDynamic'])->name('list-dynamic');
    Route::get('/issue/dynamic/view',[IssuesController::class,'listDynamicView'])->name('list-dynamic-view');
    Route::post('issue/save',[IssuesController::class,'saveIssue'])->name('save-issue');
    Route::get('issue/edit/{id}',[IssuesController::class,'editIssue'])->name('edit-issue');
    Route::get('issue/status/{id}',[IssuesController::class,'editStatus'])->name('edit-issue-status');
    Route::get('issue/delete/{id}',[IssuesController::class,'deleteIssue'])->name('delete-issue');

//SERVICE TYPE
    Route::get('service-type/add',[ServiceTypeController::class,'addService'])->name('add-service');
    Route::get('service-type/list',[ServiceTypeController::class,'listService'])->name('list-service');

    Route::post('service-type/save',[ServiceTypeController::class,'saveService'])->name('save-service');
    Route::get('service-type/edit/{id}',[ServiceTypeController::class,'editService'])->name('edit-service');
    Route::get('service-type/status/{id}',[ServiceTypeController::class,'editStatus'])->name('edit-service-status');
    Route::get('service-type/delete/{id}',[ServiceTypeController::class,'deleteService'])->name('delete-service');

//SERVICE POINT
    Route::get('service-point/add',[ServicePointController::class,'addServicePoint'])->name('add-service-point');
    Route::get('service-point/list',[ServicePointController::class,'listServicePoint'])->name('list-service-point');
    Route::post('service-point/save',[ServicePointController::class,'saveServicePoint'])->name('save-service-point');
    Route::get('service-point/edit/{id}',[ServicePointController::class,'editServicePoint'])->name('edit-service-point');
    Route::put('service-point/update/{id}',[ServicePointController::class,'updateServicePoint'])->name('update-service-point');
    Route::get('service-point/status/{id}',[ServicePointController::class,'editStatus'])->name('edit-service-point-status');
    Route::get('service-point/delete/{id}',[ServicePointController::class,'deleteServicePoint'])->name('delete-service-point');
    Route::get('service-point/agent-removed/{id}',[ServicePointController::class,'agentRemoved'])->name('agent-remove-service-point');

//RETAILER
    Route::get('retailer-camp/add',[RetailerCampController::class,'addRetailerCamp'])->name('add-retailer-camp');
    Route::get('retailer-camp/list',[RetailerCampController::class,'listRetailerCamp'])->name('list-retailer-camp');
    Route::post('retailer-camp/save',[RetailerCampController::class,'saveRetailerCamp'])->name('save-retailer-camp');
    Route::get('retailer-camp/edit/{id}',[RetailerCampController::class,'editRetailerCamp'])->name('edit-retailer-camp');
    Route::put('retailer-camp/update/{id}',[RetailerCampController::class,'updateRetailerCamp'])->name('update-retailer-camp');
    Route::get('retailer-camp/status/{id}',[RetailerCampController::class,'editRetailerCampStatus'])->name('edit-retailer-camp-status');
    Route::get('retailer-camp/delete/{id}',[RetailerCampController::class,'deleteRetailerCamp'])->name('delete-retailer-camp');
    Route::get('retailer-camp/agent-removed/{id}',[RetailerCampController::class,'agentRemovedRetailerCamp'])->name('agent-remove-retailer-camp');

//USER
    Route::get('user/add',[UberUserController::class,'addUser'])->name('add-user');
    Route::get('user/list',[UberUserController::class,'listUser'])->name('list-user');
    Route::post('user/save',[UberUserController::class,'saveUser'])->name('save-user');
    Route::get('user/edit/{id}',[UberUserController::class,'editUser'])->name('edit-user');
    Route::get('user/status/{id}',[UberUserController::class,'editStatus'])->name('edit-user-status');
    Route::get('user/delete/{id}',[UberUserController::class,'deleteUser'])->name('delete-user');


});

//MANAGER DASHBOARD & ROUTES
Route::group(['prefix'=>'manager', 'middleware'=>['isManager','auth','preventBackHistory']], function(){
    Route::get('dashboard',[ManagerController::class,'branchDashboard'])->name('branch-dashboard');
    Route::get('agent/{id}',[ManagerController::class,'singleAgent'])->name('single-agent');
    Route::get('counter/add',[CounterController::class,'addCounter'])->name('add-counter');
    Route::post('counter/save',[CounterController::class,'saveCounter'])->name('save-counter');
    Route::get('counter/edit/{id}',[CounterController::class,'editCounter'])->name('edit-counter');
    Route::put('counter/update/{id}',[CounterController::class,'updateCounter'])->name('update-counter');
    Route::get('counter/delete/{id}',[CounterController::class,'deleteCounter'])->name('delete-counter');
    Route::get('counter/status/{id}',[CounterController::class,'statusCounter'])->name('status-counter');
    Route::get('counter/list',[CounterController::class,'listCounter'])->name('list-counter');
    //Route::get('display',[CounterController::class,'listCounter'])->name('list-counter');
    /*
     * work like service agent
     */
    Route::get('waiting',[ManagerController::class,'agentDashboardManager'])->name('manager-agent-dashboard');
    Route::get('queue/tokenlist',[ManagerController::class,'agentQueueTokenList'])->name('manager-agent-queue-token');
    Route::get('token/list',[ManagerController::class,'agentTokenList'])->name('manager-agent-token-list');
    Route::get('unsuccessful/token/list',[ManagerController::class,'agentUnsuccessfulTokenList'])->name('manager-agent-unsuccessful-token-list');
    Route::get('performance',[ManagerController::class,'performance'])->name('manager-agent-performance');
    Route::get('token/serving/manager/{id}',[ManagerController::class,'tokenServicing'])->name('manager-agent-token-serving');
    Route::put('token/served/{id}',[ManagerController::class,'tokenServed'])->name('manager-agent-token-served');
    Route::get('token/served/receive/message/{id}',[ManagerController::class,'receiveMessage'])->name('manager-agent-receive-message');
    Route::put('virtual/token/served/{id}',[ManagerController::class,'virtualTokenServed'])->name('manager-virtual-token-served');


});



//Branch Manager Display
Route::group(['middleware'=>['isManager','auth','preventBackHistory']], function(){
    Route::get('display',[ManagerController::class,'display'])->name('service-point-display');
    Route::get('waiting/token',[ManagerController::class,'waitingDisplay'])->name('waiting-display');
    Route::get('display/counter',[CounterController::class,'displayCounter'])->name('display-counter');
});

//Reception Display
Route::group(['middleware'=>['isReception','auth','preventBackHistory']], function(){
    Route::get('customer-display',[ReceptionController::class,'customerDisplay'])->name('customer-service-point-display');
    Route::get('customer-waiting/token',[ReceptionController::class,'customerWaitingDisplay'])->name('customer-waiting-display');
    Route::get('customer-display/counter',[ReceptionController::class,'customerDisplayCounter'])->name('customer-display-counter');
});

//AGENT DASHBOARD & ROUTES
Route::group(['prefix'=>'agent', 'middleware'=>['isAgent','auth','preventBackHistory']], function(){
    Route::get('dashboard',[AgentController::class,'agentDashboard'])->name('agent-dashboard');
    Route::get('queue/token',[AgentController::class,'agentQueueToken'])->name('agent-queue-token');
    Route::get('token/list',[AgentController::class,'agentTokenList'])->name('agent-token-list');
    Route::get('unsuccessful/token/list',[AgentController::class,'agentUnsuccessfulTokenList'])->name('agent-unsuccessful-token-list');
    Route::get('performance',[AgentController::class,'performance'])->name('agent-performance');
    Route::get('token/serving/{id}',[AgentController::class,'tokenServicing'])->name('agent-token-serving');
    Route::put('token/served/{id}',[AgentController::class,'tokenServed'])->name('agent-token-served');
    Route::get('token/served/receive/message/{id}',[AgentController::class,'receiveMessage'])->name('agent-receive-message');
    Route::put('virtual/token/served/{id}',[AgentController::class,'virtualTokenServed'])->name('virtual-token-served');

});

//VIRTUAL AGENT DASHBOARD & ROUTES
Route::group(['prefix'=>'virtual-agent', 'middleware'=>['isVirtualAgent','auth','preventBackHistory']], function(){
    Route::get('dashboard',[VirtualAgentController::class,'agentDashboard'])->name('v-agent-dashboard');
    Route::get('backend/queue/token',[VirtualAgentController::class,'agentQueueToken'])->name('v-agent-queue-token');
    Route::get('token/list',[VirtualAgentController::class,'agentTokenList'])->name('v-agent-token-list');
    Route::get('performance',[VirtualAgentController::class,'performance'])->name('v-agent-performance');
    Route::get('backend/token/serving/{id}',[VirtualAgentController::class,'tokenServicing'])->name('v-agent-token-serving');
    Route::put('token/served/{id}',[VirtualAgentController::class,'tokenServed'])->name('v-agent-token-served');

    Route::get('send/message',[VirtualAgentController::class,'sendMessage'])->name('v-send-message');
});

//RECEPTION DASHBOARD & ROUTES
Route::group(['prefix'=>'reception', 'middleware'=>['isReception','auth','preventBackHistory']], function(){
    Route::get('dashboard',[ReceptionController::class,'receptionDashboard'])->name('reception-dashboard');
    Route::get('token/issue/list',[ReceptionController::class,'receptionTokenList'])->name('reception-issue-list');
    Route::get('token/entry',[ReceptionController::class,'receptionTokenEntry'])->name('reception-token-entry');
    Route::post('token/save',[ReceptionController::class,'receptionTokenSave'])->name('reception-token-save');
});

//RETAILER DASHBOARD & ROUTES
Route::group(['prefix'=>'retailer', 'middleware'=>['isRetailer','auth','preventBackHistory']], function(){
    Route::get('dashboard',[RetailerController::class,'retailerDashboard'])->name('retailer-dashboard');
    Route::get('token/list',[RetailerController::class,'tokenList'])->name('retailer-token-list');
    Route::get('token/entry',[RetailerController::class,'tokenEntry'])->name('retailer-token-entry');
    Route::post('token/entry/save',[RetailerController::class,'tokenSave'])->name('retailer-token-save');
    Route::get('token/queue/list',[RetailerController::class,'queueList'])->name('retailer-queue-token');
    Route::get('token/serving/{id}',[RetailerController::class,'serving'])->name('retailer-token-serving');
    Route::put('token/served/{id}',[RetailerController::class,'tokenServed'])->name('retailer-token-served');
    Route::get('token/issue/list',[RetailerController::class,'issueList'])->name('retailer-issue-list');
    Route::put('virtual/token/served/{id}',[RetailerController::class,'retailerVirtualTokenServed'])->name('retailer-virtual-token-served');
    Route::get('token/served/get/message/{id}',[RetailerController::class,'receiveMessage'])->name('retailer-receive-message');


});

//RETAILER MANAGER DASHBOARD & ROUTES
Route::group(['prefix'=>'retailer-manager', 'middleware'=>['isRetailerManager','auth','preventBackHistory']], function(){
    Route::get('dashboard',[RetailerManagerController::class,'retailerManagerDashboard'])->name('retailer-manager-dashboard');
    Route::get('agent/{id}',[RetailerManagerController::class,'singleRetailAgent'])->name('single-retail-agent');
    Route::get('retailer-point/add',[RetailerManagerController::class,'addRetailerPoint'])->name('add-retailer-point');
    Route::post('retailer-point/save',[RetailerManagerController::class,'saveRetailerPoint'])->name('save-retailer-point');
    Route::get('retailer-point/edit/{id}',[RetailerManagerController::class,'editRetailerPoint'])->name('edit-retailer-point');
    Route::put('retailer-point/update/{id}',[RetailerManagerController::class,'updateRetailerPoint'])->name('update-retailer-point');
    Route::get('retailer-point/delete/{id}',[RetailerManagerController::class,'deleteRetailerPoint'])->name('delete-retailer-point');
    Route::get('retailer-point/status/{id}',[RetailerManagerController::class,'statusRetailerPoint'])->name('status-retailer-point');
    Route::get('retailer-point/list',[RetailerManagerController::class,'listRetailerPoint'])->name('list-retailer-point');
});







