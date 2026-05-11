@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Amenities" pageSubtitle="Tambah Amenities" />

    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <form class="row forms-sample-amenity">
                        <div class="col-md-4 mb-3">
                            <label class="form-label"><strong>Ikon Amenities</strong></label>
                            <div id="selected-icon-display"
                                class="form-control border-2 rounded d-flex flex-column justify-content-center align-items-center p-3 text-center"
                                style="cursor:pointer; height: 152px;" data-bs-toggle="modal"
                                data-bs-target="#iconPickerModal">
                                <p class="text-muted">Klik untuk memilih ikon</p>
                            </div>
                            <input type="hidden" name="icon_id" id="selected-icon-id">
                            <small class="text-danger" id="error-icon"></small>
                        </div>
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="amenity_name" class="form-label"><strong>Nama Amenities</strong></label>
                                <input type="text" id="amenity_name" name="amenity_name"
                                    class="form-control border-2 mb-3" placeholder="Masukkan nama amenities">
                                <small class="text-danger" id="error-name"></small>
                            </div>
                            <div class="mb-3">
                                <label for="amenity_type" class="form-label"><strong>Tipe Amenities</strong></label>
                                <div class="dropdown custom-dropdown custom mb-3">
                                    <button class="dropdown-toggle" type="button" id="typeDropdown"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <span class="placeholder" style="color: #adb5bd">Pilih Kategori</span>
                                    </button>
                                    <ul class="dropdown-menu w-100" id="typeOptions"></ul>
                                    <input type="hidden" name="amenity_type" id="amenity_type">
                                </div>
                                <small class="text-danger" id="error-type"></small>
                            </div>
                        </div>
                        <div class="text-end col-12">
                            <button type="submit" class="btn btn-primary"
                                style="background-color: #dbffec;color: #0eb369; border-color: #dbffec">
                                <strong>Simpan</strong>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="text-end">
            <button id="kembali-amenities" type="button" class="btn btn-secondary">
                <strong>Kembali</strong>
            </button>
        </div>
    </div>

    <!-- Modal Pilih Ikon -->
    <div class="modal fade" id="iconPickerModal" tabindex="-1" aria-labelledby="iconPickerLabel" aria-hidden="true"
        style="margin-top: 150px;">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-between align-items-center">
                    <h5 class="modal-title mb-0" id="iconPickerLabel">Pilih Ikon</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" id="icon-search" class="form-control mb-3"
                        placeholder="Cari icon berdasarkan nama...">
                    <div id="iconResults" class="d-flex flex-wrap gap-3" style="max-height: 400px; overflow-y: auto;"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            window.backendUrl = "{{ config('app.backendUrl') }}";
            document.getElementById('kembali-amenities').addEventListener('click', () => window.history.back());

            const form = document.querySelector('.forms-sample-amenity');
            let allIcons = [];

            // Fetch list of icons from API
            fetch(window.backendUrl + '/api/icons', {
                    headers: {
                        'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(json => {
                    allIcons = json.data;
                })
                .catch(console.error);

            // Populate type dropdown
            ['Include', 'Exclude'].forEach(val => {
                const a = document.createElement('a');
                a.className = 'dropdown-item';
                a.setAttribute('data-value', val);
                a.textContent = val.charAt(0).toUpperCase() + val.slice(1);
                a.addEventListener('click', () => {
                    document.getElementById('amenity_type').value = val;
                    document.querySelector('#typeDropdown .placeholder').textContent = a
                    .textContent;
                });
                document.getElementById('typeOptions').appendChild(a);
            });

            const container = document.getElementById('iconResults');
            const searchInput = document.getElementById('icon-search');

            function renderIcons(icons) {
                container.innerHTML = '';
                icons.forEach(icon => {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'p-1 border rounded';
                    wrapper.style.width = '60px';
                    wrapper.style.textAlign = 'center';
                    wrapper.style.cursor = 'pointer';

                    const img = document.createElement('img');
                    img.src = icon.icon.startsWith('http') ? icon.icon : window.backendUrl + '/storage/' +
                        icon.icon;
                    img.alt = icon.icon_name;
                    img.style.width = '32px';
                    img.style.height = '32px';

                    const label = document.createElement('small');
                    label.textContent = icon.icon_name;
                    label.style.display = 'block';
                    label.style.fontSize = '10px';
                    label.style.marginTop = '4px';

                    wrapper.appendChild(img);
                    wrapper.appendChild(label);

                    wrapper.addEventListener('click', () => {
                        document.getElementById('selected-icon-display').innerHTML =
                            `<img src="${img.src}" width="45" height="45" />`;
                        document.getElementById('selected-icon-id').value = icon.icon_id;
                        bootstrap.Modal.getInstance(document.getElementById('iconPickerModal'))
                            .hide();
                    });

                    container.appendChild(wrapper);
                });
            }

            // Show modal and initially render all icons
            document.getElementById('iconPickerModal').addEventListener('shown.bs.modal', () => {
                renderIcons(allIcons);
                searchInput.value = '';
            });

            // Filter by icon_name
            searchInput.addEventListener('input', () => {
                const term = searchInput.value.trim().toLowerCase();
                const filtered = allIcons.filter(icon =>
                    icon.icon_name.toLowerCase().includes(term)
                );
                renderIcons(filtered);
            });

            // Form submit handler
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                const formData = new FormData(form);
                try {
                    const response = await fetch(window.backendUrl + '/api/amenities', {
                        method: 'POST',
                        headers: {
                            'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                            'Accept': 'application/json'
                        },
                        body: formData
                    });
                    const data = await response.json();
                    if (response.ok && data.success) {
                        Swal.fire({
                                title: 'Berhasil!',
                                text: 'Amenities berhasil ditambahkan.',
                                icon: 'success'
                            })
                            .then(() => window.history.back());
                    } else {
                        document.getElementById('error-icon').textContent = data.errors?.icon_id?.[0] ||
                            '';
                        document.getElementById('error-name').textContent = data.errors?.amenity_name?.[
                            0
                        ] || '';
                        document.getElementById('error-type').textContent = data.errors?.amenity_type?.[
                            0
                        ] || '';
                        Swal.fire({
                            title: 'Gagal!',
                            text: data.message,
                            icon: 'error'
                        });
                    }
                } catch (err) {
                    console.error(err);
                    Swal.fire({
                        title: 'Error!',
                        text: err.message || 'Kesalahan sistem',
                        icon: 'error'
                    });
                }
            });
        });
    </script>
@endsection
