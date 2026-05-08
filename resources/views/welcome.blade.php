<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Car Rental Davao</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root{
            --accent:#ff4d5a;
            --accent-dark:#e63e4b;
            --dark:#0f1117;
            --dark-2:#171923;
            --muted:#6b7280;
            --bg:#f5f7fb;
            --card:#ffffff;
            --border:#e5e7eb;
        }

        html{
            scroll-behavior:smooth;
        }

        body{
            font-family:'Segoe UI',sans-serif;
            background:var(--bg);
            color:#111827;
        }

        .main-nav{
            background:rgba(15,17,23,.96);
            backdrop-filter:blur(10px);
            padding:16px 0;
            position:sticky;
            top:0;
            z-index:1000;
            border-bottom:1px solid rgba(255,255,255,.06);
        }

        .brand-wrap{
            display:flex;
            align-items:center;
            gap:10px;
            color:#fff;
            font-weight:800;
            letter-spacing:.4px;
        }

        .brand-icon{
            color:var(--accent);
            font-size:1.4rem;
        }

        .nav-link{
            color:#e5e7eb;
            font-weight:600;
            margin-right:14px;
            transition:.2s ease;
        }

        .nav-link:hover{
            color:#fff;
        }

        .btn-login{
            background:#fff;
            color:#111827;
            border:none;
            border-radius:10px;
            padding:10px 18px;
            font-weight:700;
        }

        .btn-login:hover{
            background:#f3f4f6;
            color:#111827;
        }

        .btn-main{
            background:var(--accent);
            color:#fff;
            border:none;
            border-radius:12px;
            padding:13px 28px;
            font-weight:700;
            box-shadow:0 10px 20px rgba(255,77,90,.25);
            transition:.25s ease;
            text-decoration:none;
            display:inline-block;
        }

        .btn-main:hover{
            background:var(--accent-dark);
            color:#fff;
            transform:translateY(-2px);
        }

        .btn-outline-soft{
            border:1px solid rgba(255,255,255,.25);
            color:#fff;
            border-radius:12px;
            padding:13px 28px;
            font-weight:700;
            text-decoration:none;
            display:inline-block;
            transition:.25s ease;
        }

        .btn-outline-soft:hover{
            background:rgba(255,255,255,.08);
            color:#fff;
        }

        .hero{
            min-height:720px;
            background:
                linear-gradient(90deg, rgba(10,12,18,.82) 0%, rgba(10,12,18,.55) 45%, rgba(10,12,18,.25) 100%),
                url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=1600&auto=format&fit=crop') center/cover no-repeat;
            display:flex;
            align-items:center;
            color:#fff;
        }

        .hero-badge{
            display:inline-flex;
            align-items:center;
            gap:8px;
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.1);
            color:#fff;
            padding:10px 16px;
            border-radius:999px;
            font-size:.95rem;
            margin-bottom:22px;
        }

        .hero h1{
            font-size:4.25rem;
            line-height:1.02;
            font-weight:900;
            margin-bottom:18px;
            max-width:700px;
        }

        .hero p{
            font-size:1.15rem;
            color:rgba(255,255,255,.82);
            max-width:580px;
            margin-bottom:32px;
        }

        .hero-stats{
            display:flex;
            gap:18px;
            flex-wrap:wrap;
            margin-top:28px;
        }

        .hero-stat{
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.08);
            padding:14px 18px;
            border-radius:14px;
            min-width:150px;
        }

        .hero-stat strong{
            display:block;
            font-size:1.2rem;
        }

        .hero-stat span{
            color:rgba(255,255,255,.72);
            font-size:.92rem;
        }

        .section{
            padding:96px 0;
        }

        .section-title{
            text-align:center;
            font-size:2.75rem;
            font-weight:900;
            margin-bottom:14px;
            color:#111827;
        }

        .section-subtitle{
            text-align:center;
            color:var(--muted);
            max-width:900px;
            margin:0 auto 54px;
            line-height:1.8;
            font-size:1.05rem;
        }

        .card-clean{
            background:var(--card);
            border:1px solid var(--border);
            border-radius:22px;
            padding:28px;
            box-shadow:0 14px 30px rgba(15,23,42,.05);
            transition:.3s ease;
            height:100%;
        }

        .card-clean:hover{
            transform:translateY(-8px);
            box-shadow:0 20px 40px rgba(15,23,42,.08);
        }

        .feature-icon{
            width:64px;
            height:64px;
            border-radius:18px;
            display:flex;
            align-items:center;
            justify-content:center;
            background:rgba(255,77,90,.1);
            color:var(--accent);
            font-size:1.6rem;
            margin:0 auto 18px;
        }

        .card-clean h4{
            font-weight:800;
            margin-bottom:10px;
        }

        .card-clean p{
            color:var(--muted);
            line-height:1.7;
            margin-bottom:0;
        }

        .cars-wrap .card-clean{
            padding:18px;
            overflow:hidden;
        }

        .car-image{
            width:100%;
            height:230px;
            object-fit:cover;
            border-radius:16px;
            margin-bottom:18px;
            transition:.35s ease;
        }

        .card-clean:hover .car-image{
            transform:scale(1.04);
        }

        .car-tag{
            display:inline-block;
            background:#fee2e2;
            color:#b91c1c;
            font-size:.8rem;
            font-weight:700;
            padding:6px 12px;
            border-radius:999px;
            margin-bottom:10px;
        }

        .faq-item{
            background:#fff;
            border:1px solid var(--border);
            border-radius:18px;
            box-shadow:0 10px 24px rgba(15,23,42,.04);
            overflow:hidden;
        }

        .accordion-button{
            font-weight:700;
            padding:22px 24px;
            border:none;
            box-shadow:none !important;
        }

        .accordion-button:not(.collapsed){
            color:#111827;
            background:#fff;
        }

        .accordion-body{
            color:var(--muted);
            line-height:1.75;
            padding:0 24px 22px;
        }

        .contact-card{
            text-align:center;
        }

        .contact-icon{
            width:68px;
            height:68px;
            border-radius:50%;
            background:rgba(255,77,90,.1);
            color:var(--accent);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:1.7rem;
            margin:0 auto 18px;
        }

        .cta{
            background:linear-gradient(180deg, #0b0d13 0%, #000 100%);
            color:#fff;
            text-align:center;
            padding:90px 20px 70px;
        }

        .cta h2{
            font-size:3rem;
            font-weight:900;
            margin-bottom:14px;
        }

        .cta p{
            color:rgba(255,255,255,.78);
            font-size:1.08rem;
            margin-bottom:28px;
        }

        .footer{
            background:#000;
            border-top:1px solid rgba(255,255,255,.08);
            color:#9ca3af;
            padding:24px 0;
        }

        .footer-inner{
            max-width:1140px;
            margin:auto;
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:18px;
            flex-wrap:wrap;
        }

        .footer-links a{
            color:#9ca3af;
            text-decoration:none;
            margin-left:18px;
            transition:.2s ease;
        }

        .footer-links a:hover{
            color:#fff;
        }

        @media (max-width: 991px){
            .hero{
                min-height:620px;
            }

            .hero h1{
                font-size:3rem;
            }

            .section-title{
                font-size:2.2rem;
            }

            .cta h2{
                font-size:2.2rem;
            }

            .footer-inner{
                text-align:center;
                justify-content:center;
            }

            .footer-links a{
                margin:0 10px;
            }
        }

        @media (max-width: 576px){
            .hero h1{
                font-size:2.45rem;
            }

            .hero p{
                font-size:1rem;
            }

            .hero-stats{
                gap:12px;
            }

            .hero-stat{
                min-width:unset;
                width:100%;
            }
        }
    </style>
</head>
<body>

    <!-- NAV -->
    <nav class="main-nav">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="brand-wrap">
                <i class="bi bi-car-front-fill brand-icon"></i>
                <span>DriveEase</span>
            </div>

            <div class="d-flex flex-wrap align-items-center justify-content-center">
                <a href="#home" class="nav-link d-inline">Home</a>
                <a href="#about" class="nav-link d-inline">About</a>
                <a href="#cars" class="nav-link d-inline">Cars</a>
                <a href="#faqs" class="nav-link d-inline">FAQs</a>
                <a href="#contact" class="nav-link d-inline">Contact</a>
            </div>

            <a href="{{ route('login') }}" class="btn-login text-decoration-none">Login</a>
        </div>
    </nav>

    <!-- HERO -->
    <section id="home" class="hero">
        <div class="container">
            <div class="hero-badge">
                <i class="bi bi-stars"></i>
                Trusted online rental service in Davao
            </div>

            <h1>Find the perfect car for your next trip.</h1>
            <p>
                Book reliable vehicles with ease, enjoy transparent pricing, and experience a smoother car rental journey from reservation to return.
            </p>

            <div class="d-flex flex-wrap gap-3">
                <a href="{{ route('register') }}" class="btn-main">Get Started</a>
                <a href="#cars" class="btn-outline-soft">Browse Cars</a>
            </div>

            <div class="hero-stats">
                <div class="hero-stat">
                    <strong>Easy Booking</strong>
                    <span>Simple online reservation</span>
                </div>
                <div class="hero-stat">
                    <strong>Affordable Rates</strong>
                    <span>Clear and fair pricing</span>
                </div>
                <div class="hero-stat">
                    <strong>Reliable Service</strong>
                    <span>Safe and organized process</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section id="about" class="section">
        <div class="container">
            <h2 class="section-title">About Us</h2>
            <p class="section-subtitle">
                The DriveEase is a modern car rental platform built to make reservations simple, organized, and reliable. Customers can browse available vehicles, choose the right car for their needs, and manage bookings with ease. Our goal is to provide a practical and hassle-free rental experience backed by efficient service and transparent processes.
            </p>

            <div class="row g-4 justify-content-center">
                <div class="col-md-6 col-xl-4">
                    <div class="card-clean text-center">
                        <div class="feature-icon">
                            <i class="bi bi-car-front-fill"></i>
                        </div>
                        <h4>Wide Car Selection</h4>
                        <p>Choose from sedans, SUVs, and premium vehicles that fit your budget and purpose.</p>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="card-clean text-center">
                        <div class="feature-icon">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <h4>Easy Booking</h4>
                        <p>Reserve your preferred vehicle quickly through a smooth and straightforward booking process.</p>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="card-clean text-center">
                        <div class="feature-icon">
                            <i class="bi bi-cash-coin"></i>
                        </div>
                        <h4>Affordable Rates</h4>
                        <p>Enjoy transparent pricing, flexible options, and rental plans that suit your travel needs.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CARS -->
    <section id="cars" class="section bg-light">
        <div class="container cars-wrap">
            <h2 class="section-title">Car Categories</h2>
            <p class="section-subtitle">
                Explore some of the vehicle options available for personal trips, family travel, and premium rides.
            </p>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card-clean">
                        <span class="car-tag">Popular Choice</span>
                        <img src="https://images.unsplash.com/photo-1553440569-bcc63803a83d?q=80&w=1400&auto=format&fit=crop" class="car-image" alt="Sedan">
                        <h4>Sedan</h4>
                        <p>Ideal for daily driving, city travel, and customers looking for comfort and fuel efficiency.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card-clean">
                        <span class="car-tag">Family Ready</span>
                        <img src="https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?q=80&w=1400&auto=format&fit=crop" class="car-image" alt="SUV">
                        <h4>SUV</h4>
                        <p>Perfect for family trips and long drives, with more room, comfort, and road presence.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card-clean">
                        <span class="car-tag">Premium Ride</span>
                        <img src="https://images.unsplash.com/photo-1494976388531-d1058494cdd8?q=80&w=1400&auto=format&fit=crop" class="car-image" alt="Luxury">
                        <h4>Luxury</h4>
                        <p>For customers who want a stylish, refined, and more exclusive driving experience.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faqs" class="section">
        <div class="container">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <p class="section-subtitle">
                Here are some common questions customers usually ask before booking a vehicle.
            </p>

            <div class="accordion" id="faqAccordion">
                <div class="faq-item mb-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            How do I book a car?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Create an account, choose your preferred car, select your rental dates, and submit your booking request.
                        </div>
                    </div>
                </div>

                <div class="faq-item mb-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            What documents are required?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Customers typically need a valid driver’s license and a valid ID to proceed with the rental.
                        </div>
                    </div>
                </div>

                <div class="faq-item mb-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                            Can I cancel my booking?
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Yes, bookings can be cancelled before the rental date, depending on the booking status and conditions.
                        </div>
                    </div>
                </div>

                <div class="faq-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                            How do I pay for my rental?
                        </button>
                    </h2>
                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Payment is processed during pickup, and our staff will assist you with confirmation and payment details.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section id="contact" class="section bg-light">
        <div class="container">
            <h2 class="section-title">Contact Us</h2>
            <p class="section-subtitle">
                Reach out if you need help with booking, rental concerns, or general inquiries.
            </p>

            <div class="row g-4 justify-content-center">
                <div class="col-md-4">
                    <div class="card-clean contact-card">
                        <div class="contact-icon">
                            <i class="bi bi-telephone"></i>
                        </div>
                        <h4>Phone</h4>
                        <p>+63 912 345 6789</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card-clean contact-card">
                        <div class="contact-icon">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <h4>Email</h4>
                        <p>support@onlinecarrental.com</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card-clean contact-card">
                        <div class="contact-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <h4>Address</h4>
                        <p>Davao City, Philippines</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta">
        <div class="container">
            <h2>Ready to book your next ride?</h2>
            <p>Start your journey today with a simple, fast, and reliable reservation process.</p>
            <a href="{{ route('register') }}" class="btn-main">Get Started</a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container footer-inner">
            <p class="mb-0">© 2026 DriveEase Car Rental. All rights reserved.</p>

            <div class="footer-links">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#cars">Cars</a>
                <a href="#contact">Contact</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>