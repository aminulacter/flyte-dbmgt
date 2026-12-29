@section('title')
    {{'Uber - Agent Performance'}}
@endsection
@extends('uber.dashboard.master')
@section('body')
    <div  class="row g-0 p-2">
        <div class="col-12">
            <div class="issue-box pb-3 mb-5">
                <div class="issue-header">
                    <h5>Dashboard</h5>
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
                                    <h5 style="text-transform: lowercase">{{$totalServingTime}}</h5>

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
            </div>
        </div>
    </div>
@endsection

