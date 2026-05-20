@section('style')
  <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection
@extends('layouts.admin.master')
@section('content')
<div class="content-wrapper" style="min-height: 1518.06px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>
              SEO Settings
            </h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
              <li class="breadcrumb-item active">SEO Settings</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">

        <div class="card card-primary card-outline">
          <div class="card-body">
            <ul class="nav nav-tabs" id="custom-content-below-tab" role="tablist">
              <li class="nav-item">
                <a class="nav-link active" id="custom-content-below-home-tab" data-toggle="pill" href="#custom-content-below-home" role="tab" aria-controls="custom-content-below-home" aria-selected="true">Home Page Seo</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="custom-content-below-contact-tab" data-toggle="pill" href="#custom-content-below-contact" role="tab" aria-controls="custom-content-below-contact" aria-selected="false">Contact Page Seo</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="custom-content-below-messages-tab" data-toggle="pill" href="#custom-content-below-messages" role="tab" aria-controls="custom-content-below-messages" aria-selected="false">Faq Page Seo</a>
              </li>

              <li class="nav-item">
                <a class="nav-link" id="custom-content-below-branch-tab" data-toggle="pill" href="#custom-content-below-branch" role="tab" aria-controls="custom-content-below-branch" aria-selected="false">Branch Page Seo</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="custom-content-below-about-tab" data-toggle="pill" href="#custom-content-below-about" role="tab" aria-controls="custom-content-below-about" aria-selected="false">About Page Seo</a>
              </li>
              
            </ul>
            <div class="tab-content" id="custom-content-below-tabContent">
              <div class="tab-pane fade active show" id="custom-content-below-home" role="tabpanel" aria-labelledby="custom-content-below-home-tab">
                
                <div class="card-body">
                  <h2>Home Seo</h2>
                  <form action="{{ route('settings.homeseo') }}" method="POST" enctype="multipart/form-data">@csrf
                    <div class="form-group">
                      <label for="hometitle">Meta Title</label>
                      <input type="text" id="hometitle" name="title" value="{{ $homeseo->title }}" class="form-control">
                    </div>
                    <div class="form-group">
                      <label for="homekeywords">Meta Keywords</label>
                      <textarea id="homekeywords" name="keywords" class="form-control" rows="4">{{ $homeseo->keywords }}</textarea>
                    </div>
                    <div class="form-group">
                      <label for="homedesc">Meta Description</label>
                      <textarea id="homedesc" name="description" class="form-control" rows="4">{{ $homeseo->description }}</textarea>
                    </div>
                    <div class="row">
                      <div class="col-8">
                        <div class="form-group">
                          <label for="homeimage">Meta Image</label>
                          <div class="input-group">
                            <div class="custom-file">

                                <input type="hidden" value="{{ $homeseo->image }}" name="homeImage">

                              
                              <input type="file" class="custom-file-input" name="image" id="homeimage">
                              <label class="custom-file-label" for="homeimage">Choose file</label>
                            </div>
                          </div>
                          <span >The recommended size is 1200 x 628 pixels. </span>
                        </div>
                      </div>
                      <div class="col-4">
                        <img src="{{ asset('assets/images/seo/'.$homeseo->image) }}" alt="" height="100px">
                      </div>
                      
                    </div>


                    <button class="btn btn-success float-right" >Update</button>
                  </form>
                </div>

              </div>

              <div class="tab-pane fade" id="custom-content-below-contact" role="tabpanel" aria-labelledby="custom-content-below-profile-tab">
                <div class="card-body">
                  <h2>Contat Page SEO</h2>
                  <form action="{{ route('settings.contactseo') }}" method="POST" enctype="multipart/form-data">@csrf
                  <div class="form-group">
                    <label for="contacttile">Meta Title</label>
                    <input type="text" id="contacttile" name="title" value="{{ $contactseo->title }}" class="form-control">
                  </div>
                  <div class="form-group">
                    <label for="contactkeys">Meta Keywords</label>
                    <textarea id="contactkeys" class="form-control" name="keywords" rows="4">{{ $contactseo->keywords }}</textarea>
                  </div>
                  <div class="form-group">
                    <label for="contactdesc">Meta Description</label>
                    <textarea id="contactdesc" class="form-control" name="description" rows="4">{{ $contactseo->description }}</textarea>
                  </div>
                  <div class="row">
                    <div class="col-8">
                      <div class="form-group">
                        <label for="homeimage">Meta Image</label>
                        <div class="input-group">
                          <div class="custom-file">

                              <input type="hidden" value="{{ $contactseo->image }}" name="homeImage">

                            
                            <input type="file" class="custom-file-input" name="image" id="homeimage">
                            <label class="custom-file-label" for="homeimage">Choose file</label>
                          </div>
                        </div>
                        <span >The recommended size is 1200 x 628 pixels. </span>
                      </div>
                    </div>
                    <div class="col-4">
                      <img src="{{ asset('assets/images/seo/'.$contactseo->image) }}" alt="" height="100px">
                    </div>
                    
                  </div>
                  <button class="btn btn-success float-right" >Update</button>

                </form>
              </div>
              </div>

              <div class="tab-pane fade" id="custom-content-below-messages" role="tabpanel" aria-labelledby="custom-content-below-messages-tab">
                <div class="card-body">
                  
                  <div class="card-body">
                    <h2>Faq Seo</h2>
                    <form action="{{ route('settings.faqseo') }}" method="POST" enctype="multipart/form-data">@csrf
                    <div class="form-group">
                      <label for="faqtitle">Meta Title</label>
                      <input type="text" id="faqtitle" value="{{ $faqseo->title }}" name="title" class="form-control">
                    </div>
                    <div class="form-group">
                      <label for="faqkeywords">Meta Keywords</label>
                      <textarea id="faqkeywords" class="form-control" name="keywords" rows="4">{{ $faqseo->keywords }}</textarea>
                    </div>
                    <div class="form-group">
                      <label for="faqDescription">Meta Description</label>
                      <textarea id="faqDescription" class="form-control" name="description" rows="4">{{ $faqseo->description }}</textarea>
                    </div>
                    <div class="row">
                      <div class="col-8">
                        <div class="form-group">
                          <label for="homeimage">Meta Image</label>
                          <div class="input-group">
                            <div class="custom-file">

                                <input type="hidden" value="{{ $faqseo->image }}" name="homeImage">

                              
                              <input type="file" class="custom-file-input" name="image" id="homeimage">
                              <label class="custom-file-label" for="homeimage">Choose file</label>
                            </div>
                          </div>
                          <span >The recommended size is 1200 x 628 pixels. </span>
                        </div>
                      </div>
                      <div class="col-4">
                        <img src="{{ asset('assets/images/seo/'.$faqseo->image) }}" alt="" height="100px">
                      </div>
                      
                    </div>
                    <button class="btn btn-success float-right" >Update</button>
                  </form>
                </div>
              </div></div>

              <div class="tab-pane fade" id="custom-content-below-branch" role="tabpanel" aria-labelledby="custom-content-below-branch-tab">
                <div class="card-body">

                  <div class="card-body">
                    <h2>Branch Seo</h2>
                    <form action="{{ route('settings.branchseo') }}" method="POST" enctype="multipart/form-data">@csrf
                    <div class="form-group">
                      <label for="faqtitle">Meta Title</label>
                      <input type="text" id="faqtitle" value="{{ $branchseo->title }}" name="title" class="form-control">
                    </div>
                    <div class="form-group">
                      <label for="faqkeywords">Meta Keywords</label>
                      <textarea id="faqkeywords" class="form-control" name="keywords" rows="4">{{ $branchseo->keywords }}</textarea>
                    </div>
                    <div class="form-group">
                      <label for="faqDescription">Meta Description</label>
                      <textarea id="faqDescription" class="form-control" name="description" rows="4">{{ $branchseo->description }}</textarea>
                    </div>
                    <div class="row">
                      <div class="col-8">
                        <div class="form-group">
                          <label for="homeimage">Meta Image</label>
                          <div class="input-group">
                            <div class="custom-file">

                                <input type="hidden" value="{{ $branchseo->image }}" name="homeImage">

                              
                              <input type="file" class="custom-file-input" name="image" id="homeimage">
                              <label class="custom-file-label" for="homeimage">Choose file</label>
                            </div>
                          </div>
                          <span >The recommended size is 1200 x 628 pixels. </span>
                        </div>
                      </div>
                      <div class="col-4">
                        <img src="{{ asset('assets/images/seo/'.$branchseo->image) }}" alt="" height="100px">
                      </div>
                      
                    </div>
                    <button class="btn btn-success float-right" >Update</button>
                  </form>
                </div>
              </div>
              </div>
                            
              <div class="tab-pane fade" id="custom-content-below-about" role="tabpanel" aria-labelledby="custom-content-below-about-tab">
                <div class="card-body">

                  <div class="card-body">
                    <h2>About Seo</h2>
                    <form action="{{ route('settings.branchseo') }}" method="POST" enctype="multipart/form-data">@csrf
                    <div class="form-group">
                      <label for="faqtitle">Meta Title</label>
                      <input type="text" id="faqtitle" value="{{ $branchseo->title }}" name="title" class="form-control">
                    </div>
                    <div class="form-group">
                      <label for="faqkeywords">Meta Keywords</label>
                      <textarea id="faqkeywords" class="form-control" name="keywords" rows="4">{{ $branchseo->keywords }}</textarea>
                    </div>
                    <div class="form-group">
                      <label for="faqDescription">Meta Description</label>
                      <textarea id="faqDescription" class="form-control" name="description" rows="4">{{ $branchseo->description }}</textarea>
                    </div>
                    <div class="row">
                      <div class="col-8">
                        <div class="form-group">
                          <label for="homeimage">Meta Image</label>
                          <div class="input-group">
                            <div class="custom-file">

                                <input type="hidden" value="{{ $branchseo->image }}" name="homeImage">

                              
                              <input type="file" class="custom-file-input" name="image" id="homeimage">
                              <label class="custom-file-label" for="homeimage">Choose file</label>
                            </div>
                          </div>
                          <span >The recommended size is 1200 x 628 pixels. </span>
                        </div>
                      </div>
                      <div class="col-4">
                        <img src="{{ asset('assets/images/seo/'.$branchseo->image) }}" alt="" height="100px">
                      </div>
                      
                    </div>
                    <button class="btn btn-success float-right" >Update</button>
                  </form>
                </div>
              </div>
              </div>
              
          <!-- /.card -->
        </div>
        <!-- /.card -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
@endsection

@section('scripts')
<!-- bs-custom-file-input -->
<script src="{{ asset('assets/admin/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>


<script>
  $(function () {
    bsCustomFileInput.init();
    
  });
  
</script>


@endsection