@section('title')
    {{'ADD ISSUE TYPE'}}
@endsection
@extends('uber.dashboard.master')
@section('body')
    <div class="row g-0 details-box">
        <div class="col-12">
            <div class="details-heading">
                <h5> @if(!empty($edit)) UPDATE @else ADD  @endif  SERVICE TYPE</h5>
            </div>
        </div>
        <hr class="m-0" />

        <div class="row">
            <form id="myForm" class="edit-form" method="post" action="{{route('save-service')}}">
                @csrf
                <div class="mb-4">
                    <label class="form-label">Name*</label>
                    <input name="name" value="{{!empty($edit)?$SingleService->name:''}}" type="text" class="form-control edit-field" />
                    <input name="id" value="{{!empty($edit)?$SingleService->id:''}}" type="hidden" class="form-control edit-field" />
                    @error('name')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label">Amount*</label>
                    <input name="amount" value="{{!empty($edit)?$SingleService->amount:''}}" type="number" class="form-control edit-field" />
                    @error('amount')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label">Description*</label>
                    <textarea   name="description" id="" cols="30" rows="7" class="form-control edit-field" style="height: 100px;">{{!empty($edit)?$SingleService->description:''}}</textarea>
                    @error('description')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label">Activity Status*</label>
                    <div class="d-flex">
                        <div class="form-check me-4">
                            <input value="0" class="form-check-input radio-btn" type="radio" name="status" id="flexRadioDefault1" @if(!empty($edit)) {{ ($SingleService->status == 0)? 'checked' :''}} @else checked  @endif >
                            <label class="form-check-label" for="flexRadioDefault1">
                                Active
                            </label>
                        </div>
                        <div class="form-check">
                            <input value="1" class="form-check-input radio-btn" type="radio" name="status" id="flexRadioDefault2" @if(!empty($edit)) {{ ($SingleService->status == 1)? 'checked' :''}}  @endif>
                            <label class="form-check-label" for="flexRadioDefault2">
                                Inactive
                            </label>
                        </div>
                    </div>
                </div>
                <div class="d-flex">
                    <a onclick="myFunction()" type="submit" class="btn-reset">Reset</a>
                    <button  type="submit" class="btn-reset active">Save</button>
                </div>
            </form>
        </div>
    </div>
@endsection

<script>
    function myFunction() {
        document.getElementById("myForm").reset();
    }
</script>

