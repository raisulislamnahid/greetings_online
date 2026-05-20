
@section('style')
  <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection
@extends('layouts.admin.master',['title'=>'Support number Home'])
@section('content')

<div class="content-wrapper" style="min-height: 1302.12px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Person List</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Contact Numbers</a></li>
              <li class="breadcrumb-item active">List Of Support Team's</li>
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
                <h3 class="card-title">All Support Numbers </h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="dt-buttons btn-group flex-wrap"><a href="{{ route('contact-numbers.create') }}" class="btn btn-success buttons-copy buttons-html5"><span>Create New Number</span></a> </div>

                <div id="example1_wrapper" class="dataTables_wrapper dt-bootstrap4"></div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
        <div class="row">

            <div class="col-12 col-sm-12">
              <div class="card card-primary card-outline card-outline-tabs">
                <div class="card-header p-0 border-bottom-0">
                  <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                    @foreach ($categories as $count => $category)
                      <li class="nav-item">
                        <a class="nav-link" id="custom-tabs-four-home-tab" data-toggle="pill" href="#{{ $category->slug }}" role="tab" aria-controls="#{{ $category->slug }}" aria-selected="false">{{ $category->name }}</a>
                      </li>
                    @endforeach
                  </ul>
                </div>
                <div class="card-body">

                  <div class="tab-content" id="custom-tabs-four-tabContent">
                    @foreach ($categories as $count => $category)
                    <div class="tab-pane fade @if ($count == 0)
                      active show
                    @endif " id="{{ $category->slug }}" role="tabpanel" aria-labelledby="custom-tabs-four-home-tab">
                        <div class="row">
                            <div class="col-sm-12">

                            <table id="example1" class="table table-bordered table-striped dataTable dtr-inline" aria-describedby="example1_info">
                          <thead>
                          <tr>
                            <th class=" " >SL</th>
                            <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Name</th>                    
                            <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Phone</th>
                            <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Page Name</th>
                            <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Action</th>
                            
                          </tr>
                          </thead>
                          <tbody id="tableBodyContents">
                            @php
                              $i =1;
                            @endphp

                          @foreach ($get_data as $data)
                          @if ($data->category_id == $category->id)
                          <tr class="tableRow" data-id={{ $data->id }}>
                            <td>{{ $i++ }}</td>
                            <td>{{ $data->name  }}</td>
                            <td>{{ $data->phone }}</td>
                            <td>{{ App\Models\PackageCategory::where('id',$data->category_id)->first()->name  }}</td>

                            <td>
        
                              <div class="btn-group btn-group-sm">
                                <a href="{{ route('contact-numbers.edit',$data->id) }}" class="btn btn-primary"><i class="fas fa-pencil-alt"></i></a>
                                {{-- <button type="button" class="btn btn-danger"  data-toggle="modal" data-target="#Del{{ $data->id }}">
                                  <i class="fas fa-trash"></i>
                                </button> --}}
                              </div>
                            </td>
                          </tr>
                          @endif

        
                          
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
                                <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Name</th>                    
                                <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Phone</th>
                                <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Page Name</th>
                                <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Action</th>
                              
                            </tr>
                          </tfoot>
                        </table>
                      
                      </div>
                    </div>
                    </div>
                    @endforeach
                    {{-- home section over --}}

                  </div>

                </div>
                <!-- /.card -->
              </div>
            </div>
          </div>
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
  $(document).ready(function() {
    $('#copy-button').click(function() {

      var textToCopy = $('#text-to-copy').text();
      var tempTextarea = $('<textarea>');
      $('body').append(tempTextarea);
      tempTextarea.val(textToCopy).select();
      document.execCommand('copy');
      tempTextarea.remove();
      alert('Copied');
    });
  });
</script>
<script>

  $(function() {

    $('.toggle-class').change(function() {

        var status = $(this).prop('checked') == true ? 1 : 0; 

        var user_id = $(this).data('id'); 

        $.ajax({

            type: "GET",

            dataType: "json",

            url: '/changeStatus',

            data: {'status': status, 'user_id': user_id},

            success: function(data){

              console.log(data.success)

            }

        });

    })

  })

</script>
@endsection
