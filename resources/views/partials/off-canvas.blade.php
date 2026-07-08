<div class="fix">
    <div class="offcanvas-area has-theme-yellow" data-lenis-prevent>
        <div class="offcanvas-wrapper">
            <div class="offcanvas-content">
                <div class="offcanvas-top d-flex justify-content-between align-items-center mb-25">
                    <div class="offcanvas-logo">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('assets/images/logo.png') }}" alt="Utegi Logo">
                        </a>
                    </div>
                    <div class="offcanvas-close">
                        <button class="offcanvas-close-icon animation--flip">
                            <span class="offcanvas-m-lines">
                                <span class="offcanvas-m-line line--1"></span>
                                <span class="offcanvas-m-line line--2"></span>
                                <span class="offcanvas-m-line line--3"></span>
                            </span>
                        </button>
                    </div>
                </div>

                <div class="mobile-menu-container mb-40">
                    <nav class="offcanvas-menu">
                        <ul class="list-unstyled">
                            <li class="border-bottom py-2"><a href="{{ route('home') }}" class="fw-bold text-dark text-uppercase">Home</a></li>
                            <li class="border-bottom py-2"><a href="{{ route('about') }}" class="fw-bold text-dark text-uppercase">About</a></li>
                            <li class="border-bottom py-2"><a href="{{ route('operations') }}" class="fw-bold text-dark text-uppercase">Operations</a></li>
                            <li class="border-bottom py-2"><a href="{{ route('sustainability') }}" class="fw-bold text-dark text-uppercase">Sustainability</a></li>
                            <li class="border-bottom py-2"><a href="{{ route('partnerships') }}" class="fw-bold text-dark text-uppercase">Partnerships</a></li>
                            <li class="border-bottom py-2"><a href="{{ route('projects') }}" class="fw-bold text-dark text-uppercase">Projects</a></li>
                            <li class="border-bottom py-2"><a href="{{ route('contact') }}" class="fw-bold text-dark text-uppercase">Contact</a></li>
                        </ul>
                    </nav>
                </div>

                <div class="offcanvas-about mb-30 d-none d-sm-block">
                    <p>Utegi Holdings Company Limited (UHCL) is a dynamic Tanzanian mining and exploration company dedicated to unlocking the value of strategic and critical minerals through responsible practices.</p>
                </div>

                <div class="offcanvas-contact mb-30">
                    <h4 class="offcanvas-title-meta">Contact Info</h4>
                    <ul>
                        <li class="d-flex align-items-center gap-15 mb-2">
                            <div class="offcanvas-contact-icon">
                                <i class="fas fa-map-marker-alt text-warning"></i>
                            </div>
                            <div class="offcanvas-contact-text">
                                <a href="javascript:void(0)">Derm Plaza, 5th Floor <br> New Bagamoyo Road, Dar es Salaam</a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center gap-15 mb-2">
                            <div class="offcanvas-contact-icon">
                                <i class="fas fa-phone-alt text-warning"></i>
                            </div>
                            <div class="offcanvas-contact-text">
                                <a href="tel:+255752944702">+255 752 944 702</a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center gap-15">
                            <div class="offcanvas-contact-icon">
                                <i class="fas fa-envelope text-warning"></i>
                            </div>
                            <div class="offcanvas-contact-text">
                                <a href="mailto:info@utegiholdings.tz">info@utegiholdings.tz</a>
                            </div>
                        </li>
                    </ul>
                </div>

                {{-- <div class="offcanvas-social">
                    <h4 class="offcanvas-title-meta">Follow Us</h4>
                    <ul class="d-flex gap-3 list-unstyled">
                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                    </ul>
                </div> --}}
            </div>
        </div>
    </div>
</div>
<div class="offcanvas-overlay"></div>
<div class="offcanvas-overlay-white"></div>
