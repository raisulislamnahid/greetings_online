@section('style')
  <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
  <!-- Dropzone -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/dropzone/min/dropzone.min.css') }}">
@endsection
@extends('layouts.admin.master',['title'=>'Our Patners Management'])
@section('content')

<div class="content-wrapper" style="min-height: 1302.12px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Our Patners</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Patners</a></li>
              <li class="breadcrumb-item active">
                <a href="{{ URL::previous() }}" class="btn btn-success btn-sm">
                  <i class="fa fa-arrow-left" aria-hidden="true"></i> Back
                </a>
              </li>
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
                <h3 class="card-title">All Patners</h3>
                <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#addPartnerModal">
                  <i class="fas fa-plus"></i> Add New Partner
                </button>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="partnersTable" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th width="5%">SL</th>
                      <th>Logo</th>
                      <th>Name</th>
                      <th>Status</th>
                      <th width="15%">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($patners as $key => $partner)
                    <tr>
                      <td>{{ $key+1 }}</td>
                      <td class="text-center">
                        <img src="{{ asset('assets/images/patners/'. $partner->image) }}" alt="{{ $partner->title }}" style="max-height: 50px;">
                      </td>
                      <td>{{ $partner->name }}</td>
                      <td>
                        <span class="badge badge-{{ $partner->status ? 'success' : 'danger' }}">
                          {{ $partner->status ? 'Active' : 'Inactive' }}
                        </span>
                      </td>
                      <td class="text-center">
                        <button class="btn btn-sm btn-info edit-partner" data-id="{{ $partner->id }}" data-toggle="modal" data-target="#editPartnerModal{{ $partner->id }}">
                          <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger delete-partner" data-id="{{ $partner->id }}" data-toggle="modal" data-target="#deletePartnerModal{{ $partner->id }}">
                          <i class="fas fa-trash"></i>
                        </button>
                      </td>
                    </tr>

                      <!-- Edit Partner Modal -->
  <div class="modal fade" id="editPartnerModal{{ $partner->id }}" tabindex="-1" role="dialog" aria-labelledby="editPartnerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editPartnerModalLabel">Edit Partner</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="editPartnerForm" method="POST" action="{{ route('patner.update' , $partner->id) }}" enctype="multipart/form-data">
          @csrf

          <div class="modal-body">
            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                  <label for="edit_title">Name*</label>
                  <input type="text" class="form-control" id="edit_title" value="{{ $partner->name }}" name="title" required>
                </div>
              </div>
            </div>
            
            <div class="row">

              <div class="col-md-12">
                <div class="form-group">
                  <label for="edit_logo">Partner Logo</label>
                  <div class="input-group">
                    <div class="custom-file">
                      <input type="file" class="custom-file-input" id="edit_logo" name="image" accept="image/*">
                      <input type="hidden"  name="current_image" value="{{ $partner->image }}">
                      <label class="custom-file-label" for="edit_logo">Choose file</label>
                    </div>
                  </div>
                  <small class="text-muted">Leave empty to keep current logo</small>
                  <div class="mt-2" id="currentLogoContainer">
                    <img id="currentLogo" src="{{ asset('assets/images/patners/'. $partner->image) }}" alt="Current Logo" style="max-height: 50px;">
                  </div>
                </div>
              </div>
            </div>
        
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Update Partner</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Delete Confirmation Modal -->
  <div class="modal fade" id="deletePartnerModal{{ $partner->id }}" tabindex="-1" role="dialog" aria-labelledby="deletePartnerModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="deletePartnerModalLabel">Confirm Delete</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>Are you sure you want to delete this partner? This action cannot be undone.</p>
        </div>
        <div class="modal-footer">
          <form id="deletePartnerForm" action="{{ route('patner.delete' , $partner->id) }}" method="POST">
            @csrf

            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-danger">Delete Partner</button>
          </form>
        </div>
      </div>
    </div>
  </div>

                    @endforeach
                  </tbody>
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

  <!-- Add Partner Modal -->
  <div class="modal fade" id="addPartnerModal" tabindex="-1" role="dialog" aria-labelledby="addPartnerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addPartnerModalLabel">Add New Partner</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="addPartnerForm" action="{{ route('patner.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-body">
            <div class="row">
              <div class="col-md-12 ">
                <div class="form-group">
                  <label for="title">Name*</label>
                  <input type="text" class="form-control" id="title" name="title" required>
                </div>
              </div>

            </div>
            
            <div class="row">

              <div class="col-md-12">
                <div class="form-group">
                  <label for="logo">Partner Logo*</label>
                  <div class="input-group">
                    <div class="custom-file">
                      <input type="file" class="custom-file-input" id="logo" name="image" accept="image/*" required>
                      <label class="custom-file-label" for="logo">Choose file</label>
                    </div>
                  </div>
                  <small class="text-muted">Recommended size: 250x90 pixels</small>
                </div>
              </div>
            </div>

          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save Partner</button>
          </div>
        </form>
      </div>
    </div>
  </div>



@endsection

@section('scripts') 
<!-- DataTables -->
<script src="{{ asset('assets/admin/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<!-- bs-custom-file-input -->
<script src="{{ asset('assets/admin/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>

<script>
  $(function () {
    // Initialize DataTable
    $('#partnersTable').DataTable({
      "responsive": true, 
      "lengthChange": false, 
      "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print"]
    }).buttons().container().appendTo('#partnersTable_wrapper .col-md-6:eq(0)');

    // Initialize custom file input
    bsCustomFileInput.init();

    // Edit Partner
    $('.edit-partner').click(function() {
      var partnerId = $(this).data('id');

      $.get(url, function(data) {
        $('#edit_title').val(data.title);
        $('#edit_website').val(data.website);
        $('#edit_status').val(data.status);
        $('#edit_description').val(data.description);
        $('#currentLogo').attr('src', data.logo_path);
        $('#editPartnerForm').attr('action', editUrl);
        $('#editPartnerModal').modal('show');
      });
    });

    // Delete Partner
    $('.delete-partner').click(function() {
      var partnerId = $(this).data('id');

      $('#deletePartnerForm').attr('action', deleteUrl);
      $('#deletePartnerModal').modal('show');
    });

    // Show selected file name in file input
    $('.custom-file-input').on('change', function() {
      var fileName = $(this).val().split('\\').pop();
      $(this).next('.custom-file-label').html(fileName);
    });
  });
</script>
@endsection