@extends('layouts.web.master')
@section('title', 'Corporate Clients')
@section('style')
<style>
    .clients-section {
        padding: 80px 0;
        background-color: #f9f9f9;
    }
    
    .clients-header {
        text-align: center;
        margin-bottom: 50px;
    }
    
    .clients-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 30px;
        align-items: center;
    }
    
    .client-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        height: 150px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .client-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .client-card::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #1C3F22, #3492e9);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }
    
    .client-card:hover::before {
        transform: scaleX(1);
    }
    
    .client-logo {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        filter: grayscale(50%);
        opacity: 0.7;
        transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        transform: scale(0.95);
    }
    
    .client-card:hover .client-logo {
        filter: grayscale(0%) contrast(1) brightness(1);
        opacity: 1;
        transform: scale(1.05);
        animation: logoPop 0.6s ease-out;
    }
    
    .section-title {
        font-size: 2.5rem;
        margin-bottom: 15px;
        color: #333;
    }
    
    .section-subtitle {
        color: #666;
        font-size: 1.1rem;
        max-width: 700px;
        margin: 0 auto;
    }
    
    @media (max-width: 768px) {
        .clients-grid {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 20px;
        }
        
        .client-card {
            height: 120px;
            padding: 15px;
        }
    }
</style>
@endsection

@section('content')
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Our Valued Clients</h2>
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Corporate Clients</span></li>
        </ul>
    </div>
</section>

<section class="clients-section">
    <div class="container">
        <div class="clients-header">
            <h2 class="section-title">Trusted By Corporate Patners</h2>
        </div>
        
        <div class="clients-grid">
            @foreach ($clients as $client)
            <div class="client-card wow fadeInUp" data-wow-delay="{{ $loop->index * 50 }}ms" title="">
                <img src="{{ asset('assets/images/clients/'.$client->image) }}" alt="{{ $client->name }}" class="client-logo">
            </div>
            @endforeach
        </div>
                
        <div class="clients-header pt-5">
            <p class="section-subtitle">We're proud to partner with these outstanding organizations who trust us to deliver exceptional results.</p>
        </div>
    </div>
</section>
@endsection