@extends('layouts.app')

@section('title', 'Strategic Projects | Utegi Holdings')

@section('content')

    <section class="rs-breadcrumb-area rs-breadcrumb-one p-relative">
        <div class="rs-breadcrumb-bg" data-background="{{ asset('assets/images/bg/breadcrumb-bg-01.png') }}"></div>
        <div class="container">
            <div class="row">
                <div class="col-xxl-6 col-xl-8 col-lg-8">
                    <div class="rs-breadcrumb-content-wrapper">
                        <div class="rs-breadcrumb-title-wrapper">
                            <h1 class="rs-breadcrumb-title">Our Project Portfolio</h1>
                        </div>
                        <div class="rs-breadcrumb-menu">
                            <nav>
                                <ul>
                                    <li><span><a href="{{ route('home') }}">Home</a></span></li>
                                    <li><span>Strategic Projects</span></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rs-project-intro section-space">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="rs-section-title-wrapper">
                        <span class="rs-section-subtitle has-theme-yellow">Tanzania's Mineral Belt</span>
                        <h2 class="rs-section-title">Mapping Potential into Production</h2>
                        <p class="descrip fs-5">We focus our efforts on the most prolific gold-producing regions in East Africa. Our current portfolio includes flagship extraction sites and high-priority exploration targets within the Archaean Greenstone Belts.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rs-project-details-area section-space-bottom">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="rs-project-thumb p-relative">
                        <img src="{{ asset('assets/images/history/history-thumb-02.png') }}" alt="Kigosi Gold Project" class="rounded shadow-lg w-100">
                        <div class="rs-project-location-tag bg-warning text-dark p-3 rounded shadow position-absolute bottom-0 start-0 m-4">
                            <i class="fas fa-map-marker-alt me-2"></i> <strong>Region:</strong> Geita, Tanzania
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="rs-project-content">
                        <h3 class="display-6 fw-bold mb-3">Kigosi Gold Project (KGP)</h3>
                        <p class="mb-4">KGP is our primary extraction asset. Located in the world-renowned Geita Region, this project leverages modern open-pit techniques and advanced processing to maintain a consistent output of high-purity gold.</p>
                        <ul class="list-unstyled mb-4">
                            <li class="mb-2"><i class="fas fa-check text-warning me-2"></i> <strong>Phase:</strong> Active Gold Extraction</li>
                            <li class="mb-2"><i class="fas fa-check text-warning me-2"></i> <strong>Technology:</strong> Optimized Leach Circuit Processing</li>
                            <li class="mb-2"><i class="fas fa-check text-warning me-2"></i> <strong>Workforce:</strong> 200+ Local & Expert Staff</li>
                        </ul>
                        <div class="rs-project-stats d-flex gap-4 p-4 bg-light rounded">
                            <div>
                                <span class="d-block h4 fw-bold text-warning mb-0">Active</span>
                                <small class="text-muted">Status</small>
                            </div>
                            <div class="border-start ps-4">
                                <span class="d-block h4 fw-bold text-warning mb-0">High-Yield</span>
                                <small class="text-muted">Output Category</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rs-project-details-area section-space-bottom">
        <div class="container">
            <div class="row align-items-center g-5 flex-lg-row-reverse">
                <div class="col-lg-7">
                    <div class="rs-project-thumb p-relative">
                        <img src="{{ asset('assets/images/history/history-thumb-10.jpg') }}" alt="Lake Victoria Exploration" class="rounded shadow-lg w-100">
                        <div class="rs-project-location-tag bg-warning text-dark p-3 rounded shadow position-absolute bottom-0 end-0 m-4">
                            <i class="fas fa-binoculars me-2"></i> <strong>Focus:</strong> Northern Greenstone Belts
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="rs-project-content">
                        <h3 class="display-6 fw-bold mb-3">Lake Victoria Gold Fields</h3>
                        <p class="mb-4">Our exploration division is currently mapping extensive tracts in the Northern Tanzania Greenstone Belts. Using geophysical data and 3D modeling, we are identifying the next generation of high-potential deposits.</p>
                        <ul class="list-unstyled mb-4">
                            <li class="mb-2"><i class="fas fa-search text-warning me-2"></i> <strong>Phase:</strong> Advanced Exploration</li>
                            <li class="mb-2"><i class="fas fa-search text-warning me-2"></i> <strong>Methods:</strong> RC Drilling & Soil Geochemistry</li>
                            <li class="mb-2"><i class="fas fa-search text-warning me-2"></i> <strong>Area:</strong> Northern Tanzania Greenstone</li>
                        </ul>
                        <div class="p-4 border-start border-warning border-4 bg-light rounded">
                            <p class="fst-italic mb-0">"Our exploration in the Lake Victoria region is focused on defining structural controls on gold mineralization to secure long-term resource growth."</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rs-cta-area section-space bg-dark text-white">
        <div class="container text-center">
            <h2 class="mb-3">Explore More Opportunities</h2>
            <p class="mb-4 mx-auto" style="max-width: 600px;">We are continuously evaluating new tenements and strategic acquisitions. Stay updated with our progress or inquire about specific project data.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('contact') }}" class="btn btn-warning px-4 py-3 fw-bold rounded-pill">Request Technical Data</a>
                <a href="{{ route('about') }}" class="btn btn-outline-light px-4 py-3 fw-bold rounded-pill">Our History</a>
            </div>
        </div>
    </section>

@endsection
