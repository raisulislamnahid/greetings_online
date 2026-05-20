@section('style')
  <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection
@extends('layouts.admin.master',['title' => 'Our Branches'])
@section('content')

<div class="content-wrapper" style="min-height: 1302.12px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Branch Office (POP)</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Contact</a></li>
              <li class="breadcrumb-item active">Branch Offices</li>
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

              <!-- /.card-header -->
              <div class="card-body">
                <div id="example1_wrapper" class="dataTables_wrapper dt-bootstrap4">

                <div class="row">
                    <div class="col-sm-12">
                      {{-- <div class="dt-buttons btn-group flex-wrap"><a href="{{ route('branches.create') }}" class="btn btn-success buttons-copy buttons-html5"><span>Create New POP</span></a> </div> --}}
                      <div class="dt-buttons btn-group flex-wrap"><a href="{{ route('admin.syncBranch') }}" class="btn btn-success buttons-copy buttons-html5"><span>Sync ERP Branches</span></a> </div>
                      
                    <table id="example1" class="table table-bordered table-striped dataTable dtr-inline" aria-describedby="example1_info">
                  <thead>
                  <tr>
                    <th class=" " >SL</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Branch Name</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Phone Numbers <br>
                      Email
                    </th>

                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Branch Address</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Coverage Areas</th>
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
                    <td class="dtr-control sorting_1" tabindex="0">{{ $data->name  }}</td>
                    <td>{{ $data->phone  }}
                      <br> {{ $data->email  }}</td>
                    <td>{{ $data->address  }}</td>
                    <td>{{ $data->coverage  }}</td>
                    <td>
                      <div class="btn-group btn-group-sm">
                        <a href="{{ url('/branches') }}" target="_blank" class="btn btn-info"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('branches.edit',$data->id) }}" class="btn btn-primary"><i class="fas fa-pencil-alt"></i></a>
                      </div>
                    </td>
                  </tr>


                  <div class="modal fade" id="Del{{ $data->id }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="staticBackdropLabel">Delete!</h5>
                        </div>
                        <div class="modal-body">
                          Do you want to delete "{{ $data->name }}" 
                        </div>
                        <div class="modal-footer">
                          
                          <form action="{{ route('branches.destroy', $data->id) }}" method="POST">
                            @csrf
                            @method("DELETE")
                            <div class="form-item center">
                                <button type="submit" class="btn-danger">Delete</button>
                            </div>
                        </form>
                        </div>
                      </div>
                    </div>
                  </div>
                  @endforeach


                
                  </tbody>
                  <tfoot>
                    <tr>
                      <th class=" " >SL</th>
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Branch Name</th>
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Phone Numbers<br>
                        Email</th>
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Branch Address</th>
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Coverage Areas</th>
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
      $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
      });
    });
  </script>
@endsection