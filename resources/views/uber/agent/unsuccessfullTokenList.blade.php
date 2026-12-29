@extends('uber.dashboard.master')
@section('title')
    {{'Agent Token List'}}
@endsection
@section('extraCSS')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{asset('uber')}}/data-table/css/dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" href="{{asset('uber')}}/css/buttons.bootstrap4.min.css" />
@endsection
@section('body')
    <div  class="row g-0 p-2" style="margin-bottom: 190px !important;">
        <div class="col-12">
            <div class="issue-box">
                <div class="issue-header">
                    <h5>TOKEN list</h5>
                </div>
                <hr class="m-0" />
                <div class="issue-type">


                    <div class="col-12 ">
                        <table class="table table-bordered token-table" id="example1"  >
                            <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Token no</th>
                                <th scope="col">Agent Name</th>
                                <th scope="col">Entry Time</th>
                                <th scope="col">Claim Time</th>
                                <th scope="col">Action</th>

                            </tr>
                            </thead>
                            <tbody>
                            @foreach($allToken as $key => $token)
                            <tr>
                                <th scope="row">{{$key +1}}</th>
                                <td>TOKEN-{{$token->token_number}}</td>
                                <td>{{optional($token->agentname)->first_name.' '.optional($token->agentname)->last_name}}</td>
                                <td>{{$token->created_at->format('m-d-y ,   g:iA')}}</td>
                                <td>{{ Carbon\Carbon::parse(optional($token->servingtime)->created_at)->format('m-d-y ,   g:i A') }}</td>
                                <td><a class="btn btn-claim" href="{{route('agent-token-serving',['id'=>$token->id])}}">Click</a></td>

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

@section('extraJS')
    <!-- jQuery -->
    <script src="{{asset('uber')}}/data-table/jquery/jquery.min.js"></script>

    <!-- DataTables  & Plugins -->
    <script src="{{asset('uber')}}/data-table/jquery/jquery.dataTables.min.js"></script>
    <script src="{{asset('uber')}}/data-table/js/dataTables.bootstrap4.min.js"></script>
    <!-- <script src="../data-table/js/dataTables.responsive.min.js"></script> -->
    <script src="{{asset('uber')}}/data-table/js/responsive.bootstrap4.min.js"></script>
    <script src="{{asset('uber')}}/data-table/js/dataTables.buttons.min.js"></script>
    <script src="{{asset('uber')}}/data-table/js/buttons.bootstrap4.min.js"></script>
    <script src="{{asset('uber')}}/data-table/jszip/jszip.min.js"></script>
    <!-- <script src="../data-table/pdfmake/pdfmake.min.js"></script> -->
    <!-- <script src="../data-table/pdfmake/vfs_fonts.js"></script> -->
    <script src="{{asset('uber')}}/data-table/js/buttons.html5.min.js"></script>
    <script src="{{asset('uber')}}/data-table/js/buttons.print.min.js"></script>
    <script src="{{asset('uber')}}/data-table/js/buttons.colVis.min.js"></script>
    <script>
        $(function () {
            $("#example1")
                .DataTable({
                    responsive: true,
                    lengthChange: false,
                    autoWidth: false,
                    //buttons: [ "excel", "pdf", "print", "colvis"],
                   // buttons: [ "excel", "colvis"],
                })
                .buttons()
                .container()
                .appendTo("#example1_wrapper .col-md-6:eq(0)");
            $("#example2").DataTable({
                paging: true,
                lengthChange: false,
                searching: false,
                ordering: true,
                info: true,
                autoWidth: false,
                responsive: true,
            });
        });
    </script>
@endsection

