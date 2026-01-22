@extends('layouts.front')
@section('title', $location_details->meta_title ?? $location_details->name)
@section('description', $location_details->meta_description)
@section('keyword', $location_details->meta_keyword)

@section('og_content')

@endsection

@section('content')

    <style>
        .pricing-area {
        padding: 60px 0 40px;
    }
    
    .pricing-single-box {
        background: #008fc3;
        padding: 20px 15px 31px;
        border-radius: 10px;
        position: relative;
        z-index: 1;
        height: 100%;
        margin-bottom: 30px;
    }
    
    .pricing-single-box.active {
        background: #2F6EFF;
    }
    
    .pricing-single-box.active .pricing-head:after {
        background: #FFC704;
        transform: scale(1);
    }
    
    .pricing-single-box.active .pricing-head::before {
        border-bottom: 24px solid #BB9010;
    }
    
    .pricing-single-box.active h1.pricing-dollar {
        color: #00197D;
    }
    
    .pricing-single-box.active h1.pricing-dollar span {
        color: #00197D;
    }
    
    .pricing-single-box.active p.pricing-monthly {
        color: #000;
        font-weight: 600;
    }
    
    .pricing-single-box.active .pricing-list ul li {
        color: #fff;
    }
    
    .pricing-single-box.active .pricing-list ul li i {
        color: #FFC704;
    }
    
    .pricing-single-box.active .cleeny-btn a {
        background: #FFC703;
        color: #01177D;
    }
    
    .pricing-single-box.active .cleeny-btn a::after {
        background: transparent;
    }
    
    .pricing-single-box.active .cleeny-btn a::before {
        background: transparent;
    }
    
    .pricing-single-box.active h3.pricing-title {
        border-left: 3px solid #fff;
    }
    
    .pricing-single-box:after {
        position: absolute;
        content: "";
        height: 100%;
        width: 100%;
        background: url(assets/images/pricing-shape.png);
        background-position: center;
        top: 0;
        background-repeat: no-repeat;
        left: 0;
    }
    
    .pricing-single-box::before {
        position: absolute;
        content: "";
        height: 100%;
        width: 0;
        background: #ff5a01;
        z-index: -1;
        right: 0;
        top: 0;
        border-radius: 10PX;
        transition: .5s;
        opacity: 0;
    }
    
    .pricing-head {
        text-align: center;
        background: #ff5a01;
        height: 120px;
        width: 120px;
        margin: auto;
        border-radius: 0 10px 10px;
        padding: 38px 0 0;
        margin-top: -44px;
        position: relative;
        z-index: 1;
    }
    
    .pricing-head:after {
        position: absolute;
        content: "";
        height: 100%;
        width: 100%;
        background: #000000;
        left: 0;
        top: 0;
        z-index: -1;
        border-radius: 0 8px 8px;
        transform: scale(0);
        transition: .5s;
    }
    
    .pricing-head::before {
        position: absolute;
        content: "";
        -webkit-transform: translateX(-50%);
        transform: translateX(-50%);
        border-top: 26px solid transparent;
        border-left: 24px solid transparent;
        border-right: 0 solid transparent;
        transition: .5s;
        background: radial-gradient(black, transparent);
        transition: .5s;
        left: -12px;
        top: -26px;
        border-bottom: 24px solid #ff5a01;
        transition: .5s;
    }
    
    h1.pricing-dollar {
        font-size: 20px;
        color: #ffffff;
        font-weight: 600;
       
        line-height: 15px;
        margin-bottom: 10px;
        transition: .5s;
    }
    
    h1.pricing-dollar span {
        display: inline-block;
        font-size: 42px;
        color: #ffffff;
        font-weight: 700;
    
        margin-left: 6px;
        transition: .5s;
    }
    
    p.pricing-monthly {
          font-size: 16px;
        color: #000;
        font-weight: 600;
        transition: .5s;
        text-align: center;
        line-height: 1.6;
        letter-spacing: 0;
        padding: 0;
    }
    
    .pricing-body {
        padding: 30px 0 0;
    }
    
    h3.pricing-title {
        font-size: 17px;
        color: #00197e;
        font-weight: 600;
        margin: 0;
        background: #FFFFFF;
        margin-left: -15px;
        / margin-left: -24px; /
        ck;
        line-height: 28px;
        border-left: 3px solid #2F6EFF;
        padding: 11px 14px 11px 13px;
        border-radius: 0 30px 30px  0;
        transition: .5s;
    }
    
    .pricing-list {
        padding: 27px 0 25px;
    }
    
    .pricing-list ul li {
     list-style: none;
        font-size: 14px;
        color: #fff;
        font-weight: 400;
        padding-bottom: 7px;
        transition: .5s;
        text-transform: capitalize;
        line-height: 30px;
        padding-top: 0;
        text-align: unset;
    }
    
    .pricing-list ul li i {
        display: inline-block;
        color: #2F6DFF;
        font-size: 23px;
        position: relative;
        top: 4px;
        margin-right: 7px;
        transition: .5s
        ;
    }
    
    .pricing-area .cleeny-btn {
        margin-left: 0;
    }
    
    .pricing-area .cleeny-btn a i {
        display: inline-block;
        font-size: 18px;
        position: relative;
        top: 2px;
        margin-left: 5px;
    }
    
    .pricing-area .cleeny-btn a {
        background: #2F6EFF;
        padding: 11px 31px 11px;
        color: #fff;
    }
    
    .pricing-area .cleeny-btn a:hover {
       color: #01177D;
    }
    
    .pricing-single-box:hover .cleeny-btn a:before {
        background: #FFC703 !important;
        width: 100%;
    }
    
    .pricing-single-box:hover .cleeny-btn a:after {
        background: #FFC703 !important;
        width: 100%;
    }
    
    .pricing-single-box:hover .pricing-head:after {
        transform: scale(1);
    }
    
    .pricing-single-box:hover .pricing-head::before{
        border-bottom: 24px solid #000;
    }
    
    .pricing-single-box:hover h1.pricing-dollar{
        color: #01177D;
    }
    
    
    .pricing-single-box:hover h1.pricing-dollar span{
        color: #01177D;
    }
    
    .pricing-single-box:hover p.pricing-monthly{
        color: #fff;
    }
    
    .pricing-single-box:hover::before {
        opacity: 1;
        left: 0;
        width: 100%;
    }
    
    .pricing-single-box:hover h3.pricing-title {
        background: #fff;
        border-left: 3px solid #fff;
    }
    
    .pricing-single-box:hover .pricing-list ul li {
        color: #fff;
    }
    
    .pricing-single-box:hover .pricing-list ul li i {
        color: #FFC704;
    }
    
    
    
    @media only screen and (min-width:300px) and (max-width:575px){
    .max-w--pricng{
    max-width: 100% !important;
    width: 100% !important;
    }
    .btn----sss{
    
      RIGHT: 30% !important;
    
    }
    }
    @media only screen and (min-width:576px) and (max-width:767px){
    .max-w--pricng{
    max-width: 50% !important;
    width: 100% !important;
    }	
    }
    
    @media only screen and (min-width:768px) and (max-width:991px){
    	
    .max-w--pricng{
    max-width: 50% !important;
    width: 100% !important;
    
    }
    }
    
    @media only screen and (min-width:992px) and (max-width:1299px){
    	
    .max-w--pricng{
    max-width: 33.33% !important;
    width: 100%;
    }
    
    }
    
    @media only screen and (min-width:1300px) and (max-width:2000px){
    	.max-w--pricng{
    max-width: 20% !important;
    width: 100% !important;
    }
    }
    .max-w--pricng{
        padding-right: 10px;
        padding-left: 10px;
    }
    .pricing-list ul{
    	padding-left: 0;
    }
    .pricing-list ul li:before
    {
    	content: '\2713';
            display: inline-block;
        position: relative;
        top: 0px;
        width: 20px;
        height: 20px;
        margin-right: 5px;
        padding: 2px;
        font-size: 12px;
        font-weight: bold;
        line-height: 17px;
        color: #fff;
        border-radius: 50%;
        text-align: center;
        background: unset !important;
    }
    
    .pricing-btnsss{
    	background: #fff;
        padding: 13px 30px;
        color: #000 !important;
        border-radius: 20px;
    }
    
    .btn----sss{
    POSITION: ABSOLUTE;
        BOTTOM: 40px;
      RIGHT: 20%;
      z-index: 9999;
    }
    </style>

    <section class="common-wrapper pb-7 pt-7">
    <div class="container">
      <div class="common-heading text-center">
         <span>WEBBITECH</span>
         <h1>{{ $location_details->name }}</h1>
      </div>
    </div>
    </section>
    
    <div class="pricing-area" style="padding: 60px 0px 0px 0px;">
        <div class="container">
            <div class="row">
                {!! $location_details->description !!}
            </div>
        </div>
    </div>
    
    <div class="pricing-area">
    <div class="container">
    <div class="row">
    
    <div class="max-w--pricng marg-btm-30">
    <div class="pricing-single-box">
    <div class="pricing-head">
    <h1 class="pricing-dollar"></h1>
    <p class="pricing-monthly">Basic
    </p>
    </div>
    <div class="pricing-body">
    <h3 class="pricing-title">BEGIN
    
    </h3>
    <div class="pricing-list">
    <ul>
    <li><i class="fa fa-check-lg"></i>Parallax/Single Page Design – CMS</li>
    <li><i class="fa fa-check-lg"></i>Mobile Responsive
    <li><i class="fa fa-check-lg"></i>Contact Us Form
    <li><i class="fa fa-check-lg"></i>Slider/Banners
    <li><i class="fa fa-check-lg"></i>Google Map Integration
    <li><i class="fa fa-check-lg"></i>Social Media Integration
    <li><i class="fa fa-check-lg"></i>Premium email Integration
    <li><i class="fa fa-check-lg"></i>Image Optimization</li>
    
    </ul>
    </div>
    <div class="btn----sss"><a href="webbitech-contact" class="pricing-btnsss">GET A QUOTE</a></div>
    </div>
    </div>
    </div>
    <div class="max-w--pricng marg-btm-30">
    <div class="pricing-single-box">
    <div class="pricing-head">
    <p class="pricing-monthly">Standard</p>
    
    </div>
    <div class="pricing-body">
    <h3 class="pricing-title">POPULAR   
    </h3>
    <div class="pricing-list">
    <ul>
    
    <li><i class="fa fa-check-lg"></i>10 Web Pages – CMS</li>
    <li><i class="fa fa-check-lg"></i>Mobile Responsive</li>
    <li><i class="fa fa-check-lg"></i>Enhanced Website Protection</li>
    <li><i class="fa fa-check-lg"></i>Contact Us Form</li>
    <li><i class="fa fa-check-lg"></i>Slider/Banners</li>
    <li><i class="fa fa-check-lg"></i>Google Map Integration</li>
    <li><i class="fa fa-check-lg"></i>Social Media Integration</li>
    <li><i class="fa fa-check-lg"></i>Premium email Integration</li>
    <li><i class="fa fa-check-lg"></i>Video/Image Galleries</li>
    <li><i class="fa fa-check-lg"></i>Priority Tech Support</li>
    <li><i class="fa fa-check-lg"></i>Image Optimization</li>
    <li><i class="fa fa-check-lg"></i>CMS Guidance Through Remote/In house</li>
    
    </ul>
    </div>
    <div class="btn----sss"><a href="webbitech-contact" class="pricing-btnsss">GET A QUOTE</a></div>
    </div>
    </div>
    </div>
    <div class="max-w--pricng marg-btm-30">
    <div class="pricing-single-box">
    <div class="pricing-head">
    <p class="pricing-monthly">Premium</p>
    
    </div>
    <div class="pricing-body">
    <h3 class="pricing-title">RECOMMENDED   
    </h3>
    <div class="pricing-list">
    <ul>
    <li><i class="fa fa-check-lg"></i>10 Web Pages – CMS</li>
    <li><i class="fa fa-check-lg"></i>Landing Page Design in – Figma/Photoshop</li>
    <li><i class="fa fa-check-lg"></i>Mobile Responsive</li>
    <li><i class="fa fa-check-lg"></i>Enhanced Website Protection</li>
    <li><i class="fa fa-check-lg"></i>Contact Us Form</li>
    <li><i class="fa fa-check-lg"></i>Slider/Banners</li>
    <li><i class="fa fa-check-lg"></i>Google Map Integration</li>
    <li><i class="fa fa-check-lg"></i>Social Media Integration</li>
    <li><i class="fa fa-check-lg"></i>Premium email Services</li>
    <li><i class="fa fa-check-lg"></i>Video/Image Galleries</li>
    <li><i class="fa fa-check-lg"></i>Priority Tech Support</li>
    <li><i class="fa fa-check-lg"></i>Image Optimization</li>
    <li><i class="fa fa-check-lg"></i>Google Analytics</li>
    <li><i class="fa fa-check-lg"></i>CMS Guidance Through Remote/In house</li>
    
    </ul>
    </div>
    <div class="btn----sss"><a href="webbitech-contact" class="pricing-btnsss">GET A QUOTE</a></div>
    </div>
    </div>
    </div>
    <div class="max-w--pricng marg-btm-30">
    <div class="pricing-single-box">
    <div class="pricing-head">
    <p class="pricing-monthly">Premium Pro
    </p>
    
    </div>
    <div class="pricing-body">
    <h3 class="pricing-title">
    ELITE
    </h3>
    <div class="pricing-list">
    <ul>
    
    <li><i class="fa fa-check-lg"></i>20 Web Pages – CMS</li>
    <li><i class="fa fa-check-lg"></i>5 Page Design in – Figma/Photoshop</li>
    <li><i class="fa fa-check-lg"></i>Mobile Responsive</li>
    <li><i class="fa fa-check-lg"></i>Enhanced Website Protection</li>
    <li><i class="fa fa-check-lg"></i>Contact Us Form</li>
    <li><i class="fa fa-check-lg"></i>Slider/Banners</li>
    <li><i class="fa fa-check-lg"></i>Google Map Integration</li>
    <li><i class="fa fa-check-lg"></i>Social Media Integration</li>
    <li><i class="fa fa-check-lg"></i>Premium email Services</li>
    <li><i class="fa fa-check-lg"></i>Video/Image Galleries</li>
    <li><i class="fa fa-check-lg"></i>Priority Tech Support</li>
    <li><i class="fa fa-check-lg"></i>Image Optimization</li>
    <li><i class="fa fa-check-lg"></i>Google Analytics</li>
    <li><i class="fa fa-check-lg"></i>CMS Guidance Through Remote/In house</li>
    
    </ul>
    
    </div>
    <div class="btn----sss"><a href="webbitech-contact" class="pricing-btnsss">GET A QUOTE</a></div>
    </div>
    </div>
    
    </div>
    <div class="max-w--pricng marg-btm-30">
    <div class="pricing-single-box">
    <div class="pricing-head">
    
    <p class="pricing-monthly">E-Commerce</p>
    </div>
    <div class="pricing-body">
    <h3 class="pricing-title">Customized Product
    </h3>
    <div class="pricing-list">
    <ul>
    
    <li><i class="fa fa-check-lg"></i>Landing Page</li>
    <li><i class="fa fa-check-lg"></i>Product Grid Page</li>
    <li><i class="fa fa-check-lg"></i>Single Product Page</li>
    <li><i class="fa fa-check-lg"></i>Order Confirmation Page</li>
    <li><i class="fa fa-check-lg"></i>Responsive Design</li>
    <li><i class="fa fa-check-lg"></i>Intuitive User Interface</li>
    <li><i class="fa fa-check-lg"></i>Product Catalogue</li>
    <li><i class="fa fa-check-lg"></i>Secure Payment Gateway</li>
    <li><i class="fa fa-check-lg"></i>Order and Inventory Management</li>
    <li><i class="fa fa-check-lg"></i>Customer Reviews and Ratings</li>
    <li><i class="fa fa-check-lg"></i>Social Media Integration</li>
    <li><i class="fa fa-check-lg"></i>Analytics and Reporting</li>
    <li><i class="fa fa-check-lg"></i>Deployment in Server</li>
    <li><i class="fa fa-check-lg"></i>3 Month Free Maintenance after launch</li>
    
    </ul>
    </div>
    <div class="btn----sss"><a href="webbitech-contact" class="pricing-btnsss">GET A QUOTE</a></div>
    </div>
    </div>
    </div>
    </div>
    </div>
    </div>

@endsection