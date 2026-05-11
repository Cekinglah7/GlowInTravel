@extends('admin.layouts.layouts')

@section('content')
    <x-breadcrumb pageTitle="Policy" pageSubtitle="Tambah Policy" />

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <form id="form-main" class="forms-sample">
                        <div class="col-lg-12 mb-3">
                            <label for="policy_title" class="form-label"><strong>Judul Policy <span class="text-danger">*</span></strong></label>
                            <input type="text" class="form-control border border-2" id="policy_title" name="policy_title" placeholder="Masukkan judul policy">
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label for="policy_text" class="form-label"><strong>Deskripsi Policy <span class="text-danger">*</span></strong></label>
                            <textarea id="policy_text" name="policy_text" class="form-control border border-2 text-editor" placeholder="Masukkan deskripsi policy"></textarea>
                        </div>
                    </form>
                    <div class="text-end">
                        <button type="button" class="btn btn-primary" id="submitButton">
                            <strong>Simpan</strong>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="text-end">
        <button id="kembali-policy" type="button" class="btn btn-secondary">
            <strong>Kembali</strong>
        </button>
    </div>

    {{-- Include CKEditor initialization and form submission script --}}
    <script>
        window.backendUrl = "{{ config('app.backendUrl') }}";

        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('kembali-policy').addEventListener('click', () => window.history.back());
            // Initialize rich text editor
            initCKEditor('.text-editor');

            const formMain = document.getElementById('form-main');
            const submitButton = document.getElementById('submitButton');

            submitButton.addEventListener('click', function() {
                // Sync CKEditor data
                const editorEl = document.querySelector('#policy_text');
                if (editorEl && editorEl.editorInstance) {
                    editorEl.value = editorEl.editorInstance.getData();
                }

                const formData = new FormData(formMain);
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                if (csrfToken) {
                    formData.append('_token', csrfToken);
                }

                // Debug: log form entries
                for (let [key, value] of formData.entries()) {
                    console.log(key, value);
                }

                fetch(window.backendUrl + '/api/policies', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + sessionStorage.getItem('token'),
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => response.ok ? response.json() : Promise.reject(response))
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: 'Policy telah ditambahkan.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => window.location.href = "{{ url('admin/policies') }}");
                    } else {
                        Swal.fire({
                            title: 'Gagal!',
                            text: data.message || 'Terjadi kesalahan saat menyimpan data.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(err => {
                    console.error('Fetch error:', err);
                    Swal.fire({
                        title: 'Error!',
                        text: 'Terjadi kesalahan pada sistem.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                });
            });
        });
    </script>
@endsection
