@extends('uber.dashboard.master')
@section('title')
    {{'Uber - Dashboard'}}
@endsection
@section('body')
    <div class="row g-0 p-2" style="margin-bottom: 60px !important;">
        <div class="col-12">
            <div class="issue-box pb-3 mb-5">
                <div class="issue-header">
                    <h5>Dashboard</h5>
                    <div class="add-new-issue">
                        <button
                            onclick="document.location='{{route('retailer-token-entry')}}'"
                            class="btn-addIssue"
                        >
                            Entry
                        </button>
                    </div>
                </div>
                <hr class="m-0" />
                <div class="service-point-box details-box text-start">
                    <div class="col-12 ps-3">
                        <h5>TODAY'S Agent PERFORMANCE</h5>
                    </div>
                    <hr class="m-0" />
                    <div class="row g-3 overview">
                        <div class="col-lg-3 col-md-4 m-0">
                            <div class="service-box">
                                <h2> {{$allToken}}</h2>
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
                                    <h5 style="text-transform: lowercase" >{{$totalServingTime}}</h5>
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
                                    <h5 style="text-transform: lowercase">{{$avgServingTime}}</h5>

                                </div>
                                <h6>Avg Serving Time</h6>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="m-0" />
                <div class="issue-type">
                    <h5>Served Token List</h5>

                    <div class="col-12 overflow-auto">
                        <table class="table table-bordered token-table" id="example1" style="width: 1600px" >
                            <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Token no</th>
                                <th scope="col">Driver Name</th>
                                <th scope="col">Driver Mobile</th>
                                <th scope="col">Vehicles No
                                <th scope="col">Message</th>
                                <th scope="col">Reply</th>
                                <th scope="col">Issue Type</th>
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
                            @foreach($retailerAllToken as $key => $token)
                                <tr>
                                    <th scope="row">{{$key +1}}</th>
                                    <td>TOKEN-{{$token->token_number}}</td>
                                    <td>{{$token->name}}</td>
                                    <td>{{$token->mobile}}</td>
                                    <td>{{$token->vehicle_number}}</td>
                                    <td>{{empty($token->s_agent)?'No Message':$token->s_agent}}</td>
                                    <td>{{empty($token->v_agent)?'No Reply':$token->v_agent}}</td>
                                    <td>{{optional($token->issuename)->name}}</td>
                                    <td>{{$token->service_type}}</td>
                                    <td>{{$token->status == 0?'Complete':'Incomplete'}}</td>
                                    <td>{{$token->service_amount}}</td>
                                    <td>{{$token->created_at->format('m-d-y ,   g:i A')}}</td>
                                    <td>{{optional($token->servingtime)->created_at->format('m-d-y ,   g:i A')}}</td>
                                    <td>{{optional($token->servingtime)->created_at->format('m-d-y ,   g:i A')}}</td>
                                    <td>{{optional($token->servingtime)->updated_at->format('m-d-y ,   g:i A')}}</td>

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

