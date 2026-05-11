@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Icons" pageSubtitle="Tambah Icon" />

    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <form class="row forms-sample-icon" enctype="multipart/form-data">
                        <!-- Toggle between Iconify picker or SVG upload -->
                        <div class="col-12 mb-3">
                            <label class="form-label"><strong>Pilih Tipe Icon</strong></label>
                            <div>
                                <label class="me-3">
                                    <input type="radio" name="icon_type" value="library" checked>
                                    Dari Library
                                </label>
                                <label>
                                    <input type="radio" name="icon_type" value="upload">
                                    Upload File SVG
                                </label>
                            </div>
                        </div>

                        <!-- Iconify picker with modal -->
                        <div class="col-md-6 mb-3 icon-library-picker">
                            <label class="form-label"><strong>Pilih Iconify Icon</strong></label>
                            <div class="input-group">
                                <input type="text" name="icon" id="icon_name_library" class="form-control" placeholder="Klik 'Pilih Icon'" readonly required>
                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#iconPickerModal">Pilih Icon</button>
                            </div>
                            <small class="text-danger" id="error-icon"></small>
                            <div id="icon_preview" class="mt-2"></div>
                        </div>

                        <!-- File upload input -->
                        <div class="col-md-6 mb-3 icon-file-upload d-none">
                            <label for="icon_file" class="form-label"><strong>Upload Icon SVG</strong></label>
                            <input type="file" name="icon_file" id="icon_file" class="form-control border-2" accept="image/svg+xml">
                            <small class="text-danger" id="error-icon-file"></small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="icon_name" class="form-label"><strong>Icon Label</strong></label>
                            <input type="text" name="icon_name" id="icon_name" class="form-control border-2" placeholder="Masukkan nama icon" required>
                            <small class="text-danger" id="error-name"></small>
                        </div>

                        <div class="text-end col-12">
                            <button type="submit" class="btn btn-primary" style="background-color: #dbffec;color: #0eb369; border-color: #dbffec">
                                <strong>Simpan Icon</strong>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="text-end mt-2">
            <button id="kembali-icons" type="button" class="btn btn-secondary">
                <strong>Kembali</strong>
            </button>
        </div>
    </div>

    <!-- Icon Picker Modal -->
    <div class="modal fade" id="iconPickerModal" tabindex="-1" aria-labelledby="iconPickerLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="modal-title" id="iconPickerLabel">Pilih Iconify Icon</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body">
                    <input type="text" id="icon-search" class="form-control mb-3" placeholder="Cari icon...">
                    <div id="icon-grid" class="d-flex flex-wrap gap-2" style="max-height: 400px; overflow-y: auto;"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            window.backendUrl = "{{ config('app.backendUrl') }}";
            document.getElementById('kembali-icons').addEventListener('click', () => window.history.back());

            const form = document.querySelector('.forms-sample-icon');
            const typeRadios = document.getElementsByName('icon_type');
            const libraryPicker = document.querySelector('.icon-library-picker');
            const fileUpload = document.querySelector('.icon-file-upload');
            const libraryInput = document.getElementById('icon_name_library');
            const iconPreview = document.getElementById('icon_preview');
            const fileInput = document.getElementById('icon_file');
            const errorIcon = document.getElementById('error-icon');
            const errorIconFile = document.getElementById('error-icon-file');

            // Toggle between library and upload
            typeRadios.forEach(radio => {
                radio.addEventListener('change', () => {
                    if (radio.value === 'library' && radio.checked) {
                        libraryPicker.classList.remove('d-none');
                        fileUpload.classList.add('d-none');
                        fileInput.removeAttribute('required');
                        libraryInput.setAttribute('required', true);
                    } else if (radio.value === 'upload' && radio.checked) {
                        libraryPicker.classList.add('d-none');
                        fileUpload.classList.remove('d-none');
                        libraryInput.removeAttribute('required');
                        fileInput.setAttribute('required', true);
                    }
                });
            });

            // Icon Picker logic
            const iconGrid = document.getElementById('icon-grid');
            const searchInput = document.getElementById('icon-search');
            let timeout;

            async function searchIcons(query) {
                const res = await fetch(`https://api.iconify.design/search?query=${query}`);
                const json = await res.json();
                return json.icons || [];
            }

            function renderIcons(icons) {
                iconGrid.innerHTML = '';
                icons.forEach(name => {
                    const el = document.createElement('div');
                    el.className = 'p-2 border rounded cursor-pointer';
                    el.innerHTML = `<iconify-icon icon="${name}" width="32" height="32"></iconify-icon>`;
                    el.addEventListener('click', () => {
                        libraryInput.value = name;
                        iconPreview.innerHTML = `<iconify-icon icon=\"${name}\" width=\"32\" height=\"32\"></iconify-icon>`;
                        new bootstrap.Modal(document.getElementById('iconPickerModal')).hide();
                    });
                    iconGrid.appendChild(el);
                });
            }

            searchInput.addEventListener('input', () => {
                clearTimeout(timeout);
                timeout = setTimeout(async () => {
                    const icons = await searchIcons(searchInput.value);
                    renderIcons(icons);
                }, 300);
            });

            // Initiate with popular icons
            (async () => {
                const icons = await searchIcons('home');
                renderIcons(icons);
            })();

            // Form submit
            form.addEventListener('submit', async function(event) {
                event.preventDefault();
                errorIcon.textContent = '';
                errorIconFile.textContent = '';

                const formData = new FormData();
                const iconType = document.querySelector('input[name="icon_type"]:checked').value;

                if (iconType === 'library') {
                    formData.append('icon', `https://api.iconify.design/${libraryInput.value.trim()}.svg`);
                } else {
                    formData.append('icon', fileInput.files[0]);
                }
                formData.append('icon_name', document.getElementById('icon_name').value);

                try {
                    const response = await fetch(window.backendUrl + '/api/icons', {
                        method: 'POST',
                        headers: { 
                            'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                            'Accept':'application/json'
                        },
                        body: formData
                    });
                    const data = await response.json();
                    if (response.ok && data.success) {
                        Swal.fire({ title: 'Berhasil!', text: 'Icon berhasil ditambahkan.', icon: 'success' })
                            .then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = "{{ url('admin/icons') }}";
                                }
                            });
                    } else {
                        const errors = data.errors || {};
                        if (iconType === 'library') {
                            errorIcon.textContent = errors.icon ? errors.icon[0] : '';
                        } else {
                            errorIconFile.textContent = errors.icon_file ? errors.icon_file[0] : '';
                        }
                        document.getElementById('error-name').textContent = errors.icon_name ? errors.icon_name[0] : '';
                        Swal.fire({ title: 'Gagal!', text: data.message || 'Terjadi kesalahan saat menyimpan.', icon: 'error' });
                    }
                } catch (error) {
                    console.error(error);
                    Swal.fire({ title: 'Error!', text: error.message || 'Kesalahan sistem.', icon: 'error' });
                }
            });
        });
    </script>
@endsection
