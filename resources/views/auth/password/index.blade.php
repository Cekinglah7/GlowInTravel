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

        .password-container {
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
            transform: rotateY(0deg);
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
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #3b3b3b;
            font-weight: 500;
            font-size: 16px;
        }

        input {
            width: 100%;
            border: 1px solid #999;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
            background: #F1F4F9 !important;
            color: #2A2A2A;
        }

        input::placeholder {
            font-weight: 400;
            color: #999;
        }

        input:focus {
            outline: none;
            border-color: #E65525;
            background: white;
        }

        .reset-button {
            width: 100%;
            padding: 14px;
            background: #E15923;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 30px;
            transition: background-color 0.2s;
        }

        .reset-button:hover {
            background-color: #d94d1f;
        }

        .question-icon {
            width: 150px;
            height: 150px;
            display: block;
            margin: 0 auto 20px;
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
                <div class="password-container">
                    <img src="assets/images/question-circle.png" alt="Question" class="question-icon">

                    <div class="welcome-text">
                        <h5 class="theme1">Forgot Your Password? We're Here to Help!</h5>
                    </div>
                    <p class="desc-text theme1">Enter your registered email address, and we will help you reset your password.</p>

                    <div class="form-group">
                        <label>Enter your email</label>
                        <input type="text" name="email" placeholder="Email address" required>
                    </div>

                    <button type="button" class="reset-button">Reset Password</button>
                </div>
            </div>
        </div>
    </div>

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
            const resetButton = document.querySelector('.reset-button');
            if (!resetButton) {
                console.error('Reset button not found!');
                return;
            }
            // Pastikan atribut inline dihapus
            resetButton.removeAttribute('onclick');

            resetButton.addEventListener('click', function(e) {
                e.preventDefault();
                const emailInput = document.querySelector('input[name="email"]');
                const email = emailInput ? emailInput.value.trim() : '';
                if (!email) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Warning',
                        text: 'Please enter your email address.'
                    });
                    return;
                }
                fetch(`${window.backendUrl}/api/forgot-password`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            email: email
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log('Response data:', data);
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: data.message
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.error || 'Failed to send password reset email.'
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
        });
    </script>
</body>

</html>
