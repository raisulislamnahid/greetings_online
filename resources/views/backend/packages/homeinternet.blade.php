@section('style')
  <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection
@extends('layouts.admin.master',['title' => 'Our Home Internet Packages'])
@section('content')

<div class="content-wrapper" style="min-height: 1302.12px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Home Packages</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('packages.index') }}">Packages</a></li>
              <li class="breadcrumb-item active"> <a href="{{ URL::previous() }}" class="btn  btn-success btn-sm"> <i class="fa fa-arrow-left" aria-hidden="true"></i>
                Back</a> </li>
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
                <h3 class="card-title">Home Internet Packages</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div id="example1_wrapper" class="dataTables_wrapper dt-bootstrap4">

                <div class="row">
                    <div class="col-sm-12">
                        <a href="{{ route('packages.create') }}" class="btn btn-secondary buttons-copy buttons-html5"><span>Create New Package</span></a>
                        <a href="{{ route('admin.syncPackages') }}" class="btn btn-primary buttons-copy buttons-html5"><span>Sync Packages</span></a>
                        
                    <table id="example1" class="table table-bordered table-striped dataTable dtr-inline" aria-describedby="example1_info">
                  <thead>
                  <tr>
                    <th class=" " >SL</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Package Name</th>
                    {{-- <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Icon</th> --}}
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Speed</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Engine version: activate to sort column ascending">Price</th>
                    {{-- <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Speed Mode</th>                     --}}
                    {{-- <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Connection Media</th> --}}
                    {{-- <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">OTC Fee</th>                     --}}
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Add. Info</th>                    
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">OTT's</th>
                    <th>Status</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Action</th>
                    
                    </tr>
                  </thead>
                  <tbody>
                    @php
                      $i =1;
                    @endphp
                  @foreach ($homepackages as $package)
                  <tr class="">
                    <td>{{ $i++ }}</td>
                    <td class="dtr-control sorting_1" tabindex="0">{{ $package->name  }}</td>
                    {{-- <td class="dtr-control sorting_1" tabindex="0">{{ $package->image  }}</td> --}}
                    <td>{{ $package->speed  }}</td>
                    <td>{{ $package->price  }}</td>
                    {{-- <td>
                      @if ($package->speed_mode == 1)
                        Shared 
                      @elseif($package->speed_mode == 2)
                        Dedicated   
                      @endif

                    </td>
                    <td>{{ $package->connection_media  }}</td> --}}
                    {{-- <td>{{ $package->connection_charge  }}</td> --}}
                    {{-- <td>
                      @php
                        $availables = App\Models\PackageAvailable::where('package_id',$package->id)->get();
                      @endphp
                      @foreach ($availables as $available)
                        @php
                          $branches = App\Models\Branch::where('id',$available->branche_id)->get();
                        @endphp
                        
                        @foreach ($branches as $branche)
                          {{ $branche->name }}
                        @endforeach
                      @endforeach


                    </td> --}}
                    <td>
                        <ul>
                        @php
                          $infos = explode('.', $package->additional_info);
                        @endphp
                        @foreach ($infos as $info)
                          @if (trim($info) != '')
                            <li>{{ trim($info) }}</li>
                          @endif
                        @endforeach
                        
                      </ul>
                    </td>
                    <td>
                        @php
                            $ottIds = explode(',', $package->ottes);
                            $ottes = DB::table('ott_platforms')->whereIn('id', $ottIds)->get();
                        @endphp


                        <ul>
                          @foreach ($ottes as $item)
                          <img src="{{ asset('assets/images/otts/' . $item->logo) }}" alt="" style="width: 30px; height: 30px; border-radius: 50%; margin-right: 5px; border:1px solid #000;" title="{{ $item->name }}" >
                          @endforeach
                        </ul>

                    </td>
                    <td>
                          <div class="custom-control custom-switch">
                            <input  name="status" onclick="satusActiveDeactive('packages', {{$package->id}})"  type="checkbox" {{($package->status == 1) ? 'checked' : ''}}  type="checkbox" class="custom-control-input" id="status{{$package->id}}">
                            <label style="padding: 5px 12px" class="custom-control-label" for="status{{$package->id}}"></label>
                      
                          </div>
    
                        </td>
                    <td>
                      <div class="btn-group btn-group-sm">
                        <a href="{{ route('packages.edit',$package->id) }}" class="btn btn-primary"><i class="fas fa-pencil-alt"></i></a>
                        <a href="{{ url('package/home-internet') }}" target="_blank" class="btn btn-danger"><i class="fas fa-eye"></i></a>
                      </div>
                    </td>
                  </tr>
                  @endforeach


                
                  </tbody>
                  <tfoot>
                    <tr>
                      <th class=" " >SL</th>
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Package Name</th>
                      {{-- <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Icon</th> --}}
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Speed</th>
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Engine version: activate to sort column ascending">Price</th>
                      {{-- <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Engine version: activate to sort column ascending">Speed Mode</th> --}}
                      {{-- <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Connection Media</th> --}}
                      {{-- <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">OTC Fee</th> --}}
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Add. Info</th>
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">OTT's</th>
                      <th>Status</th>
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