@section('title')
    {{'Uber - Edit Counter'}}
@endsection
@extends('uber.dashboard.master')
@section('extraCSS')
    <link rel="stylesheet" href="{{asset('uber')}}/css/select2.min.css" />
@endsection
@section('body')
    <div class="row g-0 details-box" style="margin-bottom: 250px !important;">
        <div class="col-12">
            <div class="details-heading">
                <h5>Edit Retailer Point </h5>
            </div>
        </div>
        <hr class="m-0" />

        <div class="row">
            <form id="myFrom" class="edit-form" method="post" action="{{route('update-retailer-point',['id'=>$counter->id])}}">
                @csrf
                @method('PUT')
                <div class="form-group mb-4">
                    <label class="form-label">Retailer Point Name/No*</label>
                    <input name="retailer_point_name" value="{{$counter ->retailer_point_name}}" type="text" class="form-control edit-field" placeholder="Counter Number"/>
                    @error('retailer_point_name')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Add Customer Service Agent * -->
                <div class="form-group mb-4">
                    <label class="form-label">Edit Service Agent*</label>
                    <select  name="counter_agent"  class="form-select edit-field select2 select2-hidden-accessible"  data-placeholder="Select Agent" style="width: 100%;" data-select2-id="9" tabindex="-1" aria-hidden="true" aria-label="Default select example">
                        <option value="">Select Agent</option>
                        @foreach($allUser as $recep)
                            @if ($recep->user_role == 5)
                                <option value="{{$recep->id}}" {{ ($counter->retailer_point_agent == $recep->id )?'selected':'' }}>
                                    {{$recep->first_name.' '.$recep->last_name}}
                                </option>
                            @endif
                        @endforeach
                    </select>

                    @error('counter_agent')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="d-flex">
                    <button  type="submit" class="btn-reset active">Update</button>
                </div>
            </form>
        </div>
    </div>
@endsection
@section('extraJS')
    <!-- jQuery -->
    <script src="{{asset('uber')}}/data-table/jquery/jquery.min.js"></script>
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

    <script src="{{asset('uber')}}/jquery-validation/jquery.validate.min.js"></script>
    <script src="{{asset('uber')}}/jquery-validation/additional-methods.min.js"></script>
    <script>
        $(function () {

            $('#myFrom').validate({
                rules: {
                    counter_name: {
                        required: true,
                    },
                    counter_agent: {
                        required: true,
                    },

                },
                messages: {
                    counter_name: {
                        required: "Counter number is required.",
                    },
                    counter_agent: {
                        required: "Agent is required.",
                    },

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
@endsection

