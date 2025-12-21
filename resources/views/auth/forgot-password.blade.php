<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Smart Agriculture - Forgot Password</title>
    <link rel="icon" href="{{ asset('images/leaf.png') }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('images/background.jpg');
            background-size: cover;
            background-position: center;
            font-family: 'Arial', sans-serif;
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
        .form-label, .text-center p {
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
            <div class="card shadow-lg p-4" style="width: 100%; max-width: 500px;">
                <h3 class="text-center mb-4">Forgot Password</h3>
                <p class="text-center mb-3">
                    Forgot your password? No problem. Just enter your email address, and we will send you a password reset link.
                </p>
                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <!-- Email Address -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required autofocus>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary w-100">Send Password Reset Link</button>
                </form>
                <hr class="my-4">
                <div class="text-center">
                    <p class="mb-0"><a href="{{ route('login') }}" class="text-decoration-none">Back to Login</a></p>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
