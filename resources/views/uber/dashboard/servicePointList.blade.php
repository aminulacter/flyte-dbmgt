@extends('uber.dashboard.master')
@section('title')
    {{'Admin Dashboard - Uber'}}
@endsection
@section('body')
    <div class="row g-0 details-box">
        <div class="col-12">
            <div class="details-heading">
                <h5>SERVICE POINT LIST</h5>
            </div>
        </div>
        <hr class="m-0" />
        <div class="row overview">
            @foreach($serviceP as $pnt)
                <div class="col-lg-3 pb-3">
                    <div class="service-point-box">
                        <h5>{{$pnt['name']}}</h5>
                        <hr class="m-0">
                        <div class="service-point-status" style="padding: 0px !important;">
                            <table class="table table-striped table-hover table-bordered">
                                <tbody>
                                <tr>
                                    <td >Total Token</td>
                                    <td>{{$pnt['totalToken']}}</td>
                                </tr>
                                <tr>
                                    <td>Complete Token</td>
                                    <td>{{$pnt['completeToken']}}</td>
                                </tr>
                                <tr>
                                    <td>Incomplete Token</td>
                                    <td>{{$pnt['IncompleteToken']}}</td>
                                </tr>
                                <tr>
                                    <td>Total Amount</td>
                                    <td>{{$pnt['totalAmount']}}</td>
                                </tr>
                                <tr>
                                    <td>Total Counter</td>
                                    <td>{{$pnt['totalCounter']}}</td>
                                </tr>
                                <tr>
                                    <td>Total Agent</td>
                                    <td>{{$pnt['totalAgent']}}</td>
                                </tr>
                                <tr>
                                    <td>Total Receptionist</td>
                                    <td>{{$pnt['totalRecep']}}</td>
                                </tr>

                                <tr>
                                   <td colspan="2">
                                       <button style="margin-top: 0px !important;" onclick="document.location='{{route('admin-single-service-point-list',['id'=>$pnt['id']])}}'">Click Details</button>
                                   </td>
                                </tr>
                                </tbody>
                            </table>


                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
@endsection
