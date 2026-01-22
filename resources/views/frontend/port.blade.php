<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Portfolio Carousel with Floating Clouds</title>

    <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />
    <script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <style>
        /* ====== Portfolio Section Background ====== */
        .portfolio-section {
            position: relative;
            padding: 100px 20px;
            background: url("<?php echo url(''); ?>/public/asstes/images/Home/mainbannerblack.webp") center center / cover no-repeat !important;
            overflow: hidden;
            z-index: 1;
        }

        /* ====== Floating Cloud Animation ====== */
        .cloud {
            position: absolute;
            width: 180px;
            opacity: 0.5;
            animation: floatCloud 40s linear infinite;
            filter: brightness(1.3);
        }

        .cloud:nth-child(1) {
            top: 10%;
            left: -250px;
            animation-delay: 0s;
            animation-duration: 35s;
        }

        .cloud:nth-child(2) {
            top: 50%;
            left: -300px;
            animation-delay: 10s;
            animation-duration: 45s;
        }

        .cloud:nth-child(3) {
            top: 80%;
            left: -350px;
            animation-delay: 20s;
            animation-duration: 50s;
        }

        @keyframes floatCloud {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(130vw);
            }
        }

        /* ====== Text Styling ====== */
        .portfolio-section h2 {
            font-size: 3rem;
            font-weight: 800;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }

        .portfolio-section p {
            font-size: 1.2rem;
            color: #ddd;
            margin-bottom: 40px;
        }

        /* ====== Tabs ====== */
        #portfolioTabs {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-bottom: 60px;
        }

        #portfolioTabs .btn-outline-primary {
            border: 2px solid transparent;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            padding: 10px 24px;
            font-weight: 600;
            font-size: 1rem;
            border-radius: 30px;
            transition: all 0.3s ease;
        }

        #portfolioTabs .btn-outline-primary:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        #portfolioTabs .btn-outline-primary.active {
            background: #CC4800;
            border: 2px solid #fff;
            color: #fff;
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.3);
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
            max-height: max-content;
        }

        .swiper-slide-active {
            opacity: 1;
            transform: scale(1);
            z-index: 10;
        }

        .swiper-backface-hidden .swiper-slide {
            height: max-content;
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

        .portfolio-section .container {
            position: relative;
            z-index: 2;
            max-width: 1200px;
            margin: auto;
            text-align: center;
        }

        .portfolio-slider.d-none {
            display: none !important;
        }

        /* ====== View More Button ====== */
        .btn-marq-white {
            margin-top: 40px;
        }

        .btn-marq-white a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #fff;
            font-weight: 600;
            font-size: 1.1rem;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.1);
            padding: 10px 25px;
            border-radius: 30px;
            transition: all 0.3s ease;
        }

        .btn-marq-white a:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
        }

        .btn-marq-white i {
            transition: transform 0.3s ease;
            font-size: 1.1rem;
        }

        .btn-marq-white a:hover i {
            transform: translateX(4px);
        }

        /* Smaller arrow and button on mobile */
        @media (max-width: 576px) {
            .btn-marq-white a {
                font-size: 0.95rem;
                padding: 8px 20px;
            }

            .btn-marq-white i {
                font-size: 0.9rem;
            }
        }

        /* ====== Responsive Design ====== */
        @media (max-width: 1024px) {
            .portfolio-section h2 {
                font-size: 2.5rem;
            }

            .swiper {
                height: 400px;
            }
        }

        @media (max-width: 768px) {
            .portfolio-section {
                padding: 70px 15px;
            }

            .portfolio-section h2 {
                font-size: 2rem;
            }

            .portfolio-section p {
                font-size: 1rem;
            }

            #portfolioTabs .btn-outline-primary {
                font-size: 0.95rem;
                padding: 8px 18px;
            }

            .swiper {
                height: 320px;
            }

            .cloud {
                width: 120px;
                opacity: 0.4;
            }
        }

        @media (max-width: 480px) {
            .portfolio-section h2 {
                font-size: 1.7rem;
            }

            .portfolio-section p {
                font-size: 0.9rem;
            }

            #portfolioTabs {
                gap: 6px;
            }

            .swiper {
                height: 280px;
            }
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

    <section class="portfolio-section">
        <div class="container">
            <h2>Our Portfolio</h2>
            <p>Explore our creative work — beautifully designed and expertly developed.</p>

            <ul class="nav" id="portfolioTabs">
                <li class="nav-item">
                    <button class="btn btn-outline-primary active" data-category="web">Web Design</button>
                </li>
                <li class="nav-item">
                    <button class="btn btn-outline-primary" data-category="brochure">Brochure</button>
                </li>
                <li class="nav-item">
                    <button class="btn btn-outline-primary" data-category="mobile">Mobile App</button>
                </li>
                <li class="nav-item">
                    <button class="btn btn-outline-primary" data-category="logos">Logo</button>
                </li>
            </ul>

            <div id="portfolioSliders"></div>

            <!-- Dynamic View More Button -->
            <div class="btn-marq-white marg-tp-30 pt-5 text-center">
                <a id="viewMoreBtn" href="web-design-portfolios">
                    View More
                    <i class="fas fa-long-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <script>
        const portfolioImages = {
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

        const portfolioLinks = {
            web: "web-design-portfolios",
            brochure: "brochure-design-portfolios",
            mobile: "mobile-apps-folio",
            logos: "logo-design-portfolios"
        };

        let activeCategory = 'web';
        let swiperInstances = {};
        const sliderContainer = document.getElementById('portfolioSliders');
        const viewMoreBtn = document.getElementById("viewMoreBtn");

        function createSliderHTML(category, images) {
            return `
        <div id="slider-${category}" class="portfolio-slider ${category === activeCategory ? '' : 'd-none'}">
          <div class="swiper mySwiper-${category}">
            <div class="swiper-wrapper">
              ${images.map(img => `
                                        <div class="swiper-slide">
                                          <img src="${img}" alt="${category} image">
                                        </div>
                                      `).join('')}
            </div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
          </div>
        </div>`;
        }

        function initSwiper(category) {
            if (!swiperInstances[category]) {
                swiperInstances[category] = new Swiper(`.mySwiper-${category}`, {
                    loop: true,
                    centeredSlides: true,
                    spaceBetween: 30,
                    autoplay: {
                        delay: 3500,
                        disableOnInteraction: false,
                    },
                    navigation: {
                        nextEl: `#slider-${category} .swiper-button-next`,
                        prevEl: `#slider-${category} .swiper-button-prev`,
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
                swiperInstances[category].update();
                swiperInstances[category].autoplay.start();
            }
        }

        function switchTab(newCategory) {
            activeCategory = newCategory;

            document.querySelectorAll('#portfolioTabs .btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.category === newCategory);
            });

            document.querySelectorAll('.portfolio-slider').forEach(slider => {
                slider.classList.toggle('d-none', slider.id !== `slider-${newCategory}`);
            });

            initSwiper(newCategory);

            // Update "View More" dynamically
            viewMoreBtn.href = portfolioLinks[newCategory];
        }

        Object.entries(portfolioImages).forEach(([category, images]) => {
            sliderContainer.innerHTML += createSliderHTML(category, images);
        });

        initSwiper(activeCategory);

        document.querySelectorAll('#portfolioTabs .btn').forEach(btn => {
            btn.addEventListener('click', () => switchTab(btn.dataset.category));
        });
    </script>
</body>

</html>
