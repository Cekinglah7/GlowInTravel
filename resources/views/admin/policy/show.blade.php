@extends('admin.layouts.layouts')

@section('content')
    {{-- Breadcrumb dengan subtitle dinamis --}}
    <x-breadcrumb pageTitle="Policy / Detail Policy" pageSubtitle="Detail Policy" />

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card border-2 rounded">
                <div class="card-header bg-white d-flex align-items-center">
                    <i class="mdi mdi-file-document-outline fs-4 text-primary me-2"></i>
                    <svg width="53" height="53" viewBox="0 0 53 53" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M11.0417 46.375C9.82708 46.375 8.78769 45.9429 7.9235 45.0787C7.05931 44.2145 6.62647 43.1744 6.625 41.9583V11.0417C6.625 9.82708 7.05783 8.78769 7.9235 7.9235C8.78917 7.05931 9.82856 6.62647 11.0417 6.625H41.9583C43.1729 6.625 44.213 7.05783 45.0787 7.9235C45.9444 8.78917 46.3765 9.82856 46.375 11.0417V41.9583C46.375 43.1729 45.9429 44.213 45.0787 45.0787C44.2145 45.9444 43.1744 46.3765 41.9583 46.375H11.0417ZM15.4583 37.5417H30.9167V33.125H15.4583V37.5417ZM15.4583 28.7083H37.5417V24.2917H15.4583V28.7083ZM15.4583 19.875H37.5417V15.4583H15.4583V19.875Z"
                            fill="#003DA6" />
                    </svg>
                    <strong id="policy_title"
                        style="width: 232px; height: 33px; left: 338px;
top: 251px; font-family: 'Nunito Sans'; line-height: 33px;
color: #003DA6;
font-style: normal;
font-weight: 800;
font-size: 24px;"></strong>

                </div>

                <hr class="mt-0 mb-0">

                <div class="card-body">
                    <div id="policy_text_display" class="p-3" style="min-height:200px; background:#fff;">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-end mt-3">
        <button type="button" class="btn btn-secondary" id="backButton">
            <strong>Kembali</strong>
        </button>
    </div>

    <script>
        window.backendUrl = "{{ config('app.backendUrl') }}";

        document.addEventListener('DOMContentLoaded', function() {
            const segments = window.location.pathname.split('/').filter(s => s);
            const policyId = segments.pop();

            const policyTitle = document.getElementById('policy_title');

            fetch(`${window.backendUrl}/api/policies/${policyId}`, {
                    headers: {
                        'Authorization': 'Bearer ' + sessionStorage.getItem('token'),
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.ok ? res.json() : Promise.reject(res))
                .then(resp => {
                    const policy = resp.data;
                    document.getElementById('policy_text_display').innerHTML = policy.policy_text;
                    document.getElementById('policy_title').innerHTML = policy.policy_title;

                })
                .catch(err => {
                    console.error('Error loading policy:', err);
                    Swal.fire({
                        title: 'Error',
                        text: 'Gagal memuat data policy.',
                        icon: 'error'
                    });
                });

            // Tombol kembali
            document.getElementById('backButton').addEventListener('click', () => {
                window.history.back();
            });
        });
    </script>
@endsection
