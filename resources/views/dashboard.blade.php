<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plantopia</title>
    <link rel="icon" href="./images/leaf.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
        }

        /* Navbar */
        .navbar {
            background-color: #5cb85c;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
        }

        .navbar-brand {
            font-family: 'Cursive', sans-serif;
            font-size: 1.8rem;
            color: white;
        }

        .nav-link {
            color: white !important;
            font-weight: bold;
            font-size: 1.2rem;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: #d4ffd4 !important;
        }

        .dropdown-menu {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }

        /* Home Section */
        .home {
            background-image: url('./images/background_home.jpg');
            background-size: cover;
            background-position: center;
            position: relative;
            height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            overflow: hidden;
        }

        .home img {
            position: absolute;
            z-index: 1;
            opacity: 0.8;
            animation: float 4s ease-in-out infinite;
            pointer-events: none;
        }

        .home img:nth-child(1) {
            top: 10%;
            left: 5%;
            width: 15%;
        }

        .home img:nth-child(2) {
            top: 50%;
            right: 10%;
            width: 18%;
        }

        @keyframes float {
            0% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }

            100% {
                transform: translateY(0);
            }
        }

        /* Swiper container */
        .swiper-container {
            position: relative;
            z-index: 2;
            text-align: center;
            background-color: rgba(0, 0, 0, 0.6);
            padding: 40px 20px;
            border-radius: 10px;
            max-width: 1000px;
            width: 80%;
            margin: 0 auto;
            overflow: hidden;
        }

        .swiper-slide.text {
            padding: 20px;
            font-size: 1.2rem;
        }

        .swiper-slide h1 {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: #fff;
        }

        .swiper-slide p {
            font-size: 1.4rem;
            color: #d4ffd4;
            line-height: 1.6;
        }

        .swiper-pagination {
            position: absolute;
            bottom: 10px;
            left: 0;
            right: 0;
            text-align: center;
        }

        .swiper-button-next,
        .swiper-button-prev {
            color: #fff;
        }

        /* Why Plantopia Section */
        .why-plantopia {
            background-color: #f1f1f1;
            padding: 60px 0;
        }

        .why-plantopia h2 {
            font-size: 2.5rem;
            margin-bottom: 30px;
            text-align: center;
        }

        .why-plantopia .row {
            display: flex;
            justify-content: center;
            gap: 30px;
        }

        .why-plantopia .col-md-4 {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease-in-out;
        }

        .why-plantopia .col-md-4:hover {
            transform: translateY(-10px);
        }

        .why-plantopia i {
            font-size: 3rem;
            color: #5cb85c;
            margin-bottom: 15px;
        }

        .why-plantopia p {
            font-size: 1.1rem;
            color: #333;
        }

        /* Testimonials Section */
        .testimonials {
            background-color: #5cb85c;
            padding: 60px 0;
            overflow: hidden;
        }

        .testimonials h2 {
            font-size: 2.5rem;
            margin-bottom: 40px;
            text-align: center;
            color: #fff;
        }

        .testimonial-item {
            background-color: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .testimonial-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .testimonial-item img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 20px;
            border: 3px solid #5cb85c;
        }

        .testimonial-item p {
            font-size: 1.1rem;
            color: #333;
            font-style: italic;
            line-height: 1.6;
        }

        .testimonial-item strong {
            font-size: 1.2rem;
            color: #5cb85c;
            display: block;
            margin-top: 15px;
        }

        .swiper-slide2 {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .swiper-slide2 .testimonial-item {
            margin: 0 20px;
        }

            {
                {
                -- Our Services --
            }
        }

        .our-services {
            background-color: #f7f7f7;
            padding: 60px 0;
        }

        .our-services h2 {
            font-size: 2.5rem;
            margin-bottom: 40px;
            color: #333;
        }

        .row {
            display: flex;
            justify-content: space-between;
            gap: 30px;
        }

        .service-item-wrapper {
            position: relative;
            flex: 1;
            display: flex;
            justify-content: center;
        }

        .service-item {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            padding: 30px;
            position: relative;
            z-index: 1;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        .service-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        /* Hide the icon on hover */
        .service-item:hover .service-img {
            opacity: 0;
        }

        /* Styling for the hover image */
        .service-item::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: -1;
            border-radius: 10px;
        }

        .service-1::before {
            background-image: url('./images/service1.jpg');
        }

        .service-2::before {
            background-image: url('./images/service2.jpg');
        }

        .service-3::before {
            background-image: url('./images/service3.jpg');
        }

        .service-item:hover::before {
            opacity: 1;
        }

        .service-item:hover::after {
            opacity: 0.4;

        }


        .service-item::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 50px;
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0), rgba(0, 0, 0, 0.3));
            opacity: 0.3;
            transition: opacity 0.3s ease;
            border-radius: 10px;
        }



        .service-title {
            font-size: 1.8rem;
            color: #110d0d;
            margin-bottom: 15px;
        }

        .service-description {
            font-size: 1.1rem;
            color: #10140f;
            flex-grow: 1;
        }

        .service-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 20px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .wow {
            visibility: hidden;
        }

        /* FAQ Section Styling */
        .faq {
            background-color: #28a745;
            color: #fff;
            padding: 60px 0;
        }

        .faq h2 {
            font-size: 2.5rem;
            margin-bottom: 40px;
            color: #fff;
            font-weight: bold;
        }

        .accordion-button {
            background-color: #fff;
            color: #28a745;
            font-size: 1.25rem;
            font-weight: 600;
            padding: 1rem;
            text-align: left;
            border: 1px solid #ddd;
            border-radius: 5px;
            transition: background-color 0.3s, color 0.3s;
        }

        .accordion-button:not(.collapsed) {
            background-color: #28a745;
            color: #fff;
        }

        .accordion-button:focus {
            box-shadow: none;
        }

        .accordion-item {
            margin-bottom: 1rem;
        }

        .accordion-body {
            background-color: #f1f1f1;
            padding: 1.5rem;
            font-size: 1.1rem;
            color: #555;
            border-radius: 5px;
        }

        .accordion-button:hover {
            background-color: #d9f5d1;
            color: #333;
        }

        @media (max-width: 768px) {
            .accordion-button {
                font-size: 1.1rem;
            }

            .accordion-body {
                font-size: 1rem;
            }
        }

        /* Contact Section Styling */
        .contact {
            background-color: #f8f9fa;
            padding: 60px 0;
        }

        .contact h2 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 40px;
            font-weight: bold;
        }

        .contact .form-group label {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
        }

        .contact .form-control {
            font-size: 1rem;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: none;
            border: 1px solid #ddd;
        }

        .contact .form-control:focus {
            border-color: #28a745;
            box-shadow: 0 0 5px rgba(40, 167, 69, 0.5);
        }

        .contact form {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        .contact .btn-success {
            background-color: #28a745;
            border: none;
            font-size: 1.1rem;
            padding: 12px 25px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .contact .btn-success:hover {
            background-color: #218838;
        }

        @media (max-width: 768px) {
            .contact .row {
                flex-direction: column;
            }

            .contact .col-md-6 {
                margin-bottom: 20px;
            }
        }

        .map-container iframe {
            border-radius: 10px;
            height: 480px;
            width: 100%;
        }

        .row {
            display: flex;
            justify-content: space-between;
            gap: 30px;
        }

        .col-md-6 {
            flex: 1;
        }

        /* Footer Styles */
        .footer {
            background-color: #2b2b2b;
            color: #dcdcdc;
            font-size: 14px;
            line-height: 1.7;
        }

        .footer h5 {
            color: #ffffff;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .footer a {
            color: #dcdcdc;
            text-decoration: none;
        }

        .footer a:hover {
            color: #81c784;
            text-decoration: underline;
        }

        .footer ul {
            padding: 0;
            list-style: none;
        }

        .footer ul li {
            margin-bottom: 10px;
        }

        .footer ul.list-inline {
            display: flex;
            gap: 15px;
        }

        .footer ul.list-inline li a {
            font-size: 18px;
            display: inline-block;
            transition: color 0.3s ease-in-out;
        }

        .footer ul.list-inline li a:hover {
            color: #81c784;
        }

        .footer form .form-control {
            border: none;
            border-radius: 30px;
            padding: 10px 20px;
            outline: none;
        }

        .footer form .btn {
            border-radius: 30px;
            padding: 10px 20px;
        }

        .footer hr {
            border-color: rgba(255, 255, 255, 0.1);
        }

        .footer p.small {
            font-size: 12px;
            color: #aaa;
        }
    </style>
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container-fluid">
                <img src="./images/Vector.png" alt="" width="250">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item"><a class="nav-link" href={{ route('dashboard') }}>Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('/live-data') }}">Live Data</a></li>
                        <li class="nav-item"><a class="nav-link" href="/about">About</a></li>
                        <li class="nav-item"><a class="nav-link" href="#contact">Contact Us</a></li>
                    </ul>
                    <!-- Dropdown Menu for User -->
                    <div class="dropdown ms-3">
                        <a href="#" class="dropdown-toggle d-flex align-items-center text-white text-decoration-none"
                            id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-2"></i>
                            <span>{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <div class="home">
        <!-- Background images (leaves) -->
        <img src="./images/leavies1.png" alt="Leaves 1">
        <img src="./images/leavies2.png" alt="Leaves 2">

        <!-- Swiper slider for the content -->
        <div class="container d-flex flex-column justify-content-center align-items-center text-center py-5">
            <div class="swiper-container">
                <div class="swiper-wrapper">
                    <div class="swiper-slide text">
                        <h1>Bring Nature to Your Space<br>and Watch It Thrive.</h1>
                        <p>At Plantopia, we specialize in selecting the right plants to complement your home and office.
                            Let us help you create vibrant, green environments that inspire peace and productivity.</p>
                    </div>
                    <div class="swiper-slide text">
                        <h1>Transform Your Office<br>with Lush Greenery.</h1>
                        <p>Our expert plant care team ensures that your office space is always filled with fresh,
                            flourishing plants, adding a touch of nature to your workspace.</p>
                    </div>
                    <div class="swiper-slide text">
                        <h1>Perfect Plants for Every Room<br>and Every Mood.</h1>
                        <p>Explore our curated collection of indoor plants designed to purify the air and elevate the
                            aesthetics of your living or workspaces.</p>
                    </div>
                    <div class="swiper-slide text">
                        <h1>Your Green Space Awaits<br>with Plantopia.</h1>
                        <p>Whether you’re looking to add a few plants to your home or completely transform your office,
                            Plantopia offers professional guidance and expert care to help you build a healthier,
                            greener
                            environment.</p>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
    </div>

    <section class="why-plantopia">
        <div class="container">
            <h2>Why Choose Plantopia?</h2>
            <div class="row">
                <div class="col-md-4">
                    <i class="bi bi-flower1"></i>
                    <h3>Expert Plant Care</h3>
                    <p>Our team of plant care specialists ensures your plants receive the best attention and thrive
                        in any environment, making your space truly green.</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-house-door"></i>
                    <h3>Tailored Plant Selection</h3>
                    <p>We help you choose plants that are perfectly suited for your home or office space, ensuring a
                        beautiful and healthy green environment.</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-check-circle"></i>
                    <h3>Satisfaction Guaranteed</h3>
                    <p>We are committed to ensuring that you are fully satisfied with your plants and services. If
                        you are not happy, we work with you to find the right solution.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials py-5">
        <div class="container">
            <h2 class="text-center mb-5 text-white">What Our Clients Say</h2>
            <div class="swiper-container2">
                <div class="swiper-wrapper">
                    <!-- Testimonial 1 -->
                    <div class="swiper-slide">
                        <div class="testimonial-item text-center">
                            <img src="./images/handsome-man-making-deal.jpg" alt="Client 1"
                                class="img-fluid rounded-circle mb-3 bg-cover">
                            <p class="text-dark">"Plantopia transformed my office space. Their plants are always
                                thriving and I love the greenery!"</p>
                            <strong class="text-dark">- John Doe</strong>
                        </div>
                    </div>
                    <!-- Testimonial 2 -->
                    <div class="swiper-slide">
                        <div class="testimonial-item text-center">
                            <img src="./images/women.jpg" alt="Client 2" class="img-fluid rounded-circle mb-3">
                            <p class="text-dark">"I couldn't be happier with the plant selection! The team at Plantopia
                                is amazing!"</p>
                            <strong class="text-dark">- Sarah Smith</strong>
                        </div>
                    </div>
                    <!-- Testimonial 3 -->
                    <div class="swiper-slide">
                        <div class="testimonial-item text-center">
                            <img src="./images/man.jpg" alt="Client 3" class="img-fluid rounded-circle mb-3">
                            <p class="text-dark">"Great service and knowledgeable staff. I highly recommend Plantopia
                                for all your plant needs!"</p>
                            <strong class="text-dark">- Mark Taylor</strong>
                        </div>
                    </div>
                    <!-- Testimonial 4 -->
                    <div class="swiper-slide">
                        <div class="testimonial-item text-center">
                            <img src="./images/women2.jpg" alt="Client 4" class="img-fluid rounded-circle mb-3">
                            <p class="text-dark">"Great service and knowledgeable staff. I highly recommend Plantopia
                                for all your plant needs!"</p>
                            <strong class="text-dark">- Emily Johnson</strong> <!-- الاسم الجديد -->
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <section class="our-services py-5">
        <div class="container">
            <h2 class="text-center mb-5">Our Services</h2>
            <div class="row">
                <!-- Service 1 -->
                <div class="col-md-4 service-item-wrapper">
                    <div class="service-item service-1 text-center p-4">
                        <img src="./images/plant1.png" alt="Plant Installation" class="service-img mb-3">
                        <h4 class="service-title mb-3">Plant Installation</h4>
                        <p class="service-description">We provide professional plant installation for homes and
                            offices, ensuring the right plants are placed in the perfect spots for aesthetic and health
                            benefits.</p>
                    </div>
                </div>

                <!-- Service 2 -->
                <div class="col-md-4 service-item-wrapper">
                    <div class="service-item service-2 text-center p-4">
                        <img src="./images/plant2.png" alt="Plant Care" class="service-img mb-3">
                        <h4 class="service-title mb-3">Plant Care</h4>
                        <p class="service-description">Our expert team offers plant care services, from watering to
                            trimming, ensuring your plants stay healthy and vibrant all year round.</p>
                    </div>
                </div>

                <!-- Service 3 -->
                <div class="col-md-4 service-item-wrapper">
                    <div class="service-item service-3 text-center p-4">
                        <img src="./images/plant3.png" alt="Indoor Plant Design" class="service-img mb-3">
                        <h4 class="service-title mb-3">Indoor Plant Design</h4>
                        <p class="service-description">We help design beautiful and green indoor spaces by choosing the
                            right plants for different rooms and creating calming and productive environments.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="faq py-5 bg-green">
        <div class="container">
            <h2 class="text-center mb-5 wow fadeInUp">Frequently Asked Questions</h2>
            <div class="accordion" id="faqAccordion">
                <!-- FAQ Item 1 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faqHeadingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faqCollapseOne" aria-expanded="true" aria-controls="faqCollapseOne">
                            How do I care for my plants?
                        </button>
                    </h2>
                    <div id="faqCollapseOne" class="accordion-collapse collapse show" aria-labelledby="faqHeadingOne"
                        data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            We provide tips on plant care based on the type of plant and its environment.
                        </div>
                    </div>
                </div>
                <!-- FAQ Item 2 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faqHeadingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faqCollapseTwo" aria-expanded="false" aria-controls="faqCollapseTwo">
                            Do you offer plant delivery?
                        </button>
                    </h2>
                    <div id="faqCollapseTwo" class="accordion-collapse collapse" aria-labelledby="faqHeadingTwo"
                        data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Yes, we offer plant delivery to your location within our service area.
                        </div>
                    </div>
                </div>
                <!-- FAQ Item 3 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faqHeadingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faqCollapseThree" aria-expanded="false" aria-controls="faqCollapseThree">
                            Can I return plants if they are not suited for my space?
                        </button>
                    </h2>
                    <div id="faqCollapseThree" class="accordion-collapse collapse" aria-labelledby="faqHeadingThree"
                        data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Yes, we offer a satisfaction guarantee and will work with you to find the perfect plants.
                        </div>
                    </div>
                </div>
                <!-- FAQ Item 4 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faqHeadingFour">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faqCollapseFour" aria-expanded="false" aria-controls="faqCollapseFour">
                            Do you offer indoor plants?
                        </button>
                    </h2>
                    <div id="faqCollapseFour" class="accordion-collapse collapse" aria-labelledby="faqHeadingFour"
                        data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Yes, we offer a wide range of indoor plants that are easy to care for and suitable for
                            various indoor spaces.
                        </div>
                    </div>
                </div>
                <!-- FAQ Item 5 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faqHeadingFive">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faqCollapseFive" aria-expanded="false" aria-controls="faqCollapseFive">
                            What is the best time to buy plants?
                        </button>
                    </h2>
                    <div id="faqCollapseFive" class="accordion-collapse collapse" aria-labelledby="faqHeadingFive"
                        data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            The best time to buy plants is during the spring and summer seasons, as they are in their
                            growing phase.
                        </div>
                    </div>
                </div>
                <!-- FAQ Item 6 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faqHeadingSix">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faqCollapseSix" aria-expanded="false" aria-controls="faqCollapseSix">
                            Do you offer plant workshops or classes?
                        </button>
                    </h2>
                    <div id="faqCollapseSix" class="accordion-collapse collapse" aria-labelledby="faqHeadingSix"
                        data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Yes, we host workshops and classes on plant care and indoor plant design. Check our website
                            for upcoming events.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="contact py-5" id="contact">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <h2 class="text-center mb-5 wow fadeInUp">Contact Us</h2>
            <div class="row">
                <!-- Form Section (Left side) -->
                <div class="col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                    <form action="/contact" method="POST" class="wow fadeInUp" data-wow-delay="0.2s">
                        @csrf <!-- هذا هو csrf token -->
                        <div class="row">
                            <div class="col-md-6">
                                <label for="name">Name</label>
                                <input type="text" name="name" class="form-control" id="name" placeholder="Your Name"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label for="email">Email</label>
                                <input type="email" name="email" class="form-control" id="email"
                                    placeholder="Your Email" required>
                            </div>
                            <div class="col-md-12">
                                <label for="message">Message</label>
                                <textarea name="message" class="form-control" id="message" rows="4"
                                    placeholder="Your Message" required></textarea>
                            </div>
                            <div class="col-md-12 text-center mt-3">
                                <button type="submit" class="btn btn-success">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Map Section (Right side) -->
                <div class="col-md-6 wow fadeInUp" data-wow-delay="0.4s">
                    <!-- Google Maps Iframe -->
                    <div class="map-container">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3023.889107883872!2d-74.0060!3d40.7128!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDDCsDMzJzAwOjA4OmMwMDAwMDAwMDAw!5e0!3m2!1sen!2sus!4v1631159896091!5m2!1sen!2sus"
                            width="100%" height="1000" style="border:0; border-radius: 10px;" allowfullscreen=""
                            loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <footer class="footer bg-dark text-light py-5">
        <div class="container">
            <div class="row">
                <!-- Company Information -->
                <div class="col-md-4">
                    <h5 class="mb-4">About Us</h5>
                    <p>
                        Plantopia brings life to your spaces with a wide variety of plants, expertly curated for every
                        home and office.
                    </p>
                    <p>
                        <strong>Phone:</strong> +20 100 383 1471 <br>
                        <strong>Email:</strong> Plantopi@mail.com
                    </p>
                </div>

                <!-- Quick Links -->
                <div class="col-md-2">
                    <h5 class="mb-4">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light">Home</a></li>
                        <li><a href="#" class="text-light">Shop</a></li>
                        <li><a href="#" class="text-light">About</a></li>
                        <li><a href="#" class="text-light">FAQ</a></li>
                        <li><a href="#" class="text-light">Contact</a></li>
                    </ul>
                </div>

                <!-- Social Media -->
                <div class="col-md-3">
                    <h5 class="mb-4">Follow Us</h5>
                    <ul class="list-inline">
                        <li class="list-inline-item">
                            <a href="#" class="text-light"><i class="fab fa-facebook-f"></i></a>
                        </li>
                        <li class="list-inline-item">
                            <a href="#" class="text-light"><i class="fab fa-twitter"></i></a>
                        </li>
                        <li class="list-inline-item">
                            <a href="#" class="text-light"><i class="fab fa-instagram"></i></a>
                        </li>
                        <li class="list-inline-item">
                            <a href="#" class="text-light"><i class="fab fa-linkedin"></i></a>
                        </li>
                    </ul>
                </div>

                <!-- Newsletter Subscription -->
                <div class="col-md-3">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    <h5 class="mb-4">Newsletter</h5>
                    <form action="{{ route('subscribe') }}" method="POST" class="d-flex">
                        @csrf
                        <input type="email" name="email" class="form-control me-2" placeholder="Your Email" required>
                        <button type="submit" class="btn btn-success">Subscribe</button>
                    </form>
                    <p class="small mt-3">Stay updated with our latest news and offers.</p>
                </div>


            </div>

            <hr class="bg-secondary">

            <!-- Copyright -->
            <div class="row mt-4">
                <div class="col text-center">
                    <p class="mb-0">
                        © 2025 Plantopia. All Rights Reserved. | <a href="/privacy-policy" class="text-light">Privacy
                            Policy</a>

                    </p>
                </div>
            </div>
        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&callback=initMap" async defer>
    </script>


    <script>
        const swiper = new Swiper('.swiper-container', {
            loop: true,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            autoplay: {
                disableOnInteraction: false,
            },
        });

        new WOW().init();

        const testimonialSwiper = new Swiper('.swiper-container2', {
            loop: true,
            autoplay: {
                delay: 0,
                disableOnInteraction: false,
            },
            speed: 10000,
            slidesPerView: 'auto',
            spaceBetween: 30,
            freeMode: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        });
    </script>
</body>

</html>