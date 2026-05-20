@extends('layouts.admin.master',['title'=>'Log manager'])
@section('style')
<!-- DataTables -->
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
@endsection
@section('content')

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Log Manager</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item active">Logs</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>
    <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <form  action="{{ route('system.showLogs') }}" method="get">
                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group">
                        <label for="statusFilter">Name</label>
                        <input type="text" class="form-control form-control-sm" name="name" value="{{ Request::get('name')}}" placeholder="Name" >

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
            <div class="card-body">
              <div id="example1_wrapper" class="dataTables_wrapper dt-bootstrap4">

              <table id="example1" class="table table-bordered table-hover dataTable dtr-inline" aria-describedby="example1_info">
                <thead>
                <tr>
                  <th class="sorting sorting_asc" tabindex="0" aria-controls="example2" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Rendering engine: activate to sort column descending">Name</th>
                  <th class="sorting" tabindex="0" aria-controls="example2" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Action</th>
                  <th class="sorting" tabindex="0" aria-controls="example2" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Ip Address</th>
                  <th class="sorting" tabindex="0" aria-controls="example2" rowspan="1" colspan="1" aria-label="Engine version: activate to sort column ascending">Details</th>                  
                  <th class="sorting" tabindex="0" aria-controls="example2" rowspan="1" colspan="1" aria-label="Engine version: activate to sort column ascending">Happened</th>
                </tr>
                </thead>
                <tbody>
            
                  @foreach ($logs as $log)
                  <tr class="even">
                    <td >{{ $log->admin_name }}</td>
                    <td>{{ $log->action }}</td>
                    <td>{{ $log->ip_address }}</td>
                    <td>{{ $log->details }}</td>
                    <td>{{ $log->created_at }}</td>
                  </tr>
                  @endforeach  

              </tbody>
                <tfoot>
                  <tr>
                    <th rowspan="1" colspan="1">Name</th>
                    <th rowspan="1" colspan="1">Action</th>
                    <th rowspan="1" colspan="1">Ip Address</th>
                    <th rowspan="1" colspan="1">Details</th>
                    <th rowspan="1" colspan="1">Happened</th>
                  </tr>

                </tfoot>
              </table>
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
