@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Galery" pageSubtitle="Tambah Galery" />
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <form class="row forms-sample">
                        <div class="col-lg-6 mb-3">
                            <label class="form-label"><strong>Pilih Destinasi <span
                                        style="color: red">*</span></strong></label>
                            <div class="dropdown custom-dropdown custom">
                                <button class="dropdown-toggle" type="button" id="destinationDropdown"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <span style="color: #adb5bd">Pilih Destinasi...</span>
                                </button>
                                <ul class="dropdown-menu w-100" aria-labelledby="destinationDropdown">
                                    <!-- Akan diisi lewat JavaScript -->
                                </ul>
                                <input type="hidden" name="destination_id" id="destination_id">
                            </div>
                        </div>

                        <script>
                            document.addEventListener("DOMContentLoaded", function() {
                                const fetchDestinations = async () => {
                                    try {
                                        const response = await fetch(window.backendUrl + '/api/destinations', {
                                            method: 'GET',
                                            headers: {
                                                'Authorization': 'Bearer ' + sessionStorage.getItem('token'),
                                                'Accept': 'application/json',
                                            }
                                        });

                                        if (!response.ok) {
                                            throw new Error(`HTTP error! status: ${response.status}`);
                                        }

                                        const data = await response.json();
                                        console.log("Fetched destinations:", data);

                                        const destinations = data.data;
                                        const dropdownContainer = document.querySelector(
                                            '.dropdown-menu[aria-labelledby="destinationDropdown"]');
                                        dropdownContainer.innerHTML = ''; // Clear existing items

                                        destinations.forEach(destination => {
                                            const listItem = document.createElement('li');
                                            const link = document.createElement('a');
                                            link.className = 'dropdown-item';
                                            link.setAttribute('data-value', destination.destination_id);
                                            link.textContent = destination.destination_name;

                                            link.addEventListener('click', function(e) {
                                                e.preventDefault();
                                                const dropdownButton = document.querySelector(
                                                    '#destinationDropdown span');
                                                const hiddenInput = document.querySelector(
                                                    'input[name="destination_id"]'
                                                );
                                                dropdownButton.textContent = destination.destination_name;
                                                dropdownButton.style.color =
                                                    "#212529"; // Change text color to black
                                                hiddenInput.value = destination.destination_id;
                                            });

                                            listItem.appendChild(link);
                                            dropdownContainer.appendChild(listItem);
                                        });
                                    } catch (error) {
                                        console.error("Error fetching destinations:", error);
                                    }
                                };

                                fetchDestinations();
                            });
                        </script>
                    </form>
                    <div class="col-md-12">
                        <label class="form-label"><strong>Unggah Gambar<span style="color: red">*</span></strong></label>
                        <form action="" class="dropzone example-dropzone dz-clickable mb-4" data-field-name="images[]"
                            data-multiple="true" data-image="true">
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
                    <div class="col-md-12">
                        <label class="form-label"><strong>Unggah Video <span style="color: red">*</span></strong></label>
                        <form action="" class="dropzone example-dropzone dz-clickable mb-4"
                            data-field-name="gallery_video" data-multiple="false" data-image="false">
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
            const galleryId = window.location.pathname.split("/").pop();
            fetch(`${window.backendUrl}/api/galleries/${galleryId}`, {
                method: 'GET',
                headers: {
                    'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data) {
                    console.log("Fetched gallery data:", data);
                    // Populate destination dropdown
                    const destinationDropdown = document.querySelector('#destinationDropdown span');
                    const hiddenInput = document.querySelector('input[name="destination_id"]');
                    destinationDropdown.textContent = data.data.destinations.destination_name;
                    destinationDropdown.style.color = '#212529';
                    hiddenInput.value = data.data.destinations.destination_id;

                }
            })
            .catch(error => {
                console.error('Error fetching gallery data:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Gagal mengambil data galeri: ' + error.message,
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
                const removeImageInputs = document.querySelectorAll('input[name="remove_image_ids[]"]');
                removeImageInputs.forEach(input => {
                    const imageIds = input.value.split(',').filter(id => id.trim() !== '');
                    imageIds.forEach(id => {
                        formData.append("remove_image_ids[]", id);
                    });
                });

                // Log formData contents
                for (let [key, value] of formData.entries()) {
                    console.log(`${key}: ${value}`);
                }
                const galleryId = window.location.pathname.split("/").pop();

                fetch(`${window.backendUrl}/api/galleries/${galleryId}`, {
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
                            throw new Error(data.message || "Terjadi kesalahan saat menyimpan data.");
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
                            window.location.href = "{{ url('admin/galleries') }}";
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
