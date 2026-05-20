@section('style')
<style>        /* OTP Confirmation Page Styles */
    .otp-confirmation-page {
        padding: 100px 0;
        background-color: #f5f5f5;
    }

    .otp-confirmation-page__wrap {
        background: #fff;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        max-width: 500px;
        margin: 0 auto;
        text-align: center;
    }

    .otp-confirmation-page__wrap__title {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 20px;
        color: #333;
    }

    .otp-confirmation-page__form {
        margin-top: 20px;
    }

    .otp-confirmation-page__form-input-box {
        margin-bottom: 20px;
        text-align: left;
    }

    .otp-confirmation-page__form-input-box label {
        font-size: 14px;
        font-weight: 500;
        color: #555;
        margin-bottom: 5px;
        display: block;
    }

    .otp-confirmation-page__form-input-box input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 16px;
        outline: none;
    }

    .otp-confirmation-page__form-input-box input:focus {
        border-color: #007bff;
    }

    .otp-confirmation-page__form-btn-box {
        margin-top: 30px;
    }

    .otp-confirmation-page__form-btn-box button {
        width: 100%;
        padding: 12px;
        background-color: #007bff;
        color: #fff;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .otp-confirmation-page__form-btn-box button:hover {
        background-color: #0056b3;
    }

    .otp-confirmation-page__form-resend {
        margin-top: 20px;
        font-size: 14px;
        color: #555;
    }

    .otp-confirmation-page__form-resend a {
        color: #007bff;
        text-decoration: none;
    }

    .otp-confirmation-page__form-resend a:hover {
        text-decoration: underline;
    }
</style>
<!-- Toastify CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

<!-- Toastify JS -->
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
@endsection

@extends('layouts.web.master')
@section('title', 'Please verify your phone')
@section('content')
{{-- <section class="contact-main-area fix section-padding">
    <div class="container">
        <div class="contact-main-wrapper">
            <div class="row justify-content-center g-4">
                <div class="col-lg-6 mt-5 mt-lg-0">
                    <div class="contact-form-items" style="background-color: var(--bg3);">
                        <!-- Contact Title Section -->
                        <div class="contact-title">
                            <h3 class="wow fadeInUp" data-wow-delay=".3s">Verify Phone Number</h3>
                            <p class="login-box-msg">
                                A text message with a 6-digit verification code was just sent to 
                                <i>{{ session('phone') }}</i>.
                            </p>
                        </div>

                        <!-- Error Message Display -->
                        @if (session('error'))
                            <div class="alert alert-danger wow fadeInUp" data-wow-delay=".4s">
                                {{ session('error') }}
                            </div>
                        @endif

                        <!-- OTP Verification Form -->
                        <form action="{{ route('user.verifycode') }}" id="contact-form" method="POST" autocomplete="off" novalidate>
                            @csrf
                            <div class="row g-4">
                                <p id="timer" class="mb-2" style="text-align: right;"><span id="countdown">60</span> seconds</p>
                                <!-- OTP Input Field -->
                                <div class="col-lg-12 wow fadeInUp" data-wow-delay=".5s">
                                    <div class="form-clt">
                                        <input type="text" name="code" id="code" placeholder="Please enter code *" required>
                                    </div>
                                </div>
                                {{ $otp }}
                                <!-- Submit Button -->
                                <div class="col-lg-6 wow fadeInUp" data-wow-delay=".8s">
                                    <button type="submit" id="verify-otp" class="theme-btn" disabled>
                                        <span><i class="fal fa-lock"></i> Verify</span>
                                    </button>
                                </div>

                                <!-- Resend OTP Section -->
                                <div class="col-lg-6 wow fadeInUp" data-wow-delay="1s">
                                    <div class="resend-otp-section text-center">
                                        <a href="#" id="resend-otp" class="theme-btn" disabled>
                                            <span><i class="fal fa-redo"></i> Resend OTP</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> --}}
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Log In</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="index.html">Home</a></li>
            <li><span>Login</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->
<section class="otp-confirmation-page">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="otp-confirmation-page__wrap">
                    <h3 class="otp-confirmation-page__wrap__title">OTP Confirmation</h3>
                    <p class="login-box-msg">
                        A text message with a 6-digit verification code was just sent to 
                        <i>{{ session('phone') }}</i>.
                    </p>
                    @if (session('error'))
                        <div class="alert alert-danger wow fadeInUp" data-wow-delay=".4s">
                            {{ session('error') }}
                        </div>
                    @endif
                    <form class="otp-confirmation-page__form"  action="{{ route('user.verifycode') }}" id="contact-form" method="POST" autocomplete="off" >@csrf
                        <p id="timer" class="mb-2" style="text-align: right;"><span id="countdown">60</span> seconds</p>
                        <div class="otp-confirmation-page__form-input-box">
                            <label for="otp">Enter OTP</label>
                            <input type="text" name="code" id="code" placeholder="Please enter code *" required>
                        </div>

                        <button type="submit" class="ienet-btn">
                            <span>Confirm OTP</span>
                        </button>
                        <div class="otp-confirmation-page__form-resend" id="resend-otp">
                            Didn't receive the OTP? <a href="#">Resend OTP</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection



@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const resendButton = document.getElementById('resend-otp');
        const timerDisplay = document.getElementById('countdown');
        const storageKey = 'otpTimerEndTime'; // Key for localStorage

        // Function to calculate remaining time
        const getRemainingTime = () => {
            const storedTime = localStorage.getItem(storageKey);
            if (storedTime) {
                const endTime = parseInt(storedTime, 10);
                const now = Math.floor(Date.now() / 1000); // Current time in seconds
                return Math.max(0, endTime - now); // Remaining time in seconds
            }
            return 60; 
        };

        // Function to update the timer
        const updateTimer = () => {
            const remainingTime = getRemainingTime();
            if (remainingTime > 0) {
                timerDisplay.textContent = remainingTime;
                resendButton.disabled = true; // Disable the button while the timer is running
                resendButton.classList.remove('active'); // Remove active class
                localStorage.setItem(storageKey, Math.floor(Date.now() / 1000) + remainingTime); // Update end time
            } else {
                clearInterval(interval);
                timerDisplay.textContent = '0';
                resendButton.disabled = false; // Enable the button when the timer ends
                resendButton.classList.add('active'); // Add active class
                localStorage.removeItem(storageKey); // Clear storage when timer ends
            }
        };

        let interval = setInterval(updateTimer, 1000);
        updateTimer(); // Initial call to set the timer

        resendButton.addEventListener('click', function (event) {
            event.preventDefault(); // Prevent default link behavior
            if (resendButton.disabled) return;

            // Simulate OTP resend logic
            fetch("{{ route('user.sendotp') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success toast
                    Toastify({
                        text: "OTP has been resent!",
                        duration: 3000,
                        close: true,
                        gravity: "top", // `top` or `bottom`
                        position: "right", // `left`, `center`, or `right`
                        backgroundColor: "#28a745", // Green color for success
                    }).showToast();
                    window.location.reload();

                } else {
                    // Show error toast
                    Toastify({
                        text: "Failed to resend OTP. Please try again.",
                        duration: 3000,
                        close: true,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "#dc3545", // Red color for error
                    }).showToast();
                    window.location.reload();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                // Show error toast
                Toastify({
                    text: "OTP has been resent!",
                        duration: 3000,
                        close: true,
                        gravity: "top", // `top` or `bottom`
                        position: "right", // `left`, `center`, or `right`
                        backgroundColor: "#28a745", // Green color for success
                }).showToast();
                window.location.reload();
            });
        });
    });

    // OTP Input Validation
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('contact-form');
        const otpInput = document.getElementById('code');
        const verifyButton = document.getElementById('verify-otp');

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            const otp = otpInput.value.trim();

            if (!otp || otp.length !== 6 || isNaN(otp)) {
                // Show error toast for invalid OTP
                Toastify({
                    text: "Please enter a valid 6-digit OTP code.",
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "#dc3545", // Red color for error
                }).showToast();
                otpInput.focus();
                return;
            }

            // Submit the form
            form.submit();
        });

        otpInput.addEventListener('input', function () {
            const otp = otpInput.value.trim();
            verifyButton.disabled = !(otp.length === 6 && !isNaN(otp));
        });
    });
</script>
@endsection
