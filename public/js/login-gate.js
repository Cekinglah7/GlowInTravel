// public/js/login-gate.js
(function () {
  if (window.showLoginGate) return;

  function injectStyles(css) {
    const s = document.createElement('style');
    s.setAttribute('data-from', 'login-gate');
    s.appendChild(document.createTextNode(css));
    document.head.appendChild(s);
  }

  injectStyles(`
    .login-gate__mount { position: fixed; left:0; right:0; top:0; bottom:0; display:flex; align-items:center; justify-content:center; pointer-events:auto; }
    .login-gate__backdrop{ position:absolute; left:0; right:0; top:0; bottom:0; background:rgba(0,0,0,0.5); z-index:1000;}
    .login-gate__card{ position:relative; z-index:1001; width:100%; max-width:760px; margin:16px; border-radius:10px; background:#fff; box-shadow:0 8px 30px rgba(0,0,0,0.18); overflow:hidden; }
    .login-gate__content{ padding:24px; text-align:center; }
    .login-gate__actions{ margin-top:12px; display:flex; justify-content:center; gap:12px; }
    .login-gate__close{ background:transparent; border:0; color:#666; cursor:pointer; text-decoration:underline; }
    @media (max-width:575px){ .login-gate__card{ margin:12px; width:calc(100% - 24px);} .login-gate__content{ padding:16px } }
  `);

  window.showLoginGate = function (opts = {}) {
    const cfg = Object.assign({
      loginUrl: '/login',
      mountId: 'globalGateMount',
      permanent: false,
      redirectAfterLogin: false // if true append ?redirect=...
    }, opts || {});

    const mount = document.getElementById(cfg.mountId);
    if (!mount) { console.warn('[loginGate] mount not found #' + cfg.mountId); return null; }

    // remove existing
    const existing = document.getElementById('login-gate');
    if (existing) existing.remove();

    const container = document.createElement('div');
    container.id = 'login-gate';
    container.className = 'login-gate__mount';

    container.innerHTML = `
      <div class="login-gate__backdrop" aria-hidden="true"></div>
      <div class="login-gate__card" role="dialog" aria-modal="true" aria-labelledby="loginGateTitle">
        <div class="login-gate__content">
          <h3 id="loginGateTitle">Access Restricted</h3>
          <p>Please sign in to view this content.</p>
          <div class="login-gate__actions">
            <button id="loginGateLoginBtn" class="btn btn-primary">Log In</button>
            ${cfg.permanent ? '' : `<button id="loginGateCloseBtn" class="login-gate__close">Close</button>`}
          </div>
        </div>
      </div>
    `;

    mount.appendChild(container);

    // wiring
    const loginBtn = container.querySelector('#loginGateLoginBtn');
    if (loginBtn) {
      loginBtn.addEventListener('click', () => {
        let url = cfg.loginUrl;
        if (cfg.redirectAfterLogin) {
          url += '?redirect=' + encodeURIComponent(window.location.pathname + window.location.search);
        }
        window.location.assign(url);
      });
    }
    const closeBtn = container.querySelector('#loginGateCloseBtn');
    if (closeBtn) {
      closeBtn.addEventListener('click', () => {
        container.remove();
        window.dispatchEvent(new CustomEvent('loginGate:closed'));
      });
    }
    container.querySelector('.login-gate__backdrop').addEventListener('click', () => {
      if (!cfg.permanent) {
        container.remove();
        window.dispatchEvent(new CustomEvent('loginGate:closed'));
      }
    });

    window.dispatchEvent(new CustomEvent('loginGate:opened'));
    return container;
  };

  // alias - kept for backwards compatibility
  window.__renderCouponLoginGate = function (opts) {
    return window.showLoginGate(Object.assign({}, opts || {}));
  };

})();
