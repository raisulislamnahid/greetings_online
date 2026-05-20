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
        color: gold;
    }
    .bg-light-blue {
        background-color: #e6f7ff;
    }
    .bg-light-green {
        background-color: #e0ffe0;
    }
</style>
@endsection
@extends('layouts.web.master')
@section('title', 'Please Give your feedback')
@section('content')
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Feedback</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Rate our services</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->
@php
    $ticket = 1;
@endphp
<section class="blog-wrapper news-wrapper section-padding border-bottom mt-4 mb-5">
    <div class="container">
        <div class="news-area">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="mb-0">Ticket #DFN{{ $ticketsData['data']['0']['id'] }} </h3><span style="float: right;"><strong>Status:</strong> <span class="badge {{ $ticketsData['data']['0']['status'] == 'Solved' ? 'bg-success' : 'bg-warning' }}">{{ ucfirst($ticketsData['data']['0']['status']) }}</span></span>
                    </div>
                    <hr>

                    <!-- Rating Section -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <!-- Rate This Ticket -->
                        <div class="d-flex align-items-center">
                            <span class="me-2 text-muted">Rate This Ticket:</span>
                            <div class="star-rating">
                                @for ($i = 5; $i >= 1; $i--)
                                    <input type="radio" id="ticket-star{{ $i }}" name="ticket_rating" value="{{ $i }}" data-bs-toggle="modal" data-bs-target="#reviewModal">
                                    <label for="ticket-star{{ $i }}" class="star">&#9733;</label>
                                @endfor
                            </div>
                        </div>
                    </div>

                    <!-- Ticket Details Section -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="mb-3">Ticket Details</h5>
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
                            <div class="row">
                                <div class="col-md-12">
                                    <ul class="list-unstyled mb-0">
                                        @if (!empty($complainData['data'][0]['complaints']))
                                        <li><strong>Complain:</strong> {{ $complainData['data'][0]['complaints'] }} </li>
                                        @endif
                                        @if (!empty($complainData['data'][0]['complaints_details_oth']))
                                            <li><strong>Details:</strong> {!! $ticketsData['data']['0']['complaints_details_oth'] !!}</li>
                                        @endif

                                    </ul>
                                </div>
                                <div class="col-md-12 mt-3">
                                    <ul class="list-unstyled mb-0">
                                        <li><strong>Last Updated:</strong> {{ \Carbon\Carbon::parse($ticketsData['data']['0']['solve_date'])->format('d-m-Y H:i') }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Conversation Section -->
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="mb-3">Replies</h5>
                                <div class="messages mb-4">
                                    @php
                                        $solvedShown = false;
                                    @endphp
                                        <!-- If solved date exists but no replies after it -->
                                        @if (isset($ticketsData['data']['0']['solve_date']) && !$solvedShown)
                                            <div class="alert alert-info text-center my-3">
                                                This ticket was solved on {{ \Carbon\Carbon::parse($ticketsData['data']['0']['solve_date'])->format('d M Y H:i A') }}.
                                                <br>

                                            </div>
                                        @endif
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
                    </div>
                </div>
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
            <div class="modal-body">
                <form id="reviewForm">
                    <div class="mb-3">
                        <label for="rating" class="form-label">Rating</label>
                        <div class="star-rating">
                            @for ($i = 5; $i >= 1; $i--)
                                <input type="radio" id="modal-star{{ $i }}" name="rating" value="{{ $i }}">
                                <label for="modal-star{{ $i }}" class="star">&#9733;</label>
                            @endfor
                        </div>
                    </div>
                    <div class="mb-3" id="commentSection" style="display: none;">
                        <label for="comment" class="form-label">Comment</label>
                        <textarea class="form-control" id="comment" name="comment" rows="3" placeholder="Please share your feedback..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="submitReview()">Submit Review</button>
            </div>
        </div>
    </div>
</div>



<script>
    document.addEventListener('DOMContentLoaded', function () {
        const reviewModal = new bootstrap.Modal(document.getElementById('reviewModal'));
        reviewModal.show();
    });
    function submitReview() {
        const rating = document.querySelector('input[name="rating"]:checked').value;
        const comment = document.getElementById('comment').value;
        console.log('Rating:', rating);
        console.log('Comment:', comment);
        const modal = bootstrap.Modal.getInstance(document.getElementById('reviewModal'));
        modal.hide();
        alert('Thank you for your review!');
    }
    document.querySelectorAll('input[name="rating"]').forEach((radio) => {
        radio.addEventListener('change', function () {
            const commentSection = document.getElementById('commentSection');
            if (this.value < 4) {
                commentSection.style.display = 'block';
            } else {
                commentSection.style.display = 'none';
            }
        });
    });
</script>
@endsection