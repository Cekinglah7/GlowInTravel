@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Additional" pageSubtitle="Edit Additional" />

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <form id="form-main" class="row forms-sample">
                        <input type="hidden" id="additional_id" name="additional_id">
                        <div class="col-lg-6 mb-3">
                            <label for="additional_name" class="form-label"><strong>Nama Additional <span
                                        style="color: red">*</span></strong></label>
                            <input type="text" class="form-control border border-2" id="additional_name"
                                name="additional_name" placeholder="Masukkan nama additional">
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label for="category" class="form-label"><strong>Kategori Additional <span
                                        style="color: red">*</span></strong></label>
                            <div class="dropdown custom-dropdown custom">
                                <button class="dropdown-toggle" type="button" id="categoryDropdown"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <span style="color: #adb5bd">Pilih Kategori</span>
                                </button>
                                <ul class="dropdown-menu w-100" id="categoryOptions" aria-labelledby="categoryDropdown">
                                    <!-- Kategori akan diisi secara dinamis -->
                                </ul>
                                <input type="hidden" name="additional_service_category_id"
                                    id="additional_service_category_id">
                            </div>
                        </div>
                    </form>
                    <label class="form-label"><strong>Thumbnail Additional <span
                                style="color: red">*</span></strong></label>
                    <div class="row">
                        <div class="col-md-12">
                            <form action="/file-upload" class="dropzone example-dropzone dz-clickable mb-4"
                                data-field-name="thumbnail" data-multiple="false" data-image="true">
                                <div class="dz-default dz-message">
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
                    </div>
                    <label class="form-label"><strong>Gambar Additional <span style="color: red">*</span></strong></label>
                    <div class="row">
                        <div class="col-md-12">
                            <form action="/file-upload" class="dropzone example-dropzone dz-clickable mb-4"
                                data-field-name="images[]" data-multiple="true" data-image="true">
                                <div class="dz-default dz-message">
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
                    </div>
                    <div class="text-end">
                        <button type="button" id="submitButton" class="btn btn-primary"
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

    <!-- Custom Dropdown Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.body.addEventListener("click", function(event) {
                if (event.target.classList.contains("dropdown-item")) {
                    event.preventDefault(); // Mencegah reload halaman

                    let dropdownContainer = event.target.closest(".custom-dropdown");
                    if (dropdownContainer) {
                        let dropdownButton = dropdownContainer.querySelector(".dropdown-toggle span");
                        let hiddenInput = dropdownContainer.querySelector("input[type='hidden']");

                        if (dropdownButton && hiddenInput) {
                            let selectedValue = event.target.getAttribute("data-value");
                            let selectedText = event.target.textContent;

                            dropdownButton.textContent = selectedText;
                            dropdownButton.style.color = "#212529"; // Warna teks hitam setelah dipilih
                            hiddenInput.value = selectedValue;

                            console.log("Data-value terpilih:", selectedValue);
                        }
                    }
                }
            });
        });
    </script>

    <!-- Fetch Categories Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            window.backendUrl = "{{ config('app.backendUrl') }}";

            // Fetch categories for dropdown
            fetchCategories();

            // Add back button functionality
            document.getElementById('kembali').addEventListener('click', function() {
                window.history.back();
            });

            function fetchCategories() {
                fetch(window.backendUrl + '/api/additional-service-categories', {
                        method: 'GET',
                        headers: {
                            'Authorization': `Bearer ${sessioStorage.getItem('token')}`,
                            'Accept': 'application/json',
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! Status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        const dropdownMenu = document.getElementById('categoryOptions');
                        dropdownMenu.innerHTML = ''; // Clear existing options

                        data.data.forEach(category => {
                            const li = document.createElement('li');
                            const a = document.createElement('a');
                            a.className = 'dropdown-item';
                            a.setAttribute('data-value', category.additional_service_category_id);
                            a.textContent = category.additional_service_category_name;
                            li.appendChild(a);
                            dropdownMenu.appendChild(li);
                        });

                        // After loading categories, fetch additional data
                        fetchAdditionalData();
                    })
                    .catch(error => {
                        console.error('Error fetching categories:', error);
                        Swal.fire({
                            title: "Error!",
                            text: "Gagal mengambil data kategori. Silakan coba lagi nanti.",
                            icon: "error",
                            confirmButtonText: "OK"
                        });
                    });
            }
        });
    </script>

    <!-- Fetch Additional Data Script -->
    <script>
        function fetchAdditionalData() {
            // Get additional_id from URL (assuming it's the last part of the URL)
            const urlParts = window.location.pathname.split('/');
            const additionalId = urlParts[urlParts.length - 1];

            console.log("Fetching data for additional ID:", additionalId);

            fetch(window.backendUrl + '/api/additional-services/' + additionalId, {
                    method: 'GET',
                    headers: {
                        'Authorization': `Bearer ${sessioStorage.getItem('token')}`,
                        'Accept': 'application/json',
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        const additionalData = data.data;
                        console.log("Additional data loaded:", additionalData);

                        // Populate form fields
                        document.getElementById('additional_id').value = additionalData.additional_id;
                        document.getElementById('additional_name').value = additionalData.additional_name;
                        document.getElementById('additional_service_category_id').value = additionalData
                            .additional_service_category_id;

                        // Update dropdown display
                        const dropdownButton = document.querySelector('#categoryDropdown span');
                        dropdownButton.textContent = additionalData.additional_service_category_name;
                        dropdownButton.style.color = "#212529"; // Update to black text
                    } else {
                        console.error("Failed to fetch additional data:", data.message);
                        Swal.fire({
                            title: "Error!",
                            text: "Gagal mengambil data additional. " + data.message,
                            icon: "error",
                            confirmButtonText: "OK"
                        });
                    }
                })
                .catch(error => {
                    console.error('Error fetching additional data:', error);
                    Swal.fire({
                        title: "Error!",
                        text: "Terjadi kesalahan. Silakan coba lagi nanti.",
                        icon: "error",
                        confirmButtonText: "OK"
                    });
                });
        }
    </script>

    <!-- Form Submission Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const formMain = document.querySelector('#form-main');
            const submitButton = document.querySelector('#submitButton');

            if (submitButton) {
                submitButton.addEventListener('click', function() {
                    console.log("Submit button clicked"); // Debugging log
                    submitForm(); // Panggil fungsi submitForm
                });
            } else {
                console.error("Submit button not found."); // Debugging log jika tombol tidak ditemukan
            }

            function submitForm() {
                if (!formMain) {
                    console.error("Form with ID 'form-main' not found."); // Debugging log
                    return;
                }

                // Basic validation
                const additionalId = document.getElementById('additional_id').value;
                const additionalName = document.getElementById('additional_name').value;
                const categoryId = document.getElementById('additional_service_category_id').value;

                if (!additionalName) {
                    Swal.fire({
                        title: "Peringatan!",
                        text: "Nama additional harus diisi",
                        icon: "warning",
                        confirmButtonText: "OK"
                    });
                    return;
                }

                if (!categoryId) {
                    Swal.fire({
                        title: "Peringatan!",
                        text: "Kategori additional harus dipilih",
                        icon: "warning",
                        confirmButtonText: "OK"
                    });
                    return;
                }

                const formData = new FormData(formMain);

                // Log all formData values for debugging
                for (let [key, value] of formData.entries()) {
                    console.log(`${key}:`, value);
                }

                // Mengambil instance Dropzone dan menambahkan file yang diupload ke FormData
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
                const removeImageInputs = document.querySelectorAll('input[name="remove_image_ids[]"]');
                removeImageInputs.forEach(input => {
                    const imageIds = input.value.split(',').filter(id => id.trim() !== '');
                    imageIds.forEach(id => {
                        formData.append("remove_image_ids[]", id);
                    });
                });


                // Menambahkan CSRF token (untuk Laravel)
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                if (csrfToken) {
                    formData.append('_token', csrfToken);
                }

                // Tambahkan method override untuk PUT
                formData.append('_method', 'PUT');

                // Log informasi request
                console.log("Sending request to:", window.backendUrl + '/api/additional-services/' + additionalId);
                console.log("With authorization:", sessioStorage.getItem('token') ? "Bearer token present" :
                    "No token!");

                // Melakukan request dengan fetch
                fetch(window.backendUrl + '/api/additional-services/' + additionalId, {
                        method: 'POST', // Tetap menggunakan POST tapi dengan _method=PUT
                        headers: {
                            'Authorization': `Bearer ${sessioStorage.getItem('token')}`,
                            'Accept': 'application/json',
                            // Jangan set Content-Type karena FormData akan otomatis menyetelnya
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
                                text: "Additional berhasil diperbarui.",
                                icon: "success",
                                confirmButtonText: "OK"
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href =
                                    "{{ url('admin/additionals') }}"; // Redirect to additional services list
                                }
                            });
                        } else {
                            console.error('API returned error:', data);
                            Swal.fire({
                                title: "Gagal!",
                                text: data.message || "Terjadi kesalahan saat menyimpan data.",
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
        });
    </script>
@endsection
