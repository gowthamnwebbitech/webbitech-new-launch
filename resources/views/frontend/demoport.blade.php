<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Portfolio Carousel with Floating Clouds</title>

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <style>
        /* ====== Portfolio Section Background ====== */
        .demo-portfolio-section {
            position: relative;
            padding: 100px 20px 50px 0px;
            /* background: url("<?php echo url(''); ?>/public/asstes/images/Home/mainbannerblack.webp") center center / cover no-repeat !important; */
            overflow: hidden;
            z-index: 1;
        }

        /* ====== Floating Cloud Animation ====== */
        .demo-cloud {
            position: absolute;
            width: 180px;
            opacity: 0.5;
            animation: demo-floatCloud 40s linear infinite;
            filter: brightness(1.3);
        }

        .demo-cloud:nth-child(1) {
            top: 10%;
            left: -250px;
            animation-delay: 0s;
            animation-duration: 35s;
        }

        .demo-cloud:nth-child(2) {
            top: 50%;
            left: -300px;
            animation-delay: 10s;
            animation-duration: 45s;
        }

        .demo-cloud:nth-child(3) {
            top: 80%;
            left: -350px;
            animation-delay: 20s;
            animation-duration: 50s;
        }

        @keyframes demo-floatCloud {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(130vw);
            }
        }



        .demo-portfolio-section p {
            font-size: 1.2rem;
            color: #000;
            margin-bottom: 40px;
        }

        /* ====== Tabs ====== */
        #demo-portfolioTabs {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-bottom: 60px;
        }

        #demo-portfolioTabs .demo-btn-outline-primary {
            border: 2px solid transparent;
            background: #d39a7c;
            color: #fff;
            padding: 10px 24px;
            font-weight: 600;
            font-size: 1rem;
            border-radius: 30px;
            transition: all 0.3s ease;
        }

        #demo-portfolioTabs .demo-btn-outline-primary:hover {
            background: rgba(0, 0, 0, 0.25);
            color: #000;
        }

        #demo-portfolioTabs .demo-btn-outline-primary.demo-active {
            background: #CC4800;
            border: 2px solid #fff;
            color: #fff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
        }

        /* ====== Swiper Styling ====== */
        .swiper {
            width: 100%;
            height: 370px;
            overflow: visible;
        }

        .swiper-slide {
            display: flex;
            justify-content: center;
            align-items: center;
            transition: transform 0.6s, opacity 0.6s;
            opacity: 0.6;
            transform: scale(0.9);
        }

        .swiper-slide-active {
            opacity: 1;
            transform: scale(1);
            z-index: 10;
        }

        .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
            transition: all 0.5s ease;
        }

        .swiper-button-prev,
        .swiper-button-next {
            color: #fff;
            opacity: 0.9;
            transition: 0.3s;
            transform: scale(1.2);
        }

        .swiper-button-prev:hover,
        .swiper-button-next:hover {
            opacity: 1;
            transform: scale(1.3);
        }

        .demo-portfolio-section .demo-container {
            position: relative;
            z-index: 2;
            max-width: 1200px;
            margin: auto;
            text-align: center;
        }

        .demo-portfolio-slider.demo-d-none {
            display: none !important;
        }

        /* ====== View More Button ====== */
        .demo-btn-marq-white {
            margin-top: 40px;
        }

        .demo-btn-marq-white a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #fff;
            font-weight: 600;
            font-size: 1.1rem;
            text-decoration: none;
            background: rgba(0, 0, 0, 0.9);
            padding: 10px 25px;
            border-radius: 30px;
            transition: all 0.3s ease;
        }

        .demo-btn-marq-white a:hover {
            background: rgba(0, 0, 0, 0.25);
            transform: translateY(-2px);
        }

        .demo-btn-marq-white i {
            transition: transform 0.3s ease;
            font-size: 1.1rem;
        }

        .demo-btn-marq-white a:hover i {
            transform: translateX(4px);
        }

        @media (max-width: 768px) {

            .swiper-button-prev,
            .swiper-button-next {
                display: none !important;
            }
        }

        .swiper-button-prev,
        .swiper-button-next {
            display: none !important;
        }
    </style>
</head>

<body>

    <section class="demo-portfolio-section">
        <div class="demo-container">
            <div class="w-100 d-flex justify-content-center align-items-center">
                <div class="sec-title">
                    <h2>Portfolio</h2>
                </div>
            </div>



            <p>Explore our creative work — beautifully designed and expertly developed.</p>

            <ul class="demo-nav" id="demo-portfolioTabs">
                <li><button class="demo-btn demo-btn-outline-primary demo-active" data-category="web">Web
                        Design</button></li>
                <li><button class="demo-btn demo-btn-outline-primary" data-category="brochure">Brochure</button></li>
                <li><button class="demo-btn demo-btn-outline-primary" data-category="mobile">Mobile App</button></li>
                <li><button class="demo-btn demo-btn-outline-primary" data-category="logos">Logo</button></li>
            </ul>

            <div id="demo-portfolioSliders"></div>

            <div class="demo-btn-marq-white">
                <a id="demo-viewMoreBtn" href="web-design-portfolios">
                    View More
                    <i class="fas fa-long-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    @php
        $url = url('');
    @endphp

    <!-- Swiper JS -->
    <script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>

    <script>
        const demoPortfolioImages = {
            web: [
                '{{ $url }}/public/asstes/images/NewPort/website/ananyaweb.jpeg',
                '{{ $url }}/public/asstes/images/NewPort/website/ananyawebnew.jpeg',
                '{{ $url }}/public/asstes/images/NewPort/website/ellnweb.jpeg',
                '{{ $url }}/public/asstes/images/NewPort/website/kings.jpeg',
                '{{ $url }}/public/asstes/images/NewPort/website/manweb.jpeg',
                '{{ $url }}/public/asstes/images/NewPort/website/nandhiweb.jpeg',
                '{{ $url }}/public/asstes/images/NewPort/website/sreeweb.jpeg',
                '{{ $url }}/public/asstes/images/NewPort/website/vista.jpeg',
            ],
            brochure: [
                '{{ $url }}/public/banner_image/1742465007banner.webp',
                '{{ $url }}/public/banner_image/1742465017banner.webp',
                '{{ $url }}/public/banner_image/1742465026banner.webp',
                '{{ $url }}/public/banner_image/1742465034banner.webp',
                '{{ $url }}/public/banner_image/1742465045banner.webp',
                '{{ $url }}/public/banner_image/1742465053banner.webp',
                '{{ $url }}/public/banner_image/1742465061banner.webp',
                '{{ $url }}/public/banner_image/1742465072banner.webp',
            ],
            mobile: [
                '{{ $url }}/public/asstes/images/Portfolio/Mobileappfolio/top-mobile-app-company-in-gandhipuram.webp',
                '{{ $url }}/public/asstes/images/Portfolio/Mobileappfolio/top-10-mobile-app.webp',
                '{{ $url }}/public/asstes/images/Portfolio/Mobileappfolio/top-10-mobile-app-company-in-ukkadam.webp',
                '{{ $url }}/public/asstes/images/Portfolio/Mobileappfolio/top-10-mobile-app-company-in-peelamedu.webp',
                '{{ $url }}/public/asstes/images/Portfolio/Mobileappfolio/top-10-mobile-app-company-in-vadavali.webp',
                '{{ $url }}/public/asstes/images/Portfolio/Mobileappfolio/leading-ios-company-in-coimbatore.webp'
            ],
            logos: [
                '{{ $url }}/public/banner_image/1742361348banner.webp',
                '{{ $url }}/public/banner_image/1742361359banner.webp',
                '{{ $url }}/public/banner_image/1742361369banner.webp',
                '{{ $url }}/public/banner_image/1742361378banner.webp',
                '{{ $url }}/public/banner_image/1742361388banner.webp',
                '{{ $url }}/public/banner_image/1742361407banner.webp',
                '{{ $url }}/public/banner_image/1742361462banner.webp',
                '{{ $url }}/public/banner_image/1742361470banner.webp',
            ],
        };

        const demoPortfolioLinks = {
            web: "web-design-portfolios",
            brochure: "brochure-design-portfolios",
            mobile: "mobile-apps-folio",
            logos: "logo-design-portfolios"
        };

        let demoActiveCategory = 'web';
        let demoSwiperInstances = {};
        const demoSliderContainer = document.getElementById('demo-portfolioSliders');
        const demoViewMoreBtn = document.getElementById("demo-viewMoreBtn");

        function demoCreateSliderHTML(category, images) {
            return `
                <div id="demo-slider-${category}" class="demo-portfolio-slider ${category === demoActiveCategory ? '' : 'demo-d-none'}">
                    <div class="swiper demo-mySwiper-${category}">
                        <div class="swiper-wrapper">
                            ${images.map(img => `
                                                    <div class="swiper-slide">
                                                        <img src="${img}" alt="${category} image">
                                                    </div>`).join('')}
                        </div>
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-button-next"></div>
                    </div>
                </div>`;
        }

        function demoInitSwiper(category) {
            if (!demoSwiperInstances[category]) {
                demoSwiperInstances[category] = new Swiper(`.demo-mySwiper-${category}`, {
                    loop: true,
                    centeredSlides: true,
                    spaceBetween: 30,
                    autoplay: {
                        delay: 3500,
                        disableOnInteraction: false,
                    },
                    navigation: {
                        nextEl: `#demo-slider-${category} .swiper-button-next`,
                        prevEl: `#demo-slider-${category} .swiper-button-prev`,
                    },
                    breakpoints: {
                        0: {
                            slidesPerView: 1
                        },
                        768: {
                            slidesPerView: 2
                        },
                        1024: {
                            slidesPerView: 3
                        },
                    },
                });
            } else {
                demoSwiperInstances[category].update();
                demoSwiperInstances[category].autoplay.start();
            }
        }

        function demoSwitchTab(newCategory) {
            demoActiveCategory = newCategory;
            document.querySelectorAll('#demo-portfolioTabs .demo-btn').forEach(btn => {
                btn.classList.toggle('demo-active', btn.dataset.category === newCategory);
            });
            document.querySelectorAll('.demo-portfolio-slider').forEach(slider => {
                slider.classList.toggle('demo-d-none', slider.id !== `demo-slider-${newCategory}`);
            });
            demoInitSwiper(newCategory);
            demoViewMoreBtn.href = demoPortfolioLinks[newCategory];
        }

        Object.entries(demoPortfolioImages).forEach(([category, images]) => {
            demoSliderContainer.innerHTML += demoCreateSliderHTML(category, images);
        });

        demoInitSwiper(demoActiveCategory);

        document.querySelectorAll('#demo-portfolioTabs .demo-btn').forEach(btn => {
            btn.addEventListener('click', () => demoSwitchTab(btn.dataset.category));
        });
    </script>
</body>

</html>
