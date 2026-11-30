<aside class="sidebar" id="sidebar">

    <div class="sidebar-brand">
        <img src="{{ asset('icons/proyojon-web-logo.png') }}?v={{ @filemtime(public_path('icons/proyojon-web-logo.png')) }}" alt="Proyojon" class="me-2 shadow-sm" style="width: 32px; height: 32px; border-radius: 9px; object-fit: cover;">
        <a href="{{ route('dashboard') }}" class="brand-text fw-bold text-decoration-none">Proyojon</a>
    </div>

    <div class="nav-section">

        <div class="section-label">Overview</div>

        <a class="nav-linkx {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <b><i class="fa-duotone fa-solid fa-gauge-high fa-beat-low"></i></b>
            <span class="nav-text">Dashboard</span>
        </a>

        <div class="section-label">Homepage Control</div>

        <a class="nav-linkx {{ request()->is('admin/service-categories*') ? 'active' : '' }}" href="{{ route('admin.service_categories.index') }}">
            <b><i class="fa-duotone fa-solid fa-layer-group fa-fade"></i></b>
            <span class="nav-text">Service Categories</span>
        </a>

        <a class="nav-linkx {{ request()->is('admin/hotlines*') ? 'active' : '' }}" href="{{ route('admin.hotlines.index') }}">
            <b><i class="fa-duotone fa-solid fa-phone-volume fa-shake"></i></b>
            <span class="nav-text">Emergency Hotlines</span>
        </a>

        <div class="section-label">Emergency Services</div>

        <a class="nav-linkx {{ request()->is('admin/service/police*') ? 'active' : '' }}" href="{{ url('admin/service/police') }}">
            <b><i class="fa-duotone fa-solid fa-building-shield fa-fade"></i></b>
            <span class="nav-text">Police Stations</span>
        </a>

        <a class="nav-linkx {{ request()->is('admin/service/fire_service*') ? 'active' : '' }}" href="{{ url('admin/service/fire_service') }}">
            <b><i class="fa-duotone fa-solid fa-fire-extinguisher fa-fade"></i></b>
            <span class="nav-text">Fire Services</span>
        </a>

        <a class="nav-linkx {{ request()->is('admin/service/ambulance*') ? 'active' : '' }}" href="{{ url('admin/service/ambulance') }}">
            <b><i class="fa-duotone fa-solid fa-truck-medical fa-beat-low"></i></b>
            <span class="nav-text">Ambulances</span>
        </a>

        <a class="nav-linkx {{ request()->is('admin/service/hospital*') ? 'active' : '' }}" href="{{ url('admin/service/hospital') }}">
            <b><i class="fa-duotone fa-solid fa-hospital fa-fade"></i></b>
            <span class="nav-text">Hospitals & ICU</span>
        </a>

        <a class="nav-linkx {{ request()->is('admin/service/pharmacy*') ? 'active' : '' }}" href="{{ url('admin/service/pharmacy') }}">
            <b><i class="fa-duotone fa-solid fa-prescription-bottle-medical fa-beat-low"></i></b>
            <span class="nav-text">24/7 Pharmacies</span>
        </a>

        <div class="section-label">Community</div>

        <a class="nav-linkx {{ request()->is('admin/service/blood_donor*') ? 'active' : '' }}" href="{{ url('admin/service/blood_donor') }}">
            <b><i class="fa-duotone fa-solid fa-droplet fa-bounce text-danger" style="--fa-animation-duration: 2s;"></i></b>
            <span class="nav-text">Blood Donors</span>
        </a>

        <div class="section-label">System Setup</div>

        <a class="nav-linkx {{ request()->routeIs('roles.*') ? 'active' : '' }}" href="{{ route('roles.index') }}">
            <b><i class="fa-duotone fa-solid fa-user-shield fa-beat-low"></i></b>
            <span class="nav-text">Roles & Admins</span>
        </a>

        <a class="nav-linkx {{ request()->is('admin/settings*') ? 'active' : '' }}" href="#">
            <b><i class="fa-duotone fa-solid fa-gear fa-spin" style="--fa-animation-duration: 3s;"></i></b>
            <span class="nav-text">Settings</span>
        </a>

    </div>
</aside>

<script>
document.addEventListener("DOMContentLoaded", () => {
    setTimeout(() => document.querySelector('.nav-linkx.active')?.scrollIntoView({ behavior: 'smooth', block: 'center' }), 100);
});
</script>