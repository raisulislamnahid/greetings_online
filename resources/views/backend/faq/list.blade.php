
@section('style')
  <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection
@extends('layouts.admin.master',['title'=>'Faq Home'])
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
              <li class="breadcrumb-item"><a href="#">Faq</a></li>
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
                        <div class="dt-buttons btn-group flex-wrap"><a href="{{ route('faq.create') }}" class="btn btn-success buttons-copy buttons-html5"><span>Create New FAQ</span></a> </div>
                  <table id="example1" class="table table-bordered table-striped dataTable dtr-inline" aria-describedby="example1_info">
                  <thead>
                  <tr>
                    <th class=" " >SL</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Question</th>                    
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Category</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Answer</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Status</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Action</th>
                    
                  </tr>
                  </thead>
                  <tbody id="positionSorting" data-table="faqs">
                    @php
                      $i =1;
                    @endphp
                  @foreach ($get_data as $data)
                  <tr class="tableRow" id="item{{$data->id}}">
                    <td>{{ $i++ }}</td>
                    <td>{{ $data->question  }}</td>
                    <td>{{ App\Models\FaqCategory::where('id',$data->category_id)->first()->name  }}</td>
                    <td>{!!  $data->answer !!}</td>
                    <td>
                      <div class="custom-control custom-switch">
                        <input  name="status" onclick="satusActiveDeactive('faqs', {{$data->id}})"  type="checkbox" {{($data->status == 1) ? 'checked' : ''}}  type="checkbox" class="custom-control-input" id="status{{$data->id}}">
                        <label style="padding: 5px 12px" class="custom-control-label" for="status{{$data->id}}"></label>
                  
                      </div>
                    </td>
                    
                    <td>

                      <div class="btn-group btn-group-sm">
                        <button  class="copy-link" data-url="{{ url('answer/'. $data->slug) }}"  class="btn btn-success"><i class="fas fa-copy"></i></button>
                        <a href="{{ route('faq.show',$data->id) }}" class="btn btn-primary"><i class="fas fa-pencil-alt"></i></a>
                        <button type="button" class="btn btn-danger"  data-toggle="modal" data-target="#Del{{ $data->id }}">
                          <i class="fas fa-trash"></i>
                        </button>
                      </div>
                    </td>
                  </tr>

                  {{-- <div class="modal fade" id="copy{{ $data->id }}" tabindex="-1" aria-labelledby="copyModalLabel{{ $data->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                      <div class="modal-content">
                        <div class="modal-body">
                          <p id="url-{{ $data->id }}">{{ url('/admin/faq/'.$data->slug) }}</p>
                          <button type="button" class="btn btn-success copy-url-btn" data-url-id="url-{{ $data->id }}">Copy URL</button>
                        </div>
                      </div>
                    </div>
                  </div> --}}

                  <div class="modal fade" id="Del{{ $data->id }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="staticBackdropLabel">Delete!</h5>
                        </div>
                        <div class="modal-body">
                          Do you want to delete "{{ $data->question }}" 
                        </div>
                        <div class="modal-footer">
                          
                          <form action="{{ route('faq.destroy', $data->id) }}" method="POST">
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
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Question</th>                    
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Category</th>
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Answer</th>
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

@endsection
@section('scripts') 
<script src="{{ asset('assets/admin/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
{{-- <script src="{{ asset('assets/admin/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script> --}}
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
  document.querySelectorAll('.copy-link').forEach(button => {
      button.addEventListener('click', function() {
          const url = this.getAttribute('data-url');
          navigator.clipboard.writeText(url)
              .then(() => {
                  // Show success feedback
                  this.innerHTML = 'Copied!';
                  setTimeout(() => {
                      this.innerHTML = '<i class="fas fa-copy"></i>';
                  }, 2000);
              })
              .catch(err => {
                  console.error('Could not copy text: ', err);
              });
      });
  });
  </script>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    // Attach event listener to all buttons with the class 'copy-url-btn'
    document.querySelectorAll(".copy-url-btn").forEach(function (button) {
      button.addEventListener("click", function () {
        // Get the ID of the URL element
        const urlId = this.getAttribute("data-url-id");
        const urlElement = document.getElementById(urlId);

        if (urlElement) {
          // Create a temporary input element to copy the URL
          const tempInput = document.createElement("input");
          tempInput.value = urlElement.textContent.trim();
          document.body.appendChild(tempInput);
          tempInput.select();
          document.execCommand("copy");
          document.body.removeChild(tempInput);

          // Show a success message
          alert(`URL copied: ${urlElement.textContent.trim()}`);
        } else {
          alert("Failed to copy the URL. Please try again.");
        }
      });
    });
  });
</script>

@endsection
