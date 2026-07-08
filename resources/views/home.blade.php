@extends('layouts.app')

@section('title', 'Home | Utegi Holdings')
@section('description', 'Responsible Mining. Sustainable Future. Utegi Holdings is unlocking the value of strategic minerals in Tanzania.')

@section('content')

    <!-- BANNER AREA (Modified for UHCL) -->
        <!-- BANNER AREA (Updated with 2 Slides) -->
    <section class="rs-banner-area rs-banner-eight rs-swiper">
        <div class="rs-banner-slider-wrapper">
            <div class="swiper" data-clone-slides="false" data-loop="true" data-speed="2000" data-autoplay="true" data-dots-dynamic="false" data-hover-pause="true" data-effect="fade" data-delay="3000" data-item="1" data-margin="30" data-auto-height="true" data-observer="true" data-observe-parents="true">
                <div class="swiper-wrapper process-counts">

                    <!-- SLIDE 1: Responsible Mining -->
                    <div class="swiper-slide">
                        <div class="rs-banner-item-wrapper">
                            <div class="rs-banner-bg-thumb" data-background="{{ asset('assets/images/slider-img.webp') }}"></div>
                            <div class="container">
                                <div class="row g-5">
                                    <div class="col-xxl-7 col-xl-8 col-lg-10">
                                        <div class="rs-banner-item">
                                            <div class="rs-banner-content ">
                                                {{-- <span class="rs-banner-subtitle">Mining <span class="rs-border-line"></span></span> --}}
                                                <h1 class="rs-banner-title">Responsible Mining. <span class="rs-theme-yellow" style="color: #c13a27 !important;">Sustainable Future.</span></h1>
                                                <div class="rs-banner-descrip">
                                                    <p>Utegi Holdings Company Limited (UHCL) is a dynamic Tanzanian mining and exploration company dedicated to unlocking the value of strategic and critical minerals.</p>
                                                </div>
                                                <div class="rs-banner-btn">
                                                    <a class="rs-btn has-theme-yellow has-icon has-bg" href="{{ route('about') }}">Who We Are
                                                        <span class="icon-box">
                                                            <svg class="icon-first" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"></path></svg>
                                                            <svg class="icon-second" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"></path></svg>
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SLIDE 2: Strategic Exploration (New) -->
                    <div class="swiper-slide">
                        <div class="rs-banner-item-wrapper">
                            <div class="rs-banner-bg-thumb" data-background="{{ asset('assets/images/slider-1-1.jpg') }}"></div>
                            <div class="container">
                                <div class="row g-5">
                                    <div class="col-xxl-7 col-xl-8 col-lg-10">
                                        <div class="rs-banner-item">
                                            <div class="rs-banner-content">
                                                {{-- <span class="rs-banner-subtitle">Exploration <span class="rs-border-line"></span></span> --}}
                                                <h1 class="rs-banner-title">Unlocking Value in <span class="rs-theme-yellow">Critical Minerals</span></h1>
                                                <div class="rs-banner-descrip">
                                                    <p>Focusing on the Lake Victoria Gold Fields and Kigosi Gold Project, we drive innovation and sustainable resource development in Tanzania.</p>
                                                </div>
                                                <div class="rs-banner-btn">
                                                    <a class="rs-btn has-theme-yellow has-icon has-bg" href="{{ route('projects') }}">Our Projects
                                                        <span class="icon-box">
                                                            <svg class="icon-first" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"></path></svg>
                                                            <svg class="icon-second" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"></path></svg>
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- slider 3: Strategic Partnerships --}}
                    <div class="swiper-slide">
                        <div class="rs-banner-item-wrapper">
                            <div class="rs-banner-bg-thumb" data-background="{{ asset('assets/images/slider-img-3.jpg') }}"></div>
                            <div class="container">
                                <div class="row g-5">
                                    <div class="col-xxl-7 col-xl-8 col-lg-10">
                                        <div class="rs-banner-item">
                                            <div class="rs-banner-content">
                                                <h1 class="rs-banner-title" style="color: #000 !important;">Building <span class="rs-theme-yellow">Strategic Partnerships</span></h1>
                                                <div class="rs-banner-descrip">
                                                    <p style="color: #000 !important;">We collaborate with global stakeholders and local experts to ensure transparent, high-value mineral development across our Tanzanian assets.</p>
                                                </div>
                                                <div class="rs-banner-btn">
                                                    <a class="rs-btn has-theme-yellow has-icon has-bg" href="{{ route('partnerships') }}">Work With Us
                                                        <span class="icon-box">
                                                            <svg class="icon-first" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"></path></svg>
                                                            <svg class="icon-second" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"></path></svg>
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- slider 4: Operational Excellence --}}
                    <div class="swiper-slide">
                        <div class="rs-banner-item-wrapper">
                            <div class="rs-banner-bg-thumb" data-background="{{ asset('assets/images/slider-img-4.jpg') }}"></div>
                            <div class="container">
                                <div class="row g-5">
                                    <div class="col-xxl-7 col-xl-8 col-lg-10">
                                        <div class="rs-banner-item">
                                            <div class="rs-banner-content">
                                                <h1 class="rs-banner-title" style="color: #000 !important;">Excellence in <span class="rs-theme-yellow">Modern Operations</span></h1>
                                                <div class="rs-banner-descrip">
                                                    <p style="color: #000 !important;">Leveraging advanced geological data and innovative technology to optimize resource extraction and operational efficiency.</p>
                                                </div>
                                                <div class="rs-banner-btn">
                                                    <a class="rs-btn has-theme-yellow has-icon has-bg" href="{{ route('operations') }}">Our Operations
                                                        <span class="icon-box">
                                                            <svg class="icon-first" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"></path></svg>
                                                            <svg class="icon-second" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"></path></svg>
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- slider 5: Sustainability --}}
                    <div class="swiper-slide">
                        <div class="rs-banner-item-wrapper">
                            <div class="rs-banner-bg-thumb" data-background="{{ asset('assets/images/slider-img-5.jpg') }}"></div>
                            <div class="container">
                                <div class="row g-5">
                                    <div class="col-xxl-7 col-xl-8 col-lg-10">
                                        <div class="rs-banner-item">
                                            <div class="rs-banner-content">
                                                <h1 class="rs-banner-title" style="color: #000 !important;">Commitment to a <span class="rs-theme-yellow">Sustainable Future</span></h1>
                                                <div class="rs-banner-descrip">
                                                    <p style="color: #000 !important;">Our approach integrates environmental stewardship and social responsibility, ensuring a positive legacy for the Tanzanian community.</p>
                                                </div>
                                                <div class="rs-banner-btn">
                                                    <a class="rs-btn has-theme-yellow has-icon has-bg" href="{{ route('sustainability') }}">Our Impact
                                                        <span class="icon-box">
                                                            <svg class="icon-first" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"></path></svg>
                                                            <svg class="icon-second" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"></path></svg>
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- Navigation buttons -->
                <div class="rs-banner-navigation">
                    <button class="swiper-button-prev rs-swiper-btn has-theme-black"><i class="fa-regular fa-arrow-left"></i></button>
                    <button class="swiper-button-next rs-swiper-btn has-theme-black"><i class="fa-regular fa-arrow-right"></i></button>
                </div>
                <!-- Pagination for mobile -->
                <div class="rs-banner-pagination d-block d-md-none">
                    <div class="swiper-pagination rs-pagination has-theme-yellow"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- WHO WE ARE & WHY UHCL (Using Feature Area) -->
    <section class="rs-feature-area rs-feature-six section-space">
        <div class="container">
            <div class="row g-5">
                <!-- Card 1: Who We Are -->
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="rs-feature-item wow fadeInUp" data-wow-delay=".3s" data-wow-duration="1s">
                        <div class="rs-feature-bg-thumb" data-background="{{ asset('assets/images/bg/services-bg-03.png') }}"></div>
                        <div class="rs-feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="52" viewBox="0 0 60 52" fill="none"><path d="M59.9697 51.314H0V48.227H3.99496V38.6482L8.74653 33.8663L9.27617 7.47541H14.6482L15.0265 27.5561L15.6772 26.9054L16.4187 27.6469L16.8726 0H22.2446L22.6229 18.1286H22.6532C24.5448 18.1286 26.1034 19.6721 26.1034 21.5637V27.9193L27.4351 29.2509L29.7957 26.8903L31.2787 28.3733V22.744C31.2787 20.8525 32.8222 19.309 34.7289 19.309H34.9256C35.3947 17.7957 36.7415 16.691 38.3153 16.5246V15.889C38.3153 15.4199 38.6936 15.0265 39.1778 15.0265H40.4943C40.9634 15.0265 41.3569 15.4048 41.3569 15.889V16.5246C43.3695 16.7364 44.9584 18.4464 44.9584 20.5195V28.0555C45.2459 27.087 45.9571 26.3001 46.9105 25.8916V20.3682C46.9105 18.3102 48.4842 16.6003 50.4817 16.3884V15.7528C50.4817 15.2837 50.86 14.8903 51.3443 14.8903H52.6608C53.1299 14.8903 53.5233 15.2686 53.5233 15.7528V16.3884C55.5359 16.6003 57.1248 18.3102 57.1248 20.3834V48.2421H60V51.3291L59.9697 51.314Z" fill="#1F1F1F"></path></svg>
                        </div>
                        <h5 class="rs-feature-title">Who We Are</h5>
                        <div class="rs-feature-text">
                            <p> Utegi Holdings Company Limited is a fast-growing mining and exploration company specializing in strategic, critical, and industrial minerals.</p>
                        </div>
                    </div>
                </div>
                <!-- Card 2: Our Focus -->
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="rs-feature-item wow fadeInUp" data-wow-delay=".5s" data-wow-duration="1s">
                        <div class="rs-feature-bg-thumb" data-background="{{ asset('assets/images/bg/services-bg-03.png') }}"></div>
                        <div class="rs-feature-icon">
                             <svg xmlns="http://www.w3.org/2000/svg" width="60" height="49" viewBox="0 0 60 49" fill="none"><path d="M59.171 48.5481H0V45.7891H59.171V48.5481Z" fill="#1F1F1F"></path><path d="M17.9401 30.6731H6.87793V25.0254H17.9401V30.6731ZM7.47378 30.0772H17.3443V25.6212H7.47378V30.0772Z" fill="#1F1F1F"></path><path d="M17.9401 24.9229H6.87793V23.3556H17.9401V24.9229ZM7.47378 24.3271H17.3443V23.9385H7.47378V24.3271Z" fill="#1F1F1F"></path></svg>
                        </div>
                        <h5 class="rs-feature-title">Our Focus</h5>
                        <div class="rs-feature-text">
                            <p> Gold Mining and Processing, Mineral Exploration, Sustainable Resource Development, and Value Addition in the Mining Sector.</p>
                        </div>
                    </div>
                </div>
                <!-- Card 3: Why UHCL -->
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="rs-feature-item wow fadeInUp" data-wow-delay=".7s" data-wow-duration="1s">
                        <div class="rs-feature-bg-thumb" data-background="{{ asset('assets/images/bg/services-bg-03.png') }}"></div>
                        <div class="rs-feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="39" viewBox="0 0 60 39" fill="none"><path d="M38.6578 29.7419C36.7599 29.7419 35.0332 28.6996 34.1465 27.0351C33.9909 26.7551 33.882 26.4595 33.7731 26.1639L26.6328 23.3949L26.9906 23.006C27.9862 21.9326 28.5618 20.5481 28.6084 19.0858V18.588L34.9865 21.0615C35.1421 20.9059 35.3132 20.7504 35.4843 20.6104C36.0132 20.1903 36.6043 19.8948 37.2422 19.7081C37.4755 19.6459 37.7088 19.5836 37.9577 19.5525L40.4156 12.5522C40.2445 12.2567 40.1045 11.9455 40.0112 11.6033C39.8867 11.2144 39.84 10.7944 39.84 10.3899C39.84 8.44539 41.1156 6.78088 42.9824 6.28308C43.1224 6.03418 43.278 5.80084 43.4491 5.58305C44.0713 4.78968 44.9269 4.13632 45.8758 3.74742C46.7937 3.35851 47.8359 3.18739 48.9093 3.23406C49.8738 3.28073 50.8538 3.49852 51.8028 3.88742C53.4206 4.55634 56.8119 6.11196 58.9742 7.46535L60.0009 8.11871H58.7875C58.3986 8.11871 57.823 8.13427 57.123 8.13427C55.9718 8.13427 54.494 8.13427 52.9539 8.14983H52.7517L52.6428 7.99426C51.9894 6.99867 50.8538 6.43864 49.5627 6.4542C48.5515 6.4542 47.6337 6.8431 47.1359 7.41868C47.9137 8.21205 48.3493 9.26987 48.3493 10.3899C48.3493 10.7788 48.3026 11.1522 48.1937 11.5255C49.6249 12.0855 51.6316 11.7744 52.6428 10.2344L52.7517 10.0788H52.9539C54.494 10.0944 55.9874 10.0944 57.123 10.0944C57.823 10.0944 58.3986 10.0944 58.7719 10.0944H59.9853L58.9586 10.7477C56.7963 12.1011 53.4051 13.6723 51.7872 14.3256C50.8227 14.7145 49.8582 14.9323 48.8938 14.979C47.8204 15.0257 46.7781 14.8546 45.8603 14.4656L45.5958 14.3412C45.4869 14.3879 45.3625 14.419 45.2536 14.4501L42.7646 21.5126C42.9357 21.7304 43.0757 21.9793 43.2157 22.2282C43.5891 22.9593 43.7913 23.7527 43.7913 24.5772C43.7913 27.4084 41.489 29.6952 38.6733 29.6952L38.6578 29.7419Z" fill="#1F1F1F"></path></svg>
                        </div>
                        <h5 class="rs-feature-title">Why UHCL?</h5>
                        <div class="rs-feature-text">
                            <p> Strong mineral license portfolio, experienced team, environmentally conscious operations, and commitment to community development.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT SECTION (Vision & Mission) -->
    <section class="rs-about-area section-space-bottom rs-about-eight">
        <div class="rs-about-shape-one">
            <img src="{{ asset('assets/images/shape/about-shape-03.png') }}" alt="image">
        </div>
        <div class="rs-about-shape-two">
            <img src="{{ asset('assets/images/shape/about-shape-04.png') }}" alt="image">
        </div>
        <div class="container">
            <div class="row g-5">
                <div class="col-xl-5 col-lg-5">
                    <div class="rs-about-thumb-wrapper">
                        <div class="rs-about-thumb img-one">
                            <img src="{{ asset('assets/images/about/about-thumb-11.png') }}" alt="Utegi Mining Site">
                        </div>
                        <div class="rs-about-thumb img-two">
                            <img src="{{ asset('assets/images/about/about-utegi.webp') }}" alt="Gold Exploration">
                        </div>
                    </div>
                </div>
                <div class="col-xl-7 col-lg-7">
                    <div class="rs-about-wrapper">
                        <div class="rs-about-content-wrapper">
                            <div class="rs-section-title-wrapper">
                                <span class="rs-section-subtitle has-theme-yellow justify-content-start">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="11" height="15" viewBox="0 0 11 15" fill="none"><path d="M3.14286 10L0 15L8.78104e-07 0L3.14286 5V10Z" fill="#EA5501"></path><path fill-rule="evenodd" clip-rule="evenodd" d="M6.28571 10L3.14286 15L3.14286 10L4.71428 7.5L3.14286 5L3.14286 0L6.28571 5L6.28571 10ZM6.28571 10L7.85714 7.5L6.28571 5V0L11 7.5L6.28571 15V10Z" fill="#EA5501"></path></svg>
                                    About Utegi
                                </span>
                                <h2 class="rs-section-title rs-split-text-enable split-in-fade">Pioneering Mining for a <br><span class="rs-theme-yellow">Sustainable Future</span></h2>
                                <p class="descrip">We hold Prospecting License No. 12114/2022. Our operations span the Lake Victoria Gold Fields (TLVGF) and the Kigosi Gold Project (KGP).</p>
                            </div>
                            <div class="rs-about-feature-list">
                                <div class="rs-list-item has-theme-yellow">
                                    <ul>
                                        <li><i class="fa-regular fa-check"></i> Globally Trusted Vision</li>
                                        <li><i class="fa-regular fa-check"></i> Responsible Exploration</li>
                                        <li><i class="fa-regular fa-check"></i> Commitment to Innovation</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="rs-about-progress">
                                <div class="single-progress">
                                    <div class="progress-top">
                                        <h6 class="progress-title">Sustainable Operations</h6>
                                        <span class="progress-number">95%</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar wow fadeInLeft" data-wow-duration="0.8s" data-wow-delay=".3s" role="progressbar" style="width: 95%" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="rs-about-btn">
                                <a class="rs-btn has-icon has-theme-yellow has-bg" href="{{ route('about') }}">Explore More
                                    <span class="icon-box">
                                        <svg class="icon-first" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"></path></svg>
                                        <svg class="icon-second" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"></path></svg>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- OUR OPERATIONS (Services Section) -->
    <section class="rs-services-area section-space rs-services-eight rs-swiper">
        <div class="rs-services-bg-thumb" data-background="{{ asset('assets/images/bg/services-bg-05.png') }}"></div>
        <div class="container">
            <div class="row align-items-center g-5 section-title-space">
                <div class="col-xl-7 col-lg-7">
                    <div class="rs-section-title-wrapper">
                        <span class="rs-section-subtitle has-theme-yellow justify-content-start">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="15" viewBox="0 0 11 15" fill="none"><path d="M3.14286 10L0 15L8.78104e-07 0L3.14286 5V10Z" fill="#EA5501"></path><path fill-rule="evenodd" clip-rule="evenodd" d="M6.28571 10L3.14286 15L3.14286 10L4.71428 7.5L3.14286 5L3.14286 0L6.28571 5L6.28571 10ZM6.28571 10L7.85714 7.5L6.28571 5V0L11 7.5L6.28571 15V10Z" fill="#EA5501"></path></svg>
                            Operations
                        </span>
                        <h2 class="rs-section-title rs-split-text-enable split-in-fade">Our Mining Sites & <br>Processing Technology</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="rs-services-slide-wrapper">
                    <div class="swiper" data-clone-slides="false" data-loop="false" data-speed="1500" data-autoplay="true" data-dots-dynamic="false" data-hover-pause="true" data-effect="false" data-delay="1000" data-item="3" data-item-xl="3" data-item-lg="3" data-item-md="2" data-item-sm="1" data-item-xs="1" data-item-mobile="1" data-margin="30">
                        <div class="swiper-wrapper process-counts">
                            <!-- Service 1: TLVGF -->
                            <div class="swiper-slide">
                                <div class="rs-services-item">
                                    <div class="rs-services-thumb">
                                        <a href="{{ route('projects') }}"> <img src="{{ asset('assets/images/services/services-thumb-21.png') }}" alt="Lake Victoria Gold Fields"></a>
                                    </div>
                                    <div class="rs-services-content">
                                        <h5 class="rs-services-title"><a href="{{ route('operations') }}"> Lake Victoria Gold Fields</a></h5>
                                        <p class="descrip"> Located in the Rorya District. A prime area for gold exploration with high potential yield. </p>
                                        <div class="rs-services-btn-wrapper">
                                            <a class="rs-text-btn" href="{{ route('operations') }}">View Details</a>
                                            <a class="rs-square-btn has-icon has-light-bg" href="{{ route('operations') }}">→</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Service 2: KGP -->
                            <div class="swiper-slide">
                                <div class="rs-services-item">
                                    <div class="rs-services-thumb">
                                        <a href="{{ route('projects') }}"> <img src="{{ asset('assets/images/services/services-thumb-22.png') }}" alt="Kigosi Gold Project"></a>
                                    </div>
                                    <div class="rs-services-content">
                                        <h5 class="rs-services-title"><a href="{{ route('operations') }}"> Kigosi Gold Project (KGP)</a></h5>
                                        <p class="descrip"> Located in the Geita Region. Focused on systematic gold extraction and development. </p>
                                        <div class="rs-services-btn-wrapper">
                                            <a class="rs-text-btn" href="{{ route('operations') }}">View Details</a>
                                            <a class="rs-square-btn has-icon has-light-bg" href="{{ route('operations') }}">→</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Service 3: Processing -->
                            <div class="swiper-slide">
                                <div class="rs-services-item">
                                    <div class="rs-services-thumb">
                                        <a href="{{ route('operations') }}"> <img src="{{ asset('assets/images/services/services-thumb-23.png') }}" alt="Gold Processing"></a>
                                    </div>
                                    <div class="rs-services-content">
                                        <h5 class="rs-services-title"><a href="{{ route('operations') }}"> Gold Processing Tech</a></h5>
                                        <p class="descrip"> Modern processing facilities ensuring improved mineral recovery and environmental protection. </p>
                                        <div class="rs-services-btn-wrapper">
                                            <a class="rs-text-btn" href="{{ route('operations') }}">View Details</a>
                                            <a class="rs-square-btn has-icon has-light-bg" href="{{ route('operations') }}">→</a>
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

    <!-- SUSTAINABILITY (Video Section Modified) -->
    <div class="rs-video-area rs-video-four jarallax">
        <div class="rs-video-bg-thumb jarallax-img" data-background="{{ asset('assets/images/bg/video-bg-04.png') }}"></div>
        <div class="container">
            <div class="row">
                <div class="col-xl-7 col-lg-8 col-md-10">
                    <div class="rs-video-content">
                        <div class="rs-section-title-wrapper">
                            <span class="rs-section-subtitle has-theme-yellow justify-content-start" style="color: #fff !important;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="11" height="15" viewBox="0 0 11 15" fill="none"><path d="M3.14286 10L0 15L8.78104e-07 0L3.14286 5V10Z" fill="#EA5501"></path><path fill-rule="evenodd" clip-rule="evenodd" d="M6.28571 10L3.14286 15L3.14286 10L4.71428 7.5L3.14286 5L3.14286 0L6.28571 5L6.28571 10ZM6.28571 10L7.85714 7.5L6.28571 5V0L11 7.5L6.28571 15V10Z" fill="#EA5501"></path></svg>
                                Sustainability
                            </span>
                            <h2 class="rs-section-title rs-split-text-enable split-in-fade">Responsible Mining & <br>Community Empowerment</h2>
                            <p class="descrip mt-3" style="color: #fff !important;">We are committed to land restoration, environmental monitoring, and building local capacity.</p>
                        </div>
                        <div class="rs-video-btn-wrapper">
                            <div class="rs-video-btn">
                                <a class="rs-btn has-theme-yellow has-icon has-bg" href="{{ route('sustainability') }}">Learn More
                                    <span class="icon-box">
                                        <svg class="icon-first" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"></path></svg>
                                        <svg class="icon-second" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"></path></svg>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- STRATEGIC PROJECTS (Portfolio Section) -->
    <section class="rs-protfolio-area section-space rs-portfolio-six">
        <div class="rs-portfolio-bg-thumb" data-background="{{ asset('assets/images/bg/portfolio-bg.png') }}"></div>
        <div class="container">
            <div class="row g-5">
                <div class="col-xl-8 col-lg-8">
                    <div class="rs-section-title-wrapper section-title-space">
                        <span class="rs-section-subtitle has-theme-yellow justify-content-start">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="15" viewBox="0 0 11 15" fill="none"><path d="M3.14286 10L0 15L8.78104e-07 0L3.14286 5V10Z" fill="#EA5501"></path><path fill-rule="evenodd" clip-rule="evenodd" d="M6.28571 10L3.14286 15L3.14286 10L4.71428 7.5L3.14286 5L3.14286 0L6.28571 5L6.28571 10ZM6.28571 10L7.85714 7.5L6.28571 5V0L11 7.5L6.28571 15V10Z" fill="#EA5501"></path></svg>
                            Strategic Projects
                        </span>
                        <h2 class="rs-section-title rs-split-text-enable split-in-fade">Major Exploration & <br>Extraction Projects</h2>
                    </div>
                </div>
            </div>
            <div class="row g-5 process-counts">
                <!-- Project 1 -->
                <div class="col-xl-6 col-lg-6">
                    <div class="rs-portfolio-item wow fadeInUp" data-wow-delay=".3s" data-wow-duration="1s">
                        <div class="rs-portfolio-thumb" data-background="{{ asset('assets/images/portfolio/portfolio-thumb-26.png') }}"></div>
                        <div class="rs-portfolio-content">
                            <h5 class="rs-portfolio-title underline has-black" style="color:#fff !important;"><a href="{{ route('projects') }}">Kigosi Gold Project (KGP)</a></h5>
                            <div class="rs-portfolio-tag">
                                <a href="{{ route('projects') }}" style="color: #fff !important;">Geita Region</a>
                            </div>
                            <div class="rs-services-btn-wrapper">
                                <a class="rs-text-btn" href="{{ route('projects') }}" style="color: #fff !important;">View Details</a>
                                <a class="rs-square-btn has-icon has-light-bg has-black" href="{{ route('projects') }}">→</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Project 2 -->
                <div class="col-xl-6 col-lg-6">
                    <div class="rs-portfolio-item wow fadeInUp" data-wow-delay=".5s" data-wow-duration="1s">
                        <div class="rs-portfolio-thumb" data-background="{{ asset('assets/images/portfolio/portfolio-thumb-27.png') }}"></div>
                        <div class="rs-portfolio-content">
                            <h5 class="rs-portfolio-title underline has-black"><a href="{{ route('projects') }}" style="color:#fff !important;">Lake Victoria Gold Fields</a></h5>
                            <div class="rs-portfolio-tag">
                                <a href="{{ route('projects') }}" style="color: #fff !important;">Rorya District</a>
                            </div>
                            <div class="rs-services-btn-wrapper">
                                <a class="rs-text-btn" href="{{ route('projects') }}" style="color: #fff;" >View Details</a>
                                <a class="rs-square-btn has-icon has-light-bg has-black" href="{{ route('projects') }}">→</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>




    {{-- <div class="rs-brand-area section-space-bottom rs-brand-one has-bg-light rs-swiper">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="swiper" data-clone-slides="false" data-loop="true" data-speed="1500" data-autoplay="true" data-dots-dynamic="false" data-center-mode="false" data-hover-pause="true" data-effect="false" data-delay="3000" data-item="4" data-item-xl="4" data-item-lg="3" data-item-md="2" data-item-sm="1" data-item-xs="1" data-item-mobile="1" data-margin="30">
                        <div class="swiper-wrapper">

                            @php
                                $pillars = [
                                    ['title' => 'Integrity', 'desc' => 'Upholding the highest ethical standards in all our mining operations.'],
                                    ['title' => 'Innovation', 'desc' => 'Utilizing modern technology for efficient and precise mineral exploration.'],
                                    ['title' => 'Sustainability', 'desc' => "Protecting Tanzania's environment and natural heritage."],
                                    ['title' => 'Safety', 'desc' => 'Ensuring a zero-harm environment for our workforce and communities.'],
                                    ['title' => 'Accountability', 'desc' => 'Taking full responsibility for our operational and social impacts.']
                                ];
                            @endphp

                            @foreach($pillars as $pillar)
                            <div class="swiper-slide">
                                <div class="rs-value-card p-4 text-center">
                                    <div class="value-icon-circle">
                                        <span class="dot"></span>
                                    </div>
                                    <h4 class="value-title">{{ $pillar['title'] }}</h4>
                                    <p class="value-desc">{{ $pillar['desc'] }}</p>
                                </div>
                            </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .rs-value-card {
            background: #ffffff;
            border-radius: 12px;
            border-bottom: 4px solid #c13a27; /* Accent line at the bottom */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
            min-height: 220px; /* Keeps all cards the same height */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .rs-value-card:hover {
            transform: translateY(-10px);
        }

        .value-icon-circle {
            width: 12px;
            height: 12px;
            background: #c13a27;
            border-radius: 50%;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .value-title {
            color: #c13a27;
            font-weight: 800;
            font-size: 1.25rem;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            word-break: keep-all; /* Prevents word splitting */
        }

        .value-desc {
            color: #555;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 0;
        }

        /* Fix for Swiper visibility */
        .swiper-slide {
            height: auto;
        }
    </style> --}}

@endsection
