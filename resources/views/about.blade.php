@extends('layouts.app')

@section('title', 'About Us | Utegi Holdings')

@section('content')

    <!-- breadcrumb area start -->
    <section class="rs-breadcrumb-area rs-breadcrumb-one p-relative">
        <div class="rs-breadcrumb-bg" data-background="{{ asset('assets/images/bg/breadcrumb-bg-01.png') }}"></div>
        <div class="container">
            <div class="row">
                <div class="col-xxl-6 col-xl-8 col-lg-8">
                    <div class="rs-breadcrumb-content-wrapper">
                        <div class="rs-breadcrumb-title-wrapper">
                            <h1 class="rs-breadcrumb-title">About Us</h1>
                        </div>
                        <div class="rs-breadcrumb-menu">
                            <nav>
                                <ul>
                                    <li><span><a href="{{ route('home') }}">Home</a></span></li>
                                    <li><span>About Us</span></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb area end -->

    <!-- about area start (Vision & Mission) -->
    <section class="rs-about-area section-space rs-about-twelve">
        <div class="container">
            <div class="row g-5 justify-content-center section-title-space align-items-center">
                <div class="col-xxl-8 col-xl-9 col-lg-9">
                    <div class="rs-section-title-wrapper text-center">
                        <span class="rs-section-subtitle has-theme-yellow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="15" viewBox="0 0 11 15" fill="none"><path d="M3.14286 10L0 15L8.78104e-07 0L3.14286 5V10Z" fill="#EA5501"></path><path fill-rule="evenodd" clip-rule="evenodd" d="M6.28571 10L3.14286 15L3.14286 10L4.71428 7.5L3.14286 5L3.14286 0L6.28571 5L6.28571 10ZM6.28571 10L7.85714 7.5L6.28571 5V0L11 7.5L6.28571 15V10Z" fill="#EA5501"></path></svg>
                            Company Overview
                        </span>
                        <h2 class="rs-section-title rs-split-text-enable split-in-fade">Driving Tanzania's <br><span class="rs-theme-yellow">Mining Future</span></h2>
                    </div>
                </div>
            </div>
            <div class="row g-5">
                <!-- Mission Block -->
                <div class="col-xl-6 col-lg-6">
                    <div class="rs-about-wrapper">
                        <div class="rs-about-shape">
                            <img src="{{ asset('assets/images/shape/about-shape-06.png') }}" alt="shape">
                        </div>
                        <div class="rs-about-thumb">
                            <img src="{{ asset('assets/images/about/about-thumb-18.png') }}" alt="Mining Operations">
                        </div>
                        <div class="rs-about-content">
                            <h6 class="rs-about-title">Our Mission</h6>
                            <p>To create lasting value through responsible exploration, development, and production of mineral resources while promoting innovation and sustainability.</p>
                        </div>
                    </div>
                </div>
                <!-- Vision Block -->
                <div class="col-xl-6 col-lg-6">
                    <div class="rs-about-wrapper">
                        <div class="rs-about-shape">
                            <img src="{{ asset('assets/images/shape/about-shape-07.png') }}" alt="shape">
                        </div>
                        <div class="rs-about-thumb">
                            <img src="{{ asset('assets/images/about/about-thumb-19.png') }}" alt="Geological Exploration">
                        </div>
                        <div class="rs-about-content">
                            <h6 class="rs-about-title">Our Vision</h6>
                            <p>To be a globally trusted and pioneering mining and exploration company that responsibly transforms natural resources into sustainable value for generations.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about area end -->

    <!-- history area start (UHCL Journey) -->
    <section class="rs-history-area section-space rs-history-one">
        <div class="rs-history-bg-thumb" data-background="{{ asset('assets/images/bg/tab-bg-01.png') }}"></div>
        <div class="container">
            <div class="row g-5 justify-content-center section-title-space align-items-center">
                <div class="col-xxl-6 col-xl-6 col-lg-6">
                    <div class="rs-section-title-wrapper text-center">
                        <span class="rs-section-subtitle has-theme-yellow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="15" viewBox="0 0 11 15" fill="none"><path d="M3.14286 10L0 15L8.78104e-07 0L3.14286 5V10Z" fill="#EA5501"></path><path fill-rule="evenodd" clip-rule="evenodd" d="M6.28571 10L3.14286 15L3.14286 10L4.71428 7.5L3.14286 5L3.14286 0L6.28571 5L6.28571 10ZM6.28571 10L7.85714 7.5L6.28571 5V0L11 7.5L6.28571 15V10Z" fill="#EA5501"></path></svg>
                            Our History
                        </span>
                        <h2 class="rs-section-title rs-split-text-enable split-in-fade">Company Journey</h2>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-xxl-9 col-xl-10">
                    <div class="rs-history-tab-wrapper">
                        <div class="rs-history-tab">
                            <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pills-item-one-tab" data-bs-toggle="pill" data-bs-target="#pills-item-one" type="button" role="tab" aria-controls="pills-item-one" aria-selected="true">
                                        In 2022
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-item-two-tab" data-bs-toggle="pill" data-bs-target="#pills-item-two" type="button" role="tab" aria-controls="pills-item-two" aria-selected="false"> In 2023
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-item-three-tab" data-bs-toggle="pill" data-bs-target="#pills-item-three" type="button" role="tab" aria-controls="pills-item-three" aria-selected="false">
                                        2024
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-item-four-tab" data-bs-toggle="pill" data-bs-target="#pills-item-four" type="button" role="tab" aria-controls="pills-item-four" aria-selected="false">
                                        Future
                                    </button>
                                </li>
                            </ul>
                        </div>
                        <div class="rs-history-tab-content-wrapper">
                            <div class="tab-content rs-history-tab-anim" id="pills-tabContent">
                                <!-- 2022: License Acquisition -->
                                <div class="tab-pane fade show active" id="pills-item-one" role="tabpanel" aria-labelledby="pills-item-one-tab" tabindex="0">
                                    <div class="rs-history-tab-item">
                                        <div class="rs-history-tab-thumb">
                                            <img src="{{ asset('assets/images/logo.png') }}" alt="Inception">
                                        </div>
                                        <div class="rs-history-tab-content">
                                            <h5 class="rs-history-tab-title">Foundation & Licensing</h5>
                                            <p> Utegi Holdings Company Limited (UHCL) was established with a clear focus on strategic minerals. We secured our major prospecting license, marking the beginning of our journey in the Tanzanian mining sector. </p>
                                            <div class="rs-history-tab-list">
                                                <div class="rs-list-item">
                                                    <ul>
                                                        <li>Company Formation</li>
                                                        <li>Prospecting License No. 12114/2022</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- 2023: TLVGF -->
                                <div class="tab-pane fade" id="pills-item-two" role="tabpanel" aria-labelledby="pills-item-two-tab" tabindex="0">
                                    <div class="rs-history-tab-item">
                                        <div class="rs-history-tab-thumb">
                                            <img src="{{ asset('assets/images/history/history-thumb-01.png') }}" alt="Exploration">
                                        </div>
                                        <div class="rs-history-tab-content">
                                            <h5 class="rs-history-tab-title">Lake Victoria Gold Fields</h5>
                                            <p> We initiated extensive exploration activities in the Rorya District. Our team focused on identifying high-potential targets within the greenstone belts, laying the groundwork for future extraction. </p>
                                            <div class="rs-history-tab-list">
                                                <div class="rs-list-item">
                                                    <ul>
                                                        <li>TLVGF Exploration Start</li>
                                                        <li>Geological Surveying</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- 2024: KGP -->
                                <div class="tab-pane fade" id="pills-item-three" role="tabpanel" aria-labelledby="pills-item-three-tab" tabindex="0">
                                    <div class="rs-history-tab-item">
                                        <div class="rs-history-tab-thumb">
                                            <img src="{{ asset('assets/images/history/history-thumb-02.png') }}" alt="Development">
                                        </div>
                                        <div class="rs-history-tab-content">
                                            <h5 class="rs-history-tab-title">Kigosi Gold Project (KGP)</h5>
                                            <p> Significant progress at the Geita Region site. We moved from exploration to development planning, implementing technology-driven resource estimation and environmental impact assessments. </p>
                                            <div class="rs-history-tab-list">
                                                <div class="rs-list-item">
                                                    <ul>
                                                        <li>KGP Development Phase</li>
                                                        <li>Resource Estimation</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Future -->
                                <div class="tab-pane fade" id="pills-item-four" role="tabpanel" aria-labelledby="pills-item-four-tab" tabindex="0">
                                    <div class="rs-history-tab-item">
                                        <div class="rs-history-tab-thumb">
                                            <img src="{{ asset('assets/images/history/slider-img-1-1.jpg') }}" alt="Future">
                                        </div>
                                        <div class="rs-history-tab-content">
                                            <h5 class="rs-history-tab-title">Sustainable Expansion</h5>
                                            <p> Our roadmap includes full-scale production at KGP, expansion of our processing facilities, and deepening our commitment to community development and environmental restoration. </p>
                                            <div class="rs-history-tab-list">
                                                <div class="rs-list-item">
                                                    <ul>
                                                        <li>Full Production Target</li>
                                                        <li>Community Empowerment</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- history area start -->

    <!-- team area start -->
    {{-- <section class="rs-team-area section-space rs-team-one">
        <div class="container">
            <div class="row g-5 section-title-space align-items-center">
                <div class="col-xl-7 col-lg-7">
                    <div class="rs-section-title-wrapper">
                        <span class="rs-section-subtitle has-theme-yellow justify-content-start">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="15" viewBox="0 0 11 15" fill="none"><path d="M3.14286 10L0 15L8.78104e-07 0L3.14286 5V10Z" fill="#EA5501"></path><path fill-rule="evenodd" clip-rule="evenodd" d="M6.28571 10L3.14286 15L3.14286 10L4.71428 7.5L3.14286 5L3.14286 0L6.28571 5L6.28571 10ZM6.28571 10L7.85714 7.5L6.28571 5V0L11 7.5L6.28571 15V10Z" fill="#EA5501"></path></svg>
                            Leadership
                        </span>
                        <h2 class="rs-section-title">Meet Our Experts</h2>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-5">
                    <div class="rs-team-btn d-flex justify-content-lg-end">
                        <a class="rs-btn has-theme-yellow has-icon has-bg" href="{{ route('contact') }}">Join Our Team
                            <span class="icon-box">
                                <svg class="icon-first" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"></path></svg>
                                <svg class="icon-second" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"></path></svg>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="row g-5">
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="rs-team-item wow fadeInUp" data-wow-delay=".3s" data-wow-duration="1s">
                        <div class="rs-team-thumb has-clip">
                            <a href="#"><img src="{{ asset('assets/images/team/team-thumb-01.png') }}" alt="Team Member"></a>
                            <div class="rs-theme-social rs-team-social has-transparent">
                                <a href="#"><i class="ri-twitter-x-line"></i></a>
                                <a href="#"><i class="ri-facebook-fill"></i></a>
                                <a href="#"><i class="ri-linkedin-fill"></i></a>
                            </div>
                        </div>
                        <div class="rs-team-content-wrapper">
                            <div class="rs-team-content-box">
                                <h5 class="rs-team-title"><a href="#">Fanuel M.</a></h5>
                                <span class="rs-team-designation">Managing Director</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="rs-team-item wow fadeInUp" data-wow-delay=".5s" data-wow-duration="1s">
                        <div class="rs-team-thumb has-clip">
                            <a href="#"> <img src="{{ asset('assets/images/team/team-thumb-02.png') }}" alt="Team Member"></a>
                            <div class="rs-theme-social rs-team-social has-transparent">
                                <a href="#"><i class="ri-twitter-x-line"></i></a>
                                <a href="#"><i class="ri-facebook-fill"></i></a>
                                <a href="#"><i class="ri-linkedin-fill"></i></a>
                            </div>
                        </div>
                        <div class="rs-team-content-wrapper">
                            <div class="rs-team-content-box">
                                <h5 class="rs-team-title"><a href="#">Sarah J.</a></h5>
                                <span class="rs-team-designation">Head of Operations</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="rs-team-item wow fadeInUp" data-wow-delay=".7s" data-wow-duration="1s">
                        <div class="rs-team-thumb has-clip">
                            <a href="#"><img src="{{ asset('assets/images/team/team-thumb-03.png') }}" alt="Team Member"></a>
                            <div class="rs-theme-social rs-team-social has-transparent">
                                <a href="#"><i class="ri-twitter-x-line"></i></a>
                                <a href="#"><i class="ri-facebook-fill"></i></a>
                                <a href="#"><i class="ri-linkedin-fill"></i></a>
                            </div>
                        </div>
                        <div class="rs-team-content-wrapper">
                            <div class="rs-team-content-box">
                                <h5 class="rs-team-title"><a href="#">David K.</a></h5>
                                <span class="rs-team-designation">Chief Geologist</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
    <!-- team area end -->

    <!-- counter area start -->
    <section class="rs-counter-area rs-counter-one section-space-top has-space p-relative z-index-1">
        <div class="rs-counter-bg-thumb" data-background="{{ asset('assets/images/bg/counter-bg-01.png') }}"></div>
        <div class="container">
            <div class="row g-5 justify-content-center section-title-space align-items-center">
                <div class="col-xxl-6 col-xl-7 col-lg-7">
                    <div class="rs-section-title-wrapper text-center">
                        <span class="rs-section-subtitle has-theme-yellow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="15" viewBox="0 0 11 15" fill="none"><path d="M3.14286 10L0 15L8.78104e-07 0L3.14286 5V10Z" fill="#EA5501"></path><path fill-rule="evenodd" clip-rule="evenodd" d="M6.28571 10L3.14286 15L3.14286 10L4.71428 7.5L3.14286 5L3.14286 0L6.28571 5L6.28571 10ZM6.28571 10L7.85714 7.5L6.28571 5V0L11 7.5L6.28571 15V10Z" fill="#EA5501"></path></svg>
                            Achievement
                        </span>
                        <h2 class="rs-section-title rs-split-text-enable split-in-fade">Company Growth</h2>
                    </div>
                </div>
            </div>
            <div class="row g-5">
                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
                    <div class="rs-counter-item">
                        <div class="rs-counter-inner">
                            <div class="rs-counter-number-wrapper">
                                <span class="rs-counter-number odometer" data-count="1">0</span>
                                <span class="prefix">+</span>
                            </div>
                            <span class="rs-counter-title">Active Licenses</span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
                    <div class="rs-counter-item">
                        <div class="rs-counter-inner">
                            <div class="rs-counter-number-wrapper">
                                <span class="rs-counter-number odometer" data-count="2">0</span>
                                <span class="prefix">+</span>
                            </div>
                            <span class="rs-counter-title">Major Projects</span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
                    <div class="rs-counter-item">
                        <div class="rs-counter-inner">
                            <div class="rs-counter-number-wrapper">
                                <span class="rs-counter-number odometer" data-count="100">0</span>
                                <span class="prefix">%</span>
                            </div>
                            <span class="rs-counter-title">Safety Record</span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
                    <div class="rs-counter-item">
                        <div class="rs-counter-inner">
                            <div class="rs-counter-number-wrapper">
                                <span class="rs-counter-number odometer" data-count="50">0</span>
                                <span class="prefix">+</span>
                            </div>
                            <span class="rs-counter-title">Team Members</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- counter area end -->

    <!-- progress area start -->
    <section class="rs-progress-area rs-progress-one has-space section-space-bottom">
        <div class="container">
            <div class="row g-5">
                <div class="col-xl-6 col-lg-6">
                    <div class="rs-progress-wrapper">
                        <div class="rs-progress-bg-thumb" data-background="{{ asset('assets/images/progress/progress-thumb-02.png') }}"> </div>
                        <div class="rs-progress-content">
                            <span class="rs-progress-subtitle">Start Your Project </span>
                            <h3 class="rs-progress-title">Unlocking the value of strategic minerals in Tanzania.</h3>
                            <div class="rs-progress-btn">
                                <a class="rs-btn has-theme-yellow has-icon has-bg" href="{{ route('contact') }}">Partner With Us
                                    <span class="icon-box">
                                        <svg class="icon-first" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"></path></svg>
                                        <svg class="icon-second" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"></path></svg>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6">
                    <div class="rs-progress-thumb">
                        <img src="{{ asset('assets/images/progress/progress-bar-thumb-02.png') }}" alt="Mining Operations">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- progress area end -->

@endsection
