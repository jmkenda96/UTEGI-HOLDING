@extends('layouts.app')

@section('title', 'Partnerships & Investment | Utegi Holdings')

@section('content')

    <section class="rs-breadcrumb-area rs-breadcrumb-one p-relative">
        <div class="rs-breadcrumb-bg" data-background="{{ asset('assets/images/bg/breadcrumb-bg-01.png') }}"></div>
        <div class="container">
            <div class="row">
                <div class="col-xxl-6 col-xl-8 col-lg-8">
                    <div class="rs-breadcrumb-content-wrapper">
                        <div class="rs-breadcrumb-title-wrapper">
                            <h1 class="rs-breadcrumb-title">Strategic Collaboration</h1>
                        </div>
                        <div class="rs-breadcrumb-menu">
                            <nav>
                                <ul>
                                    <li><span><a href="{{ route('home') }}">Home</a></span></li>
                                    <li><span>Partnerships</span></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rs-about-area section-space">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="rs-about-thumb">
                        <img src="{{ asset('assets/images/about/investment-thumb.jpg') }}" alt="Investment" class="rounded shadow-lg">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="rs-section-title-wrapper">
                        <span class="rs-section-subtitle has-theme-yellow">Invest in Excellence</span>
                        <h2 class="rs-section-title">Driving Growth in Tanzania’s Mining Sector</h2>
                        <p class="descrip fs-5">Utegi Holdings is committed to unlocking the vast mineral potential of the Lake Victoria Gold Fields. We offer a platform for partners to participate in high-value extraction projects backed by transparent operations and geological certainty.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rs-service-area section-space bg-light">
        <div class="container">
            <div class="row justify-content-center section-title-space">
                <div class="col-xxl-8 text-center">
                    <div class="rs-section-title-wrapper">
                        <span class="rs-section-subtitle has-theme-yellow">Who We Work With</span>
                        <h2 class="rs-section-title">A Collaborative Ecosystem</h2>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-xl-3 col-md-6">
                    <div class="rs-service-item text-center p-5 bg-white shadow-sm border-bottom border-warning border-3 rounded wow fadeInUp" data-wow-delay=".1s">
                        <div class="rs-service-icon mb-4">
                            <i class="fas fa-chart-line fa-3x text-warning"></i>
                        </div>
                        <h4 class="rs-service-title">Investors</h4>
                        <p>Capital partners seeking exposure to verified gold projects with robust ROI and ethical oversight.</p>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="rs-service-item text-center p-5 bg-white shadow-sm border-bottom border-warning border-3 rounded wow fadeInUp" data-wow-delay=".2s">
                        <div class="rs-service-icon mb-4">
                            <i class="fas fa-microchip fa-3x text-warning"></i>
                        </div>
                        <h4 class="rs-service-title">Technology Partners</h4>
                        <p>Innovators in remote sensing, 3D modeling, and eco-friendly mineral processing technologies.</p>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="rs-service-item text-center p-5 bg-white shadow-sm border-bottom border-warning border-3 rounded wow fadeInUp" data-wow-delay=".3s">
                        <div class="rs-service-icon mb-4">
                            <i class="fas fa-truck-monster fa-3x text-warning"></i>
                        </div>
                        <h4 class="rs-service-title">Service Providers</h4>
                        <p>Specialists in heavy machinery, logistics, and site engineering to enhance our operational capacity.</p>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="rs-service-item text-center p-5 bg-white shadow-sm border-bottom border-warning border-3 rounded wow fadeInUp" data-wow-delay=".4s">
                        <div class="rs-service-icon mb-4">
                            <i class="fas fa-landmark fa-3x text-warning"></i>
                        </div>
                        <h4 class="rs-service-title">Institutions</h4>
                        <p>Regulatory and governmental bodies ensuring compliance, community development, and national growth.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rs-why-choose-area section-space">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="rs-section-title-wrapper mb-40">
                        <h2 class="rs-section-title">Why Partner With Utegi?</h2>
                    </div>
                    <div class="rs-choose-list-wrapper">
                        <div class="d-flex align-items-start mb-4">
                            <div class="icon me-3 mt-1"><i class="fas fa-check-circle text-warning fa-lg"></i></div>
                            <div>
                                <h5>Strategic Location</h5>
                                <p>Operational dominance in the gold-rich Lake Victoria Greenstone Belt.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-4">
                            <div class="icon me-3 mt-1"><i class="fas fa-check-circle text-warning fa-lg"></i></div>
                            <div>
                                <h5>Ethical Sourcing</h5>
                                <p>Commitment to sustainable practices and Zero-Harm operational standards.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-4">
                            <div class="icon me-3 mt-1"><i class="fas fa-check-circle text-warning fa-lg"></i></div>
                            <div>
                                <h5>Transparent Data</h5>
                                <p>Geological data transparency for all institutional and investment partners.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="p-5 bg-dark text-white rounded shadow-lg">
                        <h3 class="mb-4">Partner Inquiry</h3>
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        @if(session('failure'))
                            <div class="alert alert-danger">
                                {{ session('failure') }}
                            </div>
                        @endif
                        <form action="{{ route('partner-store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <input type="text" name="name" class="form-control bg-transparent text-white border-secondary" style="background-color: #fff !important;" placeholder="Your Name" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" name="email" class="form-control bg-transparent text-white border-secondary" style="background-color: #fff !important;" placeholder="Official Email" required>
                            </div>
                            <div class="mb-3">
                                <select name="type" class="form-select bg-transparent text-white border-secondary" style="background-color: #fff !important;">
                                    <option class="text-dark" value="investment">Investment Interest</option>
                                    <option class="text-dark" value="tech">Technology Partnership</option>
                                    <option class="text-dark" value="service">Service Provider</option>
                                    <option class="text-dark" value="government">Government/Institutional</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <textarea name="message" class="form-control bg-transparent text-dark border-secondary" style="background-color: #fff !important;" rows="4" placeholder="Briefly describe your proposal"></textarea>
                            </div>
                            <button type="submit" class="btn btn-warning w-100 fw-bold py-3">Submit Proposal</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
