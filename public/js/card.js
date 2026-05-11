// public/js/components/card-component.js
(function () {
    if (window.createListComponent) return;
  
    // small helpers
    const esc = s => s == null ? '' : String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    const escAttr = s => s == null ? '' : String(s).replace(/'/g,"\\'").replace(/"/g,'\\"');
  
    function createListComponent(opts = {}) {
      const cfg = Object.assign({
        mountEl: null,         // DOM element OR selector string
        url: null,
        method: 'GET',
        requestData: null,     // { filters:{}, search:'', sort_by:'', sort_order:'', perPage:20 }
        perPage: 9,
        paginationEl: null,    // DOM element OR selector string
        loginUrl: '/login',
        requireLogin: false
      }, opts || {});
  
      // find mount element
      let mount = null;
      if (typeof cfg.mountEl === 'string') mount = document.querySelector(cfg.mountEl);
      else mount = cfg.mountEl instanceof Element ? cfg.mountEl : cfg.mountEl;
  
      // find pagination element
      let paginationEl = null;
      if (typeof cfg.paginationEl === 'string') paginationEl = document.querySelector(cfg.paginationEl);
      else paginationEl = cfg.paginationEl instanceof Element ? cfg.paginationEl : cfg.paginationEl;
  
      if (!mount) {
        console.error('[list] mount element not found', cfg.mountEl);
        return null;
      }
      if (!cfg.url) {
        console.error('[list] url is required');
        return null;
      }
  
      let currentPage = 1;
      let currentAbort = null;
  
      function ensureAuthOrShowMessage() {
        if (cfg.requireLogin !== true){
          return true;
        }

        const token = sessionStorage.getItem('token') || localStorage.getItem('token');
        if (!token) {
          if (typeof window.showLoginGate === 'function') {
            // non-permanent gate shown
            window.showLoginGate({ loginUrl: cfg.loginUrl, permanent: false, redirectAfterLogin: true });
          }
          mount.innerHTML = `<div class="col-12 text-center p-4 border rounded">
              <p class="mb-2">Please <a href="${cfg.loginUrl}">log in</a> to view this content.</p>
          </div>`;
          return false;
        }
        return true;
      }
  
      function buildRequest(page = 1) {
        const per = cfg.requestData?.perPage ?? cfg.perPage;
        if (cfg.method.toUpperCase() === 'POST') {
          const body = Object.assign({}, cfg.requestData || {});
          body.page = page;
          body.perPage = per;
          return { url: cfg.url, init: { method: 'POST', headers: { 'Content-Type':'application/json','Accept':'application/json' }, body: JSON.stringify(body) } };
        }
        // GET
        const p = new URLSearchParams();
        p.set('page', page);
        p.set('perPage', per);
        if (cfg.requestData) {
          if (cfg.requestData.filters) {
            Object.entries(cfg.requestData.filters).forEach(([k, v]) => { if (v !== '' && v !== null && v !== undefined) p.set(k, v); });
          }
          if (cfg.requestData.search) p.set('search', cfg.requestData.search);
          if (cfg.requestData.sort_by) p.set('sort_by', cfg.requestData.sort_by);
          if (cfg.requestData.sort_order) p.set('sort_order', cfg.requestData.sort_order);
        }
        return { url: `${cfg.url}?${p.toString()}`, init: { method: 'GET', headers: { 'Accept':'application/json' } } };
      }
  
      async function fetchPage(page = 1) {
        currentPage = page;
        if (!ensureAuthOrShowMessage()) return;
  
        if (currentAbort) try { currentAbort.abort(); } catch(e) {}
        currentAbort = new AbortController();
        const signal = currentAbort.signal;
  
        const token = sessionStorage.getItem('token') || localStorage.getItem('token');
        const req = buildRequest(page);
        req.init.signal = signal;
        req.init.headers = req.init.headers || {};
        if (token) req.init.headers['Authorization'] = 'Bearer ' + token;
  
        try {
          const res = await fetch(req.url, req.init);
          if (res.status === 401) {
            mount.innerHTML = `<div class="col-12 text-center p-4 border rounded">
              <p class="mb-2">Please <a href="${cfg.loginUrl}">log in</a> to view this content.</p>
            </div>`;
            return;
          }
          if (!res.ok) throw new Error('Fetch failed: ' + res.status);
          const json = await res.json();
          const items = json.data ?? json.items ?? (Array.isArray(json) ? json : []) ?? [];
          const meta = json.meta || {};
          const total = meta.total ?? json.total ?? json.pagination?.total ?? items.length;
          const perPageFromMeta = meta.per_page ?? json.per_page ?? (cfg.requestData?.perPage ?? cfg.perPage);
          const current = meta.current_page ?? json.page ?? page;
          const lastPage = meta.last_page ?? Math.ceil(total / perPageFromMeta);
          
          const type = mount.dataset.type || cfg.type || 'coupon';
          switch (type) {
            case 'destination':
              renderDestinationCards(items, mount);
              break;
            case 'package':
              renderPackageCards(items, mount);
              break;
            case 'information':
              renderInformationCards(items, mount);
              break;
            default:
              renderCards(items, mount);
          }

          if (paginationEl) renderPagination(total, perPageFromMeta, current, lastPage, meta);

        } catch (err) {
          if (err.name === 'AbortError') return;
          console.error('[list] fetch error', err);
          mount.innerHTML = `<div class="col-12 text-center p-4 text-danger">Failed to load data</div>`;
        }
      }
  
      // --- CARDS COMPONENTS--- ///

      // --- COUPON --- ///
      function renderCards(items) {
        if (!mount) return;
        mount.innerHTML = '';
        if (!items || items.length === 0) {
          mount.innerHTML = `<div class="col-12 text-center fw-bold" style="color:#ff6600">No items available</div>`;
          return;
        }
  
        items.forEach((it, idx) => {
          const title = it.title || it.name || it.coupon_name || 'Untitled';
          const image = it.image || it.image_url || it.coupon_image || 'assets/images/image.png';
          const desc = it.description || it.summary || it.coupon_description || '';

          const col = document.createElement('div');
          
          col.className = 'col-md-4';
          col.innerHTML = `
            <div class="card h-100 shadow-sm border-0 rounded-4 list-card" data-idx="${idx}">
              <img src="${escAttr(image)}" class="card-img-top rounded-top-4" style="object-fit:cover;height:200px;" alt="${escAttr(title)}">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title mb-2">${esc(title)}</h5>
                ${ desc ? `<p class="card-text text-muted mb-2">${esc(desc)}</p>` : '' }
              </div>
            </div>
          `;
          const cardEl = col.querySelector('.list-card');
          if (cardEl) cardEl.dataset.item = JSON.stringify(it);
          mount.appendChild(col);
        });
      }

      // --- DESTINATION --- ///
      function renderDestinationCards(items, mount) {
        if (!mount) return;
        mount.innerHTML = '';
        if (!items || items.length === 0) {
          mount.innerHTML = `<div class="col-12 text-center fw-bold" style="color:#ff6600">No items available</div>`;
          return;
        }

        items.forEach(it => {
          const col = document.createElement('div');
          col.className = 'col-lg-4 col-md-6 col-sm-6 mb-4';
          col.innerHTML = `
            <a href="${ it.url || '/destination-detail' }" class="text-decoration-none">
                <div class="trend-item1">
                    <div class="trend-image position-relative rounded">
                        <img src="${it.image}" alt="${it.title}">
                        <div class="trend-content d-flex align-items-center justify-content-between position-absolute bottom-0 p-4 w-100 z-index">
                            <div class="trend-content-title">
                                <h3 class="mb-0"><span class="white">${it.title}</span></h3>
                            </div>
                            <span class="white bg-theme p-1 px-2 rounded">${it.tours}</span>
                        </div>
                        <div class="color-overlay"></div>
                    </div>
                </div>
            </a>
          `;
          mount.appendChild(col);
        })
      }

      // --- PACKAGE --- //
      function renderPackageCards(items, mount) {
        if (!mount) return;
        mount.innerHTML = '';
        if (!items || items.length === 0) {
          mount.innerHTML = `<div class="col-12 text-center fw-bold" style="color:#ff6600">No items available</div>`;
          return;
        }

        items.forEach(it => {
          const col = document.createElement('div');
          col.className = 'col-lg-6 col-md-6 mb-4';
          col.innerHTML = `
            <a href="${ it.url || '/package-detail' }">
                <div class="trend-item box-shadow rounded">
                    <div class="trend-image position-relative">
                        <img src="${ it.image }" alt="${ it.title }">
                        <div class="color-overlay"></div>
                    </div>
                    <div class="trend-content p-4 pt-5 position-relative">
                        <div class="trend-meta bg-theme white px-3 py-2 rounded">
                            <div class="entry-author">
                                <i class="icon-calendar"></i>
                                <span class="fw-bold">${ it.duration }</span>
                            </div>
                        </div>
                        <h5 class="theme mb-1"><i class="flaticon-location-pin"></i> Maldives</h5>
                        <h3 class="mb-1"><a href="tour-single.html">Hurawalhi Island</a></h3>
                        <div class="rating-main d-flex align-items-center pb-2">
                            <div class="rating">
                                ${ renderStar(it.rating) }
                            </div>
                            <span class="ms-2">(${ it.reviewCount})</span>
                        </div>
                        <p class=" border-b pb-2 mb-2">${ it.summary }</p>
                        <div class="entry-meta">
                            <div class="entry-author d-flex align-items-center">
                                <p class="mb-0"><span class="theme fw-bold fs-5"> ${ it.price }</span> | Per
                                    person</p>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
          `;
          mount.appendChild(col);
        })
      }

      // --- INFORMATION ---//
      function renderInformationCards(items, mount) {
        if (!mount) return;
        mount.innerHTML = '';
        if (!items || items.length === 0) {
          mount.innerHTML = `<div class="col-12 text-center fw-bold" style="color:#ff6600">No items available</div>`;
          return;
        }

        items.forEach(it => {
          const col = document.createElement('div');
          col.className = 'col-lg-4 col-md-6';
          col.innerHTML = `
            <div class="trend-item box-shadow bg-white mb-4 rounded overflow-hidden">
                <div class="trend-image">
                    <img src="${ window.cardComponentConfig.backendUrl}/storage/${it.thumbnail }" alt="${ it.title }">
                </div>
                <div class="trend-content-main p-4 pb-2">
                    <div class="trend-content">
                        <h5 class="theme mb-1">${ it.types[0]?.information_type_name || 'Undefined' }</h5>
                        <h4><a href="${ it.url || '/article-detail' }">${ it.title }</a></h4>
                        <p class="mb-2">
                            ${ it.description }
                        </p>
                        <div class="entry-meta d-flex align-items-center justify-content-between mt-3">
                            <div class="entry-author mb-2">
                                <img src="images/reviewer/1.jpg" alt="" class="rounded-circle me-1">
                                <span>${ it.writer }</span>
                            </div>
                            <div class="entry-button d-flex align-items-center mb-2">
                                <a href="${ it.url || '/article-detail' }" class="nir-btn">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
          `;
          mount.appendChild(col);
        })
      }
  
      // --- PAGINATION --- //
      function renderPagination(total, perPageFromResponse, current, lastPage = null, meta = {}) {
        if (!paginationEl) return;
        const actualPerPage = perPageFromResponse || cfg.perPage;
        const pages = lastPage || Math.max(1, Math.ceil((total || 0) / actualPerPage));
        const visible = 5;
        paginationEl.innerHTML = '';
        function li(label, page, active=false, disabled=false) {
          const l = document.createElement('li');
          l.className = `page-item ${active ? 'active' : ''} ${disabled ? 'disabled' : ''}`;
          const a = document.createElement('a');
          a.href = '#';
          a.className = 'page-link';
          a.dataset.page = page;
          a.innerText = label;
          a.addEventListener('click', (e) => { e.preventDefault(); if (!disabled) fetchPage(Number(page)); });
          l.appendChild(a);
          return l;
        }
        const hasPrev = current > 1;
        const hasNext = current < pages;
        const prevPage = current > 1 ? current - 1 : 1;
        paginationEl.appendChild(li('Prev', prevPage, false, !hasPrev));
        let start = Math.max(1, current - Math.floor(visible/2));
        let end = Math.min(pages, start + visible - 1);
        if (end - start < visible - 1) start = Math.max(1, end - visible + 1);
        for (let p = start; p <= end; p++) paginationEl.appendChild(li(p, p, p === current, false));
        const nextPage = current < pages ? current + 1 : pages;
        paginationEl.appendChild(li('Next', nextPage, false, !hasNext));
      }
  
      // delegated click for items
      if (!mount.__delegation) {
        mount.__delegation = true;
        mount.addEventListener('click', (e) => {
          const card = e.target.closest('.list-card, .coupon-card');
          if (card && mount.contains(card)) {
            const item = JSON.parse(card.dataset.item || '{}');
            window.dispatchEvent(new CustomEvent('listComponent:itemClick', { detail: { item, rawEl: card, mount } }));
          }
        });
      }
  
      // expose API for this instance
      const api = {
        refresh: () => fetchPage(1),
        fetchPage,
        setRequestData: (rd) => { cfg.requestData = rd; },
        destroy: () => { if (currentAbort) try { currentAbort.abort(); } catch(e) {} if (mount) mount.innerHTML = ''; if (paginationEl) paginationEl.innerHTML = ''; }
      };
  
      // initial fetch
      fetchPage(1);
  
      return api;
    } // end createListComponent
  
    // expose
    window.createListComponent = createListComponent;
  
    // auto-init all mounts found on DOMContentLoaded
    document.addEventListener('DOMContentLoaded', function () {
      const mounts = document.querySelectorAll('.js-list-mount, .js-list-mb_substr_count');
      mounts.forEach(m => {
        // avoid double-init
        if (m.__listInitialized) return;
        m.__listInitialized = true;

        const url = m.dataset.url;
        const perpage = Number(m.dataset.perpage || 12);
        const paginationId = m.dataset.paginationId || null;
        const requireLogin = m.dataset.requireLogin === "true";

        createListComponent({
          mountEl: m,
          url,
          perPage: perpage,
          paginationEl: paginationId ? document.getElementById(paginationId) : null,
          requireLogin
        });
      });
    });
  
  })();
  