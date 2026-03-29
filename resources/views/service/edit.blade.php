@extends('layouts.admin-app')
@section('title', 'Edit Services')

@section('content')
<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-fluid">
        <div class="page-header-content">
            <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                    <h1 class="page-header-title">
                        <div class="page-header-icon"><i data-feather="user"></i></div>
                        Edit Service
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
                <div class="card-header">Edit Service</div>
                @include('layouts.admin-partials.notification')
                <div class="card-body">
                    <form action="{{ route('service.update',$service->id) }}" enctype="multipart/form-data" method="POST">
                        @csrf
                        @method('PUT')
                        <!-- Form Group (Name)-->
                        <div class="form-group">
                            <label class="small mb-1" for="inputName">Service Name</label>
                            <input name="name" class="form-control" id="inputName" type="text" placeholder="Enter Name" value="{{ old('name', isset($service) ? $service->name : '') }}" />
                        </div> 
                        <!-- Form Row-->
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label class="small mb-1" for="excerpt">Service Excerpt</label>
                                <textarea class="form-control" id="excerpt" name="excerpt" cols="30" rows="2" placeholder="Enter Excerpt">{{ old('excerpt', isset($service) ? $service->excerpt : '') }}</textarea> 
                            </div>
                        </div>

                        <!-- Form Row-->
                        <div class="form-row">
                            <!-- Form Group (Description)-->
                            <div class="form-group col-md-12">
                                <label class="small mb-1" for="excerpt">Description</label>
                                <textarea class="form-control" id="description" name="description" cols="30" rows="2" placeholder="Enter Description">{!! old('description', isset($service) ? $service->description : '') !!}</textarea> 
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-control-label" for="input-picture">Picture</label>
                            <div class="custom-file">
                                <input type="file" name="picture" class="custom-file-input mb-3" id="input-picture" accept="image/*">
                                <label class="custom-file-label" for="input-picture">Select picture</label>
                                <img src="{{ old('picture', isset($service) ? asset('storage/'.$service->picture) : '') }}" width='100' class="mb-3">
                            </div>
                        </div>
                        <!-- Save button-->
                        <div class="mt-4 mb-0">
                            <div class="d-grid mb-3">
                                <button class="btn btn btn-primary" name="update">Edit service</button>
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
        .create( document.querySelector( '#description' ) )
        .then( editor => {
                console.log( editor );
        } )
        .catch( error => {
                console.error( error );
        } );
</script>
@endpush