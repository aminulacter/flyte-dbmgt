@section('title')
    {{'ADD ISSUE TYPE'}}
@endsection
@extends('uber.dashboard.master')
@section('body')
    <div class="row g-0 details-box">
        <div class="col-12">
            <div class="details-heading">
                <h5>  Website Name</h5>
            </div>
        </div>
        <hr class="m-0" />

        <div class="row">
            <form id="myForm" class="edit-form" method="post" action="{{route('save-site-name',['id'=>$name->id])}}">
                @csrf
                @method('POST')
                <div class="mb-4">
                    <label class="form-label">Name*</label>
                    <input required name="name" value="{{$name->name}}" type="text" class="form-control edit-field" />
                    @error('name')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="d-flex">
                    <button  type="submit" class="btn-reset active">Save</button>
                </div>
            </form>
        </div>
    </div>
@endsection



