@extends('layouts.landing')

@section('content')
    <!-- BreadCrumb Starts -->
    <section class="breadcrumb-main pb-20 pt-20" style="background-image: url(assets/images/bungalow.jpg);">
        <div class="section-shape section-shape1 top-inherit bottom-0" style="background-image: url(images/shape8.png);">
        </div>
        <div class="breadcrumb-outer">
            <div class="container">
                <div class="breadcrumb-content text-center">
                    <h1 class="mb-3">Booking</h1>
                    <nav aria-label="breadcrumb" class="d-block">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Booking</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <div class="dot-overlay"></div>
    </section>
    <!-- BreadCrumb Ends -->

    <!-- top Destination starts -->
    <section class="trending pt-6 pb-0 bg-lgrey">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 mb-4">
                    <div class="card shadow-sm">
                        <div class="row g-0 py-2">
                        <!-- Kolom Gambar -->
                        <div class="col-md-2 d-flex align-items-center">
                            <img src="{{ url('assets/images/bungalow.jpg') }}" class="img-fluid w-100"
                                style="object-fit: cover; border-radius: 8px; max-height: 120px;" alt="Bunaken Image">
                        </div>

                        <!-- Kolom Konten -->
                        <div class="col-md-7">
                            <div class="card-body d-flex flex-column justify-content-between h-100" style="padding: 5px">
                                <div>
                                    <h5 class="card-title fw-bold">
                                        Bunaken Dive Adventure – Explore the Underwater Paradise
                                    </h5>

                                    <div class="d-flex flex-wrap align-items-center mb-5">
                                        <span class="text-danger me-2">
                                            <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M10.3228 20.2892C10.3228 20.2892 3.66602 14.6828 3.66602 9.16634C3.66602 7.22142 4.43863 5.35616 5.8139 3.98089C7.18917 2.60562 9.05443 1.83301 10.9993 1.83301C12.9443 1.83301 14.8095 2.60562 16.1848 3.98089C17.5601 5.35616 18.3327 7.22142 18.3327 9.16634C18.3327 14.6828 11.6758 20.2892 11.6758 20.2892C11.3055 20.6302 10.6959 20.6265 10.3228 20.2892ZM10.9993 12.3747C11.4207 12.3747 11.8379 12.2917 12.2271 12.1305C12.6164 11.9692 12.9701 11.7329 13.268 11.435C13.5659 11.1371 13.8022 10.7834 13.9635 10.3941C14.1247 10.0049 14.2077 9.58766 14.2077 9.16634C14.2077 8.74502 14.1247 8.32782 13.9635 7.93856C13.8022 7.54931 13.5659 7.19563 13.268 6.89771C12.9701 6.59979 12.6164 6.36346 12.2271 6.20223C11.8379 6.04099 11.4207 5.95801 10.9993 5.95801C10.1484 5.95801 9.33239 6.29603 8.73071 6.89771C8.12904 7.49939 7.79102 8.31544 7.79102 9.16634C7.79102 10.0172 8.12904 10.8333 8.73071 11.435C9.33239 12.0367 10.1484 12.3747 10.9993 12.3747Z" fill="#E15223"/>
                                            </svg> Manado, North Sulawesi
                                        </span>
                                        <span class="text-muted me-3">Type Package: <strong>Limited</strong></span>
                                        <span class="text-muted">Category Package: <strong>Open Trip</strong></span>
                                    </div>

                                    <div class="text-muted">
                                        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M10.084 15.583H11.9173V10.083H10.084V15.583ZM11.0007 8.24967C11.2604 8.24967 11.4782 8.16167 11.6542 7.98567C11.8302 7.80967 11.9179 7.59212 11.9173 7.33301C11.9167 7.0739 11.8287 6.85634 11.6533 6.68034C11.4779 6.50434 11.2604 6.41634 11.0007 6.41634C10.7409 6.41634 10.5234 6.50434 10.348 6.68034C10.1726 6.85634 10.0846 7.0739 10.084 7.33301C10.0834 7.59212 10.1714 7.80998 10.348 7.98659C10.5246 8.1632 10.7422 8.2509 11.0007 8.24967ZM11.0007 20.1663C9.7326 20.1663 8.54093 19.9256 7.42565 19.444C6.31038 18.9625 5.34024 18.3095 4.51524 17.4851C3.69024 16.6607 3.03726 15.6906 2.55632 14.5747C2.07537 13.4588 1.8346 12.2671 1.83399 10.9997C1.83337 9.73223 2.07415 8.54056 2.55632 7.42467C3.03849 6.30879 3.69146 5.33865 4.51524 4.51426C5.33901 3.68987 6.30915 3.0369 7.42565 2.55534C8.54215 2.07379 9.73382 1.83301 11.0007 1.83301C12.2675 1.83301 13.4592 2.07379 14.5757 2.55534C15.6922 3.0369 16.6623 3.68987 17.4861 4.51426C18.3098 5.33865 18.9631 6.30879 19.4459 7.42467C19.9287 8.54056 20.1692 9.73223 20.1673 10.9997C20.1655 12.2671 19.9247 13.4588 19.445 14.5747C18.9653 15.6906 18.3123 16.6607 17.4861 17.4851C16.6598 18.3095 15.6897 18.9628 14.5757 19.4449C13.4616 19.9271 12.2699 20.1676 11.0007 20.1663Z" fill="#EA0234"/>
                                        </svg>
                                        Price is locked upon booking and will not change even if trip spans both seasons.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom Review dan Season Badges -->
                        <div class="col-md-3">
                            <div class="card-body d-flex flex-column justify-content-between h-100">
                                <!-- Review -->
                                <div class="text-warning mb-3">
                                    @for ($i = 0; $i < 5; $i++)
                                        <i class="bi bi-star-fill"></i>
                                    @endfor
                                    <small class="text-muted ms-1">(5.0 | 150 Reviews)</small>
                                </div>

                                <!-- Season Badges -->
                                <div class="d-flex flex-column gap-2">
                                    <span class="badge bg-success">Low Season: Jan 1 – May 31</span>
                                    <span class="badge bg-danger">High Season: Jun 1 – Dec 31</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>

                <div class="col-lg-8 mb-4">
                    <div class="payment-book">
                        <div class="booking-box">
                            <div class="customer-information mb-4">
                                <h3 class="border-b pb-2 mb-2">Reserve Tour</h3>
                                <form class="mb-2">
                                    <div class="row">
                                        <div class="col-md-6 col-sm-6">
                                            <div class="form-group mb-2">
                                                <label>Trip Date</label>
                                                <div class="input-box">
                                                    <input id="date-range" type="date">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-6">
                                            <div class="form-group">
                                                <label>Option Itinerary</label>
                                                <div class="input-box">
                                                    <select class="niceSelect">
                                                        <option value="0">Option A</option>
                                                        <option value="1">Option B</option>
                                                        <option value="2">Option C</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <label>Number of Participants</label>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-2">
                                                <input type="email" placeholder="Adult 12+">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-2">
                                                <input type="text" placeholder="Children 2-11">
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <label>Name of Participants</label>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="useMyDetails">
                                                <label class="form-check-label" for="useMyDetails">
                                                    Use my details for Participant 1
                                                </label>
                                            </div>
                                        </div>


                                        <div id="participant-container">
                                            <div class="row participant-row">
                                                <div class="col-md-6">
                                                    <div class="form-group mb-2">
                                                        <label>Name</label>
                                                        <input type="text" placeholder="Name" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group mb-2">
                                                        <label>Nationality</label>
                                                        <input type="text" placeholder="Nationality"
                                                            class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 d-flex justify-content-end">
                                            <button type="button" class="btn btn-danger me-2" id="delete-participant"
                                                style="background-color: #EA0234; transition: background-color 0.3s;"
                                                onmouseover="this.style.backgroundColor='#C1022A'"
                                                onmouseout="this.style.backgroundColor='#EA0234'">Delete</button>
                                            <button type="button" class="btn btn-primary" id="add-participant"
                                                style="background-color: #003DA6; transition: background-color 0.3s;"
                                                onmouseover="this.style.backgroundColor='#002A73'"
                                                onmouseout="this.style.backgroundColor='#003DA6'">Add</button>
                                        </div>

                                        <script>
                                            document.getElementById('add-participant').addEventListener('click', function() {
                                                const container = document.getElementById('participant-container');
                                                const newRow = document.createElement('div');
                                                newRow.classList.add('row', 'participant-row');
                                                newRow.innerHTML = `
                                                    <div class="col-md-6">
                                                        <div class="form-group mb-2">
                                                            <input type="text" placeholder="Name" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group mb-2">
                                                            <input type="text" placeholder="Nationality" class="form-control">
                                                        </div>
                                                    </div>
                                                `;
                                                container.appendChild(newRow);
                                            });

                                            document.getElementById('delete-participant').addEventListener('click', function() {
                                                const container = document.getElementById('participant-container');
                                                const rows = container.getElementsByClassName('participant-row');
                                                if (rows.length > 1) {
                                                    container.removeChild(rows[rows.length - 1]);
                                                }
                                            });
                                        </script>

                                        <div class="booking-terms border-t pt-3 mt-3">
                                        </div>

                                        <h5>Additional Information</h5>
                                        <div class="additional-info mt-3">
                                            <!-- Bunaken Fee -->
                                            <div class="item d-flex align-items-start mb-3 gap-3">
                                                <div class="qty-wrapper">
                                                    <div class="qty-display">0</div>
                                                    <button class="qty-btn minus" onclick="changeQty(-1)">−</button>
                                                    <button class="qty-btn plus" onclick="changeQty(1)">+</button>
                                                </div>

                                                <div>
                                                    <strong>Bunaken National Park Entrance Fee ($50)</strong><br>
                                                    <small>Access to Bunaken National Park to explore its breathtaking
                                                        underwater beauty.</small>
                                                </div>
                                            </div>


                                        </div>
                                        <script>
                                            function changeQty(amount) {
                                                const display = document.querySelector('.qty-display');
                                                let current = parseInt(display.textContent);
                                                current = Math.max(0, current + amount); // biar nggak negatif
                                                display.textContent = current;
                                            }
                                        </script>
                                        <div class="booking-terms border-t pt-3 mt-3">
                                        </div>






                                    </div>
                                </form>
                            </div>
                            <div class="bg-warning-subtle p-4 rounded shadow-lg mb-3">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fas fa-exclamation-triangle text-warning fs-3 me-2"></i>
                                    <h5 class="fw-bold mb-0">CANCELLATION POLICY</h5>
                                </div>

                                <p class="mb-2">
                                    Please review our cancellation policy carefully before confirming your booking. It
                                    outlines the terms for refunds, changes due to unforeseen events, and recommendations
                                    for your protection during travel.
                                </p>

                                <ul class="ps-3">
                                    <li class="mb-2">Free cancellation is available up to 7 days before the trip. A full
                                        refund will be issued for cancellations made within this period.</li>
                                    <li class="mb-2">If you cancel less than 7 days before the trip, the amount paid will
                                        be non-refundable.</li>
                                    <li class="mb-2">In case of Force Majeure (e.g., natural disasters, extreme weather
                                        conditions, terrorist attacks, pandemics, or other events beyond our control), the
                                        itinerary or services may be changed at short notice.</li>
                                    <li class="mb-2">If itinerary changes occur due to unforeseen circumstances, we will
                                        make every effort to provide a comparable alternative service. However, any
                                        additional costs incurred due to these changes will be your responsibility.</li>
                                    <li class="mb-2">We highly recommend purchasing travel insurance to protect against
                                        unexpected events that may affect your trip.</li>
                                </ul>

                                <a href="{{url('/policy')}}" class="fw-semibold text-primary text-decoration-none">See more</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 mb-4 ps-ld-4">
                    <div class="sidebar-sticky">
                        <div class="p-4 rounded shadow-sm text-white" style="background-color: #0f1b3f;">
                            <h4 class="text-center mb-3 border-bottom pb-2" style="color: white">Summary Price</h4>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <span style="font-bold">Package Price</span>
                                    <strong>450 USD</strong>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div><strong>Total Participants</strong></div>
                                <ul class="ps-3 mb-2">
                                    <li class="d-flex justify-content-between" style="color: white">Adult (3) <strong>1350
                                            USD</strong></li>
                                    <li class="d-flex justify-content-between" style="color: white">Child (2) <strong>360
                                            USD</strong></li>
                                </ul>
                            </div>

                            <div class="mb-3">
                                <div><strong>Total Additional</strong></div>
                                <ul class="ps-3 mb-2">
                                    <li class="d-flex justify-content-between" style="color: white">Underwater Photography
                                        (1) <strong>200
                                            USD</strong></li>
                                    <li class="d-flex justify-content-between" style="color: white">Pickup Request
                                        <strong>100 USD</strong>
                                    </li>
                                </ul>
                            </div>

                            <div class="mb-3">
                                <label for="promo" class="form-label" style="color: white">Promo Code</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="promo"
                                        placeholder="Enter your code (if any)">
                                    <button class="btn btn-outline-light" onclick="pastePromoCode()" title="Paste from clipboard">
                                        <i class="fa fa-paste"></i>
                                    </button>
                                </div>
                            </div>

                            <script>
                                async function pastePromoCode() {
                                    try {
                                        const text = await navigator.clipboard.readText();
                                        document.getElementById("promo").value = text;
                                    } catch (err) {
                                        alert("Clipboard access denied. Please allow clipboard permission.");
                                    }
                                }
                            </script>


                            <div class="mb-2">
                                <div class="d-flex justify-content-between">Subtotal</div>
                                <div class="d-flex justify-content-between"><span>after discount applied</span> <span>-100
                                        USD</span></div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between fs-5 fw-bold text-success" >
                                    <span style="color: #39FF14">Total Price</span>
                                    <span style="color: #39FF14">1145 USD</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <strong>Payment Option</strong>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="paymentOption" id="dp50">
                                    <label class="form-check-label" for="dp50" style="color: white">DP 50%</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="paymentOption" id="fullpay"
                                        checked>
                                    <label class="form-check-label" for="fullpay"
                                        style="color: white">FULLPAYMENT</label>
                                </div>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="agreePolicy">
                                <label class="form-check-label" for="agreePolicy" style="color: white">
                                    I have read and agree to the cancellation policy.
                                </label>
                            </div>

                            <button type="button" class="submit btn w-100 fw-bold" style="background-color: #f26522; color: white;"
                                    id="pay-button">
                                PAY NOW
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- top Destination ends -->
    <script>
        document.getElementById('pay-button').addEventListener('click', async function(event) {
            event.preventDefault();
            
            // Validasi checkbox policy
            if (!document.getElementById('agreePolicy').checked) {
                alert('You must agree to the cancellation policy!');
                return;
            }
            

            // Fetch package data by ID (example: get from backend if not already available)
            // let packageData = null;
            // try {
            //     const pkgResponse = await fetch(`/api/packages/{id}`, {
            //         method: 'GET',
            //         headers: {
            //             'Authorization': `Bearer ${localStorage.getItem('token')}`,
            //             'Accept': 'application/json'
            //         }
            //     });
            //     if (pkgResponse.ok) {
            //         packageData = await pkgResponse.json();
            //     } else {
            //         throw new Error('Failed to fetch package data');
            //     }
            // } catch (err) {
            //     alert('Could not fetch package data. Please try again.');
            //     return;
            // }

            let packageData = null;
            try {
                const pkgResponse = await fetch('http://127.0.0.1:9000/api/packages/1419e0d9-b528-4b00-b5c6-f7f187d2fe6a', {
                    method: 'GET',
                    headers: {
                        'Authorization': `Bearer ${localStorage.getItem('token')}`,
                        'Accept': 'application/json'
                    }
                });
                if (pkgResponse.ok) {
                    packageData = await pkgResponse.json();
                } else {
                    throw new Error('Failed to fetch package data');
                }
            } catch (err) {
                alert('Could not fetch package data. Please try again.');
                return;
            }


    // Kumpulkan data form
    const packageId = packageData.data.package_id; // Ambil ID dari data yang diambil
    const formData = {
        package_id: packageId, // Mengambil package_id dari hasil fetch package
        season_id: null, // Sesuaikan dengan logika season
        coupon_id: document.getElementById('promo').value || null,
        option: document.querySelector('.niceSelect').value,
        total_adults: parseInt(document.querySelector('input[placeholder="Adult 12+"]').value),
        total_children: parseInt(document.querySelector('input[placeholder="Children 2-11"]').value),
        payment_type: document.querySelector('input[name="paymentOption"]:checked').id === 'dp50' ? 'Half Paid' : 'Full Paid',
        member_data: Array.from(document.querySelectorAll('#participant-container .participant-row')).map(row => ({
            name: row.querySelector('input[placeholder="Name"]').value,
            nationality: row.querySelector('input[placeholder="Nationality"]').value
        })),
        booking_additional: [{
            additional_id: packageData.data.additionals[0]?.additional_id,
            quantity: parseInt(document.querySelector('.qty-display').textContent)
        }]
    };

    try {
        // Kirim ke backend
        const response = await fetch('http://127.0.0.1:9000/api/midtrans/token', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Authorization': `Bearer ${localStorage.getItem('token')}`
            },
            body: JSON.stringify(formData)
        });

        const data = await response.json();

        if(!response.ok) throw new Error(data.message || 'Payment failed');

        window.snap.pay(data.snap_token, {
            onSuccess: (result) => {
                window.location.href = `/booking/success/${data.booking.booking_id}`;
            },
            onPending: (result) => {
                window.location.href = `/booking/pending/${result.order_id}`;
            },
            onError: (error) => {
                alert(`Payment Error: ${error.status_message}`);
            },
            onClose: () => {
                console.log('Popup closed without finishing payment');
            }
        });

    } catch (error) {
        console.error('Error:', error);
        alert(`Payment Error: ${error.message}`);
    }
});

</script>
@endsection
