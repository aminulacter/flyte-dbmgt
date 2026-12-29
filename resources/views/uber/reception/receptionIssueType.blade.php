@extends('uber.dashboard.master')
@section('body')
    <div class="row g-0 p-2" style="margin-bottom: 225px !important;">
        <div class="col-12">
            <div class="issue-box">
                <div class="issue-header">
                    <h5>Issue Type </h5>
                    <div class="add-new-issue">
                        <!--
                        <div class="search-box m-0">
                            <input
                                type="text"
                                class="form-control search-field"
                                placeholder="Search"
                            />
                            <img src="../images/search-icon.png" alt="icon" />
                        </div>
                        -->
                    </div>
                </div>
                <hr class="m-0" />
                <div class="issue-type">
                    <div class="row g-0">
                        <div class="col-xl-3 col-lg-4 col-md-6 text-center">
                            <button class="issue-type-box">
                                Driver / Partner Changes
                            </button>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6 text-center">
                            <button class="issue-type-box">Low Demand</button>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6 text-center">
                            <button class="issue-type-box">Earnings Misses</button>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6 text-center">
                            <button class="issue-type-box">Vehicle Changes</button>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6 text-center">
                            <button class="issue-type-box">Cash collection</button>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6 text-center">
                            <button class="issue-type-box">
                                Incentive Education
                            </button>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6 text-center">
                            <button class="issue-type-box">Docs</button>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6 text-center">
                            <button class="issue-type-box">
                                Calling Activity Inquiries
                            </button>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6 text-center">
                            <button class="issue-type-box">Forgot Password</button>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6 text-center">
                            <button class="issue-type-box">App Issues</button>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6 text-center">
                            <button class="issue-type-box">
                                Training Inquiries
                            </button>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6 text-center">
                            <button class="issue-type-box">
                                Training Inquiries
                            </button>
                        </div>
                        <div class="col-12 text-end">
                            <button
                                onclick="document.location='{{route('reception-dashboard')}}'"
                                class="issue-submit-btn"
                            >
                                Submit
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

