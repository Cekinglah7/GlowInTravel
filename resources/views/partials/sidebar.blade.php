<nav class="sidebar horizontal-sidebar collapsed" id="slicknav-mobile">
    <div class="sidebar-header">
        <div class="brand-section">
            <img src="assets/images/growintravel-logoblue.png" alt="Logo" class="sidebar-logo">
        </div>
        <button class="sidebar-close sidebar-toggler">
            <i class="fas fa-times"></i>
        </button>
    </div>
    
    <div class="sidebar-body">
        <div class="nav-container">
            <!-- Main Navigation -->
            <div class="nav-section">
                <div class="nav-item {{ Request::is('/') ? 'active' : '' }}">
                    <a href="{{ url('/') }}" class="nav-link">
                        <i class="fas fa-home"></i>
                        <span>Home</span>
                    </a>
                </div>

                <div class="nav-item {{ Request::is('destination*') ? 'active' : '' }}">
                    <a href="{{ url('/destination') }}" class="nav-link">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Destinations</span>
                    </a>
                </div>

                <div class="nav-item has-dropdown {{ Request::is('package*') ? 'active' : '' }}">
                    <a href="#" class="nav-link dropdown-toggle">
                        <i class="fas fa-suitcase"></i>
                        <span>Packages</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </a>
                    <div class="dropdown-content">
                        <a href="{{ url('/package?type=open') }}" class="dropdown-item {{ Request::is('package') && Request::get('type') === 'open' ? 'active' : '' }}">
                            <i class="fas fa-users"></i>
                            <span>Open Trip</span>
                        </a>
                        <a href="{{ url('/package?type=private') }}" class="dropdown-item {{ Request::is('package') && Request::get('type') === 'private' ? 'active' : '' }}">
                            <i class="fas fa-user-friends"></i>
                            <span>Private Trip</span>
                        </a>
                    </div>
                </div>

                <div class="nav-item has-dropdown {{ Request::is('article*', 'news*') ? 'active' : '' }}">
                    <a href="#" class="nav-link dropdown-toggle">
                        <i class="fas fa-info-circle"></i>
                        <span>Information</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </a>
                    <div class="dropdown-content">
                        <a href="{{ url('/article') }}" class="dropdown-item {{ Request::is('article*') ? 'active' : '' }}">
                            <i class="fas fa-newspaper"></i>
                            <span>Articles</span>
                        </a>
                        <a href="{{ url('/news') }}" class="dropdown-item {{ Request::is('news*') ? 'active' : '' }}">
                            <i class="fas fa-broadcast-tower"></i>
                            <span>News</span>
                        </a>
                    </div>
                </div>

                <div class="nav-item {{ Request::is('coupon*') ? 'active' : '' }}">
                    <a href="{{ url('/coupon') }}" class="nav-link">
                        <i class="fas fa-ticket-alt"></i>
                        <span>Coupon</span>
                    </a>
                </div>

                <div class="nav-item has-dropdown {{ Request::is('about*', 'faq*') ? 'active' : '' }}">
                    <a href="#" class="nav-link dropdown-toggle">
                        <i class="fas fa-question-circle"></i>
                        <span>About Us</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </a>
                    <div class="dropdown-content">
                        <a href="{{ url('/about') }}" class="dropdown-item {{ Request::is('about*') ? 'active' : '' }}">
                            <i class="fas fa-building"></i>
                            <span>About Company</span>
                        </a>
                        <a href="{{ url('/faq') }}" class="dropdown-item {{ Request::is('faq*') ? 'active' : '' }}">
                            <i class="fas fa-question"></i>
                            <span>FAQ</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Auth Section for Mobile -->
            <div class="auth-section" id="mobileAuthArea">
                <!-- Will be filled by JS -->
            </div>
        </div>
    </div>
</nav>

<!-- Overlay -->
<div class="sidebar-overlay"></div>

<style>
    /* ---------------- Renewed sidebar styles — left-side drawer ---------------- */
    
    /* variables (feel free to customize) */
    :root{
      --sidebar-width: 320px;
      --sidebar-bg: #ffffff;
      --sidebar-header-bg: linear-gradient(135deg, #ffffff 0%);
      --sidebar-accent: #ff714b;
      --overlay-color: rgba(0,0,0,0.5);
      --transition-fast: 0.28s cubic-bezier(.4,0,.2,1);
      --transition-slow: 0.36s cubic-bezier(.4,0,.2,1);
    }
    
    /* Mobile Menu Toggle (hamburger) */
    .sidebar-toggler {
      display: none;
      color: #fff;
      font-size: 22px;
      text-decoration: none;
      padding: 8px;
      border-radius: 6px;
      transition: transform .18s ease, opacity .18s ease;
      -webkit-tap-highlight-color: transparent;
    }
    .sidebar-toggler:focus { outline: 2px solid rgba(46, 57, 104, 0.35); }
    
    /* Left-side drawer (compact) */
    .horizontal-sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: var(--sidebar-width);
      max-width: 85vw;
      height: 100vh;
      background: var(--sidebar-bg);
      box-shadow: 0 18px 40px rgba(8,12,30,0.12);
      transform: translateX(-110%); /* hidden off-screen to the left */
      transition: transform var(--transition-slow);
      z-index: 9999;
      overflow-y: auto;
      will-change: transform;
      -webkit-overflow-scrolling: touch;
      border-right: 1px solid rgba(0,0,0,0.04);
    }
    
    /* visible state */
    .horizontal-sidebar:not(.collapsed),
    body.sidebar-open .horizontal-sidebar { /* alternate selector to be safe */
      transform: translateX(0);
    }
    
    /* header inside sidebar */
    .sidebar-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 16px 18px;
      background: var(--sidebar-header-bg);
      color: #fff;
      min-height: 64px;
    }
    
    /* logo */
    .brand-section .sidebar-logo {
      height: 36px;
      width: auto;
      display: block;
    }
    
    /* close button in header */
    .sidebar-close {
      background: transparent;
      border: none;
      color: #000000;
      font-size: 20px;
      cursor: pointer;
      padding: 8px;
      border-radius: 50%;
      transition: transform var(--transition-fast), background .15s ease;
    }
    .sidebar-close:hover { transform: rotate(90deg); background: rgba(255,255,255,.06); }
    .sidebar-close:focus { outline: 2px solid rgba(255,255,255,.18); }
    
    /* body & nav layout */
    .sidebar-
    body {
      display: block;
      padding: 8px 0 28px;
      box-sizing: border-box;
    }
    .nav-container {
      display: flex;
      flex-direction: column;
      min-height: calc(100vh - 64px);
    }
    .nav-section { flex: 1; padding: 12px 0; box-sizing: border-box; }
    
    /* nav items */
    .nav-item {
      position: relative;
      margin: 8px 14px;
      border-radius: 10px;
      overflow: hidden;
      transition: background var(--transition-fast), transform .18s ease;
    }
    .nav-item:hover { background: rgba(102,126,234,0.04); }
    .nav-item.active {
      background: linear-gradient(135deg, #ff714b 0%);
      box-shadow: 0 6px 18px rgba(102,126,234,0.12);
    }
    .nav-item.active .nav-link,
    .nav-item.active .nav-link i,
    .nav-item.active .nav-link span { color: #fff !important; }
    
    /* links */
    .nav-link {
      display: flex;
      align-items: center;
      padding: 14px 16px;
      color: #243044;
      text-decoration: none;
      font-weight: 500;
      transition: color var(--transition-fast);
      gap: 12px;
      justify-content: space-between;
    }
    .nav-link:focus { outline: 2px solid rgba(102,126,234,.18); border-radius: 8px; }
    
    /* icon inside link */
    .nav-link i {
      width: 28px;
      min-width: 28px;
      margin-right: 6px;
      font-size: 18px;
      color: var(--sidebar-accent);
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
    
    /* label */
    .nav-link span { flex: 1; font-size: 15px; color: inherit; }
    
    /* dropdown arrow */
    .dropdown-arrow {
      margin-left: 8px;
      font-size: 12px;
      transition: transform var(--transition-fast);
    }
    .nav-item.dropdown-open .dropdown-arrow { transform: rotate(180deg); }
    
    /* Dropdown content - collapsed by default (height animation using max-height) */
    .dropdown-content {
      background: #f7f9fb;
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.28s cubic-bezier(.4,0,.2,1), padding 0.18s ease;
      margin: 0 12px;
      border-radius: 0 0 10px 10px;
    }
    .nav-item.dropdown-open .dropdown-content {
      padding: 8px 0;
      max-height: 480px; /* generous enough for items */
    }
    
    /* dropdown item */
    .dropdown-item {
      display: flex;
      align-items: center;
      padding: 10px 16px;
      color: #475467;
      text-decoration: none;
      border-radius: 8px;
      margin: 6px 8px;
      transition: background var(--transition-fast), color var(--transition-fast);
    }
    .dropdown-item:hover { background: #e9f2ff; color: #0b1fd6; }
    .dropdown-item.active { background: #0b29d6; color: #fff; }
    
    /* auth area */
    .auth-section {
      padding: 14px;
      border-top: 1px solid rgba(0,0,0,.04);
      background: #fff;
    }
    .auth-section .nav-item {
      margin: 6px 6px;
      background: #fff;
      border: 1px solid #eef2f7;
    }
    
    /* overlay */
    .sidebar-overlay {
      position: fixed;
      inset: 0;
      background: var(--overlay-color);
      z-index: 9998;
      opacity: 0;
      visibility: hidden;
      transition: opacity var(--transition-fast), visibility var(--transition-fast);
    }
    body.sidebar-open .sidebar-overlay {
      opacity: 1;
      visibility: visible;
    }
    
    /* accessibility helpers */
    .horizontal-sidebar[aria-hidden="true"] { pointer-events: none; }
    .horizontal-sidebar[aria-hidden="false"] { pointer-events: auto; }
    
    /* responsive behavior */
    /* show toggler only on mobile widths */
    @media (max-width: 991px) {
      .sidebar-toggler { display: inline-block; }
    }
    
    /* hide sidebar markup on large screens (desktop nav is used instead) */
    @media (min-width: 992px) {
      .horizontal-sidebar { display: none !important; }
      .sidebar-overlay { display: none !important; }
    }
    
    /* smooth micro animations */
    .nav-item, .nav-link, .dropdown-item { transition-timing-function: cubic-bezier(.4,0,.2,1); }
    
    /* scrollbar styling */
    .sidebar-body::-webkit-scrollbar { width: 8px; }
    .sidebar-body::-webkit-scrollbar-track { background: transparent; }
    .sidebar-body::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.12); border-radius: 6px; }
    .sidebar-body { scrollbar-gutter: stable; }
    
    /* Firefox scrollbar */
    @supports (scrollbar-width: thin) {
      .sidebar-body { scrollbar-width: thin; scrollbar-color: rgba(0,0,0,0.12) transparent; }
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const container = document.getElementById('mobileAuthArea'); // make sure this ID exists in your sidebar
  if (!container) {
    console.warn('Sidebar user area not found (expected #mobileAuthArea).');
    return;
  }

  // small helper: get session or local storage
  function getStored(key){
    try { return sessionStorage.getItem(key) || localStorage.getItem(key); }
    catch(e) { return localStorage.getItem(key); }
  }

  // escape text
  function esc(s){ if (s == null) return ''; return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }

  // render guest UI (non-destructive)
  function renderGuest(){
    container.innerHTML = `
      <div style="padding:12px; border-top:1px solid rgba(0,0,0,0.04); background:#fff;">
        <a href="{{ url('/login') }}" class="btn btn-outline-primary w-100 mb-2">Log in</a>
        <a href="{{ url('/register') }}" class="btn btn-primary w-100">Register</a>
      </div>
    `;
  }

  // render logged-in user UI (non-destructive to rest of sidebar)
  function renderUser(user){
    const role = (user.role || '').toString().toLowerCase();
    const photo = user.photo_profile
      ? ( /^https?:\/\//i.test(user.photo_profile) ? user.photo_profile : ((window.backendUrl||'').replace(/\/$/,'') + '/storage/' + user.photo_profile) )
      : "{{ asset('assets/images/user-default.png') }}";

    container.innerHTML = `
      <div style="padding:12px; border-top:1px solid rgba(0,0,0,0.04); background:#fff;">
        <div style="display:flex;align-items:center;gap:10px">
          <img src="${esc(photo)}" alt="avatar" style="width:48px;height:48px;border-radius:50%;object-fit:cover;border:1px solid rgba(0,0,0,0.06)">
          <div style="flex:1;min-width:0">
            <div style="font-weight:600;font-size:14px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${esc(user.name || user.username || 'User')}</div>
            <div style="font-size:12px;color:#6b7280;text-transform:capitalize">${esc(role || 'user')}</div>
          </div>
        </div>
        <div style="margin-top:10px;display:flex;flex-direction:column;gap:8px">
          <a href="{{ url('/account') }}" class="btn btn-sm btn-outline-secondary w-100">Profil Saya</a>
          ${ (role === 'admin' || role === 'superadmin') ? `<a href="{{ url('/admin/dashboard') }}" class="btn btn-sm btn-primary w-100">Admin Dashboard</a>` : '' }
          <button id="sidebarLogoutBtn" class="btn btn-sm btn-danger w-100">Log out</button>
        </div>
      </div>
    `;

    const btn = document.getElementById('sidebarLogoutBtn');
    if (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        // reuse existing logout() if available
        if (typeof logout === 'function') {
          try { logout(); return; } catch(err){ console.warn('global logout failed, falling back', err); }
        }
        // fallback clear + redirect
        try { sessionStorage.clear(); localStorage.removeItem('token'); localStorage.removeItem('user_id'); } catch(e){}
        window.location.href = "{{ url('/login') }}";
      });
    }
  }

  // try to get token + user id
  const token = getStored('token');
  const userId = getStored('user_id');

  if (!token || !userId) {
    renderGuest();
    return;
  }

  // show small loading placeholder while fetching
  container.innerHTML = `<div style="padding:12px;opacity:.85">Loading account…</div>`;

  // attempt to fetch user by id, fallback to /api/me
  (function fetchUser(){
    const apiRoot = (typeof window.backendUrl === 'string' && window.backendUrl) ? window.backendUrl.replace(/\/$/,'') : '';
    const byId = (apiRoot || '') + '/api/users/' + encodeURIComponent(userId);
    const meUrl = (apiRoot || '') + '/api/me';

    fetch(byId, { headers: { 'Accept':'application/json', 'Authorization':'Bearer ' + token } })
      .then(resp => {
        if (resp.ok) return resp.json();
        // fallback to /api/me
        return fetch(meUrl, { headers: { 'Accept':'application/json', 'Authorization':'Bearer ' + token } })
          .then(r2 => r2.ok ? r2.json() : Promise.reject(new Error('both user endpoints failed')));
      })
      .then(json => {
        // handle API shapes: {success:true, data:{}} or raw user object
        const user = (json && json.success && json.data) ? json.data : json;
        if (!user || (!user.id && !user.email && !user.name)) throw new Error('unexpected user payload');
        renderUser(user);
      })
      .catch(err => {
        console.warn('Sidebar: failed to fetch user, showing guest', err);
        renderGuest();
      });
  })();

});
</script>
