@extends('uber.dashboard.master')
@section('title')
    {{'Uber - Counter List'}}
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
                    <h5 style="padding: 5px 0px 5px 0px !important;">COUNTER LIST</h5>
                </div>
                <hr class="m-0" />
                <div class="issue-type">
                    <div class="col-12">
                        <table class="table table-bordered token-table" id="example1">
                            <thead>
                            <tr>
                                <th scope="col">Sl</th>
                                <th scope="col">Counter</th>
                                <th scope="col">Agent</th>
                                <th scope="col">Service Point</th>
                                <th scope="col">Create Date</th>
                                <th scope="col">Update date</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($allCounter as $key => $counter)
                                <tr>
                                    <th scope="row">{{$key+1}}</th>
                                    <td>{{'Counter - '.$counter->counter_name}}</td>
                                    <td>{{optional($counter->agentname)->first_name.' '.optional($counter->agentname)->last_name}}</td>
                                    <td>{{optional($counter->pointname)->point_name}}</td>
                                    <td>{{$counter->created_at->format('m-d-y , g:i A')}}</td>
                                    <td>{{$counter->updated_at->format('m-d-y , g:i A')}}</td>
                                    <td>
                                        <a style="color: black;text-decoration: none" href="{{route('status-counter',['id' => $counter->id])}}">
                                            {{$counter->status == 0 ?'Active':'Inactive'}}
                                        </a>
                                    </td>

                                    <td>
                                        <div class="action-box">
                                            <a href="{{route('edit-counter',['id' => $counter->id])}}"><i class="far fa-edit"></i></a>
                                            <a class="text-white" href="{{route('delete-counter',['id' => $counter->id])}}" ><i class="fas fa-window-close"></i></a>
                                           <!-- <a class="text-white" onclick="deleteAlert({{$counter->id}},this)" ><i class="fas fa-window-close"></i></a> -->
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
                window.location='counter-delete/' + $id;
                //var idi = $id;
                //window.location={{url('')}};
                Swal.fire(
                    'Deleted!',
                    'Your file has been deleted.',
                    'success'
                )
            }
        })

    }
</script>


