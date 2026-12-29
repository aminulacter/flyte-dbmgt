@extends('uber.dashboard.master')
@section('title')
    {{'USERS ADD'}}
@endsection
@section('body')
    <div class="row g-0 details-box">
        <div class="col-12">
            <div class="details-heading">
                <h5>@if(!empty($edit)) UPDATE @else ADD  @endif USER</h5>
            </div>
        </div>
        <hr class="m-0" />

        <div class="row">
            <form id="myForm" class="edit-form" autocomplete="off" method="post" action="{{route('save-user')}}" enctype="multipart/form-data">
                @csrf
                @method('POST')
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="form-label">First Name*</label>
                        <input type="text" name="first_name" value="{{!empty($edit)?$SingleUser->first_name:old('first_name')}}" class="form-control edit-field"  placeholder="First Name"/>
                        <input name="id" value="{{!empty($edit)?$SingleUser->id:''}}" type="hidden" class="form-control edit-field" />
                        @error('first_name')
                        <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label class="form-label">Last Name*</label>
                        <input name="last_name" type="text" value="{{!empty($edit)?$SingleUser->last_name:old('last_name')}}" class="form-control edit-field"  placeholder="Last Name"/>
                        @error('last_name')
                        <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="form-group mb-4">
                    <label class="form-label">Email*</label>
                    <input name="email" type="email" value="{{!empty($edit)?$SingleUser->email:old('email')}}" class="form-control edit-field"  placeholder="Email"/>
                    @error('email')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form-group mb-4">
                    <label class="form-label">Password*</label>
                    <input name="password" type="password" id="password" class="form-control edit-field"  placeholder="Password"/>
                    @error('password')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form-group mb-4">
                    <label class="form-label">Confirm Password*</label>
                    <input name="confirm_password" type="password" class="form-control edit-field"  placeholder="Confirm Password"/>
                    @error('confirm_password')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form-group mb-4">
                    <label class="form-label">User Type*</label>
                    <select id="user_type" name="user_type" class="form-select edit-field" aria-label="Default select example">
                        <option value="" >Select User Type</option>
                        <option value="1" @if(!empty($edit)) {{ ($SingleUser->user_type == 1)? 'selected' :''}}   @endif>Admin</option>
                        <option value="2" @if(!empty($edit)) {{ ($SingleUser->user_type == 2)? 'selected' :''}}   @endif>Branch Manager</option>
                        <option value="3" @if(!empty($edit)) {{ ($SingleUser->user_type == 3)? 'selected' :''}}   @endif>Service Agent</option>
                        <option value="4" @if(!empty($edit)) {{ ($SingleUser->user_type == 4)? 'selected' :''}}   @endif>Receptionist</option>
                        <option value="6" @if(!empty($edit)) {{ ($SingleUser->user_type == 6)? 'selected' :''}}   @endif>Retailer Manager</option>
                        <option value="5" @if(!empty($edit)) {{ ($SingleUser->user_type == 5)? 'selected' :''}}   @endif>Retailer Agent</option>
                        <option value="7" @if(!empty($edit)) {{ ($SingleUser->user_type == 7)? 'selected' :''}}   @endif>Virtual Agent</option>
                    </select>
                    @error('user_type')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form-group mb-4">
                    <label class="form-label">User Role*</label>
                    <select name="user_role" class="form-select edit-field" aria-label="Default select example">
                        <option value="">Select User Role</option>
                        <option value="1" @if(!empty($edit)) {{ ($SingleUser->user_role == 1)? 'selected' :''}}   @endif>Admin</option>
                        <option value="2" @if(!empty($edit)) {{ ($SingleUser->user_role == 2)? 'selected' :''}}   @endif>Branch Manager</option>
                        <option value="3" @if(!empty($edit)) {{ ($SingleUser->user_role == 3)? 'selected' :''}}   @endif>Service Agent</option>
                        <option value="4" @if(!empty($edit)) {{ ($SingleUser->user_role == 4)? 'selected' :''}}   @endif>Receptionist</option>
                        <option value="6" @if(!empty($edit)) {{ ($SingleUser->user_role == 6)? 'selected' :''}}   @endif>Retailer Manager</option>
                        <option value="5" @if(!empty($edit)) {{ ($SingleUser->user_role == 5)? 'selected' :''}}   @endif>Retailer Agent</option>
                        <option value="7" @if(!empty($edit)) {{ ($SingleUser->user_role == 7)? 'selected' :''}}   @endif>Virtual Agent</option>
                    </select>
                    @error('user_role')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class=" form-group mb-4">
                    <label class="form-label">Mobile No*</label>
                    <input name="mobile" value="{{!empty($edit)?$SingleUser->mobile:old('mobile')}}" type="tel" class="form-control edit-field" placeholder="Mobile No"/>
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
                    <img id="output" style=" margin-right: 15px;"   height="100px" width="100px">
                    @if(!empty($edit))

                        <img id="output"

                             src="{{  File::exists( (public_path('uberimage/'.$SingleUser->photo)) ) ?  asset('uberimage/'.$SingleUser->photo) : asset('uber/images/uhero_avatar.png')}}"

                             style="margin-right: 15px;"   height="100px" width="100px">
                    @endif



                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="">
                        <label class="form-label">Activity Status*</label>
                        <div class="d-flex">
                            <div class="form-check me-4">
                                <input value="0" class="form-check-input radio-btn" type="radio" name="status" id="flexRadioDefault1" @if(!empty($edit)) {{ ($SingleUser->status == 0)? 'checked' :''}} @else checked  @endif >
                                <label class="form-check-label" for="flexRadioDefault1">
                                    Active
                                </label>
                            </div>
                            <div class="form-check">
                                <input value="1" class="form-check-input radio-btn" type="radio" name="status" id="flexRadioDefault2" @if(!empty($edit)) {{ ($SingleUser->status == 1)? 'checked' :''}}  @endif>
                                <label class="form-check-label" for="flexRadioDefault2">
                                    Inactive
                                </label>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="d-flex justify-content-between align-items-center">


                    <div class="d-flex mt-3" >
                        <a onclick="myFunction()" type="submit" class="btn-reset">Reset</a>
                        <button type="submit" class="btn-reset active">Save</button>
                    </div>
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
                        required:  @if(!empty($edit)) false @else true @endif,
                    },
                    user_type: {
                        required: true,
                    },
                    user_role: {
                        required: true,
                        equalTo: '#user_type',
                    },

                    password: {
                        required:   @if(!empty($edit)) false @else true @endif  ,
                        minlength: 6
                    },
                    confirm_password: {
                        required: @if(!empty($edit)) false @else true @endif ,
                        equalTo: '#password',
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
                    password: {
                        required: "The password field is required.",
                        minlength: "Password will be minimum 6 characters or number"
                    },
                    confirm_password: {
                        required: "The confirm password and password must match",
                        equalTo: "Confirm password does not match"
                    },
                    user_type: {
                        required: "Select User Type.",
                    },
                    user_role: {
                        required: "Select User Role.",
                        equalTo: "The User Type and User Role must match"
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
