<style>
    /*
-------------------------------------------
--- EXISTING CSS (Unchanged or minor edits)
-------------------------------------------
*/
    .wb-hero-sec::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 0;
    }

    .wb-hero-wrap,
    .wb-card-box {
        position: relative;
        z-index: 2;
        padding: 0 60px;
    }

    /* ================= HERO TITLE ================= */
    .wb-title {
        font-size: 40px;
        font-weight: 700;
        line-height: 1.25;
        border-left: 4px solid #fff;
        padding-left: 16px;
    }

    .wb-orange {
        color: #FF5900;
    }

    /* Eyes */
    .wb-eyes-box {
        display: inline-flex;
        gap: 10px;
        position: relative;
        top: 8px;
    }

    .wb-eye-unit {
        width: 50px;
        height: 50px;
        background: #FF5900;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
    }

    .wb-eye-dot {
        width: 18px;
        height: 18px;
        background: #000;
        border-radius: 50%;
        position: absolute;
        transition: 0.06s linear;
    }

    /* Paragraph */
    .wb-desc {
        margin-top: 18px;
        font-size: 16px;
        line-height: 1.68;
        text-align: justify;
        color: #eaeaea;
    }

    /* Buttons */
    .wb-btn {
        display: inline-block;
        padding: 12px 26px;
        margin-right: 12px;
        margin-top: 28px;
        border-radius: 10px;
        font-weight: 600;
        transition: 0.3s;
        font-size: 16px;
        text-decoration: none;
    }

    .wb-btn-wh {
        background: #25D366;
        /* Accessible */
        color: #fff;
    }

    .wb-btn-wh:hover {
        background: #128C7E;
        transform: translateY(-2px);
    }

    /* Updated Call Button for proper contrast */
    .wb-btn-call {
        background: #C24A00;
        /* FIXED contrast */
        color: #fff;
    }

    .wb-btn-call:hover {
        background: #9E3D00;
        /* FIXED contrast */
        transform: translateY(-2px);
    }

    /* Badge */
    .wb-icon-badge {
        width: 60px;
        height: 60px;
        background: #FF5900;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 27px;
        color: #fff;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
        margin-bottom: 20px;
        position: relative;
        border: none;
        top: auto;
        right: auto;
        z-index: 1;
    }

    /*
-------------------------------------------
--- NEW/MODIFIED CARD STYLES
-------------------------------------------
*/
    .wb-side-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.37);

        /* CLS FIX */
        width: 390px;
        height: 400px;
        flex-shrink: 0;

        padding: 20px;
        color: #fff;
        display: flex;
        justify-content: center;
        align-items: center;
    }



    .wb-card-title {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 5px;
        text-align: center;
        color: #FF5900;
    }

    .wb-card-sub {
        /* Fixed height for subtitle container to prevent jumping */
        min-height: 50px;
        /* Ensure space for two lines of text */
        display: flex;
        align-items: center;
        text-align: center;
        font-size: 1.1rem;
        margin-bottom: 15px;
        color: #fff;
        line-height: 1.4;
        /* Better readability */
        justify-content: center;
    }

    .wb-stats-container {
        display: flex;
        gap: 20px;
        margin-top: 5px;
        padding-top: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.3);
        width: 100%;
        /* Ensure it spans the card width */
    }

    .wb-stat-unit {
        flex: 1;
        text-align: center;
        background: rgba(255, 255, 255, 0.1);
        padding: 15px 10px;
        border-radius: 10px;
        min-height: 70px;
        /* Fixed height for stability */
    }

    .wb-stat-unit h2 {
        font-size: 2rem;
        margin: 0 0 5px 0;
        color: #FF5900;
        line-height: 1;
    }

    .wb-stat-unit p {
        margin: 0;
        font-size: 0.8rem;
        font-weight: 500;
        color: #fff;
        line-height: 1.2;
    }

    /* Enhanced Fade & View Animation */
    .wb-fade {
        transition: opacity 0.3s ease, transform 0.3s ease;
        /* Slightly faster transition for smoothness */
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
        /* Setting this width ensures the stats container scales correctly */
    }

    /* Initial and fade-out state */
    .wb-fade.out {
        opacity: 0;
        transform: translateY(10px);
    }

    /* Fade-in state */
    .wb-fade.in {
        opacity: 1;
        transform: translateY(0);
        transition: opacity 0.3s ease 0.1s, transform 0.3s ease 0.1s;
        /* Slight delay for a better fade-in effect */
    }

    /*
-------------------------------------------
--- RESPONSIVE (Modified for new card size)
-------------------------------------------
*/
    @media (max-width: 1200px) {

        /* Added breakpoint for better card fit on mid-screens */
        .wb-side-card {
            width: 360px;
            padding: 25px;
            min-height: 500px;
        }
    }

    @media (max-width: 992px) {
        .wb-hero-sec {
            padding: 90px 20px 40px 20px;
        }

        .wb-card-title {
            font-size: 1.5rem;
        }

        .wb-hero-wrap,
        .wb-card-box {
            padding: 0px;
        }

        .wb-title {
            font-size: 40px;
        }

        /* Adjust card for smaller screen while retaining fixed width */
        .wb-side-card {
            width: 300px;
            padding: 30px;
            min-height: 500px;
        }
    }

    @media (min-width: 669px) and (max-width: 992px) {
        .wb-side-card {
            display: none !important;
        }

    }


    /* ⭐ Hide ONLY between 420px and 768px */
    @media (min-width: 420px) and (max-width: 768px) {
        .wb-side-card {
            display: none !important;
        }

        .wb-hero-wrap,
        .wb-card-box {
            padding: 0px;
        }
    }

    @media (max-width: 576px) {
        .wb-eyes-box {
            display: none;
        }

        .wb-title {
            font-size: 32px;
        }

        .wb-desc {
            font-size: 17px;
        }

        .wb-side-card {
            /* Override fixed width to be full width on mobile */
            width: 100%;
            max-width: 100%;
            padding: 30px;
            display: flex !important;
            min-height: 500px;
            margin-top: 60px;
        }

        .wb-icon-badge {
            width: 50px;
            height: 50px;
            font-size: 20px;
            margin-bottom: 15px;
        }

        .wb-stats-container {
            flex-direction: column;
            gap: 15px;
        }

        .wb-hero-wrap,
        .wb-card-box {
            padding: 0px;
        }
    }

    @media (max-width: 420px) {
        .wb-title {
            font-size: 28px;
        }

        .wb-side-card {
            margin-top: 50px;
            padding: 25px;
            min-height: 500px;
        }

        .wb-hero-wrap,
        .wb-card-box {
            padding: 0px;
        }
    }
</style>


<section class="wb-hero-sec">

    <picture>
        <source srcset="/images/Home/mainbannerblack.webp" type="image/webp">
        <img src="/images/Home/mainbannerblack.webp" width="1920" height="900" fetchpriority="high" decoding="async"
            alt="" class="lcp-preload-img" />
    </picture>



    <div class="container">
        <div class="row align-items-center justify-space-between">

            <div class="col-12 col-lg-7 col-xl-7 wb-hero-wrap">
                <h1 class="wb-title">
                    Best Website
                    <span class="wb-eyes-box">
                        <span class="wb-eye-unit"><span class="wb-eye-dot"></span></span>
                        <span class="wb-eye-unit"><span class="wb-eye-dot"></span></span>
                    </span>
                    <br>
                    <span class="wb-orange">Design & Website Development</span>
                    Company in Coimbatore
                </h1>

                <p class="wb-desc">
                    Webbitech is the leading Web Designing Company In Coimbatore, India.
                    We focus on mobile responsive and client satisfaction.
                    We are here to help you to design and develop your Website.
                </p>

                <a href="#" class="wb-btn wb-btn-wh"><i class="fab fa-whatsapp"></i> Chat with Us</a>
                <a href="tel:+919789239293" class="wb-btn wb-btn-call"><i class="fas fa-phone"></i> +91 97892 39293</a>
            </div>

            <div class="col-12  col-lg-5 col-xl-5 wb-card-box d-flex justify-content-lg-end justify-content-center">
                <div class="wb-side-card">
                    <div class="wb-fade" id="wb-card"></div>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll("img").forEach(img => {
            if (!img.getAttribute("width") || !img.getAttribute("height")) {
                img.onload = () => {
                    img.setAttribute("width", img.naturalWidth);
                    img.setAttribute("height", img.naturalHeight);
                };
            }
        });
    });
</script>
<script>
    /* Eye movement */
    document.addEventListener("mousemove", e => {
        document.querySelectorAll(".wb-eye-unit").forEach(eye => {
            const pupil = eye.querySelector(".wb-eye-dot");
            const rect = eye.getBoundingClientRect();
            const cx = rect.left + rect.width / 2;
            const cy = rect.top + rect.height / 2;
            const angle = Math.atan2(e.clientY - cy, e.clientX - cx);
            pupil.style.transform = `translate(${Math.cos(angle) * 10}px, ${Math.sin(angle) * 10}px)`;
        });
    });

    /* ★ USE FONTAWESOME ICONS HERE ★ */
    const wbCardData = [

        {
            icon: '<i class="fas fa-bullhorn"></i>',
            /* Digital Marketing */
            title: "Digital Marketing Services",
            subtitle: " More traffic & More Leads ", // Longer text for testing 
            s1: "500+",
            s1t: "SEO Projects",
            s2: "150%",
            s2t: "Traffic Growth"
        },
        {
            icon: '<i class="fas fa-desktop"></i>',
            /* Website Designing */
            title: "Website Designing Services",
            subtitle: "Custom & responsive websites.",
            s1: "1500+",
            s1t: "Websites Delivered",
            s2: "99%",
            s2t: "Client Satisfaction"
        },
        {
            icon: '<i class="fas fa-code"></i>',
            /* Website Development */
            title: "Website Development Services",
            subtitle: "Fast, secure & scalable websites.",
            s1: "1000+",
            s1t: "Projects Completed",
            s2: "100%",
            s2t: "Responsive Design"
        },
        {
            icon: '<i class="fas fa-shopping-cart"></i>',
            /* Ecommerce Development */
            title: "Ecommerce Website Development Services",
            subtitle: "Sell online with ease.",
            s1: "250+",
            s1t: "Stores Launched",
            s2: "2X",
            s2t: "Sales Increase"
        },
        {
            icon: '<i class="fas fa-mobile-alt"></i>',
            /* Mobile App Development */
            title: "Mobile App Development",
            subtitle: "iOS & Android applications.",
            s1: "200+",
            s1t: "App Downloads",
            s2: "4.8/5",
            s2t: "User Rating."
        },
        {
            icon: '<i class="fas fa-hashtag"></i>',
            /* Social Media Marketing */
            title: "Social Media Marketing",
            subtitle: "Engage, connect & convert.",
            s1: "200K+",
            s1t: "Audience Reached",
            s2: "85%",
            s2t: "Engagement Growth."
        },
        {
            icon: '<i class="fas fa-search"></i>',
            /* SEO Services */
            title: "SEO Services",
            subtitle: "Rank higher & get organic leads.",
            s1: "300+",
            s1t: "Top Google Rankings",
            s2: "180%",
            s2t: "Organic Growth."
        },
    ];

    let idx = 0;
    const target = document.getElementById("wb-card");
    const animationDuration = 300; // Match CSS transition duration (0.3s)

    function updateCard() {
        const d = wbCardData[idx];

        // 1. Start fade-out animation
        target.classList.add('out');
        target.classList.remove('in');


        setTimeout(() => {
            // 2. Change content after fade-out
            target.innerHTML = `
<div class="wb-icon-badge">${d.icon}</div>
<h3 class="wb-card-title">${d.title}</h3>
<p class="wb-card-sub">${d.subtitle}</p>
<div class="wb-stats-container">
<div class="wb-stat-unit"><h2>${d.s1}</h2><p>${d.s1t}</p></div>
<div class="wb-stat-unit"><h2>${d.s2}</h2><p>${d.s2t}</p></div>
</div>
`;

            // 3. Start fade-in animation
            target.classList.remove('out');
            target.classList.add('in');

            idx = (idx + 1) % wbCardData.length;
        }, animationDuration); // Wait for fade-out to complete

    }

    // Initial call and interval
    updateCard();
    setInterval(updateCard, 5000); // 5000ms (5 seconds) interval
</script>