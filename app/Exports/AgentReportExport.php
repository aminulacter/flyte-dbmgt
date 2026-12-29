<?php

namespace App\Exports;

use App\Models\TokenEntry;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class AgentReportExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $id;

    public function __construct($id)
    {
        $this->id = $id;
    }

    public function collection()
    {
        $allToken = TokenEntry::where('created_at', 'like', "%$this->id%")->get();

        $data2 = [];

        foreach ($allToken as $key => $token) {
            $data = [
                'id' => $key + 1,
                'ServiceRetailerPoint' => optional($token->servicepoint)->point_name . '' . optional($token->retailerpoint)->retailer_camp_name,
                'DriverName' => $token->name,
                'DriverPhone' => $token->mobile,
                
                'VehicleNo' =>  "'".$token->vehicle_number."'",
                
                'Agent' => optional($token->agentname)->first_name . ' ' . optional($token->agentname)->last_name,
                'VirtualAgent' => (empty(optional($token->vagentname)->first_name) ? 'NA' : optional($token->vagentname)->first_name . ' ' . optional($token->vagentname)->last_name),
                'Message' => (empty($token->s_agent) ? 'NA' : $token->s_agent),
                'Reply' => (empty($token->v_agent) ? 'NA' : $token->v_agent),
                'IssueType' => optional($token->issuename)->name,
                'ServiceType' =>  $token->service_type,
                'Amount' =>  $token->service_amount,
                'Entry' =>  $token->created_at,
                'Claim' =>  optional($token->servingtime)->created_at,
                'Start' =>  optional($token->servingtime)->created_at,
                'Submit' => optional($token->servingtime)->updated_at,
                'Status' => ($token->status == 0 ? 'Complete' : 'Incomplete'),
            ];

            $data2[] = $data;
        }

        return collect($data2);
    }

    public function headings(): array
    {
        return [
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
    }
}

