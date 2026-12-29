@extends('uber.dashboard.master')
@section('body')
    <div class="row g-0 p-2"  style="margin-bottom: 190px !important;">
        <div class="col-12">
            <div class="issue-box">
                <div class="issue-header">
                    <h5>TOKEN list</h5>
                    <div class="add-new-issue">
                        <div class="search-box">
                            <input
                                type="text"
                                class="form-control search-field"
                                placeholder="Search"
                            />
                            <img src="../images/search-icon.png" alt="icon" />
                        </div>
                        <div class="">
                            <select
                                class="form-select filter-box"
                                aria-label="Default select example"
                            >
                                <option selected>Sort By</option>
                                <option value="1">Name</option>
                                <option value="2">Date</option>
                                <option value="3">Time</option>
                            </select>
                        </div>
                        <button
                            onclick="document.location='{{route('retailer-token-entry')}}'"
                            class="btn-addIssue ms-3"
                        >
                            Back To Entry
                        </button>
                    </div>
                </div>
                <hr class="m-0" />
                <div class="issue-type">
                    <div class="col-12 overflow-auto">
                        <table
                            class="table table-bordered token-table"
                            style="width: 1600px"
                        >
                            <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Token no</th>
                                <th scope="col">Driver Name</th>
                                <th scope="col">Vehicles No</th>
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
                            <tr>
                                <th scope="row">1</th>
                                <td>TOKEN-3021</td>
                                <td>lorem ipsum</td>
                                <td>DA-580-00</td>
                                <td>Low Demand</td>
                                <td>New Enlistment-200</td>
                                <td>Pending</td>
                                <td>200</td>
                                <td>19-10-21 09:00 am</td>
                                <td>19-10-21 09:05 am</td>
                                <td>19-10-21 09:06 am</td>
                                <td>19-10-21 09:20 am</td>
                            </tr>
                            <tr>
                                <th scope="row">1</th>
                                <td>TOKEN-3021</td>
                                <td>lorem ipsum</td>
                                <td>DA-580-00</td>
                                <td>Low Demand</td>
                                <td>New Enlistment-200</td>
                                <td>Pending</td>
                                <td>200</td>
                                <td>19-10-21 09:00 am</td>
                                <td>19-10-21 09:05 am</td>
                                <td>19-10-21 09:06 am</td>
                                <td>19-10-21 09:20 am</td>
                            </tr>
                            <tr>
                                <th scope="row">1</th>
                                <td>TOKEN-3021</td>
                                <td>lorem ipsum</td>
                                <td>DA-580-00</td>
                                <td>Low Demand</td>
                                <td>New Enlistment-200</td>
                                <td>Pending</td>
                                <td>200</td>
                                <td>19-10-21 09:00 am</td>
                                <td>19-10-21 09:05 am</td>
                                <td>19-10-21 09:06 am</td>
                                <td>19-10-21 09:20 am</td>
                            </tr>
                            <tr>
                                <th scope="row">1</th>
                                <td>TOKEN-3021</td>
                                <td>lorem ipsum</td>
                                <td>DA-580-00</td>
                                <td>Low Demand</td>
                                <td>New Enlistment-200</td>
                                <td>Pending</td>
                                <td>200</td>
                                <td>19-10-21 09:00 am</td>
                                <td>19-10-21 09:05 am</td>
                                <td>19-10-21 09:06 am</td>
                                <td>19-10-21 09:20 am</td>
                            </tr>
                            </tbody>
                        </table>
                        <div class="table-bottom mb-3" style="width: 1600px">
                            <p>Showing 1 to 4 of 4 entries</p>
                            <nav aria-label="Page navigation example">
                                <ul class="pagination m-0">
                                    <li class="page-item">
                                        <a class="page-link custom-pagination" href="#"
                                        >Pre</a
                                        >
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link custom-pagination" href="#"
                                        >1</a
                                        >
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link custom-pagination" href="#"
                                        >2</a
                                        >
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link custom-pagination" href="#"
                                        >3</a
                                        >
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link custom-pagination" href="#"
                                        >Next</a
                                        >
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
