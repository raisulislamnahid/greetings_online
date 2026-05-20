@section('style')

<!-- Existing styles -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<style>
        .text-danger {
    font-size: 14px;
    margin-top: 5px;
    display: block;
}
.is-invalid {
    border: 1px solid red !important;
}

    .text-danger {
        font-size: 14px;
        margin-top: 5px;
        display: block;
    }
    .is-invalid {
        border: 1px solid red !important;
    }
    
    /* Select2 Custom Styling */
    .select2-container--default .select2-selection--single {
        height: 50px;
        border: 1px solid #e0e0e0;
        border-radius: 5px;
        padding: 8px 12px;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 32px;
        font-size: 14px;
        color: #333;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 48px;
        right: 10px;
    }
    
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #79A832;
    }
    
    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #e0e0e0;
        border-radius: 4px;
        padding: 8px;
    }
    
    .select2-dropdown {
        border: 1px solid #e0e0e0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #79A832;
        box-shadow: 0 0 5px rgba(213,20,105,0.3);
    }
    
    /* Error styling for Select2 */
    .select2-container--default.is-invalid .select2-selection--single {
        border-color: #dc3545 !important;
    }
    
    .select2-container--default.is-invalid.select2-container--focus .select2-selection--single {
        box-shadow: 0 0 5px rgba(220,53,69,0.3);
    }
</style>

@endsection
@extends('layouts.web.master')
@section('title','Check Out')
@section('metatag')

@endsection
@section('content')

<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Checkout</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Checkout</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->
<!-- Checkout Start -->
<section class="checkout-page">
    <div class="container">
{{-- Validation Errors --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul style="margin:0;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Custom Error --}}
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

{{-- Success Message --}}
@if(session('notif'))
    <div class="alert alert-success">
        {{ session('notif') }}
    </div>
@endif
        <form class="checkout-page__form" id="orderForm" action="{{ route('shop.confirmOrder') }}" method="post" >@csrf

            <div class="row">
            <div class="col-xl-6 col-lg-6">
                <div class="checkout-page__billing-address">
                    <h2 class="checkout-page__billing-address__title">Personal Information</h2>
                        <div class="row bs-gutter-x-30">
                            @if (Auth::check())
                            <div class="col-xl-12">
                                <div class="checkout-page__input-box">
                                    <label for="first_name">Full Name *</label>
                                    <input type="text" name="name" id="name" value="{{ Auth::user()->name }}" placeholder="Full Name *" required="">
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="checkout-page__input-box">
                                    <label for="email">Email</label>
                                    <input type="text" id="email" style="text-transform: lowercase!important;" name="email" value="{{ Auth::user()->email }}" placeholder="Email">
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="checkout-page__input-box">
                                    <label for="phone">Phone</label>
                                    <input type="text" id="phone" name="phone" value="{{ Auth::user()->phone }}" placeholder="Phone">
                                </div>
                            </div>
                            @else
                          
                            <div class="col-xl-12">
                                <div class="checkout-page__input-box">
                                    <label for="name">Full Name *</label>
                                    <input type="text" name="name" id="name" placeholder="Your full name" value="{{ $user->name ?? '' }}"  required="">
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="checkout-page__input-box">
                                    <label for="email">Email *</label>
                                    <input type="text" name="email" style="text-transform: lowercase!important;" id="email" placeholder="Email address" value="{{ $user->email ?? '' }}" required="">
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="checkout-page__input-box">
                                    <label for="email">Phone *</label>
                                    <input type="text" name="phone" id="phone" placeholder="Phone address" value="{{ Session::get('phone') }}" required="">
                                </div>
                            </div>


                            @endif
                            <h2 class="checkout-page__billing-address__title">Delivery Information</h2>
                            
                             <div class="col-xl-6">
    <div class="checkout-page__input-box">
        <label for="district">Select District *</label>
        <select class="form-control" name="district" id="district" style="width: 100%;">
            <option value=""></option>
            @foreach ($districts as $district)
                @if (!empty($user->district))
                    <option value="{{ $district->id }}" {{ $district->id == $user->district ? 'selected' : '' }}>
                        {{ $district->name }}
                    </option>
                @else
                    <option value="{{ $district->id }}">
                        {{ $district->name }}
                    </option>    
                @endif
            @endforeach 
        </select>
    </div>
</div>

<div class="col-xl-6">
    <div class="checkout-page__input-box">
        <label for="upazila">Select Thana/Upazila *</label>
        <select class="form-control" name="upazila" id="upazila" style="width: 100%;">
            <option value=""></option>
            @if (!empty($user->upazila) && !empty($upazilas))
                @foreach ($upazilas as $upazila)
                    <option value="{{ $upazila->id }}" {{ $upazila->id == $user->upazila ? 'selected' : '' }}>
                        {{ $upazila->name }}
                    </option>
                @endforeach 
            @endif
        </select>
    </div>
</div>
                            <div class="col-xl-12">
                                <div class="checkout-page__input-box">
                                    <label for="address">Address  *</label>
                                    <input type="text" id="address" name="address"  placeholder="Write address here" value="{{ $user->address ?? '' }}" required="">
                                </div>
                            </div>
                        </div>
                    
                </div>
            </div>           
            <div class="col-xl-6 col-lg-6">
                <h2 class="checkout-page__your-order__title">Your order</h2>
                <table class="checkout-page__order-table">
                    <thead class="order_table_head">
                        <tr>
                            <th>Product</th>
                            <th class="right">Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cartCount as $item)
                        <tr>
                            <td class="pro__title">{{ $item->name }}</td>
                            <td class="pro__price">৳{{ $item->qty * $item->price }}</td>
                        </tr>
                        @endforeach
                        <tr>

                            <td class="pro__title">sub total</td>
                            <td class="pro__price">৳{{ Cart::subtotal() }}</td>
                        </tr>
                        <tr>
                            <td class="pro__title">Discount</td>
                            <td class="pro__price">৳0</td>
                        </tr>                        
                        <tr>
                            <td class="pro__title">Shipping</td>
                            <td class="pro__price">৳60</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td class="pro__title">Total</td>
                            <td class="pro__price">৳{{ $total + 60 }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="col-xl-6 col-lg-6">
                         <!-- Payment Method Section -->
                <h2 class="checkout-page__billing-address__title">Payment Method</h2>
                <div class="row bs-gutter-x-30">
                    <div class="col-xl-12">
                        <div class="checkout-page__input-box">
                            <label>Select Payment Method *</label>
                            <div class="payment-methods" >
                                <div class="payment-method" style="height: 40px;">
                                    <input type="radio" id="bKash" name="payment_method" value="bkash" required>
                                    <label for="bKash" class="payment-label" style="height: 40px;">
                                        <img src="{{ asset('assets/images/Bkash-Logo.png') }}" alt="bKash" class="payment-logo">
                                                <span class="payment-name">bKash</span>
                                    </label>
                                </div>
                                <div class="payment-method" style="height: 40px;">
                                    <input type="radio" id="nagad" name="payment_method" value="nagad" required>
                                    <label for="nagad" class="payment-label" style="height: 40px;">
                                        <img src="{{ asset('assets/images/Nagad-Logo.wine.png') }}" alt="Nagad" class="payment-logo">
                                        <span class="payment-name">Nagad</span>
                                    </label>
                                </div>
                                <div class="payment-method" >
                                    <input type="radio" id="cod" name="payment_method" value="cod" required>
                                    <label for="cod" class="payment-label" style="height: 40px;">
                                        <img src="{{ asset('assets/images/cod.png') }}" alt="cod" class="payment-logo">
                                        <span class="payment-name">Cash on Delivery</span>
                                    </label>
                                </div>
                                {{-- <div class="payment-method">
                                    <input type="radio" id="sslcommerz" name="payment_method" value="sslcommerz" required>
                                    <label for="sslcommerz" class="payment-label">
                                        <img src="{{ asset('assets/images/ssllogo.png') }}" alt="SSLCommerz" class="payment-logo">
                                        <span class="payment-name">SSLCommerz</span>
                                    </label>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6">
            <!-- Delivery Method Section -->
            <h2 class="checkout-page__billing-address__title">Delivery Method</h2>
            <div class="row bs-gutter-x-30">
                <div class="col-xl-12">
                    <div class="checkout-page__input-box">
                        <label>Select Delivery Method *</label>
                        <div class="delivery-method-options" style="display: flex; flex-wrap: wrap; gap: 15px;">
                            <div class="delivery-method">
                                <input type="radio" name="delivery_charge" id="in_dhk" checked value="1">
                                <label for="standard" class="delivery-label">
                                    <span class="delivery-method-label">Home Delivery (60৳)</span>
                                </label>
                            </div>
                            <div class="delivery-method">
                                {{-- <input type="hidden" name="payment_method" id="delivery" value="1" checked  > --}}
                                {{-- <label for="delivery" class="delivery-label">
                                    <span class="delivery-method-label">Cash on Delivery</span>
                                </label> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>

        <div class="checkout-page__your-order">
            <div class="checkout-page__payment" style="min-height: 90px;">
                <div class="row">
                    <div class="col-lg-7">
                        <div class="terms-conditions">
                            <input type="checkbox" id="terms" >
                            <label for="terms" class="terms-label">
                                I have read and agree to the <a href="#" class="terms-link">Terms and Conditions</a>, <a href="#" class="terms-link">Privacy Policy</a>, and <a href="#" class="terms-link">Refund and Return Policy</a>.
                            </label>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="" style="float: right;">
                            <input type="submit" value="Place Order" class="ienet-btn">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </div>

</section>
<!-- Checkout End -->

@endsection


@section('scripts')
<!-- Remove Bootstrap Selectpicker JS and add Select2 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js') }}"></script>

<script>
$(document).ready(function(){
    // Initialize Select2 for district dropdown
    $('#district').select2({
        placeholder: 'Select your District',
        allowClear: true,
        width: '100%',
        language: {
            noResults: function() {
                return "No districts found";
            },
            searching: function() {
                return "Searching...";
            }
        }
    });
    
    // Initialize Select2 for upazila dropdown (initially disabled)
    $('#upazila').select2({
        placeholder: 'Select your Thana/Upazila',
        allowClear: true,
        width: '100%',
        disabled: true,
        language: {
            noResults: function() {
                return "No upazilas found";
            },
            searching: function() {
                return "Searching...";
            }
        }
    });
    
    // Handle district change
    $(document).on('change', '#district', function() {
        let district_id = $(this).val();
        let $upazila = $('#upazila');
        
        // Reset and disable upazila dropdown
        $upazila.empty().append('<option value=""></option>').val(null).trigger('change');
        $upazila.prop('disabled', true);
        
        if (district_id) {
            // Show loading indicator
            $upazila.select2('destroy').select2({
                placeholder: 'Loading upazilas...',
                width: '100%',
                disabled: true,
                language: {
                    noResults: function() {
                        return "Loading...";
                    }
                }
            });
            
            // Fetch upazilas via AJAX
            $.ajax({
                method: 'get',
                url: "{{ url('api/upazilas/') }}/" + district_id,
                dataType: "json",
                beforeSend: function() {
                    // You can add a loading spinner here if needed
                },
                success: function(res) {
                    if (res.status == 'success') {
                        let options = '<option value=""></option>';
                        let all_upazilas = res.upazilas;
                        
                        if (all_upazilas.length > 0) {
                            $.each(all_upazilas, function(index, value) {
                                options += "<option value='" + value.id + "'>" + value.name + "</option>";
                            });
                            
                            // Reinitialize Select2 with options
                            $upazila.empty().append(options);
                            $upazila.prop('disabled', false);
                            $upazila.select2('destroy').select2({
                                placeholder: 'Select your Thana/Upazila',
                                allowClear: true,
                                width: '100%',
                                language: {
                                    noResults: function() {
                                        return "No upazilas found";
                                    }
                                }
                            });
                            
                            // If user has a selected upazila, set it
                            @if (!empty($user->upazila))
                                $upazila.val({{ $user->upazila ?? 'null' }}).trigger('change');
                            @endif
                        } else {
                            options = '<option value=""></option>';
                            $upazila.empty().append(options);
                            $upazila.select2('destroy').select2({
                                placeholder: 'No upazilas available',
                                width: '100%',
                                disabled: true,
                                language: {
                                    noResults: function() {
                                        return "No upazilas found for this district";
                                    }
                                }
                            });
                            
                            // Show a message
                            toastr?.warning('No upazilas found for this district', 'Info') || alert('No upazilas found for this district');
                        }
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching upazilas:", error);
                    
                    // Show error message
                    $upazila.select2('destroy').select2({
                        placeholder: 'Error loading upazilas',
                        width: '100%',
                        disabled: true
                    });
                    
                    toastr?.error('Failed to load upazilas', 'Error') || alert('Failed to load upazilas');
                }
            });
        }
    });
    
    // Trigger change if district is pre-selected
    @if (!empty($user->district))
        $('#district').val({{ $user->district }}).trigger('change');
    @endif
    
    // Form validation with Select2
    if ($("#orderForm").length) {
        $("#orderForm").validate({
            ignore: [], // Important for Select2
            rules: {
                name: {
                    required: true,
                    minlength: 3
                },
                email: {
                    required: true,
                    email: true
                },
                phone: {
                    required: true,
                    digits: true,
                    minlength: 10,
                    maxlength: 15
                },
                district: {
                    required: true
                },
                upazila: {
                    required: true
                },
                address: {
                    required: true,
                    minlength: 5
                },
                payment_method: {
                    required: true
                },
                delivery_charge: {
                    required: true
                }
            },
            messages: {
                name: {
                    required: "Please enter your full name",
                    minlength: "Name must be at least 3 characters"
                },
                email: {
                    required: "Please enter your email",
                    email: "Please enter a valid email address"
                },
                phone: {
                    required: "Please enter your phone number",
                    digits: "Only numbers are allowed",
                    minlength: "Phone number is too short",
                    maxlength: "Phone number is too long"
                },
                district: {
                    required: "Please select your district"
                },
                upazila: {
                    required: "Please select your upazila/thana"
                },
                address: {
                    required: "Please enter your address",
                    minlength: "Address must be at least 5 characters"
                },
                payment_method: {
                    required: "Please select a payment method"
                },
                delivery_charge: {
                    required: "Please select delivery method"
                }
            },
            errorElement: 'span',
            errorClass: 'text-danger',
            errorPlacement: function(error, element) {
                if (element.attr("type") === "radio") {
                    error.appendTo(element.closest('.checkout-page__input-box'));
                } 
                else if (element.hasClass("select2-hidden-accessible")) {
                    error.insertAfter(element.next('.select2-container'));
                }
                else {
                    error.insertAfter(element);
                }
            },
            highlight: function(element) {
                $(element).addClass('is-invalid');
                
                // Handle Select2 highlighting
                if ($(element).hasClass("select2-hidden-accessible")) {
                    $(element).next('.select2-container').find('.select2-selection--single').addClass('is-invalid');
                }
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');
                
                // Handle Select2 unhighlighting
                if ($(element).hasClass("select2-hidden-accessible")) {
                    $(element).next('.select2-container').find('.select2-selection--single').removeClass('is-invalid');
                }
            },
            submitHandler: function(form) {
                // Check terms
                if (!$("#terms").is(":checked")) {
                    alert("You must agree to the Terms and Conditions.");
                    return false;
                }
                form.submit();
            }
        });
    }
});
</script>
@endsection