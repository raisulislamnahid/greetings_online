@section('style')
  <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
  <style>
    table {
      display: block;
      overflow-x: scroll;
    }
  </style>
@endsection
@extends('layouts.admin.master',['title' => 'Board of Directors'])
@section('content')

<div class="content-wrapper" style="min-height: 1302.12px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Board of Director</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('about.list') }}">About Us</a></li>
              <li class="breadcrumb-item active">Board of Director</li>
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
                <h3 class="card-title">Our Board of Director</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div id="example1_wrapper" class="dataTables_wrapper dt-bootstrap4">

                <div class="row" >

                    <div class="col-sm-12" >
                    @if (Auth::guard('admin')->user()->hasPermissionTo('board-of-director-create')) 
                      <div class="dt-buttons btn-group flex-wrap"><a href="{{ route('about.adddirector') }}" class="btn btn-success buttons-copy buttons-html5"><span>Add Director</span></a> 
                      </div>
                    @endif    
                  <table id="example1"  class="table table-bordered table-striped dataTable dtr-inline" aria-describedby="example1_info">
                  <thead>
                  <tr>
                    <th class=" " >SL</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Name</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Image</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Email&Phone</th>                    
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Designation </th>                    
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Qualification </th>                    
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Social</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Action</th>
                    
                  </tr>
                  </thead>
                  <tbody >
                    @php
                      $i =1;
                    @endphp
                  @foreach ($get_data as $data)
                  <tr class="">
                    <td>{{ $i++ }}</td>
                    <td>{{ $data->name  }}</td>
                    <td>
                      <img src="{{ asset('assets/images/directors/'.$data->image) }}" height="60px" width="60px" alt="{{ $data->name  }}">
                    </td>
                    <td>Email:{{ $data->email  }}
                      
                      @if(!empty($data->phone))
                      <br>
                        {{ $data->phone }}
                      @endif
                    </td>
                    <td>{{ $data->designation  }}</td>
                    <td>
                      {{ $data->qualification }}
                    </td>
                    <td>
                       <a href="#"><i class="fab fa-facebook-f"></i></a> | <a href="#"><i class="fab fa-linkedin-in"></i></a> | <a href="#"><i class="fab fa-twitter"></i></a>
                    </td>
                    <td>
                      <div class="btn-group btn-group-sm">
                        {{-- <a href="#" class="btn btn-info"><i class="fas fa-eye"></i></a> --}}
                        @if (Auth::guard('admin')->user()->hasPermissionTo('board-of-director-edit')) 
                        <a href="{{ route('about.editdirector',$data->id) }}" class="btn btn-primary"><i class="fas fa-pencil-alt"></i></a>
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
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Designation </th>                    
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Qualification </th>                    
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
{{-- <script src="{{ asset('assets/admin/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script> --}}
<script src="{{ asset('assets/admin/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
{{-- <script src="{{ asset('assets/admin/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script> --}}
  <!-- DataTables -->
  <script>
    $(function () {
        $("#example1").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false, "searching" : true,  scrollY: "645px", scrollX: true, scrollCollapse: true,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
      }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

    });
  </script>
@endsection
