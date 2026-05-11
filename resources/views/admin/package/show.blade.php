@extends('admin.layouts.layouts')

@section('content')
    <x-breadcrumb pageTitle="Package" pageSubtitle="Detail Package" />

    <div class="row">
        <!-- Left Column -->
        <div class="col-md-9">
            <div class="card">
                <div class="description-images mb-2 overflow-hidden d-flex justify-content-center">
                    <div class="thumbnail-images position-relative w-100">
                        <!-- Slider Utama -->
                        <div class="slider-store rounded overflow-hidden">
                            <img id="main-image" src="{{ asset('assets/images/mountbromo.jpg') }}" alt="Main Image"
                                class="w-100">
                        </div>

                        <!-- Thumbnails -->
                        <div class="slider-thumbs d-flex mt-2 gap-2 overflow-auto">
                            <div class="d-flex flex-nowrap gap-2">
                                <!-- Tambahkan thumbnail lain sesuai kebutuhan -->
                            </div>
                        </div>
                    </div>
                </div>

                {{-- <script>
                    function changeImage(element) {
                        const mainImage = document.getElementById('main-image');
                        mainImage.src = element.src;

                        document.querySelectorAll('.thumb').forEach(item => {
                            item.classList.remove('active');
                        });
                        element.classList.add('active');
                    }
                </script> --}}

                <div class="card-body">
                    <h3 id="package-name">Papuma Beach</h3>

                    <div class="row">
                        <!-- Contoh komponen duration -->
                        <div class="col-md-3">
                            <div class="card text-center">
                                <div class="card-body d-flex align-items-start justify-content-start">
                                    <div class="me-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="36px" fill="none"
                                            viewBox="0 0 24 24" strokeWidth="1.5" stroke="#e15923">
                                            <path strokeLinecap="round" strokeLinejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                    </div>
                                    <div class="text-start">
                                        <span><strong>Duration</strong></span>
                                        <p id="package-duration"><span></span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Contoh komponen tanggal -->
                        <div class="col-md-3">
                            <div class="card text-center">
                                <div class="card-body d-flex align-items-start justify-content-start">
                                    <div class="me-2 items-start">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="36px" fill="none"
                                            viewBox="0 0 24 24" strokeWidth="1.5" stroke="#e15923">
                                            <path strokeLinecap="round" strokeLinejoin="round"
                                                d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                        </svg>
                                    </div>
                                    <div class="text-start">
                                        <span><strong>Tanggal</strong></span>
                                        <p id="package-date"><span></span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Contoh komponen kategori -->
                        <div class="col-md-3">
                            <div class="card text-center">
                                <div class="card-body d-flex align-items-start justify-content-start">
                                    <div class="me-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="36px" fill="none"
                                            viewBox="0 0 24 24" strokeWidth="1.5" stroke="#e15923">
                                            <path strokeLinecap="round" strokeLinejoin="round"
                                                d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                        </svg>
                                    </div>
                                    <div class="text-start">
                                        <span><strong>Kategori</strong></span>
                                        <!-- Berikan id untuk element kategori -->
                                        <p id="package-category"><span></span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Contoh komponen tipe -->
                        <div class="col-md-3">
                            <div class="card text-center">
                                <div class="card-body d-flex align-items-start justify-content-start">
                                    <div class="me-2 items-start">
                                        <img src="{{ asset('assets/images/hiking.png') }}" alt=""
                                            style="width: 36px; height: 36px;">
                                    </div>
                                    <div class="text-start">
                                        <span><strong>Tipe Package</strong></span>
                                        <p id="package-type"><span></span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contoh Deskripsi -->
                    <h4 class="mt-3">Deskripsi</h4>
                    <p id="package-description">
                        Lorem ipsum dolor sit amet consectetur. Dolor tristique gravida justo fermentum massa quam rutrum.
                        Fames amet blandit purus lacus sapien eget tincidunt orci odio. Senectus at phasellus feugiat
                        volutpat congue pretium viverra morbi. Ullamcorper interdum porttitor orci ultrices natoque amet.
                    </p>

                    <!-- Bagian Travel Plan -->
                    {{-- <div class="card p-3" id="travel-plan">
                        <!-- Contoh Travel Plan dapat diupdate secara dinamis -->
                        <div class="text-black d-flex justify-content-between">
                            <p id="option-itinerary"><strong>Opsi Itinerary :</strong></p>
                            <p id="rute-itinerary"><strong>Rute Itinerary :</strong></p>
                        </div>
                        <div class="card m-4">
                            <div class="card-header text-white text-center"
                                style="background-color: #e15923; font-size: 20px;">
                                <p id="itinerary-detail-destination"></p>
                            </div>
                            <!-- Hari Ke-1 -->
                            <div class="d-flex border p-2">
                                <div class="text-center" style="width: 80px; color: grey; border-right: 1px solid #ccc;">
                                    Hari Ke-<br>
                                    <p id="itinerary-detail-day">1</p>
                                </div>
                                <div id="itinerary-detail-description" class="ps-3">
                                    <ul>
                                        <li>Lorem ipsum dolor sit amet consectetur.</li>
                                        <li>In viverra adipiscing pellentesque ante eu semper.</li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Hari Ke-2 -->
                            <div class="d-flex border p-2 mt-2">
                                <div class="text-center" style="width: 80px; color: grey; border-right: 1px solid #ccc;">
                                    Hari Ke-<br>2
                                </div>
                                <div class="ps-3">
                                    <ul>
                                        <li>Lorem ipsum dolor sit amet consectetur.</li>
                                        <li>In viverra adipiscing pellentesque ante eu semper.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    <h4 class="my-3">Travel Plan</h4>
                    <div id="travel-plan">
                    </div>


                    <!-- Bagian Amenities -->
                    <h4 class="mt-3">Amenities</h4>
                    <table id="amenities-data" class="table table-bordered">
                        <thead>
                            <tr>
                                <th><strong>Includes</strong></th>
                                <th><strong>Excludes</strong></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <ul style="list-style: none; padding-left: 0;">
                                        <li>
                                            <img src="https://cdn-icons-png.flaticon.com/512/1946/1946488.png"
                                                style="width:16px; height:16px; margin-right:5px;">
                                            Transportasi selama perjalanan
                                        </li>
                                    </ul>
                                </td>
                                <td>
                                    <ul style="list-style: none; padding-left: 0;">
                                        <li>
                                            <img src="https://cdn-icons-png.flaticon.com/512/3063/3063826.png"
                                                style="width:16px; height:16px; margin-right:5px;">
                                            Tiket pesawat ke lokasi awal
                                        </li>
                                    </ul>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Bagian Additional -->
                    <h4 class="mt-3">Additional</h4>
                    <table id="additional-data" class="table table-bordered">
                        <thead>
                            <tr>
                                <th><strong>Gambar</strong></th>
                                <th><strong>Nama Additional</strong></th>
                                <th><strong>Harga</strong></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <img src="https://cdn-icons-png.flaticon.com/512/1946/1946488.png"
                                        style="width:20px; height:20px;">
                                </td>
                                <td>Tiket pesawat ke lokasi awal</td>
                                <td>$100</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Right Column -->
        <div id="package-price-data" class="col-md-3">
        </div>
        <div class="text-end">
            <button id="kembali" type="button" class="btn btn-secondary">
                <span><strong>Kembali</strong></span>
            </button>
        </div>
    </div>
    <script>
        // Add back button functionality
        document.getElementById('kembali').addEventListener('click', function() {
                window.history.back();
            });
        window.backendUrl = "{{ config('app.backendUrl') }}";
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const packageId = window.location.pathname.split("/").pop();

            fetch(`${window.backendUrl}/api/packages/${packageId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error: ${response.status}`);
                    }
                    return response.json();
                })
                .then(result => {
                    if (result.success) {
                        const data = result.data;
                        console.log('Data: ', data);
                        console.log('Data Gambar: ', window.backendUrl + '/storage/' + data.images.image_path);
                        console.log('gambar: ', data.images[0]?.image_path);
                        // Logika untuk mengisi elemen thumbnail
                        const thumbnailContainer = document.querySelector('.slider-thumbs .d-flex.flex-nowrap');
                        if (data.images && data.images.length > 0) {
                            // Kosongkan container thumbnail
                            thumbnailContainer.innerHTML = '';

                            // Tambahkan thumbnail berdasarkan data API
                            data.images.forEach((image, index) => {
                                const imgElement = document.createElement('img');
                                imgElement.classList.add('thumb');
                                imgElement.classList.add('active'); // Tambahkan class 'active' untuk semua thumbnail
                                imgElement.src = `${window.backendUrl}/storage/${image.image_path}`;
                                imgElement.alt = `Thumbnail ${index + 1}`;
                                imgElement.onclick = function() {
                                    changeImage(imgElement);
                                };

                                thumbnailContainer.appendChild(imgElement);
                            });
                        }

                        if (data.package_name) {
                            document.getElementById('package-name').textContent = data.package_name;
                        }

                        if (data.package_description) {
                            const tempDiv = document.createElement('div');
                            tempDiv.innerHTML = data.package_description;
                            document.getElementById('package-description').textContent = tempDiv.textContent ||
                                tempDiv.innerText;
                        }

                        if (data.images && data.images[0]?.image_path) {
                            document.getElementById('main-image').src = window.backendUrl + '/storage/' + data
                                .thumbnail;
                        }

                        if (data.trip_duration) {
                            document.getElementById('package-duration').textContent = data.trip_duration;
                            const durationCol = document.getElementById('package-duration')?.closest('.col-md-4');
                        }

                        if (data.available_from && data.available_until) {
                            const fromDate = new Date(data.available_from);
                            const toDate = new Date(data.available_until);

                            const options = {
                                day: 'numeric'
                            };
                            const monthNames = fromDate.toLocaleString('default', {
                                month: 'short'
                            });
                            const toMonthNames = toDate.toLocaleString('default', {
                                month: 'short'
                            });

                            const sameMonth = fromDate.getMonth() === toDate.getMonth();
                            const sameYear = fromDate.getFullYear() === toDate.getFullYear();

                            let formattedDate = '';

                            if (sameMonth && sameYear) {
                                formattedDate =
                                    `${fromDate.getDate()} - ${toDate.getDate()} ${monthNames} ${toDate.getFullYear()}`;
                            } else if (!sameMonth && sameYear) {
                                formattedDate =
                                    `${fromDate.getDate()} ${monthNames} - ${toDate.getDate()} ${toMonthNames} ${toDate.getFullYear()}`;
                            } else {
                                formattedDate =
                                    `${fromDate.getDate()} ${monthNames} ${fromDate.getFullYear()} - ${toDate.getDate()} ${toMonthNames} ${toDate.getFullYear()}`;
                            }

                            document.getElementById('package-date').textContent = formattedDate;
                        }


                        if (data.package_category) {
                            document.getElementById('package-category').textContent = data.package_category;
                        }

                        if (data.package_type) {
                            document.getElementById('package-type').textContent = data.package_type;

                            const durationCol = document.getElementById('package-duration')?.closest('.col-md-3');
                            const dateCol = document.getElementById('package-date')?.closest('.col-md-3');
                            const categoryCol = document.getElementById('package-category')?.closest(
                                '.col-md-3');
                            const typeCol = document.getElementById('package-type')?.closest('.col-md-3');

                            if (dateCol) dateCol.style.display = 'block';
                            if (categoryCol) {
                                categoryCol.classList.remove('col-md-4');
                                categoryCol.classList.add('col-md-3');
                            }
                            if (typeCol) {
                                typeCol.classList.remove('col-md-4');
                                typeCol.classList.add('col-md-3');
                            }

                            if (data.package_type.toLowerCase() === 'regular') {
                                if(durationCol){
                                    durationCol.classList.remove('col-md-3');
                                    durationCol.classList.add('col-md-4');
                                }
                                if (dateCol) dateCol.style.display = 'none';
                                if (categoryCol) {
                                    categoryCol.classList.remove('col-md-3');
                                    categoryCol.classList.add('col-md-4');
                                }
                                if (typeCol) {
                                    typeCol.classList.remove('col-md-3');
                                    typeCol.classList.add('col-md-4');
                                }
                            }
                        }

                        if (data.pricing) {
                            document.getElementById('child-price-low').textContent = "$" + data.pricing
                                .low_season.child;
                            document.getElementById('adult-price-low').textContent = "$" + data.pricing
                                .low_season.adult;
                            document.getElementById('child-price-high').textContent = "$" + data.pricing
                                .high_season.child;
                            document.getElementById('adult-price-high').textContent = "$" + data.pricing
                                .high_season.adult;
                        }


                        const travelPlanContainer = document.getElementById('travel-plan');
                        if (data.itineraries && data.itineraries.length > 0) {
                            travelPlanContainer.innerHTML = ''; // Clear existing content

                            const accordion = document.createElement('div');
                            accordion.classList.add('accordion');
                            accordion.id = 'itineraryAccordion';

                            // Sort itineraries alphabetically by itinerary_name
                            const sortedItineraries = data.itineraries.sort((a, b) => 
                                a.itinerary_name.localeCompare(b.itinerary_name)
                            );

                            sortedItineraries.forEach((itinerary, index) => {
                                const accordionItem = document.createElement('div');
                                accordionItem.classList.add('accordion-item');

                                const headingId = `heading${index}`;
                                const collapseId = `hari${index}`;

                                // Accordion Header
                                const header = document.createElement('h2');
                                header.classList.add('accordion-header');
                                header.id = headingId;

                                const button = document.createElement('button');
                                button.classList.add('accordion-button', 'justify-content-center');
                                button.type = 'button';
                                button.setAttribute('data-bs-toggle', 'collapse');
                                button.setAttribute('data-bs-target', `#${collapseId}`);
                                button.setAttribute('aria-expanded', 'true');
                                button.setAttribute('aria-controls', collapseId);

                                // Judul Accordion: Opsi 1: Bromo - Ijen
                                const titleText = document.createElement('p');
                                titleText.classList.add('text-center', 'w-100', 'm-0');
                                titleText.innerHTML =
                                    `${itinerary.itinerary_name}: ${itinerary.itinerary_description}`;
                                button.appendChild(titleText);
                                header.appendChild(button);

                                // Accordion Body
                                const collapse = document.createElement('div');
                                collapse.classList.add('accordion-collapse', 'collapse', 'show');
                                if (index === 0) collapse.classList.add('show');
                                collapse.id = collapseId;
                                collapse.setAttribute('aria-labelledby', headingId);

                                const body = document.createElement('div');
                                body.classList.add('accordion-body');

                                // Sort itinerary details by days
                                const sortedDetails = itinerary.itinerary_details.sort((a, b) => a.itinerary_detail_days - b.itinerary_detail_days);

                                // Loop semua detail itinerary
                                sortedDetails.forEach(detail => {
                                    // Box biru
                                    const blueBox = document.createElement('div');
                                    blueBox.style.backgroundColor = '#003DA6';
                                    blueBox.style.color = 'white';
                                    blueBox.style.padding = '15px';
                                    blueBox.style.borderRadius = '5px';
                                    blueBox.style.marginBottom = '10px';
                                    blueBox.style.maxHeight = '200px';
                                    blueBox.style.overflowY = 'auto';

                                    const dayDetails = document.createElement('div');
                                    dayDetails.classList.add('day-details');

                                    const dFlex = document.createElement('div');
                                    dFlex.classList.add('d-flex');

                                    const dayLabel = document.createElement('p');
                                    dayLabel.id = 'itinerary-detail-day';
                                    dayLabel.innerHTML =
                                        `<strong>Day ${detail.itinerary_detail_days}</strong>`;

                                    const destinationLabel = document.createElement('p');
                                    destinationLabel.id = 'itinerary-detail-destination';
                                    destinationLabel.classList.add('ms-2');
                                    destinationLabel.innerHTML =
                                        `<strong>${'- ' + detail.destination.destination_name}</strong>`;

                                    dFlex.appendChild(dayLabel);
                                    dFlex.appendChild(destinationLabel);
                                    dayDetails.appendChild(dFlex);
                                    blueBox.appendChild(dayDetails);

                                    // Description
                                    const descriptionContainer = document.createElement('div');
                                    descriptionContainer.id = 'itinerary-detail-description';
                                    descriptionContainer.classList.add('ps-3', 'pb-2');

                                    const list = document.createElement('ul');
                                    list.style.listStyle = 'none';
                                    list.style.paddingLeft = '0';

                                    if (detail.itinerary_detail_description) {
                                        const tempDiv = document.createElement('div');
                                        tempDiv.innerHTML = detail.itinerary_detail_description;

                                        // Append the entire content of tempDiv to the descriptionContainer
                                        descriptionContainer.appendChild(tempDiv);
                                    }

                                    // Gabung box biru + deskripsi ke body
                                    body.appendChild(blueBox);
                                    body.appendChild(descriptionContainer);
                                });

                                collapse.appendChild(body);
                                accordionItem.appendChild(header);
                                accordionItem.appendChild(collapse);
                                accordion.appendChild(accordionItem);
                            });

                            travelPlanContainer.appendChild(accordion);
                        }

                        const amenitiesTable = document.getElementById('amenities-data').querySelector('tbody');
                        if (data.amenities && data.amenities.length > 0) {
                            // Clear existing amenities
                            amenitiesTable.innerHTML = '';

                            // Create a new row for includes and excludes
                            const row = document.createElement('tr');

                            // Includes column
                            const includesCell = document.createElement('td');
                            const includesList = document.createElement('ul');
                            includesList.style.listStyle = 'none';
                            includesList.style.paddingLeft = '0';

                            // Excludes column
                            const excludesCell = document.createElement('td');
                            const excludesList = document.createElement('ul');
                            excludesList.style.listStyle = 'none';
                            excludesList.style.paddingLeft = '0';

                            data.amenities.forEach(amenity => {
                                console.log('amenity: ', amenity.icon.icon);
                                const listItem = document.createElement('li');
                                listItem.style = 'margin-bottom: 16px;';
                                const icon = document.createElement('img');
                                if (amenity.icon.icon.startsWith('https')) {
                                    icon.src = amenity.icon.icon;
                                } else if (amenity.icon.icon.startsWith('amenity')) {
                                    icon.src = `${window.backendUrl}/storage/${amenity.icon.icon}`;
                                } else {

                                }
                                icon.style.width = '30px';
                                icon.style.height = '30px';
                                icon.style.marginRight = '12px';

                                listItem.appendChild(icon);
                                listItem.appendChild(document.createTextNode(amenity.amenity_name));

                                if (amenity.amenity_type.toLowerCase() === 'include') {
                                    includesList.appendChild(listItem);
                                } else if (amenity.amenity_type.toLowerCase() === 'exclude') {
                                    excludesList.appendChild(listItem);
                                }
                            });

                            includesCell.appendChild(includesList);
                            row.appendChild(includesCell);

                            excludesCell.appendChild(excludesList);
                            row.appendChild(excludesCell);

                            // Append the row to the table
                            amenitiesTable.appendChild(row);
                        }

                        const additionalTable = document.getElementById('additional-data').querySelector(
                            'tbody');
                        if (data.additionals && data.additionals.length > 0) {
                            // Clear existing additional data
                            additionalTable.innerHTML = '';

                            // Populate additional data
                            data.additionals.forEach(additional => {
                                const row = document.createElement('tr');

                                // Gambar column
                                const imageCell = document.createElement('td');
                                imageCell.style.textAlign = 'center'; // Center the image horizontally

                                const image = document.createElement('img');
                                image.src = additional.thumbnail
                                    ? `${window.backendUrl}/storage/${additional.thumbnail}`
                                    : 'https://cdn-icons-png.flaticon.com/512/1946/1946488.png';
                                image.style.width = '180px';
                                image.style.height = '120px';
                                image.style.display = 'block';
                                image.style.margin = '0 auto';

                                imageCell.appendChild(image);
                                row.appendChild(imageCell);

                                // Nama Additional column
                                const nameCell = document.createElement('td');
                                nameCell.textContent = additional.additional_name || 'N/A';
                                row.appendChild(nameCell);

                                // Harga column
                                const priceCell = document.createElement('td');
                                priceCell.textContent = additional.additional_price ?
                                    `$${additional.additional_price}` : 'N/A';
                                row.appendChild(priceCell);

                                // Append row to table
                                additionalTable.appendChild(row);
                            });
                        }

                        const hargaPackage = document.getElementById('package-price-data');

                        if (data.packageprices && data.packageprices.length > 0) {
                            const priceContainer = document.getElementById('package-price-data');
                            priceContainer.innerHTML = ''; // Clear existing content

                            // Sort package prices by min_pax in ascending order
                            const sortedPrices = data.packageprices.sort((a, b) => a.min_pax - b.min_pax);

                            sortedPrices.forEach((priceData, index) => {
                                const card = document.createElement('div');
                                card.classList.add('card', 'mb-3');

                                const cardBodyLow = document.createElement('div');
                                cardBodyLow.classList.add('card-body');

                                const title = document.createElement('h4');
                                title.textContent = 'Harga Package';
                                cardBodyLow.appendChild(title);

                                const capacity = document.createElement('p');
                                capacity.id = 'package-capacity';
                                capacity.innerHTML =
                                    `Jumlah Orang: <strong>${priceData.min_pax}-${priceData.max_pax}</strong>`;
                                cardBodyLow.appendChild(capacity);

                                const lowSeasonLabel = document.createElement('p');
                                lowSeasonLabel.classList.add('text-success');
                                lowSeasonLabel.id = 'low-season-label';
                                lowSeasonLabel.textContent = 'Low Season';
                                cardBodyLow.appendChild(lowSeasonLabel);

                                const lowSeasonRow = document.createElement('div');
                                lowSeasonRow.classList.add('row', 'mt-1');

                                const childLowCol = document.createElement('div');
                                childLowCol.classList.add('col-md-6');
                                const childLowTitle = document.createElement('p');
                                childLowTitle.textContent = 'Anak-Anak';
                                childLowTitle.classList.add('text-center');
                                const childLowCard = document.createElement('div');
                                childLowCard.classList.add('card');
                                const childLowCardBody = document.createElement('div');
                                childLowCardBody.classList.add('card-body', 'text-center');
                                childLowCardBody.textContent = `$${priceData.price_child_low_season}`;
                                childLowCard.appendChild(childLowCardBody);
                                childLowCol.appendChild(childLowTitle);
                                childLowCol.appendChild(childLowCard);
                                lowSeasonRow.appendChild(childLowCol);

                                const adultLowCol = document.createElement('div');
                                adultLowCol.classList.add('col-md-6');
                                const adultLowTitle = document.createElement('p');
                                adultLowTitle.textContent = 'Dewasa';
                                adultLowTitle.classList.add('text-center');
                                const adultLowCard = document.createElement('div');
                                adultLowCard.classList.add('card');
                                const adultLowCardBody = document.createElement('div');
                                adultLowCardBody.classList.add('card-body', 'text-center');
                                adultLowCardBody.textContent = `$${priceData.price_adult_low_season}`;
                                adultLowCard.appendChild(adultLowCardBody);
                                adultLowCol.appendChild(adultLowTitle);
                                adultLowCol.appendChild(adultLowCard);
                                lowSeasonRow.appendChild(adultLowCol);

                                cardBodyLow.appendChild(lowSeasonRow);
                                card.appendChild(cardBodyLow);

                                const cardBodyHigh = document.createElement('div');
                                cardBodyHigh.classList.add('card-body');

                                const highSeasonLabel = document.createElement('p');
                                highSeasonLabel.classList.add('text-danger');
                                highSeasonLabel.id = 'high-season-label';
                                highSeasonLabel.textContent = 'High Season';
                                cardBodyHigh.appendChild(highSeasonLabel);

                                const highSeasonRow = document.createElement('div');
                                highSeasonRow.classList.add('row', 'mt-1');

                                const childHighCol = document.createElement('div');
                                childHighCol.classList.add('col-md-6');
                                const childHighTitle = document.createElement('p');
                                childHighTitle.textContent = 'Anak-Anak';
                                childHighTitle.classList.add('text-center');
                                const childHighCard = document.createElement('div');
                                childHighCard.classList.add('card');
                                const childHighCardBody = document.createElement('div');
                                childHighCardBody.classList.add('card-body', 'text-center');
                                childHighCardBody.textContent = `$${priceData.price_child_high_season}`;
                                childHighCard.appendChild(childHighCardBody);
                                childHighCol.appendChild(childHighTitle);
                                childHighCol.appendChild(childHighCard);
                                highSeasonRow.appendChild(childHighCol);

                                const adultHighCol = document.createElement('div');
                                adultHighCol.classList.add('col-md-6');
                                const adultHighTitle = document.createElement('p');
                                adultHighTitle.textContent = 'Dewasa';
                                adultHighTitle.classList.add('text-center');
                                const adultHighCard = document.createElement('div');
                                adultHighCard.classList.add('card');
                                const adultHighCardBody = document.createElement('div');
                                adultHighCardBody.classList.add('card-body', 'text-center');
                                adultHighCardBody.textContent = `$${priceData.price_adult_high_season}`;
                                adultHighCard.appendChild(adultHighCardBody);
                                adultHighCol.appendChild(adultHighTitle);
                                adultHighCol.appendChild(adultHighCard);
                                highSeasonRow.appendChild(adultHighCol);

                                cardBodyHigh.appendChild(highSeasonRow);
                                card.appendChild(cardBodyHigh);

                                priceContainer.appendChild(card);
                            });
                        }
                    } else {
                        console.error('Gagal mengambil data package:', result.message);
                    }
                })
                .catch(error => {
                    console.error('Error fetching package detail:', error);
                });
        });
    </script>
@endsection
