<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <!-- Bootstrap CSS -->
    <link rel="icon" href="./images/leaf.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('images/background.jpg');
            background-size: cover;
            background-position: center;
            font-family: 'Arial', sans-serif;
            overflow-x: hidden;
        }
        .card {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 10px;
        }
        .btn-primary {
            background-color: #28a745;
            border: none;
        }
        .btn-primary:hover {
            background-color: #218838;
        }
        .form-check-label, .form-label, .text-center p {
            color: #333;
        }
        .top-right-image {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 150px;
            z-index: -1;
        }
        .bottom-left-image {
            position: absolute;
            bottom: 20px;
            left: 20px;
            width: 150px;
            z-index: -1;
        }
        @media (min-width: 768px) {
            .top-right-image {
                width: 200px;
            }
            .bottom-left-image {
                width: 200px;
            }
        }
        @media (min-width: 1200px) {
            .top-right-image {
                width: 300px;
            }
            .bottom-left-image {
                width: 300px;
            }
        }
    </style>
</head>
<body>
    <img src="images/leavies1.png" alt="Leaves Top Right" class="top-right-image">
    <img src="images/leavies2.png" alt="Leaves Bottom Left" class="bottom-left-image">

    <div class="container">
        <div class="d-flex justify-content-center align-items-center vh-100">
            <div class="card shadow-lg p-4 w-100" style="max-width: 400px;">
                <img src="images/Bug fixing-bro.svg" alt="Bug Fixing" class="img-fluid mb-4 mx-auto d-block">
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input">
                        <label for="remember" class="form-check-label">Remember me</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
                <div class="text-center mt-3">
                    <a href="{{ route('password.request') }}" class="text-decoration-none">Forgot Password?</a>
                </div>
                <hr class="my-4">
                <div class="text-center">
                    <p class="mb-0">Don't have an account? <a href="{{ route('register') }}" class="text-decoration-none">Register</a></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
