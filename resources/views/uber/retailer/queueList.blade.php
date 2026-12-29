@extends('uber.dashboard.master')
@section('title')
    {{'Uber - Token List'}}
@endsection
@section('body')
    <div class="row g-0 p-2" style="margin-bottom: 380px;">
        <div class="col-12">
            <div class="issue-box">
                <div class="issue-header">
                    <h5>Queue Token list</h5>
                    <button
                        onclick="document.location='{{route('retailer-token-entry')}}'"
                        class="btn-claim"
                    >
                         Entry
                    </button>
                </div>
                <hr class="m-0" />
                <div class="overview">
                    <div class="col-12 responsive-overflow">
                        <table class="table table-bordered token-table">
                            <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Token Number</th>
                                <th scope="col">Driver Name</th>
                                <th scope="col">Issue Type</th>
                                <th scope="col">Vehicles Number</th>
                                <th scope="col">Driver flow</th>
                                <th scope="col">Entry Time</th>
                                <th scope="col">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($altoken as $key => $token)
                                <tr>
                                    <th scope="row">{{$key+1}}</th>
                                    <td>TOKEN-{{$token->token_number}}</td>
                                    <td>{{$token->name}}</td>
                                    <td>{{$token->issuename->name}}</td>
                                    <td>{{$token->vehicle_number}}</td>
                                    <td>{{$token->flow}}</td>
                                    <td>{{$token->formattedDate}}</td>
                                    <td>
                                        <div>
                                            @if($token->claim == 2)
                                                <button style="cursor: none" disabled class="btn-claim btn-success" > {{'Done'}}</button>
                                            @else
                                                <button
                                                    onclick="document.location='{{route('retailer-token-serving',['id'=>$token->id])}}'"
                                                    class="btn-claim"
                                                >
                                                    Start
                                                </button>
                                            @endif

                                        </div>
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
