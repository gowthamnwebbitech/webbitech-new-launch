<!DOCTYPE html>
<html lang="en-US">

<head>
    <title>@yield('title')</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description')">
    <meta name="keyword" content="@yield('keyword')">
    <link rel="icon" type="image/x-icon" href="<?php echo url(''); ?>/public/asstes/images/fav-icon.png">

    <link rel="canonical" href="<?php echo URL::current(); ?>">
    <link rel="alternate" hreflang="en" href="https://webbitech.com/">

    <meta name="robots" content="INDEX,FOLLOW">
    <meta name="ROBOTS" CONTENT="NOYDIR, NOODP, NOARCHIVE">

    <meta name="GOOGLEBOT" CONTENT="NOODP">

    <meta name="SLURP" CONTENT="NOODP">

    <meta name="MSNBOT" CONTENT="NOODP">

    <meta name="YahooSeeker" content="INDEX, FOLLOW">

    <meta name="msnbot" content="INDEX, FOLLOW">

    <meta name="googlebot" content="INDEX, FOLLOW">

    <meta name="company" content="Webbitech">

    <meta name="classification" content="Web Designing Company">

    <meta name="author" content="Webbitech">

    <meta name="DC.title" content="Web Designing Company">

    <meta name="owner" content="Ranjith Kumar">

    <meta name="rating" content="General">

    <meta name="revisit-after" content="7 Days">

    <meta name="city" content="Coimbatore">

    <meta name="State" content="Tamilnadu">

    <meta name="country" content="India">

    <meta name="zipcode" content="641002">

    <meta name="distribution" content="Coimbatore">

    <meta name="coverage" content="India">

    <meta http-equiv="Content-Language" content="en-us">

    <meta name="robots" content="ALL">

    <meta name="msvalidate.01" content="1E7B1FBC24C3A602C39AC85881313669">

    <meta name="alexaVerifyID" content="SvXxOcDvz5pT15XMY4B7UeCya1g">

    <meta name="geo.region" content="IN-TN">

    <meta name="geo.placename" content="Coimbatore">

    <meta name="geo.position" content="11.012138;76.942717">

    <meta name="ICBM" content="11.012138, 76.942717">

    <meta name="msvalidate.01" content="ED6B0D966B8C929AEC3D052969BEE2A9">

    <meta name="google-site-verification" content="8jYohRVS2vEIbqxODjenCc7xPy9RmVbWPANPbZsaGg8">

    @yield('og_content')

    @yield('css')

    {{--
    <script>
        window.addEventListener('scroll', function loadGTM() {
            var script = document.createElement('script');
            script.src = 'https://www.googletagmanager.com/gtag/js?id=G-LB4WDTRH4Q';
            document.head.appendChild(script);
            window.removeEventListener('scroll', loadGTM);
        });
    </script> --}}

    <script>
        (function () {
            function loadGTM() {
                var gtm = document.createElement('script');
                gtm.src = 'https://www.googletagmanager.com/gtag/js?id=G-LB4WDTRH4Q';
                gtm.async = true;
                document.head.appendChild(gtm);

                window.dataLayer = window.dataLayer || [];

                function gtag() {
                    dataLayer.push(arguments);
                }
                gtag('js', new Date());
                gtag('config', 'G-LB4WDTRH4Q');
            }

            if ('requestIdleCallback' in window) {
                requestIdleCallback(loadGTM, {
                    timeout: 2000
                });
            } else {
                setTimeout(loadGTM, 1500);
            }
        })();
    </script>

    <script type="application/ld+json">{
    "@context": "http://schema.org",
    "@type": "WebSite",
    "url": " https://webbitech.com/",
    "potentialAction": {
        "@type": "SearchAction",
        "target": "https://webbitech.com/?s={query}",
        "query-input": "required name=query"
    }
}
</script>


    <script type="application/ld+json">
{
  "@context": "http://schema.org",
  "@type": "Product",
  "name": " Best Award Winning Website Design and Web Development Company",
  "image": "https://webbitech.com/public/asstes/images/webimages/webbitech-logo.svg",
  "description": " Webbitech Best award-winning website design and web development company delivering professional, affordable websites including web design, web development, SEO services, Digital Marketing and software development. Operating for 15+ years, we have worked on more than 1500+ projects.",
  "sku": "NIL",
  "mpn": "NIL",
  "brand": {
        "@type": "Brand",
        "name":"Webbitech"
  },
  "logo": "https://webbitech.com/public/asstes/images/webimages/webbitech-logo.svg",
  "category": "Website Design and Web Development",
  "review": {
        "@type": "Review",
        "reviewRating": {
          "@type": "Rating",
          "ratingValue": "4.9",
          "bestRating": "5"
        },
        "author": {
          "@type": "Person",
          "name": "Ranjith Kumar"
        }
      },
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "4.9",
    "reviewCount": "520"
  }
  
}
 </script>



    {{-- Schema --}}
    @yield('schemafaq')



    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo url(''); ?>/public/asstes/css/home.css">
    <link rel="stylesheet" href="<?php echo url(''); ?>/public/asstes/css/header.css">
    <link rel="stylesheet" href="<?php echo url(''); ?>/public/asstes/css/slick-theme.css">
    <link rel="stylesheet" href="<?php echo url(''); ?>/public/asstes/css/slick.css">
    <link rel="stylesheet" href="<?php echo url(''); ?>/public/asstes/css/common.css">
    <link rel="stylesheet" href="<?php echo url(''); ?>/public/asstes/css/footer.css">
    <link rel="stylesheet" href="<?php echo url(''); ?>/public/asstes/css/owl.css">

    <link rel="stylesheet" href="<?php echo url(''); ?>/public/asstes/css/style.css">
    <link rel="stylesheet" href="<?php echo url(''); ?>/public/asstes/css/animate.css">
    <link rel="stylesheet" href="<?php echo url(''); ?>/public/asstes/css/swiper.min.css">
    <link rel="stylesheet" href="<?php echo url(''); ?>/public/asstes/css/blog.css">
    <link rel="stylesheet" href="<?php echo url(''); ?>/public/asstes/css/contact.css">

    <!-- Portfolios -->
    <link rel="stylesheet" href="<?php echo url(''); ?>/public/asstes/css/broucherfolio.css">
    <link rel="stylesheet" href="<?php echo url(''); ?>/public/asstes/css/mobileapp.css">

    <!-- Web Design & Development Services -->
    <link rel="stylesheet" href="<?php echo url(''); ?>/public/asstes/css/circle.css">
    <link rel="stylesheet" href="<?php echo url(''); ?>/public/asstes/css/webdevelopment.css">
    <link rel="stylesheet" href="<?php echo url(''); ?>/public/asstes/css/webdevelopment-2.css">
    <link rel="stylesheet" href="<?php echo url(''); ?>/public/asstes/css/career.css">

    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />


    <!-- Google Tag Manager -->
    <script>
        window.addEventListener('load', function () {
            (function (w, d, s, l, i) {
                w[l] = w[l] || [];
                w[l].push({
                    'gtm.start': new Date().getTime(),
                    event: 'gtm.js'
                });
                var f = d.getElementsByTagName(s)[0],
                    j = d.createElement(s),
                    dl = l != 'dataLayer' ? '&l=' + l : '';
                j.async = true;
                j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
                f.parentNode.insertBefore(j, f);
            })(window, document, 'script', 'dataLayer', 'GTM-T9FM53MW');
        });
    </script>
    <!-- End Google Tag Manager -->
    <script type="text/javascript">
        (function (c, l, a, r, i, t, y) {
            c[a] = c[a] || function () {
                (c[a].q = c[a].q || []).push(arguments)
            };
            t = l.createElement(r);
            t.async = 1;
            t.src = "https://www.clarity.ms/tag/" + i;
            y = l.getElementsByTagName(r)[0];
            y.parentNode.insertBefore(t, y);
        })(window, document, "clarity", "script", "ti6n15z4dl");
    </script>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-16740043973"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'AW-16740043973');
    </script>


    <!--<script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-TLP3T9BH');
    </script>-->

    @laravelPWA

</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <!--<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TLP3T9BH"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>-->
    <!-- End Google Tag Manager (noscript) -->

    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-T9FM53MW" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <?php
$current_page = 'page1';
    ?>
    <button onclick="topFunction()" id="myBtn" title="Go to top"><i class="fa fa-angle-up"
            aria-hidden="true"></i></button>

    <?php
$Pagename = basename($_SERVER['PHP_SELF']);
    
    ?>

    <div class="mob-top-header d-lg-none d-md-none d-sm-block">
        <div class="container contain-max">
            <a href="tel:+919789239293" class="business-enquiry-link">
                <span class="enquiry-label">For Business Enquiry:</span>
                <span class="phone-number">+91 97892 39293</span>
            </a>
        </div>
    </div>

    <header class="main-header home-1">
        <div class="outer-container">
            <div class="container contain-max">
                <div class="main-box  w-100 d-flex align-items-center justify-content-between">
                    <div class="logo-box pull-left">
                        <figure class="logo">
                            <a href="{{ route('user.home') }}">
                                <img src="<?php echo url(''); ?>/public/asstes/images/webimages/webbitech-logo.svg"
                                    alt="Webbitech Mastero Private Limited - Web Design And Development Company In Coimbatore"
                                    style="width:180px;">
                            </a>
                        </figure>
                    </div>
                    <div class="menu-area pull-right">
                        <!--Mobile Navigation Toggler-->
                        <div class="mobile-nav-toggler">
                            <i class="icon-bar">
                            </i>
                            <i class="icon-bar">
                            </i>
                            <i class="icon-bar">
                            </i>
                        </div>
                        <nav class="main-menu navbar-expand-md navbar-light">
                            <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                                <ul class="navigation clearfix">
                                    <li class="">
                                        <a href="{{ route('user.home') }}">
                                            Home
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('user.about.us') }}">
                                            About us
                                        </a>
                                    </li>
                                    <li class="dropdown  dis-tab-block" style="display: none;">
                                        <a href="#">
                                            Services
                                        </a>
                                        <ul>
                                            <li class="dropdown">
                                                <a href="#">
                                                    Web Design & Development
                                                </a>
                                                <ul>
                                                    <li>
                                                        <a href="{{ route('user.corporate.website.design.services') }}">
                                                            Corporate Website
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="{{ route('user.matrimonial.website.design.services') }}">
                                                            Matrimony Website
                                                        </a>
                                                    <li>
                                                        <a href="{{ route('user.job.website.design.services') }}">
                                                            Job Portal Website
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.real.website.design.services') }}">
                                                            Real Estate Website & Portal
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="{{ route('user.redesigning.website.design.services') }}">
                                                            Redesigning Website
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.ecommerce.website.design.services') }}">
                                                            E-Commerce Website
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.cms.website.design.services') }}">
                                                            CMS Website Design
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="{{ route('user.responsive.website.design.services') }}">
                                                            Responsive Web Design
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.landing.website.design.services') }}">
                                                            Landing Website Design
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="{{ route('user.maintenance.website.design.services') }}">
                                                            Website Maintanance
                                                        </a>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li class="dropdown">
                                                <a href="#">
                                                    Design & Branding
                                                </a>
                                                <ul>
                                                    <li>
                                                        <a href="{{ route('user.identity.design.branding.services') }}">
                                                            Brand Identity
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.logo.design.branding.services') }}">
                                                            Logo Design
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="{{ route('user.packaging.design.branding.services') }}">
                                                            Package Design
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="{{ route('user.powerpoint.design.branding.services') }}">
                                                            Powerpoint Presentation
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.graphic.design.branding.services') }}">
                                                            Graphic Design
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="{{ route('user.infographics.design.branding.services') }}">
                                                            Infographics
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.email.design.branding.services') }}">
                                                            E-Mail Template
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.brochure.design.branding.services') }}">
                                                            Brochure
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="{{ route('user.social.package.design.branding.services') }}">
                                                            Social Media Pack
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="{{ route('user.newsletter.design.branding.services') }}">
                                                            News Letter Design
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="{{ route('user.web.banner.design.branding.services') }}">
                                                            Web Banners
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="{{ route('user.presentation.design.branding.services') }}">
                                                            Video Presentation
                                                        </a>
                                                    </li>
                                                    <!-- <li>
                          <a href="printdesign">Print Design</a>
                          </li> -->
                                                </ul>
                                            </li>
                                            <li class="dropdown">
                                                <a href="#">
                                                    Digital Marketing
                                                </a>
                                                <ul>
                                                    <li>
                                                        <a href="{{ route('user.local.seo.digital.marketing') }}">
                                                            Local Search SEO
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.search.engine.digital.marketing') }}">
                                                            Search Engine Marketing
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.google.adwords.digital.marketing') }}">
                                                            Google Adwords
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="{{ route('user.media.optimization.digital.marketing') }}">
                                                            Social Media Optimization
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.seo.services.digital.marketing') }}">
                                                            Search Engine Optimization
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.media.marketing.digital.marketing') }}">
                                                            Social Media Marketing
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.per.click.digital.marketing') }}">
                                                            Pay Per Click Management
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="{{ route('user.online.reputation.digital.marketing') }}">
                                                            Online Reputation Management
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="{{ route('user.affiliate.marketing.digital.marketing') }}">
                                                            Affiliate Marketing
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.conversion.rate.digital.marketing') }}">
                                                            Conversion Rate Optimization
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="{{ route('user.marketing.automation.digital.marketing') }}">
                                                            Marketing Automation
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="{{ route('user.display.advertising.digital.marketing') }}">
                                                            Display Advertising
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.email.marketing.digital.marketing') }}">
                                                            Email Market
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="{{ route('user.influencer.marketing.digital.marketing') }}">
                                                            Influencer Marketing
                                                        </a>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li class="dropdown">
                                                <a href="#">
                                                    Mobile Applications
                                                </a>
                                                <ul>
                                                    <li>
                                                        <a href="{{ route('user.android.app.mobile.applications') }}">
                                                            Android App Development
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.ios.app.mobile.applications') }}">
                                                            IOS App Development
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.flutter.app.mobile.applications') }}">
                                                            Flutter App Development
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.react.native.mobile.applications') }}">
                                                            React Native App Development
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.hybrid.app.mobile.applications') }}">
                                                            Hybrid App Development
                                                        </a>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li class="dropdown">
                                                <a href="#">
                                                    Content Writing Services
                                                </a>
                                                <ul>
                                                    <li>
                                                        <a href="{{ route('user.article.writing.content.writing') }}">
                                                            Artical Writing
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.web.content.content.writing') }}">
                                                            Content Writing
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.email.writing.content.writing') }}">
                                                            Email Marketing Services
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.content.writing.content.writing') }}">
                                                            Content Marketing Services
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.product.content.writing') }}">
                                                            Product Descriptions
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.guest.blog.content.writing') }}">
                                                            Guest Blogging
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user.copy.writing.content.writing') }}">
                                                            Copy Writing
                                                        </a>
                                                    </li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="dropdown has-mega-menu dis-tab-none" style="display:block;">
                                        <a href="#">
                                            Services
                                        </a>
                                        <div class="mega-menu">
                                            <div class="mega-menu-bar row clearfix">
                                                <div class="column col-lg-3 col-md-3 col-sm-12">
                                                    <h3>
                                                        Web Design & Development
                                                    </h3>
                                                    <ul style="padding:0;">
                                                        <li>
                                                            <a
                                                                href="{{ route('user.corporate.website.design.services') }}">
                                                                Corporate Website
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.matrimonial.website.design.services') }}">
                                                                Matrimony Website
                                                            </a>
                                                        <li>
                                                            <a href="{{ route('user.job.website.design.services') }}">
                                                                Job Portal Website
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('user.real.website.design.services') }}">
                                                                Real Estate Website & Portal
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.redesigning.website.design.services') }}">
                                                                Redesigning Website
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.ecommerce.website.design.services') }}">
                                                                E-Commerce Website
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('user.cms.website.design.services') }}">
                                                                CMS Website Design
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.responsive.website.design.services') }}">
                                                                Responsive Web Design
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.landing.website.design.services') }}">
                                                                Landing Website Design
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.maintenance.website.design.services') }}">
                                                                Website Maintanance
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="column col-lg-3 col-md-3 col-sm-12">
                                                    <h3>
                                                        Design & Branding
                                                    </h3>
                                                    <ul style="padding:0;">
                                                        <li>
                                                            <a
                                                                href="{{ route('user.identity.design.branding.services') }}">
                                                                Brand Identity
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('user.logo.design.branding.services') }}">
                                                                Logo Design
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.packaging.design.branding.services') }}">
                                                                Package Design
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.powerpoint.design.branding.services') }}">
                                                                Powerpoint Presentation
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.graphic.design.branding.services') }}">
                                                                Graphic Design
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.infographics.design.branding.services') }}">
                                                                Infographics
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.email.design.branding.services') }}">
                                                                E-Mail Template
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.brochure.design.branding.services') }}">
                                                                Brochure
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.social.package.design.branding.services') }}">
                                                                Social Media Pack
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.newsletter.design.branding.services') }}">
                                                                News Letter Design
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.web.banner.design.branding.services') }}">
                                                                Web Banners
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.presentation.design.branding.services') }}">
                                                                Video Presentation
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="column col-lg-3 col-md-3 col-sm-12">
                                                    <h3>
                                                        Digital Marketing
                                                    </h3>
                                                    <ul style="padding:0;">
                                                        <li>
                                                            <a href="{{ route('user.local.seo.digital.marketing') }}">
                                                                Local Search SEO
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.search.engine.digital.marketing') }}">
                                                                Search Engine Marketing
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.google.adwords.digital.marketing') }}">
                                                                Google Adwords
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.media.optimization.digital.marketing') }}">
                                                                Social Media Optimization
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.seo.services.digital.marketing') }}">
                                                                Search Engine Optimization
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.media.marketing.digital.marketing') }}">
                                                                Social Media Marketing
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('user.per.click.digital.marketing') }}">
                                                                Pay Per Click Management
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.online.reputation.digital.marketing') }}">
                                                                Online Reputation Management
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.affiliate.marketing.digital.marketing') }}">
                                                                Affiliate Marketing
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.conversion.rate.digital.marketing') }}">
                                                                Conversion Rate Optimization
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.marketing.automation.digital.marketing') }}">
                                                                Marketing Automation
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.display.advertising.digital.marketing') }}">
                                                                Display Advertising
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.email.marketing.digital.marketing') }}">
                                                                Email Market
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.influencer.marketing.digital.marketing') }}">
                                                                Influencer Marketing
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="column col-lg-3 col-md-3 col-sm-12">
                                                    <h3>
                                                        Mobile Applications
                                                    </h3>
                                                    <ul style="padding:0;">
                                                        <li>
                                                            <a
                                                                href="{{ route('user.android.app.mobile.applications') }}">
                                                                Android App Development
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('user.ios.app.mobile.applications') }}">
                                                                IOS App Development
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.flutter.app.mobile.applications') }}">
                                                                Flutter App Development
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.react.native.mobile.applications') }}">
                                                                React Native App Development
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.hybrid.app.mobile.applications') }}">
                                                                Hybrid App Development
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <h3 class="divider mt-3">
                                                        Content Writing Services
                                                    </h3>
                                                    <ul style="padding:0;">
                                                        <li>
                                                            <a
                                                                href="{{ route('user.article.writing.content.writing') }}">
                                                                Artical Writing
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('user.web.content.content.writing') }}">
                                                                Content Writing
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('user.email.writing.content.writing') }}">
                                                                Email Marketing Services
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('user.content.writing.content.writing') }}">
                                                                Content Marketing Services
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('user.product.content.writing') }}">
                                                                Product Descriptions
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('user.guest.blog.content.writing') }}">
                                                                Guest Blogging
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('user.copy.writing.content.writing') }}">
                                                                Copy Writing
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="dropdown-btn">
                                            <!-- <span class="fa fa-angle-down"></span> -->
                                        </div>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#">
                                            Portfolio
                                        </a>
                                        <ul>
                                            <li>
                                                <a href="{{ route('user.web.design.portfolios') }}">
                                                    Web Folio
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('user.logo.design.portfolios') }}">
                                                    Logo Folio
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('user.brochure.design.portfolios') }}">
                                                    Brochure Folio
                                                </a>
                                            </li>

                                            <li>
                                                <a href="{{ route('user.package.design.portfolios') }}">
                                                    Package Folio
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('user.mobile.design.portfolios') }}">
                                                    Mobile App Folio
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('user.blog') }}">
                                            Blog
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('user.careers') }}">
                                            Careers
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('user.contact') }}">
                                            Contact Us
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <!--sticky Header-->
        <div class="sticky-header">
            <div class="container clearfix">
                <figure class="logo-box">
                    <a href="{{ route('user.home') }}">
                        <img src="<?php echo url(''); ?>/public/asstes/images/webimages/webbitech-logo.svg"
                            alt="Webbitech Mastero Private Limited - Web Design And Development Company In Coimbatore"
                            style="width:180px;">
                    </a>
                </figure>
                <div class="menu-area">
                    <div class="mobile-nav-toggler">
                        <i class="icon-bar">
                        </i>
                        <i class="icon-bar">
                        </i>
                        <i class="icon-bar">
                        </i>
                    </div>
                    <nav class="main-menu clearfix">
                        <!--Keep This Empty / Menu will come through Javascript-->
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- main-header end -->
    <!-- Mobile Menu -->
    <div class="mobile-menu">
        <div class="menu-backdrop">
        </div>
        <div class="close-btn">
            <i class="fa fa-times">
            </i>
        </div>
        <nav class="menu-box">
            <div class="nav-logo">
                <a href="index">
                    <img src="<?php echo url(''); ?>/public/asstes/images/webimages/webbitech-logo.svg"
                        alt="Webbitech Mastero Private Limited - Web Design And Development Company In Coimbatore"
                        style="width:180px;">
                </a>
            </div>
            <div class="menu-outer">
                <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in
      Header-->
            </div>
            <div class="contact-info">
                <h4>
                    Contact Info
                </h4>
                <ul style="padding:0;">
                    <li>
                        13/1b, Brooke Bond Layout, Krishnasamy Mudaliar Road, Coimbatore - 641002
                    </li>
                    <li>
                        <a href="tel:9789239293">
                            9789239293
                        </a>
                    </li>
                    <li>
                        <a href="mailto:info@webbitech.com">
                            info@webbitech.com
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
    <!-- End Mobile Menu -->

    @yield('content')

    <style type="text/css">
        .contact-section1 .location-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #000;
        }

        .contact-section1 .location-list {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 0px;
        }

        .contact-section1 .location-list li {
            border-radius: 5px;
            padding: 2px 10px;
            background: #00AFEF;
            /* border: 1px solid #eaeaea; */
            color: #fff;
            font-weight: 600;
            margin-right: 8px;
            margin-bottom: 10px;
            gap: 10px;
        }
    </style>
    <?php
$page_location = \App\Models\PageCategory::where('page_type', 1)->where('status', 'Active')->latest()->get();
    ?>

    {{-- <section class="contact-section1 h-auto">

        <div class="container">
            <div class="row">
                <h5 class="location-title">Popular Locations :</h5>
                <ul class="location-list">
                    @if (count($page_location) > 0)
                    @foreach ($page_location as $key => $value)
                    <li><a href="{{ route('user.location.details', $value->slug) }}" style="color: #fff;">{{
                            $value->name }}</a></li>
                    @endforeach
                    @endif
                </ul>
            </div>
        </div>

    </section> --}}

    <a class="btm-set" aria-label="Whatsapp"
        href="https://api.whatsapp.com/send?phone=+919789239293&text=Hi Webbitech, I have an enquiry regarding,"
        target="_blank">
        <img src="<?php echo url(''); ?>/public/asstes/images/webimages/whatsapp-icon.png" style="width:55px;"
            alt="Webbitech">
        <span class="tooltip-text">Get Free Consulting</span>
    </a>

    <!--footer-start-->
    <footer class="footer-wrapper pt-5 ">
        <div class="container">
            <div class="row pb-3 align-items-center">
                <div class="col-lg-4 col-md-12">
                    <div class="logo-wrapper marg-btm-20 mobile-center">
                        <img class="img-fluid"
                            src="<?php echo url(''); ?>/public/asstes/images/webimages/webbitech-logo.svg" alt="logo"
                            style="width:250px;">
                    </div>
                    <div class="">
                        <ul class="footer-socialss">
                            <li class="fb-clr">
                                <a aria-label="facebook" target="_blank"
                                    href="https://www.facebook.com/people/Software-Company-in-coimbatore/100069604812365/">
                                    <i class="fa-brands fa-facebook" aria-hidden="true">
                                    </i>
                                </a>
                            </li>
                            <li class="twitter-clr">
                                <a aria-label="Twitter" target="_blank" href="https://twitter.com/webbitech">
                                    <i class="fa-brands fa-x-twitter" aria-hidden="true">
                                    </i>
                                </a>
                            </li>
                            <li class="insta-clr">
                                <a aria-label="instagram" target="_blank"
                                    href="https://www.instagram.com/webbitech.maestro/">
                                    <i class="fa-brands fa-instagram" aria-hidden="true">
                                    </i>
                                </a>
                            </li>
                            <li class="youtube-clr">
                                <a aria-label="Youtube" target="_blank"
                                    href="https://www.youtube.com/channel/UCg1hITAMJPhPEvvlRfjPyCg">
                                    <i class="fa-brands fa-youtube" aria-hidden="true">
                                    </i>
                                </a>
                            </li>
                            <li class="linkedin-clr">
                                <a aria-label="linkedin" target="_blank"
                                    href="https://www.linkedin.com/company/webbitech/mycompany/">
                                    <i class="fa-brands fa-linkedin" aria-hidden="true">
                                    </i>
                                </a>
                            </li>
                        </ul>
                        <!-- <li><a href="https://www.facebook.com/people/Software-Company-in-coimbatore/100069604812365/"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
          <li><a href="https://twitter.com/webbitech"><i class="fa fa-twitter" aria-hidden="true"></i></a></li> -->
                        <!-- <li><a href="https://www.instagram.com/webbitech.maestro/"><i class="fa fa-instagram" aria-hidden="true"></i></a></li> -->
                        <!-- <li><a href="https://www.youtube.com/channel/UCg1hITAMJPhPEvvlRfjPyCg"><i class="fa fa-youtube" aria-hidden="true"></i></a></li>
          <li><a href="https://www.linkedin.com/company/webbitech/mycompany/"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li> -->
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="footer-menu">
                        <div class="location">
                            <i class="fas fa-map-marker-alt">
                            </i>
                            <h3 class="mt-3">
                                Corporate Office Address
                            </h3>
                            <a href="">
                                13/1b, Brooke Bond Layout, Krishnasamy Mudaliar Road, Coimbatore - 641002
                            </a>
                        </div>
                        <div class="location mt-4">
                            <h3>
                                Branch Address
                            </h3>
                            <a href="">
                                #3787, 2nd Floor,13th Cross ,BSK 2nd Stage Bangalore - 5600 700
                            </a>
                            <a href="mailto:neel@webbitech.com">
                                neel@webbitech.com
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="footer-menu">
                        <div class="location">
                            <i class="fas fa-user-alt">
                            </i>
                            <h3 class="mt-3">
                                Contact Us
                            </h3>
                            <a href="tel:+91 9789239293">
                                For Sales : +91 97892 39293
                            </a>
                            <br>
                            <a href="tel:+91 81242 49066">
                                For Job : +91 8124249066
                            </a>
                            <!-- <a href="tel:+91 9901526822">+91 99015 26822</a> -->
                        </div>
                        <div class="location mt-4">
                            <h3>
                                Mail
                            </h3>
                            <a href="mailto:info@webbitech.com">
                                info@webbitech.com
                            </a>
                            <br>
                            <a href="mailto:ranjith@webbitech.com">
                                ranjith@webbitech.com
                            </a>
                        </div>
                    </div>
                </div>
                <!-- <div class="col-lg-4 col-md-12 text-center">
      <div class="contact mt-2">
      <img class="img-fluid" src="images/Home/user.webp" alt="user">
      <h3>Contact Us</h3>
      <a href="tel:+91 9789239293">+91 97892 39293</a>
      <a href="tel:+91 9943323304">+91 9943323304</a>
      <a href="tel:+91 9901526822">+91 99015 26822</a>
      </div>
      <div class="contact pt-5">
      <h3>Mail</h3>
      <a href="mailto:info@WEBBITECH">info@WEBBITECH</a>
      <a href="mailto:neel@WEBBITECH">neel@WEBBITECH</a>
      </div>
      </div> -->
            </div>
        </div>
        <div class="end-content py-3">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-5 col-md-12">
                        <h2 class="marg-0 floa-left">
                            Copyright © 2011 -
                            <script>
                                document.write(new Date().getFullYear());
                            </script> . All Rights Reserved By WEBBITECH
                        </h2>
                    </div>
                    <div class="col-lg-7 col-md-12">
                        <ul class="marg-0">


                            <li>
                                <a href="company-profile">
                                    About Us
                                </a>
                            </li>
                            <li>
                                <a href="corporate-website-design-services-in-coimbatore">
                                    Services
                                </a>
                            </li>
                            <li>
                                <a href="web-design-portfolios">
                                    Portfolio
                                </a>
                            </li>

                            <li>
                                <a href="careers">
                                    Careers
                                </a>
                            </li>
                            <li>
                                <a href="privacy-policy">
                                    Privacy Policy
                                </a>
                            </li>
                            <li>
                                <a href="terms-and-condition">
                                    Terms and Condition
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo url(''); ?>/public/asstes/js/jquery.js"></script>
    <script src="<?php echo url(''); ?>/public/asstes/js/common.js"></script>
    <script src="<?php echo url(''); ?>/public/asstes/js/tilt.jquery.js"></script>
    <script src="<?php echo url(''); ?>/public/asstes/js/jquery.paroller.min.js"></script>
    <script src="<?php echo url(''); ?>/public/asstes/js/scrollbar.js"></script>
    <script src="<?php echo url(''); ?>/public/asstes/js/wow.js"></script>
    <script src="<?php echo url(''); ?>/public/asstes/js/main.js"></script>


    <!--<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>-->
    <!--<script src="https://code.jquery.com/jquery-2.2.0.min.js" type="text/javascript"></script>-->
    <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.6.0/slick.js"></script>-->
    <!--<script scr="https://cdnjs.cloudflare.com/ajax/libs/gsap/latest/TweenMax.min.js"></script>-->


    @if (\Route::current()->getName() == 'user.home')
        <script src="<?php    echo url(''); ?>/public/asstes/js/swiper.min.js"></script>
        <script src="<?php    echo url(''); ?>/public/asstes/js/cursor.js"></script>
        <script src="<?php    echo url(''); ?>/public/asstes/js/slick.js"></script>
        <script src="<?php    echo url(''); ?>/public/asstes/js/slick.min.js"></script>
        <script src="<?php    echo url(''); ?>/public/asstes/js/typed.js"></script>
        <script src="<?php    echo url(''); ?>/public/asstes/js/owl.js"></script>
    @endif

    @if (\Route::current()->getName() == 'user.about.us')
        <script src="<?php    echo url(''); ?>/public/asstes/js/owl.js"></script>
        <script src="<?php    echo url(''); ?>/public/asstes/js/circle.js"></script>
    @endif

    @if (
            \Route::current()->getName() == 'user.brochure.design.portfolios' ||
            \Route::current()->getName() == 'user.mobile.design.portfolios' ||
            \Route::current()->getName() == 'user.logo.design.portfolios' ||
            \Route::current()->getName() == 'user.package.design.portfolios'
        )
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="<?php    echo url(''); ?>/public/asstes/js/jquery.js" type="text/javascript"></script>
        <script src="<?php    echo url(''); ?>/public/asstes/js/pagination.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/masonry/4.2.2/masonry.pkgd.min.js"></script>


        <script>
            $(document).ready(function () {
                $('[data-fancybox="gallery"]').fancybox();
            });
        </script>

        <script type="text/javascript">
            $("[data-background").each(function () {
                $(this).css("background-image", "url( " + $(this).attr("data-background") + "  )");
            });

            $("[data-width]").each(function () {
                $(this).css("width", $(this).attr("data-width"));
            });

            $("[data-bg-color]").each(function () {
                $(this).css("background-color", $(this).attr("data-bg-color"));
            });

            $("[data-text-color]").each(function () {
                $(this).css("color", $(this).attr("data-text-color"));
            });
        </script>
    @endif


    @yield('script')

    <script>
        // $(document).ready(function() {
        // $('.customer-logos').slick({
        // slidesToShow: 5,
        // slidesToScroll: 1,
        // autoplay: false,
        // speed: 3000,
        // autoplaySpeed: 0,
        // arrows: false,
        // dots: false,
        // pauseOnHover: true,
        // responsive: [{

        // breakpoint: 992,
        // settings: {
        // slidesToShow: 3
        // }
        // },
        // {

        // breakpoint: 768,
        // settings: {
        // slidesToShow: 2
        // }
        // },
        // {
        // breakpoint: 577,
        // settings: {
        // slidesToShow: 1
        // }
        // }
        // ]
        // });
        // });
    </script>
    <script>
        // var $circle = $('.circle'),
        // $follow = $('.circle-follow');

        // function moveCircle(e) {
        // TweenLite.to($circle, 0.3, {
        // x: e.clientX,
        // y: e.clientY
        // });
        // TweenLite.to($follow, 0.7, {
        // x: e.clientX,
        // y: e.clientY
        // });
        // }

        // $(window).on('mousemove', moveCircle);
    </script>

    <script type="text/javascript">
        var swiper = new Swiper('.screenshots-slider1.style-4 .swiper-container', {
            slidesPerView: 1,
            spaceBetween: 0,
            centeredSlides: true,
            speed: 1000,
            pagination: false,
            navigation: false,
            mousewheel: false,
            keyboard: true,
            autoplay: {
                delay: 4000,
            },
            loop: true,
            breakpoints: {
                0: {
                    slidesPerView: 1,
                },
                480: {
                    slidesPerView: 1,
                },
                787: {
                    slidesPerView: 1,
                },
                991: {
                    slidesPerView: 1,
                },
                1200: {
                    slidesPerView: 1,
                }
            }
        });
    </script>
    <script type="text/javascript">
        var swiper = new Swiper('.screenshots-slider.style-4 .swiper-container', {
            slidesPerView: 5,
            spaceBetween: 0,
            centeredSlides: true,
            speed: 1000,
            pagination: false,
            navigation: false,
            mousewheel: false,
            keyboard: true,
            autoplay: {
                delay: 4000,
            },
            loop: true,
            breakpoints: {
                0: {
                    slidesPerView: 2,
                },
                480: {
                    slidesPerView: 2,
                },
                787: {
                    slidesPerView: 3,
                },
                991: {
                    slidesPerView: 3,
                },
                1200: {
                    slidesPerView: 5,
                }
            }
        });
    </script>

    <!-- <script>
        const parallax = document.getElementById("parallax");

        window.addEventListener("scroll", function() {
            let offset = window.pageYOffset;
            parallax.style.backgroundPositionY = offset * 0.7 + "px";

        });
    </script> -->
    <script>
        // document.addEventListener("DOMContentLoaded", function(event) {
        // animation_text_1("#text-anim");
        // });

        // function animation_text_1(element) {
        // var newText = "";
        // var theText = document.querySelector(element);
        // for (i = 0; i < theText.innerText.length; i++) {
        // newText += "<div>";
        // if (theText.innerText[i] == " ") {
        // newText += "&nbsp;"
        // } else {
        // newText += theText.innerText[i];
        // }
        // newText += "</div>";
        // }
        // theText.innerHTML = newText;
        // gsap.fromTo(element + " div", {
        // opacity: 0,
        // y: 90
        // }, {
        // duration: 2,
        // opacity: 1,
        // y: 0,
        // stagger: 0.03,
        // ease: "elastic(1.2, 0.5)"
        // });
        // }
    </script>


    <script>
        if ($('.accordion-box1').length) {
            $(".accordion-box1").on('click', '.acc-btn', function () {

                var outerBox = $(this).parents('.accordion-box1');
                var target = $(this).parents('.accordion');

                if ($(this).hasClass('active') !== true) {
                    $(outerBox).find('.accordion .acc-btn').removeClass('active');
                }

                if ($(this).next('.acc-content').is(':visible')) {
                    $(this).removeClass('active');
                    $(outerBox).children('.accordion').removeClass('active-block');
                    $(outerBox).find('.accordion').children('.acc-content').slideUp(300);
                    target.addClass('active-block');
                } else {
                    $(this).addClass('active');
                    $(outerBox).children('.accordion').removeClass('active-block');
                    $(outerBox).find('.accordion').children('.acc-content').slideUp(300);
                    target.addClass('active-block');
                    $(this).next('.acc-content').slideDown(300);
                }
            });
        }
    </script>
    @yield('script')
</body>

</html>