@extends('layouts.front-app')
@section('title', '| Services')
@section('content')
<header class="page-header page-header-dark bg-gradient-primary-to-secondary">
    <div class="page-header-content pt-10">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="page-header-title mb-3">Our Services</h1>
                    <p class="page-header-text">Our company culture, and how we do things</p>
                </div>
            </div>
        </div>
    </div>
    <div class="svg-border-rounded text-white">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 144.54 17.34" preserveAspectRatio="none" fill="#eff3f9"><path d="M144.54,17.34H0V0H144.54ZM0,0S32.36,17.34,72.27,17.34,144.54,0,144.54,0"></path></svg>
    </div>
</header>

<section class="bg-light py-5">
    <div class="container mt-5">
        <form action="{{ route('addservices') }}" method="post">
            @csrf
            <div class="row">
                @foreach($services as $service)
                <div class="col-lg-4 mb-5">
                    <div class="card lift h-100">
                        <img class="card-img-top" src="{{ asset('storage/'.$service->picture) }}" alt="..."/>
                        <div class="card-body">
                            <h4 class="card-title mb-2">{{$service->name}}</h4>
                            <!--p class="card-text">{!!$service->excerpt!!}</p-->
                        </div>
                        <div class="card-footer bg-transparent border-top">
                            <div class=" d-flex justify-content-between">
                                <a class="btn text-primary" href="{{url('services',$service->slug)}}">Read More...</a>
                                <input type="checkbox" class="btn-check" id="{{$service->id}}" name="id[]" value="{{$service->id}}">
                                <label class="btn btn-primary" for="{{$service->id}}">Add Service</label>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-center">
                        <button class="btn btn-primary btn-booking" style="display: none" type="submit">Booking</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>       
@endsection

@push('css')
<style type="text/css">
   input[type=checkbox] {
        display: none;
    }
</style>
@endpush

@push('script')
<script type="text/javascript">
    $('.btn-check').on( "click", function() {
        console.log( $( this ));
        if ($('.btn-check:checked').length>0) {
            $('.btn-booking').css("display", "block").show();
        } else{
            $('.btn-booking').css("display", "none").hide();
        }

        if ($( this ).is(":checked")) {
            $( this ).next().html('Added');
            $( this ).next().css({"background": "green"});
        } else{
            $( this ).next().html('Add service');
            $( this ).next().css({"background": "blue"});
        }
    });
</script>
@endpush