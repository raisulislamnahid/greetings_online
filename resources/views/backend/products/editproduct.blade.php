@section('style')
  <!-- daterange picker -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/daterangepicker/daterangepicker.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/admin/css/dropify.min.css') }}">
  <!-- Select2 -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/select2/css/select2.min.css') }}">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
@endsection
@extends('layouts.admin.master',['title' => 'Edit Product'])
@section('content')
<div class="content-wrapper" style="min-height: 1345.31px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Edit Product</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('products.home') }}">Product</a></li>
              <li class="breadcrumb-item active">Edit Product</li>
              <li class="breadcrumb-item active"> <a href="{{ URL::previous() }}" class="btn-sm btn-success"><i class="fas fa-arrow-left"></i> Back</a>  </li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <form id="productform" novalidate="novalidate" action="{{ route('products.update',$data->id) }}" method="POST" enctype="multipart/form-data">@csrf
        <div class="container-fluid pb-20">
        <div class="row">
        <div class="col-md-8">
          <div class="card card-primary">

            <div class="card-body">
              <div class="form-group">
                <label for="title">Product Tile <span class="text text-danger">*</span></label>
                <input type="text" id="title" name="title" class="form-control form-control-sm" value="{{ $data->title }}" placeholder="Product Tile here">
              </div>
              <div class="row">
                <div class="col-6">
                    <div class="form-group">
                        <label for="category_id">Category <span class="text text-danger">*</span></label>
                        <select name="category_id" id="category_id" class="form-control form-control-sm">
                          <option value="" selected disabled>Select Main Category</option>
                          @foreach ($main_cats as $main_cat)
                            <option value="{{ $main_cat->id }}" {{ $main_cat->id == $data->category_id ? 'selected' : '' }} >{{ $main_cat->name }}</option>
                          @endforeach

                        </select>
                      </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="subcategory_id">Sub Category<span class="text text-danger">*</span></label>
                        <select name="subcategory_id" id="subcategory_id" class="form-control form-control-sm subcategory_id">
                          @foreach ($sub_cats as $sub_cat)
                            <option value="{{ $sub_cat->id }}" {{ $sub_cat->id == $data->category_id ? 'selected' : '' }} >{{ $sub_cat->name }}</option>
                          @endforeach
                        </select>
                      </div>
                </div>

                <div class="col-4">
                  <div class="form-group">
                    <label for="purchase_price">Purchase Price <span class="text text-danger">*</span></label>
                    <input type="number" name="purchase_price" id="purchase_price" value="{{ $data->purchase_price }}" class="form-control form-control-sm">
                    <span style="font-size: 12px;">Only you can see</span>
                  </div>
                </div>
                <div class="col-4">
                  <div class="form-group">
                    <label for="selling_price">Selling Price <span class="text text-danger">*</span></label>
                    <input type="number" name="selling_price" id="selling_price" value="{{ $data->selling_price }}" class="form-control form-control-sm">
                  </div>
                </div>                
                <div class="col-4">
                  <div class="form-group">
                    <label for="discount_price">Discount Price </label>
                    <input type="number" name="discount_price" id="discount_price" value="{{ $data->discount_price }}" class="form-control form-control-sm">
                  </div>
                </div>

              </div>
              <div class="form-group">
                <label for="summery">Short Summery<span class="text text-danger">*</span></label>
                <textarea  name="summery"  id="summery" class="form-control form-control-sm" rows="4" placeholder="Product Description here">{!! $data->summery !!}</textarea>
              </div>
              <div class="form-group">
                <label for="summernote">Specification<span class="text text-danger">*</span></label>
                <textarea  name="specification" id="specification" class="form-control form-control-sm" rows="4" placeholder="Product Description here">{!! $data->specification !!}</textarea>
              </div>
              
              <div class="form-group">
                <label for="summernote">Product Description <span class="text text-danger">*</span></label>
                <textarea id="summernote" name="description"  class="form-control" rows="4" placeholder="Product Description here">{!! $data->description !!}</textarea>
              </div>
           
              
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <div class="col-md-4">
          <div class="card card-secondary">

            <div class="card-body">
              <div class="form-group">
                <label for="exampleInputFile">Feature Image <span class="text text-danger">*</span></label>
                <div class="input-group">
                  <div class="custom-file">
                    <input type="file" class="custom-file-input form-control-sm dropify" name="image" id="exampleInputFile">
                    <input type="hidden" value="{{ $data->feature_image }}" name="c_image" > 
                    <label class="custom-file-label form-control-sm" for="exampleInputFile">Choose file</label>
                  </div>
                </div>
                <span style="font-size: 11px;color:brown;">Image size must be 540*640</span>
              </div>
              <div class="form-group">
                <label for="gallery">Feature Image </label>
                <img  src="{{ asset('assets/images/products/'.$data->feature_image) }}" alt="{{ $data->title }}" height="100px;" width="180px" style="display: block">
              </div>

              <div class="form-group">
                <label for="stock">Quantity <span class="text text-danger">*</span></label>
                <input type="number" name="stock" id="stock" class="form-control form-control-sm" value="{{ $data->stock }}" placeholder="120">
              </div>               
              <div class="form-group">
                <label for="sku">SKU <span class="text text-danger">*</span></label>
                <input type="text" id="sku" name="sku" class="form-control form-control-sm" value="{{ $data->sku }}" placeholder="DFN420">
              </div>
              <div class="form-group">
                <label for="meta_title">Meta Title <span class="text text-danger">*</span></label>
                <input type="text" id="meta_title" name="meta_title" class="form-control form-control-sm" value="{{ $data->meta_title }}" placeholder="Meta Tile here">
              </div>
              <div class="form-group">
                <label for="meta_keywords">Meta Keywords <span class="text text-danger">*</span></label>
                <textarea name="meta_keywords" class="form-control form-control-sm" id="meta_keywords" cols="30" rows="4" placeholder="Meta Description here">{{ $data->meta_keywords }}</textarea>
              </div>
              <div class="form-group">
                <label for="meta_description">Meta Description <span class="text text-danger">*</span></label>
                <textarea name="meta_description" class="form-control form-control-sm" id="meta_description" cols="30" rows="4" placeholder="Meta Description here">{{ $data->meta_description }}</textarea>
            </div>
            <div class="form-group">
              <label for="publish">Status <span class="text text-danger">*</span></label>
              <select id="publish" name="status" class="form-control form-control-sm">
                <option selected="" disabled="">Select one</option>
                <option value="1" id="Published" @if ($data->status == 1) selected @endif>Publish</option>
                <option value="3" id="Drafted" @if ($data->status == 3) selected @endif>Unpublish</option>
              </select>
            </div> 
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->

        </div>
        <div class="col-12">
          <a href="{{ route('products.home') }}" class="btn btn-secondary">Cancel</a>
          <button id="resetBtn" class="btn btn-danger ">Reset</button>
          <input type="submit" value="Update Product" class="btn btn-success float-right">
        </div>
      </div>
      </div>

    </form>
    </section>
    <!-- /.content -->
  </div>
@endsection

@section('scripts')



<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>

<!-- bs-custom-file-input -->
<script src="{{ asset('assets/admin/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<!-- jquery-validation -->
<script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js') }}"></script>



<script>
  $(document).ready(function(){
      $(document).on('change','#category_id', function() {
          let category_id = $(this).val();
          $('#subcategory_id').show();
          $.ajax({
              method: 'get',
              url: "{{ url('admin/product/get-sub-categories/') }}/"+category_id,
              dataType:"json",
              success: function(res) {
                  if (res.status == 'success') {
                      let all_options = "<option value=''>Select Category</option>";
                      let all_cats = res.cats;
                      $.each(all_cats, function(index, value) {
                          all_options += "<option value='" + value.id +
                              "'>" + value.name + "</option>";
                      });
                      $(".subcategory_id").html(all_options);
                  }
              }
          })
      });
  });

</script> 


  <script>
    $(document).ready(function() {
      $('#summernote').summernote({
        height: 100, //set editable area's height
        codemirror: { // codemirror options
        theme: 'monokai'
      }
      });
      $('#summery').summernote({
        height: 100, //set editable area's height
        codemirror: { // codemirror options
        theme: 'monokai'
      }
      });
      $('#specification').summernote({
        height: 100, //set editable area's height
        codemirror: { // codemirror options
        theme: 'monokai'
      }
      });
      
    });
  </script>

  <script>
    $(function () {
      bsCustomFileInput.init();
      
    });
  </script>  
  <script>
      $(document).ready(function () {
          $("#resetBtn").click(function (e) {
              //$("#d").trigger("reset"); 
              //$("#d").get(0).reset(); 
              e.preventDefault();
              $("#productform")[0].reset()
          });
      }); 
  </script>
 

<script>
    $(function () {
      // $.validator.setDefaults({
      //   submitHandler: function () {
      //     alert( "Form successful submitted!" );
      //   }
      // });
      $('#productform').validate({
        rules: {
          title: {
            required: true,

          },          
          summery: {
            required: true,

          },
          specification: {
            required: true,

          },
                    
          description: {
            required: true,

          },          
          category_id: {
            required: true,

          },
          subcategory_id: {
            required: true,

          },
          purchase_price: {
            required: true,

          },
          selling_price: {
            required: true,

          },
       
          gallery: {
            required: true,

          },
          meta_title: {
            required: true,

          },
          meta_keywords: {
            required: true,

          },
          meta_description: {
            required: true,

          },
          

        },
        messages: {
          title: {
            required: "Product title is required",
          },
          description: {
            required: "Please enter a Blog description",
          },
          image: {
            required: "Please enter a feature Image",
          },
          meta_title: {
            required: "Please enter a meta title",
          },
          meta_keywords: {
            required: "Please enter some meta keywords",
          },
          meta_description: {
            required: "Please enter some meta description",
          },
          
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
          error.addClass('invalid-feedback');
          element.closest('.form-group').append(error);
        },
        highlight: function (element, errorClass, validClass) {
          $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
          $(element).removeClass('is-invalid');
        }
      });
    });
    </script>
@endsection
