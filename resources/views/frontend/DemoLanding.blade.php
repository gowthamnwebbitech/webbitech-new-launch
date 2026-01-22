<?php
ob_start();
ob_clean();

$msg = '';
// Validate and sanitize user input
$aname = isset($_POST['aname']) ? htmlspecialchars(trim($_POST['aname'])) : '';
$email = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
$message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';
$phone = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone'])) : '';
$city = isset($_POST['city']) ? htmlspecialchars(trim($_POST['city'])) : '';
$page_url = isset($_POST['page_url']) ? htmlspecialchars(trim($_POST['page_url'])) : '';
$page_name = isset($_POST['page_name']) ? htmlspecialchars(trim($_POST['page_name'])) : '';

$Date = date('Y-m-d H:i:s');
// dd($roles);
if (isset($_POST['Submits'])) {
    // $errors = '';
    // $filename4 = $_FILES['file1']['name'];
    // $filesize4 = $_FILES['file1']['size'];
    // $ext2 = strtolower(pathinfo($filename4, PATHINFO_EXTENSION));  // Improved method to get extension
    // $image_size4 = ($filesize4 / 1024);  // File size in KB

    // if (!empty($filename4)) {

    // }
    $toemail = 'info@webbitech.com';
    $subject = ' Application from ' . $aname;
    $from = stripslashes($aname) . " <$email>";
    $mime_boundary = '==Multipart_Boundary_x' . md5(mt_rand()) . 'x';

    $headers1 = "From: $from\r\n" . "MIME-Version: 1.0\r\n" . "Content-Type: multipart/mixed;\r\n" . " boundary=\"{$mime_boundary}\"";

    $message = "This is a multi-part message in MIME format.\n\n" . "--{$mime_boundary}\n" . "Content-Type: text/html; charset=\"iso-8859-1\"\n" . "Content-Transfer-Encoding: 7bit\n\n" . "<b>Message</b>: $message<br>" . "<b>Phone</b>: $phone<br>" . "<b>Email</b>: $email<br>" . "<b>Page Name</b>: $page_name<br>" . "<b>City</b>: $city<br>" . "\n\n\n";

    $res2 = mail($toemail, $subject, $message, $headers1, '-fnoreply@webbitech.in');
    // dd($res2);
    if ($res2) {
        $msg = 'Thanks for Applying with us, We will get back to you shortly!!!';
        $_SESSION['msg'] = $msg;
        header('location:' . $page_url);
        exit();
    } else {
        $msg = 'Error Occurred. Try Again!';
        $_SESSION['msg'] = $msg;
        header('location:' . $page_url);
        exit();
    }
}

?>
@extends('layouts.front')
@section('title', $dynamic_pages->m_title)
@section('description', $dynamic_pages->description)
@section('keyword', $dynamic_pages->keyword)

@section('og_content')

@endsection

@section('content')

    <style type="text/css">
        .logo-box {
            background: transparent;
        }
    </style>

    <style>
        .banner {
            background: url(public/lassets/images/mainbannerblack.png);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            width: 100%;
            /*        height: 100vh;*/
            position: relative;
            padding: 150px 0 50px 0;

        }

        .banner::after {
            content: "";
            width: 100%;
            background: #000;
            opacity: 0.49;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
        }

        .banner .banner-content {
            position: relative;
            z-index: 4;
        }

        .banner .banner-content .border-left {
            background: #fff;
            padding: 50px;
            position: relative;
            z-index: 4;
        }

        .banner .banner-content .banner-subtitle {
            font-size: 15px;
            font-weight: 400;
            color: var(--main-color);
            -webkit-animation-delay: .4s;
            animation-delay: .4s;
            line-height: 1.25em;
            display: inline-block;
            border-radius: 30px;
        }

        .banner .banner-content .banner-title {
            position: relative;
            margin-bottom: 5px;
            font-size: 40px;
            font-weight: 800;
            -webkit-animation-delay: .6s;
            animation-delay: .6s;
            color: #fff;
            text-transform: capitalize;
            position: relative;
            z-index: 4;
        }

        .banner .banner-content .banner-text {
            font-size: 18px;
            line-height: 28px;
            color: #fff;
            font-weight: 300;
            margin-bottom: 0px;
            z-index: 4;
        }

        .banner .banner-content .banner-btn {
            background: #22B8F1;
            border: 1px solid #22B8F1 !important;
            padding: 10px 40px;
            font-size: 14px;
            color: #fff !important;
            outline: none;
            border-radius: 5px;
            position: relative;
        }

        .banner .banner-content .banner-btn span {
            position: relative;
            z-index: 1;
        }

        .theme-btn-3 {
            position: relative;
            display: inline-block;
            overflow: hidden;
            padding: 12px 80px 12px 40px;
            background: 0 0;
            background: #fe5900;
            line-height: 26px;
            color: #fff;
            border: 1px solid #fe5900;
            font-weight: 500;
            border-radius: 30px;
            text-transform: capitalize;
            transition: .5s;
            cursor: pointer;
            z-index: 1
        }

        .theme-btn-3:before {
            position: absolute;
            left: 0;
            top: 0;
            z-index: -1;
            height: 100%;
            width: 100%;
            content: "";
            background-color: #fe5900;
            border-radius: 30px;
            -webkit-transform: scale(0, 1);
            -ms-transform: scale(0, 1);
            transform: scale(0, 1);
            -webkit-transform-origin: top right;
            -ms-transform-origin: top right;
            transform-origin: top right;
            -webkit-transition: transform .5s cubic-bezier(.86, 0, .070, 1);
            -moz-transition: transform .5s cubic-bezier(.86, 0, .070, 1);
            -o-transition: transform .5s cubic-bezier(.86, 0, .070, 1);
            transition: transform .5s cubic-bezier(.86, 0, .070, 1);
            -webkit-transition-timing-function: cubic-bezier(0.860, 0.000, 0.070, 1.000);
            -moz-transition-timing-function: cubic-bezier(0.860, 0.000, 0.070, 1.000);
            -o-transition-timing-function: cubic-bezier(0.860, 0.000, 0.070, 1.000);
            transition-timing-function: cubic-bezier(0.860, 0.000, 0.070, 1.000)
        }

        .theme-btn-3 i {
            position: absolute;
            top: -1px;
            right: -1px;
            width: 50px;
            line-height: 50px;
            text-align: center;
            background: #fff;
            color: #fe5900;
            border-radius: 50%;
            transition: .9s
        }

        .theme-btn-3:hover:before {
            -webkit-transform: scale(1, 1);
            -ms-transform: scale(1, 1);
            transform: scale(1, 1);
            -webkit-transform-origin: bottom left;
            -ms-transform-origin: bottom left;
            transform-origin: bottom left
        }

        .theme-btn-3:hover i {
            background: #fff;
            color: #000
        }

        /* -----  Register ----- */
        .register-form-wrapper {
            padding: 40px 40px;
            background: rgba(255, 255, 255, 1);
            border-radius: 5px 5px;
            position: relative;
            z-index: 9;
        }

        .register-form-wrapper .form-title {
            margin-bottom: 8px;
            font-size: 22px;
            font-weight: 600;
        }

        .register-form-wrapper .form-text {
            margin-bottom: 25px;
            font-size: 17px;
        }

        .faq-section {
            position: relative;
            padding: 50px 0px 50px 0px;
        }

        .faq-section .faq-sidebar {
            position: relative;
            background: #fff;
            padding: 51px 30px 55px 50px;
            margin-right: 30px;
            border-radius: 10px;
            box-shadow: 0 0px 30px 0px rgba(0, 0, 0, 0.15);
        }

        .faq-section .faq-sidebar h3 {
            position: relative;
            display: block;
            font-size: 24px;
            line-height: 32px;
            color: #222;
            font-weight: 500;
            margin-bottom: 38px;
        }

        .faq-section .faq-sidebar .online-purchase a {
            position: relative;
            display: inline-block;
            font-size: 16px;
            color: #4527a4;
            font-weight: 500;
            line-height: 22px;
            border-bottom: 1px solid #4527a4;
            margin-bottom: 21px;
        }

        .faq-section .faq-sidebar .list-item li {
            position: relative;
            display: block;
            margin-bottom: 17px;
        }

        .faq-section .faq-sidebar .list-item li:last-child {
            margin-bottom: 0px;
        }

        .faq-section .faq-sidebar .list-item li a {
            position: relative;
            display: inline-block;
            font-size: 16px;
            color: #777;
        }

        .faq-section .faq-sidebar .list-item li a:hover {
            color: #4527a4;
        }

        .faq-section .accordion-box1 {
            position: relative;
            padding: 0px;
        }

        .faq-section .accordion-box1 .block {
            position: relative;
            margin-bottom: 15px;
            box-shadow: 0 0px 15px 0px rgba(0, 0, 0, 0.1);

            /*padding: 0px 28px;
                                                                                              background: linear-gradient(30deg, #781215, #bf1e24) !important;*/
            /*  background: #000;*/
        }

        .faq-section .accordion-box1 .acc-btn {

            box-shadow: 0 0px 15px 0px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            /*padding: 0px 28px;
                                                                                              background: linear-gradient(30deg, #781215, #bf1e24) !important;*/
            background: #000;
            padding: 0 20px;
            margin-bottom: 0;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            border-bottom-left-radius: 10px;
            border-bottom-right-radius: 10px;
        }

        .faq-section .accordion-box1 .acc-btn.active {
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            border-bottom-left-radius: 0;
            border-bottom-right-radius: 0;

        }

        .faq-section .accordion-box1 .block:last-child {
            margin-bottom: 0px;
        }

        .faq-section .accordion-box1 .block .acc-btn p {
            position: relative;
            display: block;
            font-size: 15px;
            color: #fff;
            padding: 20px 30px 19px 0px;
            cursor: pointer;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-weight: 600;
            transition: all 500ms ease;
        }

        .faq-section .accordion-box1 .block .acc-btn.active p {
            color: #fff;
            padding-top: 29px;
            font-size: 18px;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 0;

        }

        .faq-section .accordion-box1 .block .acc-content {
            position: relative;

            padding: 20px 25px 27px 25px;
            display: none;
            ;
            background: #ffffff;
            border-bottom-right-radius: 10px;
            border-bottom-left-radius: 10px;
        }

        .faq-section .accordion-box1 .block .acc-content.current {
            display: block;

        }

        .faq-section .accordion-box1 .block .content .text {
            position: relative;
            display: block;
            font-size: 18px;
            color: #222;
            padding-right: 40px;
        }

        .faq-section .accordion-box1 .block .acc-btn .icon-outer {
            position: absolute;
            top: 16px;
            right: 25px;
            font-size: 14px;
            color: #fff;
            font-weight: 900;
            text-align: center;
            cursor: pointer;
            transition: all 500ms ease;
            z-index: 1;
        }

        .faq-section .accordion-box1 .block .acc-btn.active .icon-outer {
            color: #fff;
        }

        .faq-section .accordion-box1 .block .acc-btn.active .icon-outer i:before {
            position: relative;
            font-size: 14px;
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            margin: 0px;
            content: "\f107";
        }

        .faq-section .faq-content .sec-title h2 {
            font-size: 30px;
            margin-bottom: 48px;
        }



        .service-section p {
            color: #000;
            font-weight: 300;
            font-size: 15px;
        }

        .service-section p strong {
            font-weight: 500;
            font-size: 19px;
        }

        .service-section h2 {
            font-size: 21px;
        }

        .service-section h3 {
            font-size: 19px;
        }

        .service-section h4 {
            font-size: 17px;
        }

        .service-section h5 {
            font-size: 15px;
        }

        .service-section h6 {
            font-size: 15px;
        }

        .banner-content p {
            max-width: 100%;
        }

        @media (max-width: 991px) {
            .banner .banner-content .banner-title {
                position: relative;
                margin-bottom: 15px;
                font-size: 30px;
                font-weight: 700;
                -webkit-animation-delay: .6s;
                animation-delay: .6s;
                color: #fff;
                text-transform: capitalize;
                position: relative;
                z-index: 9;
            }

            .banner-content p {
                font-weight: 300;
                color: #FFF;
                padding-top: 15px;
                max-width: 100%;
                text-align: justify;
                z-index: 9;
                position: relative;
            }

            .register-form-wrapper {
                z-index: 9;
                position: relative;
            }

            .banner {
                padding: 80px 0 30px 0;
            }
        }

        @media only screen and (min-width:992px) and (max-width:1199px) {
            .banner {
                padding: 60px 0 30px 0;
            }

            .banner .banner-content .banner-title {
                position: relative;
                margin-bottom: 15px;
                font-size: 30px;
                font-weight: 700;
                -webkit-animation-delay: .6s;
                animation-delay: .6s;
                color: #fff;
                text-transform: capitalize;
                position: relative;
                z-index: 9;
            }

            .banner-content p {
                font-weight: 300;
                color: #FFF;
                padding-top: 15px;
                max-width: 100%;
                text-align: justify;
                z-index: 9;
                position: relative;
            }

            .register-form-wrapper {
                z-index: 9;
                position: relative;
            }
        }

        .scrollable-container {
            max-height: 400px;
            overflow-y: auto;
            overflow-x: hidden;
        }
    </style>
    <?php
    
    $faqs_details = $dynamic_pages->faqs;
    // dd($banner_content);
    ?>
    <section class="banner" id="home">
        <div class="banner-content">
            <div class="container">
                <div class="row gy-4 align-items-center justify-content-between">
                    <div class="col-lg-6 col-md-6">
                        <h1 class="banner-title">{{ $dynamic_pages->name }}</h1>
                        {!! $dynamic_pages->banner_description !!}

                        @if ($dynamic_pages->banner_link == '' || $dynamic_pages->banner_link == '#')
                        @else
                            <div class="mt-4">
                                <a href="{{ $dynamic_pages->banner_link }}" class="theme-btn-3">Get a Quote<i
                                        class="fa fa-angle-right"></i></a>
                            </div>
                        @endif
                        <div class="banner-quick-connect banner-quick">
                            <a href="https://wa.me/9789239293" target="_blank" class="contact-link whatsapp-link">
                                <i class="fab fa-whatsapp"></i>
                                Chat on WhatsApp
                            </a>

                            <a href="tel:+9789239293" class="contact-link call-link">
                                <i class="fas fa-phone"></i>
                                +91 97892 39293
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-6">
                        <div class="register-form-wrapper">

                            <h3 class="form-title ">Request a Free Quotes</h3>

                            <!--begin form-->
                            <div>
                                <form action="{{ route('user.details.store') }}"
                                    class="form-style1 mt-4 form-style1-new form-wrap1" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <input class="frm-cntrl form-control" type="text" name="name"
                                                placeholder="Enter Full Name" required>
                                            <input type="hidden" name="page_name" id=""
                                                value="{{ $dynamic_pages->name }}">
                                            <input type="hidden" name="page_url" id=""
                                                value="{{ $dynamic_pages->url_slug }}">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <input class="frm-cntrl form-control" type="text" name="phone"
                                                placeholder="Enter Mobile Number" pattern="[5-9]{1}[0-9]{9}" minlength="10"
                                                maxlength="10" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <input class="frm-cntrl form-control" type="email" name="email"
                                                placeholder="Enter Email ID" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <input class="frm-cntrl form-control" type="text" name="city"
                                                placeholder=" City / Area" required>
                                        </div>
                                        <div class="form-group col-md-12 col-md-12">
                                            <textarea class=" frm-cntrl form-control" placeholder=" Message" name="message" rows="5"></textarea>
                                        </div>

                                        <div class="form-btn btn-box text-center marg-tp-30">
                                            <button name="Submits" class="theme-btn">Submit<i
                                                    class="fa fa-angle-right"></i></button>
                                        </div>
                                    </div>
                                </form>
                                <!--end register form -->


                            </div>
                            <!--end form-->

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="common-color">
        <!--blog-section-start-->
        <section class="blog-wrapper" style="padding-top: 50px;">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="blog-details">
                            @if ($dynamic_pages->category->catogery_image)
                                <img class="img-fluid"
                                    src="{{ url('/') }}/public/banner_image/{{ $dynamic_pages->category->catogery_image }}"
                                    alt="{{ $dynamic_pages->name }}">
                            @endif
                            <div class="service-section pt-4">
                                {!! $dynamic_pages->page_description !!}
                            </div>

                        </div>

                        <div class="row mt-4">


                            <div class="col-6 text-left">

                                @if ($previousPost)
                                    <a href="{{ route('user.location.details', $previousPost->url_slug) }}"
                                        class="btn btn-primary"
                                        style="background: #0078c2;color: #fff;border-color: #0078c2;">Previous</a>
                                @else
                                    <span class="btn btn-secondary disabled">Previous</span>
                                @endif
                            </div>
                            <div class="col-6 text-right">
                                @if ($nextPost)
                                    <a href="{{ route('user.location.details', $nextPost->url_slug) }}"
                                        class="btn btn-primary"
                                        style="background: #0078c2;color: #fff;border-color: #0078c2;">Next</a>
                                @else
                                    <span class="btn btn-secondary disabled">Next</span>
                                @endif
                            </div>
                        </div>


                        @include('frontend.demoport')


                        {{-- <div class="row mt-4">
                            <div class="col-12">
                                <div class="sec-title">
                                    <h2>Our Portfolio</h2>
                                </div>
                                <div class="tab-container-5x">
                                    <a href="#web-folio" class="tab-item-5x active-tab-5x">Web Folio</a>
                                    <a href="#logo-folio" class="tab-item-5x">Logo Folio</a>
                                    <a href="#brochure-folio" class="tab-item-5x">Brochure Folio</a>
                                    <a href="#package-folio" class="tab-item-5x">Package Folio</a>
                                    <a href="#mobile-app-folio" class="tab-item-5x">Mobile App Folio</a>
                                </div>
                                @if ($dynamic_pages->category->catogery_image)
                                    <img class="img-fluid"
                                        src="{{ url('/') }}/public/banner_image/{{ $dynamic_pages->category->catogery_image }}"
                                        alt="{{ $dynamic_pages->name }}">
                                @endif
                            </div>
                        </div> --}}

                        <section>
                            <div class="container py-4">
                                <div class="sec-title">
                                    <h2>Innovative Website Design Services Across Multiple Industries and Sectors</h2>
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

                        <section class="faq-section">
                            <div class="container">
                                <div class="row">

                                    <div class="col-lg-12 col-md-12 col-sm-12 content-column">
                                        <div class="faq-content">
                                            <div class="sec-title">
                                                <h2>FAQ</h2>
                                            </div>
                                            <ul class="accordion-box1">

                                                @if (count($faqs_details) > 0)
                                                    @foreach ($faqs_details as $key => $faqs)
                                                        <li class="accordion block">
                                                            <div class="acc-btn">
                                                                <div class="icon-outer"><i class="fas fa-plus"></i></div>
                                                                <p>{{ $faqs->title }}</p>
                                                            </div>
                                                            <div class="acc-content">
                                                                <div class="content">
                                                                    <div class="text">{{ $faqs->description }}</div>
                                                                </div>
                                                            </div>
                                                        </li>
                                                    @endforeach
                                                @endif

                                            </ul>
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
                                        <p class="new-form-subtitle">Fill out the form and we'll get back to you within 24
                                            hours.</p>

                                        <div class="new-form-row flex-column mb-3">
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
                                            <img src="<?php echo url(''); ?>/public/asstes/images/Home/google.png"
                                                alt="Google">

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </section>

                        {{-- <div class="service-accordin">
               <div class="accordion" id="accordionExample">
                   
                    @if (count($faqs_details) > 0)
                    @foreach ($faqs_details as $key => $faqs)
                    <div class="card">
                     <div class="card-head" id="headingOne">
                        <h2 class="mb-0" data-toggle="collapse" data-target="#collapse{{ $key + 1 }}"
                           aria-expanded="true" aria-controls="collapse{{ $key + 1 }}">
                           <span>0{{ $key + 1 }}</span> {{ $faqs->title }}
                        </h2>
                     </div>
                     <div id="collapse{{ $key + 1 }}" class="collapse @if ($key == 0) show @endif" aria-labelledby="heading{{ $key + 1 }}"
                        data-parent="#accordionExample">
                        <div class="card-body">
                           <p>
                              {{ $faqs->description }}
                           </p>
                        </div>
                     </div>
                    </div>
                    @endforeach
                    @endif
                  
               </div>
            </div> --}}

                    </div>

                    <div class="col-lg-4 sticky-sidebar">
                        <div class="post-wrapper mt-4" style="background: #255666;">
                            <h4 style="color: #fff;">Categories</h4>

                            @if (count($location_details) > 0)
                                @foreach ($location_details as $key => $pages)
                                    <?php
                                    // dd($pages);
                                    ?>
                                    <div class="post-recent d-flex align-items-center pt-4"
                                        style="border-bottom: 1px solid #c8c8c8;">
                                        <div class="post-details pl-4">
                                            <h3><a href="{{ route('user.demo.page', $pages->slug) }}"
                                                    style="color: #fff;">{{ $pages->name }} </a> </h3>
                                        </div>
                                    </div>
                                @endforeach
                            @endif

                        </div>

                        <div class="post-wrapper mt-4 scrollable-container">
                            <h4>Recent Post</h4>

                            @if (count($dynamic_pages1) > 0)
                                @foreach ($dynamic_pages1 as $key => $pages)
                                    <?php
                                    // dd($pages);
                                    ?>
                                    <div class="post-recent d-flex align-items-center pt-4">
                                        <div class="post-img">

                                            <a href="{{ route('user.location.details', $pages->url_slug) }}">
                                                @if ($pages->thum_image)
                                                    <img src="{{ url('/') }}/public/banner_image/{{ $pages->thum_image }}"
                                                        alt="post-2">
                                                @endif
                                            </a>
                                        </div>
                                        <div class="post-details pl-4">
                                            <h3><a href="{{ route('user.location.details', $pages->url_slug) }}">{{ $pages->name }}
                                                </a> </h3>
                                            <a href="{{ route('user.location.details', $pages->url_slug) }}"> Read
                                                More<img
                                                    src="{{ url('/') }}/public/asstes/images/blog/arrowblack.webp"
                                                    alt="Webbitech Mastero Private Limited - Web Design And Development Company In Coimbatore">
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!--blog-section-end-->
    </div>

@section('script')

    <script>
        $(document).ready(function() {
            var scroll_pos = 0;
            $(document).scroll(function() {
                scroll_pos = $(this).scrollTop();
                if (scroll_pos >= 50) {
                    $('.header').addClass("fixed");
                } else {
                    $('.header').removeClass("fixed");
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            var scroll_pos = 0;
            $(document).scroll(function() {
                scroll_pos = $(this).scrollTop();
                if (scroll_pos >= 50) {
                    $('.mobile-header').addClass("fixed");
                } else {
                    $('.mobile-header').removeClass("fixed");
                }
            });
        });
    </script>

    <script>
        $('.mean-menulist').meanmenu({
            meanMenuContainer: '.mobile-menu',

        });
    </script>

    <script>
        var counted = 0;
        $(window).scroll(function() {

            var oTop = $('#counter').offset().top - window.innerHeight;
            if (counted == 0 && $(window).scrollTop() > oTop) {
                $('.count').each(function() {
                    var $this = $(this),
                        countTo = $this.attr('data-count');
                    $({
                        countNum: $this.text()
                    }).animate({
                            countNum: countTo
                        },

                        {

                            duration: 2000,
                            easing: 'swing',
                            step: function() {
                                $this.text(Math.floor(this.countNum));
                            },
                            complete: function() {
                                $this.text(this.countNum);
                                //alert('finished');
                            }

                        });
                });
                counted = 1;
            }

        });
    </script>



@endsection

@endsection
