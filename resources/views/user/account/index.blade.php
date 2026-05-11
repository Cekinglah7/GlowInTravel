@extends('layouts.account.index')
@section('account-content')
    <div class="col-md-9">
        <div id="personal-info" class="p-4 bg-white rounded shadow-lg">
            <h3 class="mb-4">Basic Info</h3>
            <form id="form-main">
                <div class="mb-4 d-flex align-items-center justify-content-center">
                    <div class="position-relative rounded-circle border border-primary p-1 shadow-lg"
                        style="width: 190px; height: 190px; display: flex; justify-content: center; align-items: center;">

                        <!-- Profile Image -->
                        <img src="{{ asset('assets/images/bungalow.jpg') }}" alt="User Avatar" class="rounded-circle"
                            style="width: 180px; height: 180px; object-fit: cover;">

                        <!-- Edit Button -->
                        <button class="btn bg-white border-1 position-absolute"
                            style="top: 5px; right: 5px; border-radius: 50%; padding: 5px; border-color: #E15923;">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="#E15923" width="25" height="25">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label text-dark">Full Name</label>
                        <input type="text" class="form-control" id="fullName" name="name" placeholder="Enter name"
                            onfocus="this.style.borderColor='#E15923';" onblur="this.style.borderColor='';">
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label text-dark">Email</label>
                        <input type="email" class="form-control" id="emailAddress" name="email"
                            placeholder="Enter email" onfocus="this.style.borderColor='#E15923';"
                            onblur="this.style.borderColor='';">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="job" class="form-label text-dark">Job</label>
                        <input type="text" class="form-control" id="job" name="job"
                            placeholder="Enter your job" onfocus="this.style.borderColor='#E15923';"
                            onblur="this.style.borderColor='';">
                    </div>
                    <div class="col-md-6">
                        <label for="address" class="form-label text-dark">Address</label>
                        <input type="text" class="form-control" id="address" name="address"
                            placeholder="Enter your address" onfocus="this.style.borderColor='#E15923';"
                            onblur="this.style.borderColor='';">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label text-dark">Phone (Optional)</label>
                    <input type="text" class="form-control" id="phone" name="phone_number"
                        placeholder="Enter your phone number" onfocus="this.style.borderColor='#E15923';"
                        onblur="this.style.borderColor='';">
                </div>



                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary"
                        style="background-color: #E15923; border-color:#E15923; color: white" id="submitButton">Save
                        Changes</button>
                    <button type="reset" class="btn btn-primary"
                        style="background-color: white; border-color:#E15923; color: #E15923">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const userId = localStorage.getItem('user_id');

            fetch(`${window.backendUrl}/api/users/${userId}`, {
                    method: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + localStorage.getItem('token'),
                        'Accept': 'application/json',
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        const user = data.data;
                        console.log(user);

                        document.getElementById('fullName').value = user.name || '';
                        document.getElementById('emailAddress').value = user.email || '';
                        document.getElementById('job').value = user.job || '';
                        document.getElementById('address').value = user.address || '';
                        document.getElementById('phone').value = user.phone_number || '';
                    } else {
                        console.error("Failed to fetch user data:", data.message);
                    }
                })
                .catch(error => {
                    console.error("Error fetching user data:", error);
                })
        })
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const formMain = document.querySelector('#form-main');
            const submitButton = document.querySelector('#submitButton');
            const token = localStorage.getItem('token');
            const userId = localStorage.getItem('user_id');

            if (submitButton) {
                submitButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    console.log("Submit button clicked");
                    submitForm();
                })
            } else {
                console.error("Submit button not found.");
            }

            function submitForm() {
                if (!formMain) {
                    console.error("Form with ID 'form-main' not found.");
                    return;
                }

                const inputs = formMain.querySelectorAll('input[data-value]')
                inputs.forEach(input => {
                    const dataValue = input.getAttribute('data-value');
                    if (dataValue !== null) input.value = dataValue;
                });

                const formData = new FormData(formMain);

                for (let [key, value] of formData.entries()) {
                    console.log(`${key}:`, value);

                }

                fetch(`${window.backendUrl}/api/users/${userId}`, {
                        method: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + localStorage.getItem('token'),
                            'Accept': 'application/json',
                            'X-HTTP-Method-Override': 'PUT',
                        },
                        body: formData,
                    })
                    .then(response => {
                        if (!response.ok) {
                            console.error('Response not OK:', response.status, response.statusText);
                            return response.text().then(text => {
                                try {
                                    return JSON.parse(text);
                                } catch (e) {
                                    console.error('Raw error response:', text);
                                    throw new Error(`Server error: ${response.status}`);
                                }
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: "Berhasil!",
                                text: "Profil telah diubah.",
                                icon: "success",
                                confirmButtonText: "OK"
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href =
                                        "{{ url('/account') }}"; // Redirect to package list page
                                }
                            });
                        } else {
                            console.error('API returned error:', data);
                            Swal.fire({
                                title: "Gagal!",
                                text: data.message || "Terjadi kesalahan saat mengubah data.",
                                icon: "error",
                                confirmButtonText: "OK"
                            });
                        }
                    })
                    .catch(error => {
                        console.error("Update error:", error);
                        Swal.fire({
                            title: "Error!",
                            text: "Terjadi kesalahan pada sistem. Silakan coba lagi nanti.",
                            icon: "error",
                            confirmButtonText: "OK"
                        });
                    });
            }
        })
    </script>
@endsection
