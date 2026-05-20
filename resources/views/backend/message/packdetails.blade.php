@extends('layouts.admin.master')
@section('content')
<div class="content-wrapper" style="min-height: 1604.44px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{ $data->package_speed }}MBPS Request : Status - 
              @if ($data->status == 1)
                Processing 
              @elseif ($data->status == 2)  
                Confirmed
              @else
                Cancled
              @endif </h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              @if ($data->category_id == 1)
                <li class="breadcrumb-item"><a href="{{ url('admin/package-requests') }}"> Package Requests</a></li>
              @elseif ($data->category_id == 2)
                <li class="breadcrumb-item"><a href="{{ url('admin/corporate-requests') }}">  Corporate Requests</a></li>
              @else

              @endif  

              <li class="breadcrumb-item active">{{ $data->package_name }}</li>

              <li class="breadcrumb-item active">
                  @if ($data->category_id == 1)
                    <a href="{{ url('admin/package-requests') }}" class="btn  btn-success btn-sm"> <i class="fa fa-arrow-left" aria-hidden="true"></i>  Back</a>

                  @elseif ($data->category_id == 2)
                    <a href="{{ url('admin/corporate-requests') }}" class="btn  btn-success btn-sm"> <i class="fa fa-arrow-left" aria-hidden="true"></i>  Back</a>
                  @else

                  @endif

              </li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="card card-solid">
        <div class="card-body pb-3">
          <div class="row">
            <div class="col-12 col-sm-6 col-md-12 d-flex align-items-stretch flex-column">
              <div class="card bg-light d-flex flex-fill">
                <div class="card-header text-muted border-bottom-0">
                  User Information
                </div>
                <div class="card-body pt-0">
                  <div class="row">
                    <div class="col-7">
                      <h2 class="lead"><b>Name : {{ $data->name }}</b></h2>
                      <ul class="ml-4 mb-0 fa-ul text-muted">
                        
                        <li class=""><span class="fa-li"><i class="fas fa-lg fa-phone"></i></span> Phone #: {{ $data->phone }}</li>
                        <li class=""><span class="fa-li"><i class="fas fa-lg fa-envelope"></i></span> Email #: {{ $data->email }}</li>
                        <li class=""><span class="fa-li"><i class="fas fa-lg fa-building"></i></span> Address:
                            <ul class="ml-4 mb-0 fa-ul text-muted">
                                <ol>District : {{ $data->district }}</ol>
                                <ol>Thana / Upazila : {{ $data->thana }}</ol>
                                <ol>Address : {{ $data->address }}</ol>
                            </ul>
                            
                        </li>
                      </ul>
                    </div>
                    <div class="col-5">
                        <h2 class="lead"><b>Package Details</b></h2>
                        <ul class="ml-4 mb-0 fa-ul text-muted">
                            <li><b>ERP CODE: </b> {{ $data->erp_code }} </li>
                            <li><b>Package Name: </b> {{ $data->package_name }} </li>
                            <li><b>Price: </b> {{ $data->package_price }} Taka</li>
                            <li><b>Speed: </b> {{ $data->package_speed }} </li>
                            <li><b>Connection Fees: </b> {{ $data->connection_fee }} </li>
                        </ul>    
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12 col-sm-6 col-md-12 d-flex align-items-stretch flex-column">
              <div class="card bg-light d-flex flex-fill">

                <div class="card-header text-muted border-bottom-0">
                  <h4>Remarks</h4> 
                </div>
                <div class="card-body pt-0">
                  <div class="row">
                    @foreach ($remarks as $remark)
                    <div class="col-6">
                      <h2 class="lead"><b>Name : {{ $remark->user_name }}</b></h2>
                      <ul class="ml-4 mb-0 fa-ul text-muted">
                        
                        <li class=""><span class="fa-li"></span> Time : {{ $remark->created_at }}</li>
                        <li class=""><span class="fa-li"></span> Message : {!! $remark->remarks !!}</li>

                      </ul>
                    </div>
                    @endforeach

                  </div>
                </div>
              </div>
            </div>

            <div class="col-12 col-sm-6 col-md-12 d-flex align-items-stretch flex-column">
              <div class="card bg-light d-flex flex-fill">
                <div class="card-header text-muted border-bottom-0">
                  Update Package Information
                </div>
                <div class="card-body pt-0">
                  <div class="row">

                    <div class="col-6">
                      <form action="{{ route('admin.packagestatus',$data->id) }}" method="POST" > @csrf
                        <div class="form-group">
                          <label>Update package Status</label>
                          <select class="form-control" name="status">
                            <option value="1" @if ($data->status == 1) selected @endif>Processing</option>
                            <option value="2" @if ($data->status == 2) selected @endif>Confirmed</option>
                            <option value="5" @if ($data->status == 5) selected @endif>Out Of Covarage</option>
                            <option value="10" @if ($data->status == 10) selected @endif>Cancled</option>
                          </select>
                        </div>
                        <button type="submit" class="btn btn-success">Update</button>
                      </form>
                    </div>
                    <div class="col-6">
                      <h6>Make read or unread to complete order</h6>
                      @if ($data->view == 0)
                        <a class="btn btn-primary" href="{{ route('admin.chngremark',$data->id) }}">Make as Read</a> 
                      @else
                        <a class="btn btn-danger" href="{{ route('admin.chngremark',$data->id) }}">Make as Unread</a> 
                      @endif
                    </div>

                  </div>
                </div>
              </div>
            </div>



          </div>


        </div>
        <!-- /.card-body -->

      </div>
      <!-- /.card -->

    </section>
    <!-- /.content -->
  </div>

@endsection