@extends('layouts.admin.master',['title' => 'Create New Admin'])
@section('content')
<div class="content-wrapper" style="min-height: 1345.31px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Create Branch</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('branches.index') }}">Branch</a></li>
              <li class="breadcrumb-item active">Create Branch</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Create New Branch</h3>
            </div>
            <form id="quickForm" novalidate="novalidate" action="{{ route('branches.store') }}" method="POST">@csrf
              <div class="card-body row" style="display: block;">
                <div class="row">
                  <div class="form-group col-md-12">
                    <label for="name">Branch Name</label>
                    <input type="text" id="name" name="name" class="form-control">
                  </div>
                  <div class="form-group col-md-12">
                    <label for="phone">Branch Phone Numbers</label>
                    <input type="text" id="phone" name="phone" class="form-control">
                  </div>
                  <div class="form-group col-md-12">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control">
                  </div>

                  <div class="form-group col-md-12">
                    <label for="division">Branch Division</label>
                    <select name="division" id="division" class="form-control">
                      <option value="" selected disabled>Select Division</option>
                      @foreach ($divisions as $division)
                        <option value="{{ $division->id }}">{{ $division->name }}</option>
                      @endforeach
                      
                    </select>
                  </div>                   
                  <div class="form-group col-md-12">
                    <label for="district">Branch Districts</label>
                    <select name="district" id="district" class="form-control district">
                      {{-- @foreach ($districts as $district)
                        <option value="{{ $district->id }}">{{ $district->name }}</option>
                      @endforeach --}}
                      
                    </select>
                  </div>
                   <div class="form-group col-md-12">
                    <label for="upazila">Branch Thana/Upazila</label>
                    <select name="upazila" id="upazila" class="form-control upazila">

                     

                    </select>
                  </div>
                  <div class="form-group col-md-12">
                    <label for="ward">Branch Ward</label>
                    <input type="text" id="ward" name="ward" class="form-control">
                  </div>  
                  <div class="form-group col-md-12">
                    <label for="address">Coverage Areas</label>
                    <textarea id="address" class="form-control" name="coverage" cols="30" rows="3"></textarea>
                  </div>           
                  <div class="form-group col-md-12">
                    <label for="address">Branch Address</label>
                    <textarea id="address" class="form-control" name="address" cols="30" rows="3"></textarea>
                  </div>
                  <div class="form-group col-md-12">
                    <label for="giolink">Google Map Link</label>
                    <input type="url" id="giolink" name="giolink" class="form-control">
                  </div>
                  
                </div>


                <div class="row">
                  <div class="col-12">
                    <a href="{{ route('branches.index') }}" class="btn btn-secondary">Cancel</a>
                    <input type="submit" value="Create Branch" class="btn btn-success float-right">
                  </div>
                </div>
              </div>
            </form>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <div class="col-md-3"></div>
      </div>

    </section>
    <!-- /.content -->
  </div>
@endsection
@section('scripts')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script>
  $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
</script> 
<!-- jquery-validation -->
<script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js') }}"></script>
<script>
  $(document).ready(function(){
      $(document).on('change','#division', function() {
          let division = $(this).val();
          $('#district').show();
          $.ajax({
              method: 'get',
              url: "{{ url('/api/districts/') }}/"+division,
              dataType:"json",
              success: function(res) {
                  if (res.status == 'success') {
                      let all_options = "<option value=''>Select District</option>";
                      let all_districts = res.districts;
                      $.each(all_districts, function(index, value) {
                          all_options += "<option value='" + value.id +
                              "'>" + value.name + "</option>";
                      });
                      $(".district").html(all_options);
                  }
              }
          })
      });
  });
    $(document).ready(function(){
      $(document).on('change','#district', function() {
          let district = $(this).val();
          $('#upazila').show();
          $.ajax({
              method: 'get',
              url: "{{ url('/api/upazilas/') }}/"+district,
              dataType:"json",
              success: function(res) {
                  if (res.status == 'success') {
                      let all_options = "<option value=''>Select Upazila</option>";
                      let all_upazilas = res.upazilas;
                      $.each(all_upazilas, function(index, value) {
                          all_options += "<option value='" + value.id +
                              "'>" + value.name + "</option>";
                      });
                      $(".upazila").html(all_options);
                  }
              }
          })
      });
  });
  
</script>



<script>
    $(function () {
    //   $.validator.setDefaults({
    //     submitHandler: function () {
    //       alert( "Form successful submitted!" );
    //     }
    //   });
      $('#quickForm').validate({
        rules: {
          name: {
            required: true,
          },
          email: {
            required: true,
            email: true,
          },
          phone: {
            required: true,
          },          
          address: {
            required: true,
          },
          
        },
        messages: {
          name: {
            required: "Please enter a Branch Name",
          },          
          email: {
            required: "Please enter a email address",
            email: "Please enter a valid email address"
          },
          phone: {
            required: "Please enter phone number",
          },
          address: {
            required: "Please enter  Branch office address",
          },
          
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
          error.addClass('invalid-feedback');
          element.closest('.form-group').append(error);
        },
        highlight: function (element, errorClass, validClass) {
          $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
          $(element).removeClass('is-invalid');
        }
      });
    });

    </script>


@endsection
