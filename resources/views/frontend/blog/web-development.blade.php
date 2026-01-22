@extends('layouts.front')
@section('title', 'Website Development Company')
@section('description', 'Discover the latest trends and best practices in website development. Learn how a professional website development company can help you create a powerful,')
@section('keyword', 'Website Development Company')
@section('og_content')

@endsection

@section('content')

    <section class="common-wrapper pb-7 pt-7">
        <div class="container">
            <div class="common-heading text-center">
                <span>WEBBITECH</span>
                <h1>Website Development Company</h1>
            </div>
        </div>
    </section>
    
    <div class="common-color">
    <!--blog-section-start-->
        <section class="blog-wrapper common-padding">
          <div class="container-fluid common-spacing">
            <div class="row">
              <div class="col-lg-8">
                  <div class="blog-details">
                    <img class="img-fluid" src="<?php echo url('');?>/public/asstes/images/blog/blog-img5.webp" alt="blog-img">
                    <div class="service-section pt-4">
                      <h1>Website Development Company</h1>
                      <p>Webbitech, Coimbatore, India is a great bespoke web development company with a high level of service and response. We provide unique web development that allows your brand to stand out in a crowded market. Through our long-term services, we've successfully crossed numerous happy clients and met their expectations.</p>
                      <div class="campaign pt-3">
                        <h1>Our Services in Website Development</h1>
                        <h4>PHP Programming</h4>
                        <p>With our extensive experience in integrating PHP applications with various internet technologies like Python/Django, ColdFusion, ASP.Net, and others, we provide high-quality PHP development solutions to clients.</p>
                        <h4>Python Programming</h4>
                        <p>Our Webbitech Website development company, Coimbatore, India has extensive experience in developing unique web and desktop programs in Python. To build your online application, we leverage amazing Python frameworks such as Tornado, Pyramid, Django, flask, Web2YP, and Zope.</p>
                        <h4>WordPress Customization</h4>
                        <p>With our WordPress web services, we develop specifically responsive Websites for your agencies. To provide a hassle-free WordPress site, our coders create any WordPress feature such as extensions, frameworks, and customization.</p>
                        <h4>Magento Customization</h4>
                        <p>We are Magento experts who can help you expand Magento solutions and extensions to provide your organization with more flexibility and scalability. Our custom-designed services expand and improve your company's sales potential.</p>
                        <h4>Laravel Programming</h4>
                        <p>We write Laravel code for online applications, and our Laravel Development Services include Laravel Integration & Customization, Extension Development, Web Development, and Website Migration.</p>
                        <p>Contact Webbitech professionals in Coimbatore, India right away to learn more about our services in Website development.</p>
                    </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4">
                <div class="search-wrapper">
                  <div class="form-group has-search">
                    <span class="fa fa-search form-control-feedback"></span>
                    <input type="text" class="form-control" placeholder="Search">
                  </div>
                </div>
                <div class="post-wrapper mt-4">
                  <h4>Recent Post</h4>
                  
                  @include('frontend.blog.sidebar');
    
                </div>
              </div>
            </div>
          </div>
        </section>
        <!--blog-section-end-->
    </div>

@endsection