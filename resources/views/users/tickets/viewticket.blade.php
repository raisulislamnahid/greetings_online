@extends('layouts.web.master')
@section('title', 'View Ticket')
@section('style')
<style>
    .star-rating {
        direction: rtl;
        display: inline-block;
    }
    .star {
        font-size: 18px;
        color: #ccc;
        cursor: pointer;
        transition: color 0.2s;
    }
    .star-rating input[type="radio"] {
        display: none;
    }
    .star-rating input[type="radio"]:checked ~ label,
    .star:hover,
    .star:hover ~ .star {
        color: #1C3F22;
    }
    .bg-light-blue {
        background-color: #ebf9ff;
    }
    .bg-light-green {
        background-color: #eff1ef;
    }
    .rating-radio-group {
  display: block;
  gap: 1rem;
}

.rating-radio {
  position: relative;
  padding-left: 30px;
  cursor: pointer;
  user-select: none;
}

.rating-input {
  position: absolute;
  opacity: 0;
  cursor: pointer;
}

.rating-label {
  position: relative;
  cursor: pointer;
  font-weight: 500;
  color: #333;
}

/* Custom circle */
.rating-label::before {
  content: "";
  position: absolute;
  left: -30px;
  top: 3px;
  height: 20px;
  width: 20px;
  background-color: #f0f0f0;
  border: 2px solid #ccc;
  border-radius: 50%;
  transition: all 0.2s ease;
}

/* Inner dot when selected */
.rating-input:checked + .rating-label::after {
  content: "";
  position: absolute;
  left: -24px;
  top: 9px;
  height: 8px;
  width: 8px;
  background-color: #007bff;
  border-radius: 50%;
}

/* Hover effect */
.rating-label:hover::before {
  border-color: #007bff;
}

</style>
@endsection
@section('content')
@php
    $ticket = 1;
@endphp
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Support Tickets</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('customer/tickets') }}">Tickets</a></li>
            <li><span>View Tickets</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="user-dashboard">
    <button class="toggle-sidebar-btn" id="toggleSidebar">Menu ☰</button>
    <div class="container">
        <div class="news-area">
            <div class="row">
                
                @include('users.layouts.sidenav')
                
                <div class="col-12 col-lg-6">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="mb-0">Ticket #DFN{{ $ticketsData['data']['0']['id'] }}</h3>
                        <a href="{{ route('user.ticketes') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back to Tickets
                        </a>
                    </div>
                    <hr>

                    <!-- Rating Section -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <!-- Rate Operator -->
                        {{-- <div class="d-flex align-items-center">
                            <span class="me-2 text-muted">Rate Operator:</span>
                            <div class="star-rating">
                                @for ($i = 5; $i >= 1; $i--)
                                    <input type="radio" id="operator-star{{ $i }}" name="operator_rating" value="{{ $i }}">
                                    <label for="operator-star{{ $i }}" class="star">&#9733;</label>
                                @endfor
                            </div>
                        </div> --}}

                        <!-- Rate This Ticket -->
                        <div class="d-flex align-items-center">
                            @if($hasRating)
                            <span class="me-2 text-muted">Rating:</span>
                            <div class="star-rating">

                                    <div class="text-warning">
                                        @for($i = 0; $i < $rateData['data'][0]['rating']; $i++)
                                            ★
                                        @endfor
                                        ({{ $rateData['data'][0]['rating'] }}/5)
                                    </div>
                                    
                                </div>
                                <br>
                                
                            </div>
                            <span>{{ $rateData['data'][0]['note'] }}</span>
                            @else
                            <span class="me-2 text-muted">Rate This Ticket:</span>
                            <div class="star-rating">
                                    
                                        @for ($i = 5; $i >= 1; $i--)
                                            <input type="radio" id="ticket-star{{ $i }}" name="ticket_rating" 
                                                value="{{ $i }}" data-bs-toggle="modal" data-bs-target="#reviewModal">
                                            <label for="ticket-star{{ $i }}" class="star">&#9733;</label>
                                        @endfor
                                </div>
                            </div>
                            @endif
                        </div>
                        
                        @if ($ticketsData['data']['0']['status'] == "Solved" )
                            @if (isset($ticketsData['data']['0']['solve_date']))
                                <div class="alert alert-info text-center my-3">
                                    This ticket was solved on {{ \Carbon\Carbon::parse($ticketsData['data']['0']['solve_date'])->format('d M Y H:i A') }}.
                                    <br>

                                </div>
                            @endif
                        @endif


                    <!-- Ticket Details Section -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="mb-3">Ticket Details</h5>
                            <div class="row">
                                @php
                                    $uid = rand(111111, 999999);
                                    

                                    $tokenCurl = curl_init();
                                    curl_setopt_array($tokenCurl, [
                                        CURLOPT_URL => 'https://erp.dfnbd.net/API/getBearerToken',
                                        CURLOPT_RETURNTRANSFER => true,
                                        CURLOPT_POST => true,
                                        CURLOPT_HTTPHEADER => [
                                            'username: DHAKAFIBERNET',
                                            'password: D@1ha9KfB5eRm3',
                                        ],
                                        CURLOPT_POSTFIELDS => [
                                            'app_key'    => '2je9aum2gscng80lpur07me6v2',
                                            'app_secret' => '35r36iil5nm6q5m9hiad4dv12hb1roj3qdj6pe6rostbf8p9rfc',
                                            'com_id'     => '1',
                                            'uid'        => $uid,
                                        ],
                                    ]);
                                
                                    $tokenResponse = curl_exec($tokenCurl);
                                    if (curl_errno($tokenCurl)) {
                                        Log::error('CURL Error: ' . curl_error($tokenCurl));
                                        return back()->with('error', 'Failed to get Bearer Token.');
                                    }
                                    curl_close($tokenCurl);
                                
                                    $tokenData = json_decode($tokenResponse, true);
                                    $bearerToken = $tokenData['data']['token'] ?? null;

                                    if (!$bearerToken) {
                                        Log::error('Bearer Token Error: ' . $tokenResponse);
                                        return back()->with('error', 'Invalid Bearer Token response.');
                                    }

                                    $complainCurl = curl_init();
                                    curl_setopt_array($complainCurl, [
                                        CURLOPT_URL => 'https://erp.dfnbd.net/API/get_complain_list',
                                        CURLOPT_RETURNTRANSFER => true,
                                        CURLOPT_POST => true,
                                        CURLOPT_HTTPHEADER => [
                                            'Authorization: Bearer ' . $bearerToken,
                                        ],
                                        CURLOPT_POSTFIELDS => [
                                            'uid'       => $uid,
                                            'com_id' => 1,
                                            'id' => $ticketsData['data']['0']['complaints_details'],
                                        ],
                                    ]);
                                
                                    $complainResponse = curl_exec($complainCurl);

                                    if (curl_errno($complainCurl)) {
                                        throw new \Exception('CURL Error: ' . curl_error($complainCurl));
                                    }
                                    curl_close($complainCurl);

                                    $complainData = json_decode($complainResponse, true);
                                @endphp
                                @if (!empty($complainData['data'][0]['complaints']))
                                    <div class="col-md-12">
                                        <div class="mt-3">
                                            <h6>Complain: {{ $complainData['data'][0]['complaints'] }}</h6>
                                        </div>
                                    </div>
                                    
                                @endif
                                <div class="col-md-12">
                                    <div class="mt-3">
                                        <h6>Ticket Description:</h6>
                                        <p>{!! $ticketsData['data']['0']['complaints_details_oth'] !!}</p>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <div id="messages-container">Loading messages...</div>

                        @php
                            $userAgent = $_SERVER['HTTP_USER_AGENT'];
                            
                            // Get IP address
                            if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
                                $ip = $_SERVER['HTTP_CLIENT_IP'];
                            } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
                                $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
                            } else {
                                $ip = $_SERVER['REMOTE_ADDR'];
                            }

                            // Detect browser
                            if (strpos($userAgent, 'MSIE') !== false || strpos($userAgent, 'Trident') !== false) {
                                $browser = 'Internet Explorer';
                            } elseif (strpos($userAgent, 'Edge') !== false) {
                                $browser = 'Microsoft Edge';
                            } elseif (strpos($userAgent, 'Firefox') !== false) {
                                $browser = 'Mozilla Firefox';
                            } elseif (strpos($userAgent, 'Chrome') !== false) {
                                $browser = 'Google Chrome';
                            } elseif (strpos($userAgent, 'Safari') !== false) {
                                $browser = 'Apple Safari';
                            } elseif (strpos($userAgent, 'Opera') !== false || strpos($userAgent, 'OPR') !== false) {
                                $browser = 'Opera';
                            } else {
                                $browser = 'Unknown';
                            }

                            // Detect operating system
                            if (strpos($userAgent, 'Windows') !== false) {
                                $os = 'Windows';
                            } elseif (strpos($userAgent, 'Macintosh') !== false) {
                                $os = 'Mac OS';
                            } elseif (strpos($userAgent, 'Linux') !== false) {
                                $os = 'Linux';
                            } elseif (strpos($userAgent, 'Android') !== false) {
                                $os = 'Android';
                            } elseif (strpos($userAgent, 'iOS') !== false) {
                                $os = 'iOS';
                            } else {
                                $os = 'Unknown';
                            }

                            // Detect device type
                            if (strpos($userAgent, 'Mobile') !== false) {
                                $device = 'Mobile';
                            } elseif (strpos($userAgent, 'Tablet') !== false) {
                                $device = 'Tablet';
                            } else {
                                $device = 'Desktop';
                            }

                            // Now you can use $ip, $browser, $os, and $device variables
                        @endphp
                        @if ($ticketsData['data']['0']['status'] == 'Pending')
                        <!-- Reply Form -->
                            <form id="replyForm" action="{{ route('user.replyTicket' ,  $ticketsData['data']['0']['id'] ) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="message" class="form-label">Reply</label>
                                    <textarea class="form-control" id="message" name="note" rows="4" required placeholder="Type your message here..."></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="attachment" class="form-label">Attachment (optional)</label>
                                    <input class="form-control" type="file" id="attachment" name="attachment" accept="image/*, .pdf, .doc, .docx">
                                </div>
                                <input type="hidden" name="ip_address" value="{{ $ip }}">
                                <input type="hidden" name="browser" value="{{ $browser }}">
                                <input type="hidden" name="os" value="{{ $os }}">

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-3">
                                    <button id="sendReplyBtn" type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane me-2"></i> Send Reply
                                    </button>
                                </div>
                            </form>
                        @endif    
                    <!-- Conversation Section -->
                    {{-- <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="mb-3">Replies</h5>
                                <div class="messages mb-4">
                                    @php
                                        $solvedShown = false;
                                    @endphp

                                    @foreach ($replyData['data'] as $reply)
                                        <!-- Check if we need to show solved message before this reply -->
                                        @if (isset($ticketsData['data']['0']['solve_date']) && 
                                            !$solvedShown &&
                                            \Carbon\Carbon::parse($reply['note_date'])->gt(\Carbon\Carbon::parse($ticketsData['data']['0']['solve_date'])))
                                            <div class=" text-center my-3">
                                            <u>This ticket was solved before on {{ \Carbon\Carbon::parse($ticketsData['data']['0']['solve_date'])->format('d M Y H:i A') }}.</u> 
                                            </div>
                                            @php $solvedShown = true; @endphp
                                        @endif

                                        @if ($reply['noted_by_type'] == '0')
                                            <!-- Operator's Message -->
                                            @php
                                            $uid = rand(111111,999999);
                                            $com_id = Session::get('com_id');
                                            $tokenCurl = curl_init();
                                            curl_setopt_array($tokenCurl, [
                                                CURLOPT_URL => 'https://erp.dfnbd.net/API/getBearerToken',
                                                CURLOPT_RETURNTRANSFER => true,
                                                CURLOPT_ENCODING => '',
                                                CURLOPT_MAXREDIRS => 10,
                                                CURLOPT_TIMEOUT => 0,
                                                CURLOPT_FOLLOWLOCATION => true,
                                                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                                CURLOPT_CUSTOMREQUEST => 'POST',
                                                CURLOPT_HTTPHEADER => [
                                                    'username: DHAKAFIBERNET',
                                                    'password: D@1ha9KfB5eRm3',
                                                ],
                                                CURLOPT_POSTFIELDS => array(
                                                    'app_key'       => '2je9aum2gscng80lpur07me6v2',
                                                    'app_secret'    => '35r36iil5nm6q5m9hiad4dv12hb1roj3qdj6pe6rostbf8p9rfc',
                                                    'com_id'        => $com_id,
                                                    'uid'           => $uid
                                                ),
                                            ]);
                                            
                                            $tokenResponse = curl_exec($tokenCurl);
                                            
                                            if (curl_errno($tokenCurl)) {
                                                throw new \Exception('CURL Error: ' . curl_error($tokenCurl));
                                            }
                                            curl_close($tokenCurl);
                                            
                                            $tokenData = json_decode($tokenResponse, true);
                                            $bearerToken = $tokenData['data']['token'] ?? null;
                                            
                                            if (!$bearerToken) {
                                                throw new \Exception('Bearer Token not found in response: ' . $tokenResponse);
                                            }
                                            
                                            $empCurl = curl_init();
                                            curl_setopt_array($empCurl, [
                                                CURLOPT_URL => 'https://erp.dfnbd.net/API/get_employee_info_by_id',
                                                CURLOPT_RETURNTRANSFER => true,
                                                CURLOPT_ENCODING => '',
                                                CURLOPT_MAXREDIRS => 10,
                                                CURLOPT_TIMEOUT => 0,
                                                CURLOPT_FOLLOWLOCATION => true,
                                                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                                CURLOPT_CUSTOMREQUEST => 'POST',
                                                CURLOPT_HTTPHEADER => [
                                                    'Authorization: Bearer ' . $bearerToken,
                                                ],
                                                CURLOPT_POSTFIELDS => array(
                                                    'uid' => $uid,
                                                    'emp_id' => $reply['note_by'] 
                                                ),
                                            ]);
                                            
                                            $empResponse = curl_exec($empCurl);
                                            if (curl_errno($empCurl)) {
                                                throw new \Exception('CURL Error: ' . curl_error($empCurl));
                                            }
                                            curl_close($empCurl);
                                            
                                            $empData = json_decode($empResponse, true);
                                            @endphp
                                            <div class="d-flex justify-content-end mb-3">
                                                <div class="p-3 rounded shadow-sm bg-light-blue" style="max-width: 90%;">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <strong>Support Agent: {{ $empData['data'][0]['full_name'] }}</strong>
                                                    </div>
                                                    <p class="mb-0">
                                                        {!! $reply['note'] !!} 
                                                    </p>
                                                    <div class="d-flex justify-content-between align-items-center mb-2 mt-3">
                                                        <small class="text-muted">{{ \Carbon\Carbon::parse($reply['note_date'])->format('d M Y H:i A') }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        @else  
                                            <!-- User's Message -->
                                            <div class="d-flex justify-content-start mb-3">
                                                <div class="p-3 rounded shadow-sm bg-light-green" style="max-width: 90%;">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <strong>Me: {{ Auth::user()->name }}</strong>
                                                    </div>
                                                    <p class="mb-0">
                                                        {!! $reply['note'] !!} 
                                                    </p>
                                                    <div class="mt-2 text-muted small" style="float: right;">
                                                        <small class="text-muted">{{ \Carbon\Carbon::parse($reply['note_date'])->format('d M Y H:i A') }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach

                                        <!-- If solved date exists but no replies after it -->
                                        @if (isset($ticketsData['data']['0']['solve_date']) && !$solvedShown)
                                            <div class="alert alert-info text-center my-3">
                                                This ticket was solved on {{ \Carbon\Carbon::parse($ticketsData['data']['0']['solve_date'])->format('d M Y H:i A') }}.
                                                <br>

                                            </div>
                                        @endif
                                    </div>
                                    
                            @if ($ticketsData['data']['0']['status'] == 'Pending')
                            <hr>
                                <!-- Reply Form -->
                            <form id="replyForm" action="{{ route('user.replyTicket' ,  $ticketsData['data']['0']['id'] ) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="message" class="form-label">Reply</label>
                                    <textarea class="form-control" id="message" name="note" rows="4" required placeholder="Type your message here..."></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="attachment" class="form-label">Attachment (optional)</label>
                                    <input class="form-control" type="file" id="attachment" name="attachment" accept="image/*, .pdf, .doc, .docx">
                                </div>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-3">
                                    <button id="sendReplyBtn" type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane me-2"></i> Send Reply
                                    </button>
                                </div>
                            </form>
                            @endif
                            
                        </div>
                    </div> --}}

                @if ($ticketsData['data'][0]['status'] != 'Solved' )
                {{-- <div class="col-6 col-xs-6 col-button-left">
                    <button href="" class="btn btn-success btn-sm btn-block" onclick="document.getElementById('replyForm').scrollIntoView({ behavior: 'smooth' });">
                        <i class="fas fa-reply"></i> Reply
                    </button>
                </div> --}}
                <div class="col-12 col-xs-12 col-button-right mt-3">
                <a class="btn btn-secondary btn-sm btn-block" href="{{ url()->previous() }}"><i class="fas fa-arrow-left me-2"></i> Back to tickets</a>
                <a href="{{ $ticketsData['data'][0]['status'] == 'Solved' ? '#' : route('user.closeTicket', $ticketsData['data'][0]['id']) }}"
                class="btn btn-danger btn-sm btn-block {{ $ticketsData['data'][0]['status'] == 'Solved' ? 'disabled' : '' }}"
                @if($ticketsData['data'][0]['status'] == 'Solved') aria-disabled="true" @endif>
                    <i class="fas fa-times"></i> Close Ticket
                </a>


            </div>
            @else
            <div class="col-12 col-xs-12 col-button-right mt-3">
                 <a class="btn btn-secondary btn-sm btn-block" href="{{ url()->previous() }}"><i class="fas fa-arrow-left me-2"></i> Back to tickets</a>
                <a class="btn btn-success btn-sm btn-block {{ $ticketsData['data'][0]['status'] == 'Pending' ? 'disabled' : '' }}" 
                href="{{ $ticketsData['data'][0]['status'] == 'Solved' ? route('user.reopenTicket', $ticketsData['data'][0]['id']) : '#' }}" 
                @if($ticketsData['data'][0]['status'] == 'Solved') aria-disabled="true" @endif>
                    <i class="fas fa-pencil-alt"></i> Re Open Ticket
                </a>
            </div>
            @endif

                </div>
                @include('users.layouts.ticketnav')
            </div>
        </div>
    </div>
</section>

<!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reviewModalLabel">Leave a Review</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="reviewFormsds" action="{{ route('user.submitReview' ,$ticketsData['data']['0']['id']) }}" method="POST">
                    @csrf
            <div class="modal-body">

                    <div class="mb-3">
                        <label for="rating" class="form-label">Rating</label>
                        <div class="star-rating">
                            @for ($i = 5; $i >= 1; $i--)
                                <input type="radio" id="modal-star{{ $i }}" name="rating" value="{{ $i }}" required>
                                <label for="modal-star{{ $i }}" class="star">&#9733;</label>
                            @endfor
                        </div>
                        
                    </div>
                    <div class="mb-3 rating-radio-group" style="display: none;">
                    <h4>Kindly share the reason for your rating.</h4>

                    <div class="rating-radio">
                        <input type="radio" id="reason-late" name="note" value="Late Response" class="rating-input" checked>
                        <label for="reason-late" class="rating-label">Late Response</label>
                    </div>

                    <div class="rating-radio">
                        <input type="radio" id="reason-behavior" name="note" value="Unprofessional Behavior" class="rating-input">
                        <label for="reason-behavior" class="rating-label">Unprofessional Behavior</label>
                    </div>

                    <div class="rating-radio">
                        <input type="radio" id="reason-resolution" name="note" value="Issue Not Resolved" class="rating-input">
                        <label for="reason-resolution" class="rating-label">Issue Not Resolved</label>
                    </div>

                    <div class="rating-radio">
                        <input type="radio" id="reason-delay" name="note" value="Slow Resolution Time" class="rating-input">
                        <label for="reason-delay" class="rating-label">Slow Resolution Time</label>
                    </div>

                    <div class="rating-radio">
                        <input type="radio" id="reason-communication" name="note" value="Poor Communication" class="rating-input">
                        <label for="reason-communication" class="rating-label">Poor Communication</label>
                    </div>
                </div>

                    {{-- <div class="mb-3">
                        <label for="comment" class="form-label">Comment</label>
                        <textarea class="form-control" id="comment" name="note" rows="3" placeholder="Share your experience..."></textarea>
                    </div> --}}
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" >Submit Review</button>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
<script>
        $(document).ready(function() {
        // Check if we should show the review modal
        @if(session('show_review'))
            const reviewModal = new bootstrap.Modal(document.getElementById('reviewModal'));
            reviewModal.show();
            
            // Store ticket ID in the modal for submission
            $('#reviewModal').data('ticket-id', '{{ $ticketsData["data"]["0"]["id"] }}');
        @endif
    });
</script>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ratingInputs = document.querySelectorAll('input[name="rating"]');
        const ratingRadioGroup = document.querySelector('.rating-radio-group');

        function toggleRatingOptions() {
            const selected = document.querySelector('input[name="rating"]:checked');
            const selectedRating = selected ? parseInt(selected.value) : 0;

            if (selectedRating > 0 && selectedRating <= 3) {
                ratingRadioGroup.style.display = 'block';
            } else {
                ratingRadioGroup.style.display = 'none';
            }
        }

        ratingInputs.forEach(input => {
            input.addEventListener('change', toggleRatingOptions);
        });

        // Initialize on load in case a rating is preselected
        toggleRatingOptions();
    });
    document.addEventListener('DOMContentLoaded', function() {
  const form = document.getElementById('replyForm');
  const btn  = document.getElementById('sendReplyBtn');

  form.addEventListener('submit', function(e) {
    // swap in a spinner + “Processing…” text
    btn.disabled = true;
    btn.innerHTML = `
      <span class="spinner-border spinner-border-sm me-2" role="status" 
            aria-hidden="true"></span>
      Processing…
    `;
    // allow the form to continue submitting
  });
});

</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if(Session::get('replyForm'))
            const target = document.getElementById('replyForm');
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        @endif
    });
</script>


<script>
    const ticketId = "{{ $ticketsData['data'][0]['id'] ?? '' }}";

    function fetchTicketData() {
        if (!ticketId) {
            console.error("Ticket ID not found.");
            return;
        }

        $.ajax({
            url: "{{ route('ticket.fetch') }}",
            method: "POST",
            data: {
                ticket_id: ticketId,
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                $('#messages-container').html(renderMessages(response));
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error:", error);
                $('#messages-container').html('<div class="text-danger">Failed to load ticket data.</div>');
            }
        });
    }

    function renderMessages(data) {
        let html = '';
        const replies = data.replyData?.data || [];
        const agentMap = data.agentMap || {};
        const userName = data.userName || 'Me';

        if (replies.length === 0) {
            return '<div class="text-center">No messages found.</div>';
        }

        replies.forEach(reply => {
            const date = new Date(reply.note_date).toLocaleString();
            const isAgent = reply.noted_by_type === '0';
            const senderName = isAgent
                ? `Support Agent: ${agentMap[reply.note_by] || 'Unknown'}`
                : `Me: ${userName}`;

            const alignClass = isAgent ? 'text-end' : 'text-start';
            const bgClass = isAgent ? 'bg-light-blue' : 'bg-light-green';

            html += `
                <div class="${alignClass} mb-3">
                    <div class="p-2 ${bgClass} rounded shadow-sm">
                        <strong>${senderName}</strong><br>
                        ${reply.note}<br>
                        <small>${date}</small>
                    </div>
                </div>
            `;
        });

        return html;
    }

    // Fetch immediately and then every 10 seconds
    fetchTicketData();
    setInterval(fetchTicketData, 10000); // ✅ Use 10000ms = 10s (was 1000ms = 1s, too frequent)
</script>


@endsection