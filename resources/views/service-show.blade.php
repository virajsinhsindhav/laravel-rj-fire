@extends('layouts.front-app')
@section('title','')
@section('content')
<header class="page-header page-header-dark bg-gradient-primary-to-secondary">
    <div class="page-header-content pt-10">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="page-header-title mb-3">{{$service->name}}</h1>
                    <p class="page-header-text">{{$service->excerpt}}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="svg-border-rounded text-white">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 144.54 17.34" preserveAspectRatio="none" fill="#eff3f9"><path d="M144.54,17.34H0V0H144.54ZM0,0S32.36,17.34,72.27,17.34,144.54,0,144.54,0"></path></svg>
    </div>
</header>
<section class="bg-light py-5">
    <div class="container">
        <!-- <h1>{{$service->name}}</h1> -->
        <div class="row justify-content-center mt-5">
            <div class="col-sm-3">
                    <img class="img-fluid" src="{{ asset('storage/'.$service->picture) }}" />
            </div>
            <div class="col-sm-9 single-post-text">
                {!! $service->description !!}
            </div>
        </div>  
        <hr class="my-5" />
        <div class="text-center"><a class="btn btn-transparent-dark btn-marketing rounded-pill" href="{{url('services')}}">Back to Service Overview</a></div>
    </div>
</section>     
@endsection