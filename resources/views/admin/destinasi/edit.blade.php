@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Destinasi" pageSubtitle="Tambah Destinasi" />

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <form class="row forms-sample" id="form-main">
                        <div class="col-lg-4 mb-3">
                            <label for="destination_name" class="form-label"><strong>Nama Destinasi</strong></label>
                            <input type="text" class="form-control border-2" id="destination_name" name="destination_name"
                                placeholder="Masukkan nama destinasi">
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="category" class="form-label"><strong>Provinsi</strong></label>
                            <div class="dropdown custom-dropdown custom">
                                <button class="dropdown-toggle" type="button" id="provinceDropdown"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="placeholder" style="color: #adb5bd">Pilih Provinsi</span>
                                </button>
                                <ul class="dropdown-menu w-100" aria-labelledby="provinceDropdown">
                                    <li><a class="dropdown-item" data-value="open_trip">Malang</a></li>
                                    <li><a class="dropdown-item" data-value="private_trip">Surabaya</a></li>
                                </ul>
                                <input type="hidden" name="province_name" id="province">
                            </div>
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="type" class="form-label"><strong>Kota</strong></label>
                            <div class="dropdown custom-dropdown custom">
                                <button class="dropdown-toggle" type="button" id="citiesDropdown" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <span class="placeholder" style="color: #adb5bd">Pilih Kota</span>
                                </button>
                                <ul class="dropdown-menu w-100" aria-labelledby="citiesDropdown">
                                    <li><a class="dropdown-item" data-value="Limited">Jawa Timur</a></li>
                                    <li><a class="dropdown-item" data-value="Reguler">Jawa Barat</a></li>
                                </ul>
                                <input type="hidden" name="city_name" id="city">
                            </div>
                        </div>
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                const provinceDropdown = document.getElementById('provinceDropdown');
                                const cityDropdown = document.getElementById('citiesDropdown');
                                const provinceInput = document.getElementById('province');
                                const cityInput = document.getElementById('city');
                        
                                // Fetch provinces on load
                                fetch("https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json")
                                    .then(res => res.json())
                                    .then(data => {
                                        const provinceMenu = provinceDropdown.nextElementSibling; // Dropdown menu
                                        provinceMenu.innerHTML = ''; // Clear existing options
                        
                                        data.forEach(province => {
                                            const li = document.createElement('li');
                                            const a = document.createElement('a');
                                            a.className = 'dropdown-item';
                                            a.textContent = province.name;
                                            a.dataset.value = province.name; // Store province ID
                                            li.appendChild(a);
                                            provinceMenu.appendChild(li);
                        
                                            // Add click event to select province
                                            a.addEventListener('click', function () {
                                                provinceInput.value = province.name; // Set hidden input value
                                                provinceDropdown.querySelector('.placeholder').textContent = province.name;
                                                provinceDropdown.querySelector('.placeholder').style.color = '#000'; // Change text color to black
                        
                                                // Clear and fetch cities for the selected province
                                                cityInput.value = '';
                                                cityDropdown.querySelector('.placeholder').textContent = 'Pilih Kota';
                                                fetchCities(province.id);
                                            });
                                        });
                                    });
                        
                                // Fetch cities when a province is selected
                                function fetchCities(provinceId) {
                                    fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${provinceId}.json`)
                                        .then(res => res.json())
                                        .then(data => {
                                            const cityMenu = cityDropdown.nextElementSibling; // Dropdown menu
                                            cityMenu.innerHTML = ''; // Clear existing options
                        
                                            data.forEach(city => {
                                                const li = document.createElement('li');
                                                const a = document.createElement('a');
                                                a.className = 'dropdown-item';
                                                a.textContent = city.name;
                                                a.dataset.value = city.name; // Store city ID
                                                li.appendChild(a);
                                                cityMenu.appendChild(li);
                        
                                                // Add click event to select city
                                                a.addEventListener('click', function () {
                                                    cityInput.value = city.name; // Set hidden input value
                                                    cityDropdown.querySelector('.placeholder').textContent = city.name;
                                                    cityDropdown.querySelector('.placeholder').style.color = '#000'; // Change text color to black
                                                });
                                            });
                                        });
                                }
                            });
                        </script>
                        <div class="col-lg-12 mb-3">
                            <label class="form-label"><strong>Deskripsi Destinasi</strong></label>
                            <textarea class="form-control border-2 text-editor" id="destination_description" name="destination_description"></textarea>
                        </div>
                    </form>
                    <div class="col-md-12">
                        <label class="form-label"><strong>Unggah Gambar Thumbnail <span style="color: red">*</span></strong></label>
                        <form action="" class="dropzone example-dropzone dz-clickable mb-4" data-field-name="thumbnail" data-multiple="false" data-image="true">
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
                        <label class="form-label"><strong>Unggah Gambar Destinasi <span style="color: red">*</span></strong></label>
                        <form action="" class="dropzone example-dropzone dz-clickable mb-4" data-field-name="images[]" data-multiple="true" data-image="true">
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
        window.backendUrl = "{{ config('app.backendUrl') }}";
        document.addEventListener("DOMContentLoaded", function() {
            const destinationId = window.location.pathname.split("/").pop();
            const formMain = document.querySelector('#form-main');

            // Fetch destination data
            fetch(`${window.backendUrl}/api/destinations/${destinationId}`, {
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
                        console.log("Fetched destination data:", data);
                        const destinationData = data.data;
                        console.log("Destination Data:", destinationData.province_name);
                        // Populate form fields
                        document.getElementById('destination_name').value = destinationData.destination_name || '';
                        document.getElementById('province').value = destinationData.province_name || '';
                        document.getElementById('city').value = destinationData.city_name || '';
                        document.getElementById('destination_description').value = destinationData.destination_description || '';

                        // Update dropdown placeholders
                        const provinceDropdown = document.getElementById('provinceDropdown');
                        const cityDropdown = document.getElementById('citiesDropdown');
                        if (destinationData.province_name) {
                            provinceDropdown.querySelector('.placeholder').textContent = destinationData.province_name;
                            provinceDropdown.querySelector('.placeholder').style.color = '#000';
                        }
                        if (destinationData.city_name) {
                            cityDropdown.querySelector('.placeholder').textContent = destinationData.city_name;
                            cityDropdown.querySelector('.placeholder').style.color = '#000';
                        }

                        const editorInstance = editorInstances['destination_description'];
                        if (editorInstance) {
                            editorInstance.setData(destinationData.destination_description);
                        } else {
                            console.warn('CKEditor instance not found for destination description');
                        }
                    } else {
                        console.error("Failed to fetch destination data:", data.message);
                    }
                })
                .catch(error => {
                    console.error("Error fetching destination data:", error);
                });
        });
    </script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const formMain = document.querySelector('#form-main');
        const submitButton = document.querySelector('.btn-primary');
        const backendUrl = "{{ config('app.backendUrl') }}"; // backendUrl langsung didefinisikan
    
        if (submitButton) {
            submitButton.addEventListener('click', function(e) {
                e.preventDefault();
                console.log("Submit button clicked");
                submitForm();
            });
        } else {
            console.error("Submit button not found.");
        }
    
        async function submitForm() {
            if (!formMain) {
                console.error("Form #form-main not found.");
                return;
            }
    
            const editorElement = document.querySelector('#destination_description');
            if (editorElement) {
                // Cek CKEditor instance dengan cara resmi
                const editorInstance = editorElement.ckeditorInstance || editorElement.editorInstance || window.CKEDITOR?.instances?.destination_description;
                if (editorInstance) {
                    editorElement.value = editorInstance.getData();
                }
            }
    
            const formData = new FormData(formMain);
    
            try {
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
            } catch (dropzoneError) {
                console.warn("Dropzone not initialized or not found:", dropzoneError);
            }
    
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (csrfToken) {
                formData.append('_token', csrfToken);
            }
    
            const destinationId = window.location.pathname.split("/").pop();
    
            try {
                const response = await fetch(`${backendUrl}/api/destinations/${destinationId}`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                        'X-HTTP-Method-Override': 'PUT',
                        'Accept': 'application/json',
                        // Jangan pakai 'Content-Type' karena FormData otomatis set multipart/form-data
                    },
                    body: formData
                });
    
                const responseData = await response.json();
    
                if (!response.ok) {
                    throw new Error(responseData.message || 'Gagal menyimpan data');
                }
    
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data berhasil disimpan!',
                }).then(() => {
                    window.location.href = '/admin/destinations';
                });
    
            } catch (error) {
                console.error('Error during fetch:', error);
                let errorMessage = error.message || 'Terjadi kesalahan saat menyimpan data';
    
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    html: errorMessage,
                });
            }
        }
    });
    </script>
    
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
@endsection
