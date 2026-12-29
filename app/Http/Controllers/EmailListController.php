<?php

namespace App\Http\Controllers;

use App\Exports\AgentReportExport;
use App\Exports\TokenEntryReportExport;
use App\Models\EmailList;
use App\Models\TokenEntry;
use File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Excel as BaseExcel;
use Maatwebsite\Excel\Facades\Excel;
use Mail;


class EmailListController extends Controller
{
    public function getEmail()
    {
        $this->data['emails'] = EmailList::all();
        return view('uber.setting.emailList', $this->data);
    }
    public function saveEmail(Request $request)
    {
        $data = new EmailList();
        $data->ename = $request->ename;
        $data->save();
        if ($data) {
            Session::flash('store_data', 'Email Save Successfully');
        }
        return redirect()->back();
    }
    public function deleteEmail($id)
    {
        EmailList::find($id)->delete();
        Session::flash('store_data', 'Email remove successfully');
        return redirect()->back();
    }
    public function statusEmail($id)
    {
        $data =  EmailList::find($id);
        $data->status = $data->status ? 0 : 1;
        $data->save();

        Session::flash('store_data', 'Status changed successfully');
        return redirect()->back();
    }

    public function sendEmail(Request $request)
    {
        $date = $request->edate;
        // return Excel::download(
        //     new TokenEntryReportExport($date), 
        //     'token_entry_report.xlsx',
        //    Excel::XLSX);
        $fromDate = $request->from_date;
        $toDate = $request->to_date;

        $headers =  [
            'SL',
            'Service/Retailer Point',
            'Driver Name',
            'Driver Phone',
            'Vehicle No',
            'Agent',
            'Virtual Agent',
            'Message',
            'Reply',
            'Issue Type',
            'Service Type',
            'Amount',
            'Entry',
            'Claim',
            'Start',
            'Submit',
            'Status',
        ];

        // Example array (replace this with your data)
        $data = (new TokenEntryReportExport($fromDate, $toDate))->collection()->toArray();

        // Set headers for download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="token_entry_report.csv"');

        // Open output stream
        $output = fopen('php://output', 'w');
        fputcsv($output, $headers);
        // Loop through array and write to CSV
        foreach ($data as $row) {
            fputcsv($output, $row);
        }

        // Close output
        fclose($output);
        exit;

        $spid = $request->edate . '%';

        $allToken =  TokenEntry::where('created_at', 'like', "%$spid%")->get();


        /*
         * Active Email List
         */

        $myemail =   EmailList::where('status', 0)->get();

        foreach ($myemail as $ml) {
            $activeMail = $ml->ename;
            $activeMail2[] = $activeMail;
        }
        if (count($allToken) != 0) {
            //$data["email"] = ['nasimredoy26@gmail.com','davitroy26@gmail.com'];
            $data["email"] = $activeMail2;
            $data["title"] = "From BDQMGT Service";
            $data["body"] = "Token Report";
            //$filename = "TokenReport.xlsx";
            //$filename = "TokenReport(".date('d-m-Y').").xlsx";
            $filename = "TokenReport(" . $request->edate . ").xlsx";
            $attachment = Excel::raw(new AgentReportExport($spid), BaseExcel::XLSX);
            /*
             * Send Mail
             */
            Mail::send('dailyreport', $data, function ($message) use ($data, $attachment, $filename) {
                $message->to($data["email"], $data["email"])
                    ->subject($data["title"]);
                $message->attachData($attachment, $filename);
            });
            /*
             * Delete Data
             */

            foreach ($allToken as $token) {
                DB::table('serving_times')->where('token_entry_id', $token->id)->delete();
                DB::table('token_entries')->where('id', $token->id)->delete();
            }


            File::deleteDirectory(storage_path('/framework/laravel-excel'));
            Session::flash('store_data', 'Email Send Successfully');
        } else {
            Session::flash('store_data', 'No Data Found');
        }
        return redirect()->back();
    }

   
}
