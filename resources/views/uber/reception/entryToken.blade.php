
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Entry Token</title>
    <!-- Font Awesome Intigration -->
    <script src="https://kit.fontawesome.com/0a353b7928.js"></script>
    <link rel="stylesheet" href="{{asset('uber')}}/css/select2.min.css" />
    <!-- Bootstrap Intigration -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />
    <!-- CSS Intigration -->
    <link rel="stylesheet" href="{{asset('uber')}}/css/style.css" />
    <!-- Responsive CSS  -->
    <link rel="stylesheet" href="{{asset('uber')}}/css/responsive.css" />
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
                            <h3 style="font-size: 40px !important;font-family: uberMove !important;margin-bottom: 10px !important; " class="text-center">{{$siteName->name}}</h3>
                            <h3 class="text-center" style="font-size: 25px !important; margin-bottom: 20px !important;">TOKEN - QUEUE MANAGEMENT SYSTEM</h3>

                        </div>
                        <div class="input-field">
                            @if(session('store_data'))
                                <div class="alert alert-dark" role="alert">
                                    <span class="text-danger">{{ session('store_data') }} !!</span>
                                </div>
                            @endif
                            <form id="myForm" method="post" action="{{route('reception-token-save')}}">
                                @csrf
                                <div class="form-group mb-3">
                                    <label class="form-label">Full Name*</label>
                                    <input name="name" type="text" class="form-control custom-input custom-input2 " />
                                    @error('name')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label"
                                    >Mobile (Optional)</label
                                    >
                                    <input name="mobile" type="number" class="form-control custom-input custom-input2" />
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label"
                                    >Vehicles Number (Optional)</label
                                    >
                                    <input name="vehicle_number" type="text" class="form-control custom-input custom-input2" />
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Driver Flow*</label>
                                    <select name="flow" class="form-select custom-input custom-input2">
                                        <option value="">Select Driver Flow</option>
                                        <option value="Car">Car</option>
                                        <option value="Moto">Moto</option>
                                        <option value="Taxi">Taxi</option>
                                    </select>
                                    @error('flow')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label class="form-label">ISSUE TYPE</label>
                                    <select   name="issue_type_id" class="form-select custom-input select2 select2-hidden-accessible new-style" data-placeholder="Select Issue" style="width: 100%; " data-select2-id="2" tabindex="-1" aria-hidden="true" aria-label="Default select example">
                                        <option value="">Select Issue</option>
                                        @foreach($allIssueType as $issue)
                                          <option value="{{$issue->id}}">
                                                    {{$issue->name}}
                                         </option>
                                        @endforeach
                                    </select>
                                    @error('issue_type_id')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button type="submit" class="btn-entry mt-4">
                                    Entry
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 col-md-6 col-12 user-entry-banner"></div>
            </div>
        </div>
    </section>
</main>

<!-- Bootstrap JS  -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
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

        $('#myForm').validate({
            rules: {
                name: {
                    required: true,
                },
                flow: {
                    required: true,
                },
                issue_type_id: {
                    required: true,
                },
            },
            messages: {
                name: {
                    required: "Driver name is required.",
                },
                flow: {
                    required: "Driver flow is required.",
                },
                issue_type_id: {
                    required: "Issue type is required",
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


</body>
</html>
