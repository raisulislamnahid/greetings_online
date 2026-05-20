@extends('layouts.web.master')
@section('title' , 'Settings')
@section('content')

<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Dhaka Fiber Net Limited | DFN Care</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/customer/dashboard') }}">Dashboard</a></li>
            <li><span>Settings</span></li>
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
                    <div class="user-settings-container p-4">
                        <!-- Tab Navigation -->
                        <ul class="nav nav-tabs mb-4" id="settingsTabs" role="tablist">
                            {{-- <li class="nav-item" role="presentation">
                                <button class="nav-link " id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab">Profile</button>
                            </li> --}}
                            {{-- <li class="nav-item" role="presentation">
                                <button class="nav-link" id="account-tab" data-bs-toggle="tab" data-bs-target="#account" type="button" role="tab">Account</button>
                            </li> --}}
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab">Security</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="notifications-tab" data-bs-toggle="tab" data-bs-target="#notifications" type="button" role="tab">Notifications</button>
                            </li>
                        </ul>

                        <!-- Tab Content -->
                        <div class="tab-content" id="settingsTabsContent">
                            <!-- Profile Tab -->
                            <div class="tab-pane fade " id="profile" role="tabpanel">
                                <form id="profileForm" method="POST" action="#" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-4 mb-4 text-center">
                                            <div class="avatar-upload">
                                                <div class="avatar-preview" style="background-image: url('{{ Auth::user()->avatar ? asset('storage/'.Auth::user()->avatar) : asset('assets/images/default-avatar.jpg') }}');"></div>
                                                <input type="file" id="avatar" name="avatar" accept="image/*" class="d-none">
                                                <button type="button" class="btn btn-sm btn-primary mt-2" onclick="document.getElementById('avatar').click()">
                                                    <i class="fas fa-camera me-1"></i> Change Photo
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">First Name</label>
                                                    <input type="text" class="form-control" name="first_name" value="{{ Auth::user()->first_name }}">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Last Name</label>
                                                    <input type="text" class="form-control" name="last_name" value="{{ Auth::user()->last_name }}">
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" class="form-control" value="{{ Auth::user()->email }}" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Bio</label>
                                                <textarea class="form-control" name="bio" rows="3">{{ Auth::user()->bio }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">Update Profile</button>
                                    </div>
                                </form>
                            </div>

                            <!-- Account Tab -->
                            <div class="tab-pane fade" id="account" role="tabpanel">
                                <form id="accountForm" method="POST" action="#">
                                    @csrf
                                    <div class="mb-4">
                                        <h5 class="mb-3">Language & Region</h5>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Language</label>
                                                <select class="form-select" name="language">
                                                    <option value="en" {{ Auth::user()->language == 'en' ? 'selected' : '' }}>English</option>
                                                    <option value="es" {{ Auth::user()->language == 'es' ? 'selected' : '' }}>Spanish</option>
                                                    <option value="fr" {{ Auth::user()->language == 'fr' ? 'selected' : '' }}>French</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Timezone</label>
                                                <select class="form-select" name="timezone">
                                                    <option value="UTC-5" {{ Auth::user()->timezone == 'UTC-5' ? 'selected' : '' }}>(UTC-05:00) Eastern Time</option>
                                                    <option value="UTC-6" {{ Auth::user()->timezone == 'UTC-6' ? 'selected' : '' }}>(UTC-06:00) Central Time</option>
                                                    <option value="UTC-7" {{ Auth::user()->timezone == 'UTC-7' ? 'selected' : '' }}>(UTC-07:00) Mountain Time</option>
                                                    <option value="UTC-8" {{ Auth::user()->timezone == 'UTC-8' ? 'selected' : '' }}>(UTC-08:00) Pacific Time</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-4 pt-3 border-top">
                                        <h5 class="mb-3">Account Management</h5>
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="newsletter" name="newsletter" {{ Auth::user()->newsletter ? 'checked' : '' }}>
                                            <label class="form-check-label" for="newsletter">Subscribe to newsletter</label>
                                        </div>
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="marketing_emails" name="marketing_emails" {{ Auth::user()->marketing_emails ? 'checked' : '' }}>
                                            <label class="form-check-label" for="marketing_emails">Receive marketing emails</label>
                                        </div>
                                    </div>

                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">Save Changes</button>
                                    </div>
                                </form>
                            </div>

                            <!-- Security Tab -->
                            <div class="tab-pane fade show active" id="security" role="tabpanel">
                                <form id="passwordForm" method="POST" action="#">
                                    @csrf
                                    <div class="mb-4">
                                        <h5 class="mb-3">Change Password</h5>
                                        <div class="mb-3">
                                            <label class="form-label">Current Password</label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" name="current_password" required>
                                                <span class="input-group-text toggle-password" data-target="current_password">
                                                    <i class="fa fa-eye-slash"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">New Password</label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" name="new_password" id="new_password" required>
                                                <span class="input-group-text toggle-password" data-target="new_password">
                                                    <i class="fa fa-eye-slash"></i>
                                                </span>
                                            </div>
                                            <small class="text-muted">Minimum 8 characters with at least one uppercase, one lowercase, one number and one special character</small>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Confirm New Password</label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" name="new_password_confirmation" required>
                                                <span class="input-group-text toggle-password" data-target="new_password_confirmation">
                                                    <i class="fa fa-eye-slash"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <button type="submit" class="btn btn-primary">Update Password</button>
                                        </div>
                                    </div>
                                </form>

                                <div class="pt-4 mt-4 border-top">
                                    <h5 class="mb-3">Two-Factor Authentication</h5>
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div>
                                            <p class="mb-1">Status: 
                                                <span class="{{ Auth::user()->two_factor_enabled ? 'text-success' : 'text-danger' }}">
                                                    {{ Auth::user()->two_factor_enabled ? 'Enabled' : 'Disabled' }}
                                                </span>
                                            </p>
                                            <p class="text-muted small">Add an extra layer of security to your account</p>
                                        </div>
                                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#twoFactorModal">
                                            {{ Auth::user()->two_factor_enabled ? 'Manage' : 'Enable' }}
                                        </button>
                                    </div>
                                </div>

                                <div class="pt-4 mt-4 border-top">
                                    <h5 class="mb-3">Sessions</h5>
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Device</th>
                                                    <th>IP Address</th>
                                                    <th>Last Active</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                {{-- @foreach($sessions as $session)
                                                <tr>
                                                    <td>{{ $session->device }}</td>
                                                    <td>{{ $session->ip_address }}</td>
                                                    <td>{{ $session->last_activity->diffForHumans() }}</td>
                                                    <td>
                                                        @if($session->is_current)
                                                            <span class="badge bg-success">Current</span>
                                                        @else
                                                            <button class="btn btn-sm btn-outline-danger">Logout</button>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach --}}
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Notifications Tab -->
                            <div class="tab-pane fade" id="notifications" role="tabpanel">
                                <form id="notificationsForm" method="POST" action="#">
                                    @csrf
                                    <div class="mb-4">
                                        <h5 class="mb-3">Notification Preferences</h5>
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="email_notifications" name="email_notifications" {{ Auth::user()->email_notifications ? 'checked' : '' }}>
                                            <label class="form-check-label" for="email_notifications">Email Notifications</label>
                                        </div>
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="push_notifications" name="push_notifications" {{ Auth::user()->push_notifications ? 'checked' : '' }}>
                                            <label class="form-check-label" for="push_notifications">Push Notifications</label>
                                        </div>
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="sms_notifications" name="sms_notifications" {{ Auth::user()->sms_notifications ? 'checked' : '' }}>
                                            <label class="form-check-label" for="sms_notifications">SMS Notifications</label>
                                        </div>
                                    </div>

                                    <div class="mb-4 pt-3 border-top">
                                        <h5 class="mb-3">Notification Types</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="checkbox" id="product_updates" name="notification_types[]" value="product_updates" {{ in_array('product_updates', Auth::user()->notification_types ?? []) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="product_updates">Product Updates</label>
                                                </div>
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="checkbox" id="security_alerts" name="notification_types[]" value="security_alerts" {{ in_array('security_alerts', Auth::user()->notification_types ?? []) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="security_alerts">Security Alerts</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="checkbox" id="promotions" name="notification_types[]" value="promotions" {{ in_array('promotions', Auth::user()->notification_types ?? []) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="promotions">Promotions</label>
                                                </div>
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="checkbox" id="news" name="notification_types[]" value="news" {{ in_array('news', Auth::user()->notification_types ?? []) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="news">News & Updates</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">Save Preferences</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Two Factor Modal -->
<div class="modal fade" id="twoFactorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Two-Factor Authentication</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if(Auth::user()->two_factor_enabled)
                    <p>Two-factor authentication is currently enabled for your account.</p>
                    <form method="POST" action="#">
                        @csrf
                        <button type="submit" class="btn btn-danger">Disable 2FA</button>
                    </form>
                @else
                    <p>Scan this QR code with your authenticator app:</p>
                    <div class="text-center mb-3">
                        {{-- {!! Auth::user()->twoFactorQrCodeSvg() !!} --}}
                    </div>
                    <p>Or enter this secret key manually:</p>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" value="{{ Auth::user()->two_factor_secret }}" readonly>
                        <button class="btn btn-outline-secondary" onclick="copyToClipboard(this)">Copy</button>
                    </div>
                    <form method="POST" action="#">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Enter verification code</label>
                            <input type="text" class="form-control" name="code" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Enable 2FA</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js') }}"></script>
<script src="{{ asset('assets/js/form-validation.js') }}"></script>

<script>
$(document).ready(function() {
    // Password toggle functionality
    $('.toggle-password').click(function() {
        const target = $(this).data('target');
        const input = $(`input[name="${target}"]`);
        const icon = $(this).find('i');
        
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        } else {
            input.attr('type', 'password');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        }
    });

    // Avatar preview
    $('#avatar').change(function() {
        const reader = new FileReader();
        reader.onload = function(e) {
            $('.avatar-preview').css('background-image', 'url(' + e.target.result + ')');
        }
        reader.readAsDataURL(this.files[0]);
    });

    // Copy to clipboard
    function copyToClipboard(button) {
        const input = $(button).siblings('input');
        input.select();
        document.execCommand('copy');
        $(button).text('Copied!');
        setTimeout(() => $(button).text('Copy'), 2000);
    }

    // Form validations
    $("#profileForm").validate({
        rules: {
            first_name: "required",
            last_name: "required",
            bio: {
                maxlength: 255
            }
        }
    });

    $("#passwordForms").validate({
        rules: {
            current_password: {
                required: true,
                minlength: 8
            },
            new_password: {
                required: true,
                minlength: 8,
                strongPassword: true
            },
            new_password_confirmation: {
                required: true,
                equalTo: "#new_password"
            }
        },
        messages: {
            new_password_confirmation: {
                equalTo: "Passwords do not match"
            }
        }
    });

    $.validator.addMethod("strongPassword", function(value, element) {
        return this.optional(element) || 
            /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/.test(value);
    }, "Password must contain at least one uppercase, one lowercase, one number and one special character");
});
</script>

<style>
.user-settings-container {
    background: #fff;
    border-radius: 5px;
}

.nav-tabs {
    border-bottom: 2px solid #dee2e6;
}

.nav-tabs .nav-link {
    color: #495057;
    font-weight: 500;
    border: none;
    padding: 0.75rem 1.5rem;
    position: relative;
}

.nav-tabs .nav-link.active {
    color: #7AA832;
    background: transparent;
    border-bottom: 3px solid #7AA832;
}

.avatar-upload {
    position: relative;
}

.avatar-preview {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    background-size: cover;
    background-position: center;
    margin: 0 auto;
    border: 3px solid #f8f9fa;
}

.toggle-password {
    cursor: pointer;
    background-color: #f8f9fa;
    border-left: 0;
}

.toggle-password:hover {
    background-color: #e9ecef;
}

.input-group-text {
    transition: background-color 0.2s ease;
}

.btn-primary {
    background-color: #7AA832;
    border-color: #7AA832;
    padding: 0.5rem 1.5rem;
    font-weight: 500;
}

.btn-primary:hover {
    background-color: #3a5bd9;
    border-color: #3a5bd9;
}

.border-top {
    border-top: 1px solid #e9ecef !important;
}

.form-switch .form-check-input {
    width: 2.5em;
    height: 1.5em;
    cursor: pointer;
}
</style>
@endsection