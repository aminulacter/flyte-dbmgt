<?php

namespace App\Console\Commands;

use App\Exports\AgentReportExport;
use App\Models\TokenEntry;
use File;
use Illuminate\Console\Command;
use Maatwebsite\Excel\Excel as BaseExcel;
use Maatwebsite\Excel\Facades\Excel;
use Mail;

class SendEmailCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sendemail:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        \Log::info("Cron is working fine!");

        $data["email"] = "nasimredoy26@gmail.com";
        $data["title"] = "From TEST Flyte Solutions";
        $data["body"] = "Daily Report";

        Excel::download(new AgentReportExport(), 'myreport.xlsx');

        $filename = "DailyReport.xlsx";
        // $attachment = Excel::download(new AddressExport(), $filename);
        $attachment = Excel::raw(new AgentReportExport(), BaseExcel::XLSX);

        Mail::send('dailyreport', $data, function($message)use($data, $attachment,$filename) {
            $message->to($data["email"], $data["email"])
                ->subject($data["title"]);
            $message->attachData($attachment, $filename);

        });

        //TokenEntry::truncate();
        $check = File::deleteDirectory(storage_path('/framework/laravel-excel'));
        //dd($check);
        //dd('Mail sent successfully'.' = '.$check);
    }

}
