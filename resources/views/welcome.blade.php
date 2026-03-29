@extends('layouts.front-app')
@section('content')
<!-- Page Header-->
<header class="page-header-ui page-header-ui-light bg-img-cover overlay overlay-light overlay-80 py-10" style="background-image: url('{{asset('/frontend-assets/img/banner-rj-fire.jpg')}}')">
    <div class="page-header-ui-content py-5 position-relative">
        <div class="container px-5">
            <div class="row gx-5 justify-content-center">
                <div class="col-xl-8 col-lg-10 text-center">
                    <h1 class="page-header-ui-title">RJ Fire Protection</h1>
                    <p class="page-header-ui-text mb-5">RJ Fire Protection Service specialise in fire protection services tailored to meet individual needs in the corporate and governmental sectors.</p>
                    <a class="btn btn-primary fw-500 me-2" href="{{url('/contact-us')}}">Get Started</a>
                </div>
            </div>
        </div>
    </div>
    <div class="svg-border-rounded bg-light text-white">
        <!-- Rounded SVG Border-->
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 144.54 17.34" preserveAspectRatio="none" fill="#eff3f9"><path d="M144.54,17.34H0V0H144.54ZM0,0S32.36,17.34,72.27,17.34,144.54,0,144.54,0"></path></svg>
    </div>
</header>

<section class="py-5 bg-light">
    <div class="container px-5">
        <div class="row gx-5 justify-content-center">
            <div class="col-lg-6">
                <div class="mb-5 text-center">
                    <div class="text-xs text-uppercase-expanded mb-2"><h2 class="mb-0 text-primary">Our Services</h2></div>
                    <p class="lead mb-0">We Believe in Service, and you Know that</p>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            @foreach($services as $service)
            <div class="col-md-6 col-lg-4 col-xl-3 mb-5">
                <a class="card lift h-100" href="#!">
                    <img class="card-img-top" src="{{  asset('storage/'.$service->picture) }}" alt="..." />
                    <div class="card-body text-center py-3"><h6 class="card-title mb-0">{{$service->name}}</h6></div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-img-cover overlay overlay-white overlay-80 py-10" style="">
    <div class="container px-5 z-1">
        <div class="">
            <h1>About us</h1>
            @foreach($aboutuss as $aboutus)
            <p>{!! $aboutus->aboutus !!}</p>
            @endforeach
        </div>
    </div>
</section>


@endsection

@push('css')

@endpush

@push('script')

@endpush