@extends('layouts.admin-app')
@section('title', 'Edit Pages')
@section('content')
<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-fluid">
        <div class="page-header-content">
            <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                    <h1 class="page-header-title">
                        <div class="page-header-icon"><i data-feather="user"></i></div>
                        Edit Pages
                    </h1>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- Main page content-->
<div class="container mt-4">
    <div class="row">
        <div class="col-xl-12">
            <!-- Account details card-->
            <div class="card mb-4">
                <div class="card-header">Edit Pages</div>
                @include('layouts.admin-partials.notification')
                <div class="card-body">
                    <form action="{{ route('pages.update',$about->id) }}" enctype="multipart/form-data" method="POST">
                        @csrf
                        @method('PUT')
                        <!-- Form Row-->
                        <div class="form-row">
                            <!-- Form Group (Description)-->
                            <div class="form-group col-md-12">
                                <label class="small mb-1" for="excerpt">Aboutus</label>
                                <textarea class="form-control" id="aboutus" name="aboutus" cols="30" rows="2" placeholder="Enter Description">{!! old('aboutus', isset($about) ? $about->aboutus : '') !!}</textarea> 
                            </div>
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
        CKEDITOR.replace( 'page_body',
        {
            height: '800px',
        } );
</script>
@endpush