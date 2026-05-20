@extends('layouts.admin.master',['title'=>'Faq Home'])

@section('style')
  <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css" rel="stylesheet" />
@endsection

@section('content')

<div class="content-wrapper" style="min-height: 1302.12px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>FAQ</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('faq.index') }}">Faq</a></li>
              <li class="breadcrumb-item active">List Of faq's</li>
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
                <h3 class="card-title">All FAQ </h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div id="example1_wrapper" class="dataTables_wrapper dt-bootstrap4">

                <div class="row">
                    <div class="col-sm-12">
                  <table id="example1" class="table table-bordered table-striped dataTable dtr-inline" aria-describedby="example1_info">
                  <thead>
                  <tr>
                    <th >#</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Question</th>                    
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Category</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Answer</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">SL</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Action</th>
                    
                  </tr>
                  </thead>
                  <tbody id="tableBodyContents">
                    {{-- cat-id="{{ $data->category_id }}" --}}
                  @foreach ($get_data as $data)
                  <tr class="tableRow" data-id="{{ $data->sl_by }}" >
                    <td class="text-center">&#9776;{{ $data->id }}</td>
                    <td>{{ $data->question }}</td>
                    <td>{{ App\Models\FaqCategory::where('id', $data->category_id)->first()->name ?? 'Category not found' }}</td>
                    <td>{!!  $data->answer !!}</td>
                    <td>{{ $data->sl_by }}</td>

                    <td>
                      <div class="btn-group btn-group-sm">
                        <a href="{{ route('faq.show', $data->id) }}" class="btn btn-primary"><i class="fas fa-pencil-alt"></i></a>
                      </div>
                    </td>
                  </tr>
                  @endforeach
                  </tbody>
                  <tfoot>
                    <tr>
                      <th class=" " >SL</th>
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Question</th>                    
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Category</th>
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Answer</th>
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">View SL</th>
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
{{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script> --}}

<script src="{{ asset('assets/admin/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>

<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/js/bootstrap.bundle.min.js"></script>

<script type="text/javascript">
  $(document).ready(function () {
      // Enable sorting for the table rows
      $("#tableBodyContents").sortable({
          items: "tr",
          cursor: 'move',
          opacity: 0.6,
          update: function () {
              updateOrderPosition(); // Call the function to update order
          }
      });

      // Function to update the order position
      function updateOrderPosition() {
          var orderPosition = [];
          var token = $('meta[name="csrf-token"]').attr('content');
          if (token === undefined) {
              console.error('CSRF token not found!');
          } else {
              console.log('CSRF token:', token);
          }


          // Iterate over each table row with the class "tableRow"
          $('tr.tableRow').each(function (index) {
              orderPosition.push({
                  id: $(this).data('id'), // Using jQuery's .data() method to get the id
                  position: index + 1    // Index starts from 0, so add 1
              });
              //alert($(this).data('id'));
          });
          

          $.ajax({
              type: "POST",
              dataType: "json",
              url: "{{ route('faq.reorder') }}", 
              data: {
                  order: orderPosition,   
                  _token: token          
              },
              success: function (response) {
                  if (response.status === "success") {
                      console.log("Reordering successful:", response.message);
                  } else {
                      console.error("Error:", response.message);
                  }
              },
              error: function (xhr, status, error) {
                  console.error("AJAX error:", status, error);
              }
          });
      }
  });
</script>

<script>
  $(function () {
      $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
  });
</script>
@endsection
