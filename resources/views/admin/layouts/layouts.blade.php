<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Travelin Responsive HTML Admin Dashboard Template based on Bootstrap 5">
    <meta name="author" content="Travelin">

    <title>GrowinTravel - Admin</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">



    <!-- End fonts -->

    <!-- core:css -->
    <link rel="stylesheet" href="/dashboard/assets/vendors/core/core.css">
    <!-- endinject -->

    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="/dashboard/assets/vendors/dropzone/dropzone.min.css">
    <!-- End plugin css for this page -->

    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="/dashboard/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css">
    <!-- End plugin css for this page -->

    <!-- inject:css -->
    <link rel="stylesheet" href="/dashboard/assets/fonts/feather-font/css/iconfont.css">
    <!-- endinject -->

    <!-- Layout styles -->
    <link rel="stylesheet" href="/dashboard/assets/css/style.css">
    <!-- End layout styles -->

    <link rel="shortcut icon" href="/assets/images/growintravel.png" />

    <!-- Date Picker -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Multi Select -->
    <script src="{{ asset('dashboard/assets/js/multi-select.js') }}"></script>

    <!-- CKEditor -->
    <script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/super-build/ckeditor.js"></script>
    <script src="{{ asset('dashboard/assets/js/ckeditor-init.js') }}"></script>
    <script>
        const userRole = sessionStorage.getItem('role');
        if (userRole !== 'Admin') {
            window.location.href = '/lo'; // redirect jika bukan admin
        }
    </script>
</head>

<body>

    <!-- Preloader -->
    <div id="preloader">
        <div id="status"></div>
    </div>
    <!-- Preloader Ends -->

    <div class="main-wrapper">
        @include('admin.partials.sidebar')
        <div class="page-wrapper">

            @include('admin.partials.header')

            <main style="background-color: white">
                @yield('content')
            </main>

            @include('admin.partials.footer')
        </div>
    </div>

    <!-- core:js -->
    <script src="/dashboard/assets/vendors/core/core.js"></script>
    <!-- endinject -->

    <!-- Plugin js for this page -->
    <script src="/dashboard/assets/vendors/chartjs/Chart.min.js"></script>
    <script src="/dashboard/assets/vendors/jquery.flot/jquery.flot.js"></script>
    <script src="/dashboard/assets/vendors/jquery.flot/jquery.flot.resize.js"></script>
    <script src="/dashboard/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <script src="/dashboard/assets/vendors/apexcharts/apexcharts.min.js"></script>
    <script src="/dashboard/assets/vendors/dropzone/dropzone.min.js"></script>
    <!-- End plugin js for this page -->

    <!-- inject:js -->
    <script src="/dashboard/assets/vendors/feather-icons/feather.min.js"></script>
    <script src="/dashboard/assets/js/template.js"></script>
    <!-- endinject -->

    <!-- Custom js for this page -->
    <script src="/dashboard/assets/js/dashboard-light.js"></script>
    <script src="/dashboard/assets/js/datepicker.js"></script>
    <script src="/dashboard/assets/js/calendar.js"></script>
    <script src="/dashboard/assets/js/dropzone.js"></script>
    <!-- End custom js for this page -->

    <script>
        window.hidePreloader = function() {
            var preloader = document.getElementById("preloader");
            if (preloader) {
                preloader.classList.add("fade-out");
                setTimeout(() => {
                    preloader.style.display = "none";
                }, 500);
            }
        }

        // Fallback hanya untuk halaman selain dashboard
        document.addEventListener("DOMContentLoaded", function() {
            if (window.location.pathname !== '/admin/dashboard') {
                setTimeout(function() {
                    if (document.getElementById("preloader")?.style.display !== "none") {
                        window.hidePreloader();
                    }
                }, 1000); // atau 3000
            }
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".accrodion-title").forEach(title => {
                title.addEventListener("click", function() {
                    let parent = this.parentElement;
                    let content = parent.querySelector(".accrodion-content");

                    if (parent.classList.contains("active")) {
                        content.style.display = "none";
                        parent.classList.remove("active");
                    } else {
                        document.querySelectorAll(".accrodion").forEach(acc => {
                            acc.classList.remove("active");
                            acc.querySelector(".accrodion-content").style.display = "none";
                        });

                        content.style.display = "block";
                        parent.classList.add("active");
                    }
                });
            });
        });
    </script>
</body>

</html>
