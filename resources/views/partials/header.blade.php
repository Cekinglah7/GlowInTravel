<!-- ================= Header (landing page) - admin-like header ================= -->
{{--<header class="main_header_area">
  <!-- Navigation Bar -->
  <!-- Add inside header/navbar if you don't already have a .sidebar-toggler -->
  <a href="#" class="sidebar-toggler" id="sidebarToggler" aria-label="Open menu" aria-expanded="false">
    <i class="fas fa-bars" aria-hidden="true"></i>
  </a>

  <div class="header_menu" id="header_menu">
    <nav class="navbar navbar-default ">
      <div class="container">
        <div class="navbar-flex d-flex align-items-center justify-content-between w-100 py-2">

          <!-- Brand and toggle get grouped for better mobile display -->
          <div class="navbar-header">
            <a class="navbar-brand" style="width: 200px" href="{{ url('/') }}">
              <img id="logo" src="assets/images/growintravel-logowhite.png" alt="image">
            </a>
          </div>

          <!-- Collect the nav links, forms, and other content for toggling -->
          <div class="navbar-collapse1 d-flex align-items-center" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav" id="responsive-menu">
              <li class="dropdown submenu {{ Request::is(patterns: '/') ? 'active' : '' }}">
                <a class="mx-1" href="{{ url('/') }}" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                  Home
                </a>
              </li>

              <li class="submenu dropdown {{ Request::is('destination') ? 'active' : '' }}">
                <a class="mx-1" href="{{ url('/destination') }}" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                  Destinations
                </a>
              </li>

              <li class="submenu dropdown {{ Request::is('package-list', 'package') ? 'active' : '' }}">
                <a class="mx-1" href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                  Packages <i class="icon-arrow-down" aria-hidden="true"></i>
                </a>
                <ul class="dropdown-menu">
                  <li class="submenu dropdown {{ Request::is('package') ? 'active' : '' }}">
                    <a href="{{ url('/package') }}" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                      Open Trip
                    </a>
                  </li>
                  <li class="submenu dropdown {{ Request::is('package') ? 'active' : '' }}">
                    <a href="{{ url('/package') }}" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                      Private Trip
                    </a>
                  </li>
                </ul>
              </li>

              <li class="submenu dropdown {{ Request::is('article', 'news') ? 'active' : '' }}">
                <a class="mx-1" href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                  Informations <i class="icon-arrow-down" aria-hidden="true"></i>
                </a>
                <ul class="dropdown-menu">
                  <li><a href="{{ url('/article') }}">Articles</a></li>
                  <li><a href="{{ url('/news') }}">News</a></li>
                </ul>
              </li>

              <li class="submenu dropdown {{ Request::is('coupon') ? 'active' : '' }}">
                <a class="mx-1" href="{{ url('/coupon') }}" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                  Coupon
                </a>
              </li>

              <li class="submenu dropdown {{ Request::is('about', 'faq') ? 'active' : '' }}">
                <a class="mx-1" href="/about" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                  About Us <i class="icon-arrow-down" aria-hidden="true"></i>
                </a>
                <ul class="dropdown-menu">
                  <li><a href="{{ url('/faq') }}">FAQ</a></li>
                </ul>
              </li>
            </ul>
          </div><!-- /.navbar-collapse -->

          <div class="register-login d-flex align-items-center" id="authArea">
            <!-- Akan diisi oleh JS -->
          </div>

          <script>
            window.backendUrl = "{{ config('app.backendUrl') }}";

            function checkAuth() {
              const token = sessionStorage.getItem('token');
              const user_id = sessionStorage.getItem('user_id');
              const name = sessionStorage.getItem('name') || 'User';
              let photo = sessionStorage.getItem('photo_profile');
              const role = sessionStorage.getItem('role') || '';

              if (photo) {
                if (photo.startsWith('http')) {
                  photo = photo;
                } else {
                  photo = `${window.backendUrl}/storage/${photo}`;
                }
              } else {
                photo = "{{ asset('assets/images/user-default.png') }}";
              }

              const authArea = document.getElementById('authArea');

              if (!token || !user_id) {
                // Belum login
                authArea.innerHTML = `
                    <a href="{{ url('/login') }}" class="nir-btn white" style="width: 95px; padding: 8px 20px;">Login</a>
                `;
                return;
              }

              // Udah login
              authArea.innerHTML = `
                <li class="nav-item dropdown d-flex align-items-center">
                  <a href="#" id="profileDropdown" role="button"
                      class="d-flex align-items-center text-decoration-none"
                      data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                    <img class="rounded-circle" style="width: 30px; height: 30px; margin-right: 10px;"
                        src="${photo}" alt="profile">
                    <div class="ms-1" style="margin-right: 15px">
                      <a class="mb-0 white" style="text-transform: capitalize;">${name}</a>
                    </div>

                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" class="ms-2 dropdown-toggle" style="transform: scale(1.2); cursor: pointer;"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <g fill="none" stroke="currentColor" stroke-linecap="round"
                          stroke-linejoin="round" stroke-width="1.5">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m9 11l3 3l3-3" />
                      </g>
                    </svg>
                  </a>

                  <!-- Dropdown menu with added divider and enhanced logout button -->
                  <div class="dropdown-menu p-0 shadow" style="min-width: 220px; border-radius: 6px;" aria-labelledby="profileDropdown">
                    <ul class="list-unstyled p-1">
                      <li class="header-dropdown px-2 rounded">
                        <a href="{{ url('/account') }}" class="text-body ms-0 d-flex align-items-center text-decoration-none">
                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#003DA6"
                              class="text-primary" style="width: 24px; height: 24px; margin-right: 12px;">
                            <path fillRule="evenodd"
                              d="M18.685 19.097A9.723 9.723 0 0 0 21.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 0 0 3.065 7.097A9.716 9.716 0 0 0 12 21.75a9.716 9.716 0 0 0 6.685-2.653Zm-12.54-1.285A7.486 7.486 0 0 1 12 15a7.486 7.486 0 0 1 5.855 2.812A8.224 8.224 0 0 1 12 20.25a8.224 8.224 0 0 1-5.855-2.438ZM15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"
                              clipRule="evenodd" />
                          </svg>
                          <span style="text-transform: capitalize;">Profil Saya</span>
                        </a>
                      </li>

                      <!-- Menu item Dashboard hanya untuk Admin -->
                      <div id="adminMenuContainer">
                        <!-- Menu dashboard akan ditampilkan di sini jika user adalah admin -->
                      </div>

                      <li class="dropdown-divider my-1"></li>

                      <li class="header-dropdown px-2 rounded logout-item">
                        <a onclick="logout()" class="text-body ms-0 d-flex align-items-center text-decoration-none">
                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#ff0000"
                              style="width: 24px; height: 24px; margin-right: 12px;">
                            <path fillRule="evenodd"
                              d="M16.5 3.75a1.5 1.5 0 0 1 1.5 1.5v13.5a1.5 1.5 0 0 1-1.5 1.5h-6a1.5 1.5 0 0 1-1.5-1.5V15a.75.75 0 0 0-1.5 0v3.75a3 3 0 0 0 3 3h6a3 3 0 0 0 3-3V5.25a3 3 0 0 0-3-3h-6a3 3 0 0 0-3 3V9A.75.75 0 1 0 9 9V5.25a1.5 1.5 0 0 1 1.5-1.5h6ZM5.78 8.47a.75.75 0 0 0-1.06 0l-3 3a.75.75 0 0 0 0 1.06l3 3a.75.75 0 0 0 1.06-1.06l-1.72-1.72H15a.75.75 0 0 0 0-1.5H4.06l1.72-1.72a.75.75 0 0 0 0-1.06Z"
                              clipRule="evenodd" />
                          </svg>
                          <span style="text-transform: capitalize;">Log Out</span>
                        </a>
                      </li>
                    </ul>
                  </div>
                </li>
              `;

              // Cek apakah pengguna adalah admin berdasarkan role
              const adminMenuContainer = document.getElementById('adminMenuContainer');

              if (role && (role.toLowerCase() === 'admin' || role.toLowerCase() === 'superadmin')) {
                // Tampilkan menu Dashboard untuk admin
                adminMenuContainer.innerHTML = `
                  <li class="header-dropdown px-2 rounded">
                    <a href="{{ url('/admin/dashboard') }}" class="text-body ms-0 d-flex align-items-center text-decoration-none">
                      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#003DA6"
                          class="text-primary" style="width: 24px; height: 24px; margin-right: 12px;">
                        <path d="M11.644 1.59a.75.75 0 0 1 .712 0l9.75 5.25a.75.75 0 0 1 0 1.32l-9.75 5.25a.75.75 0 0 1-.712 0l-9.75-5.25a.75.75 0 0 1 0-1.32l9.75-5.25Z" />
                        <path d="m3.265 10.602 7.668 4.129a2.25 2.25 0 0 0 2.134 0l7.668-4.13 1.37.739a.75.75 0 0 1 0 1.32l-9.75 5.25a.75.75 0 0 1-.71 0l-9.75-5.25a.75.75 0 0 1 0-1.32l1.37-.738Z" />
                        <path d="m3.265 15.602 7.668 4.129a2.25 2.25 0 0 0 2.134 0l7.668-4.13 1.37.739a.75.75 0 0 1 0 1.32l-9.75 5.25a.75.75 0 0 1-.71 0l-9.75-5.25a.75.75 0 0 1 0-1.32l1.37-.738Z" />
                      </svg>
                      <span style="text-transform: capitalize;">Dashboard</span>
                    </a>
                  </li>
                `;
              }
            }

            checkAuth();
          </script>

          <script>
            function logout() {
              window.backendUrl = "{{ config('app.backendUrl') }}";
              fetch(window.backendUrl + '/api/logout', {
                method: 'POST',
                headers: {
                  'Authorization': 'Bearer ' + sessionStorage.getItem('token'),
                  'Content-Type': 'application/json'
                },
              })
                .then(response => {
                  if (response.ok) {
                    sessionStorage.removeItem('token');
                    window.location.href = '/';
                  } else {
                    return response.json().then(err => {
                      console.error('Logout failed:', err.message || 'Unknown error');
                    });
                  }
                })
                .catch(error => {
                  console.error('Network error:', error.message || 'Failed to fetch');
                });
            }
          </script>

        </div>
      </div><!-- /.container-fluid -->
    </nav>
  </div>
  <!-- Navigation Bar Ends -->
</header>
</header>--}}
 <header class="main_header_area">
    <a href="#" class="sidebar-toggler" id="sidebarToggler" aria-label="Open menu" aria-expanded="false">
      <i class="fas fa-bars" aria-hidden="true"></i>
    </a>
  
    <div class="header_menu" id="header_menu">
      <nav class="navbar navbar-default">
        <div class="container">
          <div class="navbar-flex d-flex align-items-center justify-content-between w-100 py-2">
            <!-- Brand -->
            <div class="navbar-header">
              <a class="navbar-brand" style="width: 200px" href="{{ url('/') }}">
                <img id="logo" src="assets/images/growintravel-logowhite.png" alt="image">
              </a>
            </div>
  
            <!-- Main navigation (unchanged) -->
            <div class="navbar-collapse1 d-flex align-items-center" id="bs-example-navbar-collapse-1">
              <ul class="nav navbar-nav" id="responsive-menu">
                <li class="dropdown submenu {{ Request::is('/') ? 'active' : '' }}"><a class="mx-1" href="{{ url('/') }}">Home</a></li>
                <li class="submenu {{ Request::is('destination') ? 'active' : '' }}"><a class="mx-1" href="{{ url('/destination') }}">Destinations</a></li>
                <li class="submenu dropdown {{ Request::is('package-list','package') ? 'active' : '' }}">
                  <a class="mx-1" href="#">Packages</a>
                  <ul class="dropdown-menu">
                    <li><a href="{{ url('/package') }}">Open Trip</a></li>
                    <li><a href="{{ url('/package') }}">Private Trip</a></li>
                  </ul>
                </li>
                <li class="submenu dropdown {{ Request::is('article','news') ? 'active' : '' }}">
                  <a class="mx-1" href="#">Informations</a>
                  <ul class="dropdown-menu">
                    <li><a href="{{ url('/article') }}">Articles</a></li>
                    <li><a href="{{ url('/news') }}">News</a></li>
                  </ul>
                </li>
                <li class="submenu {{ Request::is('coupon') ? 'active' : '' }}"><a class="mx-1" href="{{ url('/coupon') }}">Coupon</a></li>
                <li class="submenu dropdown {{ Request::is('about','faq') ? 'active' : '' }}">
                  <a class="mx-1" href="/about">About Us</a>
                  <ul class="dropdown-menu">
                    <li><a href="{{ url('/faq') }}">FAQ</a></li>
                  </ul>
                </li>
              </ul>
            </div><!-- /.navbar-collapse -->
  
            <!-- Auth Area (populated by JS) -->
            <div class="register-login d-flex align-items-center" id="authArea">
              <!-- JS will insert Login / Profile menu here -->
            </div>
          </div>
        </div>
      </nav>
    </div>
  </header>
  <!-- ================= end header ================= -->
<!-- Styles for auth (can go into your main CSS file instead) -->
<style>
    .auth-btn { border-radius: 20px; padding: 8px 14px; display:inline-block; text-align:center; font-weight:600; }
    .auth-btn-primary { background:#E15923; color:#fff; border:0; }
    .auth-btn-outline { background:transparent; border:1px solid #E15923; color:#E15923; }
    .auth-btn-danger { background:#ff4d4f; color:#fff; border:0; }
  
    /* header profile menu */
    .header-profile-menu {
      position: absolute;
      right: 0;
      top: calc(100% + 8px);
      z-index: 1050;
      display: none;
      min-width: 220px;
      background: #fff;
      border-radius: 6px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.08);
      overflow: hidden;
    }
    .header-profile-menu ul { margin:0; padding:8px; list-style:none; }
    .header-profile-menu li a, .header-profile-menu li button { display:flex; align-items:center; gap:10px; padding:8px; text-decoration:none; color:#243044; border-radius:8px; }
    .header-profile-menu .divider { height:1px; background:#eee; margin:8px 0; }
  
    #authArea { position:relative; min-width:130px; }
    #authArea img { width:32px;height:32px;border-radius:50%;object-fit:cover; }
  </style>
  
  <script>
  (function () {
    'use strict';
  
    // Keep blade backend url
    const backendUrl = "{{ config('app.backendUrl') }}";
  
    // safe storage getter (prefer sessionStorage)
    function storageGet(key) {
      return sessionStorage.getItem(key) || localStorage.getItem(key) || null;
    }
    function escapeHtml(s) {
      if (s == null) return '';
      return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
                      .replace(/"/g,'&quot;').replace(/'/g,'&#39;');
    }
  
    // fallback action when logout isn't available
    function fallbackLogout() {
      try { sessionStorage.clear(); localStorage.removeItem('token'); localStorage.removeItem('user_id'); } catch(e){}
      window.location.href = '/';
    }
  
    // preferred logout: call logout() if defined, else call backend
    function logoutRequest() {
      if (typeof logout === 'function') {
        try { logout(); return; } catch(e){ console.error('logout() failed, falling back', e); }
      }
      const token = storageGet('token');
      if (!token) { fallbackLogout(); return; }
      fetch((backendUrl||'') + '/api/logout', {
        method: 'POST',
        headers: { 'Authorization': 'Bearer ' + token, 'Content-Type': 'application/json' }
      }).then(function(){ try{ sessionStorage.clear(); }catch(e){} window.location.href = '/'; })
        .catch(function(){ fallbackLogout(); });
    }
  
    // Build guest (login/register) HTML
    function buildGuestHTML() {
      return '<div class="d-flex gap-2 align-items-center">'
           +   '<a href="{{ url("/login") }}" class="nir-btn text-white">Login</a>'
           + '</div>';
    }
  
    // Build header auth (logged-in) HTML
    function buildHeaderAuthHTML(name, photo, role) {
      var safeName = escapeHtml(name || 'User');
      var safePhoto = escapeHtml(photo || '{{ asset("assets/images/user-default.png") }}');
      var html = ''
        + '<div style="position:relative;">'
        +   '<button id="headerProfileBtn" type="button" class="btn" style="background:transparent;border:0;padding:0;cursor:pointer;display:flex;align-items:center;">'
        +     '<img src="' + safePhoto + '" alt="avatar" style="margin-right:8px;">'
        +     '<span style="color:#fff;font-weight:600;text-transform:capitalize;">' + safeName + '</span>'
        +     '<i class="fas fa-caret-down" style="margin-left:8px;color:#fff;"></i>'
        +   '</button>'
        +   '<div class="header-profile-menu" id="headerProfileMenu" aria-hidden="true">'
        +     '<ul>'
        +       '<li><a href="{{ url("/account") }}"><i class="fas fa-user-circle" style="width:18px;text-align:center"></i>Profil Saya</a></li>';
      if ((role||'').toLowerCase() === 'admin' || (role||'').toLowerCase() === 'superadmin') {
        html += '<li><a href="{{ url("/admin/dashboard") }}"><i class="fas fa-tachometer-alt" style="width:18px;text-align:center"></i>Admin Panel</a></li>';
      }
      html +=      '<li class="divider"></li>'
            +    '<li><button id="headerLogoutBtn" class="auth-btn auth-btn-danger" style="width:100%"><i class="fas fa-sign-out-alt"></i> Log Out</button></li>'
            +   '</ul>'
        +   '</div>'
        + '</div>';
      return html;
    }
  
    // Toggle/profile wiring
    function wireHeaderInteractions(){
      var btn = document.getElementById('headerProfileBtn');
      var menu = document.getElementById('headerProfileMenu');
      if (!btn || !menu) return;
  
      btn.addEventListener('click', function(ev){
        ev.preventDefault(); ev.stopPropagation();
        var shown = menu.style.display === 'block';
        document.querySelectorAll('.header-profile-menu').forEach(function(m){ if (m !== menu) { m.style.display='none'; m.setAttribute('aria-hidden','true'); }});
        if (shown) { menu.style.display='none'; menu.setAttribute('aria-hidden','true'); }
        else {
          menu.style.display='block'; menu.setAttribute('aria-hidden','false');
          setTimeout(function(){
            function outsideHandler(e){
              if (!menu.contains(e.target) && !btn.contains(e.target)) {
                menu.style.display='none'; menu.setAttribute('aria-hidden','true');
                document.removeEventListener('click', outsideHandler);
              }
            }
            document.addEventListener('click', outsideHandler);
          },0);
        }
      });
  
      var logoutBtn = document.getElementById('headerLogoutBtn');
      if (logoutBtn) logoutBtn.addEventListener('click', function(e){ e.preventDefault(); logoutRequest(); });
    }
  
    // Primary function to check auth and render to header
    function checkAuthAndRender(){
      var token = storageGet('token');
      var user_id = storageGet('user_id');
      var name = storageGet('name') || 'User';
      var role = storageGet('role') || '';
      var photo = storageGet('photo_profile') || '';
  
      // normalize photo url
      if (photo && !/^https?:\/\//i.test(photo) && (backendUrl || '').length){
        photo = backendUrl.replace(/\/$/,'') + '/storage/' + photo;
      }
      if (!photo) photo = '{{ asset("assets/images/user-default.png") }}';
  
      var authArea = document.getElementById('authArea');
      if (!authArea) { console.warn('authArea element not found'); return; }
  
      if (!token || !user_id) {
        authArea.innerHTML = buildGuestHTML();
      } else {
        authArea.innerHTML = buildHeaderAuthHTML(name, photo, role);
        wireHeaderInteractions();
      }
    }
  
    // Run after DOM is ready
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', checkAuthAndRender);
    } else {
      checkAuthAndRender();
    }
  
    // Expose for other scripts
    window.checkAuth = checkAuthAndRender;
  
  })();
  </script> 
    