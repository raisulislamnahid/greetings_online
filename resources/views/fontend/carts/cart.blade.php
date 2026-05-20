@extends('layouts.web.master')
@section('title','Shop Cart')
@section('metatag')


@endsection
@section('content')

<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Cart</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="index.html">Home</a></li>
            <li><span>Cart</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

@if($cartCount->count() > 0)
<!-- Cart Start -->
<section class="cart-page">
    <div class="container">
        <div class="table-responsive">
            <table class="table cart-page__table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Sub Total</th>
                        <th>Remove</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cartCount as $item)
                    @php
                        $product = App\Models\Product::where('id' ,$item->id)->first();
                    @endphp
                    <tr>
                        <td>
                            <div class="cart-page__table__meta">
                                <div class="cart-page__table__meta-img">
                                    <img src="{{ asset('assets/images/products/'.($item->options->has('image') ? $item->options->image : '')) }}" alt="{{ $item->name }}">
                                </div>
                                <h3 class="cart-page__table__meta-title"><a href="{{ route('gadget.details',$product->slug) }}">{{ $item->name }}</a>
                                </h3>
                            </div>
                        </td>
                        <td>৳{{ $item->price }}</td>
                        <td>
                            <div class="product-details__quantity">
                                <div class="quantity-box">
                                    <button type="button" class="sub" data-id="{{ $item->rowId }}" ><i class="fa fa-minus"></i></button>
                                    <input type="text" value="{{ $item->qty }}">
                                    <button type="button" class="add" data-id="{{ $item->rowId }}" ><i class="fa fa-plus"></i></button>
                                </div>
                            </div>
                        </td>
                        <td>৳{{ $item->qty * $item->price }}</td>
                        <td>
                            <a href="#0" class="" onclick="removeCart('{{ $item->rowId }}')" class="table cart-page__table__remove">x</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="cart-page__coupone">
                <form action="#" class="cart-page__coupone__form">
                    <label for="coupon">Coupon:</label>
                    <input type="text" placeholder="Enter Coupon Code" id="coupon" class="cart-cupon__input">
                    <button type="submit" class="ienet-btn"><span>Apply Code</span></button>
                </form>
                {{-- <a href="cart.html" class="ienet-btn update"><span>Update Cart</span></a> --}}
            </div>
        </div>
        <div class="cart-page__cart-total">
            <h3 class="cart-page__cart-total__title">Subtotal</h3>
            <ul class="cart-page__cart-total__list list-unstyled">
                <li><span>Subtotal</span><span class="cart-page__cart-total__list__amount">৳{{ Cart::subtotal() }}</span></li>
                <li><span>Discount</span><span class="cart-page__cart-total__list__amount">৳0</span></li>

                <li><span>Total</span><span class="cart-page__cart-total__list__amount">৳{{ Cart::subtotal() }}</span></li>
            </ul>
            <div class="cart-page__cart-total__buttons">
                @if (Auth::check())
                    <a href="{{ route('shop.checkout') }}" class="ienet-btn">
                        <span>Checkout</span>
                    </a>
                @else
                    <a href="{{ route('user.login') }}" class="ienet-btn">
                        <span>Checkout</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
<!-- Cart End -->
@else

            <!-- Empty Cart Section -->
            <div class="text-center py-5">
                <img src="{{ asset('assets/images/emptycart.png') }}" 
                     alt="Empty Cart" 
                     style="max-width:300px; margin-bottom:20px;">

                <h3>Your Cart is Empty</h3>
                <p>Looks like you haven't added anything yet.</p>

                <a href="{{ url('/products') }}" class="ienet-btn mt-3">
                    <span>Go Back To Shopping</span>
                </a>
            </div>

        @endif

@endsection

@section('scripts')
<script>
  $.ajaxSetup({ 
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});


$('.add').click(function(){
    var qtyElement = $(this).siblings('input'); 
    var qtyValue = parseInt(qtyElement.val()) || 1; 

    if (qtyValue < 10) {
        qtyValue += 1; 
 
        var rowId = $(this).data('id');
        updateCart(rowId, qtyValue);
    }
});

$('.sub').click(function(){
    var qtyElement = $(this).siblings('input'); 
    var qtyValue = parseInt(qtyElement.val()) || 1;

    if (qtyValue > 1) { 
        qtyValue -= 1; 
  
        var rowId = $(this).data('id');
        updateCart(rowId, qtyValue);
    } 
});



$('.quantity-box input').on('input', function(){
    var qtyElement = $(this);
    var qtyValue = parseInt(qtyElement.val()) || 1;

    if (qtyValue < 1) qtyValue = 1;
    if (qtyValue > 10) qtyValue = 10;
    
    qtyElement.val(qtyValue); 

    clearTimeout(qtyElement.data('timer')); 
    let timer = setTimeout(() => {
        updateCart(qtyElement.siblings('.add, .sub').data('id'), qtyValue);
    }, 500); 

    qtyElement.data('timer', timer);
});

// AJAX Function to Update Cart
function updateCart(rowId, qty) {
    $.ajax({
        url: '{{ route('shop.updatecart') }}',
        type: 'POST',
        data: {
            rowId: rowId,
            qty: qty
        },
        dataType: 'json',
        success: function (response) {
            window.location.reload();
        },
        error: function (error) {
            console.log("Error updating cart:", error);
        }
    });
}


    function removeCart(rowId){
        $.ajax({
            url : '{{ route('shop.deletecart') }}',
            type : 'post',
            data:{
                rowId : rowId
            },
            dataType : 'json',
            success: function (response) {
                window.location.reload();
            }
        });
    }
    

</script>
@endsection