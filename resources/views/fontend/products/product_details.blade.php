@extends('layouts.web.master')
@section('title',$details->title)
@section('metatag')
<meta name="title" content="{{ $details->title }}">
<meta name="description" content="{{ $details->meta_description}}">
<meta name="keywords" content="{{ $details->meta_keywords }}" />


<!-- Open Graph general (Facebook, Pinterest & Google+) -->
<meta property="og:title" content="{{ $details->title }}">
<meta property="og:description" content="{{ $details->meta_description}}">
<meta property="og:image" content="{{ asset('assets/images/products/'.$details->feature_image) }}">

<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="Dhaka Fiber Net Ltd">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">
<!-- Schema.org for Google -->
<meta itemprop="title" content="{{ $details->title }}">
<meta itemprop="description" content="{{ $details->meta_description}}">
<meta itemprop="image" content="{{ asset('assets/images/products/'.$details->feature_image) }}">

<!-- Twitter -->
<meta name="twitter:card" content="{{ $details->title }}">
<meta name="twitter:title" content="{{ $details->title }}">
<meta name="twitter:description" content="{{ $details->meta_description}}">
<meta name="twitter:site" content="{{ url()->current() }}">
<meta name="twitter:creator" content="@dfnbd.net">
<meta name="twitter:image:src" content="{{ asset('assets/images/products/'.$details->feature_image) }}">
<!-- Twitter - Product (e-commerce) -->

@endsection
@section('style')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<style>
.img-zoom-container {
    position: relative;
    overflow: hidden;
}

.img-zoom-container img {
    width: 100%;
    transition: transform 0.2s ease;
}

.img-zoom-container:hover img {
    transform: scale(2);
}

</style>
@endsection
@section('content')
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">{{ $details->title }}</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li>Our Shop</li>
            <li><span>{{ $details->title }}</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="product-details">
    <div class="container">
        <!-- /.product-details -->
        <div class="row">
            <div class="col-lg-6 col-xl-6 wow fadeInLeft" data-wow-delay="200ms">
                <div class="product-details__img">
    <div class="img-zoom-container">
        <img id="productImage" 
             src="{{ asset('assets/images/products/'.$details->feature_image) }}" 
             alt="{{ $details->title }}">
    </div>
</div>

            </div><!-- /.column -->
            <div class="col-lg-6 col-xl-6 d-flex align-items-center wow fadeInRight" data-wow-delay="300ms">
                <div class="product-details__content">
                    <div class="product-details__top">
                        <h3 class="product-details__title">{{ $details->title }}</h3><!-- /.product-title -->
                        <div class="product-details__price">
                            @if (!empty($details->discount) )
                                <span>৳ {{ $details->discount }}</span> &ensp;
                                <del style="font-size: 16px;">৳ {{ $details->selling_price }}</del>
                            @else
                                <span>৳ {{ $details->selling_price }}</span>
                            @endif    
                        </div><!-- /.product-price -->
                    </div>
                    <div class="product-details__review">
                        <span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span>
                        <a href="#">(3 customer reviews)</a>
                    </div><!-- /.review-ratings -->
                    <div class="product-details__divider"></div><!-- /.divider -->
                    <div class="product-details__excerpt">
                        <p class="product-details__excerpt__text">
                            {!! $details->summery !!}
                        </p>
                    </div><!-- /.excerp-text -->
                    <div class="product-details__quantity">
                        <h3 class="product-details__quantity-title">Quantity</h3>
                        <div class="quantity-box">
                            <button type="button" class="sub"><i class="fa fa-minus"></i></button>
                            <input type="number" id="quantity" value="1" min="1">
                            <button type="button" class="add"><i class="fa fa-plus"></i></button>
                        </div>
                    </div><!-- /.quantity -->
                    <div class="product-details__buttons">
                        <a href="javascript:void(0)" onclick="addSinglecart({{ $details->id }})" class="ienet-btn product-details__buttons__cart"><span>Add To Cart<span class="ienet-btn__icon"><i class="icon-cart"></i></span></span></a>
                        <a href="javascript:void(0)" onclick="addTocart({{ $details->id }})" class="ienet-btn product-details__buttons__wishlist"><span>Add to Wishlist</span></a>
                    </div><!-- /.qty-btn -->
                    <div class="product-details__socials">
                        @php
                            $url = urlencode(url()->current()); 
                            $text = urlencode("Check this out!"); 
                        @endphp
                        <h4 class="product-details__socials__title">Share with friends</h4>

                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $url }}" target="_blank">
                            <i class="fab fa-facebook-f" aria-hidden="true"></i>
                            <span class="sr-only">Facebook</span>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ $url }}&text={{ $text }}" target="_blank">
                            <i class="fab fa-twitter" aria-hidden="true"></i>
                            <span class="sr-only">Twitter</span>
                        </a>
                        <a href="https://instagram.com/">
                            <i class="fab fa-instagram" aria-hidden="true"></i>
                            <span class="sr-only">Instagram</span>
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $url }}" target="_blank">
                            <i class="fab fa-linkedin" aria-hidden="true"></i>
                            <span class="sr-only">Linkedin</span>
                        </a>
                    </div><!-- /.social-share -->
                </div>
            </div>
        </div>
        <hr>
        <!-- /.product-details -->
        <!-- /.product-features -->
        <div class="product-details__features wow fadeInUp" data-wow-delay="400ms">
            <h3 class="product-details__features__title">Product Features</h3>
            <p class="product-details__description__text">
                {!! $details->specification !!}
            </p>
        </div>
        <!-- /.product-features -->
        <!-- /.product-description -->
        <div class="product-details__description wow fadeInUp" data-wow-delay="300ms">
            <h3 class="product-details__description__title">Product Description</h3>
            <p class="product-details__description__text">
                {!! $details->description !!}
            </p>

        </div>
        <!-- /.product-description -->

        <!-- /.product-comment -->
        {{-- <div class="product-details__comment wow fadeInUp" data-wow-delay="400ms">
            <h3 class="product-details__review-title">02 Reviews, ecolimn</h3>
            <!--Start Comment Box-->
            <div class="product-details__comment-box">
                <figure class="product-details__comment-box__thumb"><img src="assets/images/products/product-c-1-1.jpg" alt="ienet"></figure><!-- comment-image -->
                <div class="product-details__comment-box__content">
                    <h4 class="product-details__comment-box__name">Kevin Martin</h4>
                    <span class="product-details__comment-box__date">March 20, 2023 at 2:37 pm</span>
                    <!-- comment-meta -->
                    <div class="product-details__comment-box__ratings">
                        <span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span>
                    </div><!-- comment-ratings -->
                    <p class="product-details__comment-box__text">
                        Neque porro est qui dolorem ipsum quia quaed inventor veritatis et quasi architecto beatae vitae dicta sunt explicabo.
                        Aelltes port lacus quis enim var sed efficitur turpis gilla sed sit amet finibus eros. Lorem Ipsum is simply dummy
                    </p><!-- comment-text -->
                </div>
            </div>
            <!--End Comment Box-->
            <!--Start Comment Box-->
            <div class="product-details__comment-box">
                <figure class="product-details__comment-box__thumb"><img src="assets/images/products/product-c-1-2.jpg" alt="ienet"></figure><!-- comment-image -->
                <div class="product-details__comment-box__content">
                    <h4 class="product-details__comment-box__name">Sarah Albert</h4>
                    <span class="product-details__comment-box__date">March 20, 2023 at 2:37 pm</span>
                    <!-- comment-meta -->
                    <div class="product-details__comment-box__ratings">
                        <span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span>
                    </div><!-- comment-ratings -->
                    <p class="product-details__comment-box__text">
                        Neque porro est qui dolorem ipsum quia quaed inventor veritatis et quasi architecto beatae vitae dicta sunt explicabo.
                        Aelltes port lacus quis enim var sed efficitur turpis gilla sed sit amet finibus eros. Lorem Ipsum is simply dummy
                    </p><!-- comment-text -->
                </div>
            </div>
            <!--End Comment Box-->
        </div>
        <!-- /.product-comment -->
        <!-- /.product-comment-form -->
        <div class="product-details__form wow fadeInUp" data-wow-delay="500ms">
            <h3 class="product-details__form-title">Add a Review</h3>
            <p class="product-details__form-text">Your email address will not be published. Required fields are marked *</p>
            <div class="product-details__form-ratings">
                <p class="product-details__form-ratings__label">Rate this product? *</p>
                <span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span>
            </div><!-- review-ratings -->
            <form class="comments-form__form contact-form-validated product-details__form__form form-one">
                <div class="form-one__group">
                    <div class="form-one__control">
                        <input type="text" name="name" placeholder="Your Name">
                    </div><!-- /.form-one__control -->
                    <div class="form-one__control">
                        <input type="email" name="email" placeholder="Email Address">
                    </div><!-- /.form-one__control -->
                    <div class="form-one__control form-one__control--full">
                        <textarea name="message" placeholder="Write Message"></textarea><!-- /# -->
                    </div><!-- /.form-one__control -->
                    <div class="form-one__control form-one__control--full">
                        <button type="submit" class="ienet-btn"><span>Submit Review</span></button>
                    </div><!-- /.form-one__control -->
                </div><!-- /.form-one__group -->
            </form>
            <div class="result"></div>
        </div> --}}
        <!-- /.product-comment-form -->

        <!-- /.product-related -->
        <div class="product-details__related wow fadeInUp mt-5" data-wow-delay="600ms">
            <h3 class="product-details__related__title">Related Products</h3>
            <div class="row mt-4">
                @foreach ($related_products as $product)
                <div class="col-md-6 col-lg-4">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='000ms'>
                        <div class="product__item__img">
                            <img src="{{ asset('assets/images/products/'.$product->feature_image) }} " alt="{{ $product->title }}">
                            <div class="product__item__btn">
                                <a href="javascript:void(0)" onclick="addTocart({{ $product->id }})"><i class="far fa-heart"></i></a>
                                <a href="{{ route('gadget.details',$product->slug) }}"><i class="fas fa-eye"></i></a>
                            </div>
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <h4 class="product__item__title"><a href="{{ route('gadget.details',$product->slug) }}">{{ $product->title }}</a></h4><!-- /.product-title -->
                            <div class="product__item__price">
                                @if (!empty($product->discount) )
                                    <del>৳ {{ $product->selling_price }}</del>
                                    <span>৳ {{ $product->discount }}</span>
                                @else
                                    <span>৳ {{ $product->selling_price }}</span>
                                @endif
                            </div><!-- /.product-price -->
                            <a href="javascript:void(0)" class="ienet-btn product__item__link" onclick="addTocart({{ $product->id }})"><span>Add To Cart<span class="ienet-btn__icon"><i class="icon-cart"></i></span></span></a>
                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.col-md-6 col-lg-4 -->
                @endforeach
            </div>
        <!-- /.product-related -->

    </div>
</section>
<!-- Products End -->
@endsection

@section('scripts')

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$(document).ready(function(){

    // Increase Quantity
    $('.add').click(function(){
        let qty = parseInt($('#quantity').val()) || 1;
        $('#quantity').val(qty + 1);
    });

    // Decrease Quantity
    $('.sub').click(function(){
        let qty = parseInt($('#quantity').val()) || 1;
        if(qty > 1){
            $('#quantity').val(qty - 1);
        }
    });

});

// Add To Cart With Quantity
function addSinglecart(id){

    let quantity = parseInt($('#quantity').val());

    if(!quantity || quantity < 1){
        quantity = 1;
    }

    $.ajax({
        type: 'POST',
        url: "{{ url('/add-to-cart') }}/" + id,
        data: {
            quantity: quantity
        },
        success: function(response){

            if(response.success){

                // Update cart icon count (total qty)
                $('#cart-count').text(response.cartCount);

                toastr.success(response.message);

            } else {
                toastr.warning(response.message);
            }
        },
        error: function(){
            toastr.error("Something went wrong!");
        }
    });
}
</script>

@endsection
