@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="FAQ" pageSubtitle="Tambah FAQ" />
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <form class="row forms-sample">
                        <div class="col-lg-6 mb-3">
                            <label for="faq_category" class="form-label"><strong>Kategori FAQ</strong></label>
                            <div class="dropdown custom-dropdown custom">
                                <button class="dropdown-toggle" type="button" id="categoryDropdown"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="placeholder" style="color: #adb5bd; font-size: medium">Pilih
                                        Kategori</span>
                                </button>
                                <ul class="dropdown-menu w-100" aria-labelledby="categoryDropdown">
                                    <li><a class="dropdown-item" value="General" data-value="General">General</a></li>
                                    <li><a class="dropdown-item" value="Package" data-value="Package">Package</a></li>
                                </ul>
                                <input type="hidden" name="faq_category_name" id="faq_category_name">
                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        const dropdownItems = document.querySelectorAll('.dropdown-item');
                                        const hiddenInput = document.getElementById('faq_category_name');
                                        const placeholder = document.querySelector('#categoryDropdown .placeholder');

                                        dropdownItems.forEach(item => {
                                            item.addEventListener('click', function(event) {
                                                event.preventDefault();
                                                const selectedValue = this.getAttribute('data-value');
                                                hiddenInput.value = selectedValue;
                                                placeholder.textContent = selectedValue;
                                                placeholder.style.color = '#000'; // Change color to indicate selection
                                            });
                                        });
                                    });
                                </script>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label for="faq_question" class="form-label"><strong>Pertanyaan FAQ</strong></label>
                            <input type="text" class="form-control border-2" id="faq_question" name="faq_question"
                                placeholder="Masukkan Pertanyaan">
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label for="faq_answer" class="form-label"><strong>Jawaban FAQ</strong></label>
                            <input type="text" class="form-control border-2" id="faq_answer" name="faq_answer"
                                placeholder="Masukkan Jawaban">
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary"
                                style="background-color: #dbffec;color: #0eb369; border-color: #dbffec">
                                <span><strong>Simpan</strong></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="text-end">
            <button id="kembali" type="button" class="btn btn-secondary">
                <span><strong>Kembali</strong></span>
            </button>
        </div>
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
    <script>
        window.backendUrl = "{{ config('app.backendUrl') }}";
        document.addEventListener('DOMContentLoaded', function() {
            // Back button functionality
            document.getElementById('kembali').addEventListener('click', function() {
                window.history.back();
            });

            // Fetch and populate form data
            const faqId = window.location.pathname.split("/").pop();
            fetch(`${window.backendUrl}/api/faqs/${faqId}`, {
                method: 'GET',
                headers: {
                    'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data) {
                    document.getElementById('faq_category_name').value = data.data.faq_category_name;
                    document.querySelector('#categoryDropdown .placeholder').textContent = data.data.faq_category_name;
                    document.querySelector('#categoryDropdown .placeholder').style.color = '#000';
                    document.getElementById('faq_question').value = data.data.faq_question;
                    document.getElementById('faq_answer').value = data.data.faq_answer;
                }
            })
            .catch(error => {
                console.error('Error fetching FAQ data:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Gagal mengambil data FAQ: ' + error.message,
                });
            });

            // Async form submission
            const form = document.querySelector('.forms-sample');
            form.addEventListener('submit', async function(event) {
                event.preventDefault();

                const formData = new FormData(form);

                // Log formData contents
                for (let [key, value] of formData.entries()) {
                    console.log(`${key}: ${value}`);
                }
                try {
                    const response = await fetch(`${window.backendUrl}/api/faqs/${faqId}`, {
                        method: 'POST',
                        headers: {
                            'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                            'X-HTTP-Method-Override': 'PUT',
                            'Accept': 'application/json',
                        },
                        body: formData
                    });

                    if (response.ok) {
                        Swal.fire({
                            title: "Berhasil!",
                            text: "Data telah diubah.",
                            icon: "success",
                            confirmButtonText: "OK"
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href =
                                    "{{ url('admin/faqs') }}"; // Redirect to FAQ list page
                            }
                        });
                    } else {
                        const data = await response.json(); // Parse the response JSON
                        console.error('API returned error:', data);
                        Swal.fire({
                            title: "Gagal!",
                            text: data.message || "Terjadi kesalahan saat menyimpan data.",
                            icon: "error",
                            confirmButtonText: "OK"
                        });
                    }
                } catch (error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Gagal mengubah FAQ: ' + error.message,
                    });
                }
            });
        });
    </script>
@endsection
