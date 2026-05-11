@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb
        pageTitle="Artikel"
        pageSubtitle="Detail Artikel"
    />

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body" style="padding: 0px 100px">
                    <!-- Title -->
                    <h2 id="information-title" class="fw-bold mb-3 mt-5 text-center" style="font: bold"></h2>

                    <!-- Metadata -->
                    <div class="d-flex flex-wrap justify-content-center text-muted small mb-3">
                        <div class="me-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: black; width: 20px; height: 20px;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                            </svg>
                            Dipublikasikan pada: <span id="publish-date"></span>
                        </div>
                        <div class="me-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: black; width: 20px; height: 20px;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                            </svg>
                            Kategori Informasi: <span id="information-type"></span>
                        </div>
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="black" class="size-6" style="width: 20px; height: 20px;">    
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                            </svg>
                            Dibuat Oleh: <span id="writer"></span>
                        </div>
                    </div>

                    <!-- Images -->
                    <div class="description-images mb-4 overflow-hidden d-flex justify-content-center">
                        <div class="thumbnail-images position-relative text-center w-100">
                            <!-- Main Image -->
                            <div class="slider-store rounded overflow-hidden mx-auto" style="height: auto; width: auto; max-width: 1200px;">
                                <img id="main-image" src="" alt="Main Image" style="width: 100%; height: auto; object-fit: cover;">
                            </div>

                            <!-- Thumbnails -->
                            <div class="slider-thumbs d-flex mt-2 gap-2 overflow-auto justify-content-center">
                                <div id="thumbnails-container" class="d-flex flex-nowrap gap-2" style="width: max-content;">
                                    <!-- Thumbnails will be dynamically populated -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div id="description" style="font-size: 16px; text-align: justify;" class="mb-5"></div>

                    <!-- Tags -->
                    <div id="tags-container" class="d-flex flex-wrap justify-content-center gap-3 mb-5">
                        <!-- Tags will be dynamically populated -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.backendUrl = "{{ config('app.backendUrl') }}";
        document.addEventListener('DOMContentLoaded', function() {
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
                    console.log('fetched data:', data);
                    document.getElementById('information-title').textContent = data.data.title;

                    // Populate metadata
                    const publishDate = new Date(data.data.created_at);
                    document.getElementById('publish-date').textContent = publishDate.toLocaleDateString('id-ID', {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                    }) || 'Tanggal tidak tersedia';
                    document.getElementById('information-type').textContent = data.data.information_type_name || 'Tipe tidak tersedia';
                    document.getElementById('writer').textContent = data.data.writer || 'Penulis tidak tersedia';

                    // Populate main image (fixed from thumbnail)
                    const mainImage = document.getElementById('main-image');
                    if (data.data.thumbnail) {
                        mainImage.src = window.backendUrl + '/storage/' + data.data.thumbnail;    
                    } else {
                        mainImage.src = "{{ asset('assets/images/default-thumbnail.jpg') }}"; // Default image
                    }

                    // Populate thumbnails
                    const thumbnailsContainer = document.getElementById('thumbnails-container');
                    thumbnailsContainer.innerHTML = ''; // Clear existing thumbnails
                    if (data.data.images && data.data.images.length > 0) {
                        data.data.images.forEach((image, index) => {
                            const imgElement = document.createElement('img');
                            imgElement.className = 'thumb';
                            imgElement.style.opacity = '1'; // Ensure no opacity
                            imgElement.src = window.backendUrl + '/storage/' + image.image_path;
                            imgElement.alt = `Thumbnail ${index + 1}`;
                            thumbnailsContainer.appendChild(imgElement);
                        });
                    }

                    // Populate description
                    document.getElementById('description').innerHTML = data.data.description || 'Deskripsi tidak tersedia';

                    // Populate tags
                    const tagsContainer = document.getElementById('tags-container');
                    tagsContainer.innerHTML = ''; // Clear existing tags
                    if (data.data.tags && data.data.tags.length > 0) {
                        data.data.tags.forEach(tag => {
                            const tagElement = document.createElement('span');
                            tagElement.className = 'badge';
                            tagElement.style.backgroundColor = 'darkgray';
                            tagElement.textContent = `#${tag}`;
                            tagsContainer.appendChild(tagElement);
                        });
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
        });
    </script>
@endsection