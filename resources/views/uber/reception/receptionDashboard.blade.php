@extends('uber.dashboard.master')
@section('title')
    {{'Uber - Dashboard'}}
@endsection
@section('body')
    <div class="row g-0 details-box" style="margin-bottom: 300px !important;" >
        <div class="col-12">
            <div class="details-heading">
                <h5 style="float: left !important; padding: 5px 0px 15px 0px !important;">TOKEN LIST</h5>
                <button id="addUser" onclick="document.location='{{route('reception-token-entry')}}'" class="btn btn-sm" style="padding: 5px 0px 15px 0px !important; float: right"><h5>Back To Entry</h5></button>
            </div>

        </div>
        <hr class="m-0" />
        <div class="issue-type">
            <div class="col-12">
                <table class="table table-bordered token-table">
                    <thead>
                    <tr>
                        <th scope="col">Id</th>
                        <th scope="col">Token Number</th>
                        <th scope="col">Driver Name</th>
                        <th scope="col">Driver Mobile</th>
                        <th scope="col">Issue Type</th>
                        <th scope="col">Vehicles Number</th>
                        <th scope="col">Driver flow</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($allToken as $key => $token)
                        <tr>
                            <th scope="row">{{$key+1}}</th>
                            <td>TOKEN-{{$token->token_number}}</td>
                            <td>{{$token->name}}</td>
                            <td>{{$token->mobile}}</td>
                            <td>{{optional($token->issuename)->name}}</td>
                            <td>{{$token->vehicle_number}}</td>
                            <td>{{$token->flow}}</td>
                        </tr>
                    @endforeach

                    </tbody>
                </table>
            </div>
            <div class="col-12">
                <button
                    onclick="document.location='{{route('reception-token-entry')}}'"
                    class="issue-submit-btn"
                >
                    Back To Entry
                </button>
            </div>
        </div>
    </div>
@endsection

