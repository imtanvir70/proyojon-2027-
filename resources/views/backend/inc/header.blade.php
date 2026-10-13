<header class="topbar" id="topbar">
    <button class="btn btn-secondary border-0 shadow-sm rounded-3 d-inline-flex align-items-center justify-content-center me-2 nav-linkx active" style="width:42px;height:42px" onclick="toggleSidebar(event)">
      <i class="fa-solid fa-bars fs-4"></i>
    </button>

    <div class="ms-auto d-flex align-items-center gap-2">
      <div class="dropdown">
        <button class="btn btn-info border-0 shadow-sm rounded-pill px-3 d-inline-flex align-items-center gap-2" data-bs-toggle="dropdown">
          <i id="themeIcon" class="fa-light fa-circle-half-stroke"></i>
          <span class="mobile-hide fw-semibold">Theme</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2 rounded-4">
          <li><button class="dropdown-item rounded-3 theme-opt" data-theme="light" onclick="setTheme('light')"><i class="fa-solid fa-sun-bright me-2"></i></i>Light</button></li>
          <li><button class="dropdown-item rounded-3 theme-opt" data-theme="dark" onclick="setTheme('dark')"><i class="fa-light fa-moon me-2"></i>Dark</button></li>
          <li><button class="dropdown-item rounded-3 theme-opt" data-theme="auto" onclick="setTheme('auto')"><i class="fa-light fa-laptop me-2"></i>System</button></li>
        </ul>
      </div>

      <button class="btn btn-primary shadow-sm rounded-pill px-3 d-inline-flex align-items-center gap-2 fw-semibold" onclick="togglePanel(event)">
        <i class="fa-light fa-wand-magic-sparkles"></i><span class="mobile-hide">Studio</span>
      </button>

      <button class="btn btn-dark border-0 shadow-sm rounded-pill d-inline-flex align-items-center justify-content-center"
              type="button" onclick="toggleUserPanel(event)"
              aria-label="User" style="height:40px;width:40px;">
        <i class="fa-solid fa-user"></i>
      </button>
    </div>
  </header>
