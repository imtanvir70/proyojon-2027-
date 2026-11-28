@extends('frontend.master')
@section('title', 'Profile - Proyojon')
@section('robots', 'noindex, nofollow')

@section('css')
<style>
    .profile-info-section { text-align: center; margin-top: 15px; padding: 0 20px; }
    
    .avatar-wrap {
        width: 105px; height: 105px; margin: 0 auto 12px auto;
        border-radius: 50%; padding: 4px; background: #ffffff;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05); position: relative;
    }
    [data-theme="dark"] .avatar-wrap { background: #1c1c1e; box-shadow: 0 10px 25px rgba(0,0,0,0.4); }
    
    .avatar-wrap img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; }
    
    .profile-name { font-weight: 800; font-size: 1.4rem; color: #111111; margin-bottom: 2px; }
    [data-theme="dark"] .profile-name { color: #ffffff; }
    
    .profile-location { font-size: 0.9rem; font-weight: 600; color: #888888; display: flex; justify-content: center; align-items: center; gap: 6px; }
    [data-theme="dark"] .profile-location { color: #a1a1a6; }

    .stats-card {
        background: #ffffff; border-radius: 20px; padding: 18px 15px;
        display: flex; justify-content: space-between; align-items: center;
        box-shadow: 0 8px 30px rgba(0,0,0,0.03); margin: 25px 20px 20px 20px;
    }
    [data-theme="dark"] .stats-card { background: #1c1c1e; box-shadow: none; border: 1px solid rgba(255,255,255,0.05); }
    
    .stat-item { flex: 1; text-align: center; }
    .stat-item:not(:last-child) { border-right: 1px solid #f1f1f1; }
    [data-theme="dark"] .stat-item:not(:last-child) { border-right-color: #2c2c2e; }
    
    .stat-label { font-size: 0.75rem; color: #888888; font-weight: 700; margin-bottom: 6px; }
    .stat-value { font-size: 1rem; font-weight: 800; color: #111111; display: flex; align-items: center; justify-content: center; gap: 6px; }
    [data-theme="dark"] .stat-value { color: #ffffff; }

    .switch-mode-card {
        background: #ffffff; border-radius: 20px; padding: 16px 20px;
        display: flex; justify-content: space-between; align-items: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.02); margin: 0 20px 30px 20px; border: 1px solid rgba(0,0,0,0.02);
    }
    [data-theme="dark"] .switch-mode-card { background: #1c1c1e; border-color: rgba(255,255,255,0.05); box-shadow: none; }
    .switch-text { font-weight: 700; color: #111111; font-size: 1rem; }
    [data-theme="dark"] .switch-text { color: #ffffff; }
    
    .menu-title { font-size: 0.85rem; color: #888888; font-weight: 700; padding: 0 25px; margin-bottom: 5px; }
    .menu-list { background: transparent; padding: 0 20px; margin-bottom: 25px; }
    
    .menu-item {
        display: flex; align-items: center; justify-content: space-between;
        padding: 16px 5px; border-bottom: 1px solid rgba(0,0,0,0.04);
        color: #111111; font-weight: 700; font-size: 1.05rem; text-decoration: none; transition: 0.2s;
    }
    [data-theme="dark"] .menu-item { border-bottom-color: rgba(255,255,255,0.05); color: #f5f5f7; }
    .menu-item:last-child { border-bottom: none; }
    .menu-item:active { opacity: 0.5; }
    
    .menu-left { display: flex; align-items: center; gap: 16px; }
    .menu-left i { font-size: 1.25rem; color: #666666; width: 24px; text-align: center; }
    [data-theme="dark"] .menu-left i { color: #999999; }
    .menu-arrow { color: #cccccc; font-size: 1.1rem; }
    [data-theme="dark"] .menu-arrow { color: #515154; }

    .app-header .profile-title-text { color: #111111; font-weight: 900; font-size: 1.6rem; transition: 0.3s; }
    .app-header .profile-top-btn { color: #111111; background: transparent; border: 1px solid rgba(0,0,0,0.1); width: 40px; height: 40px; border-radius: 50%; display: flex; justify-content: center; align-items: center; transition: 0.3s; }
    
    html[data-theme="dark"] .app-header .profile-title-text { color: #ffffff; }
    html[data-theme="dark"] .app-header .profile-top-btn { color: #ffffff; border-color: rgba(255,255,255,0.2); }

    .input-group-premium { position: relative; margin-bottom: 16px; }
    .app-input { width: 100%; padding: 20px 20px 20px 55px; background: rgba(255,255,255,0.8); border: 2px solid transparent; border-radius: 20px; font-size: 1.05rem; font-weight: 600; color: #1d1d1f; transition: 0.3s; }
    .app-input:focus { outline: none; border-color: #ff9f43; background: #ffffff; box-shadow: 0 8px 20px rgba(255, 159, 67, 0.15); }
    [data-theme="dark"] .app-input { background: rgba(28,28,30,0.8); color: #f5f5f7; }
    [data-theme="dark"] .app-input:focus { border-color: #ff9f43; background: #000000; }
    .input-icon { position: absolute; left: 20px; top: 50%; transform: translateY(-50%); font-size: 1.2rem; color: #86868b; pointer-events: none; }
    [data-theme="dark"] .input-icon { color: #a1a1a6; }
    .app-input:focus + .input-icon { color: #ff9f43; }
    .app-select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2386868b' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 20px center; padding-left: 55px; }
    .app-btn-primary { background: #111111; color: #ffffff; border: none; border-radius: 20px; width: 100%; padding: 20px; font-weight: 700; font-size: 1.1rem; transition: 0.2s; margin-top: 10px; display: flex; justify-content: center; align-items: center; }
    .app-btn-primary:active { transform: scale(0.96); }
    [data-theme="dark"] .app-btn-primary { background: #f5f5f7; color: #000000; }

    @media (min-width: 992px) {
        .profile-desktop-wrapper {
            max-width: 580px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 28px;
            padding: 35px 25px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.03);
            border: 1px solid rgba(0,0,0,0.04);
        }
        [data-theme="dark"] .profile-desktop-wrapper {
            background: #18181b;
            border-color: rgba(255,255,255,0.06);
            box-shadow: 0 10px 40px rgba(0,0,0,0.4);
        }
        .stats-card {
            margin: 25px 0 20px 0;
        }
        .switch-mode-card {
            margin: 0 0 30px 0;
        }
        .menu-list {
            padding: 0;
        }
        .menu-title {
            padding: 0 5px;
        }
    }
    .donor-log-item {
        background: rgba(0,0,0,0.02);
        border: 1px solid rgba(0,0,0,0.05);
        transition: all 0.2s ease;
    }
    [data-theme="dark"] .donor-activity-card {
        background: #18181b !important;
        border-color: rgba(239, 68, 68, 0.2) !important;
    }
    [data-theme="dark"] .donor-log-item {
        background: #1f1f23 !important;
        border-color: rgba(255, 255, 255, 0.06) !important;
    }
</style>
@endsection

@section('header')
<div class="d-flex justify-content-between align-items-center w-100">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ url('/') }}" class="top-back-btn" data-turbo="false">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h6 class="mb-0 fw-bold text-truncate lang" data-en="My Profile" data-bn="আমার প্রোফাইল" style="max-width: 180px;">My Profile</h6>
    </div>
    <div class="d-flex gap-2">
        <button class="top-back-btn fw-bold" onclick="changeLang(localStorage.getItem('app_lang') === 'en' ? 'bn' : 'en')" id="currentLang" style="font-size: 0.8rem;">BN</button>
        <button class="top-back-btn" onclick="toggleTheme()"><i class="fa-solid fa-moon"></i></button>
    </div>
</div>
@endsection

@section('content')
<div class="site-main-container inner-page-container py-3 py-lg-4">
    
    <div class="d-none d-lg-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small text-sub">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-sub">Home</a></li>
                    <li class="breadcrumb-item active text-danger fw-bold" aria-current="page">Profile</li>
                </ol>
            </nav>
            <h2 class="fw-bold mb-0 lang" data-en="Account & Activity" data-bn="অ্যাকাউন্ট ও কার্যক্রম">Account & Activity</h2>
        </div>
        <div>
            <a href="{{ url('/') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i>
                <span class="lang" data-en="Back to Home" data-bn="হোমে ফিরে যান">হোমে ফিরে যান</span>
            </a>
        </div>
    </div>

<div class="profile-desktop-wrapper">
    <div class="profile-info-section">
        <div class="avatar-wrap">
            <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=random' }}" alt="Avatar" referrerpolicy="no-referrer">
        </div>
    <div class="profile-name">{{ $user->name }}</div>
    <div class="profile-location">
        <i class="fa-solid fa-location-dot"></i> {{ $user->phone ?? $user->email }}
    </div>
</div>

<div class="stats-card">
    <div class="stat-item">
        <div class="stat-label lang" data-en="Donated" data-bn="রক্ত দিয়েছেন">Donated</div>
        <div class="stat-value"><i class="fa-solid fa-star text-warning"></i> 12</div>
    </div>
    <div class="stat-item">
        <div class="stat-label lang" data-en="Requests" data-bn="রিকোয়েস্ট">Requests</div>
        <div class="stat-value"><i class="fa-solid fa-medal text-danger"></i> 3</div>
    </div>
    <div class="stat-item">
        <div class="stat-label lang" data-en="SOS Used" data-bn="এসওএস">SOS Used</div>
        <div class="stat-value"><i class="fa-solid fa-circle-check text-success"></i> 5</div>
    </div>
</div>

<div class="switch-mode-card">
    <div class="d-flex align-items-center gap-3">
        <i class="fa-solid fa-rotate text-secondary" style="font-size: 1.2rem;"></i>
        <span class="switch-text lang" data-en="Available as Donor" data-bn="রক্তদানে প্রস্তুত">Available as Donor</span>
    </div>
    <div class="form-check form-switch m-0 p-0">
        <input class="form-check-input m-0 float-none shadow-none" type="checkbox" checked style="width: 44px; height: 24px; cursor: pointer;">
    </div>
</div>

<div class="family-circle-card p-3 p-md-4 mb-4 rounded-4" style="background: var(--card-bg, #ffffff); border: 1px solid rgba(239, 68, 68, 0.18); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle d-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger" style="width: 38px; height: 38px;">
                <i class="fa-solid fa-users-viewfinder"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-0 text-main" style="font-size: 1.05rem;">ফ্যামিলি সার্কেল (Family Circle)</h5>
                <small class="text-sub" style="font-size: 0.75rem;">জরুরি মুহূর্তে পরিবারের ৬ জন সদস্যের সুরক্ষা বলয়</small>
            </div>
        </div>
        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1.5 fw-bold" id="familyCountBadge" style="font-size: 0.78rem;">
            ০ / ৬ জন
        </span>
    </div>

    <div class="p-3 rounded-4 mb-3" style="background: rgba(239, 68, 68, 0.04); border: 1px dashed rgba(239, 68, 68, 0.25);">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
            <span class="small fw-bold text-main"><i class="fa-solid fa-key text-danger me-1"></i> আপনার ইনভাইট কোড</span>
            <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-1 fw-bold" id="btnGenInvite" onclick="generateFamilyInvite()">
                <i class="fa-solid fa-arrows-rotate me-1"></i> নতুন কোড বানান
            </button>
        </div>
        <div id="inviteDisplayArea" class="d-flex align-items-center justify-content-between p-2 px-3 rounded-3 bg-white border">
            <div>
                <span class="text-sub small me-2" style="font-size: 0.75rem;">কোড:</span>
                <span class="fw-bold font-monospace text-danger fs-5" id="inviteCodeText">লোডিং...</span>
            </div>
            <button type="button" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold" id="btnCopyInvite" onclick="copyFamilyInviteLink()">
                <i class="fa-solid fa-copy me-1"></i> কপি লিঙ্ক
            </button>
        </div>
        <div class="text-sub small mt-1" style="font-size: 0.72rem;">* প্রতিটি কোডের মেয়াদ ২৪ ঘণ্টা। কোড বা লিংকের মাধ্যমে সর্বোচ্চ ৬ জন যুক্ত হতে পারবেন।</div>
    </div>

    <div class="mb-4">
        <label class="small fw-bold text-main mb-1.5"><i class="fa-solid fa-user-plus text-primary me-1"></i> ইনভাইট কোড দিয়ে অন্য কারও সার্কেলে যুক্ত হোন:</label>
        <form id="joinFamilyForm" onsubmit="handleJoinFamily(event)" class="d-flex gap-2">
            <input type="text" id="joinInviteCode" class="form-control rounded-pill px-3 py-2 text-uppercase font-monospace fw-bold shadow-none" placeholder="উদা: AB12CD34" maxlength="8" required style="font-size: 0.9rem; letter-spacing: 1px;">
            <button type="submit" class="btn btn-dark rounded-pill px-4 py-2 fw-bold text-nowrap flex-shrink-0" id="btnJoinFamily" style="font-size: 0.88rem;">
                <i class="fa-solid fa-check me-1"></i> যুক্ত হোন
            </button>
        </form>
    </div>

    <div>
        <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="small fw-bold text-sub text-uppercase tracking-wider" style="font-size: 0.74rem;">সংযুক্ত সদস্যবৃন্দ</span>
            <button type="button" onclick="loadFamilyMembers()" class="btn btn-link btn-sm text-decoration-none text-sub p-0" title="রিফ্রেশ">
                <i class="fa-solid fa-arrows-rotate"></i>
            </button>
        </div>
        <div id="familyMembersList" class="d-flex flex-column gap-2">
            <div class="p-3 text-center text-sub small">
                <i class="fa-solid fa-spinner fa-spin me-1"></i> লোড হচ্ছে...
            </div>
        </div>
    </div>
</div>

<div class="donor-activity-card p-3 p-md-4 mb-4 rounded-4" style="background: var(--card-bg, #ffffff); border: 1px solid rgba(220, 38, 38, 0.18); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle d-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger" style="width: 38px; height: 38px;">
                <i class="fa-solid fa-hand-holding-droplet"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-0 text-main" style="font-size: 1.05rem;">রক্তদাতা কন্টাক্ট অ্যাক্টিভিটি</h5>
                <small class="text-sub" style="font-size: 0.75rem;">কারা আপনার নম্বর দেখেছেন বা কল করেছেন</small>
            </div>
        </div>
        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1.5 fw-bold" style="font-size: 0.78rem;">
            {{ count($donorContactLogs ?? []) }} জন
        </span>
    </div>

    @if(isset($donorContactLogs) && count($donorContactLogs) > 0)
    <div class="d-flex flex-column gap-2">
        @foreach($donorContactLogs as $log)
        <div class="donor-log-item d-flex align-items-center justify-content-between p-2.5 px-3 rounded-3">
            <div class="d-flex align-items-center gap-2.5 overflow-hidden">
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white bg-danger" style="width: 36px; height: 36px; font-size: 0.85rem; flex-shrink: 0;">
                    {{ mb_substr(trim($log->viewer_name), 0, 1) }}
                </div>
                <div class="overflow-hidden">
                    <div class="d-flex align-items-center gap-1.5 flex-wrap">
                        <span class="fw-bold text-main small text-truncate" style="font-size: 0.88rem;">{{ $log->viewer_name }}</span>
                        @if($log->action_type === 'whatsapp')
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-0.5 small fw-bold" style="font-size: 0.68rem;">
                                <i class="fa-brands fa-whatsapp me-0.5"></i>হোয়াটসঅ্যাপ
                            </span>
                        @else
                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-0.5 small fw-bold" style="font-size: 0.68rem;">
                                <i class="fa-solid fa-phone me-0.5"></i>ফোন কল
                            </span>
                        @endif
                    </div>
                    <div class="small text-sub" style="font-size: 0.74rem;">
                        <i class="fa-regular fa-clock me-1"></i>{{ \Carbon\Carbon::parse($log->created_at)->diffForHumans() }}
                    </div>
                </div>
            </div>
            @if(!empty($log->viewer_phone))
            <a href="tel:{{ $log->viewer_phone }}" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1 fw-bold d-inline-flex align-items-center gap-1 flex-shrink-0" style="font-size: 0.78rem;" title="কল ব্যাক করুন">
                <i class="fa-solid fa-phone"></i>
                <span class="d-none d-sm-inline">কল ব্যাক</span>
            </a>
            @endif
        </div>
        @endforeach
    </div>
    @else
    <div class="p-3 text-center rounded-3" style="background: rgba(0,0,0,0.02); border: 1px dashed rgba(0,0,0,0.08);">
        <i class="fa-solid fa-shield-heart text-danger fs-3 mb-2 opacity-50"></i>
        <p class="small text-sub mb-0">বর্তমানে কোনো যোগাযোগ রেকর্ড নেই। রক্তের প্রয়োজনে কোনো রোগী আপনার নম্বর দেখলে বা কল করলে এখানে তাৎক্ষণিক দেখতে পাবেন।</p>
    </div>
    @endif
</div>

<div class="menu-title lang" data-en="General" data-bn="সাধারণ">General</div>
<div class="menu-list">
    <a href="#" class="menu-item" data-bs-toggle="offcanvas" data-bs-target="#editProfileMenu">
        <div class="menu-left">
            <i class="fa-regular fa-user"></i>
            <span class="lang" data-en="Profile Setting" data-bn="প্রোফাইল সেটিং">Profile Setting</span>
        </div>
        <i class="fa-solid fa-angle-right menu-arrow"></i>
    </a>
    <a href="#" class="menu-item">
        <div class="menu-left">
            <i class="fa-regular fa-heart"></i>
            <span class="lang" data-en="My Blood Requests" data-bn="আমার রক্তের আবেদন">My Blood Requests</span>
        </div>
        <i class="fa-solid fa-angle-right menu-arrow"></i>
    </a>
    <a href="#" class="menu-item">
        <div class="menu-left">
            <i class="fa-regular fa-address-book"></i>
            <span class="lang" data-en="Emergency Contacts" data-bn="জরুরী কন্টাক্টস">Emergency Contacts</span>
        </div>
        <i class="fa-solid fa-angle-right menu-arrow"></i>
    </a>
</div>

<div class="menu-title lang" data-en="Activity" data-bn="অ্যাক্টিভিটি">Activity</div>
<div class="menu-list">
    <a href="#" class="menu-item">
        <div class="menu-left">
            <i class="fa-regular fa-clock"></i>
            <span class="lang" data-en="SOS History" data-bn="এসওএস হিস্ট্রি">SOS History</span>
        </div>
        <i class="fa-solid fa-angle-right menu-arrow"></i>
    </a>
    <a href="#" class="menu-item" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
        <div class="menu-left text-danger">
            <i class="fa-solid fa-arrow-right-from-bracket text-danger"></i>
            <span class="lang" data-en="Log Out" data-bn="লগ আউট">Log Out</span>
        </div>
        <i class="fa-solid fa-angle-right menu-arrow"></i>
    </a>
    <a href="#" class="menu-item" onclick="event.preventDefault(); confirmDeleteAccount();">
        <div class="menu-left text-danger">
            <i class="fa-solid fa-trash-can text-danger"></i>
            <span class="lang" data-en="Delete Account" data-bn="অ্যাকাউন্ট মুছে ফেলুন">অ্যাকাউন্ট মুছে ফেলুন</span>
        </div>
        <i class="fa-solid fa-angle-right menu-arrow"></i>
    </a>
</div>
</div>

<form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

<div class="offcanvas offcanvas-bottom bottom-sheet h-auto pb-4" tabindex="-1" id="editProfileMenu">
    <div class="sheet-indicator"></div>
    <div class="offcanvas-body px-4 pt-0">
        <h3 class="fw-bold mb-4 lang" data-en="Edit Information" data-bn="তথ্য আপডেট করুন">Edit Information</h3>
        <form id="profileUpdateForm">
            @csrf
            <div class="input-group-premium">
                <input type="text" name="name" class="app-input" value="{{ $user->name }}" placeholder="Full Name" required>
                <i class="fa-regular fa-user input-icon"></i>
            </div>
            
            <div class="input-group-premium">
                <input type="tel" name="phone" class="app-input" value="{{ $user->phone }}" placeholder="Phone Number" required>
                <i class="fa-solid fa-phone input-icon"></i>
            </div>
            
            <div class="input-group-premium">
                <input type="email" name="email" class="app-input" value="{{ $user->email }}" placeholder="Email Address (Optional)">
                <i class="fa-regular fa-envelope input-icon"></i>
            </div>
            
            <div class="input-group-premium">
                <select name="blood_group" class="app-input app-select">
                    <option value="" disabled {{ !$user->blood_group ? 'selected' : '' }}>Select Blood Group</option>
                    @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $bg)
                        <option value="{{ $bg }}" {{ $user->blood_group == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                    @endforeach
                </select>
                <i class="fa-solid fa-droplet input-icon"></i>
            </div>
            
            <div class="input-group-premium">
                <input type="password" name="password" class="app-input" placeholder="New Password (Optional)">
                <i class="fa-solid fa-lock input-icon"></i>
            </div>
            
            <button type="submit" class="app-btn-primary" id="saveBtn">
                <span class="lang" data-en="Save Changes" data-bn="সেভ করুন">Save Changes</span>
            </button>
        </form>
    </div>
</div>
</div>
@endsection

@section('js')
<script>
    window.currentFamilyInviteUrl = '';

    window.loadFamilyMembers = function() {
        const listEl = document.getElementById('familyMembersList');
        const badgeEl = document.getElementById('familyCountBadge');
        const codeTextEl = document.getElementById('inviteCodeText');

        if (!listEl) return;

        axios.get("{{ route('family.members') }}")
            .then(res => {
                if (res.data.status === 'success') {
                    if (badgeEl) {
                        badgeEl.textContent = `${res.data.count} / ${res.data.max_limit} জন`;
                    }

                    if (res.data.active_invite) {
                        if (codeTextEl) codeTextEl.textContent = res.data.active_invite.invite_code;
                        window.currentFamilyInviteUrl = res.data.active_invite.invite_url;
                    } else {
                        if (codeTextEl) codeTextEl.textContent = 'কোড নেই';
                        window.currentFamilyInviteUrl = '';
                    }

                    if (!res.data.members || res.data.members.length === 0) {
                        listEl.innerHTML = `
                            <div class="p-3 text-center rounded-3 border" style="background: rgba(0,0,0,0.015);">
                                <i class="fa-solid fa-user-group text-sub fs-3 mb-1 opacity-50"></i>
                                <div class="fw-bold small text-main">আপনার সার্কেলে এখনো কেউ যুক্ত হননি</div>
                                <div class="text-sub small" style="font-size: 0.74rem;">বিপদে তাত্ক্ষণিক অ্যালার্ট পেতে ইনভাইট কোড পাঠিয়ে পরিবারকে যুক্ত করুন।</div>
                            </div>
                        `;
                    } else {
                        let html = '';
                        res.data.members.forEach(member => {
                            const avatar = member.avatar || `https://ui-avatars.com/api/?name=${encodeURIComponent(member.name)}&background=random`;
                            html += `
                                <div class="d-flex align-items-center justify-content-between p-2.5 px-3 rounded-3 border bg-white shadow-2xs">
                                    <div class="d-flex align-items-center gap-2.5 overflow-hidden">
                                        <img src="${avatar}" alt="${member.name}" class="rounded-circle flex-shrink-0" style="width: 38px; height: 38px; object-fit: cover;">
                                        <div class="text-truncate">
                                            <div class="fw-bold text-main small text-truncate">${member.name}</div>
                                            <div class="text-sub" style="font-size: 0.72rem;">${member.phone || member.email || 'কানেক্টেড'}</div>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-2.5 py-1 text-nowrap flex-shrink-0" style="font-size: 0.74rem;" onclick="removeFamilyMember(${member.connection_id}, '${member.name}')">
                                        <i class="fa-solid fa-user-xmark me-1"></i> বাদ দিন
                                    </button>
                                </div>
                            `;
                        });
                        listEl.innerHTML = html;
                    }
                }
            })
            .catch(err => {
                if (listEl) {
                    listEl.innerHTML = '<div class="text-center text-danger small py-2">তথ্য লোড করা যায়নি।</div>';
                }
            });
    };

    window.generateFamilyInvite = function() {
        const btn = document.getElementById('btnGenInvite');
        const original = btn ? btn.innerHTML : '';
        if (btn) {
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> তৈরি হচ্ছে...';
            btn.disabled = true;
        }

        axios.post("{{ route('family.invite') }}")
            .then(res => {
                if (btn) {
                    btn.innerHTML = original;
                    btn.disabled = false;
                }
                if (res.data.status === 'success') {
                    const codeTextEl = document.getElementById('inviteCodeText');
                    if (codeTextEl) codeTextEl.textContent = res.data.invite_code;
                    window.currentFamilyInviteUrl = res.data.invite_url;
                    Swal.fire({
                        icon: 'success',
                        title: 'নতুন ইনভাইট কোড তৈরি হয়েছে!',
                        text: `কোড: ${res.data.invite_code} (মেয়াদ ২৪ ঘণ্টা)`,
                        confirmButtonColor: '#ef4444'
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'অ্যালার্ট',
                        text: res.data.message,
                        confirmButtonColor: '#ef4444'
                    });
                }
            })
            .catch(err => {
                if (btn) {
                    btn.innerHTML = original;
                    btn.disabled = false;
                }
                const msg = err.response?.data?.message || 'সমস্যা হয়েছে!';
                Swal.fire({ icon: 'error', text: msg, confirmButtonColor: '#ef4444' });
            });
    };

    window.copyFamilyInviteLink = function() {
        if (!window.currentFamilyInviteUrl) {
            window.generateFamilyInvite();
            return;
        }

        navigator.clipboard.writeText(window.currentFamilyInviteUrl)
            .then(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'কপি হয়েছে!',
                    text: 'ইনভাইট লিঙ্ক ক্লিপবোর্ডে কপি হয়েছে। লিঙ্কটি পরিবারের সদস্যকে পাঠান।',
                    timer: 1500,
                    showConfirmButton: false
                });
            })
            .catch(() => {
                const codeText = document.getElementById('inviteCodeText')?.textContent;
                Swal.fire({
                    icon: 'info',
                    title: 'ইনভাইট কোড',
                    text: codeText,
                    confirmButtonColor: '#ef4444'
                });
            });
    };

    window.handleJoinFamily = function(e) {
        e.preventDefault();
        const input = document.getElementById('joinInviteCode');
        const code = input ? input.value.trim().toUpperCase() : '';
        if (!code) return;

        const btn = document.getElementById('btnJoinFamily');
        const original = btn ? btn.innerHTML : '';
        if (btn) {
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> যুক্ত হচ্ছে...';
            btn.disabled = true;
        }

        axios.post("{{ route('family.accept') }}", { invite_code: code })
            .then(res => {
                if (btn) {
                    btn.innerHTML = original;
                    btn.disabled = false;
                }
                if (res.data.status === 'success') {
                    if (input) input.value = '';
                    Swal.fire({
                        icon: 'success',
                        title: 'অভিনন্দন!',
                        text: res.data.message,
                        confirmButtonColor: '#ef4444'
                    });
                    window.loadFamilyMembers();
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'ব্যর্থ হয়েছে',
                        text: res.data.message,
                        confirmButtonColor: '#ef4444'
                    });
                }
            })
            .catch(err => {
                if (btn) {
                    btn.innerHTML = original;
                    btn.disabled = false;
                }
                const msg = err.response?.data?.message || 'সার্ভার সমস্যা!';
                Swal.fire({ icon: 'error', text: msg, confirmButtonColor: '#ef4444' });
            });
    };

    window.removeFamilyMember = function(connId, memberName) {
        Swal.fire({
            title: 'সদস্য অপসারণ',
            text: `আপনি কি নিশ্চিতভাবে ${memberName}-কে আপনার ফ্যামিলি সার্কেল থেকে মুছে ফেলতে চান?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'হ্যাঁ, মুছে ফেলুন',
            cancelButtonText: 'বাতিল',
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280'
        }).then(result => {
            if (result.isConfirmed) {
                axios.delete("{{ url('/family/members') }}/" + connId)
                    .then(res => {
                        if (res.data.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'অপসারিত',
                                text: res.data.message,
                                timer: 1400,
                                showConfirmButton: false
                            });
                            window.loadFamilyMembers();
                        } else {
                            Swal.fire({ icon: 'error', text: res.data.message, confirmButtonColor: '#ef4444' });
                        }
                    })
                    .catch(err => {
                        const msg = err.response?.data?.message || 'মুছে ফেলা সম্ভব হয়নি!';
                        Swal.fire({ icon: 'error', text: msg, confirmButtonColor: '#ef4444' });
                    });
            }
        });
    };

    function initProfileView() {
        window.loadFamilyMembers();

        const form = document.getElementById('profileUpdateForm');
        if (form && !form.dataset.bound) {
            form.dataset.bound = 'true';
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = document.getElementById('saveBtn');
                const original = btn ? btn.innerHTML : '';
                if (btn) {
                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> সেভ হচ্ছে...';
                    btn.disabled = true;
                }

                const formData = new FormData(form);
                axios.post("{{ route('profile.update') }}", formData)
                    .then(res => {
                        if (btn) {
                            btn.innerHTML = original;
                            btn.disabled = false;
                        }
                        if (res.data.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'সফল!',
                                text: res.data.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => location.reload());
                        } else {
                            Swal.fire({ icon: 'error', text: res.data.message, confirmButtonColor: '#ef4444' });
                        }
                    })
                    .catch(err => {
                        if (btn) {
                            btn.innerHTML = original;
                            btn.disabled = false;
                        }
                        Swal.fire({ icon: 'error', text: 'আপডেট ব্যর্থ হয়েছে!', confirmButtonColor: '#ef4444' });
                    });
            });
        }
    }

    window.confirmDeleteAccount = function() {
        const lang = localStorage.getItem('app_lang') || 'bn';
        const isEn = lang === 'en';
        Swal.fire({
            icon: 'warning',
            title: isEn ? 'Delete Account Permanently?' : 'অ্যাকাউন্ট স্থায়ীভাবে মুছে ফেলবেন?',
            text: isEn
                ? 'Your profile, blood donor listing, Family Circle links, and SOS history will be permanently deleted.'
                : 'আপনার প্রোফাইল, রক্তদাতা তথ্য, Family Circle এবং SOS হিস্ট্রি স্থায়ীভাবে মুছে যাবে।',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: isEn ? 'Yes, Delete My Account' : 'হ্যাঁ, মুছে ফেলুন',
            cancelButtonText: isEn ? 'Cancel' : 'বাতিল করুন'
        }).then((result) => {
            if (!result.isConfirmed) return;
            axios.delete("{{ route('profile.delete') }}", {
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' }
            }).then((res) => {
                if (res.data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: isEn ? 'Deleted' : 'মুছে ফেলা হয়েছে',
                        text: res.data.message,
                        timer: 1400,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.replace(res.data.redirect || '/');
                    });
                } else {
                    Swal.fire({ icon: 'error', text: res.data.message || 'Error', confirmButtonColor: '#ef4444' });
                }
            }).catch(() => {
                Swal.fire({ icon: 'error', text: isEn ? 'Failed to delete account.' : 'অ্যাকাউন্ট মুছে ফেলা যায়নি।', confirmButtonColor: '#ef4444' });
            });
        });
    };

    document.removeEventListener('turbo:load', initProfileView);
    document.addEventListener('turbo:load', initProfileView);
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        initProfileView();
    } else {
        document.addEventListener('DOMContentLoaded', initProfileView);
    }
</script>
@endsection