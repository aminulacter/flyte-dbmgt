@section('title')
    {{'Uber - Agent Dashboard'}}
@endsection
@extends('uber.dashboard.master')
@section('body')
    <div  class="row g-0 p-2 " style="margin-bottom: 0px !important;">
        <div class="col-12">
            <div class="issue-box">
                <div class="issue-header">
                    <h5>Queue Token List</h5>
                    <h5><a class="float-right" style="text-decoration: none; color: {{!empty($allToken)?'red':'navy'}} " href="{{route('manager-agent-unsuccessful-token-list')}}">UnSuccessful Token - {{$allToken}}</a></h5>
                </div>
                <hr class="m-0" />
                <div class="issue-type">
                    <div class="col-12 ">
                        <table class="table table-bordered token-table">
                            <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Token Number</th>
                                <th scope="col">Entry Time</th>
                                <th scope="col">Action</th>
                            </tr>
                            </thead>
                            @if($agent->status == 1 || $agent->counter == 0 || $agent->service_point == 0 || $agent -> servicepoint -> status  == 1 || $agent->countername -> status  == 1 )
                                @if($agent->status == 1)
                                    <span style="text-align: center;display: block;margin: 0 auto; color: red">{{'Your Current Status Is inactive'}}</span>
                                @elseif($agent->counter == 0)
                                    <span style="text-align: center;display: block;margin: 0 auto; color: red">{{'Not Assign Any Counter'}}</span>
                                @elseif($agent->service_point == 0)
                                    <span style="text-align: center;display: block;margin: 0 auto; color: red">{{'Not Assign Any Service Point'}}</span>
                                @elseif($agent -> servicepoint -> status  == 1)
                                    <span style="text-align: center;display: block;margin: 0 auto; color: red">{{'Your Service Point Status Is inactive '}}</span>
                                @elseif($agent->countername -> status  == 1)
                                    <span style="text-align: center;display: block;margin: 0 auto; color: red">{{'Your Counter Status Is inactive '}}</span>
                                @endif
                            @else
                                <tbody>

                                </tbody>
                            @endif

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

    <script>

        console.log('kaj');

        $.ajaxSetup({
            headers:{
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        })
        setInterval(function (){
            $.ajax({
                type:"GET",
                dataType:'json',
                url:'queue/tokenlist',
                success: function (result){
                    var info = "";
                    var sl = 1;
                    $.each(result,function (key,value){
                        info = info + "<tr>";
                        info = info + "<td>"+ sl++ +"</td>";
                        info = info + "<td>"+ 'TOKEN-'+ value.token_number +"</td>";
                        info = info + "<td>"+  value.formattedDate +"</td>";
                        info = info + "<td>";

                        info = info + "<button    onclick='claimRoute("+value.id+")'  style='margin-right: 2px'    class='btn-claim '>Claim</button>";

                        info = info + "</td>";
                        info = info + "</tr>";

                    })
                    $('tbody').html(info);
                    console.log('hello');

                }
            });
        },2000)

    </script>
    <script>
        function claimRoute(id){
            window.location='token/serving/manager/'+id;
        }
    </script>
@endsection

