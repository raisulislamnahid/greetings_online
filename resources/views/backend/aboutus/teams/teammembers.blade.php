@section('style')
  <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection
@extends('layouts.admin.master',['title' => 'Our Team members'])
@section('content')

<div class="content-wrapper" style="min-height: 1302.12px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Our Team members</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('about.list') }}">About Us</a></li>
              <li class="breadcrumb-item active">Our Team members</li>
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
                <h3 class="card-title">Our Team members</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div id="example1_wrapper" class="dataTables_wrapper dt-bootstrap4">

                <div class="row">
                    <div class="col-sm-12">
                      @if (Auth::guard('admin')->user()->hasPermissionTo('team-member-create')) 
                        <div class="dt-buttons btn-group flex-wrap"><a href="{{ route('about.addteammemeber') }}" class="btn btn-success buttons-copy buttons-html5"><span>Add a memeber</span></a> </div>
                      @endif  
                    <table id="example1" class="table table-bordered table-striped dataTable dtr-inline" aria-describedby="example1_info">
                  <thead>
                  <tr>
                    <th class=" " >SL</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Name</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Image</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Email&Phone</th>                    
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Department </th>                    
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Designation </th>                   
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Social</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Action</th>
                    
                  </tr>
                  </thead>
                  <tbody>
                    @php
                      $i =1;
                    @endphp
                  @foreach ($get_data as $data)
                  <tr class="">
                    <td>{{ $i++ }}</td>
                    <td>{{ $data->name  }}</td>
                    <td>
                      <img src="{{ asset('assets/images/members/'.$data->image) }}" alt="{{ $data->name  }}" width="60px">
                    </td>
                    <td>{{ $data->email  }} <br> {{ $data->phone  }}</td>
                    <td>{{ App\Models\Department::where('id',$data->department_id)->first()->name  }}</td>
                    <td>{{ $data->designation  }}</td>
                    <td>                       <a href="#"><i class="fab fa-facebook-f"></i></a> | <a href="#"><i class="fab fa-linkedin-in"></i></a> | <a href="#"><i class="fab fa-twitter"></i></a></td>
                    <td>
                      <div class="btn-group btn-group-sm">
                        @if (Auth::guard('admin')->user()->hasPermissionTo('team-member-edit')) 
                        <a href="{{ route('about.editteammemeber',$data->id) }}" class="btn btn-primary"><i class="fas fa-pencil-alt"></i></a>
                        @endif
                        @if (Auth::guard('admin')->user()->hasPermissionTo('team-member-delete')) 
                        <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#Del{{ $data->id }}">
                          <i class="fas fa-trash"></i>
                        </button>
                        @endif
                      </div>
                    </td>
                  </tr>




                  

                  @endforeach


                
                  </tbody>
                  <tfoot>
                    <tr>
                        <th class=" " >SL</th>
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Name</th>
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Image</th>
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Email&Phone</th>                    
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Department </th>                    
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Designation </th>                    
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Social</th>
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
@section('scripts') 
<script src="{{ asset('assets/admin/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
  <!-- DataTables -->
  <script>
    $(function () {
        $("#example1").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
      }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

    });
  </script>
@endsection
