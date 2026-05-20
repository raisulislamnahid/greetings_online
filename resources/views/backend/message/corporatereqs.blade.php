@extends('layouts.admin.master',['title' => 'Corporate Internet Requests'])
@section('content')
<div class="content-wrapper" style="min-height: 1302.12px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Corporate Requests </h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
              <li class="breadcrumb-item active"> <a href="{{ URL::previous() }}"><i class="fas fa-arrow-left"></i> Back</a> </li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>




        <!-- Main content -->
        <section class="content">
          <div class="container-fluid">
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <form  action="{{ route('admin.corporatereqs') }}" method="get">
                      <div class="row">
                        <div class="col-md-3">
                          <div class="form-group">
                              <label for="statusFilter">Status</label>
                              <select class="form-control form-control-sm" name="status" id="statusFilter">
                                  <option value="" selected disabled>Select Status</option>
                                  <option value="1" {{ (Request::get('status') == '1') ? 'selected' : ''}}>Processing</option>
                                  <option value="2" {{ (Request::get('status') == '2') ? 'selected' : ''}}>Completed</option>
                                  <option value="0" {{ (Request::get('status') == '0') ? 'selected' : ''}}>Canceled</option>
                              </select>
                          </div>
                      </div>
                      
                        <!-- Start Date -->
                        <div class="col-md-3">
                          <div class="form-group form-group-sm">
                            <label for="startDate">Start Date:</label>
                            <div class="input-group date" id="startDatePicker" data-target-input="nearest">
                              <input type="date" id="startDate" class="form-control form-control-sm datetimepicker-input" value="{{ Request::get('start_date')}}" name="start_date" placeholder="Select start date" data-target="#startDatePicker"/>

                            </div>
                          </div>
                        </div>
                        <!-- End Date -->
                        <div class="col-md-3">
                          <div class="form-group">
                            <label for="endDate">End Date:</label>
                              <input type="date" id="endDate" class="form-control form-control-sm" value="{{ Request::get('end_date')}}" name="end_date" placeholder="Select end date" />
                          </div>
                        </div>
                        <!-- Submit Button -->
                        <div class="col-md-2">
                          <div class="form-group ">
                            <label>&nbsp;</label>
                            <button type="submit" class="form-control form-control-sm btn-sm btn-primary btn-block"><i class="fas fa-search"></i> Filter</button>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Package QUERY </h3>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <div id="example1_wrapper" class="dataTables_wrapper dt-bootstrap4">
    
                    <div class="row">
                        <div class="col-sm-12">
                        <table id="example1" class="table table-bordered table-striped dataTable dtr-inline" aria-describedby="example1_info">
                      <thead>

                      <tr>
                        <th class=" " >SL</th>
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Name</th>                    
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Personal Details</th>
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Package Details</th>                        
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Remarks</th>                           
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Status</th>                        
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Action</th>
                        
                      </tr>

                      </thead>
                      <tbody id="tableBodyContents">
                        @php
                          $i =1;
                        @endphp
                      @foreach ($pack_requests as $data)
                      @if ($data->view == 1)
                      <tr class="tableRow" style="background-color: rgb(230, 255, 230)">
                        <td>{{ $i++ }}</td>
                        <td>{{ $data->name  }}</td>
                        <td>
                          <b>Email : </b> {{ $data->email }} <br>
                          <b>Phone :</b> {{ $data->phone }} <br>
                          <b>District:</b> {{ $data->district }} <br>
                          <b>Thana:</b> {{ $data->thana }} <br>
                          <b>Address:</b> {{ $data->address }} 
                        </td>
                        <td>
                          @php
                            $package = App\Models\Package::where('id',$data->package_id)->first();
                          @endphp

                         <b> Package :</b> {{ $package->name }} <br>
                         <b> Speed :</b> {{ $package->speed }}MBPS <br>
                          <b>Price :</b> {{ $data->package_price }} Taka
                        </td>
                        <td>
                          <button href="{{ route('admin.packagereq.details',$data->id) }}" class="btn-sm btn-primary"  data-toggle="modal" data-target="#Del{{ $data->id }}"><i class="fas fa-plus"></i>Add Remark</button>
                          <hr>
                          <button type="button" class="btn-sm btn-success"  data-toggle="modal" data-target="#view{{ $data->id }}"><i class="fas fa-eye"></i> View Remark</button>
                        </td>  
                        <td>
                          @if ($data->status == 1)
                            <span class="badge badge-primary">Open</span>
                          @elseif ($data->status == 2)
                            <span class="badge badge-secondary">Processing</span>
                          @elseif ($data->status == 3)
                            <span class="badge badge-secondary">Ordered</span>
                          @elseif ($data->status == 6)
                            <span class="badge badge-success">Completed</span>
                          @elseif ($data->status == 0)
                            <span class="badge badge-danger">Canceled</span>
                          @else
                          <span class="badge badge-secondary">Update Status</span>
                          @endif
                        </td>
                        <td>
                          <div class="btn-group">
                            <button type="button" class="btn btn-default"> <i class="fas fa-edit"></i> </button>
                            <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false">
                              <span class="sr-only">Toggle Dropdown</span>
                            </button>
                            <div class="dropdown-menu" role="menu" style="">
                              <a class="dropdown-item" href="{{ route('admin.packagereq.details',$data->id) }}" >View</a>
                              @if ($data->view == 0)
                                <a class="dropdown-item" href="{{ route('admin.chngremark',$data->id) }}">Make as Read</a> 
                              @else
                                <a class="dropdown-item" href="{{ route('admin.chngremark',$data->id) }}">Make as Unread</a> 
                              @endif
                            </div>
                          </div>


                        </td>
                      </tr>
                      @else
                      <tr class="tableRow" data-id={{ $data->id }}>
                        <td>{{ $i++ }}</td>
                        <td>{{ $data->name  }}</td>
                        <td>
                          <b>Email : </b> {{ $data->email }} <br>
                          <b>Phone :</b> {{ $data->phone }} <br>
                          <b>District:</b> {{ $data->district }} <br>
                          <b>Thana:</b> {{ $data->thana }} <br>
                          <b>Address:</b> {{ $data->address }} 
                        </td>
                        <td>
                          @php
                            $package = App\Models\Package::where('id',$data->package_id)->first();
                          @endphp

                         <b> Package :</b> {{ $package->name }} <br>
                         <b> Speed :</b> {{ $package->speed }}MBPS <br>
                          <b>Price :</b> {{ $data->package_price }} Taka
                        </td>
                        <td>
                          <button href="{{ route('admin.packagereq.details',$data->id) }}" class="btn-sm btn-primary"  data-toggle="modal" data-target="#Del{{ $data->id }}"><i class="fas fa-plus"></i>Add Remark</button>
                          <hr>
                          <button type="button" class="btn-sm btn-success"  data-toggle="modal" data-target="#view{{ $data->id }}"><i class="fas fa-eye"></i> View Remark</button>
                        </td>  
                        <td>
                          @if ($data->status == 1)
                            <span class="badge badge-primary">Open</span>
                          @elseif ($data->status == 2)
                            <span class="badge badge-secondary">Processing</span>
                          @elseif ($data->status == 3)
                            <span class="badge badge-secondary">Ordered</span>
                          @elseif ($data->status == 6)
                            <span class="badge badge-success">Complete</span>
                          @elseif ($data->status == 0)
                            <span class="badge badge-danger">Canceled</span>
                          @else
                          <span class="badge badge-secondary">Update Status</span>
                          @endif
                        </td>
                        <td>
                          <div class="btn-group">
                            <button type="button" class="btn btn-default"> <i class="fas fa-edit"></i> </button>
                            <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false">
                              <span class="sr-only">Toggle Dropdown</span>
                            </button>
                            <div class="dropdown-menu" role="menu" style="">
                              <a class="dropdown-item" href="{{ route('admin.packagereq.details',$data->id) }}" >View</a>
                              @if ($data->view == 0)
                                <a class="dropdown-item" href="{{ route('admin.chngremark',$data->id) }}">Make as Read</a> 
                              @else
                                <a class="dropdown-item" href="{{ route('admin.chngremark',$data->id) }}">Make as Unread</a> 
                              @endif
                            </div>
                          </div>


                        </td>
                      </tr>
                      @endif  

    

                      <div class="modal fade" id="Del{{ $data->id }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="staticBackdropLabel">ADD REMARK!</h5>
                            </div>
                            <div class="modal-footer">
                              
                              <form action="{{ route('admin.packageremark',$data->id) }}" method="POST"> @csrf
                                <div class="card-body">
                                  <div class="form-group">
                                    <label for="exampleInputEmail1">Remarks</label>
                                    <textarea name="remark" id="" class="form-control" cols="40" rows="6"></textarea>
                                  </div>

                                </div>
                                <!-- /.card-body -->
                
                                <div class="card-footer">
                                  <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                              </form>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="modal fade" id="view{{ $data->id }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="staticBackdropLabel">View REMARK!</h5>
                            </div>
                            @php
                              $remarks = App\Models\ConRequestRemark::where('request_id',$data->id)->orderBy('id','desc')->get();
                            @endphp
                            @foreach ($remarks as $remark)
                            <div class="modal-footer">
                              
                              <div class="timeline-item" style="width: 100%;float: left;">
                                <span class="time"><i class="fas fa-clock"></i> {{ Carbon\Carbon::parse($remark->created_at)->format('d-m-Y h:i:s A') }}

                                </span>
                                <h3 class="timeline-header">{{ $remark->user_name }}   </h3>
                                <div class="timeline-body">
                                 {{ $remark->remarks }}
                                </div>
                              </div>
                              
                            </div>
                            @endforeach
                          </div>
                        </div>
                      </div>


                      @endforeach
    
    
                    
                      </tbody>
                      <tfoot>
                        <tr>
                          <th class=" " >SL</th>
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Name</th>                    
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Personal Details</th>
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Package Details</th>
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Remarks</th>
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Status</th>  
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Action</th>
                        </tr>
                      </tfoot>
                    </table>
                  
                  </div></div>
    
                </div>
                  </div>
                  <!-- /.card-body -->
                </div>
                <!-- /.card -->
              </div>
              <!-- /.col -->
            </div>
            <!-- /.row -->
          </div>
          <!-- /.container-fluid -->
        </section>
        <!-- /.content -->

  </div>
@endsection