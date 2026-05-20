@extends('layouts.web.master')
@section('title', 'Referral Program')
@section('content')

<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Dhaka Fiber Net Limited | Referral Program</h2>
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Referral</span></li>
        </ul>
    </div>
</section>

<section class="user-dashboard referral-page">
    <div class="container">
        <div class="row">
            @include('users.layouts.sidenav')
            <div class="col-md-9">
                @include('users.layouts.UserProfileCard')

                <div class="dashboard-section">
                    <div class="section-header d-flex justify-content-between align-items-center">
                        <h3>Your Referral Dashboard</h3>
                    </div>

                    <div class="referral-box card p-4 mb-4">
                        <h5 class="mb-3">Your Unique Referral Link</h5>
                        <div class="input-group">
    <input type="text" class="form-control" value="{{ url('/register?ref=' . auth()->user()->username) }}" id="refLink" readonly>
    <button class="btn btn-primary" id="copyRefBtn">Copy</button>
</div>
                        <small class="text-muted">Share this link with your friends to earn rewards.</small>
                    </div>

                    <div class="referral-stats row text-center mb-4">
                        <div class="col-md-4 mb-3">
                            <div class="card stat-card p-3">
                                <h4>{{ $total_referrals ?? 0 }}</h4>
                                <p>Total Referrals</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card stat-card p-3">
                                <h4>{{ $successful_referrals ?? 0 }}</h4>
                                <p>Successful Joins</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card stat-card p-3">
                                <h4>৳{{ $referral_rewards ?? 0 }}</h4>
                                <p>Total Rewards</p>
                            </div>
                        </div>
                    </div>

                    <div class="referred-users card p-4">
                        <h5 class="mb-3">Referred Users</h5>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Username</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($referred_users ?? [] as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-warning' }}">
                                            {{ $user->is_active ? 'Active' : 'Pending' }}
                                        </span>
                                    </td>
                                    <td>{{ $user->created_at->format('d M Y') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">No referred users yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>




@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const copyBtn = document.getElementById('copyRefBtn');
        const refInput = document.getElementById('refLink');
        if (copyBtn && refInput) {
            copyBtn.addEventListener('click', function () {
                refInput.select();
                refInput.setSelectionRange(0, 99999);
                document.execCommand('copy');
                alert('Referral link copied!');
            });
        }
    });
</script>