<div class="panel" id="panel">
    <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
      <div>
        <h5 class="mb-0 fw-800">UI Studio</h5>
        <p class="text-muted small mb-0">Global design synchronization</p>
      </div>
      <button class="btn btn-light rounded-circle border shadow-sm" onclick="togglePanel(event)" style="width:38px;height:38px">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <div class="panel-body p-4">

        <div class="mb-4">
            <label class="small fw-bold text-muted mb-3 d-block text-uppercase">
                Accent Palette
            </label>

            <div class="d-flex flex-wrap align-items-center gap-2">

                <div class="swatch active" data-color="#6366f1" data-bs-toggle="tooltip" data-bs-title="Royal Indigo"
                    style="background:linear-gradient(135deg,#4f46e5,#6366f1);" onclick="updateAccent('#6366f1', this)">
                    <i class="bi bi-check-lg selected-icon"></i>
                </div>

                <div class="swatch" data-color="#0ea5e9" data-bs-toggle="tooltip" data-bs-title="Ocean Blue"
                    style="background:linear-gradient(135deg,#0284c7,#0ea5e9);" onclick="updateAccent('#0ea5e9', this)">
                    <i class="bi bi-check-lg selected-icon"></i>
                </div>

                <div class="swatch" data-color="#10b981" data-bs-toggle="tooltip" data-bs-title="Emerald Green"
                    style="background:linear-gradient(135deg,#059669,#10b981);" onclick="updateAccent('#10b981', this)">
                    <i class="bi bi-check-lg selected-icon"></i>
                </div>

                <div class="swatch" data-color="#f43f5e" data-bs-toggle="tooltip" data-bs-title="Rose Pink"
                    style="background:linear-gradient(135deg,#e11d48,#f43f5e);" onclick="updateAccent('#f43f5e', this)">
                    <i class="bi bi-check-lg selected-icon"></i>
                </div>

                <div class="swatch" data-color="#f97316" data-bs-toggle="tooltip" data-bs-title="Sunset Orange"
                    style="background:linear-gradient(135deg,#ea580c,#f97316);" onclick="updateAccent('#f97316', this)">
                    <i class="bi bi-check-lg selected-icon"></i>
                </div>

                <div class="swatch" data-color="#a855f7" data-bs-toggle="tooltip" data-bs-title="Royal Purple"
                    style="background:linear-gradient(135deg,#7c3aed,#a855f7);" onclick="updateAccent('#a855f7', this)">
                    <i class="bi bi-check-lg selected-icon"></i>
                </div>

                <!-- Custom Color Picker -->
                <label class="custom-color-picker swatch ms-2"
                    data-bs-toggle="tooltip"
                    data-bs-title="Custom Color">
                    <input type="color"
                        id="customAccentPicker"
                        value="#6366f1"
                        onchange="updateAccent(this.value, true)">
                    <span id="customColorPreview">
                        <i class="fa-light fa-paintbrush fa-shake"></i>
                    </span>
                </label>

            </div>
        </div>

      <div class="mb-4">
        <label class="small fw-bold text-muted mb-3 d-block text-uppercase">Sidebar Width <span id="sidebarWidthVal">290</span>px</label>
        <input class="form-range" type="range" min="220" max="360" value="290" id="sidebarWidthSlider" oninput="updateSidebarWidth(this.value)">
      </div>

      <div class="mb-4">
        <label class="small fw-bold text-muted mb-3 d-block text-uppercase">Glass Intensity <span id="blurVal">14</span>px</label>
        <input class="form-range" type="range" min="0" max="30" value="14" id="blurSlider" oninput="updateBlur(this.value)">
      </div>

      <div class="mb-4">
        <label class="small fw-bold text-muted mb-3 d-block text-uppercase">Global Font Size <span id="fontVal">16</span>px</label>
        <input class="form-range" type="range" min="12" max="22" value="16" id="fontSlider" oninput="updateFontSize(this.value)">
      </div>

      <div class="mb-4">
        <label class="small fw-bold text-muted mb-3 d-block text-uppercase">Border Radius <span id="radiusVal">18</span>px</label>
        <input class="form-range" type="range" min="0" max="35" value="18" id="radiusSlider" oninput="updateRadius(this.value)">
      </div>

      <div class="mb-4">
        <label class="small fw-bold text-muted mb-3 d-block text-uppercase">Card Shadows <span id="shadowVal">8</span>%</label>
        <input class="form-range" type="range" min="0" max="50" value="8" id="shadowSlider" oninput="updateShadow(this.value)">
      </div>

      <div class="mb-4">
        <label class="small fw-bold text-muted mb-3 d-block text-uppercase">Core Theme</label>
        <div class="row g-2">
          <div class="col-4">
            <button class="btn btn-light border w-100 py-3 rounded-4 theme-btn active" id="theme-light" onclick="setTheme('light')">
                <i class="fa-regular fa-sun-bright d-block text-center w-100 mb-1 fs-2"></i>
                Light
            </button>
          </div>
          <div class="col-4">
            <button class="btn btn-light border w-100 py-3 rounded-4 theme-btn" id="theme-dark" onclick="setTheme('dark')">
                <i class="fa-light fa-moon d-block text-center w-100 mb-1 fs-2"></i>
                Dark
            </button>
          </div>
          <div class="col-4">
            <button class="btn btn-light border w-100 py-3 rounded-4 theme-btn" id="theme-auto" onclick="setTheme('auto')">
              <i class="fa-light fa-laptop d-block text-center w-100 mb-1 fs-2"></i>Auto
            </button>
          </div>
        </div>
      </div>

      <button class="btn btn-outline-danger w-100 py-3 rounded-pill fw-bold" onclick="resetSettings()">
        <i class="fa-solid fa-rotate-left me-2"></i>Reset to Factory
      </button>
    </div>
  </div>
