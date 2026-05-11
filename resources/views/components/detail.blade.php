{{-- resources/views/components/coupon-detail.blade.php --}}
<div id="coupon-preview" style="position: absolute; display:none; z-index:1200; min-width:220px; pointer-events:none;">
    <div class="card shadow-sm" style="width: 260px;">
        <div class="card-body p-2">
            <h6 id="cpv-title" class="mb-1"></h6>
            <p id="cpv-code" class="mb-1 fw-monospace"></p>
            <p id="cpv-desc" class="mb-1 small text-muted"></p>
            <div id="cpv-period" class="small text-muted"></div>
        </div>
    </div>
</div>

<!-- Modal for full coupon detail -->
<div class="modal fade" id="couponDetailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="cdm-title" class="modal-title"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-5">
            <img id="cdm-image" src="assets/images/image.png" alt="" class="img-fluid rounded">
          </div>
          <div class="col-md-7">
            <p id="cdm-code" class="fw-monospace h6"></p>
            <p id="cdm-desc" class="text-muted"></p>
            <p id="cdm-price" class="fw-bold"></p>
            <p id="cdm-period" class="small text-muted"></p>

            <div id="cdm-quota" class="mt-2"></div>

            <hr />
            <p class="small text-muted"><strong>Term & Condition:</strong> <span id="cdm-tnc"></span></p>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button id="cdm-copy" type="button" class="btn btn-primary">Copy Code</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
