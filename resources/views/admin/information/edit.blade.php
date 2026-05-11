@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Informasi" pageSubtitle="Tambah Artikel" />
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <form class="row forms-sample">
                        <div class="col-lg-6 mb-3">
                            <label for="package_name" class="form-label"><strong>Judul Artikel</strong></label>
                            <input type="text" class="form-control border border-2" id="title" name="title"
                                placeholder="Masukkan judul package">
                        </div>

                        <div class="col-lg-6 mb-3">
                            <label for="type" class="form-label"><strong>Tipe Artikel</strong></label>
                            <div class="dropdown custom-dropdown custom">
                                <button class="dropdown-toggle" type="button" id="TipeDropdown" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <span class="placeholder" style="color: #adb5bd">Pilih Tipe</span>
                                </button>
                                <ul class="dropdown-menu w-100" id="typeDropdownMenu" aria-labelledby="TipeDropdown">
                                    <!-- Options will be dynamically populated -->
                                </ul>
                                <input type="hidden" name="information_type_id" id="information_type_id">
                            </div>
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', async function() {
                                const typeDropdownMenu = document.getElementById('typeDropdownMenu');
                                const informationTypeInput = document.getElementById('information_type_id');
                                const placeholder = document.querySelector('#TipeDropdown .placeholder');

                                try {
                                    const response = await fetch(window.backendUrl + '/api/information-types', {
                                        method: 'GET',
                                        headers: {
                                            'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                                            'Accept': 'application/json'
                                        }
                                    });

                                    if (response.ok) {
                                        const data = await response.json();
                                        console.log('Fetched information types:', data);

                                        typeDropdownMenu.innerHTML = ''; // Clear existing options

                                        data.data.forEach(type => {
                                            const listItem = document.createElement('li');
                                            const link = document.createElement('a');
                                            link.className = 'dropdown-item';
                                            link.textContent = type.information_type_name;
                                            link.dataset.value = type.id;

                                            link.addEventListener('click', function() {
                                                placeholder.textContent = type.information_type_name;
                                                placeholder.style.color = '#000';
                                                informationTypeInput.value = type.information_type_id;
                                            });

                                            listItem.appendChild(link);
                                            typeDropdownMenu.appendChild(listItem);
                                        });
                                    } else {
                                        console.error('Failed to fetch information types:', response.statusText);
                                    }
                                } catch (error) {
                                    console.error('Error fetching information types:', error);
                                }
                            });
                        </script>

                        <div class="col-lg-6 mb-3">
                            <label for="package_name" class="form-label"><strong>Penulis</strong></label>
                            <input type="text" class="form-control border border-2" id="writer" name="writer"
                                placeholder="Masukkan judul package">
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label for="package_name" class="form-label"><strong>Referensi</strong></label>
                            <input type="text" class="form-control border border-2" id="references" name="references"
                                placeholder="Masukkan judul package">
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label><strong>Deskripsi</strong></label>
                            <textarea class="form-control border border-2 text-editor" name="description" id="description"></textarea>
                        </div>
                    </form>
                    <div class="col-md-12">
                        <label class="form-label"><strong>Unggah Gambar Thumbnail <span
                                    style="color: red">*</span></strong></label>
                        <form action="" class="dropzone example-dropzone dz-clickable mb-4" data-field-name="thumbnail"
                            data-multiple="false" data-image="true">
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
                        <label class="form-label"><strong>Unggah Gambar Informasi <span
                                    style="color: red">*</span></strong></label>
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
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary" id="submitButton"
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
        // Add click functionality to the upload area
        document.addEventListener('DOMContentLoaded', function() {
            // Back button functionality
            document.getElementById('kembali').addEventListener('click', function() {
                window.history.back();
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

            // Fetch and populate form data
            const informationId = window.location.pathname.split("/").pop();
            fetch(`${window.backendUrl}/api/informations/${informationId}`, {
                method: 'GET',
                headers: {
                    'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data) {
                    // Populate title
                    document.getElementById('title').value = data.data.title;

                    
                    // Populate type dropdown
                    const typeDropdownPlaceholder = document.querySelector('#TipeDropdown .placeholder');
                    const informationTypeInput = document.getElementById('information_type_id');
                    if (Array.isArray(data.data.types)) {
                        data.data.types.forEach(type => {
                            if (type.id === data.data.information_type_id) {
                                typeDropdownPlaceholder.textContent = type.information_type_name;
                                informationTypeInput.value = type.information_type_id;
                                console.log('Selected type:', type.information_type_name);
                                console.log('Selected type:', type.information_type_id);
                                
                            }
                        });
                    }
                    typeDropdownPlaceholder.style.color = '#000';

                    // Populate writer
                    document.getElementById('writer').value = data.data.writer;

                    // Populate references
                    document.getElementById('references').value = data.data.references;

                    // Populate description
                    document.getElementById('description').value = data.data.description;
                    // Populate package description
                    const editorInstance = editorInstances['description'];
                        if (editorInstance) {
                            editorInstance.setData(data.data.description);
                        } else {
                            console.warn('CKEditor instance not found for package_description');
                        }
                }
            })
            .catch(error => {
                console.error('Error fetching information data:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Gagal mengambil data informasi: ' + error.message,
                });
            });

            // Async form submission
            const form = document.querySelector('.forms-sample');
            const submitButton = document.querySelector('#submitButton');

            if (submitButton) {
                submitButton.addEventListener('click', function(event) {
                    event.preventDefault(); // Prevent default form submission
                    console.log("Submit button clicked"); // Debugging log
                    submitForm(); // Call the submitForm function
                });
            } else {
                console.error("Submit button not found."); // Debugging log if the button is not found
            }

            function submitForm() {
                if (!form) {
                    console.error("Form not found."); // Debugging log
                    return;
                }

                const formData = new FormData(form);

                // Handle Dropzone files
                const dropzoneElements = document.querySelectorAll('.example-dropzone');
                dropzoneElements.forEach((dropzoneElement) => {
                    const fieldName = dropzoneElement.getAttribute('data-field-name');
                    if (!fieldName) {
                        console.warn("Dropzone element is missing 'data-field-name' attribute.");
                        return;
                    }

                    const myDropzone = Dropzone.forElement(dropzoneElement);
                    myDropzone.files.forEach(file => {
                        formData.append(fieldName, file);
                    });
                });

                // Log formData contents for debugging
                for (let [key, value] of formData.entries()) {
                    console.log(`${key}: ${value}`);
                }

                const informationId = window.location.pathname.split("/").pop();
                console.log("Information ID:", informationId); // Debugging log
                // Submit the form data via fetch
                fetch(`${window.backendUrl}/api/informations/${informationId}`, {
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
                            window.location.href = "{{ url('admin/informations') }}";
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
