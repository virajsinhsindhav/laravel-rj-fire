@extends('layouts.admin-app')
@section('title', 'Service Management')
@section('content')
<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-fluid">
        <div class="page-header-content">
            <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                    <h1 class="page-header-title">
                        <div class="page-header-icon"><i data-feather="user"></i></div>
                        Service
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
                <div class="card-header d-flex justify-content-between">
                    <span>Service Management</span>
                    <a href="{{route('service.create')}}" class="btn btn-outline-primary"><i data-feather="plus-square"></i></a>
                </div>
                @include('layouts.admin-partials.notification')
                <div class="card-body">
                    <div class="datatable">
                        <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0" >
                            <thead>
                                <tr>
                                    <th width="10">
                                    Img
                                    </th>
                                    <th class="text-center">
                                    Name
                                    </th>
                                    <th width="30" class="text-center">
                                    homeItem
                                    </th>
                                    <th width="30" class="text-center">
                                    Status
                                    </th>
                                    <th width="100" class="text-center">
                                    Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($services as $service)
                                    <tr>
                                        <td scope="row" class="text-center"><img alt="" src="{{  asset('storage/'.$service->picture) }}" width="50"></td>
                                        <td>{{$service->name}}</td>
                                        <td class="text-center ">
                                            <label class="switch">
                                            <input type="checkbox" class="toggle homestatus" id="homestatus" data-id="{{$service->id}}" {{$service->homestatus == 'Active' ? 'checked' : ''}}>
                                            <span class="slider round"></span>
                                            </label>
                                        </td>
                                        <td class="text-center ">
                                            <label class="switch">
                                            <input type="checkbox" class="toggle status" id="status" data-id="{{$service->id}}" {{$service->status == 'active' ? 'checked' : ''}}>
                                            <span class="slider round"></span>
                                            </label>
                                        </td>
                                        <td class="text-center">
                                          <div class="d-flex justify-content-center">
                                            <a href="{{route('service.edit', $service->id)}}" class="btn btn-outline-primary px-3"><i data-feather="edit"></i></a>
                                            <a href="{{ route('service.destroy',$service->id) }}" class="btn btn-outline-danger px-3" onclick="event.preventDefault();
                                                document.getElementById('service-form-{{$service->id}}').submit();"><i data-feather="trash-2"></i>
                                            </a>
                                              <form id="service-form-{{$service->id}}" action="{{ route('service.destroy',$service->id) }}" method="POST" class="d-none">
                                                @csrf
                                                @method('DELETE')
                                              </form>
                                          </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- card -->                        
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
<style>
.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 24px;
}

.switch input { 
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}

.slider:before {
  position: absolute;
  content: "";
  height: 16px;
  width: 16px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}

input:checked + .slider {
  background-color: #2196F3;
}

input:focus + .slider {
  box-shadow: 0 0 1px #2196F3;
}

input:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}

/* Rounded sliders */
.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
<script type="text/javascript">
// Call the dataTables jQuery plugin
$(document).ready(function() {
    $('#dataTable').DataTable();
});
</script>
<script>
  $(document).ready(function() {
    $('.status').on( "click", function(e) {
      //console.log( $(this).prop("checked"));
      var id=$( this ).data('id');
      var status=$( this ).prop("checked");
      $.ajax({
         type:'POST',
         url:"{{route('service.status')}}",
         data: {
          '_token' : "{{csrf_token()}}",
          'id':id,
          'status':status
         },
         success:function(data) {
            $("#msg").html(data.msg);
         }
      });
    });
});
</script>
<script>
  $(document).ready(function() {
    $('.homestatus').on( "click", function(e) {
      //console.log( $(this).prop("checked"));
      var id=$( this ).data('id');
      var homestatus=$( this ).prop("checked");
      $.ajax({
         type:'POST',
         url:"{{route('service.homestatus')}}",
         data: {
          '_token' : "{{csrf_token()}}",
          'id':id,
          'homestatus':homestatus
         },
         success:function(data) {
            $("#msg").html(data.msg);
         }
      });
    });
});
</script>
@endpush