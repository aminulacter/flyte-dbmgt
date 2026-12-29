@section('title')
{{'ADD ISSUE TYPE'}}
@endsection
@extends('uber.dashboard.master')
@section('body')
<div class="row g-0 details-box">
    <div class="col-12">
        <div class="details-heading">
            <h5> Email</h5>
        </div>
    </div>
    <hr class="m-0" />
    <br>
    <div class="row">

        <nav>
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                <button style="width: 50%;" class="nav-link active" id="nav-home-tab" data-bs-toggle="tab"
                    data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home"
                    aria-selected="true">Send Email</button>
                <button style="width: 50%;" class="nav-link" id="nav-profile-tab" data-bs-toggle="tab"
                    data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile"
                    aria-selected="false">List Email Account</button>
            </div>
        </nav>
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                <br>
                <h6 style="color: blue">Select Date</h6>
                <hr>
                <form id="myForm" method="post" action="{{route('send-email')}}">
                    @csrf
                    @method('POST')
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="fromDate" class="form-label">From Date</label>
                                <input required name="from_date" id="fromDate" type="date"
                                    class="form-control edit-field" />
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="toDate" class="form-label">To Date</label>
                                <input required name="to_date" id="toDate" type="date"
                                    class="form-control edit-field" />
                            </div>
                        </div>

                        <div class="col-md-3  mb-4">
                            <button type="submit" class="btn-reset active w-50">Download</button>
                        </div>
                    </div>

                    {{-- <div class="row">
                        <div class="col-md-6">
                            <div class="mb-6">
                                <input required name="edate" value="" type="date" placeholder="enter email name"
                                    class="form-control edit-field" />
                                @error('ename')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn-reset active">Send</button>
                            <button type="submit" class="btn-reset active">Download</button>
                        </div>
                    </div> --}}
                </form>
            </div>
            <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                <div class="row">
                    <div class="col-md-6">
                        <br>
                        <h6 style="color: blue">Add Email Account</h6>
                        <hr>
                        <form id="myForm" method="post" action="{{route('save-email')}}">
                            @csrf
                            @method('POST')
                            <div class="row">
                                <div class="col-md-9">
                                    <div class="mb-4">
                                        <input required name="ename" value="" type="email"
                                            placeholder="enter email name" class="form-control edit-field" />
                                        @error('ename')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn-reset active">Save</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <br>
                        <h6 style="color: #6574cd">List Email Account</h6>
                        <hr>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th scope="col">Sl</th>
                                    <th scope="col">Account</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($emails as $key => $email)
                                <tr>
                                    <th scope="row">{{$key+1}}</th>
                                    <td>{{$email->ename}}</td>
                                    <td>
                                        <a style="color:  {{$email->status==0?'blue':'red'}};"
                                            href="{{route('status-email',['id'=>$email->id])}}">
                                            {{$email->status==0?'Active':'Inactive'}}
                                        </a>
                                    </td>
                                    <td><a style="color: red;"
                                            href="{{route('delete-email',['id'=>$email->id])}}">Remove</a></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection