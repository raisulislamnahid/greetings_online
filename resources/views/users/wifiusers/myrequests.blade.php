@extends('layouts.web.master')
@section('title', 'Selfcare Dashboard') <!-- Fixed typo in "Dashboard" -->
@section('content')

<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Dhaka Fiber Net Limited | DFN Care</h2>
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>My Requests</span></li>
        </ul>
    </div>
</section>

<section class="user-dashboard">
    <button class="toggle-sidebar-btn" id="toggleSidebar">
        <span class="menu-icon">☰</span>
        <span class="menu-text">Menu</span>
    </button>
    <div class="container">
        <div class="row">
            @include('users.layouts.sidenav')
            <div class="col-lg-9 col-md-12"> <!-- Improved column sizing -->
                <!-- User Profile Card with Dropdown -->
                @include('users.layouts.UserProfileCard')
                <div class="dashboard-content" style="margin-left: 0px !important;">
                    <div class="dashboard-content__header">
                        <h2 class="dashboard-content__title">My Requests</h2>
                        <p class="dashboard-content__desc">All your connection requests are listed here.</p>
                    </div>
                    
                    @if($myrequests->count() > 0) <!-- Fixed the empty check logic -->
                        <div class="alert alert-info" role="alert">
                            <strong>Info:</strong> You have {{ $myrequests->count() }} request(s).
                        </div>
                        
                        <div class="dashboard-content__body">
                            <div class="table-responsive">
                                <table class="table table-hover table-borderless">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="border-bottom">Package Name</th> <!-- Added Package Name -->
                                            <th class="border-bottom">Price</th>
                                            <th class="border-bottom">Speed</th>
                                            <th class="border-bottom">Remarks</th>
                                            <th class="border-bottom">Status</th>
                                            <th class="border-bottom text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($myrequests as $myrequest)
                                            <tr class="border-bottom align-middle">
                                                <td class="py-3">{{ $myrequest->package_name ?? 'N/A' }}</td>
                                                <td class="py-3">{{ number_format($myrequest->package_price) }} Taka</td> <!-- Formatted number -->
                                                <td class="py-3">{{ $myrequest->package_speed }} Mbps</td> <!-- Fixed MBPS to Mbps -->
                                                <td class="py-3">{{ $myrequest->remarks ?? 'No updates' }}</td>
                                                <td class="py-3">
                                                    <span class="badge bg-{{ $myrequest->status === 'Active' ? 'success' : 'warning' }}">
                                                        {{ $myrequest->status }}
                                                    </span>
                                                </td>
                                                <td class="py-3 text-end">
                                                    <div class="btn-group" role="group">
                                                        <a class="btn btn-sm btn-outline-secondary" href="{{ url('/package/home-internet') }}" >Change</a>
                                                        {{-- <button class="btn btn-sm btn-outline-danger">Remove</button> --}}
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning" role="alert">
                            <strong>Notice:</strong> You don't have any requests yet.
                        </div>
                    @endif
                    
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .toggle-sidebar-btn {
        display: none;
        position: fixed;
        top: 100px;
        left: 10px;
        z-index: 1000;
        background: #fff;
        border: 1px solid #ddd;
        padding: 8px 15px;
        border-radius: 4px;
        cursor: pointer;
    }
    
    .menu-icon {
        margin-right: 5px;
    }
    
    @media (max-width: 991.98px) {
        .toggle-sidebar-btn {
            display: block;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.querySelector('.user-sidenav'); // Adjust selector as needed
        
        toggleBtn.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
    });
</script>
@endsection