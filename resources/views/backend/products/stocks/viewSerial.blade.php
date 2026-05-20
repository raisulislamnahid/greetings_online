@extends('layouts.admin.master',['title'=>'Product Serial list'])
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
            <h1>Serial List </h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('products.home') }}">Stock</a></li>
              <li class="breadcrumb-item active">Serial List </li>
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
                <h3 class="card-title">
                    <a href="{{ route('product.serial.add',$stock->id) }}" class="btn btn-success" >ADD New</a>
                </h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>SL</th>
                    <th>Serial ID</th>
                    <th>Note</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    @php
                        $i = 1;
                    @endphp
                  @if (!empty($serials))
                    @foreach ($serials as $serial)
                    <tr>
                      <td>{{ $i++ }}</td>
                      <td>{{ $serial->serial_number  }}</td>
                      <td>{{ $serial->note }}</td>                    
                      <td>
                        @if ($serial->status == 1)
                            <span class="badge badge-success">Available</span>
                        @elseif($serial->status == 2)
                            <span class="badge badge-danger">Damage</span>
                        @elseif($serial->status == 6)
                            <span class="badge badge-warning">Soled</span>
                        @else
                            <span class="badge badge-danger">Inactive</span>
                        @endif
                        
                      </td>
                      <td>
                          <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-info"  data-toggle="modal" data-target="#edit{{ $serial->id }}">
                              <i class="fas fa-edit"></i>
                            </button>
                          </div>
                      </td>
                    </tr>
                    <!-- Modal -->
                    <div class="modal fade" id="edit{{ $serial->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Edit Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <form action="{{ route('product.serial.update',$serial->id) }}" method="POST">
                            @csrf
                            <div class="modal-body">
                              <div class="form-group">
                                <label for="serial_number">Serial Number</label>
                                <input type="text" class="form-control" name="serial_number" value="{{ $serial->serial_number }}" required>
                              </div>
                              <div class="form-group">
                                <label for="note">Note</label>
                                <input type="text" class="form-control" name="note" value="{{ $serial->note }}" >
                              </div>
                              <div class="form-group">
                                <label for="status">Status</label>
                                <select name="status" class="form-control" required>
                                  <option value="1" {{ $serial->status == 1 ? 'selected' : '' }}>Available</option>
                                  <option value="2" {{ $serial->status == 2 ? 'selected' : '' }}>Damage</option>
                                  <option value="6" {{ $serial->status == 6 ? 'selected' : '' }}>Soled</option>
                                  <option value="0" {{ $serial->status == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                              </div>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                              <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>

                    

                    @endforeach  
                  @endif  
                  </tbody>
                  <tfoot>
                  <tr>
                    <th>SL</th>
                    <th>Serial ID</th>
                    <th>Note</th>
                    <th>Status</th>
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

