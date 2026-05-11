@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Kupon" pageSubtitle="Tambah Kupon" />

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <form class="row forms-sample">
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
                            <label for="discount_nominal" class="form-label"><strong>Diskon Nominal ($)</strong></label>
                            <div class="input-group">
                                <input type="text" class="form-control border-2" id="discount_nominal"
                                    name="discount_nominal" placeholder="Masukkan Diskon Nominal">
                                <span class="input-group-text">$</span>
                            </div>
                            <small class="text-danger mt-2" style="font-size: 14px;">
                                <i data-feather="info" class="icon-sm"></i> Isi salah satu diskon
                            </small>
                        </div>

                        <div class="col-lg-4 mb-3">
                            <label for="discount_percent" class="form-label"><strong>Diskon Persen (%)</strong></label>
                            <div class="input-group">
                                <input type="text" class="form-control border-2" id="discount_percent"
                                    name="discount_percent" placeholder="Masukkan Diskon Persen">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>

                        <input type="hidden" id="coupon_type" name="coupon_type">
                        <input type="hidden" id="coupon_value" name="coupon_value">

                    </form>
                    <div class="col-md-12">
                        <label class="form-label"><strong>Unggah Gambar Kupon  <span style="color: red">*</span></strong></label>
                        <form action="" class="dropzone example-dropzone dz-clickable mb-4" data-field-name="coupon_image" data-multiple="false" data-image="true">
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
                        <button type="submit" class="btn btn-primary"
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const discountNominal = document.getElementById('discount_nominal');
            const discountPercent = document.getElementById('discount_percent');
            const couponType = document.getElementById('coupon_type');
            const couponValue = document.getElementById('coupon_value');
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

            // Format validation for Nominal Discount (numbers only with 2 decimal places)
            discountNominal.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9.]/g, '');

                const parts = this.value.split('.');
                if (parts.length > 2) {
                    this.value = parts[0] + '.' + parts.slice(1).join('');
                }

                if (parts.length > 1 && parts[1].length > 2) {
                    this.value = parts[0] + '.' + parts[1].substring(0, 2);
                }

                if (this.value.trim() !== '') {
                    discountPercent.disabled = true;
                    couponType.value = 'Nominal'; // Set coupon_type to 'Nominal'
                    couponValue.value = this.value; // Set coupon_value to the nominal value
                } else {
                    discountPercent.disabled = false;
                    couponType.value = ''; // Clear coupon_type if no value in nominal
                    couponValue.value = ''; // Clear coupon_value if no value in nominal
                }
            });

            // Format validation for Percentage Discount (numbers only, max 100)
            discountPercent.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9.]/g, '');

                const parts = this.value.split('.');
                if (parts.length > 2) {
                    this.value = parts[0] + '.' + parts.slice(1).join('');
                }

                if (parts.length > 1 && parts[1].length > 2) {
                    this.value = parts[0] + '.' + parts[1].substring(0, 2);
                }

                if (parseFloat(this.value) > 100) {
                    this.value = '100';
                }

                if (this.value.trim() !== '') {
                    discountNominal.disabled = true;
                    couponType.value = 'Percentage'; // Set coupon_type to 'Percentage'
                    couponValue.value = this.value; // Set coupon_value to the percentage value
                } else {
                    discountNominal.disabled = false;
                    couponType.value = ''; // Clear coupon_type if no value in percentage
                    couponValue.value = ''; // Clear coupon_value if no value in percentage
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

            const daterangeInput = document.getElementById('daterange');
            const startDateInput = document.getElementById('start_date');
            const unlimitedDateCheckbox = document.getElementById('unlimited_end_date');
            const endDateInput = document.getElementById('end_date');

            // Initialize flatpickr
            flatpickr("#daterange", {
                mode: "range",
                dateFormat: "Y-m-d",
                onClose: function(selectedDates) {
                    if (selectedDates.length === 2) {
                        const formatDate = (date) => {
                            const offsetDate = new Date(date.getTime() - date.getTimezoneOffset() *
                                60000);
                            return offsetDate.toISOString().split('T')[0]; // Format as YYYY-MM-DD
                        };
                        document.getElementById("start_date").value = formatDate(selectedDates[0]);
                        endDateInput.value = formatDate(selectedDates[1]);
                    }
                }
            });

            // Handle "Tidak Terbatas" checkbox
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
        });
    </script>

    <!-- Date Picker -->
    <script>
        flatpickr("#daterange", {
            mode: "range",
            dateFormat: "Y-m-d",
            onClose: function(selectedDates) {
                if (selectedDates.length === 2) {
                    const formatDate = (date) => {
                        const offsetDate = new Date(date.getTime() - date.getTimezoneOffset() * 60000);
                        return offsetDate.toISOString().split('T')[0]; // Format as YYYY-MM-DD
                    };
                    document.getElementById("start_date").value = formatDate(selectedDates[0]);
                    document.getElementById("end_date").value = formatDate(selectedDates[1]);
                }
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const formCoupon = document.querySelector('.forms-sample');
            const submitButton = document.querySelector('button[type="submit"]');

            if (submitButton) {
                submitButton.addEventListener('click', function(event) {
                    event.preventDefault(); // cegah form submit biasa
                    console.log("Submit button clicked for coupon");
                    submitCouponForm();
                });
            } else {
                console.error("Submit button not found for coupon form");
            }

            function submitCouponForm() {
                if (!formCoupon) {
                    console.error("Coupon form not found");
                    return;
                }

                const formData = new FormData();
                formData.append('coupon_name', document.getElementById('coupon_name').value);
                formData.append('coupon_code', document.getElementById('coupon_code').value);
                formData.append('coupon_max_usage', document.getElementById('coupon_quota')
                    .value); // Sesuai nama field di model Coupons
                formData.append('coupon_valid_from', document.getElementById('start_date').value);
                formData.append('coupon_valid_until', document.getElementById('end_date').value);
                formData.append('coupon_type', document.getElementById('coupon_type').value);
                formData.append('coupon_value', document.getElementById('coupon_value').value);

                // Ambil file dari Dropzone
                // const myDropzone = Dropzone.forElement("#exampleDropzone");
                // myDropzone.files.forEach(file => {
                //     formData.append("coupon_image", file);
                // });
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

                // _token Laravel
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                if (csrfToken) {
                    formData.append('_token', csrfToken);
                }

                window.backendUrl = "{{ config('app.backendUrl') }}";

                fetch(window.backendUrl + '/api/coupons', {
                        method: 'POST',
                        headers: {
                            'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                            'Accept': 'application/json',
                        },
                        body: formData,
                    })
                    .then(response => {
                        if (!response.ok) {
                            console.error('Response not OK:', response.status, response.statusText);
                            return response.text().then(text => {
                                try {
                                    return JSON.parse(text);
                                } catch (e) {
                                    console.error('Raw error response:', text);
                                    throw new Error(`Server error: ${response.status}`);
                                }
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: "Berhasil!",
                                text: "Kupon berhasil ditambahkan.",
                                icon: "success",
                                confirmButtonText: "OK"
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = "{{ url('admin/coupons') }}";
                                }
                            });
                        } else {
                            console.error('API returned error:', data);
                            Swal.fire({
                                title: "Gagal!",
                                text: data.message || "Terjadi kesalahan saat menyimpan kupon.",
                                icon: "error",
                                confirmButtonText: "OK"
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Fetch error:', error);
                        Swal.fire({
                            title: "Error!",
                            text: "Terjadi kesalahan pada sistem. Silakan coba lagi nanti.",
                            icon: "error",
                            confirmButtonText: "OK"
                        });
                    });
            }


            const couponType = document.getElementById('coupon_type');
            const couponValue = document.getElementById('coupon_value');

            discountNominal.addEventListener('input', function(e) {
                // (formatting tetap seperti yang kamu buat tadi)

                if (this.value.trim() !== '') {
                    discountPercent.disabled = true;
                    couponType.value = 'nominal'; // <<< ini isi coupon_type
                    couponValue.value = this.value; // <<< ini isi coupon_value
                } else {
                    discountPercent.disabled = false;
                    couponType.value = '';
                    couponValue.value = '';
                }
            });

            discountPercent.addEventListener('input', function(e) {
                // (formatting tetap seperti yang kamu buat tadi)

                if (this.value.trim() !== '') {
                    discountNominal.disabled = true;
                    couponType.value = 'percentage'; // <<< ini isi coupon_type
                    couponValue.value = this.value; // <<< ini isi coupon_value
                } else {
                    discountNominal.disabled = false;
                    couponType.value = '';
                    couponValue.value = '';
                }
            });

        });
    </script>

    {{-- Validasi Unggah Gambar --}}
    <x-dropzone />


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
