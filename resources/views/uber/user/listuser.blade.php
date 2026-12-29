@extends('uber.dashboard.master')
@section('title')
    {{'USERS LIST'}}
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
                    <h5 style="padding: 5px 0px 5px 0px !important;">USERS LIST</h5>
                    <button id="addUser" onclick="document.location='{{route('add-user')}}'" class="btn btn-sm" style="padding: 5px 0px 5px 0px !important; float: right">Add User</button>
                </div>
                <hr class="m-0" />
                <div class="issue-type">
                    <div class="col-12 overflow-auto">
                        <table class="table table-bordered token-table" id="example1" style="width: 1600px" >
                            <thead>
                            <tr>
                                <th scope="col">Sl</th>
                                <th scope="col">Photo</th>
                                <th scope="col">User Type</th>
                                <th scope="col">User Role</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Service Point</th>
                                <th scope="col">Retailer Camp</th>
                                <th scope="col">Mobile No</th>
                                <th scope="col">Status</th>
                                <th scope="col">Joining Date</th>
                                <th scope="col">Update Date</th>
                                <th scope="col">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($allUser as $key => $user)
                                <tr>
                                    <th scope="row">{{$key+1}}</th>
                                    <td>

                                        @if( File::exists(public_path('uberimage/'.$user->photo) ))
                                            <img src="{{asset('uberimage/'.$user->photo)}}" alt="photo">
                                        @else
                                            <img src="{{asset('uber/images/uhero_avatar.png')}}" alt="photo">
                                        @endif

                                    </td>
                                    <td>
                                        @if($user->user_type == 1)
                                            {{'Admin'}}
                                        @elseif($user->user_type == 2)
                                            {{'Manager'}}
                                        @elseif($user->user_type == 3)
                                            {{'Agent'}}
                                        @elseif($user->user_type == 4)
                                            {{'Receptionist'}}
                                        @elseif($user->user_type == 5)
                                            {{'Retailer'}}
                                        @elseif($user->user_type == 6)
                                            {{'Retailer Manager'}}
                                        @elseif($user->user_type == 7)
                                            {{'Virtual Agent'}}
                                        @endif
                                    </td>
                                    <td>
                                        @if($user->user_role == 1)
                                            {{'Admin'}}
                                        @elseif($user->user_role == 2)
                                            {{'Manager'}}
                                        @elseif($user->user_role == 3)
                                            {{'Agent'}}
                                        @elseif($user->user_role == 4)
                                            {{'Receptionist'}}
                                        @elseif($user->user_role == 5)
                                            {{'Retailer'}}
                                        @elseif($user->user_role == 6)
                                            {{'Retailer Manager'}}
                                        @elseif($user->user_type == 7)
                                            {{'Virtual Agent'}}
                                        @endif
                                    </td>
                                    <td>
                                        <a id="name"   onclick="document.location='{{route('edit-user',['id' => $user->id])}}'" >{{$user->first_name.' '.$user->last_name}}</i></a>

                                    </td>
                                    <td>{{$user->email}}</td>
                                    <td>
                                       {{ optional($user->servicepoint) -> point_name}}
                                    </td>
                                    <td>
                                        {{ optional($user->retailercamp) -> retailer_camp_name}}
                                    </td>
                                    <td>{{$user->mobile}}</td>
                                    <td>
                                        <a style="color: black;text-decoration: none" href="{{route('edit-user-status',['id' => $user->id])}}">
                                            {{$user->status == 0 ?'Active':'Inactive'}}
                                        </a>
                                    </td>
                                    <td>{{$user->created_at->format('m-d-y') }}</td>
                                    <td>{{$user->updated_at->format('m-d-y') }}</td>


                                    <td>
                                        <div class="action-box">
                                            <a href="{{route('edit-user',['id' => $user->id])}}"><i class="far fa-edit"></i></a>
                                             @if ($user->service_point > 0  )
                                                <a class="text-white" onclick="alert('Before Delete, Please Detach User From Service Point')" ><i class="fas fa-eye"></i></a>
                                            @elseif ($user->retailer_camp > 0)
                                                <a class="text-white" onclick="alert('Before Delete, Please Detach User From Retailer Camp')" ><i class="fas fa-eye"></i></a>
                                            @elseif ($user->retailer_point > 0 )
                                                <a class="text-white" onclick="alert('Before Delete, Please Detach User From Retailer Point')" ><i class="fas fa-eye"></i></a>
                                            @elseif ($user->counter > 0  )
                                                <a class="text-white" onclick="alert('Before Delete, Please Detach User From Service Point Counter')" ><i class="fas fa-eye"></i></a>
                                            @else
                                                <a class="text-white" onclick="deleteAlert({{$user->id}},this)" ><i class="fas fa-window-close"></i></a>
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

