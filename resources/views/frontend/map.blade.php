@extends('frontend.master')
@section('title', 'লাইভ ম্যাপ (Live Map) | Proyojon')

@section('css')
<style>
    .live-map-shell {
        width: 100%;
    }
    @media (min-width: 992px) {
        .live-map-shell {
            display: grid;
            grid-template-columns: 340px 1fr;
            gap: 16px;
            height: calc(100dvh - 104px);
            min-height: 560px;
        }
        .map-desktop-sidebar {
            background: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 22px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            height: 100%;
            overflow: hidden;
            box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.08);
        }
        [data-theme="dark"] .map-desktop-sidebar {
            background: #151922;
            border-color: rgba(255, 255, 255, 0.08);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.4);
        }
        .map-desktop-header,
        .map-desktop-search,
        .map-desktop-filters {
            flex-shrink: 0;
        }
        .map-desktop-filters {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 6px;
        }
        .map-desktop-filters .map-layer-pill {
            width: 100%;
            justify-content: flex-start;
            height: 32px;
            padding: 0 10px;
            font-size: 0.74rem;
            box-shadow: none;
        }
        .map-desktop-results {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding-right: 2px;
        }
        .map-desktop-result-item {
            background: #f8fafc;
            border: 1px solid rgba(15, 23, 42, 0.06);
            border-radius: 14px;
            padding: 10px 12px;
            cursor: pointer;
            transition: border-color 0.16s ease, background-color 0.16s ease;
        }
        .map-desktop-result-item:hover {
            border-color: rgba(220, 38, 38, 0.35);
            background: #fff5f5;
        }
        [data-theme="dark"] .map-desktop-result-item {
            background: #1d222e;
            border-color: rgba(255, 255, 255, 0.06);
        }
        [data-theme="dark"] .map-desktop-result-item:hover {
            border-color: rgba(248, 113, 113, 0.4);
            background: rgba(239, 68, 68, 0.12);
        }
        .live-map-viewport {
            height: 100% !important;
        }
        .map-floating-top {
            display: none !important;
        }
    }

    .live-map-viewport {
        position: relative;
        width: 100%;
        height: calc(100dvh - 110px);
        min-height: 520px;
        border-radius: 22px;
        overflow: hidden;
        border: 1px solid rgba(15, 23, 42, 0.08);
        background: #e2e8f0;
        box-shadow: 0 12px 36px -12px rgba(15, 23, 42, 0.14);
    }
    [data-theme="dark"] .live-map-viewport {
        background: #0f172a;
        border-color: rgba(255, 255, 255, 0.08);
        box-shadow: 0 16px 42px rgba(0, 0, 0, 0.5);
    }
    #globalLiveLeafletMap {
        width: 100%;
        height: 100%;
        z-index: 1;
    }
    [data-theme="dark"] #globalLiveLeafletMap .leaflet-tile {
        filter: invert(92%) hue-rotate(180deg) brightness(95%) contrast(88%);
    }

    .map-floating-top {
        position: absolute;
        top: 14px;
        left: 14px;
        right: 14px;
        z-index: 450;
        pointer-events: none;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .map-floating-top > * {
        pointer-events: auto;
    }
    .map-search-glass {
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 999px;
        height: 44px;
        padding: 0 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 8px 24px -6px rgba(15, 23, 42, 0.14);
        max-width: 440px;
        width: 100%;
    }
    [data-theme="dark"] .map-search-glass {
        background: rgba(21, 25, 34, 0.9);
        border-color: rgba(255, 255, 255, 0.1);
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.45);
    }
    .map-search-glass input {
        border: 0;
        background: transparent;
        outline: none;
        width: 100%;
        font-size: 0.85rem;
        font-weight: 600;
        color: #0f172a;
    }
    [data-theme="dark"] .map-search-glass input {
        color: #f8fafc;
    }
    .map-count-pill {
        background: rgba(15, 23, 42, 0.06);
        color: #334155;
        font-size: 0.72rem;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 999px;
        white-space: nowrap;
        flex-shrink: 0;
    }
    [data-theme="dark"] .map-count-pill {
        background: rgba(255, 255, 255, 0.1);
        color: #e2e8f0;
    }

    .map-layer-bar {
        display: flex;
        align-items: center;
        gap: 7px;
        overflow-x: auto;
        scrollbar-width: none;
        -webkit-overflow-scrolling: touch;
        padding: 2px 2px 6px 2px;
    }
    .map-layer-bar::-webkit-scrollbar {
        display: none;
    }
    .map-layer-pill {
        height: 34px;
        padding: 0 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(15, 23, 42, 0.08);
        color: #1e293b;
        font-size: 0.76rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        flex-shrink: 0;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
        transition: all 0.16s ease;
    }
    .map-layer-pill.active {
        background: #0f172a;
        border-color: #0f172a;
        color: #ffffff;
    }
    [data-theme="dark"] .map-layer-pill {
        background: rgba(21, 25, 34, 0.9);
        border-color: rgba(255, 255, 255, 0.1);
        color: #e2e8f0;
    }
    [data-theme="dark"] .map-layer-pill.active {
        background: #ef4444;
        border-color: #ef4444;
        color: #ffffff;
    }

    .map-floating-controls {
        position: absolute;
        right: 14px;
        bottom: 20px;
        z-index: 450;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .map-fab-ctrl {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(15, 23, 42, 0.08);
        color: #0f172a;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.14);
        cursor: pointer;
        transition: transform 0.16s ease, background 0.16s ease;
    }
    .map-fab-ctrl:hover {
        transform: scale(1.06);
        background: #ffffff;
    }
    .map-fab-ctrl.is-gps {
        color: #2563eb;
    }
    [data-theme="dark"] .map-fab-ctrl {
        background: rgba(21, 25, 34, 0.92);
        border-color: rgba(255, 255, 255, 0.1);
        color: #f8fafc;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.45);
    }
    [data-theme="dark"] .map-fab-ctrl.is-gps {
        color: #60a5fa;
    }

    .map-preview-card {
        position: absolute;
        left: 14px;
        bottom: 18px;
        z-index: 460;
        width: 340px;
        max-width: calc(100% - 76px);
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 18px;
        padding: 14px 16px;
        box-shadow: 0 14px 36px rgba(15, 23, 42, 0.18);
        transform: translateY(130%);
        opacity: 0;
        pointer-events: none;
        transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease;
    }
    .map-preview-card.is-open {
        transform: translateY(0);
        opacity: 1;
        pointer-events: auto;
    }
    [data-theme="dark"] .map-preview-card {
        background: rgba(21, 25, 34, 0.95);
        border-color: rgba(255, 255, 255, 0.1);
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.6);
    }

    .custom-live-pin {
        background: transparent;
        border: none;
    }
    .leaflet-top.leaflet-left {
        top: 112px;
        left: 6px;
    }
    .leaflet-control-zoom a {
        border-radius: 10px !important;
        margin-bottom: 4px !important;
        border: 1px solid rgba(15, 23, 42, 0.08) !important;
    }

    @media (max-width: 991.98px) {
        .inner-page-container:has(.live-map-shell) {
            padding: 6px !important;
            overflow: hidden !important;
        }
        .live-map-shell {
            height: 100%;
        }
        .live-map-viewport {
            height: 100% !important;
            min-height: 0 !important;
            border-radius: 20px;
        }
        .map-floating-top {
            top: 8px;
            left: 8px;
            right: 8px;
            gap: 6px;
        }
        .map-search-glass {
            height: 38px;
            padding: 0 12px;
            max-width: 100%;
        }
        .map-layer-pill {
            height: 30px;
            padding: 0 10px;
            font-size: 0.72rem;
        }
        .leaflet-top.leaflet-left {
            display: none !important;
        }
        .map-floating-controls {
            right: 10px;
            bottom: 12px;
            gap: 6px;
        }
        .map-fab-ctrl {
            width: 40px;
            height: 40px;
            font-size: 0.92rem;
        }
        .map-preview-card {
            left: 10px;
            right: 58px;
            bottom: 12px;
            width: auto;
            max-width: none;
            padding: 12px 14px;
        }
    }
</style>
@endsection

@section('content')
<div class="site-main-container inner-page-container py-1 py-lg-3">
    <div class="live-map-shell">
        <aside class="map-desktop-sidebar d-none d-lg-flex">
            <div class="map-desktop-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary" style="width: 34px; height: 34px;">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </span>
                    <div>
                        <h6 class="fw-bold text-main mb-0">লাইভ ইমার্জেন্সি ম্যাপ</h6>
                        <small class="text-sub" style="font-size: 0.72rem;">নিকটস্থ সেবা ও লাইভ সতর্কতা</small>
                    </div>
                </div>
                <span class="map-count-pill" id="desktopMapVisibleCount">{{ $counts['all'] ?? 0 }}টি</span>
            </div>

            <div class="map-search-glass map-desktop-search" style="max-width: 100%; box-shadow: none;">
                <i class="fa-solid fa-magnifying-glass text-muted flex-shrink-0"></i>
                <input type="text" id="desktopMapSearchInput" placeholder="হাসপাতাল, থানা বা এলাকা খুঁজুন...">
                <button type="button" id="clearDesktopMapSearch" class="btn btn-sm p-0 border-0 text-muted" style="display: none;">
                    <i class="fa-solid fa-circle-xmark"></i>
                </button>
            </div>

            <div class="map-desktop-filters">
                <button type="button" class="map-layer-pill active" data-layer="all"><span>সব ({{ $counts['all'] ?? 0 }})</span></button>
                <button type="button" class="map-layer-pill" data-layer="hospital"><i class="fa-solid fa-hospital text-info"></i><span>হাসপাতাল ({{ $counts['hospital'] ?? 0 }})</span></button>
                <button type="button" class="map-layer-pill" data-layer="police"><i class="fa-solid fa-building-shield text-warning"></i><span>পুলিশ ({{ $counts['police'] ?? 0 }})</span></button>
                <button type="button" class="map-layer-pill" data-layer="fire_service"><i class="fa-solid fa-fire-extinguisher text-danger"></i><span>ফায়ার ({{ $counts['fire_service'] ?? 0 }})</span></button>
                <button type="button" class="map-layer-pill" data-layer="ambulance"><i class="fa-solid fa-truck-medical text-primary"></i><span>অ্যাম্বুলেন্স ({{ $counts['ambulance'] ?? 0 }})</span></button>
                <button type="button" class="map-layer-pill" data-layer="pharmacy"><i class="fa-solid fa-prescription-bottle-medical text-success"></i><span>ফার্মেসি ({{ $counts['pharmacy'] ?? 0 }})</span></button>
                <button type="button" class="map-layer-pill" data-layer="traffic"><i class="fa-solid fa-traffic-light text-warning"></i><span>ট্রাফিক ({{ $counts['traffic'] ?? 0 }})</span></button>
                <button type="button" class="map-layer-pill" data-layer="missing"><i class="fa-solid fa-bullhorn text-danger"></i><span>সন্ধান ({{ $counts['missing'] ?? 0 }})</span></button>
            </div>

            <div class="map-desktop-results" id="desktopMapResultsList"></div>
        </aside>

        <div class="live-map-viewport">
        <div class="map-floating-top">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div class="map-search-glass">
                    <i class="fa-solid fa-magnifying-glass text-muted flex-shrink-0"></i>
                    <input type="text" id="liveMapSearchInput" placeholder="হাসপাতাল, থানা বা এলাকা খুঁজুন...">
                    <button type="button" id="clearLiveMapSearch" class="btn btn-sm p-0 border-0 text-muted" style="display: none;">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </button>
                    <span class="map-count-pill" id="liveMapVisibleCount">{{ $counts['all'] ?? 0 }}টি</span>
                </div>
            </div>

            <div class="map-layer-bar" id="liveMapLayerBar">
                <button type="button" class="map-layer-pill active" data-layer="all">
                    <span>সব ({{ $counts['all'] ?? 0 }})</span>
                </button>
                <button type="button" class="map-layer-pill" data-layer="hospital">
                    <i class="fa-solid fa-hospital text-info"></i>
                    <span>হাসপাতাল ({{ $counts['hospital'] ?? 0 }})</span>
                </button>
                <button type="button" class="map-layer-pill" data-layer="police">
                    <i class="fa-solid fa-building-shield text-warning"></i>
                    <span>পুলিশ ({{ $counts['police'] ?? 0 }})</span>
                </button>
                <button type="button" class="map-layer-pill" data-layer="fire_service">
                    <i class="fa-solid fa-fire-extinguisher text-danger"></i>
                    <span>ফায়ার ({{ $counts['fire_service'] ?? 0 }})</span>
                </button>
                <button type="button" class="map-layer-pill" data-layer="ambulance">
                    <i class="fa-solid fa-truck-medical text-primary"></i>
                    <span>অ্যাম্বুলেন্স ({{ $counts['ambulance'] ?? 0 }})</span>
                </button>
                <button type="button" class="map-layer-pill" data-layer="pharmacy">
                    <i class="fa-solid fa-prescription-bottle-medical text-success"></i>
                    <span>ফার্মেসি ({{ $counts['pharmacy'] ?? 0 }})</span>
                </button>
                <button type="button" class="map-layer-pill" data-layer="traffic">
                    <i class="fa-solid fa-traffic-light text-warning"></i>
                    <span>ট্রাফিক ({{ $counts['traffic'] ?? 0 }})</span>
                </button>
                <button type="button" class="map-layer-pill" data-layer="missing">
                    <i class="fa-solid fa-bullhorn text-danger"></i>
                    <span>সন্ধান ({{ $counts['missing'] ?? 0 }})</span>
                </button>
            </div>
        </div>

        <div id="globalLiveLeafletMap"></div>

        <div class="map-floating-controls">
            <button type="button" class="map-fab-ctrl d-none d-lg-inline-flex" onclick="if(window.__liveMapInst)window.__liveMapInst.zoomIn();" title="জুম ইন">
                <i class="fa-solid fa-plus"></i>
            </button>
            <button type="button" class="map-fab-ctrl d-none d-lg-inline-flex" onclick="if(window.__liveMapInst)window.__liveMapInst.zoomOut();" title="জুম আউট">
                <i class="fa-solid fa-minus"></i>
            </button>
            <button type="button" class="map-fab-ctrl is-gps" onclick="centerLiveMapOnUser()" title="আমার অবস্থান (GPS)">
                <i class="fa-solid fa-location-crosshairs"></i>
            </button>
            <button type="button" class="map-fab-ctrl" onclick="resetLiveMapView()" title="পুরো বাংলাদেশ">
                <i class="fa-solid fa-expand"></i>
            </button>
        </div>

        <div class="map-preview-card" id="liveMapPreviewCard">
            <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                <span class="badge rounded-pill px-2 py-1 fw-bold" id="previewCardTypeBadge" style="font-size: 0.68rem;"></span>
                <button type="button" class="btn btn-sm p-0 border-0 text-muted" onclick="closeMapPreviewCard()">
                    <i class="fa-solid fa-xmark fs-6"></i>
                </button>
            </div>
            <h6 class="fw-bold text-main mb-1" id="previewCardTitle" style="font-size: 0.95rem; line-height: 1.35;"></h6>
            <p class="small text-sub mb-3 text-truncate" id="previewCardSubtitle" style="font-size: 0.76rem;"></p>
            <div class="d-flex align-items-center gap-2">
                <a href="#" id="previewCardCallBtn" class="btn btn-danger btn-sm rounded-pill px-3 fw-bold flex-grow-1 d-inline-flex align-items-center justify-content-center gap-1" style="height: 36px;">
                    <i class="fa-solid fa-phone"></i>
                    <span>কল করুন</span>
                </a>
                <a href="#" id="previewCardDirBtn" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold d-inline-flex align-items-center justify-content-center gap-1" style="height: 36px;">
                    <i class="fa-solid fa-diamond-turn-right"></i>
                    <span>ম্যাপ</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    window.LIVE_MAP_MARKERS = @json($mapMarkers ?? []);

    (function() {
        let activeLayer = 'all';
        let activeSearch = '';

        const metaMap = {
            hospital: { color: '#0ea5e9', icon: 'fa-hospital', label: 'হাসপাতাল' },
            police: { color: '#f59e0b', icon: 'fa-shield-halved', label: 'পুলিশ স্টেশন' },
            fire_service: { color: '#ef4444', icon: 'fa-fire-extinguisher', label: 'ফায়ার সার্ভিস' },
            ambulance: { color: '#2563eb', icon: 'fa-truck-medical', label: 'অ্যাম্বুলেন্স' },
            pharmacy: { color: '#10b981', icon: 'fa-pills', label: 'ফার্মেসি' },
            traffic: { color: '#eab308', icon: 'fa-traffic-light', label: 'ট্রাফিক অ্যালার্ট' },
            missing: { color: '#e11d48', icon: 'fa-bullhorn', label: 'জরুরি সন্ধান' }
        };

        window.closeMapPreviewCard = function() {
            const card = document.getElementById('liveMapPreviewCard');
            if (card) card.classList.remove('is-open');
        };

        function openMapPreviewCard(item) {
            const card = document.getElementById('liveMapPreviewCard');
            const badge = document.getElementById('previewCardTypeBadge');
            const title = document.getElementById('previewCardTitle');
            const sub = document.getElementById('previewCardSubtitle');
            const callBtn = document.getElementById('previewCardCallBtn');
            const dirBtn = document.getElementById('previewCardDirBtn');
            if (!card) return;

            const m = metaMap[item.type] || { color: '#ef4444', label: 'সেবা' };
            if (badge) {
                badge.textContent = m.label;
                badge.style.background = m.color + '1a';
                badge.style.color = m.color;
            }
            if (title) title.textContent = item.title || '';
            if (sub) sub.textContent = item.subtitle || 'বাংলাদেশ';
            if (callBtn) {
                if (item.phone) {
                    callBtn.href = 'tel:' + item.phone;
                    callBtn.classList.remove('d-none');
                } else {
                    callBtn.classList.add('d-none');
                }
            }
            if (dirBtn) {
                dirBtn.href = 'https://www.google.com/maps?q=' + item.lat + ',' + item.lng;
            }
            card.classList.add('is-open');
        }

        function renderMarkers(shouldFit) {
            const mapInst = window.__liveMapInst;
            const markersLayer = window.__liveMapMarkersLayer;
            if (!mapInst || !markersLayer) return;
            markersLayer.clearLayers();

            const list = (window.LIVE_MAP_MARKERS || []).filter((item) => {
                const matchLayer = activeLayer === 'all' || item.type === activeLayer;
                if (!matchLayer) return false;
                if (!activeSearch) return true;
                const hay = ((item.title || '') + ' ' + (item.subtitle || '')).toLowerCase();
                return hay.includes(activeSearch);
            });

            const countEl = document.getElementById('liveMapVisibleCount');
            const desktopCountEl = document.getElementById('desktopMapVisibleCount');
            if (countEl) countEl.textContent = list.length + 'টি';
            if (desktopCountEl) desktopCountEl.textContent = list.length + 'টি';

            const desktopListEl = document.getElementById('desktopMapResultsList');
            if (desktopListEl) {
                if (list.length === 0) {
                    desktopListEl.innerHTML = '<div class="text-center text-sub small py-4">কোনো ফলাফল পাওয়া যায়নি</div>';
                } else {
                    desktopListEl.innerHTML = '';
                    list.slice(0, 40).forEach((item) => {
                        const m = metaMap[item.type] || { label: 'সেবা', color: '#ef4444', icon: 'fa-location-dot' };
                        const row = document.createElement('div');
                        row.className = 'map-desktop-result-item';
                        row.innerHTML = `
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                <span class="badge rounded-pill px-2 py-1 fw-bold" style="background:${m.color}1a;color:${m.color};font-size:0.66rem;">
                                    <i class="fa-solid ${m.icon} me-1"></i>${m.label}
                                </span>
                            </div>
                            <div class="fw-bold text-main text-truncate" style="font-size:0.84rem;">${item.title || ''}</div>
                            <div class="text-sub text-truncate" style="font-size:0.72rem;">${item.subtitle || ''}</div>
                        `;
                        row.onclick = () => {
                            const lat = parseFloat(item.lat);
                            const lng = parseFloat(item.lng);
                            if (!isNaN(lat) && !isNaN(lng)) {
                                mapInst.setView([lat, lng], 15, { animate: true });
                                openMapPreviewCard(item);
                            }
                        };
                        desktopListEl.appendChild(row);
                    });
                }
            }

            const bounds = [];
            list.forEach((item) => {
                const lat = parseFloat(item.lat);
                const lng = parseFloat(item.lng);
                if (isNaN(lat) || isNaN(lng)) return;

                const m = metaMap[item.type] || { color: '#ef4444', icon: 'fa-location-dot' };
                const pinIcon = L.divIcon({
                    className: 'custom-live-pin',
                    html: '<div style="width:28px;height:28px;border-radius:50%;background:' + m.color + ';color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;border:2px solid #fff;box-shadow:0 3px 10px rgba(0,0,0,0.28);"><i class="fa-solid ' + m.icon + '"></i></div>',
                    iconSize: [28, 28],
                    iconAnchor: [14, 14]
                });

                const marker = L.marker([lat, lng], { icon: pinIcon }).addTo(markersLayer);
                marker.on('click', () => {
                    mapInst.panTo([lat, lng], { animate: true });
                    openMapPreviewCard(item);
                });
                bounds.push([lat, lng]);
            });

            if (shouldFit && bounds.length > 0 && (activeLayer !== 'all' || activeSearch !== '')) {
                try {
                    mapInst.fitBounds(bounds, { padding: [40, 40], maxZoom: 14 });
                } catch (e) {}
            }
        }

        window.resetLiveMapView = function() {
            window.closeMapPreviewCard();
            if (window.__liveMapInst) window.__liveMapInst.setView([23.8103, 90.4125], 7);
        };

        window.centerLiveMapOnUser = function() {
            const mapInst = window.__liveMapInst;
            if (!mapInst) return;
            const applyPin = (lat, lng) => {
                if (window.__liveMapUserMarker) mapInst.removeLayer(window.__liveMapUserMarker);
                const uIcon = L.divIcon({
                    className: 'custom-live-pin',
                    html: '<div style="width:18px;height:18px;border-radius:50%;background:#2563eb;border:3px solid #fff;box-shadow:0 0 0 6px rgba(37,99,235,0.28);"></div>',
                    iconSize: [18, 18],
                    iconAnchor: [9, 9]
                });
                window.__liveMapUserMarker = L.marker([lat, lng], { icon: uIcon }).addTo(mapInst);
                mapInst.setView([lat, lng], 14);
            };
            if (typeof window.getSmartLocation === 'function') {
                window.getSmartLocation(true).then((coords) => {
                    if (coords && typeof coords.lat === 'number' && typeof coords.lng === 'number') {
                        applyPin(coords.lat, coords.lng);
                    }
                });
                return;
            }
            if (!navigator.geolocation) return;
            navigator.geolocation.getCurrentPosition(
                (pos) => applyPin(pos.coords.latitude, pos.coords.longitude),
                () => {
                    try {
                        const raw = localStorage.getItem('proyojon_user_location') || localStorage.getItem('user_coords');
                        const cached = raw ? JSON.parse(raw) : null;
                        if (cached && typeof cached.lat === 'number' && typeof cached.lng === 'number') {
                            applyPin(cached.lat, cached.lng);
                        }
                    } catch (e) {}
                },
                {
                    enableHighAccuracy: true,
                    timeout: 8000,
                    maximumAge: 30000
                }
            );
        };

        window.__destroyLiveMap = function() {
            window.closeMapPreviewCard();
            if (window.__liveMapInst) {
                try { window.__liveMapInst.remove(); } catch (e) {}
                window.__liveMapInst = null;
            }
            window.__liveMapMarkersLayer = null;
            window.__liveMapUserMarker = null;
            const mapEl = document.getElementById('globalLiveLeafletMap');
            if (mapEl) {
                if (mapEl._leaflet_id) {
                    try { delete mapEl._leaflet_id; } catch (e) { mapEl._leaflet_id = null; }
                }
                mapEl.innerHTML = '';
            }
        };

        window.__initLiveMapView = function() {
            const mapEl = document.getElementById('globalLiveLeafletMap');
            if (!mapEl || typeof L === 'undefined') return;

            window.__destroyLiveMap();

            const mapInst = L.map(mapEl, { zoomControl: false }).setView([23.8103, 90.4125], 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(mapInst);
            window.__liveMapInst = mapInst;
            window.__liveMapMarkersLayer = L.layerGroup().addTo(mapInst);
            mapInst.on('click', () => window.closeMapPreviewCard());

            document.querySelectorAll('.map-layer-pill').forEach((btn) => {
                btn.onclick = () => {
                    activeLayer = btn.getAttribute('data-layer');
                    document.querySelectorAll('.map-layer-pill').forEach((b) => b.classList.toggle('active', b.getAttribute('data-layer') === activeLayer));
                    window.closeMapPreviewCard();
                    renderMarkers(true);
                };
            });

            const searchInput = document.getElementById('liveMapSearchInput');
            const clearBtn = document.getElementById('clearLiveMapSearch');
            const desktopSearchInput = document.getElementById('desktopMapSearchInput');
            const clearDesktopBtn = document.getElementById('clearDesktopMapSearch');

            function syncSearchInputs(val, shouldFit) {
                activeSearch = val.trim().toLowerCase();
                if (searchInput && searchInput.value !== val) searchInput.value = val;
                if (desktopSearchInput && desktopSearchInput.value !== val) desktopSearchInput.value = val;
                if (clearBtn) clearBtn.style.display = activeSearch.length > 0 ? 'inline-block' : 'none';
                if (clearDesktopBtn) clearDesktopBtn.style.display = activeSearch.length > 0 ? 'inline-block' : 'none';
                renderMarkers(shouldFit);
            }

            if (searchInput) searchInput.oninput = () => syncSearchInputs(searchInput.value, true);
            if (desktopSearchInput) desktopSearchInput.oninput = () => syncSearchInputs(desktopSearchInput.value, true);
            if (clearBtn) clearBtn.onclick = () => syncSearchInputs('', false);
            if (clearDesktopBtn) clearDesktopBtn.onclick = () => syncSearchInputs('', false);

            renderMarkers(false);
            setTimeout(() => { if (window.__liveMapInst) window.__liveMapInst.invalidateSize(); }, 200);
        };

        if (!window.__liveMapLifecycleBound) {
            window.__liveMapLifecycleBound = true;
            document.addEventListener('turbo:load', () => {
                if (typeof window.__initLiveMapView === 'function') window.__initLiveMapView();
            });
            document.addEventListener('turbo:before-cache', () => {
                if (typeof window.__destroyLiveMap === 'function') window.__destroyLiveMap();
            });
        }

        if (document.readyState === 'complete' || document.readyState === 'interactive') {
            window.__initLiveMapView();
        } else {
            document.addEventListener('DOMContentLoaded', window.__initLiveMapView);
        }
        window.addEventListener('load', () => {
            if (!window.__liveMapInst) {
                window.__initLiveMapView();
            } else {
                window.__liveMapInst.invalidateSize();
            }
        });
    })();
</script>
@endsection
