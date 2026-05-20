@extends('layouts.admin.master',['title'=>'Syetem Trash'])
@section('style')
<!-- DataTables -->
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
@endsection
@section('content')

<div class="content-wrapper"  style="min-height: 1604.44px;">
    <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1>System Trash</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active"> <a href="{{ URL::previous() }}" class="btn  btn-success btn-sm"> <i class="fa fa-arrow-left" aria-hidden="true"></i>
                    Back</a> </li>
              </ol>
            </div>
          </div>
        </div><!-- /.container-fluid -->
      </section>
    <section class="content">
        <div class="container-fluid">

          <div class="row">
            <div class="col-12">

              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Banner Trash files</h3>
  
                  {{-- <div class="card-tools">
                    <div class="input-group input-group-sm" style="width: 150px;">
                      <input type="text" name="table_search" class="form-control float-right" placeholder="Search">
  
                      <div class="input-group-append">
                        <button type="submit" class="btn btn-default">
                          <i class="fas fa-search"></i>
                        </button>
                      </div>
                    </div>
                  </div> --}}
                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-0">
                  <table class="table table-hover text-nowrap">
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>Banner title</th>
                        <th>Banner Image</th>
                        <th>Deleted Date </th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($banners as $banner)
                        <tr>
                            <td>{{ $banner->id }}</td>
                            <td>{{ $banner->title }}</td>
                            <td>
                                <img src="{{ asset('assets/images/banners/'.$banner->image) }}"  height="30px" width="60px" alt="">
                            </td>
                            <td><span class="tag tag-success">{{ \Carbon\Carbon::parse($banner->deleted_at)->format('d-M-Y H:i:s A') }}
                            </span></td>
                            <td>
                              <a href="{{ route('restoreUpdate', ['table' => 'banners', 'id' => $banner->id]) }}" title="Resote" class="badge badge-success"> <i class="fas fa-retweet"></i> </a>
                              <button type="button" title="Delete permantly" class="badge badge-danger" data-toggle="modal" data-target="#Del{{ $banner->id }}"> <i class="fas fa-trash"></i> </button>
                            </td>
                        </tr>

                        <div class="modal fade" id="Del{{ $banner->id }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="staticBackdropLabel">Delete!</h5>
                              </div>
                              <div class="modal-body">
                                Do you want to delete "{{ $banner->title }}" 
                              </div>
                              <div class="modal-footer">
                                
                                <form action="{{ route('forceDelete', ['table' => 'banners', 'id' => $banner->id]) }}" method="POST">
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
                  </table>
                </div>
                <!-- /.card-body -->
            </div>

            <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Blog Trash files</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-0">
                  <table class="table table-hover text-nowrap">
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>Blog title</th>
                        <th>Blog Image</th>
                        <th>Deleted Date </th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($blogs as $blog)
                        <tr>
                            <td>{{ $blog->id }}</td>
                            <td>{{ $blog->title }}</td>
                            <td>
                                <img src="{{ asset('assets/images/blogs/'.$blog->image) }}"  height="30px" width="60px" alt="">
                            </td>
                            <td><span class="tag tag-success">{{ \Carbon\Carbon::parse($blog->deleted_at)->format('d-M-Y H:i:s A') }}</span></td>
                            <td>
                                <a href="{{ route('restoreUpdate', ['table' => 'blogs', 'id' => $blog->id]) }}" title="Resote" class="badge badge-success"> <i class="fas fa-retweet"></i> </a>
                                <button type="button" title="delete permantly" class="badge badge-danger" data-toggle="modal" data-target="#Del{{ $blog->id }}"> <i class="fas fa-trash"></i> </button>
                            </td>
                        </tr>


                        <div class="modal fade" id="Del{{ $blog->id }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="staticBackdropLabel">Delete!</h5>
                              </div>
                              <div class="modal-body">
                                Do you want to delete "{{ $blog->title }}" 
                              </div>
                              <div class="modal-footer">
                                
                                <form action="{{ route('forceDelete', ['table' => 'blogs', 'id' => $blog->id]) }}" method="POST">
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
                  </table>
                </div>
                <!-- /.card-body -->
            </div>
            <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Faq Trash files</h3>
  
                  {{-- <div class="card-tools">
                    <div class="input-group input-group-sm" style="width: 150px;">
                      <input type="text" name="table_search" class="form-control float-right" placeholder="Search">
  
                      <div class="input-group-append">
                        <button type="submit" class="btn btn-default">
                          <i class="fas fa-search"></i>
                        </button>
                      </div>
                    </div>
                  </div> --}}
                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-0">
                  <table class="table table-hover text-nowrap">
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>FAQ title</th>
                        <th>Deleted Date </th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($faqs as $faq)
                        <tr>
                            <td>{{ $faq->id }}</td>
                            <td>{{ $faq->title }}</td>
                            <td><span class="tag tag-success">{{ $faq->deleted_at }}</span></td>
                            <td>
                                <a href="" title="Resote" class="badge badge-success"> <i class="fas fa-retweet"></i> </a>
                                <a href="" title="delete permantly" class="badge badge-danger"> <i class="fas fa-trash"></i> </a>
                            </td>
                        </tr>
                      @endforeach  
 

                    </tbody>
                  </table>
                </div>
                <!-- /.card-body -->
            </div>
            <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Job post Trash files</h3>
  
                  {{-- <div class="card-tools">
                    <div class="input-group input-group-sm" style="width: 150px;">
                      <input type="text" name="table_search" class="form-control float-right" placeholder="Search">
  
                      <div class="input-group-append">
                        <button type="submit" class="btn btn-default">
                          <i class="fas fa-search"></i>
                        </button>
                      </div>
                    </div>
                  </div> --}}
                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-0">
                  <table class="table table-hover text-nowrap">
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>Job title</th>
                        <th>Job Type</th>
                        <th>Deleted Date </th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($job_posts as $job)
                        <tr>
                            <td>{{ $job->id }}</td>
                            <td>{{ $job->title }}</td>
                            <td>
                                {{ $job->job_type }}
                            </td>
                            <td><span class="tag tag-success">{{ $job->deleted_at }}</span></td>
                            <td>
                                <a href="" title="Resote" class="badge badge-success"> <i class="fas fa-retweet"></i> </a>
                                <a href="" title="delete permantly" class="badge badge-danger"> <i class="fas fa-trash"></i> </a>
                            </td>
                        </tr>
                      @endforeach  
 

                    </tbody>
                  </table>
                </div>
                <!-- /.card-body -->
            </div>
            
              
            </div>
          </div>
          <!-- /.row -->


        </div><!-- /.container-fluid -->
    </section>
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
