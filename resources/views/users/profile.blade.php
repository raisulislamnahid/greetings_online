@extends('layouts.web.master')
@section('title' , 'Update Your Profile')


@section('content')
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Dhaka Fiber Net Limited | DFN Care</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/customer/dashboard') }}">Dashboard</a></li>
            <li><span>Profile</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="user-dashboard">
    <button class="toggle-sidebar-btn" id="toggleSidebar">Menu ☰</button>
    <div class="container">
        <div class="news-area">
            <div class="row">
                @include('users.layouts.sidenav')
                <div class="col-12 col-lg-9" style="border: 1px solid #ededed">

                    <div class="container" style="padding: 5px;" >
                        <div class="row g-4">
                            <div class="col-xxl-12 col-xl-12 wow fadeInUp pt-3 pb-2" data-wow-delay=".3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                                <h3>Update Your Profile</h3>
                            </div>

                            <div class="col-xxl-12 col-xl-12 wow fadeInUp" data-wow-delay=".3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                                <div class="contact-form-items">
                                    <form action="{{ route('user.updateProfile') }}" method="POST" enctype="multipart/form-data">@csrf
                                        <div data-mdb-input-init class="form-outline mb-4">
                                            <label class="form-label" for="name">Name</label>
                                            <input type="text" id="name" name="name" value="{{ $user->name }}" class="form-control" />
                                        </div>
                                        <div class="row mb-4">
    
                                        <div class="col">
                                            <div data-mdb-input-init class="form-outline">
                                                
                                              <label class="form-label" for="email">Email</label>
                                              <input type="text" id="email" name="email" value="{{ $user->email }}" class="form-control" />
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div data-mdb-input-init class="form-outline">
                                                
                                              <label class="form-label" for="phone">Phone</label>
                                              <input type="text" id="phone" name="phone" value="{{ $user->phone }}" class="form-control" disabled />
                                            </div>
                                        </div>                                    
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <div data-mdb-input-init class="form-outline">
                                                    
                                                  <label class="form-label" for="form6Example1">District</label>
                                                  <select name="district" id="district" class="form-control">
                                                    <option value="">Select District</option>
                                                    @foreach ($districts as $district)
                                                        <option value="{{ $district->id }}" @if($user->district == $district->id) selected @endif >{{ $district->name }}</option>
                                                    @endforeach
                                                  </select>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div data-mdb-input-init class="form-outline">
                                                    <label class="form-label" for="form6Example2">Thana</label>
                                                    <select name="upazila" id="upazila" class="form-select">
                                                        @foreach ($upazilas as $upazila)
                                                        <option value="{{ $upazila->id }}" @if($user->upazila == $upazila->id) selected @endif >{{ $upazila->name }}</option>
                                                    @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div data-mdb-input-init class="form-outline mb-4 mt-4">
                                            <label class="form-label" for="address">Address</label>
                                            <textarea name="address" id="address" cols="30" rows="4" class="form-control">{{ $user->address }}</textarea> 
                                        </div>
                                        <div class="row">
                                            <div class="col-8">
                                                <div data-mdb-input-init class="form-outline mb-4">
                                                    <label class="form-label" for="picture">Profile Picture</label>
                                                    <input type="file" id="picture" name="picture" value="{{ $user->picture }}" class="form-control" />
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="pt-4 mb-2">
                                                    @if (!empty(Auth::user()->picture))
                                                    <img src="{{ asset('assets/images/user/' . Auth::user()->picture) }}" alt="Profile Picture" style="height:40px; width:40px; border-radius:50%;">
                                                    @elseif (!empty(Auth::user()->name))
                                                        {!! Avatar::create(Auth::user()->name)->setDimension(60, 60)->setFontSize(28)->toSvg() !!}
                                                    @elseif (!empty(Auth::user()->phone))  
                                                        {!! Avatar::create(Auth::user()->phone)->setDimension(60, 60)->setFontSize(28)->toSvg() !!}
                                                    @endif
                                                </div>

                                            </div>
                                        </div>


                                        <button type="submit" class="btn btn-primary btn-block mb-4">Submit</button>
                                    </form>
                                </div>
                                
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js') }}"></script>
<script src="{{ asset('assets/js/form-validation.js') }}"></script>
<script>

      $(document).ready(function(){
        $(document).on('change','#district', function() {
            let district_id = $(this).val();

            $('#upazila').show();
            $.ajax({
                method: 'get',
                url: "{{ url('api/upazilas/') }}/"+district_id,
                dataType:"json",
                success: function(res) {
                    if (res.status == 'success') {
                        let all_options = "<option value='' >Select Upazila/Thana</option>";
                        let all_upazilas = res.upazilas;
                        $.each(all_upazilas, function(index, value) {
                            all_options += "<option  value='" + value.id +
                                "'>" + value.name + "</option>";
                        });
                        $("#upazila").html(all_options);
                    }
                }
            })
        });
    });
    
  </script>
@endsection
