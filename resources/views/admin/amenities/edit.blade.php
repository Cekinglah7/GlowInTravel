@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Amenities" pageSubtitle="Edit Amenities" />

    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <form id="form-amenity-edit" class="row forms-sample-amenity" enctype="multipart/form-data" novalidate>
                        @csrf
                        @method('PUT')

                        {{-- Pilih Ikon (tampilkan placeholder ikon saat ini) --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label"><strong>Pilih Ikon</strong></label>
                            <div id="selected-icon-display"
                                class="form-control border-2 rounded d-flex justify-content-center align-items-center p-3 text-center"
                                style="cursor:pointer; height: 152px;" data-bs-toggle="modal"
                                data-bs-target="#iconPickerModal">
                                {{-- placeholder akan diisi oleh JS dengan ikon saat ini --}}
                            </div>
                            <input type="hidden" name="icon_id" id="selected-icon-id">
                            <small class="text-danger" id="error-icon"></small>
                        </div>

                        {{-- Nama dan Tipe --}}
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="amenity_name" class="form-label"><strong>Nama Amenities</strong></label>
                                <input type="text" id="amenity_name" name="amenity_name" class="form-control border-2"
                                    placeholder="Masukkan nama amenities">
                                <small class="text-danger" id="error-name"></small>
                            </div>
                            <div class="mb-3">
                                <label for="amenity_type" class="form-label"><strong>Tipe Amenities</strong></label>
                                <div class="dropdown custom-dropdown mb-3">
                                    <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start"
                                        type="button" id="typeDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span class="placeholder" style="color: #adb5bd">Pilih Kategori</span>
                                    </button>
                                    <ul class="dropdown-menu w-100" id="typeOptions"></ul>
                                    <input type="hidden" name="amenity_type" id="amenity_type">
                                </div>
                                <small class="text-danger" id="error-type"></small>
                            </div>
                        </div>

                        {{-- Submit & Kembali --}}
                        <div class="text-end col-12">
                            <button type="submit" class="btn btn-primary"
                                style="background-color: #dbffec; color: #0eb369; border-color: #dbffec">
                                <strong>Update Amenities</strong>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="text-end mt-2">
            <button id="kembali-amenities" type="button" class="btn btn-secondary">
                <strong>Kembali</strong>
            </button>
        </div>
    </div>

    {{-- Modal Pemilih Ikon --}}
    <div class="modal fade" id="iconPickerModal" tabindex="-1" aria-labelledby="iconPickerLabel" aria-hidden="true"
        style="margin-top: 150px;">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-between align-items-center">
                    <h5 class="modal-title mb-0" id="iconPickerLabel">Pilih Ikon</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" id="icon-search" class="form-control mb-3" placeholder="Cari ikon...">
                    <div id="iconResults" class="d-flex flex-wrap gap-3" style="max-height: 400px; overflow-y: auto;"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('form-amenity-edit');
            const backBtn = document.getElementById('kembali-amenities');
            const nameInput = document.getElementById('amenity_name');
            const typeInput = document.getElementById('amenity_type');
            const typeDropdown = document.getElementById('typeDropdown');
            const typeOptions = document.getElementById('typeOptions');
            const iconDisplay = document.getElementById('selected-icon-display');
            const iconIdInput = document.getElementById('selected-icon-id');
            const errorIcon = document.getElementById('error-icon');
            const errorName = document.getElementById('error-name');
            const errorType = document.getElementById('error-type');
            let allIcons = [];

            backBtn.addEventListener('click', () => window.history.back());
            const parts = window.location.pathname.split('/');
            const amenityId = parts.pop();
            window.backendUrl = "{{ config('app.backendUrl') }}";

            // 1) Load existing amenity & set placeholder icon
            fetch(`${window.backendUrl}/api/amenities/${amenityId}`, {
                    headers: {
                        'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(json => {
                    const a = json.data;
                    nameInput.value = a.amenity_name;
                    typeInput.value = a.amenity_type;
                    typeDropdown.querySelector('.placeholder').textContent = a.amenity_type;
                    iconIdInput.value = a.icon_id;

                    // tampilkan icon saat ini sebagai placeholder
                    const ico = a.icon;
                    const url = ico.icon.startsWith('http') ?
                        ico.icon :
                        `${window.backendUrl}/storage/${ico.icon}`;
                    iconDisplay.innerHTML = `<img src="${url}" width="45" height="45" />`;
                })
                .catch(() => Swal.fire('Error!', 'Gagal memuat data amenities.', 'error'));

            // 2) Load all icons
            fetch(`${window.backendUrl}/api/icons`, {
                    headers: {
                        'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(json => allIcons = json.data);

            // 3) Populate tipe dropdown
            ['Include', 'Exclude'].forEach(val => {
                const item = document.createElement('a');
                item.className = 'dropdown-item';
                item.textContent = val;
                item.dataset.value = val;
                item.addEventListener('click', () => {
                    typeInput.value = val;
                    typeDropdown.querySelector('.placeholder').textContent = val;
                });
                typeOptions.appendChild(item);
            });

            // 4) Icon picker
            const container = document.getElementById('iconResults');
            const searchInput = document.getElementById('icon-search');

            function renderIcons(list) {
                container.innerHTML = '';
                list.forEach(icon => {
                    const w = document.createElement('div');
                    w.className = 'p-1 border rounded text-center';
                    w.style.width = '60px';
                    w.style.cursor = 'pointer';

                    const img = document.createElement('img');
                    img.src = icon.icon.startsWith('http') ?
                        icon.icon :
                        `${window.backendUrl}/storage/${icon.icon}`;
                    img.alt = icon.icon_name;
                    img.width = 32;
                    img.height = 32;

                    const lbl = document.createElement('small');
                    lbl.textContent = icon.icon_name;
                    lbl.style.display = 'block';
                    lbl.style.fontSize = '10px';
                    lbl.style.marginTop = '4px';

                    w.append(img, lbl);
                    w.addEventListener('click', () => {
                        iconIdInput.value = icon.icon_id;
                        iconDisplay.innerHTML = `<img src="${img.src}" width="45" height="45" />`;
                        bootstrap.Modal.getInstance(document.getElementById('iconPickerModal'))
                            .hide();
                    });
                    container.appendChild(w);
                });
            }
            document.getElementById('iconPickerModal').addEventListener('shown.bs.modal', () => {
                renderIcons(allIcons);
                searchInput.value = '';
            });
            searchInput.addEventListener('input', () => {
                const term = searchInput.value.toLowerCase();
                renderIcons(allIcons.filter(i => i.icon_name.toLowerCase().includes(term)));
            });

            // 5) Submit update
            form.addEventListener('submit', async e => {
                e.preventDefault();
                errorIcon.textContent = '';
                errorName.textContent = '';
                errorType.textContent = '';

                const fd = new FormData(form);
                fd.append('_method', 'PUT');

                const res = await fetch(`${window.backendUrl}/api/amenities/${amenityId}`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                        'Accept': 'application/json'
                    },
                    body: fd
                });
                const d = await res.json();

                if (res.ok && d.success) {
                    Swal.fire('Berhasil!', 'Amenities berhasil diperbarui.', 'success')
                        .then(() => window.location.href = "{{ url('admin/amenities') }}");
                } else {
                    errorIcon.textContent = d.errors?.icon_id?.[0] || '';
                    errorName.textContent = d.errors?.amenity_name?.[0] || '';
                    errorType.textContent = d.errors?.amenity_type?.[0] || '';
                    Swal.fire('Gagal!', 'Validasi gagal.', 'error');
                }
            });
        });
    </script>
@endsection
