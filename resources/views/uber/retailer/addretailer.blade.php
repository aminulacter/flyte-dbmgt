@extends('uber.dashboard.master')
@section('title')
    {{'Uber - Add Retailer Point'}}
@endsection
@section('extraCSS')
    <link rel="stylesheet" href="{{asset('uber')}}/css/select2.min.css" />
    {{--<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />--}}

@endsection
@section('body')
    <div class="row g-0 details-box">
        <div class="col-12">
            <div class="details-heading">
                <h5>ADD RETAILER POINT</h5>
            </div>
        </div>
        <hr class="m-0" />

        <div class="row">
            <form class="edit-form" id="myForm" method="post" action="{{route('save-retailer-camp')}}">
                @csrf

                <div class="form-group mb-4">
                    <label class="form-label">Retailer Point Name*</label>
                    <input name="retailer_camp_name" type="text" class="form-control edit-field"  placeholder="Name"/>
                    @error('retailer_camp_name')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form-group mb-4">
                    <label class="form-label">Description*</label>
                    <textarea name="retailer_camp_des" id="" cols="30" rows="7" class="form-control edit-field" placeholder="Description" style="height: 100px;"></textarea>
                    @error('retailer_camp_des')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Add Service Agent * -->
                <div class="form-group mb-4">
                    <label class="form-label">Add Retailer Agent*</label>
                    <select  name="agent[]" multiple="" data-placeholder="Select Retailer Agent" class="form-select edit-field form-control select2 select2-hidden-accessible "  style="width: 100%;" data-select2-id="1" tabindex="-1" aria-hidden="true" aria-label="Default select example">
                        <option value="">Select Retailer Agent</option>
                        @foreach($allUser as $recep)
                            @if ($recep->user_role == 5)
                                <option value="{{$recep->id}}">
                                    {{$recep->first_name.' '.$recep->last_name}}
                                </option>
                            @endif
                        @endforeach
                    </select>

                    @error('agent')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Add Branch Manager* -->
                <div class="form-group mb-4">
                    <label class="form-label">Branch Manager*</label>
                    <select  name="manager"  class="form-select edit-field select2 select2-hidden-accessible"  data-placeholder="Select Retailer Manager" style="width: 100%;" data-select2-id="2" tabindex="-1" aria-hidden="true" aria-label="Default select example">
                        <option value="">Select Retailer Manager</option>
                        @foreach($allUser as $recep)
                            @if ($recep->user_role == 6)
                                <option value="{{$recep->id}}">
                                    {{$recep->first_name.' '.$recep->last_name}}
                                </option>
                            @endif
                        @endforeach
                    </select>
                    @error('manager')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="d-flex">
                    <a onclick="myFunction()" type="submit" class="btn-reset">Reset</a>
                    <button  type="submit" class="btn-reset active">Save</button>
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
    <script>
        function myFunction() {
            document.getElementById("myForm").reset();
        }

    </script>

    <script src="{{asset('uber')}}/jquery-validation/jquery.validate.min.js"></script>
    <script src="{{asset('uber')}}/jquery-validation/additional-methods.min.js"></script>
    <script>
        $(function () {

            $('#myForm').validate({
                rules: {
                    retailer_camp_name: {
                        required: true,
                    },
                    retailer_camp_des: {
                        required: true,
                    },
                    agent: {
                        required: true,
                    },
                    manager: {
                        required:   true ,
                    },

                },
                messages: {
                    retailer_camp_name: {
                        required: "Name field is required.",
                    },
                    retailer_camp_des: {
                        required: " Description field is required.",
                    },
                    agent: {
                        required: "The  Agent field is required.",
                    },
                    manager: {
                        required: "The manager field is required.",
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
@endsection


