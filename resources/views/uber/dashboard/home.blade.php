@extends('uber.dashboard.master')
@section('title')
    {{'Admin Dashboard - Uber'}}
@endsection
@section('body')
    <div class="row g-0 details-box ">
        <div class="col-12">
            <div class="details-heading">
                <h5>DASHBOARD</h5>
            </div>
        </div>
        <hr class="m-0" />
        <div class="row g-3 overview ">
            <div class="col-xl-2 col-lg-3 col-md-4 m-0">
                <div class="retailer-details" onclick="document.location='{{route('admin-service-point-list')}}'">
                    <p>Service Point</p>
                </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-4 m-0">
                <div class="retailer-details" onclick="document.location='{{route('admin-retailer-camp-list')}}'">
                    <p>Retailer details</p>
                </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-4 m-0">
                <div class="retailer-details" onclick="document.location='{{route('admin-virtual-agent-details')}}'">
                    <p>Virtual Agents</p>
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
                        <img src="{{asset('uber')}}/images/icon/issue-type.png" alt="icon" />
                        <h5>{{$totalAdmin->count()}}</h5>
                    </div>
                    <p>Admin</p>
                </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-4 m-0">
                <div class="service-box"  onclick="document.location='{{route('list-user')}}'">
                    <div
                        class="
                        d-flex
                        justify-content-between
                        align-items-center
                        mb-2
                      "
                    >
                        <img src="{{asset('uber')}}/images/icon/issue-type.png" alt="icon" />
                        <h5>{{$totalManager->count()}}</h5>
                    </div>
                    <p>Manager</p>
                </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-4 m-0">
                <div class="service-box"  onclick="document.location='{{route('list-user')}}'">
                    <div
                        class="
                        d-flex
                        justify-content-between
                        align-items-center
                        mb-2
                      "
                    >
                        <img src="{{asset('uber')}}/images/icon/issue-type.png" alt="icon" />
                        <h5>{{$totalAgent->count()}}</h5>
                    </div>
                    <p>Agent</p>
                </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-4 m-0">
                <div class="service-box"  onclick="document.location='{{route('list-user')}}'">
                    <div
                        class="
                        d-flex
                        justify-content-between
                        align-items-center
                        mb-2
                      "
                    >
                        <img src="{{asset('uber')}}/images/icon/issue-type.png" alt="icon" />
                        <h5>{{$totalRecep->count()}}</h5>
                    </div>
                    <p>Receptionist</p>
                </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-4 m-0">
                <div class="service-box"  onclick="document.location='{{route('list-service-point')}}'">
                    <div
                        class="
                        d-flex
                        justify-content-between
                        align-items-center
                        mb-2
                      "
                    >
                        <img src="{{asset('uber')}}/images/icon/service point.svg" alt="icon" />
                        <h5>{{$totalServicePoint->count()}}</h5>
                    </div>
                    <p>Service point</p>
                </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-4 m-0">
                <div class="service-box" onclick="document.location='{{route('list-service-point')}}'">
                    <div
                        class="
                        d-flex
                        justify-content-between
                        align-items-center
                        mb-2
                      "
                    >
                        <img src="{{asset('uber')}}/images/icon/service point.svg" alt="icon" />
                        <h5>{{$totalCounter->count()}}</h5>
                    </div>
                    <p>Counter</p>
                </div>
            </div>

            <div class="col-xl-2 col-lg-3 col-md-4 m-0">
                <div class="service-box"  onclick="document.location='{{route('list-issue')}}'">
                    <div
                        class="
                        d-flex
                        justify-content-between
                        align-items-center
                        mb-2
                      "
                    >
                        <img src="{{asset('uber')}}/images/icon/issue-type.png" alt="icon" />
                        <h5>{{$totalIssue->count()}}</h5>
                    </div>
                    <p>ISSUE type</p>
                </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-4 m-0">
                <div class="service-box"  onclick="document.location='{{route('list-service')}}'">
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
                        <img src="{{asset('uber')}}/images/icon/pending.png" alt="icon" />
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
                        <img src="{{asset('uber')}}/images/icon/checked.png" alt="icon" />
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
                        <img src="{{asset('uber')}}/images/icon/receive-amount.svg" alt="icon" />
                        <h5>{{$totalAmount}}</h5>
                    </div>
                    <p>Total Amount</p>
                </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-4 m-0">
                <div class="service-box">
                    <p class="text-center">Token</p>
                    <div class=" d-flex justify-content-between align-items-center mb-2">
                        <p>Car</p>
                        <h5>{{$totalCar}}</h5>
                    </div>
                    <div class=" d-flex justify-content-between align-items-center mb-2">
                        <p>Moto</p>
                        <h5>{{$totalMoto}}</h5>
                    </div>
                    <div class=" d-flex justify-content-between align-items-center mb-2">
                        <p>Taxi</p>
                        <h5>{{$totalTaxi}}</h5>
                    </div>
                    <hr>
                    <div class=" d-flex justify-content-between align-items-center mb-2">
                        <p>All</p>
                        <h5>{{$totalToken->count()}}</h5>
                    </div>
                </div>

            </div>



        </div>

    </div>
@endsection
