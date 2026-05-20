@extends('layouts.admin.master',['title' => 'Set Permissions'])
@section('content')

<div class="content-wrapper" style="min-height: 1302.12px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Permissions</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">Roles</a></li>
              <li class="breadcrumb-item active"> <a href="{{ URL::previous() }}" class="btn  btn-success btn-sm"> <i class="fa fa-arrow-left" aria-hidden="true"></i>
                Back</a> </li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    {{-- <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">

            <button type="button" id="toggleAllCheckboxes" class="btn btn-primary mb-3">
              Check All
            </button>
            <div class="card">
              <div class="card-header">
                  <h4>Role : {{ $role->name }}
                     
                  </h4>
              </div>
              <div class="card-body">

                  <form action="{{ url('admin/roles/'.$role->id.'/give-permissions') }}" method="POST">
                      @csrf
                      @method('PUT')

                      <div class="mb-3">
                          @error('permission')
                          <span class="text-danger">{{ $message }}</span>
                          @enderror

                          <label for="">Permissions</label>

                          <div class="row">
                              @foreach ($permissions as $permission)
                              <div class="col-md-3">
                                  <label >
                                      <input class="permission-checkbox"
                                          type="checkbox"
                                          name="permission[]"
                                          value="{{ $permission->name }}"
                                          {{ in_array($permission->id, $rolePermissions) ? 'checked':'' }}
                                      />
                                      {{ $permission->name }}
                                  </label>
                              </div>
                              @endforeach
                          </div>

                      </div>
                      <div class="mb-3">
                        <a href="{{ url('admin/roles') }}" class="btn btn-info"> <i class="fas fa-back"></i> back</a>
                          <button type="submit" class="btn btn-primary">Update</button>
                      </div>
                  </form>
              </div>





              <div class="row">
                @foreach ($menus as $menu)
                <div class="col-3">
                  <div class="card">
                    <div class="card-header">
                      <h3 class="card-title">{{ $menu->name }}</h3>
                      <div class="card-tools">
                        <!-- Collapse Button -->
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                      </div>
                      <!-- /.card-tools -->
                    </div>
                    @php
                      $permissions = Spatie\Permission\Models\Permission::where('menu_id', $menu->id )->get()
                    @endphp
                    <div class="card-body">
                      @foreach ($permissions as $permission)

                          <label>
                              <input
                                  type="checkbox"
                                  name="permission[]"
                                  value="{{ $permission->name }}"
                                  {{ in_array($permission->id, $rolePermissions) ? 'checked':'' }}
                              />
                              {{ $permission->name }}
                          </label>

                      @endforeach
                    </div>
                    <!-- /.card-body -->
                  </div>
                  <!-- /.card -->
                </div>
                @endforeach
              </div>

          </div>

        </div>

      </div>
    </section> --}}

        <!-- Main content -->
      <section class="content">
        <div class="container-fluid">
          <form action="{{ url('admin/roles/'.$role->id.'/give-permissions') }}" method="POST">
            @csrf
            @method('PUT')
          <div class="row">
            <div class="col-12">   
              <h4>Role : {{ $role->name }}</h4>  
              <br>
              <p>If you want to check all please press the button <button type="button" id="toggleAllCheckboxes" class="badge badge-primary mb-3">Check All</button></p>       
              
            </div>

            @foreach ($menus as $menu)
            <div class="col-3" >

              <div class="card card-success card-outline" id="accordion{{ $menu->id }}">
                <a class="d-block w-100" data-toggle="collapse" href="#collapse{{ $menu->id }}">
                    <div class="card-header">
                        <h4 class="card-title w-100">
                            {{ $menu->name }}
                        </h4>
                    </div>
                </a>
                <div id="collapse{{ $menu->id }}" class="collapse" data-parent="#accordion{{ $menu->id }}">
                  @php
                    $permissions = Spatie\Permission\Models\Permission::where('menu_id', $menu->id )->get()
                  @endphp
                    <div class="card-body">
                      @foreach ($permissions as $permission)

                        <label>
                            <input class="permission-checkbox"
                                type="checkbox"
                                name="permission[]"
                                value="{{ $permission->name }}"
                                {{ in_array($permission->id, $rolePermissions) ? 'checked':'' }}
                            />
                            {{ $permission->name }}
                        </label>
                        <br>
                      @endforeach
                    </div>
                </div>
              </div>



            </div>
            @endforeach


          </div>
          <hr>
          <a href="{{ url('admin/roles') }}" class="btn btn-secondary">Back</a>
          <button type="submit" class="btn btn-success" >Set Permissions</button>
          <br>
        </form>
        </div>
        <div class="card-footer">
          
        </div>  
      </section>
      <!-- /.content -->
    
  </div>

@endsection
@section('scripts')
<script>
  // JavaScript to toggle the check/uncheck all checkboxes
  document.getElementById('toggleAllCheckboxes').addEventListener('click', function() {
      // Get all checkboxes with the class 'permission-checkbox'
      const checkboxes = document.querySelectorAll('.permission-checkbox');

      // Determine if all checkboxes are currently checked
      const allChecked = Array.from(checkboxes).every(checkbox => checkbox.checked);

      // Toggle all checkboxes based on current state
      checkboxes.forEach(checkbox => {
          checkbox.checked = !allChecked;
      });
  });
</script>
@endsection