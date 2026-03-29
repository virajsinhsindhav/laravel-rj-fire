@extends('layouts.front-app')
@section('title', '| Contact Us')
@section('content')
<header class="page-header page-header-dark bg-gradient-primary-to-secondary">
    <div class="page-header-content pt-10">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="page-header-title mb-3">Contact us</h1>
                    <p class="page-header-text">Have questions? We're here to help!</p>
                </div>
            </div>
        </div>
    </div>
    <div class="svg-border-rounded text-light">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 144.54 17.34" preserveAspectRatio="none" fill="currentColor"><path d="M144.54,17.34H0V0H144.54ZM0,0S32.36,17.34,72.27,17.34,144.54,0,144.54,0"></path></svg>
    </div>
</header>


<section class="bg-light py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h1 class="mb-3">Quick Contect</h1>
                @include('layouts.frontend-partials.notification')

                {{ Form::open(array('route' => 'send-message','class' =>'test')) }} 
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            {{ Form::label('inputName', 'Full name', array('class' => 'text-dark')) }}<span class="text-danger">*</span>

                            {{Form::text('inputName', '', ['class' => 'form-control py-4', 'id' => 'inputName', 'placeholder' => 'Full name']) }} 
                        </div>
                        <div class="form-group col-md-6">
                            {{ Form::label('inputEmail', 'Email', array('class' => 'text-dark')) }}<span class="text-danger">*</span>

                            {{Form::email('inputEmail', '', ['class' => 'form-control py-4', 'id' => 'inputName', 'placeholder' => 'name@example.com']) }}  
                        </div>
                    </div>


                    <div class="form-row">
                        <div class="form-group col-md-12">
                            {{ Form::label('inputPhone', 'Phone', array('class' => 'text-dark')) }}<span class="text-danger">*</span>

                            {{Form::tel('inputPhone', '', ['class' => 'form-control py-4', 'id' => 'inputPhone', 'placeholder' => 'Enter Phone Number']) }} 
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-12">
                            {{ Form::label('inputSubject', 'Subject', array('class' => 'text-dark')) }}<span class="text-danger">*</span>

                            {{Form::text('inputSubject', '', ['class' => 'form-control py-4', 'id' => 'inputSubject', 'placeholder' => 'Enter Subject']) }} 
                        </div>
                    </div>
                    
                    <div class="form-group">
                        {{ Form::label('inputMessage', 'Message', array('class' => 'text-dark')) }}<span class="text-danger">*</span> 

                        {{ Form::textarea('inputMessage', '', ['class' => 'form-control py-3', 'id' => 'inputMessage', 'placeholder' => 'Enter your message...', 'rows' => 5]) }} 
                    </div>
                    <div class="text-center mb-5">
                        {!! Form::submit('Submit Request', ['class' => 'btn btn-primary btn-marketing mt-4']) !!}
                    </div>
                {{ Form::close() }}
            </div>

            <div class="col-md-6">
                <h1 class="mb-3">RJ Fire</h1>
                @foreach($contacts as $contact)
                    <p>{{ $contact->address }}</p>
                    <p><strong>Mobile: </strong><a href="tel:+91{{ $contact->mobileNo }}" title="Call Us" rel="nofollow">(+91) {{ $contact->mobileNo }}</a>&nbsp;&nbsp;&nbsp;<strong>E-mail: </strong><a href="mailto:{{ $contact->email }}" title="Email Us" rel="nofollow">{{ $contact->email }}</a>
                @endforeach

                <h1 class="mb-3">Found us on Google Map</h1>
                
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d58882.17757311744!2d71.61154765337469!3d22.723182257380714!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395940dfdc9f82af%3A0xa4b2578b8bf73d43!2sSurendranagar%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1627234017839!5m2!1sen!2sin" style=" width:100%; " width="600" height="450" allowfullscreen="" loading="lazy"></iframe>
            </div>  
        </div>
    </div>
</section>
                
                    
@endsection
