@section('style')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
@endsection
@extends('layouts.web.master')
@section('title','Products')
@section('content')
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Our Shop</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Products</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="product-one">
    <div class="container">
        <div class="row ">
            <div class="col-xl-9">
                <div class="product__info-top">
                    @php
                        $start = $products->firstItem();
                        $end = $products->lastItem();
                        $total = $products->total();
                    @endphp
                    <div class="product__showing-text-box">
                        <p>Showing {{ $start }}–{{ $end }} of {{ $total }} Results</p>
                    </div>
                    {{-- <div class="product__showing-sort">
                        <select class="selectpicker" aria-label="Default Sorting">
                            <option selected>Default Sorting</option>
                            <option value="1">Sort by view</option>
                            <option value="2">Sort by price</option>
                            <option value="3">Sort by ratings</option>
                            <option value="4">Sort by popular</option>
                        </select>
                    </div> --}}
                </div>

                <div class="row gutter-y-30">
                    @foreach ($products as $product)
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
                                <h4 class="product__item__title" style="font-size: 16px;" ><a href="{{ route('gadget.details',$product->slug) }}">{{ Illuminate\Support\Str::limit($product->title, 40, '') }}
</a></h4><!-- /.product-title -->
                                <div class="product__item__price">
                                    @if (!empty($product->discount) )
                                    <span>৳ {{ $product->discount }}</span> &ensp;&ensp;
                                        <del style="font-size:13px;" >৳ {{ $product->selling_price }}</del>  
                                    @else
                                        <span>৳ {{ $product->selling_price }}</span>
                                    @endif
                                </div><!-- /.product-price -->
                                <a href="javascript:void(0)" class="ienet-btn product__item__link" onclick="addTocart({{ $product->id }})"><span>Add To Cart<span class="ienet-btn__icon"><i class="icon-cart"></i></span></span></a>
                            </div><!-- /.product-content -->
                        </div><!-- /.product-item -->
                    </div><!-- /.col-md-6 col-lg-4 -->
                    @endforeach

                    <div class="col-md-12">
                        @if(isset($products) && $products->lastPage()>1)
                        <ul class="post-pagination text-center blog-one__pagination">
   
                                <?php
                                $interval=isset($interval)?abs(intval($interval)):3;$from=$products->currentPage()-$interval;if($from<1){$from=1;}
                                $to=$products->currentPage()+$interval;if($to>$products->lastPage()){$to=$products->lastPage();}?>
                                <!--first/previous-->@if($products->currentPage()>1)

                                <li><a href="{{ $products->url(1) }}"><i class="icon-arrow-point-to-left"></i></a></li>
                                @endif
                                
                                @for($i=$from;$i<=$to;$i++)
                                <?php
                                $isCurrentPage=$products->currentPage()==$i;?>
                                    <li><a class="current {{ $isCurrentPage ? 'active' : '' }}" href="{{ !$isCurrentPage ? $products->url($i) : '#' }}">{{$i}}</a></li>
                                </li>@endfor
                                
                                @if($products->currentPage()<$products->lastPage())

                                <li><a class="icon-arrow-point-to-right" href="{{ $products->url($products->currentPage() + 1) }}"><i class="fal fa-long-arrow-right"></i></a></li>
                                {{-- <li class="page-item">
                                </li> --}}
                                @endif
                            
                        </ul>
                        @endif
                    </div><!-- /.col-md-12 -->

                </div><!-- /.row -->
            </div><!-- /.col-lg-9 -->
            <div class="col-xl-3">
                <div class="product__sidebar">
                    <div class="product__search">
                        <form action="{{ route('search.product') }}" method="GET" class="search-widget">
                            <input type="text" name="search" placeholder="Keywrord...">
                            <button type="submit" aria-label="search submit">
                                <span><i class="icon-search"></i></span>
                            </button>
                        </form>
                    </div><!-- /.search-widget -->
                    <!--<div class="product__price-ranger">
                        <h3 class="product__sidebar__title">Filter by price</h3>
                        <form action="#" class="price-ranger">
                            <div id="slider-range"></div>
                            <div class="ranger-min-max-block">
                                <input type="text" readonly class="min">
                                <span>-</span>
                                <input type="text" readonly class="max">
                            </div>
                        </form>
                    </div> /.price-slider -->
                    <div class="product__categories">
                        <h3 class="product__sidebar__title">Categories</h3>
                        <ul class="list-unstyled">
                            @foreach ($cats as $cat)
                            <li><a href="{{ route('gadget.cats.products',$cat->slug) }}"><span class="icon-arrow-point-to-right"></span>{{ $cat->name }}</a></li>
                            @endforeach
                        </ul>
                    </div><!-- /.category-widget -->
                </div><!-- /.shop-sidebar -->
            </div><!-- /.col-lg-3 -->
        </div><!-- /.row -->
    </div><!-- /.container -->
</section><!-- /.product-one -->

@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

    <script>
        function showToast(message, type) {
            if(type === 'success') {
                toastr.success(message);
            } else if(type === 'error') {
                toastr.error(message);
            } else if(type === 'warning') {
                toastr.warning(message);
            } else if(type === 'info') {
                toastr.info(message);
            }
        }
    </script>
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
                success: function(response) {
                    $('#cartCount').text(response.cartCount);
                    showToast(response.message, response.type); 
                },
                error: function(xhr, status, error) {
                    console.log(error);
                }
            });
        }

        
    </script>
@endsection