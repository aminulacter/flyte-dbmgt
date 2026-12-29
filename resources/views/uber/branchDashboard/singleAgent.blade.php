@extends('uber.dashboard.master')
@section('title')
    {{'Agent Token List'}}
@endsection
@section('extraCSS')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{asset('uber')}}/data-table/css/dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" href="{{asset('uber')}}/css/buttons.bootstrap4.min.css" />
@endsection
@section('body')
    <div class="row g-0 p-2" style="margin-bottom: 190px !important;">
        <div class="col-12">
            <div class="issue-box pb-3 mb-3" >
                <div class="issue-header">
                    <h5>Today's Agent ( <span style="color: blue">{{$user->first_name.' '.$user->last_name}}</span>) Performance</h5>
                </div>
                <hr class="m-0" />
                <hr class="m-0" />
                <div class="row g-3 overview">
                    <div class="col-lg-3 col-md-4 m-0">
                        <div class="service-box">
                            <h2> {{$allToken->count()}}</h2>
                            <h6>Total Token</h6>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 m-0">
                        <div class="service-box">
                            <h2>{{$solveToken}}</h2>
                            <h6>Complete Token</h6>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 m-0">
                        <div class="service-box">
                            <h2>{{$unSolveToken}}</h2>
                            <h6>Incomplete Token</h6>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 m-0">
                        <div class="service-box">
                            <h2>{{$totalAmount}}</h2>
                            <h6>Total Amount</h6>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-4 m-0">
                        <div class="service-box">
                            <div
                                class="d-flex align-items-center"
                                style="height: 40px"
                            >
                                <h5 >{{$totalServingTime}}</h5>

                            </div>
                            <h6>Total Serving Time</h6>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 m-0">
                        <div class="service-box">
                            <div
                                class="d-flex align-items-center"
                                style="height: 40px"
                            >
                                <h5 >{{$avgServingTime}}</h5>

                            </div>
                            <h6>Avg Serving Time</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="issue-box">
                <div class="issue-header">
                    <h5><span style="color: blue">{{$user->first_name.' '.$user->last_name}}</span> TOKEN list</h5>
                </div>
                <hr class="m-0" />
                <div class="issue-type">


                    <div class="col-12 overflow-auto">
                        <table class="table table-bordered token-table" id="example1" style="width: 1600px" >
                            <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Token no</th>
                                <th scope="col">Driver Name</th>
                                <th scope="col">Driver Mobile</th>
                                <th scope="col">Vehicles No</th>
                                <th scope="col">Issue Type</th>
                                <th scope="col">VAgent Name</th>
                                <th scope="col">Agent Message</th>
                                <th scope="col">VAgent Reply</th>
                                <th scope="col">Service Type</th>
                                <th scope="col">Status</th>
                                <th scope="col">Amount</th>
                                <th scope="col">Entry Time</th>
                                <th scope="col">Claim Time</th>
                                <th scope="col">Start Time</th>
                                <th scope="col">Submit Time</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($allToken as $key => $token)
                                <tr>
                                    <th scope="row">{{$key +1}}</th>
                                    <td>TOKEN-{{$token->token_number}}</td>
                                    <td>{{$token->name}}</td>
                                    <td>{{$token->mobile}}</td>
                                    <td>{{$token->vehicle_number}}</td>
                                    <td>{{optional($token->issuename)->name}}</td>
                                    <td style="background: {{empty(optional($token->vagentname)->first_name)?'azure':'aquamarine'}};">{{empty(optional($token->vagentname)->first_name)?'No VAgent':''.' '.optional($token->vagentname)->first_name.' '.optional($token->vagentname)->last_name}}</td>
                                    <td style="background:{{empty($token->s_agent)?'antiquewhite':'beige'}}">{{empty($token->s_agent)?'No Message':$token->s_agent}}</td>
                                    <td style="background:{{empty($token->v_agent)?'antiquewhite':'beige'}}">{{empty($token->v_agent)?'No Reply':$token->v_agent}}</td>

                                    <td>{{$token->service_type}}</td>
                                    <td>{{$token->status == 0?'Complete':'Incomplete'}}</td>
                                    <td>{{$token->service_amount}}</td>
                                    <td>{{$token->created_at->format('m-d-y ,   g:i A')}}</td>
                                    <td>{{ Carbon\Carbon::parse(optional($token->servingtime)->created_at)->format('m-d-y ,   g:i A') }}</td>
                                    <td>{{ Carbon\Carbon::parse(optional($token->servingtime)->created_at)->format('m-d-y ,   g:i A') }}</td>
                                    <td>{{ Carbon\Carbon::parse(optional($token->servingtime)->updated_at)->format('m-d-y ,   g:i A') }}</td>


                                </tr>
                            @endforeach

                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extraJS')
    <!-- jQuery -->
    <script src="{{asset('uber')}}/data-table/jquery/jquery.min.js"></script>

    <!-- DataTables  & Plugins -->
    <script src="{{asset('uber')}}/data-table/jquery/jquery.dataTables.min.js"></script>
    <script src="{{asset('uber')}}/data-table/js/dataTables.bootstrap4.min.js"></script>
    <!-- <script src="../data-table/js/dataTables.responsive.min.js"></script> -->
    <script src="{{asset('uber')}}/data-table/js/responsive.bootstrap4.min.js"></script>
    <script src="{{asset('uber')}}/data-table/js/dataTables.buttons.min.js"></script>
    <script src="{{asset('uber')}}/data-table/js/buttons.bootstrap4.min.js"></script>
    <script src="{{asset('uber')}}/data-table/jszip/jszip.min.js"></script>
    <!-- <script src="../data-table/pdfmake/pdfmake.min.js"></script> -->
    <!-- <script src="../data-table/pdfmake/vfs_fonts.js"></script> -->
    <script src="{{asset('uber')}}/data-table/js/buttons.html5.min.js"></script>
    <script src="{{asset('uber')}}/data-table/js/buttons.print.min.js"></script>
    <script src="{{asset('uber')}}/data-table/js/buttons.colVis.min.js"></script>
    <script>
        $(function () {
            $("#example1")
                .DataTable({
                    responsive: true,
                    lengthChange: false,
                    autoWidth: false,
                    //buttons: [ "excel", "pdf", "print", "colvis"],
                    //buttons: [ "excel", "colvis"],
                })
                .buttons()
                .container()
                .appendTo("#example1_wrapper .col-md-6:eq(0)");
            $("#example2").DataTable({
                paging: true,
                lengthChange: false,
                searching: false,
                ordering: true,
                info: true,
                autoWidth: false,
                responsive: true,
            });
        });
    </script>
@endsection

