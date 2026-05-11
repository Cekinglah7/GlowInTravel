@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Destinasi" pageSubtitle="Detail Destinasi" />

    <div class="row" style="font-size: 1.2rem">
        <!-- Left Column -->
        <div class="col-md-7">
            <div class="card">
                <div class="card-body">
                    <h4 class="mb-3" style="font-weight: 800">Galeri Destinasi</h4>
                    <div class="description-images mb-2">
                        <div class="thumbnail-images position-relative w-100">
                            <!-- Slider Utama -->
                            <div class="slider-store rounded overflow-hidden">
                                <img id="main-image" src="{{ asset('assets/images/mountbromo.jpg') }}" alt="Main Image"
                                    class="w-100" style="height: 400px; object-fit: cover;">
                            </div>

                            <!-- Thumbnails -->
                            <div class="slider-thumbs d-flex mt-2 gap-2 overflow-auto">
                                <div class="d-flex flex-nowrap gap-2">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Nama, Kota, Provinsi, dan Deskripsi di bawah gambar -->
                    <div class="mt-4">
                        <h3 id="destination_name" class="mb-3" style="font-weight: 800">Candi Borobudur</h3>
                        <div class="mb-3">
                            <div class="row">
                                <div class="col-md-3">Kota</div>
                                <div class="col-md-1">:</div>
                                <div id="city_name" class="col-md-8">Magelang</div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">Provinsi</div>
                                <div class="col-md-1">:</div>
                                <div id="province_name" class="col-md-8">Jawa Tengah</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Peta Lokasi Saja -->
        <div class="col-md-5">
            <div class="card">
                <div class="card-body">
                    <h4 class="mb-3" style="font-weight: 800">Lokasi Destinasi</h4>
                    <div class="map-container rounded overflow-hidden" style="height: 350px;">
                        <iframe id="map-iframe" class="w-100 h-100"
                            src="https://maps.google.com/maps?width=100%25&amp;height=600&amp;hl=en&amp;q=Candi+Borobudur&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed">
                        </iframe>
                    </div>
                    <h4 class="mt-4 mb-3" style="font-weight: 800">Deskripsi Destinasi</h4>
                    <p id="destination_description">
                        Lorem ipsum dolor sit amet consectetur. Ullamcorper id at ut aenean lectus eget. Magna dignissim
                        orci tellus sit proin sed aliquam eget ultrices.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <div class="text-end">
        <button id="kembali" type="button" class="btn btn-secondary">
            <span><strong>Kembali</strong></span>
        </button>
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

    <!-- Scripts -->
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
    <script>
        window.backendUrl = "{{ config('app.backendUrl') }}";
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const destinationId = window.location.pathname.split("/").pop();

            fetch(`${window.backendUrl}/api/destinations/${destinationId}`)
                .then(res => res.json())
                .then(result => {
                    if (result.success) {
                        console.log('Berhasil:', result);
                        const data = result.data;
                        if (Array.isArray(data) && data.length > 0) {
                            const destination = data[0];
                            if (destination.images) {
                                console.log('Images:', destination.images);
                            } else {
                                console.log('No images found in destination');
                            }
                        } else {
                            console.log('No destination data found');
                        }
                        if (data.images && data.images[0]?.image_path) {
                            document.getElementById('main-image').src = window.backendUrl + '/storage/' + data
                                .thumbnail;
                        }

                        const thumbnailContainer = document.querySelector('.slider-thumbs .d-flex.flex-nowrap');
                        if (data.images && data.images.length > 0) {
                            // Kosongkan container thumbnail
                            thumbnailContainer.innerHTML = '';

                            // Tambahkan thumbnail berdasarkan data API
                            data.images.forEach((image, index) => {
                                const imgElement = document.createElement('img');
                                imgElement.classList.add('thumb');
                                imgElement.classList.add('active'); // Tambahkan class 'active' untuk thumbnail pertama
                                imgElement.src = `${window.backendUrl}/storage/${image.image_path}`;
                                imgElement.alt = `Thumbnail ${index + 1}`;
                                imgElement.onclick = function() {
                                    changeImage(imgElement);
                                };

                                thumbnailContainer.appendChild(imgElement);
                            });
                        }

                        const destinationNameElement = document.getElementById('destination_name');
                        if (destinationNameElement) destinationNameElement.textContent = data
                            .destination_name ?? '-';

                        if (data.destination_description) {
                            const tempDiv = document.createElement('div');
                            tempDiv.innerHTML = data.destination_description;
                            const destinationDescriptionElement = document.getElementById(
                                'destination_description');
                            if (destinationDescriptionElement) {
                                destinationDescriptionElement.textContent = tempDiv.textContent || tempDiv
                                    .innerText;
                            }
                        }
                        const cityNameElement = document.getElementById('city_name');
                        if (cityNameElement) cityNameElement.textContent = data.city?.city_name ?? '-';

                        const provinceNameElement = document.getElementById('province_name');
                        if (provinceNameElement) provinceNameElement.textContent = data.city?.province
                            ?.province_name ?? '-';

                        if (data.destination_name && data.city?.city_name && data.city?.province
                            ?.province_name) {
                            const query = encodeURIComponent(
                                `${data.destination_name}, ${data.city.city_name}, ${data.city.province.province_name}`
                            );
                            document.getElementById('map-iframe').src =
                                `https://maps.google.com/maps?width=100%25&height=600&hl=en&q=${query}&t=&z=14&ie=UTF8&iwloc=B&output=embed`;
                        }
                    } else {
                        console.error('Gagal:', result.message);
                    }
                })
                .catch(err => console.error('Error:', err));
        });
    </script>
@endsection
