@extends('uber.dashboard.master')
@section('title')
    {{'Uber - View Profile'}}
@endsection
@section('body')
    <div class="row g-0 details-box" style="margin-bottom: 208px !important;">
        <div class="col-12">
            <div class="details-heading">
                <h5>PROFILE INFORMATION</h5>
            </div>
        </div>
        <hr class="m-0" />

        <div class="overview">
            <div class="service-point-box text-start d-flex px-5">
                <div class="profile-img me-5">
                    <img
                        src="{{ File::exists(public_path('uberimage/'.Auth::user()->photo))  ? asset('uberimage/'.Auth::user()->photo) : asset('uber/images/uhero_avatar.png') }}"
                         alt="img"
                         class="img-fluid mb-3"
                    >

                </div>
                <div class="profile-info">
                    <p class="mt-0 text-dark"><strong class="text-black">Name :</strong> <span style="text-transform: capitalize; color: orangered">{{Auth::user()->first_name.' '.Auth::user()->last_name}}</span></p>
                    <p class="mt-0 text-dark"><strong class="text-black">Email :</strong> {{Auth::user()->email}}</p>
                    <p class="text-dark"><strong class="text-black">Mobile :</strong> {{Auth::user()->mobile}}</p>
                    <p class="text-dark"><strong class="text-black">User Type :</strong>
                        @if(Auth::user()->user_role == 1)
                            {{'Admin'}}
                        @elseif(Auth::user()->user_role == 2)
                            {{'Manager'}}
                        @elseif(Auth::user()->user_role == 3)
                            {{'Agent'}}
                        @elseif(Auth::user()->user_role == 4)
                            {{'Receptionist'}}
                        @elseif(Auth::user()->user_role == 5)
                            {{'Retailer'}}
                        @elseif(Auth::user()->user_role == 6)
                            {{'Retailer Manager'}}
                        @endif
                    </p>
                    <p class="text-dark"><strong class="text-black">User Role :</strong>
                        @if(Auth::user()->user_role == 1)
                            {{'Admin'}}
                        @elseif(Auth::user()->user_role == 2)
                            {{'Manager'}}
                        @elseif(Auth::user()->user_role == 3)
                            {{'Agent'}}
                        @elseif(Auth::user()->user_role == 4)
                            {{'Receptionist'}}
                        @elseif(Auth::user()->user_role == 5)
                            {{'Retailer'}}
                        @elseif(Auth::user()->user_role == 6)
                            {{'Retailer Manager'}}
                        @endif
                    </p>
                    @if(Auth::user()->user_role == 2 || Auth::user()->user_role == 3 || Auth::user()->user_role == 4)
                        <p class="text-dark"><strong class="text-black">Service Point:</strong>
                            {{optional(Auth::user()->servicepoint) -> point_name}}
                        </p>
                    @endif
                    @if( Auth::user()->user_role == 5 || Auth::user()->user_role == 6)
                        <p class="text-dark"><strong class="text-black">Retailer Camp:</strong>
                            {{optional(Auth::user()->retailercamp) -> retailer_camp_name}}
                        </p>
                    @endif
                    @if( Auth::user()->user_role == 5 )
                        <p class="text-dark"><strong class="text-black">Retailer Point:</strong>
                            {{optional(Auth::user()->retailerpoint) -> retailer_point_name}}
                        </p>
                    @endif
                    @if(Auth::user()->user_role == 3 || Auth::user()->user_role == 2)
                        <p class="text-dark"><strong class="text-black">Counter No:</strong>
                            {{optional(Auth::user()->countername) -> counter_name}}
                        </p>
                    @endif

                    <p class="text-dark"><strong class="text-black">Status :</strong>
                        {{Auth::user()->status == 0 ? 'Active':'Inactive'}}
                    </p>
                    <a href="{{route('edit-profile')}}" class="btn-reset">Edit Info</a>
                </div>
            </div>
        </div>
    </div>
@endsection

