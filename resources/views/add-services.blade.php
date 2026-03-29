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
        <form method="post" action="{{ route('addservices.store') }}">
            @csrf
            <div class="form-row mb-3">
                <table class="table table-hover bg-white">

                    @foreach ($data as $datas)
                        <tr>
                            <td width="25"><img src="{{  asset('storage/'.$datas->picture) }}" width="50"></td>
                            <td>{{$datas->name}}</td>
                            <td width="25"><button type="button" class="btn btn-danger btn-delete" value="{{$datas->id}}" onclick="return confirm('Are you sure you want to remove this service?')">Remove</button></td>

                        </tr><input type="hidden" name="serviceId[]" value="{{$datas->id}}">
                    @endforeach

                </table>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="text-dark" for="inputName">Person Full name<span class="text-danger">*</span></label>
                    <input class="form-control py-4" name="personName" id="inputName" type="text" placeholder="Full name" required />
                </div>
                <div class="form-group col-md-6">
                    <label class="text-dark" for="inputPhone">Person Phone No<span class="text-danger">*</span></label>
                    <input class="form-control py-4" name="personPhone" id="inputPhone" type="tel" placeholder="Enter your 10 digit phone number" required />
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="text-dark" for="inputCompany">Company name<span class="text-danger">*</span></label>
                    <input class="form-control py-4" name="companyName" id="inputCompany" type="text" placeholder="Company name" required />
                </div>
                <div class="form-group col-md-6">
                    <label class="text-dark" for="inputEmail">Compny Email</label>
                    <input class="form-control py-4" name="companyEmail" id="inputEmail" type="email" placeholder="name@example.com" />
                </div>
            </div>
            <div class="form-group">
                <label class="text-dark" for="inputMessage">Message</label>
                <textarea class="form-control py-3" name="message" id="inputMessage" type="text" placeholder="Enter your message..." rows="2"></textarea>
            </div>

            <div class="text-center"><button class="btn btn-primary btn-marketing mt-4" type="submit">Submit Request</button></div>
        </form> 
    </div>
</section>       
@endsection

@push('script')
<script type="text/javascript">
    $('.btn-delete').on('click', function(e){
        $(this).closest('tr').remove()
    })
</script>
@endpush