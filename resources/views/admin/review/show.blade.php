@extends('admin.layouts.layouts')

@section('content')
    <x-breadcrumb pageTitle="Detail Review" pageSubtitle="Data Review" />
    <div class="card p-4 shadow-sm">
        <div class="row mb-3">
            <div class="col-md-5 col-sm-12">
                <div class="card h-100">
                    <div class="card-body p-0">
                        <div class="d-flex align-items-center">
                            <div class="mx-2">
                                <div class="p-2">
                                    <h3 class="fw-bold" id="name">
                                        Mount Bromo & Ijen (3D/2N) Private Trip Package
                                    </h3>
                                    <a href="#" class="text-primary fw-semibold text-decoration-underline"
                                        id="itinerary">
                                        Bali - Semeru - Bromo
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3 p-2">
                        <div class="col-md-6 col-sm-12 mb-3">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="36px" fill="none" viewBox="0 0 24 24"
                                    strokeWidth="1.5" stroke="#e15923">
                                    <path strokeLinecap="round" strokeLinejoin="round"
                                        d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                </svg>
                                <div class="mx-2">
                                    <p class="card-text" style="font-size: 13px;">
                                        Kategori
                                    </p>
                                    <p id="category" class="card-text mb-0" style="font-size: 12px;"></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mb-3">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="36px" fill="none" viewBox="0 0 24 24"
                                    strokeWidth="1.5" stroke="#e15923">
                                    <path strokeLinecap="round" strokeLinejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                <div class="mx-2">
                                    <p class="card-text" style="font-size: 13px;">
                                        Durasi
                                    </p>
                                    <p id="duration" class="card-text mb-0" style="font-size: 12px;"></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mb-3">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('assets/images/hiking.png') }}" alt=""
                                    style="width: 36px; height: 36px;">
                                <div class="mx-2">
                                    <p class="card-text" style="font-size: 13px;">
                                        Tipe
                                    </p>
                                    <p id="type" class="card-text mb-0" style="font-size: 12px;"></p>
                                </div>
                            </div>
                        </div>
                        <div id="date" class="col-md-6 col-sm-12 mb-3"></div>
                    </div>
                </div>
            </div>

            {{-- Section Rating Breakdown & Overall --}}
            <div class="col-md-4 d-flex justify-content-center align-items-center">
                <div class="card" style="height: 15rem; width: 100%;">
                    <div class="card-body d-flex flex-column justify-content-center align-items-center"
                        style="padding: 12px;">
                        <div id="ratingBreakdown" class="w-100">
                            <h6 class="text-muted mb-2 text-center">Rating Breakdown</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card" style="height: 15rem">
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <div class="text-center">
                            <h6 class="text-muted">Overall Rating</h6>
                            <h2 class="fw-bold" style="font-size: 2.5rem;" id="rating">
                                -<span style="font-size: 1.5rem; color: #6c757d;">/5.00</span>
                            </h2>
                            <div id="dynamicStars" class="text-warning" style="font-size: 1.5rem;"></div>
                            <p id="totalReview" class="text-muted small mt-1">123 Reviews</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section cards + sorting + pagination --}}
        <div id="reviewCardsContainer" class="mt-4">
            <div class="d-flex align-items-center mb-2">
                <div class="dropdown custom-dropdown option-select" style="width: 120px">
                    <button class="dropdown-toggle w-120 text-start" type="button" id="Dropdown" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <span class="selected-label" style="color: #adb5bd">Urutkan</span>
                    </button>
                    <ul class="dropdown-menu w-100" aria-labelledby="Dropdown">
                        <li><a href="#" class="dropdown-item disable text-muted">Default</a></li>
                        <li><a href="#" class="dropdown-item" sort_by="created_at" sort_order="asc">Terbaru</a>
                        </li>
                        <li><a href="#" class="dropdown-item" sort_by="created_at" sort_order="desc">Terlama</a>
                        </li>
                        <li><a href="#" class="dropdown-item" sort_by="rating" sort_order="asc">Rating
                                Terkecil</a></li>
                        <li><a href="#" class="dropdown-item" sort_by="rating" sort_order="desc">Rating
                                Terbesar</a></li>
                    </ul>
                </div>
            </div>

            {{-- Template --}}
            <div id="reviewElementTemplate" class="d-none">
                <div class="d-flex border rounded pt-3 pb-3 mb-2 align-items-start" style="padding-left: 0.75rem">
                    <div class="me-3" style="flex-shrink: 0; width: 60px;">
                        <div class="rounded-circle overflow-hidden d-flex align-items-center justify-content-center
                                    border border-secondary"
                            style="width: 60px; height: 60px;">
                            <img class="userImage img-fluid" src="" alt="User Image"
                                style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="me-3" style="flex-shrink: 0; max-width: 150px;">
                            <strong class="userName">-</strong>
                            <div class="text-warning starRating" style="font-size: 1.5rem;"></div>
                            <div class="text-muted small uploadTime">-</div>
                        </div>
                        <div>
                            <p class="mb-0 text-secondary userReview">-</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Container actual cards & pagination --}}
            <div id="reviewCardsList"></div>
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="d-flex align-items-center mb-3">
                    <label for="perPageSelect" class="me-2 mb-0 text-muted small">Tampilkan</label>
                    <select id="perPageSelect" class="form-select" style="width: 70px;">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                        <option value="500">500</option>
                    </select>
                    <span class="ms-2 text-muted small">data</span>
                </div>
                <nav aria-label="Page navigation">
                    <ul id="reviewPagination" class="pagination justify-content mt-3"></ul>
                </nav>
            </div>
        </div>
    </div>

    <script>
        const backendUrl = "{{ config('app.backendUrl') }}";
        let perPage = 10;
        let currentPage = 1;
        let currentSortBy = 'created_at';
        let currentSortOrder = 'desc';
        let mainId;

        /** Generate ★ gradient */
        function generateStars(r) {
            let rating = parseFloat(r) || 0;
            rating = Math.max(0, Math.min(5, rating));
            let out = '';
            for (let i = 0; i < 5; i++) {
                const fill = Math.max(0, Math.min(1, rating - i));
                out += `<span style="
                    display:inline-block;
                    font-size:1.5rem;
                    background:linear-gradient(to right, #FFD700 ${fill*100}%, #ccc ${fill*100}%);
                    -webkit-background-clip:text;
                    color:transparent;
                ">★</span>`;
            }
            return out;
        }

        /** Muat summary (header + breakdown) */
        async function loadSummary() {
            const res = await fetch(`${backendUrl}/api/reviews/${mainId}/summary`);
            const json = await res.json();
            if (!json.success) throw new Error(json.error);

            const {
                name,
                category,
                type,
                trip_duration,
                itinerary_description,
                total_reviews,
                avg_rating,
                counts
            } = json.data;

            // Isi header
            document.getElementById('name').textContent = name;
            document.getElementById('itinerary').textContent = itinerary_description || '-';
            document.getElementById('category').textContent = category || '-';
            document.getElementById('duration').textContent = trip_duration || '-';
            document.getElementById('type').textContent = type || '-';
            document.getElementById('totalReview').textContent = `${total_reviews} Reviews`;
            document.getElementById('rating').innerHTML =
                `${avg_rating.toFixed(2)} <span style="font-size:1.5rem;color:#6c757d;">/5.00</span>`;
            document.getElementById('dynamicStars').innerHTML = generateStars(avg_rating);

            // Breakdown
            let html = '<h6 class="text-muted mb-2 text-center">Rating Breakdown</h6>';
            for (let star = 5; star >= 1; star--) {
                const cnt = counts[star] || 0;
                const pct = total_reviews ? (cnt / total_reviews) * 100 : 0;
                html += `
                <div class="d-flex align-items-center mb-2">
                  <span class="me-2" style="font-size:1rem;color:#FFD700;">★</span>
                  <span class="me-2">${star}</span>
                  <div class="progress flex-grow-1" style="height:8px;">
                    <div class="progress-bar bg-warning" role="progressbar"
                         style="width:${pct}%;"></div>
                  </div>
                  <span class="ms-2 text-muted small">${cnt}</span>
                </div>`;
            }
            document.getElementById('ratingBreakdown').innerHTML = html;
        }

        /** Muat satu halaman review */
        async function loadReviews() {
            const url = new URL(`${backendUrl}/api/reviews/${mainId}/paginated`);
            url.searchParams.set('perPage', perPage);
            url.searchParams.set('page', currentPage);
            url.searchParams.set('sort_by', currentSortBy);
            url.searchParams.set('sort_order', currentSortOrder);

            const res = await fetch(url);
            const json = await res.json();
            if (!json.success) throw new Error(json.error);

            // Container
            const listWrap = document.getElementById('reviewCardsList');
            listWrap.innerHTML = '';

            // Template & clone
            const tpl = document.getElementById('reviewElementTemplate');
            json.data.forEach(r => {
                const clone = tpl.cloneNode(true);
                clone.classList.remove('d-none');
                clone.removeAttribute('id');

                // Isi data
                clone.querySelector('.userImage').src =
                    r.users.photo_profile ?
                    (r.users.photo_profile.startsWith('http') ?
                        r.users.photo_profile :
                        `${backendUrl}/storage/${r.users.photo_profile}`) :
                    "{{ asset('assets/images/user-default.png') }}";
                clone.querySelector('.userName').textContent = r.users.name;
                clone.querySelector('.starRating').innerHTML = generateStars(r.rating);
                const dt = new Date(r.created_at);
                clone.querySelector('.uploadTime').textContent =
                    `Diposting ${dt.toLocaleDateString()} Pukul ${dt.toLocaleTimeString()}`;
                clone.querySelector('.userReview').textContent = r.review_text;

                listWrap.appendChild(clone);
            });

            renderPagination(json.meta);
        }

        /** Tombol page */
        function pageItem(label, canClick, cb, active = false) {
            const li = document.createElement('li');
            li.className = `page-item${active?' active':''}${canClick?'':' disabled'}`;
            const a = document.createElement('a');
            a.className = 'page-link';
            a.href = '#';
            a.textContent = label;
            if (canClick) {
                a.onclick = e => {
                    e.preventDefault();
                    cb();
                };
            }
            li.appendChild(a);
            return li;
        }

        /** Render pagination (max 5 pages, with ... logic) */
        function renderPagination(meta) {
            const ul = document.getElementById('reviewPagination');
            ul.innerHTML = '';

            const total = meta.last_page;
            const current = meta.current_page;

            // Prev
            ul.appendChild(pageItem('Prev', current > 1, () => {
                currentPage = current - 1;
                loadReviews();
            }));

            // Helper to add ellipsis
            function addEllipsis() {
                const li = document.createElement('li');
                li.className = 'page-item disabled';
                li.innerHTML = `<span class="page-link">...</span>`;
                ul.appendChild(li);
            }

            // Logic
            if (total <= 5) {
                // Show all pages
                for (let p = 1; p <= total; p++) {
                    ul.appendChild(pageItem(p, true, () => {
                        currentPage = p;
                        loadReviews();
                    }, p === current));
                }
            } else {
                if (current <= 2) {
                    // 1 2 3 ... h
                    for (let p = 1; p <= 3; p++) {
                        ul.appendChild(pageItem(p, true, () => {
                            currentPage = p;
                            loadReviews();
                        }, p === current));
                    }
                    addEllipsis();
                    ul.appendChild(pageItem(total, true, () => {
                        currentPage = total;
                        loadReviews();
                    }, current === total));
                } else if (current >= total - 1) {
                    // 1 ... h-2 h-1 h
                    ul.appendChild(pageItem(1, true, () => {
                        currentPage = 1;
                        loadReviews();
                    }, current === 1));
                    addEllipsis();
                    for (let p = total - 2; p <= total; p++) {
                        ul.appendChild(pageItem(p, true, () => {
                            currentPage = p;
                            loadReviews();
                        }, p === current));
                    }
                } else {
                    // 1 ... n-1 n n+1 ... h
                    ul.appendChild(pageItem(1, true, () => {
                        currentPage = 1;
                        loadReviews();
                    }, current === 1));
                    addEllipsis();
                    for (let p = current - 1; p <= current + 1; p++) {
                        ul.appendChild(pageItem(p, true, () => {
                            currentPage = p;
                            loadReviews();
                        }, p === current));
                    }
                    addEllipsis();
                    ul.appendChild(pageItem(total, true, () => {
                        currentPage = total;
                        loadReviews();
                    }, current === total));
                }
            }

            // Next
            ul.appendChild(pageItem('Next', current < total, () => {
                currentPage = current + 1;
                loadReviews();
            }));
        }

        // Hook sort dropdown
        document.querySelectorAll('.dropdown-item[sort_by]').forEach(a => {
            a.addEventListener('click', e => {
                e.preventDefault();
                currentSortBy = a.getAttribute('sort_by');
                currentSortOrder = a.getAttribute('sort_order') || 'desc';
                currentPage = 1;
                document.querySelector('.selected-label').textContent = a.textContent;
                loadReviews();
            });
        });

        // Hook perPage select
        document.addEventListener('DOMContentLoaded', () => {
            mainId = window.location.pathname.split('/').pop();

            // Set perPage select
            const perPageSelect = document.getElementById('perPageSelect');
            perPageSelect.value = perPage;
            perPageSelect.addEventListener('change', function() {
                perPage = parseInt(this.value, 10);
                currentPage = 1;
                loadReviews();
            });

            loadSummary()
                .then(() => loadReviews())
                .catch(console.error);
        });
    </script>
@endsection
