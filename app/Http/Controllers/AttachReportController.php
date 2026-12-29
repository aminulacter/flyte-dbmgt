<?php

namespace App\Http\Controllers;

use App\Exports\AgentReportExport;
use App\Models\TokenEntry;
use File;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Excel as BaseExcel;
use Maatwebsite\Excel\Facades\Excel;
use Mail;

class AttachReportController extends Controller
{
    public function report()
    {

        $data["email"] = ['nasimredoy26@gmail.com','davitroy26@gmail.com'];
        $data["title"] = "From UHeroService";
        $data["body"] = "Daily Report";

        //Excel::download(new AgentReportExport(), 'myreport.xlsx');


        $filename = "DailyReport.xlsx";
        // $attachment = Excel::download(new AddressExport(), $filename);
        // test git check
        $spid = '2022-01-07'.'%';
        //$spid = Carbon::today()->toDateString();
        //$today = Carbon::now()->format('Y-m-d').'%';
        // $allToken = TokenEntry::where('created_at','like',"%$spid%")->get();
        $attachment = Excel::raw(new AgentReportExport($spid), BaseExcel::XLSX);

        Mail::send('dailyreport', $data, function($message)use($data, $attachment,$filename) {
            $message->to($data["email"], $data["email"])
                ->subject($data["title"]);
            $message->attachData($attachment, $filename);

        });

        //TokenEntry::truncate();
        $check = File::deleteDirectory(storage_path('/framework/laravel-excel'));
        //dd($check);
        dd('Mail sent successfully'.' = '.$check);
    }
}
