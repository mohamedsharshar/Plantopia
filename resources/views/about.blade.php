<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="icon" href="./images/leaf.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <style>
        /* General Reset and Body Styling */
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

        /* About Section */
        .about-company {
            background-color: #f8f9fa;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .about-company h3 {
            color: #28a745;
            font-size: 2rem;
            margin-bottom: 15px;
        }

        .about-company p {
            font-size: 1.2rem;
            color: #555;
            line-height: 1.8;
        }

        /* Team Section */
        .team-section {
            background-color: #5cb85c;
            padding: 50px 0;
            border-radius: 10px;
            margin-top: 50px;
        }

        .team-member {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
            padding: 15px;
            background-color: #e9f7e7;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .team-member:hover {
            transform: translateY(-8px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        .team-member img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 20px;
        }

        .team-member h5 {
            font-size: 1.5rem;
            color: #28a745;
        }

        .team-member p {
            font-size: 1rem;
            color: #555;
        }

        .btn-cv {
            background-color: #28a745;
            color: #fff;
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn-cv:hover {
            background-color: #218838;
        }

        /* Reverse Layout for Team Members */
        .team-member.reverse {
            flex-direction: row-reverse;
        }

        /* AI Info */
        .ai-info {
            margin-top: 20px;
            font-style: italic;
            color: #555;
            background-color: #d4ffd4;
            padding: 20px;
            border-radius: 5px;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .ai-info p {
            max-width: 400px;
            margin: 0 auto;
            line-height: 1.5;
        }

        /* Hover Effect for AI Info */
        .ai-info:hover {
            background-color: #28a745;
            color: #fff;
        }

       /* Responsive Design for Team Section */
@media (max-width: 768px) {
    .team-member {
        flex-direction: column;
        align-items: center;
        padding: 20px;
    }

    .team-member img {
        width: 120px;
        height: 120px;
        margin-right: 0;
        margin-bottom: 15px;
    }

    .team-member h5 {
        font-size: 1.2rem;
        text-align: center; /* Add text-center to center the name */
    }

    .team-member p {
        font-size: 1rem;
        text-align: center; /* Center the description */
    }

    .ai-info {
        margin-top: 15px;
        padding: 15px;
    }
}

@media (max-width: 576px) {
    .team-member{
        flex-direction: column;
    }
    .team-member img {
        width: 100px;
        height: 100px;
    }

    .team-member h5 {
        font-size: 1rem;
    }

    .team-member p {
        font-size: 0.9rem;
    }

    .ai-info {
        padding: 10px;
        font-size: 0.9rem;
    }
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
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('/live-data') }}">Live Data</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
                    </ul>
                    <!-- User Menu -->
                    @auth
                        <div class="dropdown ms-3">
                            <a href="#"
                                class="dropdown-toggle d-flex align-items-center text-white text-decoration-none"
                                id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-2"></i>
                                <span>{{ Auth::user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser">
                                @if(Auth::user()->hasRole('admin'))
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin Panel</a></li>
                                @else
                                    <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                                @endif
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <div class="ms-3">
                            <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Login</a>
                            <a href="{{ route('register') }}" class="btn btn-light">Register</a>
                        </div>
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    <!-- About Section -->
    <section class="about py-5">
        <div class="container">
            <h2 class="text-center mb-5">About Us</h2>

            <!-- Our Story -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <img src="./images/about_background.jpg" alt="" class="img-fluid rounded">
                </div>
                <div class="col-md-6">
                    <div class="about-company">
                        <h3>Our Company</h3>
                        <p>Founded in 2024, our company has grown rapidly, building a strong reputation for quality and
                            customer satisfaction. We are focused on providing exceptional value and a personalized
                            experience for every client.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <h2 class="text-center text-white mb-5">Our Team</h2>
            <!-- Team Members -->
            <div class="row">
                <!-- Team Member 1 -->
                <div class="team-member">
                    <div class="inf d-flex align-items-center">
                        <img src="./images/sharshar.jpg" alt="Mohamed SharShar" class="team-img">
                        <div>
                            <h5>Mohamed SharShar</h5>
                            <p>Full Stack Web Developer</p>
                            <a href="./Mohamed SharShar.pdf" class="btn-cv" target="_blank">Download CV</a>
                        </div>
                    </div>
                    <!-- AI Info Section -->
                    <div class="ai-info">
                        <p>I am a full stack developer with experience in Laravel, PHP, and React.js. Passionate about
                            building scalable and performant web applications.</p>
                    </div>
                </div>

                <!-- Team Member 2 -->
                <div class="team-member ">

                    <!-- AI Info Section -->
                    <div class="ai-info">
                        <p>I am a frontend developer with a strong focus on React.js, creating intuitive and responsive
                            user interfaces that enhance the user experience.</p>
                    </div>
                    <div class="inf d-flex align-items-center ">
                        <div>
                            <h5>Ahmed Elshrif</h5>
                            <p>Frontend Developer</p>
                            <a href="path/to/cv-member-1.pdf" class="btn-cv" target="_blank">Download CV</a>
                        </div>
                        <img src="./images/elshrif.jpg" alt="Ahmed Elshrif" class="team-img">
                    </div>
                </div>

                <!-- Team Member 3 -->
                <div class="team-member">
                    <div class="inf d-flex align-items-center reverse">
                        <img src="./images/Al rashidy.png" alt="Shahd Al Rashidy" class="team-img">
                        <div>
                            <h5>Shahd Al Rashidy</h5>
                            <p>UI/UX Designer</p>
                            <a href="path/to/cv-member-2.pdf" class="btn-cv" target="_blank">Download CV</a>
                        </div>
                    </div>
                    <!-- AI Info Section -->
                    <div class="ai-info">
                        <p>I am a UI/UX designer with expertise in Figma. I specialize in creating user-centric designs
                            that are both functional and aesthetically pleasing.</p>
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
                        <input type="email" name="email" class="form-control me-2" placeholder="Your Email"
                            required>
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
                        © 2024 Plantopia. All Rights Reserved. | <a href="/privacy-policy" class="text-light">Privacy
                            Policy</a>

                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
