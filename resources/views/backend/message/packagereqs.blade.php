@extends('layouts.admin.master',['title' => 'Internet Package Requests'])
@section('style')
<!-- DataTables -->
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
@endsection
@section('content')
<div class="content-wrapper" style="min-height: 1302.12px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Internet Package Requests </h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('admin/package-requests') }}" class="btn-sm btn-success"> <i class="fas fa-eye"></i> View Requests</a> </li>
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
                <form  action="{{ route('admin.packagereqs') }}" method="get">
                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-group">
                          <label for="statusFilter">Status</label>
                          <select class="form-control form-control-sm" name="status" id="statusFilter">
                              <option value="" selected disabled>Select Status</option>
                              <option value="1" {{ (Request::get('status') == '1') ? 'selected' : ''}}>Processing</option>
                              <option value="2" {{ (Request::get('status') == '2') ? 'selected' : ''}}>Completed</option>
                              <option value="5" {{ (Request::get('status') == '5') ? 'selected' : ''}}>Out Of Covarage</option>
                              <option value="10" {{ (Request::get('status') == '10') ? 'selected' : ''}}>Canceled</option>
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
            {{-- <div class="card">
              <div class="card-body">
                <form action="{{ route('admin.filterpackagereqs') }}" method="get">
                <div class="row">
                  <div class="col-md-3">
                      <div class="form-group">
                          <label for="statusFilter">Status</label>
                          <select class="form-control form-control-sm" name="status" id="statusFilter">
                              <option value="1">Processing</option>
                              <option value="2">Completed</option>
                              <option value="0">Canceled</option>
                          </select>
                      </div>
                  </div>
                  
                  <div class="col-md-3">
                      <div class="form-group">
                          <label for="dateFilter">Date</label>
                          <select name="filter" class="form-control form-control-sm" id="dateFilter">
                              <option value="today">Today</option>
                              <option value="yesterday">Yesterday</option>
                              <option value="this_week">This Week</option>
                              <option value="this_month">This Month</option>
                              <option value="this_year">This Year</option>
                          </select>
                      </div>
                  </div>
              
                  <div class="col-md-3 d-flex align-items-end">
                    <div class="form-group">
                      <button type="submit" class="btn btn-success"><i class="fas fa-search"></i></button>
                    </div>  
                  </div>
                </div>
                </form>
              </div>

            </div> --}}
            <div class="card">
              <!-- /.card-header -->
              <div class="card-body">
                <div id="example1_wrapper" class="dataTables_wrapper dt-bootstrap4">
                  
                <div class="row">

                  <div class="col-sm-12">
                    <table id="example1" class="table table-bordered table-striped dataTable dtr-inline" aria-describedby="example1_info">
                    <thead>
                      <tr>
                        <th>#</th>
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
                      
                        <tr class="tableRow" @if ($data->view == 1) style="background-color: rgb(230, 255, 230)" @endif>
                          <td>{{ $i++ }}</td>
                          <td>REQ-{{ $data->id }} <hr> {{ $data->name  }} <br> {{ $data->created_at }}</td>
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
                            @php  
                                $count = App\Models\ConRequestRemark::where('request_id' , $data->id)->count();
                            @endphp
                            <button href="{{ route('admin.packagereq.details',$data->id) }}" class="btn-sm btn-primary"  data-toggle="modal" data-target="#Del{{ $data->id }}"><i class="fas fa-plus"></i> ADD </button>
                            <button type="button" class="btn-sm btn-success"  data-toggle="modal" data-target="#view{{ $data->id }}"><i class="fas fa-eye"></i> VIEW @if($count > 0) ({{ $count }}) @endif  </button>
                          </td>  
                          <td>
                            @if ($data->status == 1)
                              <span class="badge badge-secondary">Processing</span>
                            @elseif ($data->status == 2)
                              <span class="badge badge-success">Confirmed</span>                                
                            @elseif ($data->status == 5)
                              <span class="badge badge-info">Out Of Covarage</span>
                            @elseif ($data->status == 10)
                              <span class="badge badge-danger">Canceled</span>
                            @else
                              <span class="badge badge-secondary">Update Status</span>
                            @endif


                            @php
                              $admin = App\Models\Admin::where('id' ,$data->admin_id)->first();
                            @endphp
                            @if (!empty($admin))
                              <hr>
                              <p>Updated: <b>{{ $admin->first_name }}</b> </p> 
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
                                <h6 class="timeline-header"> <b>{{ $remark->user_name }}</b> </h6>
                                <div class="timeline-body">
                                  {{ $remark->remarks }}
                                </div>
                                <span class="time"><i class="fas fa-clock"></i> {{ Carbon\Carbon::parse($remark->created_at)->format('d-m-Y h:i:s A') }}</span>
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
                        <th>#</th>
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Name</th>                    
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Personal Details</th>
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Package Details</th>
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Remarks</th>
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Status</th>  
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Action</th>
                      </tr>
                    </tfoot>
                </table>
              
              </div>
            </div>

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

@section('scripts')
<!-- DataTables  & Plugins -->

<script src="{{ asset('assets/admin/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>


  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
  <script>
    // Initialize datepickers
    // $(function() {
    //   $('#startDatePicker').datepicker({
    //     format: 'mm/dd/yyyy',
    //     autoclose: true
    //   });
    //   $('#endDatePicker').datepicker({
    //     format: 'mm/dd/yyyy',
    //     autoclose: true
    //   });
    // });


  </script>
<script>
    $(function () {
      $("#example1").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "buttons": [ "print", "colvis"]
      }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
      $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": true,
        "responsive": true,
      });
    });
  </script>
@endsection
