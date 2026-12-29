@extends('uber.dashboard.master')
@section('extraCSS')
    <link rel="stylesheet" href="{{asset('uber')}}/css/select2.min.css" />
    <style>
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: crimson !important;
        }
    </style>
@endsection
@section('body')
    <div class="row g-0 p-2" style="background-color: aqua">
        <div class="col-12">
            <div class="issue-box pb-3 mb-5">
                <div class="issue-header">
                    <h5>Token - {{$token->token_number}}</h5>
                </div>
                <hr class="m-0" />

                <div class="pb-5">
                    <form id="myForm" class="edit-form" method="post" action="{{route('manager-virtual-token-served',['id' => $token->id])}}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">

                            <label class="form-label">Issu Type*</label>
                            <select id="selectType"  name="issue_type_id"  class=" form-select edit-field form-control select2 select2-hidden-accessible"  data-placeholder="Select Issue Type" style="width: 100%;" data-select2-id="9" tabindex="-1" aria-hidden="true" aria-label="Default select example">
                                <option value="">Select Issue Type</option>
                                @foreach($issues as $issue)
                                    <option value="{{$issue->id}}" @if ($token->issue_type_id == $issue->id){{'selected'}}@endif >
                                        {{$issue->name}}
                                    </option>
                                @endforeach
                            </select>


                            <input type="hidden" id="mulid" value="{{$token->id}}">
                        </div>

                        <hr>

                        <div class="form-group mb-4">
                            <label for="sagent1" class="form-label">Service Agent Message</label>
                            <textarea name="s_agent" class="form-control" id="sagent1" rows="2">{{$token->s_agent}}</textarea>
                            @error('s_agent')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="form-group mb-4">
                            <table class="table table-bordered token-table">
                                <thead style="text-align: left">
                                <tr>
                                    <th scope="col">Virtual Agent Reply</th>
                                </tr>
                                </thead>

                                <tbody id="hi" style="text-align: left">

                                </tbody>
                            </table>
                        </div>

                        <hr>

                        <div class="form-group mb-4">
                            <label class="form-label">Service Type*</label>
                            <select required id="selectType"  name="service_type[]" multiple=""  class="myactivity form-select edit-field form-control select2 select2-hidden-accessible"  data-placeholder="Select Service Type" style="width: 100%;" data-select2-id="" tabindex="-1" aria-hidden="true" aria-label="Default select example">
                                <option value="">Select Service Type</option>
                                @foreach($service as $recep)
                                    <option value="{{$recep->id}}" data-city="{{$recep->amount}}" >
                                        {{$recep->name}}
                                    </option>
                                @endforeach
                            </select>
                            @error('service_type')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Amount*</label>
                            <input id="SAmount" type="text" name="amount" readonly class="form-control edit-field" />
                        </div>

                        <div class="form-group mb-4">
                            <label class=" form-label">Status*</label>
                            <select  name="status" class="form-select edit-field" aria-label="Default select example" >
                                <option value="">Select Status</option>
                                <option value="0">Complete</option>
                                <option value="1">Incomplete</option>
                            </select>
                            @error('status')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <hr>



                        <div class="d-flex">
                            <button type="submit" class="btn-reset active">Save</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
@section('extraJS')
    <!-- jQuery -->
    <script src="{{asset('uber')}}/data-table/jquery/jquery.min.js"></script>


    <script>
        $.ajaxSetup({
            headers:{
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        })



        setInterval(function (){
            var id = $('#mulid').val();
            $.ajax({
                type:"GET",
                dataType:'json',
                url:'receive/message/'+id,
                success: function (result){
                    var info = "";
                    var sl = 1;
                    $.each(result,function (key,value){
                        info = info + "<tr>";
                        if (!$.trim(value.v_agent)){
                            info = info + "<td style='color: navy;font-size: 18px;'>";
                            info = info + "Your query sent to the virtual agent";
                            info = info + "</td>";

                        }else if ("start" == value.v_agent){
                            info = info + "<td style='color: green;font-size: 18px;'>";
                            info = info + "Please wait, the virtual virtual agent is start working based on your query   <img style='height:80px; width:auto;' src='{{asset('uber/images/virtualworking.gif')}}'/>";
                            info = info + "</td>";
                        }else {
                            info = info + "<td style='color: mediumvioletred;font-size: 17px;'>"+ value.v_agent +"</td>";
                            $(document).ready(function() {
                                virtualAgentMessage();
                            });
                        }

                        info = info + "</tr>";
                    })
                    $('#hi').html(info);
                    console.log('hello');

                }
            });
        },2000)
    </script>



    <script src="{{asset('uber')}}/js/select2.full.min.js"></script>
    <script>
        $(function () {
            //Initialize Select2 Elements
            $('.select2').select2()

            //Initialize Select2 Elements
            $('.select2bs4').select2({
                theme: 'bootstrap4'
            })

        })

    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $(".myactivity").change(function(event) {
                var total = 0;
                $(".myactivity option:selected").each(function() {
                    total += parseInt($(this).data('city'));
                });

                if (total == 0) {
                    $('#SAmount').val(0);
                } else {
                    $('#SAmount').val(total);
                }
            });
        });
    </script>

    <script src="{{asset('uber')}}/jquery-validation/jquery.validate.min.js"></script>
    <script src="{{asset('uber')}}/jquery-validation/additional-methods.min.js"></script>
    <script>
        $(function () {

            $('#myForm').validate({
                rules: {
                    service_type: {
                        required: false,
                    },
                    status: {
                        required: true,
                    }
                },
                messages: {
                    service_type: {
                        required: "Service Type field is required.",
                    },
                    status: {
                        required: "Status field is required.",
                    }
                },
                errorElement: 'span',
                errorPlacement: function (error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-group').append(error);
                },
                highlight: function (element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function (element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            virtualAgentMessage1();
        });
    </script>


@endsection
