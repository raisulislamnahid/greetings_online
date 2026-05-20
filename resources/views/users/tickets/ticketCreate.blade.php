

@extends('layouts.web.master')
@section('style')
<style>
/* Card Radio Button Styles */
.card-radio .form-check-input {
    position: absolute;
    clip: rect(0, 0, 0, 0);
    pointer-events: none;
}

.card-radio .form-check-input:checked + .form-check-label .card-radio-content {
    border-color: #7AA832;
    background-color: #f8f9fa;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
}

.card-radio .card-radio-content {
    border: 1px solid #dee2e6;
    transition: all 0.3s ease;
    cursor: pointer;
}

.card-radio .card-radio-content:hover {
    border-color: #adb5bd;
    background-color: #f8f9fa;
}

.icon-wrapper {
    width: 40px;
    height: 40px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
}
    </style>
@endsection
@section('title' , 'Create Ticket')
@section('content')

<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Tickets</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Dashboard</a></li>
            <li><span>Create Ticket</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="user-dashboard">
    <button class="toggle-sidebar-btn" id="toggleSidebar">Menu ☰</button>
    <div class="container">
        <div class="news-area">
            <div class="row">
                @include('users.layouts.sidenav')
                <div class="col-12 col-lg-9">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="mb-0">Create Support Ticket</h3>
                        <a href="{{ url('customer/tickets') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Tickets
                        </a>
                    </div>
                    <hr>

            <div class="card shadow-sm">
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('user.ticketAdd') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" value="{{ Auth::user()->name }}" id="name" name="name" 
                                    required placeholder="Enter your name" value="{{ old('name') }}">
                            </div>
                            <div class="col-6 mb-3">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" class="form-control" value="{{ Auth::user()->phone }}" id="phone" name="phone" 
                                    required placeholder="Enter your phone" value="{{ old('phone') }}">
                            </div>
                        </div>
                        <!-- Line Shifting Switch -->
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="lineShiftToggle">
                            <label class="form-check-label fw-bold" for="lineShiftToggle">
                                Line Shifting
                            </label>
                        </div>

                        <!-- Hidden Line Shifting Fields -->
                        <div id="lineShiftFields" style="display:none; border:1px solid #ddd; padding:15px; border-radius:8px;">

                            <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">District</label>
                                <select class="form-control" name="district" id="district">
                                    <option value="">Select District</option>
                                    @foreach ($districts as $district)
                                        <option value="{{ $district->id }}">{{ $district->bn_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Thana / Upazila</label>
                                <select class="form-control" name="upazila" id="upazila">
                                    <option value="">Select District first</option>
                                </select>
                            </div>
                        </div>


                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="address" rows="2" placeholder="Enter full address"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Note</label>
                                <textarea class="form-control" name="shift_note" rows="2" placeholder="Write extra note"></textarea>
                            </div>

                        </div>


                    <div id="defaultTicketFields">
                                    <!-- Department Radio Buttons -->
                            <div class="mb-3">
                                <label class="form-label">Department</label>
                                <div class="d-flex flex-wrap gap-3">
                                    <!-- Technical Option -->
                                    <div class="form-check card-radio">
                                        <input class="form-check-input" type="radio" name="department" id="departmentTechnical" 
                                            value="technical" {{ old('department', 'technical') == 'technical' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="departmentTechnical">
                                            <div class="card-radio-content p-3 rounded">
                                                <div class="d-flex align-items-center">
                                                    <span class="icon-wrapper bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3">
                                                        <i class="fas fa-laptop-code"></i>
                                                    </span>
                                                    <div>
                                                        <h6 class="mb-0">Technical</h6>
                                                        <small class="text-muted">Network, fiber cut</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>
                                    </div>

                                    <!-- Billing Option -->
                                    <div class="form-check card-radio">
                                        <input class="form-check-input" type="radio" name="department" id="departmentBilling" 
                                            value="billing" {{ old('department') == 'billing' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="departmentBilling">
                                            <div class="card-radio-content p-3 rounded">
                                                <div class="d-flex align-items-center">
                                                    <span class="icon-wrapper bg-success bg-opacity-10 text-success rounded-circle p-2 me-3">
                                                        <i class="fas fa-file-invoice-dollar"></i>
                                                    </span>
                                                    <div>
                                                        <h6 class="mb-0">Billing</h6>
                                                        <small class="text-muted">Payments, invoices</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>
                                    </div>

                                    <!-- Other Option -->
                                    <div class="form-check card-radio">
                                        <input class="form-check-input" type="radio" name="department" id="departmentOther" 
                                            value="other" {{ old('department') == 'other' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="departmentOther">
                                            <div class="card-radio-content p-3 rounded">
                                                <div class="d-flex align-items-center">
                                                    <span class="icon-wrapper bg-info bg-opacity-10 text-info rounded-circle p-2 me-3">
                                                        <i class="fas fa-question-circle"></i>
                                                    </span>
                                                    <div>
                                                        <h6 class="mb-0">Other</h6>
                                                        <small class="text-muted">General inquiries</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        <!-- End Department Radio Buttons -->
            <div class="mb-3">
                <label for="subject" class="form-label">Complain Type</label>
                <select class="form-control" id="subject" name="subject" required>
                    <option value="" disabled selected>Select Complain Type</option>
                    @foreach ($complainData['data'] as $complain)
                        <option value="{{ $complain['id'] }}">{{ $complain['complaints'] }}</option>  
                    @endforeach
                </select>       
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" 
                          rows="5" required placeholder="Describe your issue in detail">{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label for="attachments" class="form-label">Attachments (optional)</label>
                <input class="form-control" type="file" id="attachments" 
                       name="attachments[]" multiple accept="image/*, .pdf, .doc, .docx">
                <div class="form-text">Max file size: 5MB. Allowed formats: images, PDF, Word</div>
            </div>
        </div>
            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                <button type="reset" class="btn btn-outline-secondary">Reset</button>
                <button type="submit" class="btn btn-primary" id="submitTicketBtn">
                    <i class="fas fa-paper-plane me-1"></i> Submit Ticket
                    <span id="submitTicketSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                </button>
            </div>
            


        </form>
    </div>
</div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
  <script>
    $(document).ready(function() {
      $('#description').summernote({
        height: 180, //set editable area's height
        codemirror: { // codemirror options
        theme: 'monokai'
  }
      });
      $('#bnrnote').summernote({
        height: 150, //set editable area's height
        codemirror: { // codemirror options
        theme: 'monokai'
  }
      });
      
    });
  </script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Password reset form submission
        document.getElementById('submitTicketBtn').addEventListener('submit', function(e) {
            document.getElementById('submitTicketText').textContent = 'Processing...';
            document.getElementById('submitTicketSpinner').classList.remove('d-none');
            document.getElementById('submitTicketBtn').disabled = true;
        });
    });
  </script>
<script>
document.getElementById("lineShiftToggle").addEventListener("change", function () {
    const shiftFields = document.getElementById("lineShiftFields");
    const defaultFields = document.getElementById("defaultTicketFields");

    if (this.checked) {
        shiftFields.style.display = "block";    // Show line shifting fields
        defaultFields.style.display = "none";   // Hide default fields
    } else {
        shiftFields.style.display = "none";     // Hide line shifting fields
        defaultFields.style.display = "block";  // Show default fields
    }
});
</script>

<script>
$(document).ready(function () {

    $('#district').on('change', function () {

        let district_id = $(this).val();

        $('#upazila').html('<option value="">Select Upazila/Thana</option>');

        if (district_id !== "") {

            $.ajax({
                url: "{{ url('api/upazilas') }}/" + district_id,
                method: "GET",
                dataType: "json",

                success: function (res) {

                    if (res.status === 'success') {

                        let options = "<option value=''>Select Upazila/Thana</option>";

                        res.upazilas.forEach(function (u) {
                            options += `<option value="${u.id}">${u.name}</option>`;
                        });

                        $('#upazila').html(options);
                    }
                },

                error: function () {
                    alert("Failed to load Upazilas.");
                }
            });

        }
    });

});
</script>

@endsection