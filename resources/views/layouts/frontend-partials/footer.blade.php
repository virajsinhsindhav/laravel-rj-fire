<div id="layoutDefault_footer">
    <footer class="footer pt-10 pb-5 mt-auto bg-dark footer-dark">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="footer-brand">{{ config('app.name') }} Protection</div>
                    <div class="mb-3">Setup fire protection equipment in your space. Like, School and Collage, Flate, Multiplax, and more... </div>
                    
                </div>
                <div class="col-lg-9">
                    <div class="row">
                        <div class="col-lg-7 col-md-6 mb-5 mb-lg-0">
                            <div class="text-uppercase-expanded text-xs mb-4">Services</div>
                            <ul class="list-unstyled mb-0">
                                @foreach($fooservices as $fooservice)
                                <li class="mb-2"><a href="#">{{$fooservice->name}}</a></li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="col-lg-5 col-md-6">
                            <div class="text-uppercase-expanded text-xs mb-4">Contact US</div>
                            <ul class="list-unstyled mb-0">
                                @foreach($contacts as $contact)
                                <li class="mb-2">{{ $contact->address }}</li>
                                <li class="mb-2"><strong>Mobile: </strong><a href="tel:+91{{ $contact->mobileNo }}" title="Call Us" rel="nofollow">(+91) {{ $contact->mobileNo }}</a></li>
                                <li><strong>E-mail: </strong><a href="mailto:{{ $contact->email }}" title="Email Us" rel="nofollow">{{ $contact->email }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-5" />
            <div class="row align-items-center">
                <div class="col-md-12 small text-center">Copyright &copy; <a href="{{url('/')}}">{{ config('app.name') }}</a> {{date('Y')}}</div>
            </div>
        </div>
    </footer>
</div>