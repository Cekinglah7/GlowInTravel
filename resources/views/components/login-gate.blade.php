{{-- resources/views/components/coupon-login-gate.blade.php --}}
<div id="couponGate" class="coupon-login-gate" aria-hidden="true" style="display:none;">
    <div class="coupon-login-gate__backdrop"></div>
  
    <div class="coupon-login-gate__card" role="dialog" aria-modal="true" aria-labelledby="couponGateTitle">
      <div class="coupon-login-gate__content">
        <div class="coupon-login-gate__icon-wrap">
          <svg class="coupon-login-gate__icon" width="67" height="67" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="3" y="11" width="18" height="10" rx="2" fill="#F6A623"/>
            <path d="M7 11V8a5 5 0 0110 0v3" stroke="#6B3B07" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="12" cy="16" r="1.6" fill="#6B3B07"/>
          </svg>
        </div>
  
        <h3 id="couponGateTitle" class="coupon-login-gate__title">Access Restricted</h3>
  
        <p class="coupon-login-gate__msg">You must be logged in to view coupons. Sign in to discover exclusive savings curated just for you.</p>
  
        <div class="coupon-login-gate__actions">
          {{-- route('login') is preferred in Laravel --}}
          <a id="couponGateLoginBtn" class="btn btn-lg btn-orange" href="{{ route('login') }}">Log In</a>
          <button id="couponGateCloseBtn" class="btn btn-link coupon-login-gate__close">Close</button>
        </div>
      </div>
    </div>
  </div>
  
  {{-- include the login-gate JS once (defer so DOM exists). Ensure this script path exists in public/js --}}
  <script src="{{ asset('js/login-gate.js') }}" defer></script>
  