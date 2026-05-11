@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Icons" pageSubtitle="Edit Icon" />

    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    {{-- Form tanpa required HTML5 --}}
                    <form id="form-main" class="row forms-sample-icon" enctype="multipart/form-data" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Preview Icon Saat Ini -->
                        <div class="col-12 mb-3">
                            <label class="form-label"><strong>Icon Saat Ini</strong></label>
                            <div id="current-icon-preview" class="p-3 border rounded text-center" style="min-height:60px;">
                                Loading…
                            </div>
                        </div>

                        <!-- Toggle antara Library atau Upload -->
                        <div class="col-12 mb-3">
                            <label class="form-label"><strong>Pilih Tipe Icon</strong></label>
                            <div>
                                <label class="me-3">
                                    <input type="radio" name="icon_type" value="library"> Dari Library
                                </label>
                                <label>
                                    <input type="radio" name="icon_type" value="upload"> Upload File SVG
                                </label>
                            </div>
                        </div>

                        <!-- Picker Iconify -->
                        <div class="col-md-6 mb-3 icon-library-picker d-none">
                            <label class="form-label"><strong>Pilih Iconify Icon</strong></label>
                            <div class="input-group">
                                <input type="text" name="icon" id="icon_name_library" class="form-control"
                                    placeholder="Klik 'Pilih Icon'" readonly>
                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal"
                                    data-bs-target="#iconPickerModal">
                                    Pilih Icon
                                </button>
                            </div>
                            <small class="text-danger" id="error-icon"></small>
                            <div id="icon_preview" class="mt-2"></div>
                        </div>

                        <!-- Upload SVG -->
                        <div class="col-md-6 mb-3 icon-file-upload d-none">
                            <label class="form-label"><strong>Upload Icon SVG</strong></label>
                            <input type="file" name="icon_file" id="icon_file" class="form-control border-2"
                                accept="image/svg+xml">
                            <small class="text-danger" id="error-icon-file"></small>
                        </div>

                        <!-- Label Icon -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><strong>Icon Label</strong></label>
                            <input type="text" name="icon_name" id="icon_name" class="form-control border-2"
                                placeholder="Masukkan nama icon">
                            <small class="text-danger" id="error-name"></small>
                        </div>

                        <div class="text-end col-12">
                            <button type="submit" class="btn btn-primary"
                                style="background-color: #dbffec; color: #0eb369; border-color: #dbffec">
                                <strong>Update Icon</strong>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="text-end mt-2">
            <button id="kembali" type="button" class="btn btn-secondary">
                <strong>Kembali</strong>
            </button>
        </div>
    </div>

    <!-- Modal Icon Picker -->
    <div class="modal fade" id="iconPickerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="modal-title" id="iconPickerLabel">Pilih Iconify Icon</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                    <input type="text" id="icon-search" class="form-control mb-3" placeholder="Cari icon...">
                    <div id="icon-grid" class="d-flex flex-wrap gap-2" style="max-height:400px; overflow-y:auto;"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Elemen form
            const form = document.getElementById('form-main');
            const backBtn = document.getElementById('kembali');
            const typeRadios = document.getElementsByName('icon_type');
            const libPicker = document.querySelector('.icon-library-picker');
            const filePicker = document.querySelector('.icon-file-upload');
            const libInput = document.getElementById('icon_name_library');
            const fileInput = document.getElementById('icon_file');
            const preview = document.getElementById('icon_preview');
            const currentPrv = document.getElementById('current-icon-preview');
            const nameInput = document.getElementById('icon_name');
            const errIcon = document.getElementById('error-icon');
            const errFile = document.getElementById('error-icon-file');
            const errName = document.getElementById('error-name');
            const iconGrid = document.getElementById('icon-grid');
            const iconSearch = document.getElementById('icon-search');

            window.backendUrl = "{{ config('app.backendUrl') }}";
            backBtn.addEventListener('click', () => window.history.back());

            // ID dari URL
            const parts = window.location.pathname.split('/');
            const iconId = parts[parts.length - 1];

            let originalIcon = null;

            // 1) Fetch data icon
            fetch(`${window.backendUrl}/api/icons/${iconId}`, {
                    headers: {
                        'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.ok ? r.json() : Promise.reject(r.status))
                .then(json => {
                    const data = json.data;
                    nameInput.value = data.icon_name;
                    originalIcon = data.icon;
                    const raw = data.icon;

                    // Preview saat ini
                    if (/^https?:\/\//i.test(raw)) {
                        typeRadios[0].checked = true;
                        libPicker.classList.remove('d-none');
                        filePicker.classList.add('d-none');

                        const key = raw
                            .replace(/^https?:\/\/api\.iconify\.design\//, '')
                            .replace(/\.svg$/, '');

                        libInput.value = key;
                        preview.innerHTML =
                            `<iconify-icon icon="${key}" width="32" height="32"></iconify-icon>`;
                        currentPrv.innerHTML =
                            `<iconify-icon icon="${key}" width="64" height="64"></iconify-icon>`;
                    } else {
                        typeRadios[1].checked = true;
                        filePicker.classList.remove('d-none');
                        libPicker.classList.add('d-none');

                        preview.innerHTML =
                            `<img src="${window.backendUrl}/storage/${raw}" width="32" height="32" />`;
                        currentPrv.innerHTML =
                            `<img src="${window.backendUrl}/storage/${raw}" width="64" height="64" alt="Current Icon"/>`;
                    }
                    // Trigger change untuk UI
                    typeRadios.forEach(r => r.dispatchEvent(new Event('change')));
                })
                .catch(err => {
                    console.error('Fetch icon error:', err);
                    Swal.fire({
                        title: 'Error!',
                        text: 'Gagal load data icon.',
                        icon: 'error'
                    });
                });

            // 2) Toggle UI
            typeRadios.forEach(radio => {
                radio.addEventListener('change', () => {
                    if (radio.value === 'library' && radio.checked) {
                        libPicker.classList.remove('d-none');
                        filePicker.classList.add('d-none');
                        errIcon.textContent = '';
                        errFile.textContent = '';
                    }
                    if (radio.value === 'upload' && radio.checked) {
                        filePicker.classList.remove('d-none');
                        libPicker.classList.add('d-none');
                        errIcon.textContent = '';
                        errFile.textContent = '';
                    }
                });
            });

            // 3) Iconify search & render
            let to;
            iconSearch.addEventListener('input', () => {
                clearTimeout(to);
                to = setTimeout(async () => {
                    const res = await fetch(
                        `https://api.iconify.design/search?query=${iconSearch.value}&limit=50`
                    );
                    const j = await res.json();
                    renderIcons(j.icons || []);
                }, 300);
            });

            function renderIcons(list) {
                iconGrid.innerHTML = '';
                list.forEach(name => {
                    const d = document.createElement('div');
                    d.className = 'p-2 border rounded cursor-pointer';
                    d.style.cursor = 'pointer';
                    d.innerHTML = `<iconify-icon icon="${name}" width="32" height="32"></iconify-icon>`;
                    d.onclick = () => {
                        libInput.value = name;
                        preview.innerHTML =
                            `<iconify-icon icon="${name}" width="32" height="32"></iconify-icon>`;
                        bootstrap.Modal.getInstance(document.getElementById('iconPickerModal')).hide();
                    };
                    iconGrid.appendChild(d);
                });
            }
            // preload
            (async () => {
                const j = await (await fetch('https://api.iconify.design/search?query=home&limit=50'))
                    .json();
                renderIcons(j.icons);
            })();

            // 4) Submit update
            form.addEventListener('submit', async e => {
                e.preventDefault();
                errIcon.textContent = '';
                errFile.textContent = '';
                errName.textContent = '';

                const fd = new FormData();
                const ty = document.querySelector('input[name="icon_type"]:checked').value;

                // Logic pengiriman icon: baru / original
                if (ty === 'library') {
                    if (!libInput.value.trim()) {
                        if (originalIcon && /^https?:\/\//i.test(originalIcon)) {
                            fd.append('icon', originalIcon);
                        } else {
                            errIcon.textContent = 'Icon harus dipilih.';
                            return;
                        }
                    } else {
                        fd.append('icon', `https://api.iconify.design/${libInput.value}.svg`);
                    }
                } else {
                    if (fileInput.files.length === 0) {
                        if (originalIcon && !/^https?:\/\//i.test(originalIcon)) {
                            fd.append('icon', originalIcon);
                        } else {
                            errFile.textContent = 'File SVG harus diunggah.';
                            return;
                        }
                    } else {
                        const f = fileInput.files[0];
                        if (f.type !== 'image/svg+xml') {
                            errFile.textContent = 'Hanya file SVG yang diperbolehkan.';
                            return;
                        }
                        fd.append('icon', f);
                    }
                }

                // Validasi nama
                if (!nameInput.value.trim()) {
                    errName.textContent = 'Label icon wajib diisi.';
                    return;
                }
                fd.append('icon_name', nameInput.value);
                fd.append('_method', 'PUT');

                Swal.fire({
                    title: 'Menyimpan...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                const res = await fetch(`${window.backendUrl}/api/icons/${iconId}`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                        'Accept': 'application/json'
                    },
                    body: fd
                });

                let d;
                try {
                    d = await res.json();
                } catch {
                    Swal.fire({
                        title: 'Gagal!',
                        text: 'Server error.',
                        icon: 'error'
                    });
                    return;
                }

                if (res.ok && d.success) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Icon berhasil diperbarui.',
                        icon: 'success'
                    }).then(() => {
                        window.location.href = "{{ url('admin/icons') }}";
                    });
                } else {
                    const errs = d.errors || {};
                    errIcon.textContent = errs.icon?.[0] || '';
                    errFile.textContent = errs.icon_file?.[0] || '';
                    errName.textContent = errs.icon_name?.[0] || '';
                    Swal.fire({
                        title: 'Gagal!',
                        text: d.message || 'Validasi gagal.',
                        icon: 'error'
                    });
                }
            });
        });
    </script>
@endsection
