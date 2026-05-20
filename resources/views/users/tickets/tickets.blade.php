@extends('layouts.web.master')
@section('style')
<style>
    .table{
        text-align: left;
    }
        /* Live Chat Button Styles */
    .live-chat-container {
        position: fixed;
        right: 20px;
        bottom: 20px;
        z-index: 999;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 15px;
    }
    
    .live-chat-btn {
        background: linear-gradient(135deg, #1C3F22, #00be20);
        color: white;
        border: none;
        border-radius: 50px;
        padding: 15px 25px;
        font-weight: 600;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        cursor: pointer;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        margin-bottom: 50px; /* Adjusted for better visibility */
    }
    
    .live-chat-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }
    
    .live-chat-btn:active {
        transform: translateY(1px);
    }
    
    .live-chat-btn .icon {
        margin-right: 10px;
        font-size: 18px;
    }
    
    .pulse-animation {
        position: absolute;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.4);
        border-radius: 50%;
        top: 0;
        left: 0;
        animation: pulse 2s infinite;
        opacity: 0;
    }
    
    @keyframes pulse {
        0% {
            transform: scale(0.8);
            opacity: 0.5;
        }
        70% {
            transform: scale(1.3);
            opacity: 0;
        }
        100% {
            transform: scale(0.8);
            opacity: 0;
        }
    }
    
    .create-ticket-btn {
        background: linear-gradient(135deg, #11998e, #38ef7d);
        color: white;
        border: none;
        border-radius: 50px;
        padding: 12px 20px;
        font-weight: 600;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        cursor: pointer;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }
    
    .create-ticket-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }
    
    .create-ticket-btn:active {
        transform: translateY(1px);
    }
    
    .create-ticket-btn .icon {
        margin-right: 8px;
        font-size: 16px;
    }
</style>
@endsection
@section('title', 'My Support Tickets')
@section('content')

<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Dhaka Fiber Net Limited | DFN Care</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="index.html">Home</a></li>
            <li><span>Tickets</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="user-dashboard">
    <button class="toggle-sidebar-btn" id="toggleSidebar">Menu ☰</button>
    <div class="container">
        <div class="row">
            @include('users.layouts.sidenav')
            <div class="col-md-9">
                @include('users.layouts.UserProfileCard')

                <!-- Tickets Section -->
                <div class="dashboard-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3>Tickets</h3>
                        <a class="btn btn-primary" href="{{ route('user.ticketCreate') }}">Create Ticket</a>
                        {{-- <a class="btn btn-primary" href="#"> Live Chat</a> --}}
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Ticket</th>
                                    <th>Rating</th>
                                    {{-- <th>Solve By</th> --}}
                                    <th>Status</th>
                                    <th>Updated At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tickets->sortByDesc('update_date') as $item)
                                @if ($item['status'] != "Delete")
                                    <tr>
                                @php
                                $uid = rand(111111, 999999);
                                $client_id = Session::get('client_id');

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
                                    ],
                                ]);

                                $complainResponse = curl_exec($complainCurl);

                                if (curl_errno($complainCurl)) {
                                    throw new \Exception('CURL Error: ' . curl_error($complainCurl));
                                }
                                curl_close($complainCurl);

                                $complainData = json_decode($complainResponse, true);

                                        $rateCurl = curl_init();
                                        curl_setopt_array($rateCurl, [
                                            CURLOPT_URL => 'https://erp.dfnbd.net/API/get_ticket_rating',
                                            CURLOPT_RETURNTRANSFER => true,
                                            CURLOPT_POST => true,
                                            CURLOPT_HTTPHEADER => [
                                                'Authorization: Bearer ' . $bearerToken,
                                            ],
                                            CURLOPT_POSTFIELDS => [
                                                'uid'       => $uid,
                                                'ticket_id' => $item['id'],
                                                'user_id'    => $client_id
                                            ],
                                        ]);
                                    
                                        $rateResponse = curl_exec($rateCurl);

                                        if (curl_errno($rateCurl)) {
                                            throw new \Exception('CURL Error: '
                                                . curl_error($rateCurl));
                                        }
                                        curl_close($rateCurl);
                                        $rateData =  json_decode($rateResponse, true);
                                        
                                        $hasRating = !empty($rateData['data'][0]['rating']);

                                @endphp
                                    <td> <a href="{{ route('user.ticketView',$item['id']) }}">DFNT{{ $item['token_no'] }}</a>  <br>
                                        @foreach ($complainData['data'] as $complain)
                                            @if ($complain['id'] == $item['complaints_details'])
                                                {{ $complain['complaints'] }}
                                            @endif
                                        @endforeach
                                    </td>
                                    <td>
                                        @if($hasRating)
                            
                            <div class="star-rating">

                                    <div class="text-success">
                                        @for($i = 0; $i < $rateData['data'][0]['rating']; $i++)
                                            ★
                                        @endfor
                                        ({{ $rateData['data'][0]['rating'] }}/5)
                                    </div>
                                    
                                </div>
                            </div>
                            <span class="me-2 text-muted">{{ $rateData['data'][0]['note'] }}</span>
                            @else
                            <a href="{{ route('user.ticketView',$item['id']) }}">
                            <div class="star-rating">
                                <div class="text-secondary">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <input type="radio" id="ticket-star{{ $i }}" name="ticket_rating" 
                                            value="{{ $i }}" >
                                        <label for="ticket-star{{ $i }}" class="star">&#9733;</label>
                                    @endfor
                                </div>   
                                
                            <span class="me-2 text-success "> Let us know how we did! </span>
                            </div>
                            </a>

                            @endif
                                    </td>
                                    {{-- <td>
                                        <span class="badge bg-{{  $item['status']  == 'high' ? 'danger' : ( $item['status']  == 'medium' ? 'warning' : 'success') }}">
                                            {{ $item['status'] }}
                                        </span>
                                    </td> --}}
                                    <td>
                                        <span style="color: #000;" class="badge bg-{{  $item['status']  == 'Solved' ? 'success' : ( $item['status']  == 'Pending' ? 'warning' : 'danger') }}">
                                            {{ ucfirst(str_replace('_', ' ',  $item['status'] )) }}
                                        </span> <br>

                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($item['update_date'])->format('d M Y H:i A') }}</td>
                                    <td>
                                        @if ($item['status'] == 'Solved')
                                            <a href="{{ route('user.reopenTicket',$item['id']) }}" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-undo"></i> Reopen
                                        </a>
                                        @else 
                                            @if ($item['seen'] == 0)
                                                <span class="badge bg-secondary" >In Progress</span>
                                            @elseif ($item['seen'] == 1)
                                                <span class="badge bg-success">Replied</span>    
                                            @endif
                                        @endif
                                        
                                        <a href="{{ route('user.ticketView',$item['id']) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                                @endif
                                
                                <!-- Review Modal -->
                                <div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="reviewModalLabel">Leave a Review</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form id="reviewFormsds" action="{{ route('user.submitReview' ,$item['id']) }}" method="POST">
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

                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
</section>


<!-- Rating Modal -->
<div class="modal fade" id="ratingModal" tabindex="-1" aria-labelledby="ratingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ratingModalLabel">Rate Your Ticket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="ratingForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">How would you rate your support experience?</label>
                        <div class="star-rating">
                            @for ($i = 5; $i >= 1; $i--)
                                <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" required>
                                <label for="star{{ $i }}">★</label>
                            @endfor
                        </div>
                    </div>
                    
                    <div class="rating-radio-group" style="display: none;">
                        <h6>What went wrong?</h6>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="note" id="reason-late" value="Late Response">
                            <label class="form-check-label" for="reason-late">Late Response</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="note" id="reason-behavior" value="Unprofessional Behavior">
                            <label class="form-check-label" for="reason-behavior">Unprofessional Behavior</label>
                        </div>
                        <!-- Add more reasons as needed -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Submit Rating</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@if($lastUnratedTicket)
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(function() {
                    const modal = new bootstrap.Modal(document.getElementById('ratingModal'));
                    modal.show();
                    
                    // Set the form action with the ticket ID
                    document.getElementById('ratingForm').action = 
                        "{{ route('user.submitReview', ['id' => $lastUnratedTicket['id']]) }}";
                    
                    // Update modal title with ticket number
                    document.getElementById('ratingModalLabel').textContent = 
                        `Rate Your Ticket #DFNT{{ $lastUnratedTicket['token_no'] }}`;
                }, 2000); // 2 second delay
            });
        </script>
    @endpush
@endif
<div class="live-chat-container ">
    <button class="live-chat-btn" id="liveChatBtn">
        <div class="pulse-animation"></div>
        <i class="fas fa-comments icon"></i>
        Live Chat
    </button>
</div>
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle star rating changes
    document.querySelectorAll('#ratingModal input[name="rating"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const ratingGroup = document.querySelector('#ratingModal .rating-radio-group');
            if (ratingGroup) {
                ratingGroup.style.display = this.value < 4 ? 'block' : 'none';
            }
        });
    });

    // Form submission handling
    const ratingForm = document.getElementById('ratingForm');
    if (ratingForm) {
        ratingForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            fetch(this.action, {
                method: 'POST',
                body: new FormData(this),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Close modal and refresh ratings
                    bootstrap.Modal.getInstance(document.getElementById('ratingModal')).hide();
                    window.location.reload();
                } else {
                    alert(data.message || 'Failed to submit rating');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while submitting your rating');
            });
        });
    }
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const liveChatBtn = document.getElementById('liveChatBtn');
        
        
        // Optional: Add ripple effect on click
        liveChatBtn.addEventListener('click', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const ripple = document.createElement('span');
            ripple.className = 'ripple-effect';
            ripple.style.left = `${x}px`;
            ripple.style.top = `${y}px`;
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 1000);
        });
    });
</script>
   <!-- ReveChat Script -->
    <script type="text/javascript">
        window.$rvc = window.$rvc || {};
        window.$rvc.visitor = window.$rvc.visitor || {};
        
        @auth
        window.$rvc.visitor = {
            name: "{{ auth()->user()->name }}",
            email: "{{ auth()->user()->email }}",
            user_id: "{{ auth()->user()->id }}",
            account_type: "{{ auth()->user()->account_type }}"
        };
        @endauth
        
        (function() {
            var rv = document.createElement('script'); 
            rv.type = 'text/javascript'; 
            rv.async = true; 
            rv.src = 'https://static.revechat.com/widget/loader.js'; 
            var s = document.getElementsByTagName('script')[0]; 
            s.parentNode.insertBefore(rv, s);
        })();
    </script>
@endsection

