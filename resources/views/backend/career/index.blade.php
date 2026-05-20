@extends('layouts.admin.master',['title'=>'Job post'])
@section('style')
<!-- DataTables -->
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
@endsection
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>All Jobs List </h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Job</a></li>
              <li class="breadcrumb-item active">Job List </li>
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
              <div class="card-header">
                <h2 class="card-title">Active Jobs</h2>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>SL</th>
                    <th>Job title</th>
                    <th>Job type</th>
                    <th>Experience</th>
                    <th>Time Line</th>                 
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    @php
                        $i =1;
                    @endphp
                  @foreach ($recent_jobs as $job)
                  <tr>
                    <td>{{ $i++ }}</td>
                    <td> <a href="{{ route('job.applicationByjob',$job->id . '?' . $job->title) }}">{{ $job->title }}  </a> ( {{ App\Models\ApplyJob::where('job_id',$job->id)->count() }} )   </td>
                    <td>{{ $job->job_type }}</td>                    
                    <td>{{ $job->experience }}</td>
                    <td> Published : {{ \Carbon\Carbon::parse($job->created_at)->format('d-m-Y')}} <br>
                      
                      Deadline : {{ $job->deadline }}
                      
                      </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('jobs.details',$job->slug) }}" class="btn btn-info" target="_blank" ><i class="fas fa-eye"></i></a>
                            <a href="{{ route('career.edit',$job->id) }}" class="btn btn-primary"><i class="fas fa-pencil-alt"></i></a>
                            {{-- <a href="#" class="btn btn-danger"><i class="fas fa-trash"></i></a> --}}
                          </div>
                    </td>
                  </tr>  
                  @endforeach  
                  </tbody>
                  <tfoot>
                  <tr>
                    <th>SL</th>
                    <th>Job title</th>
                    <th>Job type</th>
                    <th>Experience</th>
                    <th>Time Line</th>                  
                    <th>Action</th>
                  </tr>
                  </tfoot>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>

          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h2 class="card-title">Expire Jobs</h2>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example3" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>SL</th>
                    <th>Job title</th>
                    <th>Job type</th>
                    <th>Experience</th>
                    <th>Deadline</th>
                    <th>Created At</th>                    
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    @php
                        $i =1;
                    @endphp
                  @foreach ($jobs as $job)
                  <tr>
                    <td>{{ $i++ }}</td>
                    <td> <a href="{{ route('job.applicationByjob',$job->id . '?' . $job->title) }}">{{ $job->title }}</a> ( {{ App\Models\ApplyJob::where('job_id',$job->id)->count() }} )  </td>
                    <td>{{ $job->job_type }}</td>                    
                    <td>{{ $job->experience }}</td>
                    <td>{{ $job->deadline }}</td>
                    <td>{{ \Carbon\Carbon::parse($job->created_at)->format('d-m-Y')}}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('career.edit',$job->id) }}" class="btn btn-primary"><i class="fas fa-pencil-alt"></i></a>
                          </div>
                    </td>
                  </tr>  
                  @endforeach  
                  </tbody>
                  <tfoot>
                  <tr>
                    <th>SL</th>
                    <th>Job title</th>
                    <th>Job type</th>
                    <th>Experience</th>
                    <th>Deadline</th>
                    <th>Created At</th>                    
                    <th>Action</th>
                  </tr>
                  </tfoot>
                </table>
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

<script>
    $(function () {
      $("#example1").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "buttons": [ "print", "colvis"]
      }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
      $("#example3").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "buttons": [ "print", "colvis"]
      }).buttons().container().appendTo('#example3_wrapper .col-md-6:eq(0)');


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

