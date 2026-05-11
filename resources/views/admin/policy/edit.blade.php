@extends('admin.layouts.layouts')

@section('content')
    <x-breadcrumb pageTitle="Policy" pageSubtitle="Edit Policy" />

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <form id="form-main" class="forms-sample">
                        <input type="hidden" id="policy_id" name="policy_id">

                        <div class="col-lg-12 mb-3">
                            <label for="policy_title" class="form-label"><strong>Judul Policy <span
                                        class="text-danger">*</span></strong></label>
                            <input type="text" class="form-control border border-2" id="policy_title" name="policy_title"
                                placeholder="Masukkan judul policy">
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label for="policy_text" class="form-label"><strong>Deskripsi Policy <span
                                        class="text-danger">*</span></strong></label>
                            <textarea id="policy_text" name="policy_text" class="form-control border border-2 text-editor"
                                placeholder="Masukkan deskripsi policy"></textarea>
                        </div>
                    </form>
                    <div class="text-end">
                        <button type="button" class="btn btn-primary" id="submitButton"><strong>Update</strong></button>
                        <button type="button" class="btn btn-secondary" id="cancelButton"><strong>Batal</strong></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.backendUrl = "{{ config('app.backendUrl') }}";

        document.addEventListener('DOMContentLoaded', function() {
            // Extract policyId from URL
            const segments = window.location.pathname.split('/').filter(seg => seg);
            const policyId = segments.pop();
            document.getElementById('policy_id').value = policyId;

            // Initialize CKEditor for text-editor class
            initCKEditor('.text-editor');

            // Fetch existing policy
            fetch(`${window.backendUrl}/api/policies/${policyId}`, {
                    headers: {
                        'Authorization': 'Bearer ' + sessionStorage.getItem('token'),
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.ok ? res.json() : Promise.reject(res))
                .then(data => {
                    const policy = data.data;
                    // Populate title
                    document.getElementById('policy_title').value = policy.policy_title;
                    // Populate editor content using instance
                    const editorInstance = editorInstances['policy_text'];
                    if (editorInstance) {
                        editorInstance.setData(policy.policy_text);
                    } else {
                        console.warn('CKEditor instance not found for policy_text');
                    }
                })
                .catch(err => {
                    console.error('Error loading policy:', err);
                    Swal.fire({
                        title: 'Error',
                        text: 'Gagal memuat data policy.',
                        icon: 'error'
                    });
                });

            // Cancel button
            document.getElementById('cancelButton').addEventListener('click', () => window.history.back());

            // Submit update
            document.getElementById('submitButton').addEventListener('click', function() {
                // Sync editor data back to textarea
                const editorEl = document.getElementById('policy_text');
                const editorInstance = editorInstances['policy_text'];
                if (editorInstance) {
                    editorEl.value = editorInstance.getData();
                }

                const formMain = document.getElementById('form-main');
                const formData = new FormData(formMain);
                formData.append('_method', 'PUT');
                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                if (csrf) formData.append('_token', csrf);

                fetch(`${window.backendUrl}/api/policies/${policyId}`, {
                        method: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + sessionStorage.getItem('token'),
                            'Accept': 'application/json',
                            'X-HTTP-Method-Override': 'PUT'
                        },
                        body: formData
                    })
                    .then(res => res.ok ? res.json() : Promise.reject(res))
                    .then(resp => {
                        if (resp.success) {
                            Swal.fire({
                                    title: 'Berhasil!',
                                    text: 'Policy berhasil diperbarui.',
                                    icon: 'success',
                                    confirmButtonText: 'OK'
                                })
                                .then(() => window.location.href = "{{ url('admin/policies') }}");
                        } else {
                            Swal.fire({
                                title: 'Gagal!',
                                text: resp.message || 'Terjadi kesalahan.',
                                icon: 'error'
                            });
                        }
                    })
                    .catch(err => {
                        console.error('Update error:', err);
                        Swal.fire({
                            title: 'Error!',
                            text: 'Terjadi kesalahan pada sistem.',
                            icon: 'error'
                        });
                    });
            });
        });
    </script>
@endsection
