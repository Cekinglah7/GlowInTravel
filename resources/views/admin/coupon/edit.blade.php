@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Kupon" pageSubtitle="Edit Kupon" />

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <form id="couponForm" class="row forms-sample">
                        <div class="col-lg-4 mb-3">
                            <label for="coupon_name" class="form-label"><strong>Nama Kupon</strong></label>
                            <input type="text" class="form-control border-2" id="coupon_name" name="coupon_name"
                                placeholder="Masukkan Nama Kupon">
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="coupon_code" class="form-label"><strong>Kode Kupon</strong></label>
                            <input type="text" class="form-control border-2" id="coupon_code" name="coupon_code"
                                placeholder="Masukkan Kode Kupon">
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="coupon_quota" class="form-label"><strong>Total Kuota</strong></label>
                            <div class="input-group">
                                <input type="number" class="form-control border-2" id="coupon_quota" name="coupon_quota"
                                    placeholder="Masukkan Jumlah Kuota" min="0">
                            </div>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="unlimited_quota">
                                <label class="form-check-label" for="unlimited_quota">
                                    Tidak Terbatas
                                </label>
                            </div>
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="daterange" class="form-label"><strong>Masa Berlaku Kupon</strong></label>
                            <div class="input-group">
                                <input type="text" class="form-control border-2 bg-white" name="daterange" id="daterange"
                                    placeholder="Pilih rentang tanggal">
                                <span class="input-group-text input-group-addon"><i data-feather="calendar"></i></span>
                            </div>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="unlimited_end_date">
                                <label class="form-check-label" for="unlimited_end_date">
                                    Tidak Terbatas
                                </label>
                            </div>
                        </div>

                        <input type="hidden" id="start_date" name="start_date">
                        <input type="hidden" id="end_date" name="end_date">

                        <div class="col-lg-4 mb-3">
                            <label for="coupon_type" class="form-label"><strong>Tipe Kupon</strong></label>
                            <div class="dropdown custom-dropdown custom">
                                <button class="dropdown-toggle form-control border-2 text-start" type="button"
                                    id="typeDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="placeholder" style="color: #adb5bd">Pilih Tipe</span>
                                </button>
                                <ul class="dropdown-menu w-100" aria-labelledby="typeDropdown">
                                    <li><a class="dropdown-item type-item" data-value="Nominal">Nominal</a></li>
                                    <li><a class="dropdown-item type-item" data-value="Percentage">Persentase</a></li>
                                </ul>
                                <input type="hidden" name="coupon_type" id="coupon_type">
                            </div>
                        </div>

                        <div class="col-lg-4 mb-3">
                            <label for="coupon_value" class="form-label"><strong>Jumlah Diskon</strong></label>
                            <div class="input-group">
                                <input type="text" class="form-control border-2" id="coupon_value" name="coupon_value"
                                    placeholder="Masukkan Diskon">
                                <span class="input-group-text" id="discount_symbol"></span>
                            </div>
                        </div>
                    </form>
                    <div class="col-md-12">
                        <label class="form-label"><strong>Unggah Gambar Kupon <span
                                    style="color: red">*</span></strong></label>
                        <form action="" class="dropzone example-dropzone dz-clickable mb-4"
                            data-field-name="coupon_image" data-multiple="false" data-image="true">
                            <div class="dz-default dz-message">
                                <a class="dz-remove" href="javascript:undefined;" data-dz-remove>
                                    <i class="fas fa-trash"></i>
                                </a>
                                <div class="mb-3">
                                    <svg class="w-8 h-8 mb-4 text-muted" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16"
                                        style="width: 100px">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                                    </svg>
                                </div>
                                <p class="text-muted">Klik untuk mengunggah atau seret dan jatuhkan</p>
                                <p class="text-muted">PNG, JPG, JPEG (MAKS. 800 × 400px)</p>
                                <button class="dz-button" type="button"></button>
                            </div>
                        </form>
                    </div>
                    <div class="text-end">
                        <button type="button" id="updateButton" class="btn btn-primary"
                            style="background-color: #dbffec;color: #0eb369; border-color: #dbffec">
                            <span><strong>Simpan</strong></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-end">
            <button id="kembali" type="button" class="btn btn-secondary">
                <span><strong>Kembali</strong></span>
            </button>
        </div>
    </div>


    <!-- Date Picker -->
    <script>
        // Perbaikan untuk script fetching data kupon di halaman edit
        document.addEventListener('DOMContentLoaded', function() {
            // Pastikan backendUrl diatur dengan benar
            window.backendUrl = "{{ config('app.backendUrl') }}";

            const daterangeInput = document.getElementById('daterange');
            const unlimitedDateCheckbox = document.getElementById('unlimited_end_date');
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const couponQuotaInput = document.getElementById('coupon_quota');
            const unlimitedQuotaCheckbox = document.getElementById('unlimited_quota');

            // Initialize flatpickr
            const flatpickrInstance = flatpickr("#daterange", {
                mode: "range",
                dateFormat: "Y-m-d",
                onClose: function(selectedDates) {
                    if (selectedDates.length === 2) {
                        const formatDate = (date) => {
                            const offsetDate = new Date(date.getTime() - date.getTimezoneOffset() *
                                60000);
                            return offsetDate.toISOString().split('T')[0]; // Format as YYYY-MM-DD
                        };
                        startDateInput.value = formatDate(selectedDates[0]);
                        endDateInput.value = formatDate(selectedDates[1]);
                    }
                }
            });


            // Handle "Tidak Terbatas" checkbox untuk tanggal
            unlimitedDateCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    startDateInput.value = null;
                    endDateInput.value = null;
                    daterangeInput.value = '';
                    daterangeInput.disabled = true;
                    daterangeInput.classList.add('disabled');

                    // Tambahkan class disabled ke semua elemen flatpickr-input
                    document.querySelectorAll('.flatpickr-input').forEach(el => {
                        el.classList.add('disabled');
                        el.setAttribute('disabled', 'disabled');
                    });
                } else {
                    daterangeInput.disabled = false;
                    daterangeInput.classList.remove('disabled');

                    // Hapus class disabled dari semua elemen flatpickr-input
                    document.querySelectorAll('.flatpickr-input').forEach(el => {
                        el.classList.remove('disabled');
                        el.removeAttribute('disabled');
                    });
                }
            });

            // Handle "Tidak Terbatas" checkbox untuk kuota
            unlimitedQuotaCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    couponQuotaInput.value = '';
                    couponQuotaInput.disabled = true;
                    couponQuotaInput.classList.add('disabled');
                } else {
                    couponQuotaInput.disabled = false;
                    couponQuotaInput.classList.remove('disabled');
                }
            });

            // Fetch coupon data
            const couponId = window.location.pathname.split("/").pop();
            fetch(`${window.backendUrl}/api/coupons/${couponId}`, {
                    method: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + sessionStorage.getItem('token'),
                        'Accept': 'application/json',
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        const couponData = data.data;

                        // Populate form fields with coupon data
                        document.getElementById('coupon_name').value = couponData.coupon_name;
                        document.getElementById('coupon_code').value = couponData.coupon_code;

                        // Cek jika coupon_max_usage adalah null (tidak terbatas)
                        if (couponData.coupon_max_usage === null) {
                            // Centang checkbox "Tidak Terbatas" untuk kuota
                            unlimitedQuotaCheckbox.checked = true;
                            couponQuotaInput.value = '';
                            couponQuotaInput.disabled = true;
                            couponQuotaInput.classList.add('disabled');
                        } else {
                            // Jika ada nilai maksimum, tampilkan sisa kuota
                            couponQuotaInput.value = couponData.coupon_max_usage - couponData.coupon_usage;
                        }

                        // Handle date range or unlimited
                        if (!couponData.coupon_valid_until) {
                            unlimitedDateCheckbox.checked = true;
                            daterangeInput.disabled = true;
                            daterangeInput.classList.add('disabled');

                            // Tambahkan class disabled ke semua elemen flatpickr-input
                            document.querySelectorAll('.flatpickr-input').forEach(el => {
                                el.classList.add('disabled');
                                el.setAttribute('disabled', 'disabled');
                            });
                        } else {
                            const formatDate = (dateString) => {
                                const date = new Date(dateString);
                                return date.toISOString().split('T')[
                                    0]; // Extract only the date part (YYYY-MM-DD)
                            };

                            if (couponData.coupon_valid_from === null || couponData.coupon_valid_until === null) {
                                const availableFrom = null;
                                const availableUntil = null;
                            } else {
                                const availableFrom = formatDate(couponData.coupon_valid_from);
                                const availableUntil = formatDate(couponData.coupon_valid_until);
                            }

                            console.log("Available From:", availableFrom);
                            console.log("Available Until:", availableUntil);


                            daterangeInput.value = `${availableFrom} to ${availableUntil}`;
                            startDateInput.value = availableFrom;
                            endDateInput.value = availableUntil;
                        }

                        // Set coupon type and value
                        document.getElementById('coupon_type').value = couponData.coupon_type;
                        document.getElementById('coupon_value').value = couponData.coupon_value;

                        // Update dropdown display text
                        const dropdown = document.getElementById('typeDropdown');
                        const span = dropdown.querySelector('.placeholder');
                        span.textContent = couponData.coupon_type === 'Nominal' ? 'Nominal' : 'Persentase';
                        span.style.color = "#212529"; // Change text color to black
                    } else {
                        console.error("Failed to fetch coupon data:", data.message);
                    }
                })
                .catch(error => {
                    console.error("Error fetching coupon data:", error);
                });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const couponTypeInput = document.getElementById('coupon_type');
            const couponValueInput = document.getElementById('coupon_value');
            const discountSymbol = document.getElementById('discount_symbol');
            const discountError = document.getElementById('discount_error');

            // Fungsi untuk mengubah tampilan berdasarkan tipe kupon
            function updateDiscountInput() {
                const type = couponTypeInput.value;

                if (type === 'Nominal') {
                    discountSymbol.textContent = '$';
                    couponValueInput.placeholder = 'Masukkan Diskon Nominal';
                    // Hapus batasan maksimal jika sebelumnya percentage
                    couponValueInput.removeAttribute('max');
                } else if (type === 'Percentage') {
                    discountSymbol.textContent = '%';
                    couponValueInput.placeholder = 'Masukkan Diskon Persen';
                    // Set batasan maksimal 100 untuk percentage
                    if (parseFloat(couponValueInput.value) > 100) {
                        couponValueInput.value = '100';
                    }
                }
            }

            // Validasi input sesuai tipe
            couponValueInput.addEventListener('input', function() {
                const type = couponTypeInput.value;

                // Hanya boleh angka dan titik (untuk desimal)
                this.value = this.value.replace(/[^0-9.]/g, '');

                // Handle multiple decimal points
                const parts = this.value.split('.');
                if (parts.length > 2) {
                    this.value = parts[0] + '.' + parts.slice(1).join('');
                }

                // Batasi 2 digit desimal
                if (parts.length > 1 && parts[1].length > 2) {
                    this.value = parts[0] + '.' + parts[1].substring(0, 2);
                }

                // Validasi khusus percentage
                if (type === 'Percentage') {
                    if (parseFloat(this.value) > 100) {
                        this.value = '100';
                        discountError.style.display = 'block';
                    } else {
                        discountError.style.display = 'none';
                    }
                } else {
                    discountError.style.display = 'none';
                }
            });

            // Saat dropdown tipe berubah
            document.querySelectorAll('.type-item').forEach(item => {
                item.addEventListener('click', function(event) {
                    event.preventDefault();
                    const dropdown = document.getElementById('typeDropdown');
                    const span = dropdown.querySelector('.placeholder');
                    const value = this.getAttribute('data-value');

                    span.textContent = this.textContent;
                    span.style.color = "#212529";
                    couponTypeInput.value = value;

                    // Update tampilan input diskon
                    updateDiscountInput();

                    // Reset nilai jika tipe berubah
                    if ((value === 'Nominal' && couponValueInput.value.endsWith('%')) ||
                        (value === 'Percentage' && couponValueInput.value.startsWith('$'))) {
                        couponValueInput.value = '';
                    }
                });
            });

            // Saat load data, set tampilan sesuai tipe kupon yang ada
            const couponId = window.location.pathname.split("/").pop();
            fetch(`${window.backendUrl}/api/coupons/${couponId}`, {
                    headers: {
                        'Authorization': 'Bearer ' + sessionStorage.getItem('token'),
                        'Accept': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const couponData = data.data;

                        // Set tipe kupon dan update tampilan
                        couponTypeInput.value = couponData.coupon_type;
                        updateDiscountInput();

                        // Set nilai diskon
                        couponValueInput.value = couponData.coupon_value;
                    }
                });
        });
    </script>

    <script>
        document.querySelectorAll('.type-item').forEach(item => {
            item.addEventListener('click', function(event) {
                event.preventDefault();
                const dropdown = document.getElementById('typeDropdown');
                const span = dropdown.querySelector('.placeholder');
                const hiddenInput = document.getElementById('coupon_type');
                span.textContent = this.textContent;
                span.style.color = "#212529"; // Change text color to black
                hiddenInput.value = this.getAttribute('data-value');
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const couponId = window.location.pathname.split("/").pop();

            // Fetch coupon data
            fetch(`${window.backendUrl}/api/coupons/${couponId}`, {
                    method: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + sessionStorage.getItem('token'),
                        'Accept': 'application/json',
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        const couponData = data.data;

                        // Handle coupon_max_usage
                        const usedQuota = couponData.coupon_max_usage !== null 
                            ? couponData.coupon_max_usage - couponData.coupon_usage 
                            : null;
                        document.getElementById('coupon_quota').value = usedQuota;

                        // Handle date range
                        const formatDate = (dateString) => {
                            const date = new Date(dateString);
                            return date.toISOString().split('T')[0]; // Extract only the date part (YYYY-MM-DD)
                        };

                        const availableFrom = couponData.coupon_valid_from !== null 
                            ? formatDate(couponData.coupon_valid_from) 
                            : null;
                        const availableUntil = couponData.coupon_valid_until !== null 
                            ? formatDate(couponData.coupon_valid_until) 
                            : null;

                        document.getElementById('daterange').value = availableFrom && availableUntil 
                            ? `${availableFrom} to ${availableUntil}` 
                            : '';
                        document.getElementById('start_date').value = availableFrom;
                        document.getElementById('end_date').value = availableUntil;

                        // Populate other fields
                        document.getElementById('coupon_name').value = couponData.coupon_name;
                        document.getElementById('coupon_code').value = couponData.coupon_code;
                        document.getElementById('coupon_type').value = couponData.coupon_type;

                        // Update dropdown display text based on coupon type
                        const dropdown = document.getElementById('typeDropdown');
                        const span = dropdown.querySelector('.placeholder');
                        span.textContent = couponData.coupon_type === 'Nominal' 
                            ? 'Nominal' 
                            : couponData.coupon_type === 'Percentage' 
                                ? 'Persentase' 
                                : couponData.coupon_type; // Fallback to actual value
                        span.style.color = "#212529"; // Change text color to normal

                        // Set coupon value
                        document.getElementById('coupon_value').value = couponData.coupon_value;
                    } else {
                        console.error("Failed to fetch coupon data:", data.message);
                    }
                })
                .catch(error => {
                    console.error("Error fetching coupon data:", error);
                });

            // Update coupon data
            document.getElementById('updateButton').addEventListener('click', function() {
                // Create FormData object
                const formData = new FormData();

                // Use the same field names as in the create form
                formData.append('coupon_name', document.getElementById('coupon_name').value);
                formData.append('coupon_code', document.getElementById('coupon_code').value);
                formData.append('coupon_max_usage', document.getElementById('coupon_quota')
                    .value); // Match field name with create form

                // Ensure dates are in the correct format (YYYY-MM-DD)
                const startDate = document.getElementById('start_date').value;
                const endDate = document.getElementById('end_date').value;

                // Clean up date format to match what the API expects (YYYY-MM-DD)
                formData.append('coupon_valid_from', startDate.split('T')[0]);
                formData.append('coupon_valid_until', endDate.split('T')[0]);

                formData.append('coupon_type', document.getElementById('coupon_type').value);
                formData.append('coupon_value', document.getElementById('coupon_value').value);

                // Add CSRF token if available
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                    'content');
                if (csrfToken) {
                    formData.append('_token', csrfToken);
                }

                // Handle images from Dropzone
                const dropzoneElements = document.querySelectorAll('.example-dropzone');
                dropzoneElements.forEach((dropzoneElement) => {
                    const fieldName = dropzoneElement.getAttribute(
                    'data-field-name'); // Ambil nama field dari atribut data-field-name
                    if (!fieldName) {
                        console.warn("Dropzone element is missing 'data-field-name' attribute.");
                        return;
                    }

                    const myDropzone = Dropzone.forElement(dropzoneElement);
                    myDropzone.files.forEach(file => {
                        // Append file ke FormData dengan nama field dari data-field-name
                        formData.append(fieldName, file);
                    });
                });

                // Add method field for Laravel to handle PUT requests
                formData.append('_method', 'PUT');

                // Log what's being sent for debugging
                console.log("Sending update with the following data:");
                for (let [key, value] of formData.entries()) {
                    console.log(`${key}: ${value}`);
                }

                fetch(`${window.backendUrl}/api/coupons/${couponId}`, {
                        method: 'POST', // Using POST with _method override for PUT
                        headers: {
                            'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                            'Accept': 'application/json',
                            // No Content-Type header here as FormData sets it automatically with boundary
                        },
                        body: formData,
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(errorData => {
                                console.error("Server returned error:", errorData);
                                throw new Error(
                                    `HTTP error! status: ${response.status}, message: ${JSON.stringify(errorData)}`
                                );
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: "Berhasil!",
                                text: "Kupon berhasil diperbarui.",
                                icon: "success",
                                confirmButtonText: "OK"
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = "/admin/coupons";
                                }
                            });
                        } else {
                            Swal.fire({
                                title: "Gagal!",
                                text: data.message ||
                                    "Terjadi kesalahan saat memperbarui kupon.",
                                icon: "error",
                                confirmButtonText: "OK"
                            });
                        }
                    })
                    .catch(error => {
                        console.error("Error updating coupon data:", error);
                        Swal.fire({
                            title: "Error!",
                            text: "Terjadi kesalahan pada sistem. Silakan coba lagi nanti.",
                            icon: "error",
                            confirmButtonText: "OK"
                        });
                    });
            });

            // Add back button functionality
            document.getElementById('kembali').addEventListener('click', function() {
                window.history.back();
            });

            // Initialize Feather icons
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const couponQuotaInput = document.getElementById('coupon_quota');
            const unlimitedQuotaCheckbox = document.getElementById('unlimited_quota');

            // Handle "Tidak Terbatas" checkbox for quota
            unlimitedQuotaCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    couponQuotaInput.value = ''; // Clear quota input
                    couponQuotaInput.disabled = true; // Disable quota input
                } else {
                    couponQuotaInput.disabled = false; // Enable quota input
                }
            });

            // Ensure quota input cannot be less than 0
            couponQuotaInput.addEventListener('input', function() {
                if (this.value < 0) {
                    this.value = 0; // Reset to 0 if less than 0
                }
            });

            // Add back button functionality
            document.getElementById('kembali').addEventListener('click', function() {
                window.history.back();
            });

            // Initialize Feather icons
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add back button functionality
            document.getElementById('kembali').addEventListener('click', function() {
                window.history.back();
            });

            // Initialize Feather icons
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        });
    </script>

    <style>
        /* Tambahkan style berikut ke bagian <style> */
        input.disabled,
        input.flatpickr-input.disabled,
        .flatpickr-input.disabled,
        input[disabled],
        .flatpickr-input[disabled] {
            background-color: #e9ecef !important;
            color: #6c757d !important;
            cursor: not-allowed !important;
            opacity: 0.65 !important;
            pointer-events: none !important;
        }
    </style>
@endsection
