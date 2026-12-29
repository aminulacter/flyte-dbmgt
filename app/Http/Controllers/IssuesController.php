<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Validator;

class IssuesController extends Controller
{
    public function addIssue(){
        return view('uber.issue.addIssue');
    }

    public function listIssue(){
        $this->data['allIssue'] = Issue::all();
        //return response()->json($this->data);
        return view('uber.issue.listIssue',$this->data);

    }
    public function listDynamic(){
       //$allIssue = Issue::orderBy('id','DESC')->get();
        //return response()->json($allIssue);
        return view('testdynamic');
    }
    public function listDynamicView(){
        $allIssue = Issue::orderBy('id','DESC')->where('status',0)->get();
        return response()->json($allIssue);

    }

    public function saveIssue(Request $request){
        $validatedData = $request->validate([
            'name' => ['required',Rule::unique('issues')->ignore($request->id), 'max:255'],
            'description' => ['required','max:250'],
        ]);
        if ($validatedData){
            if (!empty($request->id)){
                $issue = Issue::find($request->id);
            }else{
                $issue = new Issue();
            }
            $issue -> name = $request -> name;
            $issue -> user_id = Auth::user()->id;
            $issue -> description = $request -> description;
            $issue -> status = $request -> status;
            $issue -> save();
        }
        if ($request->id) {
            Session::flash('store_data','Data Updated Successfully');
        }else{
            Session::flash('store_data','Data Added Successfully');
        }
        return redirect()->route('list-issue');
        //return redirect()->back();

    }
    public function editIssue($id){
      $this->data['edit'] = 'edit';
      $this->data['SingleIssue'] = Issue::find($id);
      return view('uber.issue.addIssue',$this->data);
    }
    public function editStatus($id){
        $data =  Issue::find($id);
        $data ->status = $data -> status ? 0:1;
        $data -> save();
        if ($data) {
            Session::flash('store_data','Status Changed Successfully');
        }
        return redirect()->back();

    }
    public function deleteIssue($id){
        Issue::find($id)->delete();
        return redirect()->back();
    }
}
