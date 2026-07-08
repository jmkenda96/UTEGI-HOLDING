@extends('layouts.app')

@section('title', 'Operations | Utegi Holdings')

@section('content')

    <section class="rs-breadcrumb-area rs-breadcrumb-one p-relative">
        <div class="rs-breadcrumb-bg" data-background="{{ asset('assets/images/bg/breadcrumb-bg-01.png') }}"></div>
        <div class="container">
            <div class="row">
                <div class="col-xxl-6 col-xl-8 col-lg-8">
                    <div class="rs-breadcrumb-content-wrapper">
                        <div class="rs-breadcrumb-title-wrapper">
                            <h1 class="rs-breadcrumb-title">Operational Excellence</h1>
                        </div>
                        <div class="rs-breadcrumb-menu">
                            <nav>
                                <ul>
                                    <li><span><a href="{{ route('home') }}">Home</a></span></li>
                                    <li><span>Operations</span></li>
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
            <div class="row g-5 justify-content-center">
                <div class="col-xxl-8 col-xl-9 col-lg-10">
                    <div class="rs-section-title-wrapper text-center">
                        <span class="rs-section-subtitle has-theme-yellow">
                            <i class="fas fa-microscope me-2"></i> Our Methodology
                        </span>
                        <h2 class="rs-section-title rs-split-text-enable split-in-fade">Precision in Every Ounce</h2>
                        <p class="descrip fs-5">At Utegi Holdings, our operations are defined by a systematic approach that balances high-yield extraction with environmental stewardship. We integrate advanced geological data with seasoned engineering to turn potential into performance.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rs-elements-work-process-area section-space-bottom rs-work-step-two has-theme-yellow-two">
        <div class="container">
            <div class="row justify-content-center section-title-space">
                <div class="col-xxl-8 col-xl-9 col-lg-9">
                    <div class="rs-section-title-wrapper text-center">
                        <span class="rs-section-subtitle has-theme-yellow">Workflow</span>
                        <h2 class="rs-section-title">The Mining Lifecycle</h2>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-xl-11">
                    <div class="rs-work-process-content-wrapper">
                        <div class="rs-work-step-wrapper">
                            <div class="rs-work-step-item wow fadeInUp" data-wow-delay=".2s">
                                <span class="rs-work-step-number">01</span>
                                <h5 class="rs-work-step-title">Exploration</h5>
                                <div class="rs-work-step-descrip">
                                    <p>Detailed geological surveys and soil sampling to map high-potential mineralized zones.</p>
                                </div>
                            </div>
                            <div class="rs-work-step-item wow fadeInUp" data-wow-delay=".4s">
                                <span class="rs-work-step-number">02</span>
                                <h5 class="rs-work-step-title">Planning</h5>
                                <div class="rs-work-step-descrip">
                                    <p>Comprehensive feasibility studies and mine design centered on safety and efficiency.</p>
                                </div>
                            </div>
                            <div class="rs-work-step-item wow fadeInUp" data-wow-delay=".6s">
                                <span class="rs-work-step-number">03</span>
                                <h5 class="rs-work-step-title">Extraction</h5>
                                <div class="rs-work-step-descrip">
                                    <p>Controlled blasting and excavation using modern fleet management for optimal ore recovery.</p>
                                </div>
                            </div>
                            <div class="rs-work-step-item wow fadeInUp" data-wow-delay=".8s">
                                <span class="rs-work-step-number">04</span>
                                <h5 class="rs-work-step-title">Refining</h5>
                                <div class="rs-work-step-descrip">
                                    <p>Processing through state-of-the-art plants to ensure the highest purity and quality control.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rs-elements-work-process-area section-space rs-work-step-one has-different-style bg-light">
        <div class="container">
            <div class="row g-5 justify-content-center section-title-space">
                <div class="col-xxl-8 col-xl-9 col-lg-9">
                    <div class="rs-section-title-wrapper text-center">
                        <span class="rs-section-subtitle has-theme-yellow">Infrastructure</span>
                        <h2 class="rs-section-title">Core Operational Pillars</h2>
                    </div>
                </div>
            </div>
            <div class="rs-work-step-wrapper">
                <div class="row g-4">
                    <div class="col-xl-4 col-md-6">
                        <div class="rs-work-step-item shadow-sm bg-white p-4 rounded wow fadeInUp" data-wow-delay=".1s">
                            <div class="rs-work-step-icon mb-3">
                                <i class="fas fa-map-marked-alt fa-3x text-warning"></i>
                            </div>
                            <h5 class="rs-work-step-title">Advanced Geology</h5>
                            <div class="rs-work-step-descrip">
                                <p>We utilize remote sensing and 3D geological modeling to minimize exploration risk and maximize accuracy in deposit mapping.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="rs-work-step-item shadow-sm bg-white p-4 rounded wow fadeInUp" data-wow-delay=".3s">
                            <div class="rs-work-step-icon mb-3">
                                <i class="fas fa-drafting-compass fa-3x text-warning"></i>
                            </div>
                            <h5 class="rs-work-step-title">Strategic Engineering</h5>
                            <div class="rs-work-step-descrip">
                                <p>Our engineering team designs mine sites that prioritize structural integrity and logistical flow for 24/7 operations.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="rs-work-step-item shadow-sm bg-white p-4 rounded wow fadeInUp" data-wow-delay=".5s">
                            <div class="rs-work-step-icon mb-3">
                                <i class="fas fa-hard-hat fa-3x text-warning"></i>
                            </div>
                            <h5 class="rs-work-step-title">Safety & Fleet</h5>
                            <div class="rs-work-step-descrip">
                                <p>Operational success is anchored in our Zero-Harm policy, supported by regular maintenance of our heavy machinery fleet.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rs-brand-area section-space rs-brand-two has-theme-yellow border-top">
        <div class="container">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-5">
                        <div class="rs-section-title-wrapper">
                            <span class="rs-section-subtitle" style="color: #c13a27 !important; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">Future-Ready</span>
                            <h2 class="rs-section-title mb-20">Strategic Growth</h2>
                            <p class="descrip">We are continuously upgrading our processing plants and expanding our operational footprint to meet increasing global demand.</p>
                            <a href="{{ route('partnerships') }}" class="btn mt-3 rounded-pill px-4 text-white" style="background-color: #c13a27; border: none;">Inquire About Partnerships</a>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="p-4 border rounded shadow-sm text-center bg-white">
                                    <h3 class="fw-bold mb-1" style="color: #c13a27;">100%</h3>
                                    <p class="text-muted mb-0">Tanzanian Owned</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-4 border rounded shadow-sm text-center bg-white">
                                    <h3 class="fw-bold mb-1" style="color: #c13a27;">Modern</h3>
                                    <p class="text-muted mb-0">Processing Plants</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-4 border rounded shadow-sm text-center bg-white">
                                    <h3 class="fw-bold mb-1" style="color: #c13a27;">Ethical</h3>
                                    <p class="text-muted mb-0">Sourcing Standards</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-4 border rounded shadow-sm text-center bg-white">
                                    <h3 class="fw-bold mb-1" style="color: #c13a27;">Strategic</h3>
                                    <p class="text-muted mb-0">Mineral Reserves</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>

@endsection
