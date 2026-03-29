@extends('layouts.admin-app')
@section('title', 'Settings')
@section('content')
<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-fluid">
        <div class="page-header-content">
            <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                    <h1 class="page-header-title">
                        <div class="page-header-icon"><i data-feather="settings"></i></div>
                        Settings
                    </h1>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- Main page content-->
<div class="container mt-4">
    <div class="row">
        <div class="col-xl-8">
            <!-- Account details card-->
            <div class="card mb-4">
                <div class="card-header">Settings</div>
                @include('layouts.admin-partials.notification')
                <div class="card-body">
                    <form action="{{ route('settings.update',$contact->id) }}" enctype="multipart/form-data" method="POST">
                        @csrf
                        @method('PUT')
                        <!-- Form Row-->
                        <div class="form-row">
                            <!-- Form Group (Address)-->
                            <div class="form-group col-md-12">
                                <label class="small mb-1" for="address">Address</label>
                                <textarea class="form-control" id="address" name="address" cols="30" rows="2" placeholder="Enter Address">{!! old('address', isset($contact) ? $contact->address : '') !!}</textarea> 
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="small mb-1" for="mobileNo">Mobile No.</label>
                            <input name="mobileNo" class="form-control" id="mobileNo" type="tel" placeholder="Enter Mobile No" value="{{ old('mobileNo', isset($contact) ? $contact->mobileNo : '') }}" />
                        </div>

                        <div class="form-group">
                            <label class="small mb-1" for="email">Email</label>
                            <input name="email" class="form-control" id="email" type="email" placeholder="Enter Mobile No" value="{{ old('email', isset($contact) ? $contact->email : '') }}" />
                        </div>


                        <!-- Save button-->
                        <div class="mt-4 mb-0">
                            <div class="d-grid mb-3">
                                <button class="btn btn btn-primary" name="update">Edit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/29.0.0/classic/ckeditor.js"></script>
<script>
ClassicEditor
        .create( document.querySelector( '#aboutus' ) )
        .then( editor => {
                console.log( editor );
        } )
        .catch( error => {
                console.error( error );
        } );
</script>
@endpush