@extends('uber.dashboard.master')
@section('extraCSS')
    <link rel="stylesheet" href="{{asset('uber')}}/css/select2.min.css" />
@endsection
@section('body')
    <div class="row g-0 p-2">
        <div class="col-12">
            <div class="issue-box pb-3 mb-5">
                <div class="issue-header">
                    <h5>Token - {{$token->token_number}}</h5>
                </div>
                <hr class="m-0" />

                <div class="pb-5">
                    <form id="myForm" class="edit-form" method="post" action="{{route('v-agent-token-served',['id' => $token->id])}}">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label class="form-label">Issu Type</label>
                            <input type="text" value="{{optional($token->issuename)->name}}" readonly class="form-control edit-field" />
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Driver Name</label>
                            <input type="text" value="{{$token->name}}" readonly class="form-control edit-field" />
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Driver Mobile</label>
                            <input type="text" value="{{$token->mobile}}" readonly class="form-control edit-field" />
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Vehicles Number</label>
                            <input type="text" value="{{$token->vehicle_number}}" readonly class="form-control edit-field" />
                        </div>

                        <div class="mb-4">
                            <label style="color: green" class="form-label">Service Agent Info:</label>
                            <input style="background-color: aquamarine;border: 1px solid" type="text" readonly class="form-control edit-field"
                            value="{{$token->agentname->first_name.' '.$token->agentname->last_name}} - {{$token->mobile}} - {{optional($token->servicepoint)->point_name}}{{optional($token->retailerpoint)->retailer_camp_name}}"
                             />
                        </div>

                        <div class="form-group mb-4">
                            <label for="sagent1" class="form-label">Service Agent Message<span style="color: red">*</span></label>
                            <textarea   name="s_agent" class="form-control" id="sagent1" rows="2">{{$token->s_agent}}</textarea>
                            @error('s_agent')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="form-group mb-4">
                            <label for="sagent11" class="form-label">Virtual Agent Message<span style="color: red">*</span></label>
                            <textarea placeholder="Please type solution"  name="v_agent" class="form-control" id="sagent11" rows="2"></textarea>
                            @error('v_agent')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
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
        var $selectType = $( '#selectType' ),
            $selectAmount = $( '#selectAmount' ),
            $options = $selectAmount.find( 'option' );

        $selectType.on( 'change', function() {
            $selectAmount.html( $options.filter( '[value="' + this.value + '"]' ) );
        } ).trigger( 'change' );
    </script>

    <script src="{{asset('uber')}}/jquery-validation/jquery.validate.min.js"></script>
    <script src="{{asset('uber')}}/jquery-validation/additional-methods.min.js"></script>
    <script>
        $(function () {

            $('#myForm').validate({
                rules: {
                    v_agent: {
                        required: true,
                    },
                    status: {
                        required: true,
                    }
                },
                messages: {
                    v_agent: {
                        required: "This field field is required.",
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
@endsection
