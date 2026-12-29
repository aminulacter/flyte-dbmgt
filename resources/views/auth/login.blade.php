<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>TOKEN - QUEUE MANAGEMENT SYSTEM</title>
    <!-- Font Awesome Intigration -->
    <script src="https://kit.fontawesome.com/0a353b7928.js"></script>
    <!-- Bootstrap Intigration -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />
    <!-- CSS Intigration -->
    <link rel="stylesheet" href="{{asset('uber')}}/css/style.css"/>
    <!-- Responsive CSS  -->
    <link rel="stylesheet" href="{{asset('uber')}}/css/responsive.css"/>
</head>
<body>
<!-- user Entry -->
<main>
    <section class="user-entry">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-12 display-flex">
                    <div class="entry-form">
                        <div class="text-center">
                            <h3 class="text-center">TOKEN - QUEUE MANAGEMENT SYSTEM</h3>
                            <!--
                            <img
                                class="img-fluid text-center"
                                src="{{asset('uber')}}/images/Uber_logo.png"
                                alt="logo"
                            />
                            -->
                            <h3 style="font-size: 42px !important;font-family: uberMove !important; " class="text-center">{{$siteName->name}}</h3>
                        </div>


                        <form class="admin-form" method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-4">
                                <label class="form-label">User Email*</label>
                                <div class="user">
                                    <img
                                        src="{{asset('uber')}}/images/icon/user.svg"
                                        alt="icon"
                                        class="m-0"
                                    />
                                    <input type="email"
                                           class="form-control user-input @error('email') is-invalid @enderror"
                                           name="email" value="{{ old('email') }}" required autocomplete="email"
                                           autofocus/>

                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <span class="text-danger pt-5" ><strong>@if(session('email_error')){{session('email_error')}}@endif</strong></span>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Password*</label>
                                <div class="user justify-content-between">
                                    <div class="d-flex">
                                        <img
                                            src="{{asset('uber')}}/images/icon/lock-off.svg"
                                            alt="icon"
                                            class="m-0"
                                        />
                                        <input
                                            type="password" id="myInput"
                                            class="form-control user-input  @error('password') is-invalid @enderror"
                                            name="password" required autocomplete="current-password"
                                        />

                                        @error('password')
                                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                         </span>
                                        @enderror
                                    </div>

                                    <img onclick="myFunction()"
                                         src="{{asset('uber')}}/images/icon/eye.svg"
                                         alt="icon"
                                         class="mb-0 me-3"
                                    />
                                </div>
                                <span class="text-danger pt-5" ><strong>@if(session('pass_error')){{session('pass_error')}}@endif</strong></span>
                            </div>
                            <span class="text-danger pt-5" ><strong>@if(session('both_error')){{session('both_error')}}@endif</strong></span>
                            <button class="btn-login" type="submit">Log in</button>
                        </form>
                    </div>
                </div>
                <div
                    class="col-lg-5 col-md-6 col-12 user-entry-banner"
                    style="background-image: url({{asset('uber')}}/images/myllogin.jpg);border-radius: 105px 0px 0px 105px;"
                ></div>
            </div>
        </div>
    </section>
</main>

<!-- Bootstrap JS  -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function myFunction() {
        var x = document.getElementById("myInput");
        if (x.type === "password") {
            x.type = "text";
        } else {
            x.type = "password";
        }
    }
</script>
</body>
</html>
