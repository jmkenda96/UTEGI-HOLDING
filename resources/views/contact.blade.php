@extends('layouts.app')

@section('title', 'Contact Us | Utegi Holdings')

@section('content')

    <section class="rs-breadcrumb-area rs-breadcrumb-one p-relative">
        <div class="rs-breadcrumb-bg" data-background="{{ asset('assets/images/bg/breadcrumb-bg-01.png') }}"></div>
        <div class="container">
            <div class="row">
                <div class="col-xxl-6 col-xl-8 col-lg-8">
                    <div class="rs-breadcrumb-content-wrapper">
                        <div class="rs-breadcrumb-title-wrapper">
                            <h1 class="rs-breadcrumb-title">Contact Us</h1>
                        </div>
                        <div class="rs-breadcrumb-menu">
                            <nav>
                                <ul>
                                    <li><span><a href="{{ route('home') }}">Home</a></span></li>
                                    <li><span>Contact</span></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rs-contact-info-area section-space">
        <div class="container">
            <div class="row g-4">
                <div class="col-xl-4 col-md-6">
                    <div class="rs-contact-info-item shadow-sm p-5 border-bottom border-warning border-3 rounded text-center h-100">
                        <div class="icon mb-4">
                            <i class="fas fa-building fa-3x" style="color: #091c3d;"></i>
                        </div>
                        <h4 class="mb-3">Headquarters</h4>
                        <p class="mb-0">Derm Plaza, 5th Floor, New Bagamoyo Road</p>
                        <p>Plot 18, Block 45A, Makumbusho – Kijitonyama</p>
                        <p><strong>Dar es Salaam, Tanzania</strong></p>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="rs-contact-info-item shadow-sm p-5 border-bottom border-warning border-3 rounded text-center h-100">
                        <div class="icon mb-4">
                            <i class="fas fa-phone-alt fa-3x" style="color: #091c3d;"></i>
                        </div>
                        <h4 class="mb-3">Direct Contact</h4>
                        <p class="mb-2"><strong>Phone:</strong> <a href="tel:+255752944702" class="text-dark">+255 752 944 702</a></p>
                        <p class="mb-0"><strong>P.O Box:</strong> 33994</p>
                        <p>Dar es Salaam, Tanzania</p>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="rs-contact-info-item shadow-sm p-5 border-bottom border-warning border-3 rounded text-center h-100">
                        <div class="icon mb-4">
                            <i class="fas fa-envelope-open-text fa-3x" style="color: #091c3d;"></i>
                        </div>
                        <h4 class="mb-3">Email Inquiries</h4>
                        <p class="mb-0">Reach out to our support team:</p>
                        <p><a href="mailto:info@utegiholdings.tz" class="text-warning fw-bold">info@utegiholdings.tz</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rs-contact-form-area section-space-bottom">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="rs-contact-map h-100 rounded overflow-hidden shadow">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.986!2d39.243!3d-6.774!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x185c4942!2sDerm+Plaza!5e0!3m2!1sen!2stz!4v1"
                            width="100%" height="100%" style="border:0; min-height: 450px;" allowfullscreen="" loading="lazy">
                        </iframe>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="rs-contact-form-wrapper p-5 rounded shadow" style="background-color: #091c3d;">
                        <div class="rs-section-title-wrapper mb-40">
                            <span class="text-warning fw-bold text-uppercase">Send a Message</span>
                            <h2 class="text-white mt-2">Get in Touch</h2>
                        </div>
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
                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control bg-white border-0 py-3" placeholder="Full Name" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="email" name="email" class="form-control bg-white border-0 py-3" placeholder="Email Address" required>
                                </div>
                                <div class="col-12">
                                    <input type="text" name="subject" class="form-control bg-white border-0 py-3" placeholder="Subject">
                                </div>
                                <div class="col-12">
                                    <textarea name="message" class="form-control bg-white border-0 py-3" rows="5" placeholder="Write your message here..." required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-warning w-100 py-3 fw-bold rounded-pill text-uppercase" style="background-color: #f5951b; border: none; color: #091c3d;">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
