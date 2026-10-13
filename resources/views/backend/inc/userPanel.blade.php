<div class="user-panel" id="userPanel">
    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
      <div>
        <h5 class="mb-0 fw-bold">User Profile</h5>
        <small class="text-muted">Admin panel</small>
      </div>
      <button class="btn btn-light border rounded-circle" onclick="toggleUserPanel(event)" style="width:36px;height:36px">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <div class="p-3" style="overflow-y: auto;">
      <div class="card border-0 mb-3">
        <div class="card-body d-flex align-items-center gap-3">
          <div class="rounded-circle d-grid place-items-center bg-primary text-white flex-shrink-0"
              style="width:64px;height:64px;position: relative;">
            <i class="fa-solid fa-user fs-4" style="position: absolute;left: 50%;top: 50%;transform: translate(-50%,-50%);"></i>
          </div>
          <div class="flex-grow-1">
            <h6 class="fw-bold mb-1">Md Tanvir</h6>
            <div class="text-muted small mb-1">tanvir@example.com</div>
          </div>
        </div>
      </div>

      <div class="card border-0 mb-3">
        <div class="card-header bg-transparent fw-semibold">Quick Stats</div>
        <div class="card-body">
          <div class="d-flex justify-content-between py-2 border-bottom">
            <span class="text-muted">Projects</span>
            <strong>128</strong>
          </div>
          <div class="d-flex justify-content-between py-2 border-bottom">
            <span class="text-muted">Tasks</span>
            <strong>24</strong>
          </div>
          <div class="d-flex justify-content-between py-2">
            <span class="text-muted">Messages</span>
            <strong>18</strong>
          </div>
        </div>
      </div>

      <div class="card border-0 mb-3">
        <div class="card-header bg-transparent fw-semibold">Account</div>
        <div class="list-group list-group-flush">
          <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            Profile
            <i class="fa-solid fa-angle-right text-muted"></i>
          </a>
          <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            Settings
            <i class="fa-solid fa-angle-right text-muted"></i>
          </a>
          <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            Billing
            <i class="fa-solid fa-angle-right text-muted"></i>
          </a>
        </div>
      </div>

      <div class="d-grid gap-2">
        <button class="btn btn-primary rounded-pill">
          <i class="fa-solid fa-user-pen me-2"></i>Edit Profile
        </button>
        <button class="btn btn-outline-secondary rounded-pill">
          <i class="fa-solid fa-gear me-2"></i>Settings
        </button>
        <a href="/logout" class="btn btn-outline-danger rounded-pill">
          <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
        </a>
      </div>
    </div>
  </div>
