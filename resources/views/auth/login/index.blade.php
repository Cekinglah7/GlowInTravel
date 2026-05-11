<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GrowinTravel</title>

    <link rel="shortcut icon" type="image/x-icon" href="assets/images/growintravel.png">
    <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="css/style.css" rel="stylesheet" type="text/css">
    <link href="css/plugin.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css">
    <link rel="stylesheet" href="travelin/fonts/line-icons.css" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@200;300;400;600;700&display=swap"
        rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            font-family: "Poppins", sans-serif;
            overflow-x: hidden;
            min-height: 100vh;
        }

        .page-container {
            display: flex;
            min-height: 100vh;
            position: relative;
        }

        .background-left,
        .background-right {
            transition: transform 0.6s ease-in-out;
            width: 50%;
            position: absolute;
            height: 100%;
        }

        .background-left {
            left: 0;
            background-color: rgba(255, 245, 225, 1);
            /* Using rgba for transparency */
        }

        .background-right {
            right: 0;
            background-color: rgba(230, 85, 37, 1);
            /* Using rgba for transparency */
        }

        /* Make sure the island image has the correct z-index */
        .split-background img {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -2;
            /* One layer below the colored backgrounds */
        }

        .content-wrapper {
            width: 100%;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 1;
            perspective: 1000px;
        }

        .container-wrapper {
            position: relative;
            width: 630px;
            height: 730px;
            margin: auto;
        }

        .login-container,
        .register-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border-radius: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            background: white;
            padding: 30px;
            backface-visibility: hidden;
            transition: transform 0.6s ease-in-out;
        }

        .login-container {
            display: flex;
            flex-direction: column;
            justify-content: center;
            transform: rotateY(0deg);
        }

        .register-container {
            transform: rotateY(180deg);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }

        .container-wrapper.show-register .login-container {
            transform: rotateY(-180deg);
        }

        .container-wrapper.show-register .register-container {
            transform: rotateY(0deg);
        }

        .brand {
            position: absolute;
            top: 20px;
            left: 30px;
            z-index: 10;
            transition: transform 0.6s ease-in-out;
        }

        /* Move logo to right side in register mode */
        .page-container.show-register .brand {
            transform: translateX(calc(100vw - 370px));
        }

        .logo {
            width: 300px;
            height: 60px;
            object-fit: contain;
        }

        .welcome-text {
            margin-bottom: 20px;
            text-align: center;
        }

        h5 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 26px;
            font-weight: 700;
            color: #2A2A2A;
            margin: 0;
        }

        .desc-text {
            color: #666;
            font-size: 16px;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 10px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #3b3b3b;
            font-weight: 500;
            font-size: 16px;
        }

        input,
        textarea {
            width: 100%;
            border: 1px solid #999;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
            background: #F1F4F9 !important;
            color: #2A2A2A;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        input::placeholder,
        textarea::placeholder {
            font-weight: 400;
            color: #999;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #E65525;
            background: white;
        }

        .forgot-password {
            text-align: right;
        }

        .forgot-password a {
            text-decoration: none;
            font-size: 14px;
        }

        .auth-button {
            width: 100%;
            padding: 14px;
            background: #E15923;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: background-color 0.2s;
        }

        .auth-button:hover {
            background-color: #d94d1f;
        }

        .switch-form-text {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #17233e;
        }

        .switch-form-link {
            color: #E65525;
            text-decoration: none;
            cursor: pointer;
            font-weight: 600;
        }

        .switch-form-link:hover {
            text-decoration: underline;
        }

        .travel-illustration-1,
        .travel-illustration-2 {
            position: absolute;
            width: 400px;
            height: auto;
            z-index: 0;
        }

        .travel-illustration-1 {
            top: 50px;
            left: 50px;
        }

        .travel-illustration-2 {
            bottom: 50px;
            right: 50px;
        }

        .login-container,
        .register-container {
            overflow-y: auto;
        }

        .register-form {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
        }

        .register-form .form-group {
            flex: 1 1 calc(50% - 20px);
            padding: 0 10px;
        }

        .register-form .form-group.full-width {
            flex: 1 1 100%;
            padding: 0;
        }

        .password-requirements {
            list-style: none;
            padding: 0;
            font-size: 10px;
        }

        .password-requirements li {
            font-size: 14px;
            margin: 5px 0;
            color: red;
        }

        .password-requirements li.valid {
            color: green;
        }

        .google-button {
            width: 100%;
            padding: 14px;
            background: #F7C69B;
            color: #E15923;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            transition: background-color 0.2s;
        }

        .google-button:hover {
            background-color: #da9a63;
        }

        .google-icon {
            width: 20px;
            height: 20px;
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
            width: 100%;
        }

        .divider-line {
            flex-grow: 1;
            height: 1px;
            background-color: #E0E0E0;
        }

        .divider-text {
            padding: 0 15px;
            color: #666;
            font-size: 14px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 0.75rem;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
        }

        .register-container .welcome-text,
        .register-container .desc-text,
        .register-container .password-requirements,
        .register-container .auth-button,
        .register-container .divider,
        .register-container .google-button,
        .register-container .switch-form-text {
            width: 100%;
        }
    </style>
</head>

<body>
    <div id="preloader">
        <div id="status"></div>
    </div>

    <div class="page-container">
        <div class="split-background">
            <div class="background-left"></div>
            <div class="background-right"></div>
            <img src="{{ asset('assets/images/island.png') }}" alt="Island Background"
                style="position: absolute; width: 100%; height: 100%; object-fit: cover; z-index: 1;">
        </div>

        <div class="brand">
            <img src="assets/images/growintravel-logoblue.png" alt="GrowinTravel Logo" class="logo">
        </div>

        <div class="content-wrapper">
            {{-- <img src="assets/images/3d-travel-2.png" alt="Travel Illustration" class="travel-illustration-1"> --}}

            <div class="container-wrapper">
                <div class="login-container">
                    <div class="welcome-text">
                        <h5 class="theme1">Login GrowinTravel</h5>
                        <br>
                        <p class="desc-text theme1">
                            Welcome to GrowinTravel
                        </p>
                    </div>

                    <form id="login-form">
                        <div class="form-group">
                            <label>Enter your email</label>
                            <input type="text" name="email" placeholder="Email address" required>
                        </div>

                        <div class="form-group" style="position: relative;">
                            <label>Enter your password</label>
                            <div class="password-input" style="position: relative;">
                                <input type="password" name="password" placeholder="Password" required
                                    id="login-password" style="padding-right: 2.5rem;">
                                <i class="fa fa-eye toggle-password" data-target="login-password"
                                    aria-hidden="true"></i>
                            </div>
                        </div>



                        <div
                            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                            <div class="remember-me" style="display: flex; align-items: center;">
                                <input type="checkbox" id="remember-me" name="remember-me"
                                    style="width: auto; margin-right: 5px;">
                                <label for="remember-me"
                                    style="display: inline; margin: 0; font-size: 16px; font-weight: normal;">Remember
                                    Me</label>
                            </div>
                            <div class="forgot-password">
                                <a href="{{ url('/forgot-password') }}"
                                    style="text-decoration: none; font-size: 16px; color: #E15923;">Forgot Password?</a>
                            </div>
                        </div>

                        <button type="submit" class="auth-button">Log in</button>
                    </form>

                    <div class="divider">
                        <div class="divider-line"></div>
                        <div class="divider-text">or</div>
                        <div class="divider-line"></div>
                    </div>

                    <button type="button" class="google-button">
                        <img src="https://cdn.cdnlogo.com/logos/g/35/google-icon.svg" alt="Google Logo"
                            class="google-icon">
                        Continue with Google
                    </button>

                    <div class="switch-form-text" style="color: #003DA6">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <g fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="1">
                                <circle cx="12" cy="12" r="9" stroke-linecap="round" stroke-width="1.5" />
                                <path stroke-width="2.25" d="M12 8h.01v.01H12z" />
                                <path stroke-linecap="round" stroke-width="1.5" d="M12 12v4" />
                            </g>
                        </svg>
                        Profile info may be needed before ordering
                    </div>
                    <div class="switch-form-text">
                        Don't have an account? <a class="switch-form-link" onclick="toggleForm()">Register</a>
                    </div>
                </div>

                <div class="register-container">
                    <div class="welcome-text">
                        <h5 class="theme1">Create an Account</h5>
                    </div>
                    <p class="desc-text theme1">Join GrowinTravel and start planning your next adventure. Fill in the
                        details below to create your account.</p>

                    <form method="POST" action="#" class="register-form">
                        @csrf
                        <div class="form-group">
                            <label>Full Name <span style="color: red">*</span></label>
                            <input type="text" name="name" placeholder="Enter your full name" required>
                        </div>

                        <div class="form-group">
                            <label>Email Address <span style="color: red">*</span></label>
                            <input type="email" name="email" placeholder="Enter your email address" required>
                        </div>

                        <!-- FIELD PASSWORD -->
                        <div class="form-group" style="position: relative;">
                            <label>Password <span style="color: red">*</span></label>
                            <div class="password-input" style="position: relative;">
                                <input type="password" id="password" name="password"
                                    placeholder="Create a password" required style="padding-right: 2.5rem;">
                                <i class="fa fa-eye toggle-password" data-target="password" aria-hidden="true"></i>
                            </div>
                        </div>

                        <!-- FIELD CONFIRM PASSWORD -->
                        <div class="form-group" style="position: relative;">
                            <label>Confirm Password <span style="color: red">*</span></label>
                            <div class="password-input" style="position: relative;">
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    placeholder="Confirm your password" required style="padding-right: 2.5rem;">
                                <i class="fa fa-eye toggle-password" data-target="password_confirmation"
                                    aria-hidden="true"></i>
                            </div>
                        </div>

                        <div>
                            <ol class="password-requirements">
                                <li id="length">❌ Minimum 8 characters</li>
                                <li id="lowercase">❌ At least one lowercase character</li>
                                <li id="uppercase">❌ At least one uppercase character</li>
                                <li id="number">❌ At least one number</li>
                                <li id="symbol">❌ At least one symbol</li>
                            </ol>
                        </div>

                        <button type="submit" class="auth-button">Register</button>

                        <div class="divider">
                            <div class="divider-line"></div>
                            <div class="divider-text">or</div>
                            <div class="divider-line"></div>
                        </div>
                        <button type="button" class="google-button">
                            <img src="https://cdn.cdnlogo.com/logos/g/35/google-icon.svg" alt="Google Logo"
                                class="google-icon">
                            Continue with Google
                        </button>
                    </form>

                    <div class="switch-form-text">
                        Already have an account? <a class="switch-form-link" onclick="toggleForm()">Login</a>
                    </div>
                </div>
            </div>

            {{-- <img src="assets/images/3d-travel-1.png" alt="Travel Illustration" class="travel-illustration-2"> --}}
        </div>
    </div>

    <script>
        document.getElementById("password").addEventListener("input", function() {
            const password = this.value;

            function updateRequirement(id, condition) {
                const element = document.getElementById(id);
                if (condition) {
                    element.innerHTML = "✅ " + element.innerHTML.substring(2);
                    element.classList.add("valid");
                } else {
                    element.innerHTML = "❌ " + element.innerHTML.substring(2);
                    element.classList.remove("valid");
                }
            }

            updateRequirement("length", password.length >= 8);
            updateRequirement("lowercase", /[a-z]/.test(password));
            updateRequirement("uppercase", /[A-Z]/.test(password));
            updateRequirement("number", /[0-9]/.test(password));
            updateRequirement("symbol", /[\W_]/.test(password));
        });
    </script>
    <script src="travelin/js/jquery-3.5.1.min.js"></script>
    <script src="travelin/js/bootstrap.min.js"></script>
    <script src="travelin/js/plugin.js"></script>
    <script src="travelin/js/main.js"></script>
    <script src="travelin/js/custom-nav.js"></script>
    <script src="travelin/js/custom-swiper.js"></script>
    <script src="travelin/js/custom-swiper1.js"></script>
    <script src="travelin/js/custom-swiper2.js"></script>
    <script src="travelin/js/custom-swiper3.js"></script>
    <script src="travelin/js/custom-date.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script>
        function toggleForm() {
            const pageContainer = document.querySelector('.page-container');
            const containerWrapper = document.querySelector('.container-wrapper');
            const backgroundLeft = document.querySelector('.background-left');
            const backgroundRight = document.querySelector('.background-right');

            pageContainer.classList.toggle('show-register');
            containerWrapper.classList.toggle('show-register');

            if (pageContainer.classList.contains('show-register')) {
                backgroundLeft.style.transform = 'translateX(100%)';
                backgroundRight.style.transform = 'translateX(-100%)';
            } else {
                backgroundLeft.style.transform = 'translateX(0)';
                backgroundRight.style.transform = 'translateX(0)';
            }
        }
    </script>
    <script>
        window.backendUrl = "{{ config('app.backendUrl') }}";
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.toggle-password').forEach(function(icon) {
                icon.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const input = document.getElementById(targetId);
                    const isPwd = input.getAttribute('type') === 'password';
                    input.setAttribute('type', isPwd ? 'text' : 'password');
                    this.classList.toggle('fa-eye');
                    this.classList.toggle('fa-eye-slash');
                });
            });
        });
    </script>


    <!-- Script untuk menangani fetching API login (manual & google) dan register -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loginForm = document.getElementById('login-form');
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const email = loginForm.querySelector('input[name="email"]').value;
                const password = loginForm.querySelector('input[name="password"]').value;
                const token = localStorage.getItem('token');
                console.log('Email:', email, 'Password:', password);
                fetch(`${window.backendUrl}/api/login`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${token}`
                        },
                        body: JSON.stringify({
                            email: email,
                            password: password
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log(data);
                        if (data.token) {
                            sessionStorage.setItem('token', data.token);
                        }
                        if (data.user.user_id) {
                            sessionStorage.setItem('user_id', data.user.user_id);
                        }
                        if (data.user.photo_profile) {
                            sessionStorage.setItem('photo_profile', data.user.photo_profile);
                        }
                        if (data.user.name) {
                            sessionStorage.setItem('name', data.user.name);
                        }
                        if (data.user.email) {
                            sessionStorage.setItem('email', data.user.email);
                        }
                        if (data.user.role) {
                            sessionStorage.setItem('role', data.user.role);
                        }
                        if (data.user.email_verified_at) {
                            sessionStorage.setItem('isVerified', data.user.email_verified_at);
                        }
                        let redirectUrl = data.redirectUrl;
                        if (!redirectUrl && data.user && data.user.role) {
                            const role = data.user.role.toLowerCase();
                            if (role === 'admin') {
                                redirectUrl = '/admin/dashboard';
                            } else if (role === 'owner') {
                                redirectUrl = '/owner/dashboard';
                            } else if (role === 'user') {
                                redirectUrl = '/';
                            } else {
                                redirectUrl = '/login';
                            }
                        }
                        if (redirectUrl || (data.message && data.message.toLowerCase().includes(
                                "logged in successfully"))) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Login Successful',
                                text: data.message || 'You will be redirected shortly',
                                showConfirmButton: true
                            }).then(() => {
                                window.location.href = redirectUrl;
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Login Failed',
                                text: data.message ||
                                    'Please check your credentials and try again'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Email or Password is wrong.'
                        });
                    });
            });

            // Event listener untuk tombol Google (ada di kedua container)
            document.querySelectorAll('.google-button').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    window.location.href = `${window.backendUrl}/login/google`;
                });
            });

            // Event listener untuk form register
            const registerForm = document.querySelector('.register-form');
            if (registerForm) {
                registerForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const formData = new FormData(registerForm);
                    const object = {};
                    formData.forEach((value, key) => {
                        object[key] = value;
                    });
                    fetch(`${window.backendUrl}/api/register`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(object)
                        })
                        .then(response => response.json())
                        .then(data => {
                            console.log('Response data:', data);
                            if (data.token) {
                                sessionStorage.setItem('token', data.token);
                            }
                            if (data.user) {
                                if (data.user.user_id) {
                                    sessionStorage.setItem('user_id', data.user.user_id);
                                }
                                if (data.user.name) {
                                    sessionStorage.setItem('name', data.user.name);
                                }
                                if (data.user.photo_profile) {
                                    sessionStorage.setItem('photo_profile', data.user.photo_profile);
                                }
                                if (data.user.email) {
                                    sessionStorage.setItem('email', data.user.email);
                                }
                                if (data.user.role) {
                                    sessionStorage.setItem('role', data.user.role);
                                }
                                if (data.user.email_verified_at) {
                                    sessionStorage.setItem('isVerified', data.user.email_verified_at);
                                }
                            }
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Registration Successful',
                                    text: 'You will be redirected to the dashboard',
                                    showConfirmButton: true
                                }).then(() => {
                                    window.location.href = '/';
                                });
                            } else {
                                const errorMsg = data.message ||
                                    'Registration failed. Please try again.';
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Registration Failed',
                                    text: errorMsg
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'An error occurred. Please try again.'
                            });
                        });
                });
            } else {
                console.error('Registration form not found!');
            }
        });
    </script>
</body>

</html>
