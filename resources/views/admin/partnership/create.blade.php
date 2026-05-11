@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Partnership" pageSubtitle="Tambah Partner" />
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <form id="form-main" class="row forms-sample">
                        <div class="col-lg-12 mb-3">
                            <label for="partnership_name" class="form-label"><strong>Nama Perusahaan <span style="color: red">*</span></strong></label>
                            <input type="text" class="form-control border border-2" id="partnership_name" name="partnership_name" placeholder="Masukkan nama perusahaan">
                        </div>
                    </form>
                    <label class="form-label"><strong>Logo Perusahaan <span style="color: red">*</span></strong></label>
                    <div class="row">
                        <div class="col-md-12">
                            <form action="" class="dropzone example-dropzone dz-clickable mb-4" data-field-name="partnership_logo" data-multiple="false" data-image="true">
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
                        <button type="button" id="submitButton" class="btn btn-primary" style="background-color: #dbffec;color: #0eb369; border-color: #dbffec">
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
        document.addEventListener("DOMContentLoaded", function() {
            window.backendUrl = "{{ config('app.backendUrl') }}";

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
                const partnershipName = document.getElementById('partnership_name').value;

                if (!partnershipName) {
                    Swal.fire({
                        title: "Peringatan!",
                        text: "Nama perusahaan harus diisi",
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

                // Menambahkan CSRF token (untuk Laravel)
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                if (csrfToken) {
                    formData.append('_token', csrfToken);
                }

                // Log informasi request
                console.log("Sending request to:", window.backendUrl + '/api/partnerships');
                console.log("With authorization:", sessionStorage.getItem('token') ? "Bearer token present" : "No token!");

                // Melakukan request dengan fetch
                fetch(window.backendUrl + '/api/partnerships', {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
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
                            text: "Partnership berhasil ditambahkan.",
                            icon: "success",
                            confirmButtonText: "OK"
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "{{ url('admin/partnerships') }}"; // Redirect to partnership list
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

            // Back button functionality
            document.getElementById('kembali').addEventListener('click', function() {
                window.history.back();
            });
        });
    </script>

    {{-- Validasi Unggah Gambar dan Thumbnail --}}
    <x-dropzone />
@endsection
