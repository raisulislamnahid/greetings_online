@extends('layouts.web.master')
@section('title','Products')
@section('content')
<div class="breadcrumb-wrapper" style="background-color: #000;">
    <div class="container">
        <div class="page-heading" >


            <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;padding: 10px 0px;">
                <li>
                    <a href="{{ url('/') }}">
                    Home
                    </a>
                </li>
                <li>
                    <i class="fal fa-minus"></i>
                </li>
                <li>
                    <a href="{{ url('/products') }}">
                        Products
                    </a>
                </li>
                <li>
                    <i class="fal fa-minus"></i>
                </li>
                <li>
                    {{ $cats->name }}
                </li>
            </ul>


        </div>
    </div>
</div>



<section class="product-section section-padding fix pb-5">
    <div class="container">

        {{-- <div class="title-section-area">
            <div class="section-title">
                <h2 class="wow fadeInUp" data-wow-delay=".3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">{{ $cats->name }} </h2>
            </div>
        </div> --}}
        <div class="row">
            <div class="col-md-4 col-lg-4 col-xl-3">
                <div class="checkout-radio">
                    <p class="primary-text">Brand</p>
                    <div class="checkout-radio-wrapper">
                        @foreach ($sub_cats as $cat)
                        <div class="checkout-radio-single" style="border-bottom: 1px solid var(--theme);padding: 10px 0px;" >
                            <a href="{{ url('category/'.$cats->slug.'/'.$cat->slug) }}">
                                <h3 style="font-size: 16px;">
                                  <i class="fas fa-circle"></i>  {{ $cat->name }}
                                </h3>
                            </a>
                        </div>
                        @endforeach
                        
                    </div>
                </div>
            </div>
            
            <div class="col-md-7 col-lg-8 col-xl-9">
                <div class="row">
                    <div class="col-12">
                        <h4>{{ $cats->name }} Price in Bangladesh</h4>
                    </div>
                    @foreach ($cat_products as $product)
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">
                        <div class="product-card-items">
                            <div class="product-image">
                                <img src="{{ asset('assets/images/products/'.$product->feature_image) }}" alt="{{ $product->title }}" style="width: 100%!important;object-fit: fill;">
                                {{-- <div class="product-badge">
                                    <span class="product-badge-item">Best sale</span>
                                </div> --}}
                                <ul class="product-icon d-grid justify-content-center align-items-center">

                                    <li>
                                        <a href="javascript:void(0)" onclick="addTocart({{ $product->id }})">
                                            <i class="far fa-shopping-cart"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('gadget.details',$product->slug) }}"><i class="far fa-eye"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="product-content">
                                <h6 style="font-size: 15px">
                                    <a href="{{ route('gadget.details',$product->slug) }}">{{ $product->title }}</a>
                                </h6>

                            </div>
                            <div class="price" style="display: block">
                                @if (!empty($product->discount) )
                                    <del>৳ {{ $product->selling_price }}</del>
                                    <span>৳ {{ $product->discount }}</span>
                                @else
                                    <span>৳ {{ $product->selling_price }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach  
                </div>
  
            </div>
            
        </div>

        
    </div>
</section>




@endsection

@section('scripts')

<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function addTocart(id){

        $.ajax({
            type: 'post',
            url: "{{ url('/add-to-cart') }}/"+id,

            data: {
                id:id
            },
            dataType: 'json',
            success: function (response) {
                window.location.reload();
            }
        });
    }
</script>

@endsection