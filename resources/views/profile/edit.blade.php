<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Plantopia</title>
    <link rel="icon" href="{{ asset('images/leaf.png') }}">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* General Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f1f8f0;
            /* Light greenish background */
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px;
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

        /* Flexbox for aligning Home and Dropdown in the Navbar */
        .navbar-nav {
            flex-grow: 1;
            display: flex;
            justify-content: space-between;
            width: 100%;
        }

        .card {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            border: 2px solid #e0f7fa;
            /* Soft plant-like border */
        }

        .card-header {
            font-size: 1.75rem;
            font-weight: bold;
            color: #2e7d32;
            /* Deep green for titles */
            margin-bottom: 20px;
            font-family: 'Trebuchet MS', sans-serif;
        }

        .card-content {
            margin-bottom: 20px;
        }

        .card-content input {
            padding: 12px;
            font-size: 1rem;
            width: 100%;
            border: 1px solid #81c784;
            /* Light green border */
            border-radius: 6px;
            margin-top: 8px;
        }

        .card-content label {
            font-size: 1rem;
            color: #388e3c;
            /* Green color for labels */
            margin-bottom: 6px;
            font-weight: bold;
        }

        .button {
            padding: 14px 28px;
            background-color: #66bb6a;
            /* Fresh green */
            color: white;
            font-size: 1rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .button:hover {
            background-color: #4caf50;
            /* Darker green when hovered */
        }

        .delete-button {
            background-color: #e53935;
            /* Red button for deletion */
        }

        .delete-button:hover {
            background-color: #c62828;
        }

        /* Modal Styles */
        #confirm-user-deletion {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: #ffffff;
            border-radius: 12px;
            width: 400px;
            padding: 20px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        }

        .modal-header {
            font-size: 1.25rem;
            font-weight: bold;
            color: #388e3c;
            margin-bottom: 15px;
        }

        .modal-button {
            padding: 12px 22px;
            background-color: #d32f2f;
            color: white;
            font-size: 1rem;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            margin-top: 20px;
            width: 100%;
        }

        .modal-button:hover {
            background-color: #c62828;
        }

        .cancel-button {
            background-color: #999;
        }

        .cancel-button:hover {
            background-color: #7d7d7d;
        }
    </style>
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container-fluid ">
                <img src="./images/Vector.png" width="250">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav d-flex w-100 align-items-center">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('garden') }}">Home</a>
                        </li>
                        <li class="nav-item ms-auto">
                            <div class="dropdown">
                                <a href="#"
                                    class="dropdown-toggle d-flex align-items-center text-white text-decoration-none"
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
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <div class="container">
        <!-- Profile Section -->
        <div class="card">
            <div class="card-header">
                <h2>Profile</h2>
            </div>
            <div class="card-content">
                <section>
                    <header>
                        <h2>Profile Information</h2>
                        <p>Update your account's profile information and email address.</p>
                    </header>

                    <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="name">Name</label>
                            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}"
                                required />
                        </div>

                        <div>
                            <label for="email">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                                required />
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit" class="button">Save</button>
                        </div>
                    </form>
                </section>
            </div>
        </div>

        <!-- Update Password Section -->
        <div class="card">
            <div class="card-header">
                <h2>Update Password</h2>
            </div>
            <div class="card-content">
                <section>
                    <header>
                        <h2>Update Password</h2>
                        <p>Ensure your account is using a long, random password to stay secure.</p>
                    </header>

                    <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="update_password_current_password">Current Password</label>
                            <input id="update_password_current_password" name="current_password" type="password"
                                required />
                        </div>

                        <div>
                            <label for="update_password_password">New Password</label>
                            <input id="update_password_password" name="password" type="password" required />
                        </div>

                        <div>
                            <label for="update_password_password_confirmation">Confirm Password</label>
                            <input id="update_password_password_confirmation" name="password_confirmation"
                                type="password" required />
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit" class="button">Save</button>
                        </div>
                    </form>
                </section>
            </div>
        </div>

        <!-- Delete User Section -->
        <div class="card">
            <div class="card-header">
                <h2>Delete Account</h2>
            </div>
            <div class="card-content">
                <section>
                    <header>
                        <h2>Delete Account</h2>
                        <p>Once your account is deleted, all of its resources and data will be permanently deleted.</p>
                    </header>

                    <button class="button delete-button" onclick="openDeleteModal()">Delete Account</button>

                    <!-- Modal -->
                    <div id="confirm-user-deletion"
                        class="fixed inset-0 z-50 hidden bg-gray-500 bg-opacity-75 flex items-center justify-center">
                        <div class="modal-content">
                            <h2>Are you sure you want to delete your account?</h2>
                            <p>Once your account is deleted, all of its resources and data will be permanently deleted.
                            </p>

                            <input id="password" name="password" type="password" placeholder="Password" required />

                            <div class="flex justify-end gap-3">
                                <button type="button" class="button cancel-button"
                                    onclick="closeDeleteModal()">Cancel</button>
                                <button type="submit" class="button delete-button">Delete Account</button>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <script>
        // Script for Modal Functionality
        function openDeleteModal() {
            document.getElementById('confirm-user-deletion').style.display = 'flex';
        }

        function closeDeleteModal() {
            document.getElementById('confirm-user-deletion').style.display = 'none';
        }
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
