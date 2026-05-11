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
        }

        .background-right {
            right: 0;
            background-color: rgba(230, 85, 37, 1);
        }

        .split-background img {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -2;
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

        .change-password-container {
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
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            overflow-y: auto;
        }

        .brand {
            position: absolute;
            top: 20px;
            left: 30px;
            z-index: 10;
            transition: transform 0.6s ease-in-out;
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

        .password-input {
            position: relative;
            width: 100%;
        }

        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 14px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            background: #F1F4F9 !important;
            color: #333;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }

        .eye-icon {
            width: 20px;
            height: 20px;
            opacity: 0.6;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #3b3b3b;
            font-weight: 500;
            font-size: 16px;
        }

        input:focus {
            outline: none;
            border-color: #E65525;
            background: white;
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

        .change-password-form {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
        }

        .change-password-form .form-group.full-width {
            flex: 1 1 100%;
            padding: 0;
        }

        .change-password-container .welcome-text,
        .change-password-container .desc-text,
        .change-password-container .auth-button {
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
            <div class="container-wrapper">
                <div class="change-password-container">
                    <div class="welcome-text">
                        <h5 class="theme1">Create a New Password</h5>
                    </div>
                    <p class="desc-text theme1">Create your new password. If you forget it, please reset your password.</p>

                    <form id="reset-password-form" class="change-password-form">
                        @csrf
                        <!-- Field Password Baru dengan toggle icon -->
                        <div class="form-group">
                            <label>Enter New Password</label>
                            <div class="password-input">
                                <input type="password" id="password" name="password" placeholder="Password baru"
                                    required>
                                <span class="password-toggle">
                                    <!-- Gunakan eyeIcon default -->
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="eye-icon">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </span>
                            </div>
                        </div>

                        <!-- Field Konfirmasi Password dengan toggle icon -->
                        <div class="form-group">
                            <label>Confirm New Password</label>
                            <div class="password-input">
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    placeholder="Konfirmasi password" required>
                                <span class="password-toggle">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="eye-icon">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </span>
                            </div>
                        </div>

                        <button type="submit" class="auth-button">Update Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Library JS -->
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
        window.backendUrl = "{{ config('app.backendUrl') }}";
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const params = new URLSearchParams(window.location.search);
            const encryptedData = params.get('data');

            if (!encryptedData) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Data not found.'
                });
                return;
            }

            let dataObj;
            try {
                dataObj = JSON.parse(encryptedData);
            } catch (err) {
                console.error("Failed to parse encrypted data:", err);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Invalid data.'
                });
                return;
            }

            const token = dataObj.token;
            const email = dataObj.email;

            const resetForm = document.getElementById('reset-password-form');
            if (!resetForm) {
                console.error('Reset password form not found!');
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Reset password form is missing. Please try reloading the page.'
                });
                return;
            }

            // Tangani submit form reset password
            resetForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const password = resetForm.querySelector('input[name="password"]').value;
                const password_confirmation = resetForm.querySelector('input[name="password_confirmation"]')
                    .value;

                if (!password || !password_confirmation) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Warning',
                        text: 'Please make sure all fields are filled out.'
                    });
                    return;
                }

                fetch(`${window.backendUrl}/api/reset-password`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            email: email,
                            token: token,
                            password: password,
                            password_confirmation: password_confirmation
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log('Response data:', data);
                        if (data.message) {
                            window.location.href = '/confirm-password';
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.error || 'Password reset failed. Please try again.'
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

            // Event listener untuk toggle password (mempertahankan icon eye)
            document.querySelectorAll(".password-toggle").forEach(toggle => {
                toggle.addEventListener("click", function() {
                    const input = this.previousElementSibling;
                    const isPassword = input.type === "password";
                    input.type = isPassword ? "text" : "password";
                    // Ganti ikon sesuai status (optional)
                    this.innerHTML = isPassword ? eyeSlashIcon : eyeIcon;
                });
            });

            // Definisikan SVG icon agar toggle bekerja
            const eyeIcon = `
  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
       stroke-width="1.5" stroke="currentColor" class="eye-icon">
      <path stroke-linecap="round" stroke-linejoin="round"
            d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
      <path stroke-linecap="round" stroke-linejoin="round"
            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
  </svg>`;
            const eyeSlashIcon = `
  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
       stroke-width="1.5" stroke="currentColor" class="eye-icon">
      <path stroke-linecap="round" stroke-linejoin="round"
            d="M3.98 8.223A10.477 10.477 0 001.934 12c1.292 4.338 5.31 7.5 10.066 7.5.993 0 1.953-.138 2.863-.395M6.228 6.228l-3-3m3 3 3.65 3.65m7.894 7.894l3 3m-3-3-3.65-3.65m0 0a3 3 0 11-4.243-4.243m4.242 4.242L9.88 9.88"/>
  </svg>`;
        });
    </script>
</body>

</html>
