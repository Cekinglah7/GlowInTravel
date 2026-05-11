<!-- navbar Starts -->
<nav class="navbar" style="border: none; box-shadow: none;">
    <a href="#" class="sidebar-toggler">
        <i data-feather="menu"></i>
    </a>
    <div class="navbar-content">
        <ul class="navbar-nav">
            <!-- Notification Dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="notificationDropdown" role="button"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i data-feather="bell"></i>
                    <div class="indicator">
                        <div class="circle"></div>
                    </div>
                </a>
                <div class="dropdown-menu p-0" aria-labelledby="notificationDropdown" style="min-width: 300px;">
                    <div class="px-3 py-2 d-flex align-items-center justify-content-between border-bottom">
                        <p id="notificationCount">0 Notifikasi Baru</p>
                    </div>
                    <div id="notificationList" class="p-1">
                        <p class="text-muted text-center">Loading...</p>
                    </div>
                    <div class="px-3 py-2 d-flex align-items-center justify-content-center border-top">
                        <a href="{{ url('/admin/enquiries') }}">Tampilkan Semua</a>
                    </div>
                </div>
            </li>

            <!-- Profile Dropdown -->
            <li class="nav-item dropdown d-flex align-items-center">
                <a href="#" id="profileDropdown" role="button"
                    class="d-flex align-items-center mx-4 text-decoration-none" data-bs-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                    <img class="rounded-circle" style="width: 40px; height: 40px; margin-right: 10px;"
                        src="{{ asset('assets/images/user-default.png') }}" alt="profile">
                    <div class="ms-2" style="margin-right: 15px">
                        <p class="mb-0 fw-bolder text-body" id="profileName">Loading...</p>
                        <p class="mb-0 tx-12 text-muted" id="profileRole">Loading...</p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        class="ms-2" style="transform: scale(1.2);">
                        <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.5">
                            <circle cx="12" cy="12" r="9" />
                            <path d="m9 11l3 3l3-3" />
                        </g>
                    </svg>
                </a>
                <div class="dropdown-menu p-0 shadow" style="min-width: 220px; border-radius: 6px;"
                    aria-labelledby="profileDropdown">
                    <ul class="list-unstyled p-1">
                        <li class="header-dropdown py-2 px-2 rounded">
                            <a href="{{ url('/account') }}"
                                class="text-body ms-0 d-flex align-items-center text-decoration-none">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#003DA6"
                                    class="text-primary" style="width: 24px; height: 24px; margin-right: 12px;">
                                    <path fillRule="evenodd"
                                        d="M18.685 19.097A9.723 9.723 0 0 0 21.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 0 0 3.065 7.097A9.716 9.716 0 0 0 12 21.75a9.716 9.716 0 0 0 6.685-2.653Zm-12.54-1.285A7.486 7.486 0 0 1 12 15a7.486 7.486 0 0 1 5.855 2.812A8.224 8.224 0 0 1 12 20.25a8.224 8.224 0 0 1-5.855-2.438ZM15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"
                                        clipRule="evenodd" />
                                </svg>
                                <span>Profil Saya</span>
                            </a>
                        </li>
                        <li class="header-dropdown py-2 px-2 rounded">
                            <a href="{{ url('/') }}"
                                class="text-body ms-0 d-flex align-items-center text-decoration-none">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#003DA6"
                                    class="text-primary" style="width: 24px; height: 24px; margin-right: 12px;">
                                    <path
                                        d="M11.47 3.841a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 0 1.06-1.061l-8.689-8.69a2.25 2.25 0 0 0-3.182 0l-8.69 8.69a.75.75 0 1 0 1.061 1.06l8.69-8.689Z" />
                                    <path
                                        d="m12 5.432 8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75V21a.75.75 0 0 1-.75.75H5.625a1.875 1.875 0 0 1-1.875-1.875v-6.198a2.29 2.29 0 0 0 .091-.086L12 5.432Z" />
                                </svg>
                                <span>Landing Page</span>
                            </a>
                        </li>
                        <li class="dropdown-divider my-2"></li>
                        <li class="header-dropdown py-2 px-2 rounded logout-item">
                            <a href="#" onclick="handleLogout(event)"
                                class="text-body ms-0 d-flex align-items-center text-decoration-none">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#ff0000"
                                    style="width: 24px; height: 24px; margin-right: 12px;">
                                    <path fillRule="evenodd"
                                        d="M16.5 3.75a1.5 1.5 0 0 1 1.5 1.5v13.5a1.5 1.5 0 0 1-1.5 1.5h-6a1.5 1.5 0 0 1-1.5-1.5V15a.75.75 0 0 0-1.5 0v3.75a3 3 0 0 0 3 3h6a3 3 0 0 0 3-3V5.25a3 3 0 0 0-3-3h-6ZM5.78 8.47a.75.75 0 0 0-1.06 0l-3 3a.75.75 0 0 0 0 1.06l3 3a.75.75 0 0 0 1.06-1.06l-1.72-1.72H15a.75.75 0 0 0 0-1.5H4.06l1.72-1.72a.75.75 0 0 0 0-1.06Z"
                                        clipRule="evenodd" />
                                </svg>
                                <span>Log Out</span>
                            </a>
                        </li>

                        <script>
                            function handleLogout(event) {
                                event.preventDefault(); // Hentikan link default

                                // Hapus semua sessionStorage dan sessionStorage
                                sessionStorage.clear();

                                // Redirect manual ke login
                                window.location.href = "{{ url('/login') }}";
                            }
                        </script>

                    </ul>
                </div>
            </li>
        </ul>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const notificationList = document.getElementById('notificationList');
        const notificationCount = document.getElementById('notificationCount');
        const profileImage = document.querySelector('#profileDropdown img');
        const profileName = document.getElementById('profileName');
        const profileRole = document.getElementById('profileRole');
        const backendUrl = "{{ config('app.backendUrl') }}";

        function fetchNotifications() {
            fetch(`${backendUrl}/api/enquiries/notifications`, {
                    headers: {
                        'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                        'Accept': 'application/json',
                    }
                })
                .then(res => res.json())
                .then(data => {
                    const indicator = document.querySelector('#notificationDropdown .indicator');
                    if (data.success && data.data.length > 0) {
                        notificationList.innerHTML = '';
                        notificationCount.textContent = `${data.data.length} Notifikasi Baru`;
                        indicator.style.display = 'block'; // Activate indicator

                        data.data.forEach(enquiry => {
                            const item = document.createElement('a');
                            item.className = 'dropdown-item d-flex align-items-center py-2';
                            item.href = '#'; // Prevent default link behavior
                            item.addEventListener('click', (e) => {
                                e.preventDefault();
                                if (enquiry.from) {
                                    const gmailSearchUrl =
                                        `https://mail.google.com/mail/u/0/#search/from:${encodeURIComponent(enquiry.from)}`;
                                    window.open(gmailSearchUrl, '_blank');
                                } else {
                                    alert(
                                        'No email address available for this notification.');
                                }
                            });

                            const photo = enquiry.user?.photo_profile;
                            const userImageSrc = photo ?
                                (photo.startsWith('http') ? photo :
                                    `${backendUrl}/storage/${photo}`) :
                                "{{ asset('assets/images/user-default.png') }}";

                            item.innerHTML = `
                            <div class="wd-30 ht-30 d-flex align-items-center justify-content-center bg-primary rounded-circle me-3">
                                <img src="${userImageSrc}" alt="User Image" class="rounded-circle" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <div class="flex-grow-1 me-2">
                                <p>${enquiry.from || '[No Subject]'}</p>
                                <p class="tx-12 text-muted">${enquiry.received_at}</p>
                            </div>
                        `;
                            notificationList.appendChild(item);
                        });
                    } else {
                        notificationList.innerHTML =
                            '<p class="text-muted text-center">Tidak ada notifikasi baru</p>';
                        notificationCount.textContent = '0 Notifikasi Baru';
                        indicator.style.display = 'none'; // Deactivate indicator
                    }
                })
                .catch(err => {
                    console.error('Error fetching notifications:', err);
                    notificationList.innerHTML =
                        '<p class="text-muted text-center">Gagal load notifikasi</p>';
                    document.querySelector('#notificationDropdown .indicator').style.display =
                    'none'; // Deactivate indicator
                });
        }

        function fetchUserProfile() {
            const token = sessionStorage.getItem('token');
            const user_id = sessionStorage.getItem('user_id');
            const name = sessionStorage.getItem('name') || 'User';
            let photo = sessionStorage.getItem('photo_profile');
            const role = sessionStorage.getItem('role') || 'Admin';

            if (photo) {
                if (photo.startsWith('http')) {
                    photo = photo;
                } else {
                    photo = `${backendUrl}/storage/${photo}`;
                }
            } else {
                photo = "{{ asset('assets/images/user-default.png') }}";
            }

            if (!token || !user_id) {
                profileImage.src = "{{ asset('assets/images/user-default.png') }}";
                profileName.textContent = 'User';
                profileRole.textContent = 'Admin';
                return;
            }

            profileImage.src = photo;
            profileName.textContent = name;
            profileRole.textContent = role;
        }

        fetchNotifications();
        fetchUserProfile();
        setInterval(fetchNotifications, 3600000); // Refresh notifications every hour
    });
</script>
