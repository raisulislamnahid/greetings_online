
@section('style')
  <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection
@extends('layouts.admin.master',['title' => 'Blogs'])
@section('content')

<div class="content-wrapper" style="min-height: 1302.12px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Blogs</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Blogs</a></li>
              <li class="breadcrumb-item active">List Of Blogs</li>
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

            

            <!-- /.card -->
            <div class="card">
              <h3 class="card-title p-3">
                <div class="dt-buttons btn-group flex-wrap"><a href="{{ route('blog.create') }}" class="btn btn-success buttons-copy buttons-html5"><span>Create New Blog</span></a> </div>
              </h3>
              <div class="card-header d-flex p-0">
                
                <ul class="nav nav-pills ml-auto p-2">
                  <li class="nav-item"><a class="nav-link active" href="#published" data-toggle="tab">Published</a></li>
                  <li class="nav-item"><a class="nav-link" href="#Scheduled" data-toggle="tab">Scheduled</a></li>
                  <li class="nav-item"><a class="nav-link" href="#Draft" data-toggle="tab">Draft</a></li>
                  <li class="nav-item"><a class="nav-link" href="#Trush" data-toggle="tab">Trash</a></li>

                </ul>
              </div><!-- /.card-header -->
              <div class="card-body">
                <div class="tab-content">
                  <div class="tab-pane active" id="published">
                   <table id="example1" class="table table-bordered table-striped dataTable dtr-inline" aria-describedby="example1_info">
                  <thead>
                  <tr>
                    <th class=" " >SL</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Blog Title</th> 
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Category</th>                  
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Image</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Engine version: activate to sort column ascending">Meta Description</th>

                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Views</th>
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
                    <td class="dtr-control sorting_1" tabindex="0">{{ $data->title  }}</td>
                    <td class="dtr-control sorting_1" tabindex="0">
                      {{ App\Models\BlogCategory::where('id' , $data->category)->first()->name  }}
                    </td>
                    <td class="dtr-control sorting_1" tabindex="0">
                      <img src="{{ asset('assets/images/blogs/'.$data->image) }}" alt="" height="50px">
                    </td>

                    <td>{{ $data->meta_description  }}</td>
                    <td>{{ $data->views  }}</td>
                    <td>

                      <div class="custom-control custom-switch">
                        <input  name="status" onclick="satusActiveDeactive('blogs', {{$data->id}})"  type="checkbox" {{($data->status == 1) ? 'checked' : ''}}  type="checkbox" class="custom-control-input" id="status{{$data->id}}">
                        <label style="padding: 5px 12px" class="custom-control-label" for="status{{$data->id}}"></label>
                  
                      </div>
                      

                    </td>
                    <td>
                      <div class="btn-group btn-group-sm">
                        <a href="{{ URL('/read/'.$data->slug) }}" target="_blank" class="btn btn-info"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('blog.edit',$data->id) }}" class="btn btn-primary"><i class="fas fa-pencil-alt"></i></a>
                        <button type="button" class="btn btn-danger"  data-toggle="modal" data-target="#Del{{ $data->id }}">
                          <i class="fas fa-trash"></i>
                        </button>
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
                          Do you want to delete "{{ $data->title }}" 
                        </div>
                        <div class="modal-footer">
                          
                          <form action="{{ route('blog.destroy', $data->id) }}" method="POST">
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
                    <th class=" " >SL</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Blog Title</th> 
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Category</th>                  
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Image</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Engine version: activate to sort column ascending">Meta Description</th>

                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Views</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Status</th>
                    
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Action</th>
                    
                  </tfoot>
                </table>
                  </div>
                  <!-- /.tab-pane -->
                  <div class="tab-pane" id="Scheduled">
                    <table id="example23" class="table table-bordered table-striped dataTable dtr-inline" aria-describedby="example1_info">
                      <thead>
                      <tr>
                        <th class=" " >SL</th>
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Blog Title</th>                  
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Image</th>
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Engine version: activate to sort column ascending">Meta Description</th>
    
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Views</th>
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Status</th>
                        
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Action</th>
                        
                        </tr>
                      </thead>
                      <tbody>
                        @php
                          $i =1;
                        @endphp

                      @foreach ($scheduled_data as $data)
                      @if ($data->published_at > now())
                      <tr class="">
                        <td>{{ $i++ }}</td>
                        <td class="dtr-control sorting_1" tabindex="0">{{ $data->title  }}</td>
                        <td class="dtr-control sorting_1" tabindex="0">
                          <img src="{{ asset('assets/images/blogs/'.$data->image) }}" alt="" height="50px">
                        </td>
    
                        <td>{{ $data->meta_description  }}</td>
                        <td>{{ $data->views  }}</td>
                        <td>{{ $data->published_at  }}</td>
                        <td>
                          <div class="custom-control custom-switch">
                            <input  name="status" onclick="satusActiveDeactive('blogs', {{$data->id}})"  type="checkbox" {{($data->status == 1) ? 'checked' : ''}}  type="checkbox" class="custom-control-input" id="status{{$data->id}}">
                            <label style="padding: 5px 12px" class="custom-control-label" for="status{{$data->id}}"></label>
                      
                          </div>
    
                        </td>
                        <td>
                          <div class="btn-group btn-group-sm">
                            <a href="#" class="btn btn-info"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('blog.edit',$data->id) }}" class="btn btn-primary"><i class="fas fa-pencil-alt"></i></a>
                            <a href="#" class="btn btn-danger"><i class="fas fa-trash"></i></a>
                          </div>
                        </td>
                      </tr>
                      @endif
                      
                      @endforeach
    
    
                    
                      </tbody>
                      <tfoot>
    
                          <th class=" " >SL</th>
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Blog Title</th>                 
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Image</th>
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Engine version: activate to sort column ascending">Meta Description</th>
      
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Views</th>
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Status</th>
                          
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Action</th>
                          
    
                      </tfoot>
                    </table>
                  </div>
                  <!-- /.tab-pane -->
                  <div class="tab-pane" id="Draft">
                    <table id="example24" class="table table-bordered table-striped dataTable dtr-inline" aria-describedby="example1_info">
                      <thead>
                      <tr>
                        <th class=" " >SL</th>
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Blog Title</th>                  
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Image</th>
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Engine version: activate to sort column ascending">Meta Description</th>
    
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Views</th>
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Status</th>
                        
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Action</th>
                        
                        </tr>
                      </thead>
                      <tbody>
                        @php
                          $i =1;
                        @endphp

                      @foreach ($draft_posts as $data)

                      <tr class="">
                        <td>{{ $i++ }}</td>
                        <td class="dtr-control sorting_1" tabindex="0">{{ $data->title  }}</td>
                        <td class="dtr-control sorting_1" tabindex="0">
                          <img src="{{ asset('assets/images/blogs/'.$data->image) }}" alt="" height="50px">
                        </td>
    
                        <td>{{ $data->meta_description  }}</td>
                        <td>{{ $data->views  }}</td>
                        <td>
                          <div class="custom-control custom-switch">
                            <input  name="status" onclick="satusActiveDeactive('blogs', {{$data->id}})"  type="checkbox" {{($data->status == 1) ? 'checked' : ''}}  type="checkbox" class="custom-control-input" id="status{{$data->id}}">
                            <label style="padding: 5px 12px" class="custom-control-label" for="status{{$data->id}}"></label>
                      
                          </div>
    
                        </td>
                        <td>
                          <div class="btn-group btn-group-sm">
                            <a href="{{ route('blogs.details',$data->id) }}" target="_blank" class="btn btn-info"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('blog.edit',$data->id) }}" class="btn btn-primary"><i class="fas fa-pencil-alt"></i></a>
                            <a href="#" class="btn btn-danger"><i class="fas fa-trash"></i></a>
                          </div>
                        </td>
                      </tr>

                      
                      @endforeach
    
    
                    
                      </tbody>
                      <tfoot>
    
                          <th class=" " >SL</th>
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Blog Title</th>                 
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Image</th>
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Engine version: activate to sort column ascending">Meta Description</th>
      
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Views</th>
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Status</th>
                          
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Action</th>
                          
    
                      </tfoot>
                    </table>
                  </div>
                  <!-- /.tab-pane -->
                  <div class="tab-pane" id="Trush">
                    <table id="example25" class="table table-bordered table-striped dataTable dtr-inline" aria-describedby="example1_info">
                      <thead>
                      <tr>
                        <th class=" " >SL</th>
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Blog Title</th>                  
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Image</th>
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Engine version: activate to sort column ascending">Meta Description</th>
    
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Views</th>
                        <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Action</th>
                        
                        </tr>
                      </thead>
                      <tbody>
                        @php
                          $i =1;
                        @endphp

                      @foreach ($trash_data as $data)

                      <tr class="">
                        <td>{{ $i++ }}</td>
                        <td class="dtr-control sorting_1" tabindex="0">{{ $data->title  }}</td>
                        <td class="dtr-control sorting_1" tabindex="0">
                          <img src="{{ asset('assets/images/blogs/'.$data->image) }}" alt="" height="50px">
                        </td>
    
                        <td>{{ $data->meta_description  }}</td>
                        <td>{{ $data->views  }}</td>
                        <td>
                          <div class="btn-group btn-group-sm">
                            <a href="#" class="btn btn-danger"><i class="fas fa-eye"></i> Contact With Admin</a>
                          </div>
                        </td>
                      </tr>

                      
                      @endforeach
    
    
                    
                      </tbody>
                      <tfoot>
    
                          <th class=" " >SL</th>
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Blog Title</th>                 
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Image</th>
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Engine version: activate to sort column ascending">Meta Description</th>  
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Views</th>
                          <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Action</th>
                          
    
                      </tfoot>
                    </table>
                  </div>
                  <!-- /.tab-pane -->
   
                </div>
                <!-- /.tab-content -->
              </div><!-- /.card-body -->
            </div>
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
      $(function () {
        $("#example23").DataTable({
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
          $(function () {
        $("#example24").DataTable({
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
    $(function () {
        $("#example25").DataTable({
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
