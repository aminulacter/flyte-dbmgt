@extends('uber.dashboard.master')
@section('title')
    {{'Uber - Manager Dashboard'}}
@endsection
@section('extraCSS')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{asset('uber')}}/data-table/css/dataTables.bootstrap4.min.css"/>
    <link rel="stylesheet" href="{{asset('uber')}}/css/buttons.bootstrap4.min.css"/>
@endsection
@section('body')
    <div class="row g-0 details-box">
        <div class="col-12">
            <div class="issue-header">
                <h5>{{$pointName->point_name}}</h5>
            </div>
        </div>
        <hr class="m-0"/>
        <div class="row g-3 overview">

            <div class="col-xl-2 col-lg-3 col-md-4 m-0">
                <div class="service-box">
                    <div
                        class="
                        d-flex
                        justify-content-between
                        align-items-center
                        mb-2
                      "
                    >
                        <img src="{{asset('uber')}}/images/icon/issue-type.png" alt="icon"/>
                        <h5>{{$totalAgent->count()}}</h5>
                    </div>
                    <p>Agent</p>
                </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-4 m-0">
                <div class="service-box">
                    <div
                        class="
                        d-flex
                        justify-content-between
                        align-items-center
                        mb-2
                      "
                    >
                        <img src="{{asset('uber')}}/images/icon/issue-type.png" alt="icon"/>
                        <h5>{{$totalRecep->count()}}</h5>
                    </div>
                    <p>Receptionist</p>
                </div>
            </div>


            <div class="col-xl-2 col-lg-3 col-md-4 m-0">
                <div class="service-box">
                    <div
                        class="
                        d-flex
                        justify-content-between
                        align-items-center
                        mb-2
                      "
                    >
                        <img src="{{asset('uber')}}/images/icon/service point.svg" alt="icon"/>
                        <h5>{{$totalCounter->count()}}</h5>
                    </div>
                    <p>Counter</p>
                </div>
            </div>

            <div class="col-xl-2 col-lg-3 col-md-4 m-0">
                <div class="service-box">
                    <div
                        class="
                        d-flex
                        justify-content-between
                        align-items-center
                        mb-2
                      "
                    >
                        <img src="{{asset('uber')}}/images/icon/issue-type.png" alt="icon"/>
                        <h5>{{$totalIssue->count()}}</h5>
                    </div>
                    <p>ISSUE type</p>
                </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-4 m-0">
                <div class="service-box">
                    <div
                        class="
                        d-flex
                        justify-content-between
                        align-items-center
                        mb-2
                      "
                    >
                        <img
                            src="{{asset('uber')}}/images/icon/customer-support.svg"
                            alt="icon"
                        />
                        <h5>{{$totalServiceType->count()}}</h5>
                    </div>
                    <p>Service type</p>
                </div>
            </div>


            <div class="col-xl-2 col-lg-3 col-md-4 m-0">
                <div

                    class="service-box"
                >
                    <div
                        class="
                        d-flex
                        justify-content-between
                        align-items-center
                        mb-2
                      "
                    >
                        <img
                            src="{{asset('uber')}}/images/icon/tokens.png"
                            alt="icon"
                            class="img-fluid"
                        />
                        <h5>{{$totalToken->count()}}</h5>
                    </div>
                    <p>
                        Total token
                    </p>
                </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-4 m-0">
                <div
                    class="service-box"
                >
                    <div
                        class="
                        d-flex
                        justify-content-between
                        align-items-center
                        mb-2
                      "
                    >
                        <img src="{{asset('uber')}}/images/icon/pending.png" alt="icon"/>
                        <h5>{{$totalUnSolvedToken->count()}}</h5>
                    </div>
                    <p>Incomplete token</p>
                </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-4 m-0">
                <div
                    class="service-box"
                >
                    <div
                        class="
                        d-flex
                        justify-content-between
                        align-items-center
                        mb-2
                      "
                    >
                        <img src="{{asset('uber')}}/images/icon/checked.png" alt="icon"/>
                        <h5>{{$totalSolvedToken->count()}}</h5>
                    </div>
                    <p>Complete Token</p>
                </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-4 m-0">
                <div
                    class="service-box"
                >
                    <div
                        class="
                        d-flex
                        justify-content-between
                        align-items-center
                        mb-2
                      "
                    >
                        <img src="{{asset('uber')}}/images/icon/receive-amount.svg" alt="icon"/>
                        <h5>{{$totalAmount}}</h5>
                    </div>
                    <p>Total Amount</p>
                </div>
            </div>

        </div>

        <div class="overview">
            <div class="card">
                <div class="card-header">
                    <h5 class="text-start">Agent Details</h5>
                </div>
                <div class="card-body">
                    <div class="col-12">
                        <table class="table table-bordered token-table" id="example1">
                            <thead>
                            <tr>
                                <th scope="col">Agent Name</th>
                                <th scope="col">Total Token</th>
                                <th scope="col">Complete Token</th>
                                <th scope="col">Incomplete Token</th>
                                <th scope="col">Total Amount</th>
                                <th scope="col">Total Serving Time</th>
                                <th scope="col">Avg Serving Time</th>
                                <th scope="col">Today Date</th>
                                <th scope="col">View</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($data2 as  $details)

                                <tr>
                                    <th scope="row">
                                        {{$details['name']}}
                                    </th>
                                    <td>
                                        {{$details['total_token']}}
                                    </td>
                                    <td>
                                        {{$details['complete_token']}}
                                    </td>
                                    <td>
                                        {{$details['incomplete_token']}}
                                    </td>
                                    <td>
                                        {{$details['total_amount']}}
                                    </td>
                                    <td>
                                        @php

                                             $s = $details['total_time']%60;
                                             $m = floor(($details['total_time']%3600)/60);
                                             $h = floor(($details['total_time']%86400)/3600);
                                             /*
                                             if ($h == 0 && $m == 0 ){
                                               echo '0';
                                             }elseif( $h == 0 ){
                                                 echo $m.':'.$s;
                                             }else{
                                                 echo $h.':'.$m.':'.$s;
                                             }
                                             */

                                            echo $h.' h : '.$m.' m: '.$s.' s';
                                        @endphp


                                    </td>
                                    <td>
                                        @php
                                            $number = ($details['total_token'] == 0)?1:$details['total_token'];
                                            $avgSecWithToken = $details['total_time'] / $number;
                                            $avg_s = $avgSecWithToken%60;
                                            $avg_m = floor(($avgSecWithToken%3600)/60);
                                            $avg_h = floor(($avgSecWithToken%86400)/3600);
                                            $avg_M = floor($avgSecWithToken/2592000);
                                            if ($avg_h == 0 && $avg_m == 0 ){
                                                echo '0';
                                            }elseif( $avg_h == 0 ){
                                                echo $avg_m.':'.$avg_s;
                                            }else{
                                                echo $avg_h.':'.$avg_m.':'.$avg_s;
                                            }
                                        @endphp
                                       m
                                    </td>
                                    <td>
                                        {{$details['date']}}
                                    </td>
                                    <td>
                                        <span
                                            onclick="document.location='{{route('admin-single-agent',['id'=>$details['id']])}}'"
                                            class="btn btn-claim">View</span>
                                    </td>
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
                    buttons: ["excel", "colvis"],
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
