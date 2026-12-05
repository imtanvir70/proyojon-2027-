@extends('frontend.master')
@section('title', $titleEn . ' - Proyojon')

@section('css')
<style>
    .family-shell {
        max-width: 600px;
        margin: 0 auto;
    }
    @media (min-width: 992px) {
        .family-shell {
            max-width: 1040px;
        }
        .family-desktop-grid {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 20px;
            align-items: start;
        }
        .family-desktop-left {
            position: sticky;
            top: 86px;
        }
    }

    .top-back-btn {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.06);
        display: flex;
        justify-content: center;
        align-items: center;
        color: #0f172a;
        text-decoration: none;
        transition: 0.2s;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.04);
    }
    [data-theme="dark"] .top-back-btn {
        background: #1c1c1e;
        color: #f8fafc;
        border-color: rgba(255, 255, 255, 0.08);
    }

    .family-hero-card {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
        border-radius: 20px;
        padding: 16px;
        color: #ffffff;
        box-shadow: 0 10px 24px rgba(220, 38, 38, 0.2);
    }
    .family-hero-card::before {
        content: '';
        position: absolute;
        top: -40px;
        right: -30px;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        pointer-events: none;
    }
    [data-theme="dark"] .family-hero-card {
        background: linear-gradient(135deg, #b91c1c 0%, #450a0a 100%);
        box-shadow: 0 12px 26px rgba(0, 0, 0, 0.45);
    }

    .family-card {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 18px;
        padding: 14px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
    }
    [data-theme="dark"] .family-card {
        background: #151922;
        border-color: rgba(255, 255, 255, 0.08);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    }

    .family-section-title {
        font-size: 0.84rem;
        font-weight: 800;
        color: #0f172a;
    }
    [data-theme="dark"] .family-section-title {
        color: #f1f5f9;
    }

    .family-invite-box {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.05) 0%, rgba(239, 68, 68, 0.02) 100%);
        border: 1px solid rgba(220, 38, 38, 0.14);
        border-radius: 14px;
        padding: 12px;
    }
    [data-theme="dark"] .family-invite-box {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.12) 0%, rgba(21, 25, 34, 0.9) 100%);
        border-color: rgba(248, 113, 113, 0.22);
    }

    .invite-display-box,
    .family-member-row {
        background: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.08);
    }
    .family-member-row {
        padding: 10px 12px;
        border-radius: 12px;
    }
    [data-theme="dark"] .invite-display-box,
    [data-theme="dark"] .family-member-row {
        background: #1d222e;
        border-color: rgba(255, 255, 255, 0.08);
    }

    .qr-preview-box {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 14px;
        padding: 10px;
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
    }
    .qr-preview-box img {
        width: 132px;
        height: 132px;
        border-radius: 8px;
        display: block;
    }

    .family-join-pill {
        display: flex;
        align-items: center;
        gap: 6px;
        background: #f8fafc;
        border: 1.5px solid rgba(15, 23, 42, 0.09);
        border-radius: 999px;
        padding: 3px 3px 3px 14px;
    }
    .family-join-pill input {
        border: none;
        background: transparent;
        outline: none;
        flex: 1;
        min-width: 0;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.6px;
        color: #0f172a;
        text-transform: uppercase;
    }
    [data-theme="dark"] .family-join-pill {
        background: #1d222e;
        border-color: rgba(255, 255, 255, 0.09);
    }
    [data-theme="dark"] .family-join-pill input {
        color: #f8fafc;
    }

    .btn-qr-scan-trigger {
        background: rgba(220, 38, 38, 0.08);
        color: #dc2626;
        border: 1px solid rgba(220, 38, 38, 0.2);
        border-radius: 12px;
        padding: 9px 12px;
        font-size: 0.78rem;
        font-weight: 700;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        transition: 0.18s ease;
    }
    .btn-qr-scan-trigger:active {
        transform: scale(0.98);
    }
    [data-theme="dark"] .btn-qr-scan-trigger {
        background: rgba(239, 68, 68, 0.16);
        border-color: rgba(248, 113, 113, 0.28);
        color: #f87171;
    }

    .family-empty-box {
        background: #f8fafc;
        border: 1px dashed rgba(15, 23, 42, 0.12);
        border-radius: 14px;
        padding: 16px 12px;
        text-align: center;
    }
    [data-theme="dark"] .family-empty-box {
        background: #1d222e;
        border-color: rgba(255, 255, 255, 0.09);
    }

    #qrReaderViewport {
        width: 100%;
        border-radius: 16px;
        overflow: hidden;
        background: #0f172a;
        min-height: 240px;
    }
    #qrReaderViewport video {
        border-radius: 16px;
        object-fit: cover;
    }
</style>
@endsection

@section('header')
<div class="d-flex align-items-center justify-content-between w-100">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ url('/') }}" class="top-back-btn">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h6 class="mb-0 fw-bold lang" style="font-size: 0.92rem;" data-en="Family Circle & SOS" data-bn="ফ্যামিলি সার্কেল ও SOS">ফ্যামিলি সার্কেল ও SOS</h6>
    </div>
</div>
@endsection

@section('content')
<div class="site-main-container inner-page-container py-3 py-lg-4">
    <div class="family-shell">
        <div class="d-none d-lg-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-main mb-1 lang" data-en="Family Circle & Emergency SOS" data-bn="ফ্যামিলি সার্কেল ও জরুরি SOS">ফ্যামিলি সার্কেল ও জরুরি SOS</h4>
                <p class="text-sub small mb-0 lang" data-en="Connect via 8-digit invite code or QR scanner" data-bn="ইনভাইট কোড অথবা QR স্ক্যান করে পরিবারের সর্বোচ্চ ৬ জন সদস্যকে যুক্ত করুন">ইনভাইট কোড অথবা QR স্ক্যান করে পরিবারের সর্বোচ্চ ৬ জন সদস্যকে যুক্ত করুন</p>
            </div>
            <a href="{{ route('profile') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-2 fw-semibold">
                <i class="fa-regular fa-user me-1"></i>
                <span class="lang" data-en="My Profile" data-bn="আমার প্রোফাইল">আমার প্রোফাইল</span>
            </a>
        </div>

        <div class="family-desktop-grid">
            <div class="family-desktop-left">
                <div class="family-hero-card mb-3">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2 position-relative" style="z-index: 1;">
                        <span class="badge rounded-pill px-2 py-1 fw-bold" style="background: rgba(255,255,255,0.2); font-size: 0.68rem;">
                            <i class="fa-solid fa-shield-heart me-1"></i> ফ্যামিলি সুরক্ষা বলয়
                        </span>
                        <span class="badge rounded-pill px-2 py-1 fw-bold" id="familyCountBadge" style="background: rgba(255,255,255,0.94); color: #dc2626; font-size: 0.72rem;">
                            ০ / ৬ জন
                        </span>
                    </div>
                    <h5 class="fw-bold text-white mb-1 position-relative" style="z-index: 1; font-size: 1.05rem;">ফ্যামিলি সার্কেল</h5>
                    <p class="mb-0 opacity-75 position-relative" style="z-index: 1; font-size: 0.75rem; line-height: 1.55;">
                        জরুরি SOS ট্রিগার করলে যুক্ত থাকা পরিবারের সদস্যদের কাছে তাৎক্ষণিক অ্যালার্ট ও লাইভ অবস্থান পৌঁছে যাবে।
                    </p>
                </div>

                <div class="family-card mb-3">
                    <div class="family-section-title mb-2">
                        <i class="fa-solid fa-user-plus text-danger me-1"></i> অন্যের সার্কেলে যুক্ত হোন
                    </div>
                    <form id="joinFamilyForm" onsubmit="handleJoinFamily(event)" class="family-join-pill mb-2">
                        <input type="text" id="joinInviteCode" placeholder="কোড লিখুন (AB12CD34)" maxlength="8" required>
                        <button type="submit" class="btn btn-dark rounded-pill px-3 py-1 fw-bold text-nowrap flex-shrink-0" id="btnJoinFamily" style="font-size: 0.76rem; min-height: 32px;">
                            যুক্ত হোন
                        </button>
                    </form>
                    <button type="button" id="openQrScannerBtn" class="btn-qr-scan-trigger">
                        <i class="fa-solid fa-qrcode"></i>
                        <span>QR স্ক্যান করে যুক্ত হোন</span>
                    </button>
                </div>
            </div>

            <div class="family-desktop-right">
                <div class="family-card mb-3">
                    <div class="family-invite-box">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                            <span class="family-section-title"><i class="fa-solid fa-key text-danger me-1"></i> আপনার ইনভাইট কোড ও QR</span>
                            <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-2 py-1 fw-bold text-nowrap" id="btnGenInvite" onclick="generateFamilyInvite()" style="font-size: 0.72rem;">
                                <i class="fa-solid fa-arrows-rotate me-1"></i> নতুন কোড
                            </button>
                        </div>
                        <div class="invite-display-box d-flex align-items-center justify-content-between gap-2 p-2 px-3 rounded-3">
                            <span class="fw-semibold text-sub text-nowrap" id="inviteCodeText" style="font-size: 0.78rem;">লোডিং...</span>
                            <button type="button" class="btn btn-sm btn-danger rounded-pill px-3 py-1 fw-bold text-nowrap flex-shrink-0" id="btnCopyInvite" onclick="copyFamilyInviteLink()" style="font-size: 0.74rem; min-height: 30px;">
                                <i class="fa-solid fa-copy me-1"></i> কপি লিঙ্ক
                            </button>
                        </div>
                        <div id="inviteQrWrapper" class="text-center mt-3 d-none">
                            <div class="qr-preview-box shadow-2xs">
                                <img id="inviteQrImage" src="" alt="Family Invite QR Code" loading="lazy">
                                <span class="text-muted fw-semibold" style="font-size: 0.68rem;">স্ক্যান করে সরাসরি সার্কেলে যুক্ত হোন</span>
                            </div>
                        </div>
                        <div class="text-sub mt-2" style="font-size: 0.7rem;">মেয়াদ ২৪ ঘণ্টা • কোড বা QR-এর মাধ্যমে সর্বোচ্চ ৬ জন যুক্ত হতে পারবেন</div>
                    </div>
                </div>

                <div class="family-card">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="family-section-title">সংযুক্ত সদস্যবৃন্দ</span>
                        <button type="button" onclick="loadFamilyMembers()" class="btn btn-link btn-sm text-decoration-none text-sub p-0" title="রিফ্রেশ">
                            <i class="fa-solid fa-arrows-rotate" style="font-size: 0.82rem;"></i>
                        </button>
                    </div>
                    <div id="familyMembersList" class="d-flex flex-column gap-2">
                        <div class="family-empty-box text-sub" style="font-size: 0.78rem;">
                            <i class="fa-solid fa-spinner fa-spin me-1"></i> লোড হচ্ছে...
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modals')
<div class="modal fade" id="qrScannerModal" tabindex="-1" aria-labelledby="qrScannerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
            <div class="modal-header border-0 pb-1">
                <h6 class="modal-title fw-bold" id="qrScannerModalLabel">
                    <i class="fa-solid fa-qrcode text-danger me-1"></i> ফ্যামিলি QR স্ক্যানার
                </h6>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-2">
                <div id="qrReaderViewport" class="mb-3"></div>
                <div id="qrScannerStatus" class="text-center text-sub mb-3" style="font-size: 0.76rem;">
                    ক্যামেরার সামনে পরিবারের সদস্যের ইনভাইট QR কোড ধরুন
                </div>
                <div class="text-center">
                    <label for="qrFileInput" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.76rem; cursor: pointer;">
                        <i class="fa-regular fa-image me-1"></i> গ্যালারি থেকে QR ছবি বাছুন
                    </label>
                    <input type="file" id="qrFileInput" accept="image/*" class="d-none">
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js" defer></script>
<script>
    window.currentFamilyInviteUrl = '';
    window.familyQrScanner = null;

    function updateInviteDisplay(code, url) {
        const codeTextEl = document.getElementById('inviteCodeText');
        const qrWrapper = document.getElementById('inviteQrWrapper');
        const qrImg = document.getElementById('inviteQrImage');

        if (code && url) {
            if (codeTextEl) {
                codeTextEl.textContent = code;
                codeTextEl.className = 'fw-bold font-monospace text-danger text-nowrap';
                codeTextEl.style.fontSize = '1.05rem';
            }
            window.currentFamilyInviteUrl = url;
            if (qrWrapper && qrImg) {
                qrImg.src = 'https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=' + encodeURIComponent(url);
                qrWrapper.classList.remove('d-none');
            }
        } else {
            if (codeTextEl) {
                codeTextEl.textContent = 'কোনো সক্রিয় কোড নেই';
                codeTextEl.className = 'fw-semibold text-sub text-nowrap';
                codeTextEl.style.fontSize = '0.78rem';
            }
            window.currentFamilyInviteUrl = '';
            if (qrWrapper) qrWrapper.classList.add('d-none');
        }
    }

    window.loadFamilyMembers = function() {
        const listEl = document.getElementById('familyMembersList');
        const badgeEl = document.getElementById('familyCountBadge');
        if (!listEl) return;

        axios.get("{{ route('family.members') }}", {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => {
            if (res.data.success === true || res.data.status === 'success') {
                if (badgeEl) {
                    badgeEl.textContent = `${res.data.count} / ${res.data.max_limit} জন`;
                }
                if (res.data.active_invite) {
                    updateInviteDisplay(res.data.active_invite.invite_code, res.data.active_invite.invite_url);
                } else {
                    updateInviteDisplay('', '');
                }

                if (!res.data.members || res.data.members.length === 0) {
                    listEl.innerHTML = '<div class="family-empty-box"><div class="fw-bold text-main mb-1" style="font-size: 0.8rem;">এখনো কোনো সদস্য যুক্ত হননি</div><div class="text-sub" style="font-size: 0.72rem;">ইনভাইট কোড বা QR শেয়ার করে পরিবারের সদস্যদের যুক্ত করুন।</div></div>';
                } else {
                    let html = '';
                    res.data.members.forEach(member => {
                        const avatar = member.avatar || `https://ui-avatars.com/api/?name=${encodeURIComponent(member.name)}&background=random`;
                        const safeName = String(member.name || '').replace(/'/g, "\\'");
                        html += `
                            <div class="family-member-row d-flex align-items-center justify-content-between gap-2">
                                <div class="d-flex align-items-center gap-2 min-w-0">
                                    <img src="${avatar}" alt="${member.name}" class="rounded-circle flex-shrink-0" style="width: 34px; height: 34px; object-fit: cover;">
                                    <div class="min-w-0">
                                        <div class="fw-bold text-main text-truncate" style="font-size: 0.8rem;">${member.name}</div>
                                        <div class="text-sub text-truncate" style="font-size: 0.7rem;">${member.phone || member.email || 'কানেক্টেড'}</div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-2 py-1 text-nowrap flex-shrink-0" style="font-size: 0.7rem;" onclick="removeFamilyMember(${member.connection_id}, '${safeName}')">
                                    বাদ দিন
                                </button>
                            </div>
                        `;
                    });
                    listEl.innerHTML = html;
                }
            }
        })
        .catch(() => {
            if (listEl) listEl.innerHTML = '<div class="text-center text-danger py-2" style="font-size: 0.78rem;">তথ্য লোড করা যায়নি।</div>';
        });
    };

    window.generateFamilyInvite = function() {
        const btn = document.getElementById('btnGenInvite');
        const original = btn ? btn.innerHTML : '';
        if (btn) { btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>'; btn.disabled = true; }

        axios.post("{{ route('family.invite') }}")
            .then(res => {
                if (btn) { btn.innerHTML = original; btn.disabled = false; }
                if (res.data.success === true || res.data.status === 'success') {
                    updateInviteDisplay(res.data.invite_code, res.data.invite_url);
                    Swal.fire({ icon: 'success', title: 'নতুন কোড ও QR তৈরি হয়েছে!', text: `কোড: ${res.data.invite_code}`, confirmButtonColor: '#ef4444' });
                } else {
                    Swal.fire({ icon: 'warning', text: res.data.message, confirmButtonColor: '#ef4444' });
                }
            })
            .catch(err => {
                if (btn) { btn.innerHTML = original; btn.disabled = false; }
                Swal.fire({ icon: 'error', text: err.response?.data?.message || 'সমস্যা হয়েছে!', confirmButtonColor: '#ef4444' });
            });
    };

    window.copyFamilyInviteLink = function() {
        if (!window.currentFamilyInviteUrl) {
            window.generateFamilyInvite();
            return;
        }
        navigator.clipboard.writeText(window.currentFamilyInviteUrl)
            .then(() => Swal.fire({ icon: 'success', title: 'কপি হয়েছে!', timer: 1300, showConfirmButton: false }))
            .catch(() => Swal.fire({ icon: 'info', title: 'ইনভাইট কোড', text: document.getElementById('inviteCodeText')?.textContent, confirmButtonColor: '#ef4444' }));
    };

    function submitJoinCode(code) {
        const btn = document.getElementById('btnJoinFamily');
        const input = document.getElementById('joinInviteCode');
        const original = btn ? btn.innerHTML : '';
        if (btn) { btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>'; btn.disabled = true; }

        axios.post("{{ route('family.accept') }}", { invite_code: code })
            .then(res => {
                if (btn) { btn.innerHTML = original; btn.disabled = false; }
                if (res.data.success === true || res.data.status === 'success') {
                    if (input) input.value = '';
                    Swal.fire({ icon: 'success', title: 'অভিনন্দন!', text: res.data.message, confirmButtonColor: '#ef4444' });
                    window.loadFamilyMembers();
                } else {
                    Swal.fire({ icon: 'warning', text: res.data.message, confirmButtonColor: '#ef4444' });
                }
            })
            .catch(err => {
                if (btn) { btn.innerHTML = original; btn.disabled = false; }
                Swal.fire({ icon: 'error', text: err.response?.data?.message || 'সার্ভার সমস্যা!', confirmButtonColor: '#ef4444' });
            });
    }

    window.handleJoinFamily = function(e) {
        e.preventDefault();
        const input = document.getElementById('joinInviteCode');
        const code = input ? input.value.trim().toUpperCase() : '';
        if (code) submitJoinCode(code);
    };

    window.removeFamilyMember = function(connId, memberName) {
        Swal.fire({
            title: 'সদস্য অপসারণ',
            text: `আপনি কি নিশ্চিতভাবে ${memberName}-কে সরাতে চান?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'হ্যাঁ, সরান',
            cancelButtonText: 'বাতিল',
            confirmButtonColor: '#ef4444'
        }).then(result => {
            if (!result.isConfirmed) return;
            axios.delete("{{ url('/family/members') }}/" + connId)
                .then(res => {
                    if (res.data.success === true || res.data.status === 'success') {
                        Swal.fire({ icon: 'success', title: 'অপসারিত', timer: 1200, showConfirmButton: false });
                        window.loadFamilyMembers();
                    } else {
                        Swal.fire({ icon: 'error', text: res.data.message, confirmButtonColor: '#ef4444' });
                    }
                })
                .catch(() => Swal.fire({ icon: 'error', text: 'মুছে ফেলা সম্ভব হয়নি!', confirmButtonColor: '#ef4444' }));
        });
    };

    function extractInviteCode(text) {
        if (!text) return null;
        const trimmed = String(text).trim();
        const urlMatch = trimmed.match(/\/family\/join\/([A-Za-z0-9]{6,12})/i);
        if (urlMatch) return urlMatch[1].toUpperCase();
        const rawMatch = trimmed.match(/^([A-Za-z0-9]{8})$/);
        return rawMatch ? rawMatch[1].toUpperCase() : null;
    }

    function stopQrScanner() {
        if (window.familyQrScanner) {
            const scanner = window.familyQrScanner;
            window.familyQrScanner = null;
            if (scanner.isScanning) {
                scanner.stop().then(() => scanner.clear()).catch(() => {});
            } else {
                try { scanner.clear(); } catch (e) {}
            }
        }
    }

    function initFamilyPage() {
        window.loadFamilyMembers();

        const openQrBtn = document.getElementById('openQrScannerBtn');
        const qrModalEl = document.getElementById('qrScannerModal');
        const qrStatusEl = document.getElementById('qrScannerStatus');
        const qrFileInput = document.getElementById('qrFileInput');

        if (openQrBtn && qrModalEl && !openQrBtn.dataset.bound) {
            openQrBtn.dataset.bound = 'true';

            openQrBtn.addEventListener('click', function () {
                const modal = window.bootstrap.Modal.getOrCreateInstance(qrModalEl);
                modal.show();
            });

            qrModalEl.addEventListener('shown.bs.modal', function () {
                if (typeof Html5Qrcode === 'undefined') {
                    if (qrStatusEl) qrStatusEl.textContent = 'QR স্ক্যানার লোড হচ্ছে, অনুগ্রহ করে গ্যালারি থেকে ছবি বাছুন অথবা একটু পর চেষ্টা করুন।';
                    return;
                }
                stopQrScanner();
                window.familyQrScanner = new Html5Qrcode('qrReaderViewport');
                if (qrStatusEl) qrStatusEl.textContent = 'ক্যামেরা চালু হচ্ছে...';

                window.familyQrScanner.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 210, height: 210 } },
                    (decodedText) => {
                        const code = extractInviteCode(decodedText);
                        if (code) {
                            stopQrScanner();
                            window.bootstrap.Modal.getInstance(qrModalEl)?.hide();
                            const input = document.getElementById('joinInviteCode');
                            if (input) input.value = code;
                            submitJoinCode(code);
                        } else if (qrStatusEl) {
                            qrStatusEl.textContent = 'সঠিক ফ্যামিলি ইনভাইট QR নয়। আবার চেষ্টা করুন।';
                        }
                    }
                ).then(() => {
                    if (qrStatusEl) qrStatusEl.textContent = 'ক্যামেরার সামনে ফ্যামিলি ইনভাইট QR ধরুন';
                }).catch(() => {
                    if (qrStatusEl) qrStatusEl.textContent = 'ক্যামেরা অ্যাক্সেস পাওয়া যায়নি। নিচ থেকে QR ছবি আপলোড করুন।';
                });
            });

            qrModalEl.addEventListener('hidden.bs.modal', function () {
                stopQrScanner();
            });
        }

        if (qrFileInput && !qrFileInput.dataset.bound) {
            qrFileInput.dataset.bound = 'true';
            qrFileInput.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file || typeof Html5Qrcode === 'undefined') return;
                stopQrScanner();
                const fileScanner = new Html5Qrcode('qrReaderViewport');
                fileScanner.scanFile(file, true)
                    .then(decodedText => {
                        const code = extractInviteCode(decodedText);
                        if (code) {
                            window.bootstrap.Modal.getInstance(qrModalEl)?.hide();
                            const input = document.getElementById('joinInviteCode');
                            if (input) input.value = code;
                            submitJoinCode(code);
                        } else {
                            Swal.fire({ icon: 'warning', text: 'এই ছবিতে বৈধ ফ্যামিলি ইনভাইট QR পাওয়া যায়নি।' });
                        }
                    })
                    .catch(() => {
                        Swal.fire({ icon: 'error', text: 'QR কোড পড়া যায়নি, পরিষ্কার ছবি ব্যবহার করুন।' });
                    });
            });
        }
    }

    document.removeEventListener('turbo:load', initFamilyPage);
    document.addEventListener('turbo:load', initFamilyPage);
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        initFamilyPage();
    } else {
        document.addEventListener('DOMContentLoaded', initFamilyPage);
    }
</script>
@endsection
