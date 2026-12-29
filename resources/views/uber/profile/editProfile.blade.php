@extends('uber.dashboard.master')
@section('title')
    {{'Uber - Edit Profile'}}
@endsection
@section('body')
    <div class="row g-0 details-box">
        <div class="col-12">
            <div class="details-heading">
                <h5>EDIT PROFILE INFORMATION</h5>
            </div>
        </div>
        <hr class="m-0" />

        <div class="row">
            <form id="myForm" class="edit-form" method="post" action="{{route('update-profile')}}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="form-label">First Name*</label>
                        <input type="text" name="first_name" value="{{$profile->first_name}}" class="form-control edit-field"  placeholder="First Name"/>
                        <input name="id" value="{{$profile->id}}" type="hidden" class="form-control edit-field" />
                        @error('first_name')
                        <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label class="form-label">Last Name*</label>
                        <input name="last_name" type="text" value="{{$profile->last_name}}" class="form-control edit-field"  placeholder="Last Name"/>
                        @error('last_name')
                        <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="form-group mb-4">
                    <label class="form-label">Email*</label>
                    <input name="email" type="email" value="{{$profile->email}}" class="form-control edit-field"  placeholder="Email"/>
                    @error('email')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form-group mb-4">
                    <label class="form-label">Mobile No*</label>
                    <input name="mobile" type="tel" value="{{$profile->mobile}}" class="form-control edit-field" placeholder="Mobile No"/>
                    @error('mobile')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group mb-4">
                    <label class="form-label">Select Photo*</label>
                    <div class="edit-field d-flex align-items-center">
                        <input onchange="loadFile(event)" name="photo"  type="file" class="ms-2" id="inputGroupFile03 imgInp" aria-describedby="inputGroupFileAddon03" aria-label="Upload">
                        @error('photo')
                        <p class="text-danger">{{ $message }}</p>
                        @enderror

                    </div>
                    <img id="output" style="float: left; margin-right: 15px;"   height="100px" width="100px">

                    <img id="output"
                         src="{{ File::exists(public_path('uberimage/'.Auth::user()->photo))  ? asset('uberimage/'.Auth::user()->photo) : asset('uber/images/uhero_avatar.png') }}"
                         style="float: left; margin-right: 15px; border: 1px solid "   height="100px" width="100px">
                </div>


                <div class="d-flex py-3">
                    <a onclick="myFunction()" type="submit" class="btn-reset">Reset</a>
                    <button  type="submit" class="btn-reset active">Save</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('extraJS')
    <script>
        function myFunction() {
            document.getElementById("myForm").reset();
        }

    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="{{asset('uber')}}/jquery-validation/jquery.validate.min.js"></script>
    <script src="{{asset('uber')}}/jquery-validation/additional-methods.min.js"></script>
    <script>
        $(document).ready(function(){
            $("#output").hide();

        });
        var loadFile = function(event) {
            var reader = new FileReader();
            reader.onload = function(){
                var output = document.getElementById('output');
                output.src = reader.result;
                $("#output").show();
            };
            reader.readAsDataURL(event.target.files[0]);
        };
    </script>

    <script>
        $(function () {

            $('#myForm').validate({
                rules: {
                    first_name: {
                        required: true,
                    },
                    last_name: {
                        required: true,
                    },
                    email: {
                        required: true,
                    },
                    mobile: {
                        required: true,
                    },
                    photo: {
                        required:  @if(empty($profile->photo)) true @else false  @endif,
                    },

                },
                messages: {
                    first_name: {
                        required: "The first name field is required.",
                    },
                    last_name: {
                        required: "The last name field is required.",
                    },
                    email: {
                        required: "The email field is required.",
                    },
                    photo: {
                        required: "The photo field is required.",
                    },
                    mobile: {
                        required: "The mobile field is required.",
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
