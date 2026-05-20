@section('style')
  <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection
@extends('layouts.admin.master',['title' => 'Package ott list'])
@section('content')

<div class="content-wrapper" style="min-height: 1302.12px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Package OTT</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              
              <li class="breadcrumb-item"><a href="{{ route('packages.index') }}">Packages</a></li>
              <li class="breadcrumb-item active">OTT</li>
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
                <h3 class="card-title">All OTT's for Packages </h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div id="example1_wrapper" class="dataTables_wrapper dt-bootstrap4">

                <div class="row">
                    <div class="col-sm-12">
                        <div class="dt-buttons btn-group flex-wrap"><a href="#" class="btn btn-success buttons-copy buttons-html5 btn-create-ott"><span>Create OTT</span></a> </div>
                    <table id="example1" class="table table-bordered table-striped dataTable dtr-inline" aria-describedby="example1_info">
                  <thead>
                  <tr>
                    <th class=" " >SL</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Ott Name</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">logo</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Status</th>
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

                      <img src="{{ asset('assets/images/otts/'.$data->logo) }}" height="30" alt="">
                    </td>
                    <td>
                      @if ($data->status == 1)
                        <p class="text text-success">Active</p>
                      @else
                        <p class="text text-danger">Deactive</p>
                      @endif
                    </td>
                    <td>
                      <div class="btn-group btn-group-sm">
                        <button data-toggle="modal" data-target="#editotttModal{{ $data->id }}" class="btn btn-primary"><i class="fas fa-pencil-alt"></i></button>

                        <button type="button" class="btn btn-danger"  data-toggle="modal" data-target="#Del{{ $data->id }}">
                          <i class="fas fa-trash"></i>
                        </button>
                      </div>
                    </td>
                  </tr>

                <!-- Edit OTT Modal -->
                <div class="modal fade" id="editotttModal{{ $data->id }}" tabindex="-1" role="dialog" aria-labelledby="createOttModalLabel" aria-hidden="true">
                  <div class="modal-dialog" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="createOttModalLabel">Edit OTT</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <form action="{{ route('packages.ottedit',$data->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                          <div class="form-group">
                            <label for="ottName">OTT Name</label>
                            <input type="text" class="form-control" id="ottName" name="name" value="{{ $data->name }}" placeholder="Enter OTT name" required>
                          </div>
                          <div class="form-group">
                            <label for="ottImage">Upload Image</label>
                            <div class="input-group">
                              <div class="custom-file">
                                <input type="file" class="custom-file-input" id="ottImage" name="image" required>
                                <input type="hidden"  name="current_image" value="{{ $data->logo }}" >
                                <label class="custom-file-label" for="ottImage">Choose image</label>
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <label for="ottImage">Image</label>
                            <div class="input-group">
                              <div class="custom-file">
                                <img  src="{{ asset('assets/images/otts/'.$data->logo) }}" height="60" alt="">
                              </div>
                            </div>
                          </div>
                          
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          <button type="submit" class="btn btn-primary">Update OTT</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>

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
                          
                          <form action="{{ route('packages.ottdelete', $data->id) }}" method="POST">
                            @csrf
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
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Ott Name</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">logo</th>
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
<!-- Create OTT Modal -->
<div class="modal fade" id="createOttModal" tabindex="-1" role="dialog" aria-labelledby="createOttModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="createOttModalLabel">Create New OTT</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{ route('packages.ottstore') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="form-group">
            <label for="ottName">OTT Name</label>
            <input type="text" class="form-control" id="ottName" name="name" placeholder="Enter OTT name" required>
          </div>
          <div class="form-group">
            <label for="ottImage">OTT Image</label>
            <div class="input-group">
              <div class="custom-file">
                <input type="file" class="custom-file-input" id="ottImage" name="image" required>
                <label class="custom-file-label" for="ottImage">Choose image</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Create OTT</button>
        </div>
      </form>
    </div>
  </div>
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
<script>
  $(document).ready(function() {
    // Handle create button
    $('.btn-create-ott').click(function() {
      $('#createOttModal').modal('show');
    });

    // Handle edit button
    $('.btn-edit-ott').click(function() {
      var ottId = $(this).data('id');
      var ottName = $(this).data('name');
      var ottImage = $(this).data('image');
      var ottStatus = $(this).data('status');
      
      $('#editOttName').val(ottName);
      $('#currentOttImage').attr('src', ottImage);
      $('#editOttStatus').val(ottStatus);
      
      // Set form action
      $('#editOttForm').attr('action', '/admin/packages/ott/' + ottId);
      
      $('#editOttModal').modal('show');
    });

    // Handle delete button
    $('.btn-delete-ott').click(function() {
      var ottId = $(this).data('id');
      
      // Set form action
      $('#deleteOttForm').attr('action', '/admin/packages/ott/' + ottId);
      
      $('#deleteOttModal').modal('show');
    });

    // Show filename when file is selected
    $('.custom-file-input').on('change', function() {
      var fileName = $(this).val().split('\\').pop();
      $(this).next('.custom-file-label').html(fileName);
    });
  });
</script>
@endsection
