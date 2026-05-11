@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Package" pageSubtitle="Edit Package" />

    <!-- Page Content Starts -->
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <form class="row forms-sample" id="form-main">
                        <div class="col-lg-6 mb-3" id="packageNameContainer">
                            <label for="package_name" class="form-label"><strong>Judul Package</strong></label>
                            <input type="text" class="form-control border border-2" id="package_name" name="package_name"
                                placeholder="Masukkan judul package">
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label for="type" class="form-label"><strong>Tipe Package</strong></label>
                            <div class="dropdown custom-dropdown custom">
                                <button class="dropdown-toggle" type="button" id="typeDropdown" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <span class="placeholder" style="color: #adb5bd">Pilih Tipe</span>
                                </button>
                                <ul class="dropdown-menu w-100" aria-labelledby="typeDropdown">
                                    <li><a class="dropdown-item type-item" data-value="Limited">Limited Trip</a></li>
                                    <li><a class="dropdown-item type-item" data-value="Regular">Reguler Trip</a></li>
                                </ul>
                                <input type="hidden" name="package_type" id="package_type">
                            </div>
                        </div>
                        <div class="col-lg-6 mb-3" id="dateRangeContainer" style="display: none;">
                            <label for="daterange" class="form-label"><strong>Tanggal Mulai - Selesai</strong></label>
                            <div class="input-group">
                                <input type="text" class="form-control border border-2 bg-white" name="daterange"
                                    id="daterange" placeholder="Pilih rentang tanggal">
                                <span class="input-group-text input-group-addon"><i data-feather="calendar"></i></span>
                            </div>
                        </div>
                        <script>
                            document.addEventListener("DOMContentLoaded", function() {
                                const typeDropdown = document.getElementById('typeDropdown');
                                const dateRangeContainer = document.getElementById('dateRangeContainer');
                                const typeInput = document.getElementById('package_type');
                                const packageNameContainer = document.getElementById('packageNameContainer');

                                document.querySelectorAll('.type-item').forEach(item => {
                                    item.addEventListener('click', function(event) {
                                        event.preventDefault();
                                        const selectedType = this.getAttribute('data-value');
                                        typeDropdown.querySelector('.placeholder').textContent = this.textContent;
                                        typeDropdown.querySelector('.placeholder').style.color = "#212529";
                                        typeInput.value = selectedType;

                                        if (selectedType === 'Limited') {
                                            dateRangeContainer.style.display = 'block';
                                            packageNameContainer.classList.remove('col-lg-6');
                                            packageNameContainer.classList.add('col-lg-12');
                                        } else {
                                            dateRangeContainer.style.display = 'none';
                                            packageNameContainer.classList.remove('col-lg-12');
                                            packageNameContainer.classList.add('col-lg-6');
                                        }
                                    });
                                });
                            });
                        </script>

                        <input type="hidden" id="start_date" name="available_from">
                        <input type="hidden" id="end_date" name="available_until">
                        <input type="hidden" id="package_status" name="package_status" value="Enabled">

                        <div class="col-lg-6 mb-3">
                            <label for="duration" class="form-label"><strong>Durasi Trip</strong></label>
                            <input type="text" class="form-control border border-2" id="trip_duration"
                                name="trip_duration" autocomplete="off"
                                placeholder="Masukkan durasi trip (contoh: 3 hari 2 malam)">
                        </div>

                        <div class="col-lg-6 mb-3">
                            <label for="category" class="form-label"><strong>Kategori Package</strong></label>
                            <div class="dropdown custom-dropdown custom">
                                <button class="dropdown-toggle" type="button" id="categoryDropdown"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="placeholder" style="color: #adb5bd">Pilih Kategori</span>
                                </button>
                                <ul class="dropdown-menu w-100" aria-labelledby="categoryDropdown">
                                    <li><a class="dropdown-item category-item" data-value="Open Trip">Open Trip</a></li>
                                    <li><a class="dropdown-item category-item" data-value="Private Trip">Private Trip</a>
                                    </li>
                                </ul>
                                <input type="hidden" name="package_category" id="package_category">
                            </div>
                        </div>
                        <script>
                            document.querySelectorAll('.category-item').forEach(item => {
                                item.addEventListener('click', function(event) {
                                    event.preventDefault();
                                    const dropdown = document.getElementById('categoryDropdown');
                                    const span = dropdown.querySelector('.placeholder');
                                    const hiddenInput = document.getElementById('package_category');
                                    span.textContent = this.textContent;
                                    span.style.color = "#212529"; // Change text color to black
                                    hiddenInput.value = this.getAttribute('data-value');
                                });
                            });

                            document.querySelectorAll('.type-item').forEach(item => {
                                item.addEventListener('click', function(event) {
                                    event.preventDefault();
                                    const dropdown = document.getElementById('typeDropdown');
                                    const span = dropdown.querySelector('.placeholder');
                                    const hiddenInput = document.getElementById('package_type');
                                    span.textContent = this.textContent;
                                    span.style.color = "#212529"; // Change text color to black
                                    hiddenInput.value = this.getAttribute('data-value');
                                });
                            });
                        </script>

                        <!-- Amenities -->
                        <div class="col-lg-12">
                            <label for="" class="form-label"><strong>Amenities</strong></label>
                        </div>
                        <div class="container col-lg-6">
                            <label>Include</label>
                            <div class="custom-multi-select border border-2">
                                <div class="multi-select-wrapper">
                                    <div class="selectedItems">
                                        <!-- Badge yang dipilih akan muncul di sini -->
                                    </div>
                                    <input type="text" class="multiSelectInput" readonly placeholder="Pilih Include">
                                </div>
                                <span class="chevron-icon"></span>
                                <div class="dropdown-menu multiSelectDropdown" id="amenities_include">
                                    <a class="dropdown-item select-all">Pilih Semua</a>
                                </div>
                            </div>
                        </div>

                        <div class="container col-lg-6 mb-3">
                            <label>Exclude</label>
                            <div class="custom-multi-select border border-2">
                                <div class="multi-select-wrapper">
                                    <div class="selectedItems">
                                        <!-- Badge yang dipilih akan muncul di sini -->
                                    </div>
                                    <input type="text" class="multiSelectInput" readonly placeholder="Exclude">
                                </div>
                                <span class="chevron-icon"></span>
                                <div class="dropdown-menu multiSelectDropdown" id="amenities_exclude">
                                    <a class="dropdown-item select-all">Pilih Semua</a>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="amenity_ids[]" id="inputAmenities">
                        <script>
                            document.addEventListener("DOMContentLoaded", function() {
                                const fetchData = async () => {
                                    try {
                                        const response = await fetch(window.backendUrl + '/api/amenities', {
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
                                        console.log("Fetched data:", data.data);

                                        const amenities = data.data;

                                        const dropdownInclude = document.getElementById('amenities_include');
                                        const dropdownExclude = document.getElementById('amenities_exclude');

                                        const includeContainer = dropdownInclude.closest('.custom-multi-select');
                                        const excludeContainer = dropdownExclude.closest('.custom-multi-select');

                                        dropdownInclude.innerHTML = '<a class="dropdown-item select-all">Pilih Semua</a>';
                                        dropdownExclude.innerHTML = '<a class="dropdown-item select-all">Pilih Semua</a>';

                                        amenities.forEach(item => {
                                            const a = document.createElement('a');
                                            a.className = 'dropdown-item';
                                            a.setAttribute('data-value', item.amenity_id);
                                            a.setAttribute('data-name', item.amenity_name);
                                            a.textContent = item.amenity_name;

                                            if (item.amenity_type === 'Include') {
                                                a.addEventListener('click', function(e) {
                                                    e.preventDefault();
                                                    addBadge(item.amenity_name, item.amenity_id,
                                                        includeContainer); // Use addBadge from multi-select.js
                                                    updateInputValues(includeContainer, excludeContainer);
                                                    dropdownInclude.classList.remove("show");
                                                });
                                                dropdownInclude.appendChild(a);
                                            }

                                            if (item.amenity_type === 'Exclude') {
                                                a.addEventListener('click', function(e) {
                                                    e.preventDefault();
                                                    addBadge(item.amenity_name, item.amenity_id,
                                                        excludeContainer); // Use addBadge from multi-select.js
                                                    updateInputValues(includeContainer, excludeContainer);
                                                    dropdownExclude.classList.remove("show");
                                                });
                                                dropdownExclude.appendChild(a);
                                            }
                                        });

                                        // Event listener "Pilih Semua"
                                        const includeSelectAll = dropdownInclude.querySelector(".select-all");
                                        if (includeSelectAll) {
                                            includeSelectAll.addEventListener("click", function(e) {
                                                e.preventDefault();
                                                dropdownInclude.querySelectorAll(".dropdown-item:not(.select-all)")
                                                    .forEach(item => {
                                                        addBadge(item.getAttribute("data-name"), item.getAttribute(
                                                                "data-value"),
                                                            includeContainer); // Use addBadge from multi-select.js
                                                    });
                                                updateInputValues(includeContainer, excludeContainer);
                                                dropdownInclude.classList.remove("show");
                                            });
                                        }

                                        const excludeSelectAll = dropdownExclude.querySelector(".select-all");
                                        if (excludeSelectAll) {
                                            excludeSelectAll.addEventListener("click", function(e) {
                                                e.preventDefault();
                                                dropdownExclude.querySelectorAll(".dropdown-item:not(.select-all)")
                                                    .forEach(item => {
                                                        addBadge(item.getAttribute("data-name"), item.getAttribute(
                                                                "data-value"),
                                                            excludeContainer); // Use addBadge from multi-select.js
                                                    });
                                                updateInputValues(includeContainer, excludeContainer);
                                                dropdownExclude.classList.remove("show");
                                            });
                                        }

                                    } catch (error) {
                                        console.error("Error fetching data:", error);
                                    }
                                };

                                fetchData();

                                function updateInputValues(includeContainer, excludeContainer) {
                                    // Hapus dulu semua input lama
                                    const form = document.getElementById('form-main'); // ganti sesuai form-mu
                                    const oldInputs = form.querySelectorAll('input[name="amenity_ids[]"]');
                                    oldInputs.forEach(input => input.remove());

                                    const selectedInclude = includeContainer.querySelectorAll('.selectedItems .badge');
                                    const selectedExclude = excludeContainer.querySelectorAll('.selectedItems .badge');
                                    const values = [...selectedInclude, ...selectedExclude].map(badge => badge.dataset.value);

                                    values.forEach(val => {
                                        const hiddenInput = document.createElement('input');
                                        hiddenInput.type = 'hidden';
                                        hiddenInput.name = 'amenity_ids[]';
                                        hiddenInput.value = val;
                                        form.appendChild(hiddenInput);
                                    });

                                    console.log("Updated amenities input values:", values);
                                }
                            });
                        </script>


                        <!-- Harga -->
                        <div class="border p-3 rounded mb-3" id="hargaPackageContainer">
                            <label class="form-label mb-3"><strong>Harga Package</strong></label>
                            <div class="harga-package-item row mb-3">
                                <!-- Card Jumlah Orang -->
                                <div class="col-lg-4">
                                    <div class="card p-3">
                                        <h6><strong>Jumlah Orang</strong></h6>
                                        <div class="d-flex gap-2">
                                            <input type="number" class="form-control border border-2"
                                                name="prices[0][min_pax]" placeholder="Minimal">
                                            <input type="number" class="form-control border border-2"
                                                name="prices[0][max_pax]" placeholder="Maksimal">
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Harga Low Season -->
                                <div class="col-lg-4">
                                    <div class="card p-3">
                                        <h6><span style="color:green; font-weight: 800">Harga Low Season</span></h6>
                                        <div class="d-flex gap-2">
                                            <input type="number" class="form-control border border-2"
                                                name="prices[0][price_child_low_season]" placeholder="Anak-anak">
                                            <input type="number" class="form-control border border-2"
                                                name="prices[0][price_adult_low_season]" placeholder="Dewasa">
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Harga High Season -->
                                <div class="col-lg-4">
                                    <div class="card p-3">
                                        <h6><span style="color:red; font-weight: 800">Harga High Season</span></h6>
                                        <div class="d-flex gap-2">
                                            <input type="number" class="form-control border border-2"
                                                name="prices[0][price_child_high_season]" placeholder="Anak-anak">
                                            <input type="number" class="form-control border border-2"
                                                name="prices[0][price_adult_high_season]" placeholder="Dewasa">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end" id="hargaPackageButtonWrapper">
                                <button type="button" class="btn btn-sm btn-secondary mt-2"
                                    onclick="tambahHargaPackage()">
                                    <i class="link-icon" data-feather="plus"></i> Tambah Harga
                                </button>
                            </div>
                        </div>

                        <!-- Additional -->
                        <div class="border p-3 rounded mb-3" id="additionalContainer">
                            <label class="form-label mb-3"><strong>Additional</strong></label>
                            <div class="additional-item-row row mb-2">
                                <div class="col-lg-8 mb-3">
                                    <label>Nama Additional</label>
                                    <div class="dropdown custom-dropdown custom">
                                        <button class="dropdown-toggle" type="button" id="additionalDropdown"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <span style="color: #adb5bd">Pilih Additional...</span>
                                        </button>
                                        <ul class="dropdown-menu w-100" aria-labelledby="additionalDropdown">
                                        </ul>
                                        <input type="hidden" name="additional_services[0][additional_id]">
                                    </div>
                                </div>
                                <div class="col-lg-4 mb-3">
                                    <label>Harga Additional</label>
                                    <input type="text" class="form-control border border-2"
                                        name="additional_services[0][additional_price]" placeholder="Harga Additional">
                                </div>
                            </div>
                            <div class="text-end" id="additionalButtonWrapper">
                                <button type="button" class="btn btn-sm btn-secondary mt-2"
                                    onclick="tambahAdditional()"><i class="link-icon" data-feather="plus"></i>Tambah
                                    Additional</button>
                            </div>
                        </div>
                        <script>
                            let additionalServicesData = []; // Variabel global untuk menyimpan data tambahan

                            const populateDropdown = (dropdownContainer, data) => {
                                dropdownContainer.innerHTML = ''; // Kosongkan dropdown
                                data.forEach(service => {
                                    const listItem = document.createElement('li');
                                    const link = document.createElement('a');
                                    link.className = 'dropdown-item additional-item';
                                    link.setAttribute('data-value', service
                                        .additional_id); // Gunakan additional_id sebagai data-value
                                    link.textContent = service.additional_name;

                                    link.addEventListener('click', function(e) {
                                        e.preventDefault();
                                        const dropdownButton = dropdownContainer.closest('.custom-dropdown').querySelector(
                                            '.dropdown-toggle span');
                                        const hiddenInput = dropdownContainer.closest('.custom-dropdown').querySelector(
                                            'input[type="hidden"]');
                                        dropdownButton.textContent = service.additional_name;
                                        dropdownButton.style.color = "#212529"; // Ubah warna teks menjadi hitam
                                        hiddenInput.value = service
                                            .additional_id; // Set nilai hidden input ke additional_id
                                    });

                                    listItem.appendChild(link);
                                    dropdownContainer.appendChild(listItem);
                                });
                            };

                            document.addEventListener("DOMContentLoaded", function() {
                                const fetchAdditionalServices = async () => {
                                    try {
                                        const response = await fetch(window.backendUrl + '/api/additional-services', {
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
                                        additionalServicesData = data.data; // Simpan data ke variabel global
                                        console.log("Fetched additional services:", additionalServicesData);

                                        // Tambahkan data ke dropdown pertama (jika ada)
                                        const dropdownContainer = document.querySelector(
                                            '.dropdown-menu[aria-labelledby="additionalDropdown"]');
                                        if (dropdownContainer) {
                                            populateDropdown(dropdownContainer, additionalServicesData);
                                        }
                                    } catch (error) {
                                        console.error("Error fetching additional services:", error);
                                    }
                                };

                                fetchAdditionalServices();
                            });

                            function tambahAdditional() {
                                let container = document.getElementById('additionalContainer');
                                let buttonDiv = document.getElementById('additionalButtonWrapper');
                                let newRow = document.createElement('div');
                                newRow.classList.add('additional-item-row', 'row', 'mb-2');

                                // Dynamically calculate the index based on existing rows
                                let index = container.querySelectorAll('.additional-item-row').length;
                                console.log("Index for new additional item:", index);
                                newRow.innerHTML = `
                                <div class="col-lg-8 mb-3">
                                    <label>Nama Additional</label>
                                    <div class="dropdown custom-dropdown custom">
                                        <button class="dropdown-toggle" type="button" id="additionalDropdown-${index}" data-bs-toggle="dropdown" aria-expanded="false">
                                            <span style="color: #adb5bd">Pilih Additional...</span>
                                        </button>
                                        <ul class="dropdown-menu w-100" aria-labelledby="additionalDropdown-${index}">
                                        </ul>
                                        <input type="hidden" name="additional_services[${index}][additional_id]">
                                    </div>
                                </div>
                                <div class="col-lg-4 mb-3">
                                    <label>Harga Additional</label>
                                    <input type="text" class="form-control border border-2" name="additional_services[${index}][additional_price]" placeholder="Harga Additional">
                                </div>
                                <div class="col-lg-12 text-end">
                                    <button type="button" class="btn btn-danger btn-sm" onclick="hapusRow(this)">Hapus</button>
                                </div>
                            `;
                                container.insertBefore(newRow, buttonDiv);

                                // Populate the dropdown with fetched data
                                const dropdownContainer = newRow.querySelector(`.dropdown-menu[aria-labelledby="additionalDropdown-${index}"]`);
                                if (dropdownContainer) {
                                    populateDropdown(dropdownContainer, additionalServicesData);
                                }
                            }

                            function hapusRow(button) {
                                const row = button.closest('.row');
                                row.remove();

                                // Recalculate indices for all rows
                                const container = document.getElementById('additionalContainer');
                                const rows = container.querySelectorAll('.additional-item');
                                rows.forEach((row, newIndex) => {
                                    const dropdownButton = row.querySelector('.dropdown-toggle');
                                    const dropdownMenu = row.querySelector('.dropdown-menu');
                                    const hiddenInput = row.querySelector('input[type="hidden"]');
                                    const priceInput = row.querySelector('input[name^="additional_services"]');

                                    dropdownButton.id = `additionalDropdown-${newIndex}`;
                                    dropdownMenu.setAttribute('aria-labelledby', `additionalDropdown-${newIndex}`);
                                    hiddenInput.name = `additional_services[${newIndex}][additional_id]`;
                                    priceInput.name = `additional_services[${newIndex}][additional_price]`;
                                });
                            }
                        </script>
                        <!-- Submit Button -->

                        <!-- Itineraries -->
                        <h3 class="mb-3"><strong>Travel Plan</strong></h3>
                        <div class="border p-3 rounded mb-3" id="itinerariesContainer">
                            <h4 class="itinerary-title"><strong>Itinerary 1</strong></h4>
                            <div class="itinerary-plan mb-2">
                                <div class="opsi-itinerary rute-itinerary row mb-2">
                                    <div class="col-lg-4 mb-3">
                                        <label class="form-label"><strong>Opsi Itinerary</strong></label>
                                        <input type="text" class="form-control border border-2" value="Option A"
                                            data-value="Option A" name="itineraries[0][itinerary_name]">
                                    </div>
                                    <div class="col-lg-8 mb-3">
                                        <label class="form-label"><strong>Rute Itinerary</strong></label>
                                        <input type="text" class="form-control border border-2"
                                            name="itineraries[0][itinerary_description]"
                                            placeholder="Masukkan Rute Itinerary">
                                    </div>
                                </div>
                                <div class="drop-pickup row mb-2">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label"><strong>Drop Location</strong></label>
                                        <input type="text" class="form-control border border-2"
                                            name="itineraries[0][pickup_location]" placeholder="Masukkan Drop Location">
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label"><strong>Pick Up Location</strong></label>
                                        <input type="text" class="form-control border border-2"
                                            name="itineraries[0][drop_location]" placeholder="Masukkan Rute Itinerary">
                                    </div>
                                </div>
                                <label class="form-label mb-3"><strong>Detail Itinerary</strong></label>
                                <div class="border p-3 rounded mb-3 itineraries-detail-container">
                                    <div class="detail-itinerary row mb-2">
                                        <div class="col-lg-4 mb-3">
                                            <label class="form-label"><strong>Hari Itinerary</strong></label>
                                            <input type="text" class="form-control border border-2 itinerary-day-input"
                                                value="Day - 1" data-index="0" oninput="updateItineraryDay(this)">

                                            <!-- Input hidden yang dikirim -->
                                            <input type="hidden" name="itineraries[0][details][0][itinerary_detail_days]"
                                                id="itinerary-hidden-0" value="1">
                                        </div>
                                        <script>
                                            function updateItineraryDay(input) {
                                                const index = input.getAttribute('data-index');
                                                const hiddenInput = document.getElementById('itinerary-hidden-' + index);

                                                // Ambil angka dari input yang seperti "Day - 1"
                                                const match = input.value.match(/\d+/);
                                                if (match) {
                                                    hiddenInput.value = parseInt(match[0], 10);
                                                } else {
                                                    hiddenInput.value = ''; // Kosong kalau formatnya salah
                                                }
                                            }
                                        </script>
                                        <div class="col-lg-8 mb-3">
                                            <label class="form-label"><strong>Destinasi</strong></label>
                                            <div class="dropdown custom-dropdown custom">
                                                <button class="dropdown-toggle" type="button" id="destinationDropdown"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <span style="color: #adb5bd">Pilih Destinasi...</span>
                                                </button>
                                                <ul class="dropdown-menu w-100" aria-labelledby="destinationDropdown">
                                                    <!-- Akan diisi lewat JavaScript -->
                                                </ul>
                                                <input type="hidden" name="itineraries[0][details][0][destination_id]">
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
                                                                    'input[name="itineraries[0][details][0][destination_id]"]'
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

                                        <div class="col-lg-12">
                                            <label class="form-label"><strong>Deskripsi Itinerary</strong></label>
                                            <textarea class="form-control border border-2 text-editor"
                                                name="itineraries[0][details][0][itinerary_detail_description]"></textarea>
                                        </div>
                                    </div>

                                    <div class="text-end add-detail-button">
                                        <button type="button" class="btn btn-sm btn-secondary mt-2"
                                            onclick="tambahItineraryDetail(this)">
                                            <i class="link-icon" data-feather="plus"></i> Tambah Detail
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Tambah Itinerary -->
                            <div id="addItineraryContainer" class="text-center ">
                                <button type="button" class="btn btn-sm btn-secondary mt-2" onclick="tambahItinerary()">
                                    <i class="link-icon" data-feather="plus"></i> Tambah Itinerary
                                </button>
                            </div>
                        </div>

                        <div class="col-lg-12 mb-3">
                            <label class="form-label"><strong>Deskripsi Package</strong></label>
                            <textarea class="form-control border border-2 text-editor" name="package_description" id="package_description"></textarea>
                        </div>
                    </form>
                    <div class="col-md-12">
                        <label class="form-label"><strong>Unggah Gambar Thumbnail  <span style="color: red">*</span></strong></label>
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
                        <label class="form-label"><strong>Unggah Gambar Package  <span style="color: red">*</span></strong></label>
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
                        <button type="button" class="btn btn-primary" id="submitButton"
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

    <!-- Page Content Ends -->

    <!-- Date Picker -->
    <script>
         document.getElementById('kembali').addEventListener('click', function() {
                window.history.back();
            });
        flatpickr("#daterange", {
            mode: "range",
            dateFormat: "Y-m-d",
            onClose: function(selectedDates) {
                if (selectedDates.length === 2) {
                    const formatDate = (date) => date.toLocaleDateString('en-CA'); // Format as YYYY-MM-DD
                    document.getElementById("start_date").value = formatDate(selectedDates[0]);
                    document.getElementById("end_date").value = formatDate(selectedDates[1]);
                }
            }
        });
        window.backendUrl = "{{ config('app.backendUrl') }}";
    </script>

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

    <!-- Repeater -->
    <script>
        function hapusRow(button) {
            button.closest('.row').remove();
        }

        function tambahHargaPackage() {
            let container = document.getElementById('hargaPackageContainer');
            let buttonDiv = document.getElementById('hargaPackageButtonWrapper');

            let newRow = document.createElement('div');
            newRow.classList.add('harga-package-item', 'row', 'mb-3');

            // Hitung index untuk array prices
            let index = container.querySelectorAll('.harga-package-item').length;

            newRow.innerHTML = `
        <div class="col-lg-4">
            <div class="card p-3">
                <h6><strong>Jumlah Orang</strong></h6>
                <div class="d-flex gap-2">
                    <input type="number" class="form-control border border-2" name="prices[${index}][min_pax]" placeholder="Minimal">
                    <input type="number" class="form-control border border-2" name="prices[${index}][max_pax]" placeholder="Maksimal">
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card p-3">
                <h6><span style="color:green; font-weight: 800">Harga Low Season</span></h6>
                <div class="d-flex gap-2">
                    <input type="number" class="form-control border border-2" name="prices[${index}][price_child_low_season]" placeholder="Anak-anak">
                    <input type="number" class="form-control border border-2" name="prices[${index}][price_adult_low_season]" placeholder="Dewasa">
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card p-3">
                <h6><span style="color:red; font-weight: 800">Harga High Season</span></h6>
                <div class="d-flex gap-2">
                    <input type="number" class="form-control border border-2" name="prices[${index}][price_child_high_season]" placeholder="Anak-anak">
                    <input type="number" class="form-control border border-2" name="prices[${index}][price_adult_high_season]" placeholder="Dewasa">
                </div>
            </div>
        </div>
        <div class="col-lg-12 text-end mt-2">
            <button type="button" class="btn btn-danger btn-sm" onclick="hapusRow(this)">Hapus</button>
        </div>
    `;

            container.insertBefore(newRow, buttonDiv);
        }

        function tambahItinerary() {
            let container = document.getElementById('itinerariesContainer');
            let buttonDiv = document.getElementById('addItineraryContainer');

            let itineraryCount = container.querySelectorAll('.itinerary-plan').length;
            let newIndex = itineraryCount;

            let newRow = document.createElement('div');
            newRow.classList.add('itinerary-plan', 'mb-3');

            newRow.innerHTML = `
        <h4 class="itinerary-title"><strong>Itinerary ${newIndex + 1}</strong></h4>
        <div class="opsi-itinerary rute-itinerary row mb-2">
            <div class="col-lg-4 mb-3">
                <label class="form-label"><strong>Opsi Itinerary</strong></label>
                <input type="text" class="form-control border border-2" name="itineraries[${newIndex}][itinerary_name]" value="Option ${String.fromCharCode(65 + newIndex)}">
            </div>
            <div class="col-lg-8 mb-3">
                <label class="form-label"><strong>Rute Itinerary</strong></label>
                <input type="text" class="form-control border border-2" name="itineraries[${newIndex}][itinerary_description]" placeholder="Masukkan Rute Itinerary">
            </div>
        </div>
        <div class="drop-pickup row mb-2">
            <div class="col-lg-6 mb-3">
                <label class="form-label"><strong>Drop Location</strong></label>
                <input type="text" class="form-control border border-2" name="itineraries[${newIndex}][pickup_location]" placeholder="Masukkan Drop Location">
            </div>
            <div class="col-lg-6 mb-3">
                <label class="form-label"><strong>Pick Up Location</strong></label>
                <input type="text" class="form-control border border-2" name="itineraries[${newIndex}][drop_location]" placeholder="Masukkan Pick Up Location">
            </div>
        </div>
        <label class="form-label mb-3"><strong>Detail Itinerary</strong></label>
        <div class="border p-3 rounded mb-3 itineraries-detail-container">
            <div class="detail-itinerary row mb-2">
                <div class="col-lg-4 mb-3">
                    <label class="form-label"><strong>Hari Itinerary</strong></label>
                    <input type="text" class="form-control border border-2 itinerary-day-input" value="Day - 1" data-index="0" oninput="updateItineraryDay(this)">
                    <input type="hidden" name="itineraries[${newIndex}][details][0][itinerary_detail_days]" id="itinerary-hidden-0" value="1">
                </div>
                <div class="col-lg-8 mb-3">
                    <label class="form-label"><strong>Destinasi</strong></label>
                    <div class="dropdown custom-dropdown custom">
                        <button class="dropdown-toggle" type="button" id="destinationDropdown-${newIndex}" data-bs-toggle="dropdown" aria-expanded="false">
                            <span style="color: #adb5bd">Pilih Destinasi...</span>
                        </button>
                        <ul class="dropdown-menu w-100" aria-labelledby="destinationDropdown-${newIndex}">
                            <!-- Akan diisi lewat JavaScript -->
                        </ul>
                        <input type="hidden" name="itineraries[${newIndex}][details][0][destination_id]">
                    </div>
                </div>
                <div class="col-lg-12">
                    <label class="form-label"><strong>Deskripsi Itinerary</strong></label>
                    <textarea class="form-control border border-2 text-editor" name="itineraries[${newIndex}][details][0][itinerary_detail_description]"></textarea>
                </div>
            </div>
            <div class="text-end add-detail-button">
                <button type="button" class="btn btn-sm btn-secondary mt-2" onclick="tambahItineraryDetail(this)">
                    <i class="link-icon" data-feather="plus"></i> Tambah Detail
                </button>
            </div>
        </div>
        <div class="text-end">
            <button type="button" class="btn btn-danger btn-sm mt-2" onclick="hapusItinerary(this)">
                <i class="link-icon"></i> Hapus
            </button>
        </div>
    `;



            // 🚀 Ambil elemen dropdown yang baru ditambahkan
            const newDropdownContainer = newRow.querySelector('.dropdown-menu');
            const newDropdownButtonSpan = newRow.querySelector('.dropdown-toggle span');
            const newHiddenInput = newRow.querySelector('input[type="hidden"][name*="[destination_id]"]');

            container.insertBefore(newRow, buttonDiv);
            feather.replace();
            initCKEditor(".text-editor");
            // ✅ Panggil fetchDestinations agar dropdown langsung diisi
            fetchDestinations(newDropdownContainer, newDropdownButtonSpan, newHiddenInput);
        }

        function hapusItinerary(button) {
            const itineraryRow = button.closest('.itinerary-plan');
            itineraryRow.remove();
        }
    </script>
    <script>
        // Fungsi umum untuk isi dropdown destinasi
        const fetchDestinations = async (dropdownContainer, dropdownButtonSpan, hiddenInput) => {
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
                const destinations = data.data;

                dropdownContainer.innerHTML = ''; // clear existing

                destinations.forEach(destination => {
                    const listItem = document.createElement('li');
                    const link = document.createElement('a');
                    link.className = 'dropdown-item';
                    link.setAttribute('data-value', destination.destination_id);
                    link.textContent = destination.destination_name;

                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        dropdownButtonSpan.textContent = destination.destination_name;
                        dropdownButtonSpan.style.color = "#212529";
                        hiddenInput.value = destination.destination_id;
                    });

                    listItem.appendChild(link);
                    dropdownContainer.appendChild(listItem);
                });
            } catch (error) {
                console.error("Error fetching destinations:", error);
            }
        };

        // Jalankan saat halaman pertama kali dimuat
        document.addEventListener("DOMContentLoaded", function() {
            // Inisialisasi dropdown pertama
            const dropdownContainer = document.querySelector(
                '.dropdown-menu[aria-labelledby="destinationDropdown"]');
            const dropdownButtonSpan = document.querySelector('#destinationDropdown span');
            const hiddenInput = document.querySelector('input[name="itineraries[0][details][0][destination_id]"]');

            if (dropdownContainer && dropdownButtonSpan && hiddenInput) {
                fetchDestinations(dropdownContainer, dropdownButtonSpan, hiddenInput);
            }
        });

        // Fungsi untuk menambahkan itinerary detail
        function tambahItineraryDetail(button) {
            let itineraryContainer = button.closest('.itinerary-plan');
            let itineraryIndex = Array.from(itineraryContainer.parentNode.children).indexOf(itineraryContainer) - 1;
            let detailContainer = itineraryContainer.querySelector('.itineraries-detail-container');
            let detailCount = detailContainer.querySelectorAll('.detail-itinerary').length;

            let newRow = document.createElement('div');
            newRow.classList.add('detail-itinerary', 'row', 'mb-2');

            newRow.innerHTML = `
            <div class="col-lg-4 mb-3">
                <label class="form-label"><strong>Hari Itinerary</strong></label>
                <input type="text" class="form-control border border-2 itinerary-day-input" value="Day - ${detailCount + 1}" data-index="${detailCount}" oninput="updateItineraryDay(this)">
                <input type="hidden" name="itineraries[${itineraryIndex}][details][${detailCount}][itinerary_detail_days]" id="itinerary-hidden-${detailCount}" value="${detailCount + 1}">
            </div>
            <div class="col-lg-8 mb-3">
                <label class="form-label"><strong>Destinasi</strong></label>
                <div class="dropdown custom-dropdown custom">
                    <button class="dropdown-toggle" type="button" id="destinationDropdown-${itineraryIndex}-${detailCount}" data-bs-toggle="dropdown" aria-expanded="false">
                        <span style="color: #adb5bd">Pilih Destinasi...</span>
                    </button>
                    <ul class="dropdown-menu w-100" aria-labelledby="destinationDropdown-${itineraryIndex}-${detailCount}">
                        <!-- Akan diisi lewat JavaScript -->
                    </ul>
                    <input type="hidden" name="itineraries[${itineraryIndex}][details][${detailCount}][destination_id]">
                </div>
            </div>
            <div class="col-lg-12">
                <label class="form-label"><strong>Deskripsi Itinerary</strong></label>
                <textarea class="form-control border border-2 text-editor" name="itineraries[${itineraryIndex}][details][${detailCount}][itinerary_detail_description]"></textarea>
            </div>
            <div class="col-lg-12 text-end">
                <button type="button" class="btn btn-danger btn-sm remove-itinerary-detail">Hapus</button>
            </div>
        `;

            // Insert the new row before the add-detail-button
            let addDetailButton = detailContainer.querySelector('.add-detail-button');
            detailContainer.insertBefore(newRow, addDetailButton);

            // Event listener for removing the new row
            newRow.querySelector('.remove-itinerary-detail').addEventListener('click', function() {
                newRow.remove();
            });

            // Initialize dropdown for the new row
            const newDropdownContainer = newRow.querySelector('.dropdown-menu');
            const newDropdownButtonSpan = newRow.querySelector('.dropdown-toggle span');
            const newHiddenInput = newRow.querySelector('input[type="hidden"][name*="[destination_id]"]');

            fetchDestinations(newDropdownContainer, newDropdownButtonSpan, newHiddenInput);

            // Initialize CKEditor and feather icons
            feather.replace();
            initCKEditor(".text-editor");
        }
    </script>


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

                formMain.addEventListener('submit', function(event) {
                    // Cari semua input dengan atribut data-value
                    const inputs = formMain.querySelectorAll('input[data-value]');

                    inputs.forEach(input => {
                        const dataValue = input.getAttribute('data-value');
                        if (dataValue) {
                            input.value = dataValue; // Ganti value dengan data-value
                        }
                    });

                    console.log("Updated input values with data-value before submission.");
                });

                // Sinkronisasi isi CKEditor ke textarea sebelum ambil FormData
                const editorElement = document.querySelector('#package_description');
                if (editorElement && editorElement.editorInstance) {
                    const isiEditor = editorElement.editorInstance.getData();
                    editorElement.value = isiEditor; // update textarea manual
                }


                const formData = new FormData(formMain);

                // Log all formData values
                for (let [key, value] of formData.entries()) {
                    console.log(`${key}:`, value);
                }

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

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                if (csrfToken) {
                    formData.append('_token', csrfToken);
                }

                window.backendUrl = "{{ config('app.backendUrl') }}";

                // Log informasi request
                console.log("Sending request to:", window.backendUrl + '/api/packages');
                console.log("With authorization:", sessionStorage.getItem('token') ? "Bearer token present" :
                    "No token!");
                const packageId = window.location.pathname.split("/").pop();

                // Update fetch
                fetch(`${window.backendUrl}/api/packages/${packageId}`, {
                        method: 'POST',
                        headers: {
                            'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                            'X-HTTP-Method-Override': 'PUT',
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
                                text: "Data telah ditambahkan.",
                                icon: "success",
                                confirmButtonText: "OK"
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href =
                                        "{{ url('admin/packages') }}"; // Redirect to package list page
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
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const packageId = window.location.pathname.split("/").pop();

            // Fetch package data
            fetch(`${window.backendUrl}/api/packages/${packageId}`, {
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
                        console.log("Fetched package data:", data);
                        const packageData = data.data;

                        // Populate form fields
                        document.getElementById('package_name').value = packageData.package_name;
                        document.getElementById('package_type').value = packageData.package_type;
                        document.getElementById('trip_duration').value = packageData.trip_duration;
                        document.getElementById('package_category').value = packageData.package_category;

                        // Update dropdown placeholders
                        document.querySelector('#typeDropdown .placeholder').textContent = packageData
                            .package_type;
                        document.querySelector('#typeDropdown .placeholder').style.color = "#212529";
                        document.querySelector('#categoryDropdown .placeholder').textContent = packageData
                            .package_category;
                        document.querySelector('#categoryDropdown .placeholder').style.color = "#212529";

                        // Handle date range for Limited type
                        if (packageData.package_type === 'Limited') {
                            const formatDate = (dateString) => {
                                const date = new Date(dateString);
                                return date.toISOString().split('T')[0]; // Extract only the date part (YYYY-MM-DD)
                            };

                            const availableFrom = formatDate(packageData.available_from);
                            const availableUntil = formatDate(packageData.available_until);

                            document.getElementById('daterange').value = `${availableFrom} to ${availableUntil}`;
                            document.getElementById('start_date').value = availableFrom;
                            document.getElementById('end_date').value = availableUntil;

                            document.getElementById('dateRangeContainer').style.display = 'block';
                            document.getElementById('packageNameContainer').classList.remove('col-lg-6');
                            document.getElementById('packageNameContainer').classList.add('col-lg-12');
                        }

                        // Populate amenities
                        const includeContainer = document.getElementById('amenities_include').closest(
                            '.custom-multi-select');
                        const excludeContainer = document.getElementById('amenities_exclude').closest(
                            '.custom-multi-select');
                        packageData.amenities.forEach(amenity => {
                            const container = amenity.amenity_type === 'Include' ? includeContainer :
                                excludeContainer;
                            addBadge(amenity.amenity_name, amenity.amenity_id, container);
                        });

                        // Update input values for amenities
                        const form = document.getElementById('form-main');
                        const oldInputs = form.querySelectorAll('input[name="amenity_ids[]"]');
                        oldInputs.forEach(input => input.remove());

                        packageData.amenities.forEach(amenity => {
                            const hiddenInput = document.createElement('input');
                            hiddenInput.type = 'hidden';
                            hiddenInput.name = 'amenity_ids[]';
                            hiddenInput.value = amenity.amenity_id;
                            form.appendChild(hiddenInput);
                        });

                        // Populate pricing
                        const hargaPackageContainer = document.getElementById('hargaPackageContainer');
                        packageData.packageprices
                            .sort((a, b) => a.min_pax - b.min_pax || a.max_pax - b.max_pax) // Sort by min_pax, then max_pax
                            .forEach((price, index) => {
                                if (index > 0) tambahHargaPackage();
                                const row = hargaPackageContainer.querySelectorAll('.harga-package-item')[
                                    index];
                                row.querySelector('input[name="prices[' + index + '][min_pax]"]').value =
                                    price.min_pax;
                                row.querySelector('input[name="prices[' + index + '][max_pax]"]').value =
                                    price.max_pax;
                                row.querySelector('input[name="prices[' + index +
                                    '][price_child_low_season]"]').value = price.price_child_low_season;
                                row.querySelector('input[name="prices[' + index +
                                    '][price_adult_low_season]"]').value = price.price_adult_low_season;
                                row.querySelector('input[name="prices[' + index +
                                        '][price_child_high_season]"]').value = price
                                    .price_child_high_season;
                                row.querySelector('input[name="prices[' + index +
                                        '][price_adult_high_season]"]').value = price
                                    .price_adult_high_season;
                            });

                        const additionalContainer = document.getElementById('additionalContainer');
                        packageData.additionals.forEach((additional, index) => {
                            if (index > 0) tambahAdditional();
                            const row = additionalContainer.querySelectorAll('.additional-item-row')[
                                index];
                            row.querySelector('input[name="additional_services[' + index +
                                '][additional_id]"]').value = additional.additional_id;
                            row.querySelector('input[name="additional_services[' + index +
                                '][additional_price]"]').value = additional.additional_price;
                            row.querySelector('.dropdown-toggle span').textContent = additional
                                .additional_name;
                            row.querySelector('.dropdown-toggle span').style.color =
                                "#212529"; // Set text color to black
                        });
                        // Populate itineraries
                        const itinerariesContainer = document.getElementById('itinerariesContainer');

                        packageData.itineraries
                            .sort((a, b) => a.itinerary_name.localeCompare(b
                            .itinerary_name)) // Sort itineraries alphabetically by name
                            .forEach((itinerary, index) => {
                                if (index > 0) {
                                    tambahItinerary();
                                    initCKEditor(
                                        ".text-editor"); // re-init CKEditor setelah tambah itinerary baru
                                }

                                const itineraryPlan = itinerariesContainer.querySelectorAll(
                                    '.itinerary-plan')[index];

                                itineraryPlan.querySelector('input[name="itineraries[' + index +
                                    '][itinerary_name]"]').value = itinerary.itinerary_name;
                                itineraryPlan.querySelector('input[name="itineraries[' + index +
                                        '][itinerary_description]"]').value = itinerary
                                    .itinerary_description;
                                itineraryPlan.querySelector('input[name="itineraries[' + index +
                                    '][pickup_location]"]').value = itinerary.pickup_location;
                                itineraryPlan.querySelector('input[name="itineraries[' + index +
                                    '][drop_location]"]').value = itinerary.drop_location;

                                itinerary.itinerary_details
                                    .sort((a, b) => a.itinerary_detail_days - b.itinerary_detail_days)
                                    .forEach((detail, detailIndex) => {
                                        if (detailIndex > 0) {
                                            tambahItineraryDetail(itineraryPlan.querySelector(
                                                '.add-detail-button button'));
                                            initCKEditor(
                                                ".text-editor"
                                            ); // re-init CKEditor setelah tambah detail
                                        }

                                        const detailRow = itineraryPlan.querySelectorAll(
                                            '.detail-itinerary')[detailIndex];

                                        if (detailRow) {
                                            detailRow.querySelector('input[name="itineraries[' + index +
                                                    '][details][' + detailIndex +
                                                    '][itinerary_detail_days]"]').value = detail
                                                .itinerary_detail_days;
                                            detailRow.querySelector('.itinerary-day-input').value =
                                                `Day - ${detail.itinerary_detail_days}`;
                                            detailRow.querySelector('input[name="itineraries[' + index +
                                                    '][details][' + detailIndex + '][destination_id]"]')
                                                .value = detail.destination.destination_id;

                                            const textEditor = detailRow.querySelector(
                                                'textarea[name="itineraries[' + index +
                                                '][details][' + detailIndex +
                                                '][itinerary_detail_description]"]');
                                            if (textEditor) {
                                                textEditor.value = detail.itinerary_detail_description;

                                                // Tunggu dulu sampai CKEditor-nya siap, baru set data
                                                setTimeout(() => {
                                                    const editorInstance = editorInstances[
                                                        textEditor.id];
                                                    if (editorInstance) {
                                                        console.log(
                                                            'Setting data for CKEditor instance:',
                                                            textEditor.id);
                                                        editorInstance.setData(detail
                                                            .itinerary_detail_description);
                                                    } else {
                                                        console.warn(
                                                            "CKEditor instance not ready for ID:",
                                                            textEditor.id);
                                                    }
                                                }, 300); // delay 300ms untuk pastikan CKEditor siap
                                            }

                                            detailRow.querySelector('.dropdown-toggle span')
                                                .textContent = detail.destination.destination_name;
                                            detailRow.querySelector('.dropdown-toggle span').style
                                                .color = "#212529"; // hitam
                                        } else {
                                            console.error(
                                                `Detail row not found for detailIndex: ${detailIndex}`
                                            );
                                        }
                                    });
                            });


                        // Populate package description
                        const editorInstance = editorInstances['package_description'];
                        if (editorInstance) {
                            editorInstance.setData(packageData.package_description);
                        } else {
                            console.warn('CKEditor instance not found for package_description');
                        }

                    } else {
                        console.error("Failed to fetch package data:", data.message);
                    }
                })
                .catch(error => {
                    console.error("Error fetching package data:", error);
                });
        });
    </script>
@endsection
