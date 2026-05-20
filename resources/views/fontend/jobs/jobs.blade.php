@section('style')
<style>
    /* ---------------------------------
   1. Career Company Header Card
   (Styles for image 1)
------------------------------------ */
.company-info-card {
    background-color: #ffffff;
    border: 1px solid #e0e0e0;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
}

.company-logo-title {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
}

.company-logo {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    margin-right: 20px;
    border: 1px solid #eee;
    object-fit: contain;
}

.company-name {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 5px;
}

.company-location {
    font-size: 16px;
    color: #555;
}
.company-location i {
    margin-right: 5px;
    color: var(--theme-color, #007bff); /* Use your site's theme color */
}

.company-description {
    font-size: 16px;
    line-height: 1.7;
    color: #333;
}

.company-contact-info {
    background-color: #f9f9f9;
    padding: 25px;
    border-radius: 8px;
    border: 1px solid #eee;
}
.company-contact-info strong {
    font-size: 18px;
    margin-bottom: 10px;
    display: block;
}
.company-contact-info p {
    font-size: 16px;
    margin-bottom: 10px;
}
.company-contact-info ul {
    list-style: none;
    padding: 0;
    margin: 0 0 20px 0;
}
.company-contact-info li {
    font-size: 16px;
    color: #333;
    margin-bottom: 8px;
}
.company-contact-info li i {
    margin-right: 8px;
    width: 20px;
    text-align: center;
    color: var(--theme-color, #007bff);
}
.company-contact-info .theme-btn.secondary-btn {
    background-color: #eef;
    color: var(--theme-color, #007bff);
    border: 1px solid var(--theme-color, #007bff);
    width: 100%;
    text-align: center;
}
.company-contact-info .theme-btn.secondary-btn:hover {
    background-color: var(--theme-color, #007bff);
    color: #fff;
}


/* ---------------------------------
   2. Open Job List
   (Styles for image 2)
------------------------------------ */
.job-list-container {
    background-color: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    border: 1px solid #e9ecef;
}

.job-list-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 25px 30px;
    border-bottom: 1px solid #e9ecef;
    transition: background-color 0.3s ease;
}

.job-list-item:last-child {
    border-bottom: none;
}

.job-list-item:hover {
    background-color: #fcfcfc;
}

.job-item-details {
    flex: 2; /* Takes more space */
}

.job-title {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 8px;
    color: #212529;
}

.job-meta-info span {
    font-size: 15px;
    color: #6c757d;
    margin-right: 20px;
}
.job-meta-info span i {
    margin-right: 6px;
    color: #888;
}

.job-item-meta {
    flex: 1; /* Takes middle space */
    display: flex;
    flex-direction: column;
    text-align: left;
    padding-left: 20px;
}

.job-deadline {
    font-size: 16px;
    font-weight: 500;
    color: #333;
    margin-bottom: 5px;
}
.job-deadline i {
    color: #dc3545; /* Red for deadline */
    margin-right: 5px;
}

.job-vacancies {
    font-size: 15px;
    color: #6c757d;
}

.job-item-apply {
    flex: 0 0 150px; /* Fixed width for the button */
    text-align: right;
}

/* Make it responsive */
@media (max-width: 991px) {
    .job-list-item {
        flex-direction: column;
        align-items: flex-start;
        padding: 20px;
    }
    .job-item-meta {
        padding-left: 0;
        margin-top: 15px;
        margin-bottom: 15px;
    }
    .job-item-apply {
        width: 100%;
        text-align: left;
    }
    .job-item-apply .theme-btn {
        width: 100%;
        text-align: center;
    }
    .company-info-card .row > div {
        margin-bottom: 20px;
    }
}
</style>
@endsection
@extends('layouts.web.master')

{{-- 
    PART 1: OPTIMIZED SEO 
    I have rewritten all meta tags to focus on "careers" and "jobs" 
    at Dhaka Fiber Net Ltd., which is much better for SEO.
--}}
@section('title', 'Career Opportunities | Dhaka Fiber Net Ltd.')

@section('metatag')
    <meta name="title" content="Careers at Dhaka Fiber Net Ltd. | Join Our Team in Dhaka">
    <meta name="description" content="Explore exciting career opportunities at Dhaka Fiber Net Ltd., a leading ISP in Bangladesh. We're hiring! Find open job positions in IT, networking, support, and more.">
    <meta name="keywords" content="Dhaka Fiber Net Ltd. jobs, ISP jobs in Bangladesh, careers at Dhaka Fiber Net, networking jobs Dhaka, IT careers Bangladesh, job circular Dhaka, Dhaka Fiber Net careers">

    <meta property="og:title" content="Careers at Dhaka Fiber Net Ltd. | Join Our Team">
    <meta property="og:description" content="Looking for a career in the ISP industry? Join Dhaka Fiber Net Ltd. in Dhaka. See our open positions and apply today.">
    <meta property="og:image" content="{{ asset('assets/images/seo/career_og_image.png') }}"> {{-- RECOMMENDATION: Create a new OG image for this page --}}
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="Dhaka Fiber Net Ltd.">
    <meta property="og:locale" content="en_US"> {{-- Use en_US for wider compatibility, or en_BD --}}
    <meta property="og:type" content="website">

    <meta itemprop="title" content="Careers at Dhaka Fiber Net Ltd. | Join Our Team in Dhaka">
    <meta itemprop="description" content="Explore exciting career opportunities at Dhaka Fiber Net Ltd., a leading ISP in Bangladesh. We're hiring! Find open job positions in IT, networking, support, and more.">
    <meta itemprop="image" content="{{ asset('assets/images/seo/career_og_image.png') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Careers at Dhaka Fiber Net Ltd. | Join Our Team">
    <meta name="twitter:description" content="Looking for a career in the ISP industry? Join Dhaka Fiber Net Ltd. in Dhaka. See our open positions and apply today.">
    <meta name="twitter:site" content="@dfnbd_net"> {{-- Make sure this is your correct Twitter handle --}}
    <meta name="twitter:creator" content="@dfnbd_net">
    <meta name="twitter:image" content="{{ asset('assets/images/seo/career_og_image.png') }}">
@endsection

@section('content')

{{-- This is your existing page header --}}
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Career</h2>
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Career</span></li>
        </ul>
    </div>
</section>

{{-- 
    PART 2: NEW COMPANY HEADER 
    This is inspired by your first image (Brain Station 23 header).
--}}
<section class="career-about-section section-padding pt-5 pb-0">
    <div class="container">
        <div class="company-info-card">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="company-info-content">
                        <div class="company-logo-title">
                            {{-- Add your logo here --}}
                            <img src="https://dfninternet.com/assets/images/logo/DFN_Internet.png" alt="Dhaka Fiber Net Ltd. Logo" class="company-logo">
                            <div>
                                <h2 class="company-name">Dhaka Fiber Net Ltd.</h2>
                                <span class="company-location"><i class="fa fa-map-marker-alt"></i> Dhaka, Bangladesh</span>
                            </div>
                        </div>
                        <p class="company-description">
                            As a Team member, you are a vital part of the company. We are committed to providing our team members an opportunity to build their careers while working in an environment that encourages innovation, learning and personal growth.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="company-contact-info">
                        <strong>Have questions or need assistance?</strong>
                        <p>Contact Us:</p>
                        <ul>
                            <li> <strong>Email:</strong> <span>career@dfninternet.com</span></li> {{-- UPDATE THIS EMAIL --}}
                            <li> <strong>Phone:</strong> <span>09611688988</span></li> {{-- UPDATE THIS PHONE --}}
                        </ul>
                        <a href="{{ url('/about') }}" class="theme-btn secondary-btn">Explore About us</a> {{-- Assuming you have an 'about-us' route --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="job-list-section section-padding">
    <div class="container mt-4 mb-5">
        <div class="section-title text-center">
            <h2 class="wow fadeInUp" data-wow-delay=".3s">Open Job Positions</h2>
        </div>
        
        <div class="job-list-container wow fadeInUp" data-wow-delay=".5s">
            @forelse ($jobs as $job)
                <div class="job-list-item">
                    <div class="job-item-details">
                        <h3 class="job-title">{{ $job->title }}</h3>
                        <div class="job-meta-info">
                            <span><i class="fa fa-building"></i> Dhaka Fiber Net Ltd.</span>
                            <span><i class="fa fa-map-marker-alt"></i> Dhaka, Bangladesh</span>
                        </div>
                    </div>
                    <div class="job-item-meta">
                        <span class="job-deadline"><i class="fa fa-calendar-times"></i> {{ \Carbon\Carbon::parse($job->deadline)->format('d M, Y') }}</span>
                        
                        {{-- 
                            IMPORTANT: Your old code did not have 'vacancies'.
                            I added it based on your example. You must add `$job->vacancies`
                            to your database and controller query for this to work.
                        --}}
                        <span class="job-vacancies">No. of vacancies: {{ $job->vacancies ?? 1 }}</span>
                    </div>
                    <div class="job-item-apply">
                        <a href="{{ route('jobs.details', $job->slug) }}" class="theme-btn">Apply Now</a>
                    </div>
                </div>
            @empty
                <div class="job-list-item text-center">
                    <p>There are currently no open positions. Please check back later.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection