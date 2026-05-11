@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Galery" pageSubtitle="Tambah Galery" />
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <form class="row forms-sample">
                        <div class="col-lg-6 mb-3" id="packageNameContainer">
                            <label for="carousel_title" class="form-label"><strong>Title<span
                                        style="color: red">*</span></strong></label>
                            <input type="text" class="form-control border border-2" id="carousel_title"
                                name="carousel_title" placeholder="Masukkan judul package">
                        </div>
                        <div class="col-lg-6 mb-3" id="packageNameContainer">
                            <label for="carousel_subtitle" class="form-label"><strong>Subtitle<span
                                        style="color: red">*</span></strong></label>
                            <input type="text" class="form-control border border-2" id="carousel_subtitle"
                                name="carousel_subtitle" placeholder="Masukkan judul package">
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label class="form-label"><strong>Deskripsi<span style="color: red">*</span></strong></label>
                            <textarea class="form-control border border-2 text-editor" name="carousel_description" id="carousel_description"></textarea>
                        </div>
                    </form>
                    <div class="col-md-12">
                        <label class="form-label"><strong>Unggah Gambar<span style="color: red">*</span></strong></label>
                        <form action="" class="dropzone example-dropzone dz-clickable mb-4"
                            data-field-name="carousel_image" data-multiple="false" data-image="true">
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
                        <button type="submit" class="btn btn-primary" id="submitButton"
                            style="background-color: #dbffec;color: #0eb369; border-color: #dbffec">
                            <span><strong>Simpan</strong></span>
                        </button>
                    </div>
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
            // Back button functionality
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
            // Back button functionality
            document.getElementById('kembali').addEventListener('click', function() {
                window.history.back();
            });

            // Fetch and populate form data
            const carouselId = window.location.pathname.split("/").pop();
            fetch(`${window.backendUrl}/api/carousels/${carouselId}`, {
                    method: 'GET',
                    headers: {
                        'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                        'Accept': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        console.log("Fetched carousel data:", data);
                        const carouselData = data.data;

                        document.getElementById('carousel_title').value = carouselData.carousel_title;
                        document.getElementById('carousel_subtitle').value = carouselData.carousel_subtitle;
                        // Populate package description
                        const editorInstance = editorInstances['carousel_description'];
                        if (editorInstance) {
                            editorInstance.setData(carouselData.carousel_description);
                        } else {
                            console.warn('CKEditor instance not found for package_description');
                        }

                    }
                })
                .catch(error => {
                    console.error('Error fetching carousel data:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Gagal mengambil data carousel: ' + error.message,
                    });
                });
        });
    </script>
    <script>
        window.backendUrl = "{{ config('app.backendUrl') }}";
        document.addEventListener('DOMContentLoaded', function() {
            // Back button functionality
            document.getElementById('kembali').addEventListener('click', function() {
                window.history.back();
            });

            const submitButton = document.getElementById('submitButton');
            if (submitButton) {
                submitButton.addEventListener('click', function(event) {
                    event.preventDefault();
                    console.log("Submit button clicked"); // Debugging log
                    submitForm(); // Panggil fungsi submitForm
                });
            } else {
                console.error("Submit button not found."); // Debugging log jika tombol tidak ditemukan
            }

            function submitForm() {
                const form = document.querySelector('.forms-sample');
                // Sync CKEditor data
                const editorEl = document.querySelector('#carousel_description');
                if (editorEl && editorEl.editorInstance) {
                    editorEl.value = editorEl.editorInstance.getData();
                }
                const formData = new FormData(form);


                form.addEventListener('submit', function(event) {
                    // Cari semua input dengan atribut data-value
                    const inputs = form.querySelectorAll('input[data-value]');

                    inputs.forEach(input => {
                        const dataValue = input.getAttribute('data-value');
                        if (dataValue) {
                            input.value = dataValue; // Ganti value dengan data-value
                        }
                    });

                    console.log("Updated input values with data-value before submission.");
                });

                const dropzoneElements = document.querySelectorAll('.example-dropzone');
                dropzoneElements.forEach((dropzoneElement) => {
                    const fieldName = dropzoneElement.getAttribute('data-field-name');
                    if (!fieldName) {
                        console.warn("Dropzone element is missing 'data-field-name' attribute.");
                        return;
                    }

                    const myDropzone = Dropzone.forElement(dropzoneElement);
                    myDropzone.getAcceptedFiles().forEach(file => {
                        formData.append(fieldName, file);
                    });
                });

                // Log formData contents
                for (let [key, value] of formData.entries()) {
                    console.log(`${key}: ${value}`);
                }
                const carouselId = window.location.pathname.split("/").pop();

                fetch(`${window.backendUrl}/api/carousels/${carouselId}`, {
                        method: 'POST',
                        headers: {
                            'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                            'X-HTTP-Method-Override': 'PUT',
                            'Accept': 'application/json',
                        },
                        body: formData
                    })
                    .then(response => {
                        if (response.ok) {
                            return response.json();
                        } else {
                            return response.json().then(data => {
                                throw new Error(data.message ||
                                    "Terjadi kesalahan saat menyimpan data.");
                            });
                        }
                    })
                    .then(data => {
                        Swal.fire({
                            title: "Berhasil!",
                            text: "Data telah ditambahkan.",
                            icon: "success",
                            confirmButtonText: "OK"
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "{{ url('admin/carousels') }}";
                            }
                        });
                    })
                    .catch(error => {
                        Swal.fire({
                            title: "Gagal!",
                            text: error.message,
                            icon: "error",
                            confirmButtonText: "OK"
                        });
                    });
            }
        });
    </script>
@endsection
