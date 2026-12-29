@extends('uber.dashboard.master')
@section('title')
    {{'Uber - Service Point List'}}
@endsection
@section('extraCSS')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{asset('uber')}}/data-table/css/dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" href="{{asset('uber')}}/css/buttons.bootstrap4.min.css" />
@endsection

@section('body')
    <div class="row g-0 p-3">
        <div class="col-12">
            <div class="issue-box">
                <div class="issue-header">
                    <h5 style="padding: 5px 0px 5px 0px !important;">SERVICE POINT LIST</h5>
                    <button id="addUser" onclick="document.location='{{route('add-service-point')}}'" class="btn btn-sm" style="padding: 5px 0px 5px 0px !important; float: right">Add Service Point</button>
                </div>
                <hr class="m-0" />
                <div class="issue-type">
                    <div class="col-12 ">
                        <table class="table table-bordered token-table" id="example1"  >
                            <thead>
                            <tr>
                                <th scope="col">Sl</th>
                                <th scope="col">Name</th>
                                <th scope="col">Description</th>
                                <th scope="col">Receptionist Name</th>
                                <th scope="col">Branch Manager Name</th>
                                <th scope="col">Service Agent Name</th>
                                <th scope="col">Service Counter Name</th>
                                <th scope="col">Create Date</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($servicePoint  as $key => $point)
                                <tr>
                                    <th scope="row">{{$key+1}}</th>
                                    <td>
                                        <a id="name"   onclick="document.location='{{route('edit-service-point',['id' => $point->id])}}'" >{{$point->point_name}}</i></a>

                                    </td>
                                    <td>
                                        {{$point->point_des}}
                                    </td>


                                    <td>
                                        <!-- Receptionist Name -->
                                        @foreach($point -> servicePointUser as $user)
                                            @if($user->user_role == 4)
                                                {{$user->first_name.' '.$user->last_name}}
                                            @endif
                                        @endforeach
                                    </td>


                                    <td>
                                        <!-- Branch Manager Name -->
                                        @foreach($point -> servicePointUser as $user)
                                            @if($user->user_role == 2)
                                                {{$user->first_name.' '.$user->last_name}}
                                            @endif
                                        @endforeach
                                    </td>
                                    <td>
                                        <!-- Service Agent  Name -->
                                        @foreach($point -> servicePointUser  as $user)
                                            <ol class="list-group">
                                            @if($user->user_role == 3)
                                                 <li class="list-group-item"  style="padding: 0px 0px 3px 0px !important;margin-bottom: 2px; !important;">
                                                      {{$user->first_name.' '.$user->last_name}}
                                                       <span  style="padding-left: 15px; cursor: pointer" onclick="document.location='{{route('agent-remove-service-point',['id' => $user->id])}}'"> <i class="fas fa-window-close"></i></span>
                                                 </li>
                                            @endif
                                            </ol>
                                        @endforeach
                                    </td>
                                    <td>
                                        <!-- Service Agent  Name -->
                                        @foreach($point -> servicePointCounter  as $counter)
                                            <ol class="list-group">

                                                    <li class="list-group-item"  style="padding: 0px 0px 3px 0px !important;margin-bottom: 2px; !important;">
                                                        {{'Counter - '.$counter->counter_name}}
                                                    </li>

                                            </ol>
                                        @endforeach
                                    </td>
                                    <td>
                                        {{$point -> created_at -> format('d-m-y')}}
                                    </td>
                                    <td>
                                        <a style="color: black;text-decoration: none" href="{{route('edit-service-point-status',['id' => $point->id])}}">
                                            {{$point->status == 0 ?'Active':'Inactive'}}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="action-box">
                                            <a href="{{route('edit-service-point',['id' => $point->id])}}"><i class="far fa-edit"></i></a>
                                            <a class="text-white" onclick="deleteAlert({{$point->id}},this)" ><i class="fas fa-window-close"></i></a>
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
                    buttons: [ "excel", "colvis"],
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

<script>
    function deleteAlert($id){

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                //passing url ->  Route::get('issue/delete/{id}',[IssuesController::class,'deleteIssue'])->name('delete-issue');
                window.location='delete/' + $id;
                Swal.fire(
                    'Deleted!',
                    'Your file has been deleted.',
                    'success'
                )
            }
        })

    }
</script>

