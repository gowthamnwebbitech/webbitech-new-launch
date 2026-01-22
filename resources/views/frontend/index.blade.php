@extends('layouts.front')
@section('title', 'Website Design and Web Development Company In Coimbatore')
@section('description',
    'Webbitech is a leading website design and development company in coimbatore with over a decade
    of experience in designing faster & high functionality websites.')
@section('keyword', '')

@section('og_content')

@endsection

@section('content')
      <style>
        .sec-title .sec-title-p {
            font-size: 30px;
            margin-bottom: 58px;
            margin-top: 40px;
            text-align: center;
        }

        /* SECTION */
        .faq-ultra-section {
            background: #000;
            padding: 80px 0;
            font-family: "Barlow", sans-serif;
        }

        /* TITLE */
        .faq-ultra-title {
            text-align: center;
            color: #fff;
            font-size: 38px;
            font-weight: 700;
            margin-bottom: 50px;
        }

        /* WRAPPER – FLEXBOX FIX ✔ */
        .faq-ultra-wrapper {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        /* 2 COL LAYOUT */
        .faq-ultra-item {
            width: calc(50% - 10px);
            max-height: max-content;
            background: #111;
            border: 1px solid #222;
            border-radius: 10px;
            overflow: hidden;
            transition: 0.3s ease;
        }

        .visually-hidden {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }


        /* MOBILE → 1 COL */
        @media (max-width: 768px) {
            .faq-ultra-item {
                width: 100%;
            }
        }

        /* QUESTION */
        .faq-ultra-question {
            display: flex;
            justify-content: space-between;
            padding: 20px 25px;
            cursor: pointer;
            align-items: center;
        }

        .faq-ultra-question p {
            margin: 0;
            color: #fff;
            font-size: 18px;
            font-weight: 600;
        }

        /* Icon */
        .faq-ultra-icon {
            font-size: 26px;
            color: #fff;
            transition: transform 0.35s ease;
        }

        /* ANSWER (height animation) */
        .faq-ultra-answer {
            height: 0;
            overflow: hidden;
            background: #0d0d0d;
            transition: height 0.35s ease;
            padding: 0 25px;
        }

        .faq-ultra-answer p {
            color: #ccc;
            margin: 0;
            padding: 15px 0 20px;
            line-height: 1.6;
            font-size: 16px;
        }

        /* ACTIVE ICON */
        .faq-ultra-item.active .faq-ultra-icon {
            transform: rotate(45deg);
        }


        /* ===============================
                           ROTATING ORBITS - IMAGE READY
                        ================================= */

        /* Base Orbit Container */
        .skill-orbit {
            width: 420px;
            height: 420px;
            margin: 0 auto;
            position: relative;
        }

        /* --- CENTER ICON (IMAGE READY) --- */
        .center-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #ffffff, #f5d2b7);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            box-shadow: 0 5px 20px rgba(255, 90, 1, 0.4);
            z-index: 10;
        }

        .center-icon img {
            width: 60%;
            height: 60%;
            object-fit: contain;
        }

        /* --- ORBITS (White Lines) --- */
        .orbit {
            position: absolute;
            left: 50%;
            top: 50%;
            border: 1.5px dashed #ffffff;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            animation: rotate linear infinite;
        }

        .orbit-1 {
            width: 180px;
            height: 180px;
            animation-duration: 20s;
        }

        .orbit-2 {
            width: 300px;
            height: 300px;
            animation-duration: 28s;
        }

        .orbit-3 {
            width: 420px;
            height: 420px;
            animation-duration: 36s;
        }

        /* --- ORBIT ICON (ALL IMAGES HOVER) --- */
        .orbit span {
            position: absolute;
            width: 52px;
            height: 52px;
            background: #FFFFFF;
            border: 2px solid #FF5A01;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            transition: all 0.35s ease;
            cursor: pointer;
        }

        .orbit span img {
            width: 60%;
            height: 60%;
            object-fit: contain;
            transition: 0.35s ease;
        }

        /* --- UNIVERSAL HOVER EFFECT FOR ALL ICONS --- */
        .orbit span:hover {
            transform: scale(1.35) rotate(10deg);
            background: #FF5A01;
            border-color: #FF5A01;
            box-shadow: 0 18px 40px rgba(255, 90, 1, 0.6);
        }

        .orbit span:hover img {
            filter: brightness(0) invert(1);
            /* make icon white */
        }

        /* ICON POSITIONS */
        .pos-1 {
            top: -25px;
            left: 50%;
            transform: translateX(-50%);
        }

        .pos-2 {
            bottom: -25px;
            right: -25px;
            top: 50%;
            transform: translateY(-50%);
        }

        .pos-3 {
            left: -25px;
            top: 50%;
            transform: translateY(-50%);
        }

        .pos-4 {
            top: 50%;
            right: -25px;
            transform: translateY(-50%);
        }

        .pos-5 {
            top: 18%;
            left: 10%;
            transform: translate(-50%, -50%);
        }

        .pos-6 {
            bottom: 18%;
            right: 10%;
            transform: translate(50%, 50%);
        }

        /* ROTATION */
        @keyframes rotate {
            from {
                transform: translate(-50%, -50%) rotate(0deg);
            }

            to {
                transform: translate(-50%, -50%) rotate(360deg);
            }
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 991px) {
            .skill-orbit {
                width: 350px;
                height: 350px;
            }

            .center-icon {
                width: 65px;
                height: 65px;
            }

            .orbit-1 {
                width: 150px;
                height: 150px;
            }

            .orbit-2 {
                width: 250px;
                height: 250px;
            }

            .orbit-3 {
                width: 350px;
                height: 350px;
            }

            .orbit span {
                width: 42px;
                height: 42px;
            }
        }

        @media (max-width: 575px) {
            .skill-orbit {
                display: none !important;
            }
        }

        @media (max-width: 991px) {
            #image_block_16 .image-box .image-2 {
                display: none !important;
            }
        }

        /* SECTION */
        .gx-webdev-section {
            padding: 80px 0;
            background: #f7f9fc;
            font-family: "Barlow", sans-serif;
        }

        /* HEADING AREA */
        .gx-heading-wrap {
            max-width: 750px;
            margin: 0 auto 50px;
            padding: 0 15px;
            text-align: center;
        }

        .gx-heading-subtitle {
            display: inline-block;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #FF5A01;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .gx-heading-title {
            font-size: 38px;
            font-weight: 800;
            color: #111;
            margin-bottom: 15px;
        }

        .gx-heading-desc {
            font-size: 17px;
            line-height: 1.8;
            color: #555;
        }

        /* LAYOUT */
        .gx-webdev-container {
            display: flex;
            gap: 30px;
            max-width: 1400px;
            margin: auto;
            padding: 0 20px;
        }

        /* SIDEBAR */
        .gx-webdev-sidebar {
            width: 30%;
            background: #fff;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            max-height: 340px;
            overflow-y: auto;
            position: sticky;
            top: 20px;
        }

        .gx-webdev-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        /* TAB BUTTONS */
        .gx-webdev-tablist {
            padding: 0;
            margin: 0;
            list-style: none;
        }

        .gx-tab-btn {
            padding: 14px 18px;
            margin-bottom: 8px;
            border-radius: 12px;
            background: #f1f4f8;
            cursor: pointer;
            font-size: 15px;
            transition: 0.25s;
            border-left: 4px solid transparent;
        }

        .gx-tab-btn:hover {
            background: #e7eef7;
            transform: translateX(4px);
        }

        .gx-tab-btn.active {
            background: #00AEEF;
            color: #fff;
            border-left: 4px solid #ff5900;
            box-shadow: 0 8px 20px rgba(0, 174, 239, 0.3);
        }

        /* CONTENT BOX */
        .gx-webdev-content {
            width: 70%;
            padding: 40px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        }

        /* CONTENT */
        .gx-tab-content {
            display: none;
            animation: fadeIn 0.4s ease;
        }

        .gx-tab-content.active {
            display: block;
        }

        .gx-tab-content h3 {
            font-size: 28px;
            margin-bottom: 15px;
            color: #111;
        }

        .gx-tab-content p {
            font-size: 16px;
            line-height: 1.8;
            color: #444;
        }

        /* ANIMATION */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RESPONSIVE */
        @media(max-width: 992px) {
            .gx-webdev-container {
                flex-direction: column;
            }

            .gx-webdev-sidebar,
            .gx-webdev-content {
                width: 100%;
                max-height: unset;
                position: relative;
            }
        }

        @media(max-width: 600px) {
            .gx-heading-title {
                font-size: 28px;
            }

            .gx-webdev-content {
                padding: 25px;
            }
        }
    </style>

    <!--<canvas id="canvas" class="snowss"></canvas>-->
    {{-- <section class="dis-b" style="display:none;">
        <div class="">
            <img src="<?php echo url(''); ?>/public/asstes/images/sub-banner.webp" alt="Best Web Design Company in Coimbatore"
                style="width:100%;">
        </div>
    </section> --}}

    @php
        $url = request()->url();

    @endphp

    @include('frontend.hero')



    <section class="service-wrapper common-padding common-color padd-both-30">
        <div class="container ">
            <div class="service-heading text-center">
                <span>
                    WELCOME TO
                </span>
                <h2 class="seo-heading-h1">
                    Webbitech Service
                </h2>
                <p>
                    Webbitech is the foremost Web Design And Development Company In Coimbatore,
                    India. We are since 2011, in web design and development and our motto is
                    to develop, design Websites and generate lead and traffic for your Website
                </p>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="service-box text-center">
                        <div class="service-icon pt-3">
                            <img class="dark" src="<?php echo url(''); ?>/public/asstes/images/Home/redesign-website.png"
                                alt="redesigning website design company in tiruppur">
                            <!-- <img class="light" src="<?php echo url(''); ?>/public/asstes/images/Home/web-light.webp" alt="icon-1"> -->
                        </div>
                        <a href="corporate-website-design-services-in-coimbatore">
                            <h2>
                                Website Design
                            </h2>
                        </a>
                        <p class="hei-130">
                            Webbitech is the Leading Low Cost Web Design Company In Coimbatore. We
                            design unique design which suits your business.
                        </p>
                        <div class="">
                            <a href="corporate-website-design-services-in-coimbatore">
                                View More
                                <i class="fas fa-long-arrow-right">
                                </i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-box text-center">
                        <div class="service-icon pt-3">
                            <img class="dark" src="<?php echo url(''); ?>/public/asstes/images/Home/ecommerce-website.png"
                                alt="ecommerce website design company in tiruppur">
                            <!-- <img class="light" src="<?php echo url(''); ?>/public/asstes/images/Home/cart-light.webp" alt="icon-1"> -->
                        </div>
                        <a href="ecommerce-website-design-company">
                            <h2>
                                E-Commerce Website Design
                            </h2>
                        </a>
                        <p class="hei-130">
                            You can build your own shopping Website to reach your audience. We are
                            the Top-Notch E-Commerce Web Design In Coimbatore..
                        </p>
                        <div class="">
                            <a href="ecommerce-website-design-company">
                                View More
                                <i class="fas fa-long-arrow-right">
                                </i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-box text-center">
                        <div class="service-icon pt-3">
                            <img class="dark" src="<?php echo url(''); ?>/public/asstes/images/Home/mobile-app-website.png"
                                alt="mobile app website">
                            <!-- <img class="light" src="<?php echo url(''); ?>/public/asstes/images/Home/android-light.webp" alt="icon-1"> -->
                        </div>
                        <a href="android-app-development-company-in-coimbatore">
                            <h2>
                                Android App Development
                            </h2>
                        </a>
                        <p class="hei-130">
                            We are living in the Most advanced technology of connectivity, and that
                            means more things than ever.
                        </p>
                        <div class="">
                            <a href="android-app-development-company-in-coimbatore">
                                View More
                                <i class="fas fa-long-arrow-right">
                                </i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-box text-center">
                        <div class="service-icon pt-3">
                            <img class="dark" src="<?php echo url(''); ?>/public/asstes/images/Home/best-seo-company.png"
                                alt="best seo company">
                            <!-- <img class="light" src="<?php echo url(''); ?>/public/asstes/images/Home/seo-light.webp" alt="icon-1"> -->
                        </div>
                        <a href="seo-services-company-in-coimbatore">
                            <h2>
                                SEO Company
                            </h2>
                        </a>
                        <p class="hei-130">
                            Be the first one to reach your targeted audience before your competitor.
                            Webbitech helps to reach through SEO.
                        </p>
                        <div class="">
                            <a href="seo-services-company-in-coimbatore">
                                View More
                                <i class="fas fa-long-arrow-right">
                                </i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-box text-center">
                        <div class="service-icon pt-3">
                            <img class="dark"
                                src="<?php echo url(''); ?>/public/asstes/images/Home/smm-company-in-coimbatore.png"
                                alt="smm company in coimbatore">
                            <!-- <img class="light" src="<?php echo url(''); ?>/public/asstes/images/Home/store-light.webp" alt="icon-1"> -->
                        </div>
                        <a href="social-media-marketing-company-in-coimbatore">
                            <h2>
                                Social Media Marketing
                            </h2>
                        </a>
                        <p class="hei-130">
                            Nowadays, Social Media is been used as Marketing for a business platform
                            to reach the targeted audience.
                        </p>
                        <div class="">
                            <a href="social-media-marketing-company-in-coimbatore">
                                View More
                                <i class="fas fa-long-arrow-right">
                                </i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-box text-center">
                        <div class="service-icon pt-3">
                            <img class="dark"
                                src="<?php echo url(''); ?>/public/asstes/images/Home/ui-ux-design-company-in-coimbatore.png"
                                alt="ui ux design company in coimbatore">
                            <!-- <img class="light" src="<?php echo url(''); ?>/public/asstes/images/Home/cursor-light.webp" alt="icon-1"> -->
                        </div>
                        <a href="graphic-design-company-coimbatore">
                            <h2>
                                Graphic Design
                            </h2>
                        </a>
                        <p class="hei-130">
                            We design unique Logo, Brochure designs for our customers which suits
                            their business and makes their customers attract.
                        </p>
                        <div class="">
                            <a href="graphic-design-company-coimbatore">
                                View More
                                <i class="fas fa-long-arrow-right">
                                </i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!--work-section-start-->
    <section class="work-wrapper padd-both-30">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-4">
                    <div class="work-content">
                        <h3 class="seo-heading-h1 clr-fff">
                            Some Highlights of Our Web Design & Development Portfolio
                        </h3>
                        <p class="txt-jus mobile-center marg-btm-20">
                            Explore some of the Best Website designs and development crafted by Webbitech. Browse through
                            our portfolio to see how our creativity meets precision in every design. From corporate
                            websites, eCommerce stores, matrimony portals, and job portals to logo design and mobile app
                            development — we deliver tailored, high-quality digital solutions that elevate your brand.
                        </p>
                    </div>
                    <div class="mt-3 btn-marq-white padd-tp-20 dis-n" style="display:block;">
                        <a href="web-design-portfolios">
                            Show More
                            <i class="fas fa-long-arrow-right">
                            </i>
                        </a>
                    </div>
                </div>
                {{-- <div class="col-lg-8 dis-b" style="display:none;">
                    <div class="single-item-carousel owl-carousel owl-theme">
                        <div class="text-center mb-fix-size">
                            <img src="<?php echo url(''); ?>/public/asstes/images/Home/best-digital-agency-in-coimbatore.webp"
                                alt="best digital agency in coimbatore">
                        </div>
                        <div class="text-center mb-fix-size">
                            <img src="<?php echo url(''); ?>/public/asstes/images/Home/best-digital-agency-in-salem.webp"
                                alt="best digital agency in Salem">
                        </div>
                        <div class="text-center mb-fix-size">
                            <img src="<?php echo url(''); ?>/public/asstes/images/Home/best-digital-agency-in-erode.webp"
                                alt="best digital agency in erode">
                        </div>
                        <div class="text-center mb-fix-size">
                            <img src="<?php echo url(''); ?>/public/asstes/images/Home/best-digital-agency-in-tiruppur.webp"
                                alt="best digital agency in tiruppur">
                        </div>
                    </div>
                    <div class="mt-3 mb-3 btn-marq-white mobile-center ">
                        <a href="web-design-portfolios">
                            Show More
                            <i class="fas fa-long-arrow-right">
                            </i>
                        </a>
                    </div>
                </div> --}}

                <div class="col-lg-8 dis-n" style="display:block;">
                    <div class="row mt-3 ">
                        <div class="col-lg-4 tilt-accent-col">
                            <div class="marquee-block">
                                <div class="marquee-inner to-left">
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/job-portal-website-in-coimbatore.webp"
                                            alt="best matrimony website design in coimbatore">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/job-portal-website-in-erode.webp"
                                            alt="best matrimony website design in erode">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/job-portal-website-in-salem.webp"
                                            alt="best matrimony website design in tiruppur">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/job-portal-website-in-tiruppur.webp"
                                            alt="best matrimony website design in Salem">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/job-portal-website-in-karur.webp"
                                            alt="best matrimony website design in chennai">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/job-portal-website-in-chennai.webp"
                                            alt="best matrimony website design in trichy">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/job-portal-website-in-tricy.webp"
                                            alt="best matrimony website design in karur">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/job-portal-website-in-theni.webp"
                                            alt="best matrimony website design in coimbatore">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/job-portal-website-in-ooty.webp"
                                            alt="best matrimony website design in coimbatore">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 tilt-accent-col">
                            <div class="marquee-block">
                                <div class="marquee-inner to-right">
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/real-estate-website-in-coimbatore.webp"
                                            alt="webbitech mastero private limited">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/real-estate-website-in-tirupur.webp"
                                            alt="webbitech mastero private limited">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/real-estate-website-in-erode.webp"
                                            alt="webbitech mastero private limited">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/real-estate-website-in-salem.webp"
                                            alt="webbitech mastero private limited">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/real-estate-website-in-karur.webp"
                                            alt="webbitech mastero private limited">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/real-estate-website-in-chennai.webp"
                                            alt="webbitech mastero private limited">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/real-estate-website-in-trichy.webp"
                                            alt="webbitech mastero private limited">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/real-estate-website-in-theni.webp"
                                            alt="webbitech mastero private limited">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 tilt-accent-col ">
                            <div class="marquee-block">
                                <div class="marquee-inner to-left">
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/best-website-company-in-coimbatore.webp"
                                            alt="webbitech mastero private limited">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/best-website-company-in-tirupur.webp"
                                            alt="webbitech mastero private limited">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/best-website-company-in-erode.webp"
                                            alt="webbitech mastero private limited">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/best-website-company-in-salem.webp"
                                            alt="webbitech mastero private limited">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/best-website-company-in-ooty.webp"
                                            alt="webbitech mastero private limited">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/best-website-company-in-karur.webp"
                                            alt="webbitech mastero private limited">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/best-website-company-in-chennai.webp"
                                            alt="webbitech mastero private limited">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/best-website-company-in-theni.webp"
                                            alt="webbitech mastero private limited">
                                    </div>
                                    <div class="marquee-item">
                                        <img class="img-fluid marg-btm-20"
                                            src="<?php echo url(''); ?>/public/asstes/images/webfolio/best-website-company-in-tirchy.webp"
                                            alt="webbitech mastero private limited">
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
    <!--work-section-end-->
    <section class="development-wrapper padd-both-30">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="dev-img testimonial-style-ten " style="display:block;">
                        <div class="col-lg-12 col-md-12 text-center my-4">
                            <div class="webbitech-lead-form">
                                <form action="#" method="POST" class="webbitech-quick-quote">
                                    <h4 class="webbitech-form-title">Start Your Project Now!</h4>
                                    <p class="webbitech-form-subtitle">Let's build your online presence.</p>

                                    <div class="webbitech-input-group">
                                        <input type="text" class="webbitech-input-field" placeholder="Your Name"
                                            required>
                                    </div>

                                    <div class="webbitech-input-group">
                                        <input type="email" class="webbitech-input-field" placeholder="Your Email"
                                            required>
                                    </div>

                                    <div class="webbitech-input-group">
                                        <input type="tel" class="webbitech-input-field" placeholder="Phone Number"
                                            required>
                                    </div>

                                    <div class="webbitech-input-group">
                                        <input type="text" class="webbitech-input-field" placeholder="Area / Location"
                                            required>
                                    </div>

                                    <div class="webbitech-input-group">

                                        <label for="service-select" class="visually-hidden">
                                            Select a Service
                                        </label>

                                        <div class="webbitech-select-wrapper">
                                            <label for="service-select" class="visually-hidden">Select a Service</label>

                                            <select id="service-select"
                                                class="webbitech-input-field webbitech-select-service" required>
                                                <option value="" disabled selected>Select a Service</option>
                                                <option value="web-design">Web Designing</option>
                                                <option value="e-commerce">E-Commerce Website</option>
                                                <option value="app-dev">Mobile App Development</option>
                                                <option value="seo-smm">SEO / SMM</option>
                                                <option value="other">Other Digital Service</option>
                                            </select>
                                        </div>


                                    </div>

                                    <button type="submit" class="webbitech-submit-btn">
                                        GET FREE QUOTE
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="user-thumb">
                            {{-- <div class="thumb-box">
                                <div class="pattern-bg1"
                                    style="background-image: url(<?php echo url(''); ?>/public/asstes/images/webimages/custom-logo-design.png);">
                                </div>
                                <div class="pattern-bg2"
                                    style="background-image: url(<?php echo url(''); ?>/public/asstes/images/webimages/best-custom-logo-design.png);">
                                </div>
                                <figure class="thumb thumb-1">
                                    <img src="<?php echo url(''); ?>/public/asstes/images/webimages/best-custom-logo-design-coimbatore.png"
                                        alt="best mobile app development company">
                                </figure>
                                <figure class="thumb thumb-2">
                                    <img src="<?php echo url(''); ?>/public/asstes/images/webimages/best-custom-logo-design-tirupur.png"
                                        alt="best mobile app development company">
                                </figure>
                                <figure class="thumb thumb-3">
                                    <img src="<?php echo url(''); ?>/public/asstes/images/webimages/best-custom-logo-design-erode.png"
                                        alt="best mobile app development company">
                                </figure>
                                <figure class="thumb thumb-4">
                                    <img src="<?php echo url(''); ?>/public/asstes/images/webimages/best-custom-logo-design-salem.png"
                                        alt="best mobile app development company">
                                </figure>
                                <figure class="thumb thumb-5">
                                    <img src="<?php echo url(''); ?>/public/asstes/images/webimages/best-custom-logo-design-karur.png"
                                        alt="best mobile app development company">
                                </figure>
                                <figure class="thumb thumb-6">
                                    <img src="<?php echo url(''); ?>/public/asstes/images/webimages/best-custom-logo-design-trichy.png"
                                        alt="best mobile app development company">
                                </figure>
                                <figure class="thumb thumb-7">
                                    <img src="<?php echo url(''); ?>/public/asstes/images/webimages/best-custom-logo-design-chennai.png"
                                        alt="best mobile app development company">
                                </figure>
                                <figure class="thumb thumb-8">
                                    <img src="<?php echo url(''); ?>/public/asstes/images/webimages/best-custom-logo-design-theni.png"
                                        alt="best mobile app development company">
                                </figure>
                            </div> --}}



                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="development-content">
                        <h3 class="seo-heading-h1 mobile-center">
                            Website Development Company In Coimbatore, India
                        </h3>
                        <h2 class="mobile-center">
                            We Provide Best Design And Development Solutions For Your Business Needs.
                        </h2>
                        <!-- <div class="dev-img dis-b marg-btm-20 text-center" style="display:none;">
                                                                                                                                                                                                                  <img class="img-fluid" src="<?php echo url(''); ?>/public/asstes/images/Home/development-illustrator.webp"
                                                                                                                                                                                                                  alt="development-illustrator">
                                                                                                                                                                                                                  </div> -->
                        <p>
                            Webbitech is the leading Top-Notch Webdesign Company And Web Development
                            Company In India, Coimbatore and providing Best Digital Marketing And SEO
                            Serviceswhich leads to generate traffic and leads to our business. We completely
                            focus on complete client satisfaction, mobile responsive, Website quality
                            and speed. At Webbitech, we take care of the complete Website and its maintenance.If
                            you want to reach your business to the targeted audience you need to choose
                            Webbitech, as we are the leading SEO & Digital Marketing services in Coimbatore,
                            India. We are business friendly team with professional records which has
                            proven that we are the best SEO services in Coimbatore.
                        </p>
                        <div class="btn-marq-black marg-tp-30 mobile-center">
                            <a href="corporate-website-design-services-in-coimbatore">
                                View More
                                <i class="fas fa-long-arrow-right">
                                </i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('frontend.port')

    {{-- <section>
        <div class="screenshots style-4" style="background:#f0eff5;">
            <h3 class="text-center  seo-heading-h1 mb-4" style="padding-top:0px;">
                Mobile App Development Services
            </h3>
            <div class="screenshots-slider mt-4 style-4">
                <div class="swiper-container">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="img">
                                @php
                                    $url = request()->url();
                                @endphp
                                <img src="{{ $url }}/public/asstes/images/webimages/best-webdesign-company-in-coimbatore.webp"
loading="lazy" alt="best webdesign company in coimbatore">
</div>
</div>

<div class="swiper-slide">
    <div class="img">
        <img src="{{ $url }}/public/asstes/images/website-company-in-erode.webp"
            loading="lazy" alt="website company in erode">
    </div>
</div>
<div class="swiper-slide">
    <div class="img">
        <img src="{{ $url }}/public/asstes/images/website-company-in-tirupur.webp"
            loading="lazy" alt="website company in tirupur">
    </div>
</div>
<div class="swiper-slide">
    <div class="img">
        <img src="{{ $url }}/public/asstes/images/webimages/matrimony-website-in-tiruppur.webp"
            loading="lazy" alt="matrimony website in tiruppur">
    </div>
</div>
<div class="swiper-slide">
    <div class="img">
        <img src="{{ $url }}/public/asstes/images/webimages/job-portal-service-in-coimbatore.webp"
            loading="lazy" alt="job portal service in coimbatore">
    </div>
</div>
<div class="swiper-slide">
    <div class="img">
        <img src="{{ $url }}/public/asstes/images/webimages/job-portal-service-in-tiruppur.webp"
            loading="lazy" alt="job portal service in coimbatore">
    </div>
</div>
<div class="swiper-slide">
    <div class="img">
        <img src="{{ $url }}/public/asstes/images/webimages/job-portal-service-in-erode.webp"
            loading="lazy" alt="job portal service in erode">
    </div>
</div>
<div class="swiper-slide">
    <div class="img">
        <img src="{{ $url }}/public/asstes/images/webimages/real-estate-website-design-company-in-coimbatore.webp"
            loading="lazy" alt="real estate website design company in coimbatore">
    </div>
</div>
<div class="swiper-slide">
    <div class="img">
        <img src="{{ $url }}/public/asstes/images/webimages/matrimony-website-in-erode.webp"
            loading="lazy" alt="matrimony website in erode">
    </div>
</div>
<div class="swiper-slide">
    <div class="img">
        <img src="{{ $url }}/public/asstes/images/webimages/real-estate-website-design-company-in-erode.webp"
            loading="lazy" alt="real estate website design company in erode">
    </div>
</div>
<div class="swiper-slide">
    <div class="img">
        <img src="{{ $url }}/public/asstes/images/webimages/matrimony-website-in-coimbatore.webp"
            loading="lazy" alt="matrimony website in coimbatore">
    </div>
</div>
</div>
</div>
</div>
<img src="{{ $url }}/public/asstes/images/webimages/phone.png" loading="lazy"
    alt="redesigning website design company in tiruppur" class="mob-hands">
</div>
<div class="btn-marq-black marg-tp-30 text-center" style="margin-bottom: 20px;">
    <a href="mobile-apps-folio">
        View More
        <i class="fas fa-long-arrow-right">
        </i>
    </a>
</div>
<!--======e nd screenshots======- ->
                                              </section>
                                              <section class="partner-wrapper common-padding text-center">
                                              <div class="container">
                                              <div class="partner-box p-4">
                                              <h3 class="seo-heading-h1">Our Partners</h3>
                                              <div class="bottom-bar"></div>
                                              <section class="customer-logos slider mt-3">
                                              <div class="slide partner">
                                              <img class="img-fluid marg-0-auto" aria-label="Logo" src="<?php echo url(''); ?>/public/asstes/images/Home/packaging-design-company-in-coimbatore.webp" alt="Webbitech mastero private limited">
                                              </div>
                                              <div class="slide partner">
                                              <img class="img-fluid marg-0-auto" src="<?php echo url(''); ?>/public/asstes/images/Home/packaging-design-company-in-tirupur.webp" alt="Webbitech mastero private limited">
                                              </div>
                                              <div class="slide partner">
                                              <img class="img-fluid marg-0-auto" src="<?php echo url(''); ?>/public/asstes/images/Home/packaging-design-company-in-erode.webp" alt="Webbitech mastero private limited">
                                              </div>
                                              <div class="slide partner">
                                              <img class="img-fluid marg-0-auto" src="<?php echo url(''); ?>/public/asstes/images/Home/packaging-design-company-in-salem.webp" alt="Webbitech mastero private limited">
                                              </div>
                                              <div class="slide partner">
                                              <img class="img-fluid marg-0-auto" src="<?php echo url(''); ?>/public/asstes/images/Home/packaging-design-company-in-karur.webp" alt="Webbitech mastero private limited">
                                              </div>
                                              <!-- <div class="slide partner">
                                              <img class="img-fluid" src="<?php echo url(''); ?>/public/asstes/images/Home/partner-3.webp">
                                              </div> -->
</section> --}}


    </div>
    </div>
    </section>
    <section class="matrimony-wrapper padd-both-30 text-center">
        <div class="container">
            <div class="matrimony-content">
                <span>
                    LEADING TOP 10 WEB DESIGNING COMPANY IN COIMBATORE, INDIA
                </span>
                <h3 class="seo-heading-h1 clr-fff">
                    Matrimony Website in Coimbatore
                </h3>
                <p>
                    We humans have a drastic change in the technology nowadays, most of the
                    arrange marriage find the perfect match through Matrimony Website In Coimbatore,
                    India. Most of the matrimony Website design provide perfect match for the
                    visitors. So, most of the parents prefer the matrimonial Website based
                    on the caste and community. At Webbitech we Design And Develop Unique Matrimony
                    Website In Coimbatore, India based on their caste, community and their
                    ideas
                </p>
                <div class="btn-marq-white marg-tp-30 text-center">
                    <a href="matrimonial-website-design">
                        View More
                        <i class="fas fa-long-arrow-right">
                        </i>
                    </a>
                </div>
            </div>
            <div class="matrimony-position">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-6 col-md-12 text-center d-flex justify-content-center mt-3">
                            <div class="cms-box">
                                <div>
                                    <img class="img-fluid"
                                        src="<?php echo url(''); ?>/public/asstes/images/Home/e-icon.webp" alt="cms">
                                </div>
                                <div class="cms-content">
                                    <h2>
                                        Web Customization & Web CMS
                                    </h2>
                                    <p>
                                        We do provide fully customized system development services that suit your
                                        requirement. CMS Management is very easy to use. We are not only capable
                                        to customize the IT system, but also capable to do engineering customization.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 text-center d-flex justify-content-center mt-3">
                            <div class="cms-box">
                                <div>
                                    <img class="img-fluid"
                                        src="<?php echo url(''); ?>/public/asstes/images/Home/cms-icon.webp" alt="cms">
                                </div>
                                <div class="cms-content">
                                    <h2>
                                        Ecommerce & Sell Online
                                    </h2>
                                    <p>
                                        We make your selling online experience as easy as possible. We can setup
                                        your Ecommerce store within 1 hour and you can start selling within 24
                                        hours. Start your Ecommerce today and don't let your competitor get ahead
                                        of you.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="trust-wrapper padd-80 common-color">
        <div class="container">
            <div class="trust-heading text-center">
                <h3 class="seo-heading-h1">
                    Trusted by major brands
                </h3>
                <p>
                    A great website is a significant asset for any business. With more than
                    a decade of experience and expertise, we are one of the most sought-after
                    web designing & development partner for several big brands across the globe.
                </p>
            </div>
        </div>
        <div class="rbt-testimonial-area bg-color-white rbt-section-gap overflow-hidden ">
            <div class="scroll-animation-wrapper no-overlay marg-tp-50">
                <div class="scroll-animation scroll-right-left">
                    <div class="single-column-20 bg-theme-gradient-odd">
                        <div class="rbt-testimonial-box style-2">
                            <div class="inner hei-340">
                                <img src="<?php echo url(''); ?>/public/asstes/images/Home/logo/leading-webdevelopment-company-in-coimbatore.png"
                                    alt="seo speclist in coimbatore">
                            </div>
                        </div>
                    </div>
                    <div class="single-column-20 bg-theme-gradient-odd">
                        <div class="rbt-testimonial-box style-2">
                            <div class="inner hei-340">
                                <img src="<?php echo url(''); ?>/public/asstes/images/Home/logo/leading-webdevelopment-company-in-tirupur.png"
                                    alt="seo speclist in coimbatore">
                            </div>
                        </div>
                    </div>
                    <div class="single-column-20 bg-theme-gradient-odd">
                        <div class="rbt-testimonial-box style-2">
                            <div class="inner hei-340">
                                <img src="<?php echo url(''); ?>/public/asstes/images/Home/logo/leading-webdevelopment-company-in-erode.png"
                                    alt="seo speclist in coimbatore">
                            </div>
                        </div>
                    </div>
                    <div class="single-column-20 bg-theme-gradient-odd">
                        <div class="rbt-testimonial-box style-2">
                            <div class="inner hei-340">
                                <img src="<?php echo url(''); ?>/public/asstes/images/Home/logo/leading-webdevelopment-company-in-salem.png"
                                    alt="seo speclist in coimbatore">
                            </div>
                        </div>
                    </div>
                    <div class="single-column-20 bg-theme-gradient-odd">
                        <div class="rbt-testimonial-box style-2">
                            <div class="inner hei-340">
                                <img src="<?php echo url(''); ?>/public/asstes/images/Home/logo/leading-webdevelopment-company-in-karur.png"
                                    alt="seo speclist in coimbatore">
                            </div>
                        </div>
                    </div>
                    <div class="single-column-20 bg-theme-gradient-odd">
                        <div class="rbt-testimonial-box style-2">
                            <div class="inner hei-340">
                                <img src="<?php echo url(''); ?>/public/asstes/images/Home/logo/leading-webdevelopment-company-in-trichy.png"
                                    alt="seo speclist in coimbatore">
                            </div>
                        </div>
                    </div>
                    <div class="single-column-20 bg-theme-gradient-odd">
                        <div class="rbt-testimonial-box style-2">
                            <div class="inner hei-340">
                                <img src="<?php echo url(''); ?>/public/asstes/images/Home/logo/leading-webdevelopment-company-in-ooty.png"
                                    alt="seo speclist in coimbatore">
                            </div>
                        </div>
                    </div>
                    <div class="single-column-20 bg-theme-gradient-odd">
                        <div class="rbt-testimonial-box style-2">
                            <div class="inner hei-340">
                                <img src="<?php echo url(''); ?>/public/asstes/images/Home/logo/leading-webdevelopment-company-in-chennai.png"
                                    alt="seo speclist in coimbatore">
                            </div>
                        </div>
                    </div>
                    <div class="single-column-20 bg-theme-gradient-odd">
                        <div class="rbt-testimonial-box style-2">
                            <div class="inner hei-340">
                                <img src="<?php echo url(''); ?>/public/asstes/images/Home/logo/leading-webdevelopment-company-in-namakkal.png"
                                    alt="seo speclist in coimbatore">
                            </div>
                        </div>
                    </div>
                    <div class="single-column-20 bg-theme-gradient-odd">
                        <div class="rbt-testimonial-box style-2">
                            <div class="inner hei-340">
                                <img src="<?php echo url(''); ?>/public/asstes/images/Home/logo/leading-webdevelopment-company-in-peelamedu.webp"
                                    alt="seo speclist in coimbatore">
                            </div>
                        </div>
                    </div>
                    <div class="single-column-20 bg-theme-gradient-odd">
                        <div class="rbt-testimonial-box style-2">
                            <div class="inner hei-340">
                                <img src="<?php echo url(''); ?>/public/asstes/images/Home/logo/leading-webdevelopment-company-in-theni.webp"
                                    alt="seo speclist in coimbatore">
                            </div>
                        </div>
                    </div>
                    <div class="single-column-20 bg-theme-gradient-odd">
                        <div class="rbt-testimonial-box style-2">
                            <div class="inner hei-340">
                                <img src="<?php echo url(''); ?>/public/asstes/images/Home/logo/leading-webdevelopment-company-in-ukkadam.png"
                                    alt="seo speclist in coimbatore">
                            </div>
                        </div>
                    </div>
                    <div class="single-column-20 bg-theme-gradient-odd">
                        <div class="rbt-testimonial-box style-2">
                            <div class="inner hei-340">
                                <img src="<?php echo url(''); ?>/public/asstes/images/Home/logo/leading-webdevelopment-company-in-gandhipuram.png"
                                    alt="seo speclist in coimbatore">
                            </div>
                        </div>
                    </div>
                    <div class="single-column-20 bg-theme-gradient-odd">
                        <div class="rbt-testimonial-box style-2">
                            <div class="inner hei-340">
                                <img src="<?php echo url(''); ?>/public/asstes/images/Home/logo/leading-webdevelopment-company-in-singanallur.webp"
                                    alt="seo speclist in coimbatore">
                            </div>
                        </div>
                    </div>
                    <div class="single-column-20 bg-theme-gradient-odd">
                        <div class="rbt-testimonial-box style-2">
                            <div class="inner hei-340">
                                <img src="<?php echo url(''); ?>/public/asstes/images/Home/logo/leading-webdevelopment-company-in-avinashi.png"
                                    alt="seo speclist in coimbatore">
                            </div>
                        </div>
                    </div>
                    <div class="single-column-20 bg-theme-gradient-odd">
                        <div class="rbt-testimonial-box style-2">
                            <div class="inner hei-340">
                                <img src="<?php echo url(''); ?>/public/asstes/images/Home/logo/leading-webdevelopment-company-in-vadavali.webp"
                                    alt="seo speclist in coimbatore">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- left animation -->
        </div>
    </section>
    <!--maintance-section-start-->
    <section class="maintenance-wrapper padd-80 common-colo">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="maintenance-content">
                        <h3 class="mobile-center seo-heading-h1">
                            Our Clients Trust us With Their Brand, You can too!
                        </h3>
                        <p>
                            We work with great clients all over the world to deliver compelling, out-of-box
                            and engaging interactive web design & experiences across all digital platforms.
                            Web Design, Mobile Apps Development (IOS/Android) , Online Branding, Social
                            Engagement, Creative Design, E-Commerce, On-Demand Web Solution: You name
                            it; we've done it!
                        </p>
                        <h2 class="mobile-center">
                            Web Maintenance
                        </h2>
                        <p>
                            You have a corporate Website. Great! You got a creative identity. Good!
                            What about a good team to maintain your Website or identity? Most clients
                            would just go "Mmmmmm..."
                        </p>
                        <p>
                            Starting a Website is a tough job. Maintaining a Website is much more
                            difficult. We truly understand your concerns. Hence, let us take care of
                            them for you. We guarantee you that you'll enjoy your business.
                        </p>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="maintenance-img text-center">
                        <img class="img-fluid"
                            src="<?php echo url(''); ?>/public/asstes/images/Home/maintanence-illustration.svg"
                            alt="website maintance specialist in coimbatore">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--choose-section-start-->
    <section class="choose-wrapper padd-both-30">
        <div class="container-fluid common-spacing">
            <div class="choose-content text-center">
                <span class="clr-ff5a01">
                    WHY CHOOSE Webbitech?
                </span>
                <h3 class="seo-heading-h1 lh-3 clr-fff">
                    As Your Website
                    Designand and Development Services Partner?
                </h3>
                <p>
                    Webbitech has the best web designer and web developer who take care of
                    the complete Website designing and developing. We customize and develop
                    the Website in India, Coimbatore. Webbitech helps to run your business
                    without any stress by designing and developing the Website and reaching
                    the targeted audience. We Design And Develop The Website At Affordable
                    Price and we deliver the Websites on the time. We customize completely
                    depending upon the client requirement and we suggest designs and themes
                    which suits your business. Our head branch is located in Coimbatore, southern
                    part of India and we are delivering our clients with unique and creative
                    Website
                </p>
                <div class="btn-marq-white marg-tp-30 mt-3 text-center">
                    <a href="webbitech-contact">
                        Get Quote
                        <i class="fas fa-long-arrow-right">
                        </i>
                    </a>
                </div>
            </div>
        </div>
    </section>
    {{-- <section class="step-wrapper  transactions-work">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <div class="steps-content">
                        <span>
                            3 Steps
                        </span>
                        <h3 class="seo-heading-h1">
                            How Your Web Works In 3 Steps
                        </h3>
                        <p>
                            With Webbitech , we help customers to achieve the goal of a successful
                            Website with the 3 simple principal steps.
                        </p>
                    </div>
                </div>
                <div class="col-lg-7 col-md-12 col-sm-12 inner-column">
                    <div id="content_block_40">
                        <div class="inner-box">
                            <div class="single-items wow fadeInLeft" data-wow-delay="00ms" data-wow-duration="1500ms">
                                <div class="count-box"
                                    style="background-image: url(<?php echo url(''); ?>/public/asstes/images/webimages/icon-9.png);">
                                    01
                                </div>
                                <div class="box">
                                    <div class="pattern-bg">
                                        <div class="pattern-1"
                                            style="background-image: url(<?php echo url(''); ?>/public/asstes/images/webimages/shap-19.png);">
                                        </div>
                                        <div class="pattern-2"
                                            style="background-image: url(<?php echo url(''); ?>/public/asstes/images/webimages/shap-20.png);">
                                        </div>
                                    </div>
                                    <h2>
                                        <a href="#">
                                            Plan & Develop
                                        </a>
                                    </h2>
                                    <div class="text">
                                        We plan to fulfill customer’s requirements; We develop it according to
                                        the plan.
                                    </div>
                                </div>
                            </div>
                            <div class="single-items wow fadeInLeft" data-wow-delay="300ms" data-wow-duration="1500ms">
                                <div class="count-box"
                                    style="background-image: url(<?php echo url(''); ?>/public/asstes/images/webimages/icon-10.png);">
                                    02
                                </div>
                                <div class="box">
                                    <div class="pattern-bg">
                                        <div class="pattern-1"
                                            style="background-image: url(<?php echo url(''); ?>/public/asstes/images/webimages/shap-19.png);">
                                        </div>
                                        <div class="pattern-2"
                                            style="background-image: url(<?php echo url(''); ?>/public/asstes/images/webimages/shap-21.png);">
                                        </div>
                                    </div>
                                    <h2>
                                        <a href="#">
                                            Review & Improve
                                        </a>
                                    </h2>
                                    <div class="text">
                                        We review to search for weakest links; We improve it to become finest
                                        product.
                                    </div>
                                </div>
                            </div>
                            <div class="single-items wow fadeInLeft" data-wow-delay="600ms" data-wow-duration="1500ms">
                                <div class="count-box"
                                    style="background-image: url(<?php echo url(''); ?>/public/asstes/images/webimages/icon-11.png);">
                                    03
                                </div>
                                <div class="box">
                                    <div class="pattern-bg">
                                        <div class="pattern-1"
                                            style="background-image: url(<?php echo url(''); ?>/public/asstes/images/webimages/shap-19.png);">
                                        </div>
                                        <div class="pattern-2"
                                            style="background-image: url(<?php echo url(''); ?>/public/asstes/images/webimages/shap-22.png);">
                                        </div>
                                    </div>
                                    <h2>
                                        <a href="#">
                                            Market & Promote
                                        </a>
                                    </h2>
                                    <div class="text">
                                        We market it at the top position; We promote it to the right audience
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="col-lg-7">
                                                                                                                          <div class="row align-items-center">
                                                                                                                          <div class="col-lg-6 pt-4">
                                                                                                                          <div class="steps-box">
                                                                                                                          <div class="count">
                                                                                                                          <span>1</span>
                                                                                                                          </div>
                                                                                                                          <h2>Plan & Develop</h2>
                                                                                                                          <p>We plan to fulfill customer’s requirements; We develop it according to the plan.
                                                                                                                          </p>
                                                                                                                          </div>
                                                                                                                          </div>
                                                                                                                          <div class="col-lg-6">
                                                                                                                          <div class="row">
                                                                                                                          <div class="col-lg-12 pt-4">
                                                                                                                          <div class="steps-box">
                                                                                                                          <div class="count">
                                                                                                                          <span>2</span>
                                                                                                                          </div>
                                                                                                                          <h2>Review & Improve</h2>
                                                                                                                          <p>We review to search for weakest links; We improve it to become finest
                                                                                                                          product.</p>
                                                                                                                          </div>
                                                                                                                          </div>
                                                                                                                          <div class="col-lg-12 pt-4">
                                                                                                                          <div class="steps-box">
                                                                                                                          <div class="count">
                                                                                                                          <span>3</span>
                                                                                                                          </div>
                                                                                                                          <h2>Market & Promote</h2>
                                                                                                                          <p>We market it at the top position; We promote it to the right audience.
                                                                                                                          </p>
                                                                                                                          </div>
                                                                                                                          </div>
                                                                                                                          </div>
                                                                                                                          </div>
                                                                                                                          </div>
                                                                                                                          </div> -->
            </div>
        </div>
    </section> --}}


    <section>
        <div class="container py-4">
            <div class="sec-title">
                <h3 class="sec-title-p">Innovative Website Design and Website Development Services in Coimbatore Across
                    Multiple Industries and Sectors</h3>
            </div>

            <div class="row industry-grid-compact">

                <div class="col-md-3 col-12 py-3">
                    <div class="category-card mobile-icon-only">
                        <i class="fas fa-shopping-cart category-icon"></i>
                        <div class="category-text">E-commerce & Retail</div>
                    </div>
                </div>

                <div class="col-md-3 col-12 py-3">
                    <div class="category-card mobile-icon-only">
                        <i class="fas fa-heartbeat category-icon"></i>
                        <div class="category-text">Healthcare</div>
                    </div>
                </div>

                <div class="col-md-3 col-12 py-3">
                    <div class="category-card mobile-icon-only">
                        <i class="fas fa-building category-icon"></i>
                        <div class="category-text">Real Estate</div>
                    </div>
                </div>

                <div class="col-md-3 col-12 py-3">
                    <div class="category-card mobile-icon-only">
                        <i class="fas fa-graduation-cap category-icon"></i>
                        <div class="category-text">Education</div>
                    </div>
                </div>

                <div class="col-md-3 col-12 py-3">
                    <div class="category-card mobile-icon-only">
                        <i class="fas fa-car category-icon"></i>
                        <div class="category-text">Automotive</div>
                    </div>
                </div>

                <div class="col-md-3 col-12 py-3">
                    <div class="category-card mobile-icon-only">
                        <i class="fas fa-money-bill-wave category-icon"></i>
                        <div class="category-text">Financial Services</div>
                    </div>
                </div>

                <div class="col-md-3 col-12 py-3">
                    <div class="category-card mobile-icon-only">
                        <i class="fas fa-laptop-code category-icon"></i>
                        <div class="category-text">Technology & Software</div>
                    </div>
                </div>

                <div class="col-md-3 col-12 py-3">
                    <div class="category-card mobile-icon-only">
                        <i class="fas fa-suitcase-rolling category-icon"></i>
                        <div class="category-text">Travel & Hospitality</div>
                    </div>
                </div>

                <div class="col-md-3 col-12 py-3">
                    <div class="category-card mobile-icon-only">
                        <i class="fas fa-hard-hat category-icon"></i>
                        <div class="category-text">Construction Services</div>
                    </div>
                </div>

                <div class="col-md-3 col-12 py-3">
                    <div class="category-card mobile-icon-only">
                        <i class="fas fa-industry category-icon"></i>
                        <div class="category-text">Manufacturing & Industrial</div>
                    </div>
                </div>

                <div class="col-md-3 col-12 py-3">
                    <div class="category-card mobile-icon-only">
                        <i class="fas fa-tv category-icon"></i>
                        <div class="category-text">Entertainment & Media</div>
                    </div>
                </div>

                <div class="col-md-3 col-12 py-3">
                    <div class="category-card mobile-icon-only">
                        <i class="fas fa-utensils category-icon"></i>
                        <div class="category-text">Food & Beverage</div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="gx-webdev-section">
        <div class="gx-heading-wrap text-center">
            <span class="gx-heading-subtitle">OUR EXPERT WEB SOLUTIONS</span>

            <h2 class="gx-heading-title">
                Complete Website Design and Web Development Guide
            </h2>


        </div>
        <div class="gx-webdev-container">





            <!-- LEFT SIDEBAR -->
            <div class="gx-webdev-sidebar">
                <h2 class="gx-webdev-title">Website Design and Web Development Guide</h2>

                <ul class="gx-webdev-tablist">
                    <li class="gx-tab-btn active" data-tab="tab1">What Are Web Development Services?</li>
                    <li class="gx-tab-btn" data-tab="tab2">Why Your Business Needs It</li>
                    <li class="gx-tab-btn" data-tab="tab3">Types of Web Development</li>
                    <li class="gx-tab-btn" data-tab="tab4">Custom Website Development</li>
                    <li class="gx-tab-btn" data-tab="tab5">E-Commerce Development</li>
                    <li class="gx-tab-btn" data-tab="tab6">CMS Solutions</li>
                    <li class="gx-tab-btn" data-tab="tab7">Web App Development</li>
                    <li class="gx-tab-btn" data-tab="tab8">API Integration</li>
                    <li class="gx-tab-btn" data-tab="tab9">Website Maintenance</li>
                    <li class="gx-tab-btn" data-tab="tab10">Choosing a Partner</li>
                    <li class="gx-tab-btn" data-tab="tab11">Development Process</li>
                    <li class="gx-tab-btn" data-tab="tab12">Latest Trends</li>
                    <li class="gx-tab-btn" data-tab="tab13">Why Website Design Matters</li>
                    <li class="gx-tab-btn" data-tab="tab14">Key Design Elements</li>
                    <li class="gx-tab-btn" data-tab="tab15">Types of Website Design</li>
                    <li class="gx-tab-btn" data-tab="tab16">Website Design Process</li>
                </ul>
            </div>

            <!-- RIGHT CONTENT -->
            <div class="gx-webdev-content">

                <div class="gx-tab-content active" id="tab1">
                    <h3>What Exactly Are Web Development Services?</h3>
                    <p>Web development services encompass the process of creating, building, and maintaining websites or web
                        applications. These services include everything from designing visually appealing web pages to
                        programming complex functionalities and ensuring the website operates smoothly across all devices.
                        Essentially, web development services transform ideas into fully functional online platforms that
                        cater to business needs and user expectations.</p>
                </div>

                <div class="gx-tab-content" id="tab2">
                    <h3>Why Your Business Needs Web Development Services</h3>
                    <p>In today’s digital age, a strong online presence is crucial for businesses. Web development services
                        help businesses showcase their products, services, and brand identity effectively. A professionally
                        developed website improves user experience, enhances credibility, increases visibility in search
                        engines, and drives customer engagement. Moreover, with mobile browsing on the rise, web development
                        ensures your website is responsive and accessible across all devices, helping businesses stay
                        competitive.</p>
                </div>

                <div class="gx-tab-content" id="tab3">
                    <h3>Different Types of Web Development Services</h3>
                    <p>Web development services can be categorized based on the type of functionality or platform required.
                        These include custom website development, e-commerce solutions, content management systems (CMS),
                        web application development, API integration, and ongoing website maintenance. Each type addresses
                        specific business needs and offers tailored solutions for growth and efficiency.</p>
                </div>

                <div class="gx-tab-content" id="tab4">
                    <h3>Professional Custom Website Development Solutions</h3>
                    <p>Custom website development focuses on creating unique, tailor-made websites that reflect the brand’s
                        identity and meet specific business objectives. Unlike template-based websites, custom solutions
                        offer flexibility, scalability, and personalized functionality. This approach is ideal for
                        businesses looking to stand out in a competitive digital landscape.</p>
                </div>

                <div class="gx-tab-content" id="tab5">
                    <h3>Professional Custom E-Commerce Development Services</h3>
                    <p>E-commerce development services enable businesses to sell products and services online through secure
                        and user-friendly platforms. These services include shopping cart integration, payment gateway
                        setup, product catalog management, and order tracking systems. E-commerce development ensures a
                        seamless online shopping experience, helping businesses increase sales and customer satisfaction.
                    </p>
                </div>

                <div class="gx-tab-content" id="tab6">
                    <h3>Efficient CMS Solutions for Businesses and Websites</h3>
                    <p>A Content Management System (CMS) allows businesses to easily create, edit, and manage website
                        content without extensive technical knowledge. Popular CMS platforms like WordPress, Joomla, and
                        Drupal provide flexibility, scalability, and ease of use. CMS development services help businesses
                        maintain fresh and relevant content, which is essential for SEO and audience engagement.</p>
                </div>

                <div class="gx-tab-content" id="tab7">
                    <h3>Comprehensive Web App Development Services</h3>
                    <p>Web application development services focus on creating interactive and dynamic applications that run
                        on web browsers. Unlike standard websites, web applications offer advanced functionality, such as
                        user accounts, data processing, dashboards, and real-time updates. These services are crucial for
                        businesses that require complex workflows or customer interaction online.</p>
                </div>

                <div class="gx-tab-content" id="tab8">
                    <h3>Seamless API Integration and Development for Business</h3>
                    <p>APIs (Application Programming Interfaces) enable websites and applications to communicate with other
                        software systems. Web development services involving API integration allow businesses to connect
                        their platforms with third-party services like payment gateways, social media, analytics tools, and
                        more. This integration streamlines operations, enhances functionality, and improves the overall user
                        experience.</p>
                </div>

                <div class="gx-tab-content" id="tab9">
                    <h3>Reliable Website Maintenance & Support Services</h3>
                    <p>Website maintenance and support services ensure that a website remains secure, updated, and fully
                        operational. Regular maintenance includes software updates, security checks, bug fixes, content
                        updates, and performance optimization. Reliable maintenance services prevent downtime, protect
                        against cyber threats, and keep the website aligned with evolving business needs.</p>
                </div>

                <div class="gx-tab-content" id="tab10">
                    <h3>Choosing the Best Web Development Partner for Your Business</h3>
                    <p>Selecting the right web development partner is crucial for project success. Businesses should look
                        for experienced developers with a proven track record, technical expertise, creative skills, and the
                        ability to understand business goals. A good partner will offer consultation, customized solutions,
                        timely delivery, and ongoing support to ensure the website meets expectations.</p>
                </div>

                <div class="gx-tab-content" id="tab11">
                    <h3>How the Web Development Process Works</h3>
                    <p>The web development process typically follows these key steps:<br>
                        1. Requirement Analysis<br>
                        2. Planning<br>
                        3. Designing<br>
                        4. Development<br>
                        5. Testing<br>
                        6. Deployment<br>
                        7. Maintenance<br>
                        This structured process ensures the delivery of high-quality websites tailored to business
                        objectives.</p>
                </div>

                <div class="gx-tab-content" id="tab12">
                    <h3>Latest Trends Shaping Modern Web Development</h3>
                    <p>Current trends include progressive web apps (PWAs), AI-powered websites, voice search optimization,
                        motion UI, headless CMS, and cybersecurity enhancements. Staying updated with these trends allows
                        businesses to offer modern, fast, and engaging online experiences.</p>
                </div>

                <div class="gx-tab-content" id="tab13">
                    <h3>Why Website Design is Important</h3>
                    <p>A strong website design is essential because:<br>
                        • First Impressions Matter<br>
                        • Improves User Experience<br>
                        • Boosts Credibility<br>
                        • Supports SEO<br>
                        • Increases Conversions</p>
                </div>

                <div class="gx-tab-content" id="tab14">
                    <h3>Key Elements of Effective Website Design</h3>
                    <p>1. Layout & Structure<br>
                        2. Visual Design<br>
                        3. Responsive Design<br>
                        4. Loading Speed<br>
                        5. Content<br>
                        6. Call-to-Actions (CTAs)</p>
                </div>

                <div class="gx-tab-content" id="tab15">
                    <h3>Types of Website Design</h3>
                    <p>1. Static Websites<br>
                        2. Dynamic Websites<br>
                        3. E-Commerce Websites<br>
                        4. Responsive Websites<br>
                        5. Single Page Websites</p>
                </div>

                <div class="gx-tab-content" id="tab16">
                    <h3>Website Design Process</h3>
                    <p>1. Planning<br>
                        2. Wireframing<br>
                        3. Designing<br>
                        4. Development<br>
                        5. Testing<br>
                        6. Launch<br>
                        7. Maintenance</p>
                </div>

            </div>
        </div>
    </section>

    <script>
        const tabs = document.querySelectorAll(".gx-tab-btn");
        const contents = document.querySelectorAll(".gx-tab-content");

        tabs.forEach(tab => {
            tab.addEventListener("click", () => {
                tabs.forEach(t => t.classList.remove("active"));
                contents.forEach(c => c.classList.remove("active"));

                tab.classList.add("active");
                document.getElementById(tab.dataset.tab).classList.add("active");
            });
        });
    </script>


    <!--<section class="news-section">-->
    <!--<div class="container">-->
    <!--<h3 class="marg-btm-30 mobile-center seo-heading-h1">Latest News Feed</h3>-->
    <!--<div class="row">-->
    <!--<div class="col-lg-4 col-md-4 col-sm-12 news-column marg-btm-20">-->
    <!--<div class="news-block-one">-->
    <!--<div class="inner-box">-->
    <!--<figure class="image-box"><a href="digital-marketing"><img src="<?php echo url(''); ?>/public/asstes/images/Home/Photo.webp" alt="Digital Marketing"></a></figure>-->
    <!--<div class="hover-move">-->
    <!--<h3>Digital Marketing</h3>-->
    <!--<div class=""><a href="digital-marketing">Read More <i class="fas fa-long-arrow-right"> </i></a></div>-->
    <!--</div>-->
    <!--</div>-->
    <!--</div>-->
    <!--</div>-->
    <!--<div class="col-lg-4 col-md-4 col-sm-12 news-column marg-btm-20">-->
    <!--<div class="news-block-one">-->
    <!--<div class="inner-box">-->
    <!--<figure class="image-box"><a href="ecommerce-website"><img src="<?php echo url(''); ?>/public/asstes/images/Home/Photo-1.webp" alt="E-Commerce Website"></a></figure>-->
    <!--<div class="hover-move">-->
    <!--<h3><a href="ecommerce-website"> E-Commerce Website </a></h3>-->
    <!--<div class=""><a href="ecommerce-website">Read More <i class="fas fa-long-arrow-right"> </i></a></div>-->
    <!--</div>-->
    <!--</div>-->
    <!--</div>-->
    <!--</div>-->
    <!--<div class="col-lg-4 col-md-4 col-sm-12 news-column marg-btm-20">-->
    <!--<div class="news-block-one">-->
    <!--<div class="inner-box">-->
    <!--<figure class="image-box"><a href="web-design-company"><img src="<?php echo url(''); ?>/public/asstes/images/Home/Photo-2.webp" alt="Website Design Company"></a></figure>-->
    <!--<div class="hover-move">-->
    <!--<h3>Website Design Company</h3>-->
    <!--<div class=""><a href="web-design-company">Read More <i class="fas fa-long-arrow-right"> </i></a></div>-->
    <!--</div>-->
    <!--</div>-->
    <!--</div>-->
    <!--</div>-->
    <!--</div>-->
    <!--<div class="btn-marq-black marg-tp-30 mt-3 text-center">-->
    <!--<a href="blog">View all <i class="fas fa-long-arrow-right"> </i>-->
    <!--</a>-->
    <!--</div>-->
    <!--</div></section>-->
    <section class="padd-both-40 work-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <a href="https://businessfirms.co/company/webbitech" target="_blank">
                            <img alt="company widget"
                                src="<?php echo url(''); ?>/public/asstes/images/bfirms-certified.webp">
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <a href=https://www.itfirms.co/top-mobile-app-development-companies-india/ target="_blank">
                            <img alt="top mobile app development companies india"
                                src=<?php echo url(''); ?>/public/asstes/images/itfirms-top-web-developers-india-badge-2023.webp>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <a href="" target="_blank">
                            <img src="<?php echo url(''); ?>/public/asstes/images/web-development-companies-round-square-badge.webp"
                                alt="eCommerce Development Companies">
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <a href="" target="_blank">
                            <img src="<?php echo url(''); ?>/public/asstes/images/top-ecommerce-development-company-badge.webp"
                                alt="eCommerce Development Companies">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="seo-wrapper download-apps">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 image-column">
                    <!-- <div class="dev-img dis-n" style="display:block;">
                                                                                                                                                                                                                <img class="img-fluid" src="<?php echo url(''); ?>/public/asstes/images/Home/seo-illustration.webp"
                                                                                                                                                                                                                alt="development-illustrator">
                                                                                                                                                                                                                </div> -->
                    <h3 class="mobile-center dis-b seo-heading-h1" style="display:none;">
                        Best SEO Experts In Coimbatore, India.
                    </h3>
                    <h2 class="mobile-center dis-b" style="display:none;">
                        Looking for SEO Service In Coimbatore, India .
                    </h2>
                    <div id="image_block_16">
                        <div class="image-box">
                            <div class="bg-layer  wow slideInLeft" data-wow-delay="00ms" data-wow-duration="1500ms"
                                style="background-image: url(<?php echo url(''); ?>/public/asstes/images/webimages/image-shap-6.webp);">
                            </div>
                            <figure class=" image-1 wow slideInLeft" data-wow-delay="300ms" data-wow-duration="1500ms">
                                <img src="<?php echo url(''); ?>/public/asstes/images/webimages/mobile-app-development-in-coimbatore.webp"
                                    alt="SEO Service In Coimbatore">
                            </figure>
                            <figure class=" image-2 wow slideInLeft" data-wow-delay="600ms" data-wow-duration="1500ms">
                                <img src="<?php echo url(''); ?>/public/asstes/images/webimages/IOS-app-development-in-coimbatore.png"
                                    alt="SEO Service In Coimbatore">
                            </figure>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="seo-content">
                        <h3 class="mobile-center dis-n seo-heading-h1" style="display:block;">
                            Best SEO Experts In Coimbatore, India.
                        </h3>
                        <h2 class="mobile-center dis-n" style="display:block;">
                            Looking for SEO Service In Coimbatore, India .
                        </h2>
                        <p>
                            You don’t need to get worried about your Website ranking. Webbitech SEO
                            Experts has deep knowledge in SEO strategies and they have proven results.
                            They have generated many leads and sales for our clients. We have more
                            than 10 years of experience. They are many business owners who have received
                            enquires for their business by seeing search engines. We rank your Website
                            in top Search Engine Ranking Pages
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================
                               FAQ SECTION
                        ========================= -->


    <section class="faq-ultra-section">
        <div class="container">
            <h2 class="faq-ultra-title">Frequently Asked Questions</h2>

            <div class="faq-ultra-wrapper">

                <!-- FAQ 1 -->
                <div class="faq-ultra-item">
                    <div class="faq-ultra-question">
                        <p>Which company is best for web designing?</p>
                        <span class="faq-ultra-icon">+</span>
                    </div>
                    <div class="faq-ultra-answer">
                        <p>
                            Webbitech is one of the best web designing companies, offering creative, responsive,
                            and professional website solutions tailored to your business needs such as static,
                            dynamic, and mobile-friendly websites.
                        </p>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="faq-ultra-item">
                    <div class="faq-ultra-question">
                        <p>How much does a website designer cost?</p>
                        <span class="faq-ultra-icon">+</span>
                    </div>
                    <div class="faq-ultra-answer">
                        <p>
                            The cost varies depending on project size, website features, design style, and timelines.
                            Designers typically evaluate your requirements and provide a customized quote.
                        </p>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="faq-ultra-item">
                    <div class="faq-ultra-question">
                        <p>What is the cost of basic website design?</p>
                        <span class="faq-ultra-icon">+</span>
                    </div>
                    <div class="faq-ultra-answer">
                        <p>
                            Basic website design cost depends on pages, layout, responsiveness, and customization.
                            Instead of fixed pricing, designers provide a tailored quote based on your goals.
                        </p>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="faq-ultra-item">
                    <div class="faq-ultra-question">
                        <p>What is the best company for web development?</p>
                        <span class="faq-ultra-icon">+</span>
                    </div>
                    <div class="faq-ultra-answer">
                        <p>
                            Webbitech is a preferred web development company known for building responsive, scalable,
                            and SEO-friendly websites and applications tailored to your business growth.
                        </p>
                    </div>
                </div>

                <!-- FAQ 5 -->
                <div class="faq-ultra-item">
                    <div class="faq-ultra-question">
                        <p>How much does website design & development cost?</p>
                        <span class="faq-ultra-icon">+</span>
                    </div>
                    <div class="faq-ultra-answer">
                        <p>
                            Cost depends on features, design complexity, pages, and customization needs. Webbitech provides
                            custom quotes after understanding your project scope.
                        </p>
                    </div>
                </div>

                <!-- FAQ 6 -->
                <div class="faq-ultra-item">
                    <div class="faq-ultra-question">
                        <p>How do I choose the best website development company?</p>
                        <span class="faq-ultra-icon">+</span>
                    </div>
                    <div class="faq-ultra-answer">
                        <p>
                            Choose a company with a strong portfolio, proven experience, technical expertise, clear
                            communication,
                            and the ability to deliver custom solutions tailored to your industry.
                        </p>
                    </div>
                </div>

                <!-- FAQ 7 -->
                <div class="faq-ultra-item">
                    <div class="faq-ultra-question">
                        <p>How are web development and web design different?</p>
                        <span class="faq-ultra-icon">+</span>
                    </div>
                    <div class="faq-ultra-answer">
                        <p>
                            Web design focuses on UI/UX and visual layout, while web development involves turning the design
                            into a fully functional and interactive website using coding and server-side technologies.
                        </p>
                    </div>
                </div>

                <!-- FAQ 8 -->
                <div class="faq-ultra-item">
                    <div class="faq-ultra-question">
                        <p>Why is responsive design important?</p>
                        <span class="faq-ultra-icon">+</span>
                    </div>
                    <div class="faq-ultra-answer">
                        <p>
                            Responsive design ensures your website looks perfect on all devices—mobiles, tablets,
                            desktops—improving user experience and boosting conversions.
                        </p>
                    </div>
                </div>

                <!-- FAQ 9 -->
                <div class="faq-ultra-item">
                    <div class="faq-ultra-question">
                        <p>Why is SEO important for a website?</p>
                        <span class="faq-ultra-icon">+</span>
                    </div>
                    <div class="faq-ultra-answer">
                        <p>
                            SEO helps your website rank higher on Google, increases visibility, brings organic traffic,
                            and improves trust with customers.
                        </p>
                    </div>
                </div>

                <!-- FAQ 10 -->
                <div class="faq-ultra-item">
                    <div class="faq-ultra-question">
                        <p>Why is website speed optimization important?</p>
                        <span class="faq-ultra-icon">+</span>
                    </div>
                    <div class="faq-ultra-answer">
                        <p>
                            Faster websites provide better user experience, reduce bounce rates, and significantly
                            improve your search engine rankings.
                        </p>
                    </div>
                </div>

                <!-- FAQ 11 -->
                <div class="faq-ultra-item">
                    <div class="faq-ultra-question">
                        <p>How much does it cost to hire a website design company?</p>
                        <span class="faq-ultra-icon">+</span>
                    </div>
                    <div class="faq-ultra-answer">
                        <p>
                            Pricing depends on your requirements, number of pages, design complexity, and additional
                            services.
                            Most companies offer customized quotes.
                        </p>
                    </div>
                </div>

                <!-- FAQ 12 -->
                <div class="faq-ultra-item">
                    <div class="faq-ultra-question">
                        <p>Do website design companies offer eCommerce development?</p>
                        <span class="faq-ultra-icon">+</span>
                    </div>
                    <div class="faq-ultra-answer">
                        <p>
                            Yes, most companies offer complete eCommerce solutions including online stores,
                            product management, payment integration, and security features.
                        </p>
                    </div>
                </div>

                <!-- FAQ 13 -->
                <div class="faq-ultra-item">
                    <div class="faq-ultra-question">
                        <p>Why should I hire a professional web development company?</p>
                        <span class="faq-ultra-icon">+</span>
                    </div>
                    <div class="faq-ultra-answer">
                        <p>
                            Professionals offer quality design, clean coding, responsiveness, SEO optimization,
                            scalability, and long-term support—ensuring your website delivers results.
                        </p>
                    </div>
                </div>

                <!-- FAQ 14 -->
                <div class="faq-ultra-item">
                    <div class="faq-ultra-question">
                        <p>Do you provide custom web development services?</p>
                        <span class="faq-ultra-icon">+</span>
                    </div>
                    <div class="faq-ultra-answer">
                        <p>
                            Yes, we offer fully customized web development tailored to your business goals,
                            brand identity, and feature requirements.
                        </p>
                    </div>
                </div>

                <!-- FAQ 15 -->
                <div class="faq-ultra-item">
                    <div class="faq-ultra-question">
                        <p>What does a website designing company do?</p>
                        <span class="faq-ultra-icon">+</span>
                    </div>
                    <div class="faq-ultra-answer">
                        <p>
                            A website designing company creates visually appealing, responsive, and user-friendly
                            websites while also handling layout, graphics, SEO, and maintenance.
                        </p>
                    </div>
                </div>

                <!-- FAQ 16 -->
                <div class="faq-ultra-item">
                    <div class="faq-ultra-question">
                        <p>Why should I hire a professional website designing company?</p>
                        <span class="faq-ultra-icon">+</span>
                    </div>
                    <div class="faq-ultra-answer">
                        <p>
                            Professionals ensure your website is attractive, functional, SEO-friendly,
                            and optimized for conversions—helping your business stand out.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <section class="new-contact-section">
        <div class="new-contact-container">

            <div class="new-quote-form-wrapper">
                <form class="new-quote-form">
                    <h3 class="new-form-title">Start Your Project Today</h3>
                    <p class="new-form-subtitle">Fill out the form and we'll get back to you within 24 hours.</p>

                    <div class="new-form-row mb-3">
                        <input type="text" placeholder="Your Name" required>
                        <input type="email" placeholder="Your Email" required>
                    </div>

                    <input type="tel" placeholder="Mobile Number" required class="mb-3">

                    <textarea placeholder="Tell us about your project..." rows="4" class="mb-3"></textarea>

                    <button type="submit" class="new-submit-btn">Request Free Quote</button>
                </form>
            </div>

            <div class="new-contact-info">
                <h2 class="new-title">Get In Touch</h2>
                <p class="new-subtitle">Business Enquiries & Direct Contact</p>

                <div class="new-contact-methods">
                    <a href="tel:+919789239293" class="new-contact-item">
                        <i class="fas fa-phone new-icon"></i>
                        <div class="new-contact-details">
                            <span class="new-contact-label">For Sales</span>
                            <span class="new-contact-value">+91 97892 39293</span>
                        </div>
                    </a>

                    <a href="tel:+918124249066" class="new-contact-item">
                        <i class="fas fa-phone new-icon"></i>
                        <div class="new-contact-details">
                            <span class="new-contact-label">For Job</span>
                            <span class="new-contact-value">+91 81242 49066</span>
                        </div>
                    </a>

                    <a href="mailto:info@webbitech.com" class="new-contact-item">
                        <i class="fas fa-envelope new-icon"></i>
                        <div class="new-contact-details">
                            <span class="new-contact-label">Mail</span>
                            <span class="new-contact-value">info@webbitech.com</span>
                        </div>
                    </a>


                </div>


                <div class="new-ratings-block">
                    <p class="new-ratings-title">Rated Excellent by Our Clients</p>
                    <div class="new-ratings-summary">
                        <div class="new-star-rating">★★★★★</div>
                        <p class="new-avg-score">4.9 / 5 Across All Platforms</p>
                    </div>
                    <div class="new-platform-logos">
                        <img src="<?php echo url(''); ?>/public/asstes/images/Home/google.png" alt="Google">

                    </div>
                </div>

            </div>
        </div>
    </section>




    <script>
        document.querySelectorAll(".faq-ultra-item").forEach((item) => {
            const question = item.querySelector(".faq-ultra-question");
            const answer = item.querySelector(".faq-ultra-answer");

            question.addEventListener("click", () => {

                // Close other items
                document.querySelectorAll(".faq-ultra-item").forEach((faq) => {
                    if (faq !== item) {
                        faq.classList.remove("active");
                        faq.querySelector(".faq-ultra-answer").style.height = 0;
                    }
                });

                // Toggle current item
                item.classList.toggle("active");

                if (item.classList.contains("active")) {
                    answer.style.height = answer.scrollHeight + "px";
                } else {
                    answer.style.height = 0;
                }
            });
        });
    </script>


    <script>
        window.addEventListener('DOMContentLoaded', function() {
            const whatsappBtn = document.querySelector('.btm-set');

            // Show tooltip when page loads
            whatsappBtn.classList.add('show-tooltip');

            // Hide after 3 seconds
            setTimeout(() => {
                whatsappBtn.classList.remove('show-tooltip');
            }, 3000);
        });
    </script>

@endsection
