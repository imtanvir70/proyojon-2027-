@extends('frontend.master')
@section('title', 'Proyojon - Emergency Response & Blood Network')

@section('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    /* ========================================================
       CORE DESIGN SYSTEM & TYPOGRAPHY
       ======================================================== */
    :root {
        --app-danger: #ef4444;
        --app-danger-hover: #dc2626;
        --app-primary: #3b82f6;
        --app-warning: #f59e0b;
        --app-success: #10b981;
        --app-info: #06b6d4;
        --card-radius: 20px;
        --card-radius-lg: 24px;
    }

    body {
        font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Hind Siliguri", sans-serif;
        color: #0f172a;
    }
    [data-theme="dark"] body {
        color: #f8fafc;
    }

    /* Base App Card */
    .app-card {
        background: #ffffff;
        border-radius: var(--card-radius);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s ease, border-color 0.2s ease;
    }
    [data-theme="dark"] .app-card {
        background: #18181b;
        border: 1px solid rgba(255, 255, 255, 0.07);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.35);
    }
    .app-card:hover {
        border-color: rgba(0, 0, 0, 0.1);
    }
    [data-theme="dark"] .app-card:hover {
        border-color: rgba(255, 255, 255, 0.15);
    }

    /* Commercial SaaS / Consumer Tech App Card Token */
    .card-premium {
        border-radius: 22px;
        border: 1px solid rgba(0, 0, 0, 0.04);
        background: #ffffff;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.03);
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    [data-theme="dark"] .card-premium {
        border: 1px solid rgba(255, 255, 255, 0.06);
        background: #18181b;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.35);
    }
    .card-premium:hover {
        transform: translateY(-2px);
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.05);
        border-color: rgba(0, 0, 0, 0.08);
    }
    [data-theme="dark"] .card-premium:hover {
        border-color: rgba(255, 255, 255, 0.12);
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.45);
    }

    /* Text Helpers */
    .text-main { color: #0f172a !important; }
    [data-theme="dark"] .text-main { color: #f8fafc !important; }
    .text-sub { color: #64748b !important; }
    [data-theme="dark"] .text-sub { color: #94a3b8 !important; }

    /* Top Action Buttons (Mobile Header) */
    .top-btn {
        width: 42px; height: 42px; border-radius: 50%;
        background: #ffffff;
        display: flex; justify-content: center; align-items: center;
        color: #0f172a; font-weight: 700; font-size: 0.82rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04); border: 1px solid rgba(0,0,0,0.06);
        transition: 0.2s;
    }
    [data-theme="dark"] .top-btn {
        background: #18181b; color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }
    .top-btn:active { transform: scale(0.92); }

    .brand-name {
        font-weight: 900;
        font-size: 1.7rem;
        letter-spacing: -0.5px;
        background: linear-gradient(135deg, #0f172a 0%, #ef4444 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        line-height: 1.1;
    }
    [data-theme="dark"] .brand-name {
        background: linear-gradient(135deg, #ffffff 0%, #f87171 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .section-title {
        font-weight: 800;
        font-size: 1.25rem;
        letter-spacing: -0.3px;
        margin-bottom: 0.85rem;
    }

    /* Premium Panic SOS Button */
    .sos-btn-premium {
        background: #ffffff;
        border-radius: 100px;
        padding: 8px 20px 8px 8px;
        box-shadow: 0 10px 30px rgba(239, 68, 68, 0.15);
        border: 1px solid rgba(239, 68, 68, 0.25);
        width: 100%; display: flex; align-items: center; justify-content: space-between;
        transition: 0.2s; cursor: pointer;
    }
    [data-theme="dark"] .sos-btn-premium {
        background: #18181b; border-color: rgba(239, 68, 68, 0.35);
        box-shadow: 0 10px 30px rgba(239, 68, 68, 0.12);
    }
    .sos-btn-premium:active { transform: scale(0.97); }

    .sos-icon-wrap {
        width: 52px; height: 52px; border-radius: 50%;
        background: linear-gradient(135deg, #ef4444, #f97316);
        color: white; display: flex; justify-content: center; align-items: center;
        font-size: 1.4rem; flex-shrink: 0;
        box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
        animation: pulseRed 2s infinite;
    }
    @keyframes pulseRed {
        0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.5); }
        70% { box-shadow: 0 0 0 14px rgba(239, 68, 68, 0); }
        100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
    }
    .sos-text-wrap { flex-grow: 1; padding-left: 14px; text-align: left; }
    .sos-title { font-weight: 900; font-size: 1.15rem; letter-spacing: -0.4px; line-height: 1.1; margin-bottom: 2px; }
    .sos-sub { font-size: 0.76rem; font-weight: 600; }
    .sos-arrow { color: #ef4444; font-size: 1.1rem; opacity: 0.7; }

    /* Live Alert */
    .live-alert-soft {
        background: rgba(239, 68, 68, 0.08); border-radius: 20px; padding: 14px 16px; margin-bottom: 24px;
        border: 1px solid rgba(239, 68, 68, 0.15); display: flex; align-items: center; justify-content: space-between;
    }
    [data-theme="dark"] .live-alert-soft {
        background: rgba(239, 68, 68, 0.12); border-color: rgba(239, 68, 68, 0.2);
    }

    /* Mobile Layout Sections & De-cluttering */
    .mobile-section-block {
        margin-bottom: 28px;
    }
    .mobile-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .mobile-section-header .section-title {
        font-weight: 800;
        font-size: 1.15rem;
        letter-spacing: -0.3px;
        margin-bottom: 0;
        line-height: 1.2;
    }

    /* Hotlines 2x2 Grid */
    .mobile-hotline-card {
        padding: 12px 14px;
        border-radius: 18px;
        transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s ease;
        height: 100%;
        display: flex;
        align-items: center;
        text-decoration: none !important;
    }
    .mobile-hotline-card:active {
        transform: scale(0.96);
    }
    .mobile-hotline-icon-wrap {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }
    .mobile-hotline-num {
        font-weight: 900;
        font-size: 1.15rem;
        line-height: 1.1;
        letter-spacing: -0.3px;
    }
    .mobile-hotline-name {
        font-size: 0.72rem;
        font-weight: 700;
        margin-top: 1px;
    }

    /* Platform Overview */
    .stat-card-box { padding: 16px 8px; text-align: center; border-radius: 18px; }
    .stat-value { font-size: 1.45rem; font-weight: 900; line-height: 1.1; }
    .stat-label { font-size: 0.65rem; font-weight: 700; text-transform: uppercase; margin-top: 6px; letter-spacing: 0.4px; }

    /* Service Grid Card */
    .service-grid-card {
        padding: 18px 12px; text-align: center; border-radius: 20px;
        text-decoration: none; display: block; transition: 0.2s;
    }
    .service-grid-card i { font-size: 1.9rem; margin-bottom: 10px; }
    .service-grid-title { font-weight: 700; font-size: 0.95rem; margin-bottom: 3px; line-height: 1.2; }
    .service-grid-sub { font-size: 0.72rem; font-weight: 600; }

    .bg-yellow-soft { background: #fffbeb; border: 1px solid #fef3c7; }
    .bg-blue-soft { background: #eff6ff; border: 1px solid #dbeafe; }
    .bg-pink-soft { background: #fdf2f8; border: 1px solid #fce7f3; }
    .bg-red-soft { background: #fef2f2; border: 1px solid #fee2e2; }
    .bg-cyan-soft { background: #ecfeff; border: 1px solid #cffafe; }
    .bg-green-soft { background: #f0fdf4; border: 1px solid #dcfce7; }

    [data-theme="dark"] .bg-yellow-soft { background: rgba(245, 158, 11, 0.08); border-color: rgba(245, 158, 11, 0.12); }
    [data-theme="dark"] .bg-blue-soft { background: rgba(59, 130, 246, 0.08); border-color: rgba(59, 130, 246, 0.12); }
    [data-theme="dark"] .bg-pink-soft { background: rgba(239, 68, 68, 0.08); border-color: rgba(239, 68, 68, 0.12); }
    [data-theme="dark"] .bg-red-soft { background: rgba(239, 68, 68, 0.08); border-color: rgba(239, 68, 68, 0.12); }
    [data-theme="dark"] .bg-cyan-soft { background: rgba(6, 182, 212, 0.08); border-color: rgba(6, 182, 212, 0.12); }
    [data-theme="dark"] .bg-green-soft { background: rgba(16, 185, 129, 0.08); border-color: rgba(16, 185, 129, 0.12); }

    /* Universal Splide Infinite Loop Carousel Styles */
    .nearby-splide,
    .mobile-app-splide {
        margin-left: -12px;
        margin-right: -12px;
        padding-top: 2px;
        padding-bottom: 6px;
    }
    .nearby-splide .splide__track,
    .mobile-app-splide .splide__track {
        overflow: hidden;
        padding-top: 4px;
        padding-bottom: 6px;
    }
    .nearby-splide .splide__list,
    .mobile-app-splide .splide__list {
        display: flex;
        align-items: stretch;
        padding: 0 !important;
        margin: 0 !important;
        list-style: none !important;
    }
    .nearby-splide .splide__slide,
    .mobile-app-splide .splide__slide {
        opacity: 0.8;
        transform: scale(0.96);
        transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.28s ease;
        height: auto;
        box-sizing: border-box;
    }
    .nearby-splide .splide__slide.is-active,
    .mobile-app-splide .splide__slide.is-active {
        opacity: 1;
        transform: scale(1);
    }

    /* Campaign */
    .campaign-card {
        background: url('https://images.unsplash.com/photo-1615461066159-fea0960485d5?q=80&w=600&auto=format&fit=crop') center/cover;
        border-radius: 24px; padding: 24px; position: relative; overflow: hidden; color: #fff;
        box-shadow: 0 8px 30px rgba(0,0,0,0.12); border: none;
    }
    .campaign-card::before { content: ''; position: absolute; inset: 0; background: linear-gradient(to right, rgba(15,23,42,0.9), rgba(15,23,42,0.4)); }

    /* ========================================================
       NEARBY PROXIMITY SHORTLIST STYLES (Crown Jewel)
       ======================================================== */
    .nearby-section-container {
        background: #ffffff;
        border-radius: 28px;
        padding: 34px 28px;
        border: 1px solid rgba(226, 232, 240, 0.85);
        box-shadow: 
            0 1px 3px rgba(15, 23, 42, 0.02),
            0 24px 50px -12px rgba(15, 23, 42, 0.05);
        position: relative;
        overflow: hidden;
        margin-bottom: 3.5rem;
    }
    .nearby-section-container::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, #ef4444 0%, #3b82f6 50%, #10b981 100%);
    }
    [data-theme="dark"] .nearby-section-container {
        background: #14151a;
        border-color: rgba(255, 255, 255, 0.08);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
    }
    .nearby-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 22px 20px;
        border: 1px solid #edf2f7;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        display: flex; flex-direction: column; justify-content: space-between;
        height: 100%;
    }
    [data-theme="dark"] .nearby-card {
        background: #18191f;
        border-color: rgba(255, 255, 255, 0.07);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
    }
    .nearby-card:hover {
        transform: translateY(-4px);
        border-color: rgba(239, 68, 68, 0.35);
        box-shadow: 0 16px 36px -10px rgba(15, 23, 42, 0.09);
    }
    .nearby-service-icon {
        width: 48px; height: 48px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.35rem; flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
    }
    .nearby-dist-chip {
        font-size: 0.72rem; font-weight: 700;
        padding: 4px 10px; border-radius: 100px;
        background: rgba(16, 185, 129, 0.09); color: #059669;
        border: 1px solid rgba(16, 185, 129, 0.2);
        display: inline-flex; align-items: center; gap: 4px;
    }
    [data-theme="dark"] .nearby-dist-chip {
        background: rgba(16, 185, 129, 0.15); color: #34d399;
    }
    .nearby-call-btn {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #ffffff !important;
        font-weight: 600; font-size: 0.82rem;
        height: 38px; padding: 0 14px;
        border-radius: 12px; text-decoration: none;
        display: inline-flex; align-items: center; justify-content: center;
        gap: 6px; white-space: nowrap;
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.12);
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        flex-grow: 1;
    }
    .nearby-call-btn:hover {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #ffffff !important;
        box-shadow: 0 6px 16px rgba(239, 68, 68, 0.35);
        transform: translateY(-1px);
        border-color: rgba(239, 68, 68, 0.4);
    }
    [data-theme="dark"] .nearby-call-btn {
        background: linear-gradient(135deg, #27272a 0%, #18181b 100%);
        border-color: rgba(255, 255, 255, 0.12);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }
    [data-theme="dark"] .nearby-call-btn:hover {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #ffffff !important;
        border-color: #ef4444;
        box-shadow: 0 6px 18px rgba(239, 68, 68, 0.5);
    }
    .nearby-more-btn {
        width: 38px; height: 38px;
        border-radius: 12px;
        display: inline-flex; align-items: center; justify-content: center;
        background: #f8fafc; color: #64748b;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
        text-decoration: none; flex-shrink: 0;
        font-size: 0.8rem;
    }
    .nearby-more-btn:hover {
        background: #0f172a; color: #ffffff;
        border-color: #0f172a; transform: translateY(-1px);
    }
    [data-theme="dark"] .nearby-more-btn {
        background: #27272a; border-color: #3f3f46; color: #94a3b8;
    }
    [data-theme="dark"] .nearby-more-btn:hover {
        background: #ffffff; color: #0f172a; border-color: #ffffff;
    }

    .nearby-loc-chip {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #475569; font-size: 0.82rem; font-weight: 600;
        padding: 6px 14px; border-radius: 100px; cursor: pointer;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1); text-decoration: none;
        display: inline-flex; align-items: center; gap: 5px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02);
    }
    .nearby-loc-chip:hover {
        background: #f8fafc; border-color: #cbd5e1; color: #0f172a;
        transform: translateY(-1px); box-shadow: 0 4px 10px rgba(15, 23, 42, 0.05);
    }
    .nearby-loc-chip.active {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #ffffff !important; border-color: transparent;
        box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
        transform: translateY(-1px);
    }
    [data-theme="dark"] .nearby-loc-chip {
        background: #18181b; border-color: rgba(255, 255, 255, 0.08); color: #cbd5e1;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
    }
    [data-theme="dark"] .nearby-loc-chip:hover { background: #27272a; color: #ffffff; }
    [data-theme="dark"] .nearby-loc-chip.active {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #ffffff !important; border-color: transparent;
        box-shadow: 0 4px 14px rgba(239, 68, 68, 0.45);
    }

    /* SOS Modal */
    .sos-modal-content { background: #ffffff; border-radius: 30px; box-shadow: 0 20px 50px rgba(0,0,0,0.1); }
    [data-theme="dark"] .sos-modal-content { background: #1c1c1e; box-shadow: 0 20px 50px rgba(0,0,0,0.5); }
    .sos-swal-wrapper { text-align: left; margin-top: 8px; }
    .sos-swal-label { font-size: 0.95rem; font-weight: 700; margin-bottom: 6px; display: block; }
    .sos-swal-input { margin: 0 0 14px 0 !important; width: 100% !important; border-radius: 14px !important; font-size: 0.95rem !important; padding: 12px 14px !important; background: #f8fafc !important; border: 1px solid #e2e8f0 !important; }
    [data-theme="dark"] .sos-swal-input { background: #000000 !important; border-color: #333333 !important; color: #ffffff !important; }
    .sos-swal-subtitle { font-size: 0.78rem; font-weight: 800; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.7; }
    .sos-swal-tags { display: flex; flex-wrap: wrap; gap: 8px; }
    .sos-tag-btn { padding: 8px 12px; border-radius: 12px; font-size: 0.85rem; font-weight: 700; cursor: pointer; border: none; transition: 0.2s; background: #f1f5f9; }
    [data-theme="dark"] .sos-tag-btn { background: #2c2c2e; color: #ffffff; }
    .sos-tag-btn:active { transform: scale(0.95); }

    /* ========================================================
       CLEAN MINIMAL DESKTOP HOME STYLES (>= 992px)
       ======================================================== */
    @media (min-width: 992px) {
        .desktop-hero-clean {
            padding: 24px 0 16px 0;
        }
        .desktop-live-badge {
            background: rgba(239, 68, 68, 0.05);
            border: 1px solid rgba(239, 68, 68, 0.15);
            color: #ef4444; font-size: 0.8rem;
            display: inline-flex; align-items: center;
        }
        [data-theme="dark"] .desktop-live-badge {
            background: rgba(239, 68, 68, 0.1);
            border-color: rgba(239, 68, 68, 0.2);
            color: #f87171;
        }
        .pulse-dot {
            width: 7px; height: 7px; border-radius: 50%;
            background: #ef4444;
            box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.6);
            animation: pulseRed 2s infinite;
            display: inline-block;
        }
        .desktop-hero-title {
            font-size: 2.5rem;
            font-weight: 800;
            letter-spacing: -0.8px;
            line-height: 1.18;
            color: #0f172a;
        }
        [data-theme="dark"] .desktop-hero-title { color: #ffffff; }
        .desktop-hero-sub {
            font-size: 1rem;
            line-height: 1.6;
            max-width: 560px;
        }
        .desktop-hero-sos-btn {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.92rem;
            padding: 11px 24px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 16px rgba(239, 68, 68, 0.28);
        }
        .desktop-hero-sos-btn:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(239, 68, 68, 0.38);
            color: #ffffff;
        }
        .desktop-hero-secondary-btn {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            color: #0f172a;
            font-weight: 600;
            font-size: 0.92rem;
            padding: 11px 22px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }
        .desktop-hero-secondary-btn:hover {
            background: #ffffff;
            border-color: rgba(239, 68, 68, 0.35);
            color: #ef4444;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(239, 68, 68, 0.1);
        }
        [data-theme="dark"] .desktop-hero-secondary-btn {
            background: #18181b;
            border-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.3);
        }
        [data-theme="dark"] .desktop-hero-secondary-btn:hover {
            border-color: rgba(239, 68, 68, 0.5);
            color: #f87171;
        }
        .desktop-hero-ghost-btn {
            background: rgba(15, 23, 42, 0.04);
            border: 1px solid rgba(15, 23, 42, 0.07);
            color: #334155;
            font-weight: 600;
            font-size: 0.92rem;
            padding: 11px 20px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .desktop-hero-ghost-btn:hover {
            color: #0f172a;
            background: rgba(15, 23, 42, 0.08);
            border-color: rgba(15, 23, 42, 0.12);
            transform: translateY(-2px);
        }
        [data-theme="dark"] .desktop-hero-ghost-btn {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.08);
            color: #cbd5e1;
        }
        [data-theme="dark"] .desktop-hero-ghost-btn:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.15);
        }

        /* Clean Ambient Tinted Toll-free Hotlines panel */
        .desktop-hotline-panel {
            background: #ffffff;
            border-radius: 26px;
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: 
                0 1px 3px rgba(15, 23, 42, 0.02),
                0 20px 45px -12px rgba(15, 23, 42, 0.05);
        }
        [data-theme="dark"] .desktop-hotline-panel {
            background: #14151a;
            border-color: rgba(255, 255, 255, 0.07);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.4);
        }
        .desktop-hotline-item {
            display: flex; flex-direction: column; justify-content: center;
            padding: 18px 16px; border-radius: 18px;
            background: #ffffff; border: 1px solid rgba(0, 0, 0, 0.04);
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1); height: 100%;
        }
        .desktop-hotline-item.tint-red {
            background: #fffafa; border-color: rgba(239, 68, 68, 0.1);
        }
        .desktop-hotline-item.tint-blue {
            background: #f8fbff; border-color: rgba(59, 130, 246, 0.1);
        }
        .desktop-hotline-item.tint-amber {
            background: #fffdf7; border-color: rgba(245, 158, 11, 0.1);
        }
        .desktop-hotline-item.tint-green {
            background: #f7fdf9; border-color: rgba(16, 185, 129, 0.1);
        }
        [data-theme="dark"] .desktop-hotline-item {
            background: #18181b; border-color: rgba(255, 255, 255, 0.05);
        }
        [data-theme="dark"] .desktop-hotline-item.tint-red {
            background: rgba(239, 68, 68, 0.05); border-color: rgba(239, 68, 68, 0.1);
        }
        [data-theme="dark"] .desktop-hotline-item.tint-blue {
            background: rgba(59, 130, 246, 0.05); border-color: rgba(59, 130, 246, 0.1);
        }
        [data-theme="dark"] .desktop-hotline-item.tint-amber {
            background: rgba(245, 158, 11, 0.05); border-color: rgba(245, 158, 11, 0.1);
        }
        [data-theme="dark"] .desktop-hotline-item.tint-green {
            background: rgba(16, 185, 129, 0.05); border-color: rgba(16, 185, 129, 0.1);
        }
        .desktop-hotline-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.04);
            border-color: rgba(0, 0, 0, 0.1);
        }
        [data-theme="dark"] .desktop-hotline-item:hover {
            border-color: rgba(255, 255, 255, 0.15);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
        }
        .hotline-num { font-size: 1.55rem; font-weight: 800; letter-spacing: -0.5px; line-height: 1; margin-bottom: 4px; }
        .hotline-name { font-size: 0.88rem; font-weight: 700; line-height: 1.2; margin-bottom: 2px; }
        .hotline-desc { font-size: 0.72rem; }

        /* Location badges & buttons */
        .desktop-location-badge {
            background: #ffffff; border: 1px solid #e2e8f0;
            padding: 6px 14px; border-radius: 100px;
            font-size: 0.8rem; font-weight: 600; color: #1e293b;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
            display: inline-flex; align-items: center;
        }
        [data-theme="dark"] .desktop-location-badge {
            background: #18181b; border-color: rgba(255, 255, 255, 0.08); color: #e2e8f0;
        }
        .desktop-gps-btn {
            background: #ffffff; border: 1px solid rgba(239, 68, 68, 0.25);
            padding: 6px 14px; border-radius: 100px;
            font-size: 0.78rem; font-weight: 700; color: #ef4444;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(239, 68, 68, 0.06);
            display: inline-flex; align-items: center;
        }
        .desktop-gps-btn:hover {
            background: #ef4444; color: #ffffff;
            border-color: #ef4444; transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);
        }
        .desktop-gps-btn:hover i { color: #ffffff !important; }
        [data-theme="dark"] .desktop-gps-btn {
            background: #18181b; border-color: rgba(239, 68, 68, 0.35);
        }
        [data-theme="dark"] .desktop-gps-btn:hover { background: #ef4444; color: #ffffff; }

        /* 5-Column Responsive Custom Grid for Desktop Proximity */
        @media (min-width: 1200px) {
            .col-xl-custom {
                flex: 0 0 auto;
                width: 20%;
            }
        }

        /* Clean Commercial Service Directory Card */
        .desktop-service-clean-card {
            background: #ffffff; border-radius: 20px; padding: 26px 18px;
            border: 1px solid rgba(0, 0, 0, 0.04);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.02);
            display: flex; flex-direction: column; align-items: center; text-align: center;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1); height: 100%;
        }
        [data-theme="dark"] .desktop-service-clean-card {
            background: #18181b; border-color: rgba(255, 255, 255, 0.06);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
        }
        .desktop-service-clean-card:hover {
            transform: translateY(-3px);
            border-color: rgba(0, 0, 0, 0.09);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.06);
        }
        [data-theme="dark"] .desktop-service-clean-card:hover {
            border-color: rgba(255, 255, 255, 0.15);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.45);
        }
        .service-icon-clean {
            width: 48px; height: 48px; border-radius: 14px;
            background: rgba(0, 0, 0, 0.03); display: flex; align-items: center; justify-content: center;
            font-size: 1.35rem; margin-bottom: 12px;
        }
        [data-theme="dark"] .service-icon-clean { background: rgba(255, 255, 255, 0.05); }

        /* Minimal Search Console Bar */
        .desktop-search-console {
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.03);
            transition: all 0.25s ease;
        }
        .desktop-search-console:focus-within {
            border-color: rgba(239, 68, 68, 0.4);
            box-shadow: 0 8px 30px rgba(239, 68, 68, 0.08);
        }
        [data-theme="dark"] .desktop-search-console {
            background: #18181b; border-color: rgba(255, 255, 255, 0.07);
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.35);
        }
        [data-theme="dark"] .desktop-search-console:focus-within {
            border-color: rgba(239, 68, 68, 0.5);
        }

        /* Blood Group Bar */
        .desktop-group-bar {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid rgba(0, 0, 0, 0.04);
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.02);
        }
        [data-theme="dark"] .desktop-group-bar {
            background: #18181b; border-color: rgba(255, 255, 255, 0.06);
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.3);
        }

        .desktop-subtle-link {
            color: #64748b; font-weight: 600; font-size: 0.88rem;
            text-decoration: none; transition: color 0.15s;
        }
        .desktop-subtle-link:hover { color: #ef4444; }
        [data-theme="dark"] .desktop-subtle-link { color: #94a3b8; }
        [data-theme="dark"] .desktop-subtle-link:hover { color: #f87171; }

        /* Clean Blood Request Card */
        .desktop-request-clean-card {
            background: #ffffff; border-radius: 20px;
            border: 1px solid rgba(0, 0, 0, 0.04);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        [data-theme="dark"] .desktop-request-clean-card {
            background: #18181b; border-color: rgba(255, 255, 255, 0.06);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
        }
        .desktop-request-clean-card:hover {
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.06); border-color: rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }
        [data-theme="dark"] .desktop-request-clean-card:hover {
            border-color: rgba(255, 255, 255, 0.14);
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.45);
        }
        .desktop-blood-badge {
            width: 42px; height: 42px; border-radius: 12px;
            background: #ef4444; color: #ffffff; font-weight: 800; font-size: 1rem;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);
        }

        /* Clean Campaign Banner */
        .desktop-campaign-clean {
            background: #18181b; border-radius: 22px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        }

        /* Clean Sidebar Cards */
        .desktop-sidebar-card {
            background: #ffffff; border-radius: 20px;
            border: 1px solid rgba(0, 0, 0, 0.04);
            box-shadow: 0 8px 26px rgba(0, 0, 0, 0.03);
        }
        [data-theme="dark"] .desktop-sidebar-card {
            background: #18181b; border-color: rgba(255, 255, 255, 0.06);
            box-shadow: 0 8px 26px rgba(0, 0, 0, 0.35);
        }

        /* First Aid Protocol Guide Cards */
        .desktop-first-aid-card {
            background: #ffffff; border-radius: 20px; padding: 22px 20px;
            border: 1px solid rgba(0, 0, 0, 0.04); box-shadow: 0 8px 24px rgba(0, 0, 0, 0.02);
            cursor: pointer; transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        [data-theme="dark"] .desktop-first-aid-card {
            background: #18181b; border-color: rgba(255, 255, 255, 0.06);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
        }
        .desktop-first-aid-card:hover {
            transform: translateY(-3px); border-color: #ef4444;
            box-shadow: 0 14px 34px rgba(239, 68, 68, 0.08);
        }
        .first-aid-icon {
            width: 40px; height: 40px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; flex-shrink: 0;
        }

        /* Blood Group Pills */
        .blood-group-chip {
            padding: 4px 11px; border-radius: 100px; font-size: 0.8rem; font-weight: 700;
            text-decoration: none; background: rgba(239, 68, 68, 0.05); color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.15); transition: all 0.15s ease;
        }
        .blood-group-chip:hover { background: #ef4444; color: #ffffff; transform: translateY(-1px); }

        /* Division Quick Pills */
        .division-pill {
            padding: 8px 18px; border-radius: 100px; font-size: 0.86rem; font-weight: 600;
            background: rgba(0, 0, 0, 0.03); border: 1px solid rgba(0, 0, 0, 0.06);
            color: #334155; text-decoration: none; transition: all 0.15s ease;
            display: inline-flex; align-items: center; gap: 6px;
        }
        [data-theme="dark"] .division-pill {
            background: rgba(255, 255, 255, 0.04); border-color: rgba(255, 255, 255, 0.07); color: #cbd5e1;
        }
        .division-pill:hover { background: rgba(0, 0, 0, 0.07); color: #0f172a; }
        [data-theme="dark"] .division-pill:hover { background: rgba(255, 255, 255, 0.09); color: #ffffff; }

        /* FAQ Accordion */
        .desktop-faq-card {
            background: #ffffff; border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.06);
            padding: 18px 22px; margin-bottom: 12px;
        }
        [data-theme="dark"] .desktop-faq-card {
            background: #18181b; border-color: rgba(255, 255, 255, 0.07);
        }
    }
</style>
@endsection


@section('content')

<!-- =======================================================
     MOBILE LAYOUT (100% Native App Feel & Experience)
     ======================================================= -->
<div class="d-lg-none">
    <div class="mobile-main-frame">
    <!-- 1. PANIC SOS (Premium Pill Layout) -->
    <div class="mobile-section-block mt-1">
        <button type="button" onclick="triggerSOS()" class="sos-btn-premium">
            <div class="sos-icon-wrap">
                <i class="fa-solid fa-triangle-exclamation fa-beat"></i>
            </div>
            <div class="sos-text-wrap">
                <div class="sos-title text-main lang" data-en="PANIC SOS" data-bn="প্যানিক এসওএস">PANIC SOS</div>
                <div class="sos-sub text-sub lang" data-en="Tap to broadcast emergency" data-bn="কাছের ব্যবহারকারীদের অ্যালার্ট করুন">Tap to broadcast emergency</div>
            </div>
            <div class="sos-arrow">
                <i class="fa-solid fa-chevron-right"></i>
            </div>
        </button>
    </div>

    <!-- 2. Live SOS Alert -->
    <div class="mobile-section-block">
        <div class="live-alert-soft">
            <div class="d-flex align-items-center">
                <div class="text-danger fs-3 me-3">
                    <i class="fa-solid fa-tower-broadcast fa-fade"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-1 text-danger lang" data-en="Live Emergency Active" data-bn="এলাকায় ইমার্জেন্সি চলছে">Live Emergency Active</h6>
                    <p class="small fw-semibold mb-0 text-danger opacity-75 lang" data-en="1 SOS request within 2km" data-bn="আপনার ২ কিমি এর মধ্যে ১টি এসওএস">1 SOS request within 2km</p>
                </div>
            </div>
            <a href="{{ url('/services/police') }}" class="btn btn-danger btn-sm rounded-pill px-3 py-1 fw-bold lang" data-en="View" data-bn="দেখুন">View</a>
        </div>
    </div>

    <!-- 3. MOBILE NEARBY EMERGENCY UNITS SHORTLIST (Proximity Deck) -->
    <div class="mobile-section-block">
        <div class="mobile-section-header">
            <div>
                <h5 class="section-title text-main lang" data-en="Nearest Emergency Units" data-bn="নিকটস্থ জরুরী সেবাসমূহ">Nearest Emergency Units</h5>
                <small class="text-sub" style="font-size: 0.72rem;"><i class="fa-solid fa-location-crosshairs text-danger me-1"></i> <span class="current-location-text">{{ $defaultLocationName }}</span></small>
            </div>
            <button type="button" onclick="detectUserLocation()" class="btn btn-outline-danger btn-sm rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 0.72rem;">
                <i class="fa-solid fa-location-arrow me-1"></i> <span class="lang" data-en="GPS" data-bn="জিপিএস">GPS</span>
            </button>
        </div>

        <!-- Quick location chips for mobile -->
        <div class="d-flex gap-2 overflow-auto pb-2 mb-2" style="scrollbar-width: none;">
            <span class="nearby-loc-chip active" data-loc="mirpur" onclick="selectAreaLocation('mirpur', 23.8069, 90.3685, this)"><span class="lang" data-en="Mirpur" data-bn="মিরপুর">মিরপুর</span></span>
            <span class="nearby-loc-chip" data-loc="dhanmondi" onclick="selectAreaLocation('dhanmondi', 23.7461, 90.3742, this)"><span class="lang" data-en="Dhanmondi" data-bn="ধানমন্ডি">ধানমন্ডি</span></span>
            <span class="nearby-loc-chip" data-loc="gulshan" onclick="selectAreaLocation('gulshan', 23.7892, 90.4135, this)"><span class="lang" data-en="Gulshan" data-bn="গুলশান">গুলশান</span></span>
            <span class="nearby-loc-chip" data-loc="uttara" onclick="selectAreaLocation('uttara', 23.8732, 90.3957, this)"><span class="lang" data-en="Uttara" data-bn="উত্তরা">উত্তরা</span></span>
            <span class="nearby-loc-chip" data-loc="motijheel" onclick="selectAreaLocation('motijheel', 23.7330, 90.4172, this)"><span class="lang" data-en="Motijheel" data-bn="মতিঝিল">মতিঝিল</span></span>
            <span class="nearby-loc-chip" data-loc="mohammadpur" onclick="selectAreaLocation('mohammadpur', 23.7600, 90.3550, this)"><span class="lang" data-en="Mohammadpur" data-bn="মোহাম্মদপুর">মোহাম্মদপুর</span></span>
        </div>

        <!-- 5 Mobile Proximity Cards (Splide Infinite Loop Carousel) -->
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="text-sub small fw-semibold" style="font-size: 0.7rem;"><i class="fa-solid fa-arrows-left-right me-1 text-danger"></i> <span class="lang" data-en="Swipe left/right" data-bn="ডানে-বামে সোয়াইপ করুন">ডানে-বামে সোয়াইপ করুন</span></span>
            <span class="badge bg-light text-muted border rounded-pill px-2 py-0.5 lang" data-en="5 Emergency Units" data-bn="৫টি জরুরি সেবা" style="font-size: 0.65rem;">৫টি জরুরি সেবা</span>
        </div>
        <div class="splide mobile-app-splide" id="mobileNearbySplide">
            <div class="splide__track">
                <ul class="splide__list" id="mobileNearbyCardsContainer">
                    @php
                        $serviceIconMap = [
                            'police' => ['icon' => 'fa-building-shield', 'color' => 'warning', 'name' => 'পুলিশ স্টেশন', 'en' => 'Police Station', 'url' => url('/services/police')],
                            'ambulance' => ['icon' => 'fa-truck-medical', 'color' => 'primary', 'name' => 'অ্যাম্বুলেন্স', 'en' => 'Ambulance', 'url' => url('/services/ambulance')],
                            'fire_service' => ['icon' => 'fa-fire-extinguisher', 'color' => 'danger', 'name' => 'ফায়ার সার্ভিস', 'en' => 'Fire Service', 'url' => url('/services/fire_service')],
                            'hospital' => ['icon' => 'fa-hospital', 'color' => 'info', 'name' => 'হাসপাতাল', 'en' => 'Hospital', 'url' => url('/services/hospital')],
                            'pharmacy' => ['icon' => 'fa-prescription-bottle-medical', 'color' => 'success', 'name' => '২৪/৭ ফার্মেসি', 'en' => '24/7 Pharmacy', 'url' => url('/services/pharmacy')],
                        ];
                    @endphp

                    @foreach(['police', 'ambulance', 'fire_service', 'hospital', 'pharmacy'] as $stype)
                        @php
                            $sItem = $defaultNearest[$stype] ?? null;
                            $cfg = $serviceIconMap[$stype];
                        @endphp
                        <li class="splide__slide">
                            <div class="app-card p-3 nearby-card h-100" id="mobile-card-{{ $stype }}">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="nearby-service-icon bg-{{ $cfg['color'] }} bg-opacity-10 text-{{ $cfg['color'] }}" style="width: 36px; height: 36px; font-size: 1rem;">
                                            <i class="fa-solid {{ $cfg['icon'] }}"></i>
                                        </div>
                                        <div>
                                            <span class="badge bg-light text-dark small fw-bold lang" data-en="{{ $cfg['en'] }}" data-bn="{{ $cfg['name'] }}">{{ $cfg['name'] }}</span>
                                        </div>
                                    </div>
                                    <span class="nearby-dist-chip dist-chip-val" id="mobile-dist-{{ $stype }}">
                                        <i class="fa-solid fa-route"></i> {{ $sItem->distance_km ?? '0.5' }} কিমি
                                    </span>
                                </div>

                                <div class="mb-2">
                                    <h6 class="fw-bold text-main mb-1 service-name-val text-truncate" id="mobile-name-{{ $stype }}" 
                                        data-name-bn="{{ $sItem->name_bn ?? $cfg['name'] }}" 
                                        data-name-en="{{ $sItem->name_en ?? $cfg['en'] }}" 
                                        title="{{ $sItem->name_bn ?? $sItem->name_en ?? $cfg['name'] }}">{{ $sItem->name_bn ?? $sItem->name_en ?? $cfg['name'] }}</h6>
                                    <small class="text-sub text-truncate d-block service-addr-val" id="mobile-addr-{{ $stype }}" style="font-size: 0.73rem;" title="{{ $sItem->address ?? 'Dhaka, Bangladesh' }}">{{ $sItem->address ?? 'Dhaka, Bangladesh' }}</small>
                                </div>

                                <div class="d-flex gap-2 pt-2 border-top mt-auto align-items-center">
                                    <a href="tel:{{ $sItem->phone ?? '999' }}" class="nearby-call-btn service-phone-val" id="mobile-phone-{{ $stype }}">
                                        <i class="fa-solid fa-phone"></i> <span class="lang" data-en="Call Now" data-bn="কল করুন">কল করুন</span>
                                    </a>
                                    <a href="{{ $cfg['url'] }}" class="nearby-more-btn" title="সকল তালিকা দেখুন" data-en-title="View Full Directory" data-bn-title="সকল তালিকা দেখুন">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <!-- 4. Emergency Helpline Directory -->
    <div class="mobile-section-block">
        <div class="mobile-section-header">
            <h5 class="section-title text-main lang" data-en="Emergency Helpline Directory" data-bn="জরুরি হেল্পলাইন ডিরেক্টরি">জরুরি হেল্পলাইন ডিরেক্টরি</h5>
            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 small fw-semibold lang" data-en="Toll Free" data-bn="টোল ফ্রি">টোল ফ্রি</span>
        </div>
        <div class="row g-2">
            <div class="col-6">
                <a href="tel:999" class="app-card mobile-hotline-card">
                    <div class="d-flex align-items-center gap-2">
                        <div class="mobile-hotline-icon-wrap bg-danger bg-opacity-10 text-danger">
                            <i class="fa-solid fa-phone-volume"></i>
                        </div>
                        <div>
                            <div class="mobile-hotline-num text-danger">999</div>
                            <div class="mobile-hotline-name text-sub lang" data-en="Emergency" data-bn="জরুরি সেবা">জরুরি সেবা</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6">
                <a href="tel:333" class="app-card mobile-hotline-card">
                    <div class="d-flex align-items-center gap-2">
                        <div class="mobile-hotline-icon-wrap bg-primary bg-opacity-10 text-primary">
                            <i class="fa-solid fa-circle-info"></i>
                        </div>
                        <div>
                            <div class="mobile-hotline-num text-primary">333</div>
                            <div class="mobile-hotline-name text-sub lang" data-en="Govt Info" data-bn="তথ্যসেবা">তথ্যসেবা</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6">
                <a href="tel:109" class="app-card mobile-hotline-card">
                    <div class="d-flex align-items-center gap-2">
                        <div class="mobile-hotline-icon-wrap bg-warning bg-opacity-10 text-warning">
                            <i class="fa-solid fa-children"></i>
                        </div>
                        <div>
                            <div class="mobile-hotline-num text-warning">109</div>
                            <div class="mobile-hotline-name text-sub lang" data-en="Women & Child" data-bn="নারী ও শিশু">নারী ও শিশু</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6">
                <a href="tel:16263" class="app-card mobile-hotline-card">
                    <div class="d-flex align-items-center gap-2">
                        <div class="mobile-hotline-icon-wrap bg-success bg-opacity-10 text-success">
                            <i class="fa-solid fa-stethoscope"></i>
                        </div>
                        <div>
                            <div class="mobile-hotline-num text-success">16263</div>
                            <div class="mobile-hotline-name text-sub lang" data-en="Health Desk" data-bn="স্বাস্থ্য বাতায়ন">স্বাস্থ্য বাতায়ন</div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- 5. Platform Overview -->
    <div class="mobile-section-block">
        <div class="mobile-section-header">
            <h5 class="section-title text-main lang" data-en="Platform Overview" data-bn="পরিসংখ্যান ওভারভিউ">পরিসংখ্যান ওভারভিউ</h5>
            <span class="badge bg-light text-muted border rounded-pill px-2 py-0.5 small fw-semibold lang" data-en="Live Data" data-bn="লাইভ তথ্য">লাইভ তথ্য</span>
        </div>
        <div class="row g-2">
            <div class="col-3">
                <div class="app-card stat-card-box py-3">
                    <div class="stat-value text-danger">{{ $counts['donors'] }}</div>
                    <div class="stat-label text-sub lang" data-en="Donors" data-bn="ডোনার">Donors</div>
                </div>
            </div>
            <div class="col-3">
                <div class="app-card stat-card-box py-3">
                    <div class="stat-value text-primary">{{ $counts['total_services'] }}</div>
                    <div class="stat-label text-sub lang" data-en="Units" data-bn="সার্ভিস">Units</div>
                </div>
            </div>
            <div class="col-3">
                <div class="app-card stat-card-box py-3">
                    <div class="stat-value text-warning">{{ $counts['traffic'] }}</div>
                    <div class="stat-label text-sub lang" data-en="Traffic" data-bn="ট্রাফিক">Traffic</div>
                </div>
            </div>
            <div class="col-3">
                <div class="app-card stat-card-box py-3">
                    <div class="stat-value text-success">{{ $counts['missing'] }}</div>
                    <div class="stat-label text-sub lang" data-en="Missing" data-bn="সন্ধান">Missing</div>
                </div>
            </div>
        </div>
    </div>

    <!-- 6. Service Network (All 5 Services + Blood Bank) -->
    <div class="mobile-section-block">
        <div class="mobile-section-header">
            <h5 class="section-title text-main lang" data-en="Service Network" data-bn="সার্ভিস ডিরেক্টরি">সার্ভিস ডিরেক্টরি</h5>
            <span class="badge bg-light text-muted border rounded-pill px-2 py-0.5 small fw-semibold">৬টি ক্যাটাগরি</span>
        </div>
        <div class="row g-2">
            <div class="col-4">
                <a href="{{ url('/services/police') }}" class="app-card service-grid-card bg-yellow-soft">
                    <i class="fa-solid fa-building-shield text-warning"></i>
                    <div class="service-grid-title text-main lang" data-en="Police" data-bn="পুলিশ">Police</div>
                    <div class="service-grid-sub text-sub">৫২০+ ফাঁড়ি</div>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/services/ambulance') }}" class="app-card service-grid-card bg-blue-soft">
                    <i class="fa-solid fa-truck-medical text-primary"></i>
                    <div class="service-grid-title text-main lang" data-en="Ambulance" data-bn="অ্যাম্বুলেন্স">Ambulance</div>
                    <div class="service-grid-sub text-sub">১.২K+ গাড়ি</div>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/services/fire_service') }}" class="app-card service-grid-card bg-pink-soft">
                    <i class="fa-solid fa-fire-extinguisher text-danger"></i>
                    <div class="service-grid-title text-main lang" data-en="Fire Service" data-bn="ফায়ার">Fire</div>
                    <div class="service-grid-sub text-sub">৩৫০+ স্টেশন</div>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/services/hospital') }}" class="app-card service-grid-card bg-cyan-soft">
                    <i class="fa-solid fa-hospital text-info"></i>
                    <div class="service-grid-title text-main lang" data-en="Hospitals" data-bn="হাসপাতাল">Hospital</div>
                    <div class="service-grid-sub text-sub">২৪/৭ ইমার্জেন্সি</div>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/services/pharmacy') }}" class="app-card service-grid-card bg-green-soft">
                    <i class="fa-solid fa-prescription-bottle-medical text-success"></i>
                    <div class="service-grid-title text-main lang" data-en="Pharmacy" data-bn="ফার্মেসি">Pharmacy</div>
                    <div class="service-grid-sub text-sub">২৪/৭ ঔষধ</div>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/blood') }}" class="app-card service-grid-card bg-red-soft">
                    <i class="fa-solid fa-droplet text-danger"></i>
                    <div class="service-grid-title text-main lang" data-en="Blood Bank" data-bn="ব্লাড ব্যাংক">Blood</div>
                    <div class="service-grid-sub text-sub">রক্তদাতা হাব</div>
                </a>
            </div>
        </div>
    </div>

    <!-- 7. Urgent Blood Needs (Splide Infinite Loop Carousel) -->
    <div class="mobile-section-block">
        <div class="mobile-section-header">
            <div>
                <h5 class="section-title text-main lang" data-en="Urgent Blood Needs" data-bn="জরুরী রক্তের আবেদন">Urgent Blood Needs</h5>
            </div>
            <a href="{{ url('/blood/requests') }}" class="text-decoration-none small text-danger fw-bold lang" data-en="View All →" data-bn="সব দেখুন →">সব দেখুন →</a>
        </div>
        @php
            $bloodSlides = $bloodRequests;
            if ($bloodSlides->count() > 0 && $bloodSlides->count() < 4) {
                $multiplier = (int) ceil(4 / $bloodSlides->count());
                $expandedBlood = collect();
                for ($i = 0; $i < $multiplier; $i++) {
                    $expandedBlood = $expandedBlood->concat($bloodSlides);
                }
                $bloodSlides = $expandedBlood;
            }
        @endphp

        @if($bloodSlides->count() > 0)
            <div class="splide mobile-app-splide" id="mobileBloodSplide">
                <div class="splide__track">
                    <ul class="splide__list">
                        @foreach($bloodSlides as $req)
                            <li class="splide__slide">
                                <div class="app-card p-3 h-100 d-flex flex-column justify-content-between text-start">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge bg-danger rounded-pill px-3 py-1 fw-bold fs-6">{{ $req->blood_group }}</span>
                                            <small class="fw-bold text-danger">{{ $req->bags_needed }} ব্যাগ প্রয়োজন</small>
                                        </div>
                                        <h6 class="fw-bold mb-1 text-main text-truncate" title="{{ $req->hospital_name }}">{{ $req->hospital_name }}</h6>
                                        <div class="text-sub small fw-semibold mb-3 text-truncate">
                                            <i class="fa-solid fa-user me-1 text-danger"></i> {{ $req->patient_name }}
                                        </div>
                                    </div>
                                    <a href="tel:{{ $req->phone }}" class="btn btn-dark w-100 rounded-pill fw-bold py-2 mt-auto" style="font-size: 0.88rem;">
                                        <i class="fa-solid fa-phone me-1"></i> <span class="lang" data-en="Call Now" data-bn="কল করুন">কল করুন</span>
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @else
            <div class="app-card p-4 text-center my-2">
                <i class="fa-solid fa-heart-circle-check text-success fs-2 mb-2"></i>
                <div class="small fw-bold text-main lang" data-en="No Urgent Requests" data-bn="রক্তের জরুরি আবেদন নেই">রক্তের জরুরি আবেদন নেই</div>
                <small class="text-sub lang" data-en="All patients accounted for" data-bn="সব রোগীর রক্তের চাহিদা মেটানো হয়েছে">সব রোগীর রক্তের চাহিদা মেটানো হয়েছে</small>
            </div>
        @endif
    </div>

    <!-- 8. Live Traffic Alerts (Splide Infinite Loop Carousel) -->
    <div class="mobile-section-block">
        <div class="mobile-section-header">
            <div>
                <h5 class="section-title text-main lang" data-en="Live Traffic Updates" data-bn="লাইভ ট্রাফিক আপডেট">Live Traffic Updates</h5>
            </div>
            <a href="{{ route('traffic.index') }}" class="text-decoration-none small text-warning fw-bold lang" data-en="View All →" data-bn="সব দেখুন →">সব দেখুন →</a>
        </div>
        @php
            $trafficSlides = $trafficAlerts;
            if ($trafficSlides->count() > 0 && $trafficSlides->count() < 4) {
                $multiplier = (int) ceil(4 / $trafficSlides->count());
                $expandedTraffic = collect();
                for ($i = 0; $i < $multiplier; $i++) {
                    $expandedTraffic = $expandedTraffic->concat($trafficSlides);
                }
                $trafficSlides = $expandedTraffic;
            }
        @endphp

        @if($trafficSlides->count() > 0)
            <div class="splide mobile-app-splide" id="mobileTrafficSplide">
                <div class="splide__track">
                    <ul class="splide__list">
                        @foreach($trafficSlides as $tAlert)
                            @php
                                $catBadge = match($tAlert->category) {
                                    'heavy_traffic' => 'bg-warning text-dark',
                                    'accident' => 'bg-danger text-white',
                                    'road_blocked' => 'bg-dark text-white',
                                    'waterlogging' => 'bg-info text-white',
                                    'vip_movement' => 'bg-primary text-white',
                                    default => 'bg-secondary text-white'
                                };
                                $catLabelBn = match($tAlert->category) {
                                    'heavy_traffic' => 'তীব্র জ্যাম',
                                    'accident' => 'দুর্ঘটনা',
                                    'road_blocked' => 'সড়ক বন্ধ',
                                    'waterlogging' => 'জলাবদ্ধতা',
                                    'vip_movement' => 'ভিআইপি মুভমেন্ট',
                                    default => $tAlert->category
                                };
                            @endphp
                            <li class="splide__slide">
                                <div class="app-card p-3 h-100 d-flex flex-column justify-content-between text-start">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge {{ $catBadge }} rounded-pill px-2.5 py-1 small fw-bold" style="font-size: 0.68rem;">
                                                {{ $catLabelBn }}
                                            </span>
                                            <span class="text-sub small fw-medium" style="font-size: 0.68rem;">
                                                <i class="fa-regular fa-clock"></i> {{ $tAlert->created_at->diffForHumans() }}
                                            </span>
                                        </div>
                                        <h6 class="fw-bold mb-1 text-main text-truncate" style="font-size: 0.9rem;">{{ $tAlert->road_name }}</h6>
                                        <small class="text-sub text-truncate d-block mb-2" style="font-size: 0.72rem;">
                                            <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $tAlert->city }}
                                        </small>
                                        @if($tAlert->note)
                                            <p class="text-sub small mb-2 text-truncate-2" style="font-size: 0.72rem; line-height: 1.4;">{{ $tAlert->note }}</p>
                                        @endif
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-auto">
                                        <span class="badge bg-light text-primary border rounded-pill px-2 py-1 small fw-bold" style="font-size: 0.7rem;">
                                            <i class="fa-solid fa-thumbs-up me-1"></i> {{ $tAlert->upvotes }}
                                        </span>
                                        <a href="{{ route('traffic.index') }}" class="small text-decoration-none fw-semibold text-warning" style="font-size: 0.75rem;">
                                            <span class="lang" data-en="Details →" data-bn="বিস্তারিত →">বিস্তারিত →</span>
                                        </a>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @else
            <div class="app-card p-4 text-center my-2">
                <i class="fa-solid fa-road-circle-check text-success fs-2 mb-1"></i>
                <div class="small fw-bold text-main lang" data-en="Roads are Clear" data-bn="সড়ক স্বাভাবিক">সড়ক স্বাভাবিক</div>
                <small class="text-sub lang" data-en="No traffic jams reported" data-bn="কোনো জ্যামের রিপোর্ট নেই">কোনো জ্যামের রিপোর্ট নেই</small>
            </div>
        @endif
    </div>

    <!-- 9. Missing Trace Alerts (Splide Infinite Loop Carousel) -->
    <div class="mobile-section-block">
        <div class="mobile-section-header">
            <div>
                <h5 class="section-title text-main lang" data-en="Emergency Missing Trace" data-bn="জরুরি সন্ধান (Missing)">জরুরি সন্ধান (Missing)</h5>
            </div>
            <a href="{{ route('missing.index') }}" class="text-decoration-none small text-danger fw-bold lang" data-en="View All →" data-bn="সব দেখুন →">সব দেখুন →</a>
        </div>
        @php
            $missingSlides = $missingAlerts;
            if ($missingSlides->count() > 0 && $missingSlides->count() < 4) {
                $multiplier = (int) ceil(4 / $missingSlides->count());
                $expandedMissing = collect();
                for ($i = 0; $i < $multiplier; $i++) {
                    $expandedMissing = $expandedMissing->concat($missingSlides);
                }
                $missingSlides = $expandedMissing;
            }
        @endphp

        @if($missingSlides->count() > 0)
            <div class="splide mobile-app-splide" id="mobileMissingSplide">
                <div class="splide__track">
                    <ul class="splide__list">
                        @foreach($missingSlides as $mAlert)
                            <li class="splide__slide">
                                <div class="app-card p-3 h-100 d-flex flex-column justify-content-between text-start">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-0.5 small fw-bold" style="font-size: 0.68rem;">
                                                {{ ucfirst($mAlert->category) }}
                                            </span>
                                            @if($mAlert->reward)
                                                <span class="badge bg-warning text-dark rounded-pill px-2 py-0.5 small fw-bold" style="font-size: 0.65rem;">
                                                    {{ $mAlert->reward }}
                                                </span>
                                            @endif
                                        </div>
                                        <h6 class="fw-bold mb-1 text-main text-truncate" style="font-size: 0.9rem;">
                                            <a href="{{ route('missing.show', $mAlert->id) }}" class="text-decoration-none text-reset">
                                                {{ $mAlert->title }}
                                            </a>
                                        </h6>
                                        <small class="text-sub text-truncate d-block mb-2" style="font-size: 0.72rem;">
                                            <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $mAlert->last_seen_location }}
                                        </small>
                                    </div>
                                    <div class="d-flex gap-2 pt-2 border-top mt-auto align-items-center">
                                        <a href="tel:{{ $mAlert->contact_phone }}" class="btn btn-outline-danger btn-sm rounded-pill px-2 py-1 fw-bold flex-grow-1" style="font-size: 0.75rem;">
                                            <i class="fa-solid fa-phone me-1"></i> <span class="lang" data-en="Call" data-bn="কল">কল</span>
                                        </a>
                                        <a href="{{ route('missing.show', $mAlert->id) }}" class="btn btn-danger btn-sm rounded-pill px-2 py-1 fw-bold text-white" style="font-size: 0.75rem;">
                                            <span class="lang" data-en="Details" data-bn="বিস্তারিত">বিস্তারিত</span>
                                        </a>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @else
            <div class="app-card p-4 text-center my-2">
                <i class="fa-solid fa-shield-heart text-success fs-2 mb-1"></i>
                <div class="small fw-bold text-main lang" data-en="No Missing Reports" data-bn="নিখোঁজ রিপোর্ট নেই">নিখোঁজ রিপোর্ট নেই</div>
                <small class="text-sub lang" data-en="All cases resolved" data-bn="সবাই সুরক্ষিত রয়েছে">সবাই সুরক্ষিত রয়েছে</small>
            </div>
        @endif
    </div>

    <!-- 10. Campaign -->
    <div class="mobile-section-block">
        <div class="campaign-card">
            <div style="position: relative; z-index: 1;">
                <span class="badge bg-danger rounded-pill px-3 py-2 mb-3 fw-bold lang" data-en="Upcoming Event" data-bn="আসন্ন ইভেন্ট">Upcoming Event</span>
                <h4 class="fw-bold mb-2 lang" data-en="Mega Blood Camp 2026" data-bn="মেগা ব্লাড ক্যাম্প ২০২৬">Mega Blood Camp 2026</h4>
                <p class="small opacity-75 fw-bold mb-4"><i class="fa-solid fa-location-dot me-1"></i> TSC, Dhaka University • 10 Aug</p>
                <a href="{{ url('/blood') }}" class="btn btn-light rounded-pill px-4 py-2 fw-bold lang text-decoration-none text-dark" data-en="Join Now" data-bn="অংশগ্রহণ করুন">Join Now</a>
            </div>
        </div>
    </div>

    <!-- 11. Native App Quick First Aid Guide (Splide Infinite Loop Carousel) -->
    <div class="mobile-section-block">
        <div class="mobile-section-header">
            <h5 class="section-title text-main lang" data-en="First Aid Quick Guide" data-bn="প্রাথমিক চিকিৎসা গাইড">First Aid Quick Guide</h5>
            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 small fw-bold">Life Saving</span>
        </div>
        <div class="splide mobile-app-splide" id="mobileFirstAidSplide">
            <div class="splide__track">
                <ul class="splide__list">
                    <li class="splide__slide">
                        <div class="app-card p-3 h-100 text-start" onclick="openFirstAidModal('bleeding')" style="cursor: pointer;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-danger rounded-circle p-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="fa-solid fa-droplet"></i></span>
                                <span class="fw-bold text-main small lang" data-en="Severe Bleeding" data-bn="তীব্র রক্তপাত বন্ধ">Severe Bleeding</span>
                            </div>
                            <p class="text-sub small mb-0 opacity-75" style="font-size: 0.75rem;">ক্ষতস্থানে সরাসরি চাপ দিন ও পরিষ্কার কাপড় ব্যবহার করুন</p>
                        </div>
                    </li>
                    <li class="splide__slide">
                        <div class="app-card p-3 h-100 text-start" onclick="openFirstAidModal('cpr')" style="cursor: pointer;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-warning rounded-circle p-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="fa-solid fa-heart-pulse"></i></span>
                                <span class="fw-bold text-main small lang" data-en="CPR & Heart Attack" data-bn="সিপিআর ও হার্ট অ্যাটাক">CPR & Heart Attack</span>
                            </div>
                            <p class="text-sub small mb-0 opacity-75" style="font-size: 0.75rem;">বুকে দ্রুত প্রতি মিনিটে ১০০-১২০ বার চাপ দিন</p>
                        </div>
                    </li>
                    <li class="splide__slide">
                        <div class="app-card p-3 h-100 text-start" onclick="openFirstAidModal('burn')" style="cursor: pointer;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-danger rounded-circle p-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="fa-solid fa-fire"></i></span>
                                <span class="fw-bold text-main small lang" data-en="Burn Care" data-bn="আগুনে পোড়া">Burn Care</span>
                            </div>
                            <p class="text-sub small mb-0 opacity-75" style="font-size: 0.75rem;">পোড়া জায়গায় ২০ মিনিট স্বাভাবিক পানি ঢালুন</p>
                        </div>
                    </li>
                    <li class="splide__slide">
                        <div class="app-card p-3 h-100 text-start" onclick="openFirstAidModal('stroke')" style="cursor: pointer;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-info rounded-circle p-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="fa-solid fa-brain"></i></span>
                                <span class="fw-bold text-main small lang" data-en="Stroke (FAST)" data-bn="স্ট্রোক টেস্ট (FAST)">Stroke (FAST)</span>
                            </div>
                            <p class="text-sub small mb-0 opacity-75" style="font-size: 0.75rem;">মুখ বেঁকে যাওয়া বা হাত অবশ হলে দ্রুত ৯৯৯ কল দিন</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- 12. Transparency & Legal Safety Disclaimer (Mobile) -->
    <div class="mobile-section-block mb-3">
        <div class="card border-0 rounded-4 p-3" style="background: rgba(0, 0, 0, 0.03); border: 1px solid rgba(0, 0, 0, 0.05) !important;">
            <div class="d-flex align-items-start gap-2">
                <i class="fa-solid fa-shield-halved text-muted mt-1 flex-shrink-0"></i>
                <div class="text-sub small" style="font-size: 0.78rem; line-height: 1.55;">
                    <span class="lang" data-en="Information Notice: Proyojon is an open citizen information directory. All helpline numbers, including 999 and 333, are in the public domain. This platform is not a government or law enforcement agency." data-bn="তথ্য নির্দেশিকা: প্রয়োজন (Proyojon) একটি উন্মুক্ত নাগরিক তথ্য সহায়িকা। ৯৯৯ ও ৩৩৩ সহ সকল হটলাইন নম্বর উন্মুক্ত পাবলিক ডোমেইনের অন্তর্ভুক্ত। এই প্ল্যাটফর্ম কোনো সরকারি বা আইনপ্রয়োগকারী সংস্থা নয়।">তথ্য নির্দেশিকা: প্রয়োজন (Proyojon) একটি উন্মুক্ত নাগরিক তথ্য সহায়িকা। ৯৯৯ ও ৩৩৩ সহ সকল হটলাইন নম্বর উন্মুক্ত পাবলিক ডোমেইনের অন্তর্ভুক্ত। এই প্ল্যাটফর্ম কোনো সরকারি বা আইনপ্রয়োগকারী সংস্থা নয়।</span>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>

<!-- =======================================================
     DESKTOP LAYOUT (Commercial SaaS & Private Tech Polish)
     ======================================================= -->
<div class="d-none d-lg-block py-4">

    <!-- 1. HERO & HOTLINES (Generous py-5 breathing room) -->
    <section class="desktop-hero-clean py-4 mb-5">
        <div class="row align-items-center g-4 g-xl-5">
            <div class="col-lg-7">
                <!-- Live Status Badge -->
                <div class="desktop-live-badge px-3 py-2 rounded-pill mb-4">
                    <span class="pulse-dot me-2"></span>
                    <span class="small fw-semibold lang" data-en="🛡️ Open Citizen Directory & Community Support Network" data-bn="🛡️ উন্মুক্ত নাগরিক ডিরেক্টরি ও কমিউনিটি সহায়তা নেটওয়ার্ক">🛡️ উন্মুক্ত নাগরিক ডিরেক্টরি ও কমিউনিটি সহায়তা নেটওয়ার্ক</span>
                </div>

                <!-- Modern Clean Heading -->
                <h1 class="desktop-hero-title mb-3">
                    <span class="lang" data-en="Emergency Contact in Crisis, By Your Side for Everyday Needs." data-bn="বিপদে জরুরি যোগাযোগ, প্রতিদিনের প্রয়োজনে আপনার পাশে।">বিপদে জরুরি যোগাযোগ, প্রতিদিনের প্রয়োজনে আপনার পাশে।</span>
                </h1>

                <!-- Crisp Subtitle -->
                <p class="desktop-hero-sub text-sub mb-4">
                    <span class="lang" data-en="Reliable citizen guide for nearest blood donors, ambulances, hospitals, police, and traffic updates in emergencies." data-bn="জরুরি মুহূর্তে নিকটস্থ  রক্তদাতা, অ্যাম্বুলেন্স, হাসপাতাল, পুলিশ ও ট্রাফিক তথ্যের নির্ভরযোগ্য নাগরিক সহায়িকা।">জরুরি মুহূর্তে নিকটস্থ  রক্তদাতা, অ্যাম্বুলেন্স, হাসপাতাল, পুলিশ ও ট্রাফিক তথ্যের নির্ভরযোগ্য নাগরিক সহায়িকা।</span>
                </p>

                <!-- Clean Actions -->
                <div class="d-flex flex-wrap gap-3 align-items-center mb-2">
                    <button type="button" onclick="triggerSOS()" class="desktop-hero-sos-btn">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span class="lang" data-en="Send Emergency SOS" data-bn="জরুরী এসওএস">Send Emergency SOS</span>
                    </button>

                    <a href="{{ route('blood.request.create') }}" class="desktop-hero-secondary-btn">
                        <i class="fa-solid fa-droplet text-danger me-2"></i>
                        <span class="lang" data-en="Request Blood" data-bn="রক্তের আবেদন">Request Blood</span>
                    </a>

                    <a href="{{ url('/blood/donors') }}" class="desktop-hero-ghost-btn">
                        <i class="fa-solid fa-magnifying-glass me-2"></i>
                        <span class="lang" data-en="Find Donors" data-bn="ডোনার খুঁজুন">Find Donors</span>
                    </a>
                </div>
            </div>

            <!-- Right Column: 4 Ambient Tinted Hotline Cards -->
            <div class="col-lg-5">
                <div class="desktop-hotline-panel p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                        <span class="small fw-bold text-sub text-uppercase tracking-wider lang" data-en="Emergency Helpline Directory (Public Service)" data-bn="জরুরি হেল্পলাইন ডিরেক্টরি (পাবলিক সার্ভিস)" style="font-size: 0.75rem;">জরুরি হেল্পলাইন ডিরেক্টরি (পাবলিক সার্ভিস)</span>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 small fw-semibold lang" data-en="Direct Dial" data-bn="সরাসরি ডায়াল" style="font-size: 0.72rem;">সরাসরি ডায়াল</span>
                    </div>

                    <div class="row g-3">
                        <!-- 999 -->
                        <div class="col-6">
                            <a href="tel:999" class="desktop-hotline-item tint-red text-decoration-none">
                                <div class="hotline-num text-danger">999</div>
                                <div class="hotline-name text-main lang" data-en="National Emergency" data-bn="জাতীয় জরুরী সেবা">জাতীয় জরুরী সেবা</div>
                                <div class="hotline-desc text-sub lang" data-en="Police • Fire • Ambulance" data-bn="পুলিশ • ফায়ার • অ্যাম্বুলেন্স">পুলিশ • ফায়ার • অ্যাম্বুলেন্স</div>
                            </a>
                        </div>
                        <!-- 333 -->
                        <div class="col-6">
                            <a href="tel:333" class="desktop-hotline-item tint-blue text-decoration-none">
                                <div class="hotline-num text-primary">333</div>
                                <div class="hotline-name text-main lang" data-en="Citizen & Govt Info" data-bn="সরকারি তথ্যসেবা">সরকারি তথ্যসেবা</div>
                                <div class="hotline-desc text-sub lang" data-en="Relief & Citizen Services" data-bn="নাগরিক সেবা ও ত্রাণ">নাগরিক সেবা ও ত্রাণ</div>
                            </a>
                        </div>
                        <!-- 109 -->
                        <div class="col-6">
                            <a href="tel:109" class="desktop-hotline-item tint-amber text-decoration-none">
                                <div class="hotline-num text-warning">109</div>
                                <div class="hotline-name text-main lang" data-en="Women & Child Helpline" data-bn="নারী ও শিশু সুরক্ষা">নারী ও শিশু সুরক্ষা</div>
                                <div class="hotline-desc text-sub lang" data-en="Legal & Emergency Aid" data-bn="আইনি ও তাৎক্ষণিক উদ্ধার">আইনি ও তাৎক্ষণিক উদ্ধার</div>
                            </a>
                        </div>
                        <!-- 16263 -->
                        <div class="col-6">
                            <a href="tel:16263" class="desktop-hotline-item tint-green text-decoration-none">
                                <div class="hotline-num text-success">16263</div>
                                <div class="hotline-name text-main lang" data-en="National Health Desk" data-bn="স্বাস্থ্য বাতায়ন">স্বাস্থ্য বাতায়ন</div>
                                <div class="hotline-desc text-sub lang" data-en="24/7 Doctor Consult" data-bn="২৪/৭ ডাক্তার পরামর্শ">২৪/৭ ডাক্তার পরামর্শ</div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. NEARBY EMERGENCY SHORTLIST (Spacious Row with g-4 gap & p-4 breathing room) -->
    <section class="nearby-section-container my-5">
        <!-- Section Header with mb-4 & Clear Hierarchy -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <h4 class="fw-bold text-main mb-0 lang" data-en="Nearest Emergency Units" data-bn="নিকটস্থ জরুরী সেবাসমূহ">নিকটস্থ জরুরী সেবাসমূহ</h4>
                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2-5 py-1 small fw-bold lang" data-en="Live Distance" data-bn="লাইভ দূরত্ব" style="font-size: 0.75rem;">লাইভ দূরত্ব</span>
                </div>
                <p class="text-sub small fw-medium mt-1 mb-0 lang" data-en="Top 5 verified emergency units nearest to your location:" data-bn="আপনার বর্তমান অবস্থানের সবচেয়ে কাছের ৫টি যাচাইকৃত জরুরী ইউনিট:">আপনার বর্তমান অবস্থানের সবচেয়ে কাছের ৫টি যাচাইকৃত জরুরী ইউনিট:</p>
            </div>

            <!-- Location Indicators & GPS -->
            <div class="d-flex align-items-center gap-2">
                <span class="desktop-location-badge">
                    <i class="fa-solid fa-location-dot text-danger me-1"></i> <span class="current-location-text">{{ $defaultLocationName }}</span>
                </span>
                <button type="button" onclick="detectUserLocation()" class="desktop-gps-btn" title="জিপিএস দিয়ে স্বয়ংক্রিয়ভাবে নিকটস্থ সেবা খুঁজুন" data-en-title="Auto-detect nearest units via GPS" data-bn-title="জিপিএস দিয়ে স্বয়ংক্রিয়ভাবে নিকটস্থ সেবা খুঁজুন">
                    <i class="fa-solid fa-location-arrow text-danger me-1"></i> <span class="lang" data-en="GPS" data-bn="জিপিএস">জিপিএস</span>
                </button>
            </div>
        </div>

        <!-- Clean Location Quick Chips -->
        <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
            <span class="text-sub small fw-semibold me-1 lang" data-en="Area:" data-bn="এলাকা:">এলাকা:</span>
            <span class="nearby-loc-chip active" data-loc="mirpur" onclick="selectAreaLocation('mirpur', 23.8069, 90.3685, this)"><span class="lang" data-en="Mirpur" data-bn="মিরপুর">মিরপুর</span></span>
            <span class="nearby-loc-chip" data-loc="dhanmondi" onclick="selectAreaLocation('dhanmondi', 23.7461, 90.3742, this)"><span class="lang" data-en="Dhanmondi" data-bn="ধানমন্ডি">ধানমন্ডি</span></span>
            <span class="nearby-loc-chip" data-loc="gulshan" onclick="selectAreaLocation('gulshan', 23.7892, 90.4135, this)"><span class="lang" data-en="Gulshan" data-bn="গুলশান">গুলশান</span></span>
            <span class="nearby-loc-chip" data-loc="uttara" onclick="selectAreaLocation('uttara', 23.8732, 90.3957, this)"><span class="lang" data-en="Uttara" data-bn="উত্তরা">উত্তরা</span></span>
            <span class="nearby-loc-chip" data-loc="motijheel" onclick="selectAreaLocation('motijheel', 23.7330, 90.4172, this)"><span class="lang" data-en="Motijheel" data-bn="মতিঝিল">মতিঝিল</span></span>
            <span class="nearby-loc-chip" data-loc="mohammadpur" onclick="selectAreaLocation('mohammadpur', 23.7600, 90.3550, this)"><span class="lang" data-en="Mohammadpur" data-bn="মোহাম্মদপুর">মোহাম্মদপুর</span></span>
        </div>

        <!-- 5 Balanced Proximity Cards (p-4 padding, g-3/g-xl-4 gap) -->
        <div class="row g-3 g-xl-4" id="desktopNearbyCardsContainer">
            @foreach(['police', 'ambulance', 'fire_service', 'hospital', 'pharmacy'] as $stype)
                @php
                    $sItem = $defaultNearest[$stype] ?? null;
                    $cfg = $serviceIconMap[$stype];
                @endphp
                <div class="col-xl-custom col-lg-4 col-md-6">
                    <div class="nearby-card" id="desktop-card-{{ $stype }}">
                        <div>
                            <!-- Header with icon and distance -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="nearby-service-icon bg-{{ $cfg['color'] }} bg-opacity-10 text-{{ $cfg['color'] }}">
                                    <i class="fa-solid {{ $cfg['icon'] }}"></i>
                                </div>
                                <span class="nearby-dist-chip dist-chip-val" id="desktop-dist-{{ $stype }}">
                                    <i class="fa-solid fa-route"></i> {{ $sItem->distance_km ?? '0.5' }} কিমি
                                </span>
                            </div>

                            <!-- Service Type Tag -->
                            <div class="text-sub fw-semibold small mb-1 lang" data-en="{{ $cfg['en'] }}" data-bn="{{ $cfg['name'] }}" style="font-size: 0.75rem; letter-spacing: 0.2px;">{{ $cfg['name'] }}</div>

                            <!-- Name -->
                            <h6 class="fw-bold text-main mb-1 service-name-val text-truncate" id="desktop-name-{{ $stype }}" 
                                data-name-bn="{{ $sItem->name_bn ?? $cfg['name'] }}" 
                                data-name-en="{{ $sItem->name_en ?? $cfg['en'] }}" 
                                title="{{ $sItem->name_bn ?? $sItem->name_en ?? $cfg['name'] }}" style="font-size: 0.95rem;">
                                {{ $sItem->name_bn ?? $sItem->name_en ?? $cfg['name'] }}
                            </h6>

                            <!-- Address -->
                            <p class="text-sub small mb-3 service-addr-val text-truncate" id="desktop-addr-{{ $stype }}" style="font-size: 0.78rem;" title="{{ $sItem->address ?? 'Dhaka, Bangladesh' }}">
                                <i class="fa-solid fa-map-marker-alt text-danger me-1"></i> {{ $sItem->address ?? 'Dhaka, Bangladesh' }}
                            </p>
                        </div>

                        <!-- Actions Row (Sleek call button and matching more button) -->
                        <div class="pt-3 border-top d-flex gap-2 align-items-center">
                            <a href="tel:{{ $sItem->phone ?? '999' }}" class="nearby-call-btn service-phone-val" id="desktop-phone-{{ $stype }}">
                                <i class="fa-solid fa-phone"></i> <span class="lang" data-en="Call Now" data-bn="কল করুন">কল করুন</span>
                            </a>
                            <a href="{{ $cfg['url'] }}" class="nearby-more-btn" title="সকল তালিকা দেখুন" data-en-title="View Full Directory" data-bn-title="সকল তালিকা দেখুন">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- 3. INTERACTIVE PILL SEARCH BAR (Spacious container) -->
    <section class="my-5">
        <div class="desktop-search-console p-2 px-4 rounded-pill">
            <form id="desktopEmergencySearchForm" onsubmit="handleDesktopSearch(event)" class="d-flex align-items-center gap-2 w-100">
                <!-- Service Type -->
                <div class="d-flex align-items-center gap-1 flex-shrink-0" style="min-width: 175px;">
                    <i class="fa-solid fa-layer-group text-danger ms-2" style="font-size: 0.9rem;"></i>
                    <select id="desktopServiceType" class="form-select border-0 bg-transparent py-2 fw-semibold text-main shadow-none" style="font-size: 0.9rem;">
                        <option value="police" data-en="Police Stations" data-bn="থানা ও ফাঁড়ি">থানা ও ফাঁড়ি (Police)</option>
                        <option value="ambulance" data-en="Ambulance Services" data-bn="অ্যাম্বুলেন্স">অ্যাম্বুলেন্স (Ambulance)</option>
                        <option value="fire_service" data-en="Fire Stations" data-bn="ফায়ার সার্ভিস">ফায়ার সার্ভিস (Fire)</option>
                        <option value="hospital" data-en="Hospitals & ICU" data-bn="হাসপাতাল">হাসপাতাল (Hospitals)</option>
                        <option value="pharmacy" data-en="24/7 Pharmacies" data-bn="ফার্মেসি (২৪/৭)">ফার্মেসি (24/7)</option>
                        <option value="blood" data-en="Blood Banks" data-bn="ব্লাড ব্যাংক">ব্লাড ব্যাংক (Blood)</option>
                    </select>
                </div>

                <div class="vr my-2 opacity-25"></div>

                <!-- District -->
                <div class="d-flex align-items-center gap-1 flex-shrink-0" style="min-width: 165px;">
                    <i class="fa-solid fa-map-pin text-primary ms-1" style="font-size: 0.9rem;"></i>
                    <select id="desktopDistrict" class="form-select border-0 bg-transparent py-2 fw-semibold text-main shadow-none" style="font-size: 0.9rem;">
                        <option value="" data-en="All Bangladesh" data-bn="সারাদেশ (সব জেলা)">সারাদেশ (All)</option>
                        @foreach($popularDistricts as $dist)
                            <option value="{{ $dist }}">{{ $dist }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="vr my-2 opacity-25"></div>

                <!-- Keyword Query -->
                <div class="d-flex align-items-center gap-2 flex-grow-1">
                    <i class="fa-solid fa-magnifying-glass text-sub ms-1" style="font-size: 0.9rem;"></i>
                    <input type="text" id="desktopQuery" class="form-control border-0 bg-transparent py-2 fw-semibold text-main shadow-none" 
                        data-en-placeholder="Search by area, station or service (e.g. Mirpur, ICU)..." 
                        data-bn-placeholder="এলাকা বা নাম লিখুন (যেমন: Mirpur, Dhanmondi, ICU...)" 
                        placeholder="এলাকা বা নাম লিখুন (যেমন: Mirpur, Dhanmondi, ICU...)" style="font-size: 0.9rem;">
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-danger rounded-pill px-4 py-2 fw-semibold d-flex align-items-center gap-2 flex-shrink-0" style="font-size: 0.9rem;">
                    <span class="lang" data-en="Search" data-bn="খুঁজুন">খুঁজুন</span>
                    <i class="fa-solid fa-arrow-right" style="font-size: 0.8rem;"></i>
                </button>
            </form>
        </div>
    </section>

    <!-- 4. SERVICES DIRECTORY (Spacious py-4 px-3 with g-4 gap) -->
    <section class="my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1 text-main lang" data-en="Emergency Directory" data-bn="জরুরী সেবা ডিরেক্টরি">জরুরী সেবা ডিরেক্টরি</h4>
                <p class="text-sub small fw-medium mt-1 mb-0 lang" data-en="Verified emergency phone numbers and geo-locations nationwide" data-bn="সারাদেশের ভেরিফাইড জরুরী ইউনিটের ফোন নম্বর ও লোকেশন">সারাদেশের ভেরিফাইড জরুরী ইউনিটের ফোন নম্বর ও লোকেশন</p>
            </div>
            <a href="{{ url('/services/police') }}" class="desktop-subtle-link lang" data-en="View Full Directory →" data-bn="সকল সেবা দেখুন →">সকল সেবা দেখুন →</a>
        </div>

        <div class="row g-3 g-xl-4">
            <div class="col-lg-2 col-md-4 col-sm-6">
                <a href="{{ url('/services/police') }}" class="desktop-service-clean-card text-decoration-none">
                    <div class="service-icon-clean text-warning">
                        <i class="fa-solid fa-building-shield"></i>
                    </div>
                    <h6 class="fw-bold text-main mb-1 lang" data-en="Police" data-bn="পুলিশ">পুলিশ</h6>
                    <small class="text-sub lang" data-en="520+ Outposts" data-bn="৫২০+ থানা ও ফাঁড়ি">৫২০+ থানা ও ফাঁড়ি</small>
                </a>
            </div>

            <div class="col-lg-2 col-md-4 col-sm-6">
                <a href="{{ url('/services/ambulance') }}" class="desktop-service-clean-card text-decoration-none">
                    <div class="service-icon-clean text-primary">
                        <i class="fa-solid fa-truck-medical"></i>
                    </div>
                    <h6 class="fw-bold text-main mb-1 lang" data-en="Ambulance" data-bn="অ্যাম্বুলেন্স">অ্যাম্বুলেন্স</h6>
                    <small class="text-sub lang" data-en="1,200+ Fleets" data-bn="১,২০০+ গাড়ি">১,২০০+ গাড়ি</small>
                </a>
            </div>

            <div class="col-lg-2 col-md-4 col-sm-6">
                <a href="{{ url('/services/fire_service') }}" class="desktop-service-clean-card text-decoration-none">
                    <div class="service-icon-clean text-danger">
                        <i class="fa-solid fa-fire-extinguisher"></i>
                    </div>
                    <h6 class="fw-bold text-main mb-1 lang" data-en="Fire Service" data-bn="ফায়ার সার্ভিস">ফায়ার সার্ভিস</h6>
                    <small class="text-sub lang" data-en="350+ Stations" data-bn="৩৫০+ স্টেশন">৩৫০+ স্টেশন</small>
                </a>
            </div>

            <div class="col-lg-2 col-md-4 col-sm-6">
                <a href="{{ url('/services/hospital') }}" class="desktop-service-clean-card text-decoration-none">
                    <div class="service-icon-clean text-info">
                        <i class="fa-solid fa-hospital"></i>
                    </div>
                    <h6 class="fw-bold text-main mb-1 lang" data-en="Hospitals" data-bn="হাসপাতাল">হাসপাতাল</h6>
                    <small class="text-sub lang" data-en="2,400+ Units" data-bn="জরুরী ও আইসিইউ">জরুরী ও আইসিইউ</small>
                </a>
            </div>

            <div class="col-lg-2 col-md-4 col-sm-6">
                <a href="{{ url('/services/pharmacy') }}" class="desktop-service-clean-card text-decoration-none">
                    <div class="service-icon-clean text-success">
                        <i class="fa-solid fa-prescription-bottle-medical"></i>
                    </div>
                    <h6 class="fw-bold text-main mb-1 lang" data-en="24/7 Pharmacy" data-bn="২৪/৭ ফার্মেসি">২৪/৭ ফার্মেসি</h6>
                    <small class="text-sub lang" data-en="4,800+ Stores" data-bn="সার্বক্ষণিক ঔষধ">সার্বক্ষণিক ঔষধ</small>
                </a>
            </div>

            <div class="col-lg-2 col-md-4 col-sm-6">
                <a href="{{ url('/blood') }}" class="desktop-service-clean-card text-decoration-none">
                    <div class="service-icon-clean text-danger">
                        <i class="fa-solid fa-droplet"></i>
                    </div>
                    <h6 class="fw-bold text-main mb-1 lang" data-en="Blood Bank" data-bn="ব্লাড ব্যাংক">ব্লাড ব্যাংক</h6>
                    <small class="text-sub lang" data-en="Donor Network" data-bn="রক্তদাতা নেটওয়ার্ক">রক্তদাতা নেটওয়ার্ক</small>
                </a>
            </div>
        </div>
    </section>

    <!-- 4.1 LIVE COMMUNITY TRAFFIC WATCH -->
    <section class="my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 border" style="background: rgba(245, 158, 11, 0.08); border-color: rgba(245, 158, 11, 0.2) !important;">
                    <i class="fa-solid fa-traffic-light text-warning"></i>
                    <span class="small fw-bold text-warning lang" data-en="Live Road Conditions" data-bn="লাইভ ট্রাফিক ও সড়ক অবস্থা">লাইভ ট্রাফিক ও সড়ক অবস্থা</span>
                </div>
                <h4 class="fw-bold mb-1 text-main lang" data-en="Community Traffic Updates" data-bn="কমিউনিটি ট্রাফিক আপডেট">কমিউনিটি ট্রাফিক আপডেট</h4>
                <p class="text-sub small fw-medium mt-1 mb-0 lang" data-en="Live congestion, blockades, and route alerts reported by citizens" data-bn="নাগরিকদের সরাসরি শেয়ার করা জ্যাম, সড়ক বিঘ্নতা ও বিকল্প রুটের রিয়েল-টাইম তথ্য">নাগরিকদের সরাসরি শেয়ার করা জ্যাম, সড়ক বিঘ্নতা ও বিকল্প রুটের রিয়েল-টাইম তথ্য</p>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <a href="{{ route('traffic.create') }}" class="btn btn-outline-warning btn-sm rounded-pill px-3 py-2 fw-bold text-dark d-none d-md-inline-flex align-items-center gap-1">
                    <i class="fa-solid fa-plus-circle"></i> <span class="lang" data-en="Post Alert" data-bn="অ্যালার্ট দিন">অ্যালার্ট দিন</span>
                </a>
                <a href="{{ route('traffic.index') }}" class="desktop-subtle-link lang" data-en="View All Alerts →" data-bn="সকল ট্রাফিক অ্যালার্ট →">সকল ট্রাফিক অ্যালার্ট →</a>
            </div>
        </div>

        <div class="row g-3 g-xl-4">
            @forelse($trafficAlerts as $tAlert)
                @php
                    $catBadge = match($tAlert->category) {
                        'heavy_traffic' => 'bg-warning text-dark',
                        'accident' => 'bg-danger text-white',
                        'road_blocked' => 'bg-dark text-white',
                        'waterlogging' => 'bg-info text-white',
                        'vip_movement' => 'bg-primary text-white',
                        default => 'bg-secondary text-white'
                    };
                    $catLabelBn = match($tAlert->category) {
                        'heavy_traffic' => 'তীব্র জ্যাম',
                        'accident' => 'দুর্ঘটনা',
                        'road_blocked' => 'সড়ক বন্ধ',
                        'waterlogging' => 'জলাবদ্ধতা',
                        'vip_movement' => 'ভিআইপি মুভমেন্ট',
                        default => $tAlert->category
                    };
                    $catLabelEn = ucfirst(str_replace('_', ' ', $tAlert->category));
                @endphp
                <div class="col-lg-4 col-md-6">
                    <div class="desktop-request-clean-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge {{ $catBadge }} rounded-pill px-3 py-1 small fw-bold">
                                    <span class="lang" data-en="{{ $catLabelEn }}" data-bn="{{ $catLabelBn }}">{{ $catLabelBn }}</span>
                                </span>
                                <span class="text-sub small fw-medium">
                                    <i class="fa-regular fa-clock me-1"></i> {{ $tAlert->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <h6 class="fw-bold text-main mb-1 text-truncate" style="font-size: 1rem;">{{ $tAlert->road_name }}</h6>
                            <p class="text-sub small mb-2">
                                <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $tAlert->city }}
                            </p>
                            @if($tAlert->note)
                                <div class="p-2-5 rounded-3 mb-3 small text-sub" style="background: rgba(0,0,0,0.025); font-size: 0.8rem; line-height: 1.45;">
                                    {{ $tAlert->note }}
                                </div>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-auto">
                            <span class="badge bg-light text-primary border rounded-pill px-3 py-1-5 small fw-semibold">
                                <i class="fa-solid fa-thumbs-up me-1"></i> {{ $tAlert->upvotes }} <span class="lang" data-en="Verified" data-bn="ভেরিফাইড">ভেরিফাইড</span>
                            </span>
                            @if($tAlert->lat && $tAlert->lng)
                                <a href="https://www.google.com/maps?q={{ $tAlert->lat }},{{ $tAlert->lng }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-1">
                                    <i class="fa-solid fa-map-location-dot me-1"></i> <span class="lang" data-en="Map" data-bn="ম্যাপ">ম্যাপ</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-4">
                    <div class="p-4 rounded-4" style="background: rgba(0,0,0,0.02);">
                        <i class="fa-solid fa-road-circle-check text-success fs-2 mb-2"></i>
                        <h6 class="fw-bold mb-1 lang" data-en="Roads are Clear" data-bn="সড়ক স্বাভাবিক রয়েছে">সড়ক স্বাভাবিক রয়েছে</h6>
                        <p class="text-sub small mb-0 lang" data-en="No traffic blockages or accidents reported right now." data-bn="বর্তমানে কোনো বড় ধরনের জ্যাম বা সড়ক বিঘ্নতার খবর নেই।">বর্তমানে কোনো বড় ধরনের জ্যাম বা সড়ক বিঘ্নতার খবর নেই।</p>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <!-- 4.2 EMERGENCY MISSING SEARCH TRACE (জরুরি সন্ধান) -->
    <section class="my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 border" style="background: rgba(239, 68, 68, 0.08); border-color: rgba(239, 68, 68, 0.2) !important;">
                    <i class="fa-solid fa-bullhorn text-danger"></i>
                    <span class="small fw-bold text-danger lang" data-en="Citizen Emergency Search" data-bn="জরুরি সন্ধান নেটওয়ার্ক">জরুরি সন্ধান নেটওয়ার্ক</span>
                </div>
                <h4 class="fw-bold mb-1 text-main lang" data-en="Missing Persons & Vehicle Trace" data-bn="নিখোঁজ ব্যক্তি ও বস্তু সন্ধান">নিখোঁজ ব্যক্তি ও বস্তু সন্ধান</h4>
                <p class="text-sub small fw-medium mt-1 mb-0 lang" data-en="Crowdsourced trace for missing persons, elderly patients, stolen vehicles, and pets" data-bn="নিখোঁজ মানুষ, ডিমেনশিয়া রোগী, চুরি হওয়া গাড়ি ও পোষা প্রাণী উদ্ধারে সাহায্য করুন">নিখোঁজ মানুষ, ডিমেনশিয়া রোগী, চুরি হওয়া গাড়ি ও পোষা প্রাণী উদ্ধারে সাহায্য করুন</p>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <a href="{{ route('missing.create') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-2 fw-bold d-none d-md-inline-flex align-items-center gap-1">
                    <i class="fa-solid fa-plus-circle"></i> <span class="lang" data-en="Post Missing Report" data-bn="সন্ধান রিপোর্ট দিন">সন্ধান রিপোর্ট দিন</span>
                </a>
                <a href="{{ route('missing.index') }}" class="desktop-subtle-link lang" data-en="View All Cases →" data-bn="সকল সন্ধান কেস →">সকল সন্ধান কেস →</a>
            </div>
        </div>

        <div class="row g-3 g-xl-4">
            @forelse($missingAlerts as $mAlert)
                <div class="col-lg-4 col-md-6">
                    <div class="desktop-request-clean-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1 small fw-bold">
                                    {{ ucfirst($mAlert->category) }}
                                </span>
                                @if($mAlert->reward)
                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1 small fw-bold">
                                        <i class="fa-solid fa-award me-1"></i> {{ $mAlert->reward }}
                                    </span>
                                @endif
                            </div>

                            <div class="d-flex gap-3 align-items-start mb-3">
                                @if($mAlert->photo_path)
                                    <img src="{{ asset($mAlert->photo_path) }}" class="rounded-3 object-fit-cover shadow-sm flex-shrink-0" style="width: 58px; height: 58px;" alt="{{ $mAlert->title }}">
                                @else
                                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 58px; height: 58px; background: rgba(239, 68, 68, 0.08); color: #dc2626;">
                                        <i class="fa-solid fa-bullhorn fs-4"></i>
                                    </div>
                                @endif
                                <div class="text-truncate">
                                    <h6 class="fw-bold text-main mb-1 text-truncate" style="font-size: 0.95rem;">
                                        <a href="{{ route('missing.show', $mAlert->id) }}" class="text-decoration-none text-reset">
                                            {{ $mAlert->title }}
                                        </a>
                                    </h6>
                                    <small class="text-sub text-truncate d-block">
                                        <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $mAlert->last_seen_location }}
                                    </small>
                                </div>
                            </div>

                            @if($mAlert->identifier)
                                <p class="text-sub small mb-3 text-truncate-2" style="font-size: 0.8rem; line-height: 1.45;">
                                    {{ $mAlert->identifier }}
                                </p>
                            @endif
                        </div>

                        <div class="d-flex gap-2 pt-3 border-top mt-auto align-items-center">
                            <a href="tel:{{ $mAlert->contact_phone }}" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-2 fw-semibold flex-grow-1">
                                <i class="fa-solid fa-phone me-1"></i> <span class="lang" data-en="Call Contact" data-bn="কল করুন">কল করুন</span>
                            </a>
                            <a href="{{ route('missing.show', $mAlert->id) }}" class="btn btn-danger btn-sm rounded-pill px-3 py-2 fw-semibold text-white">
                                <span class="lang" data-en="Details" data-bn="বিস্তারিত">Details</span>
                                @if($mAlert->sightings->count() > 0)
                                    <span class="badge bg-white text-danger rounded-pill ms-1">{{ $mAlert->sightings->count() }}</span>
                                @endif
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-4">
                    <div class="p-4 rounded-4" style="background: rgba(0,0,0,0.02);">
                        <i class="fa-solid fa-shield-heart text-success fs-2 mb-2"></i>
                        <h6 class="fw-bold mb-1 lang" data-en="No Active Missing Alerts" data-bn="কোনো নিখোঁজ রিপোর্ট নেই">কোনো নিখোঁজ রিপোর্ট নেই</h6>
                        <p class="text-sub small mb-0 lang" data-en="All reported persons and valuables are currently accounted for." data-bn="সকল কেস সমাধান হয়েছে অথবা নতুন কোনো সন্ধান রিপোর্ট নেই।">সকল কেস সমাধান হয়েছে অথবা নতুন কোনো সন্ধান রিপোর্ট নেই।</p>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <!-- 5. BLOOD BANK & URGENT REQUESTS (Generous my-5 Spacing) -->
    <section class="my-5">
        <!-- Blood Group Quick Selector Strip -->
        <div class="desktop-group-bar p-3 px-4 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-droplet text-danger"></i>
                <span class="small fw-bold text-main lang" data-en="Find Ready Donors by Group:" data-bn="গ্রুপ অনুযায়ী রক্তদাতা খুঁজুন:">গ্রুপ অনুযায়ী রক্তদাতা খুঁজুন:</span>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $grp)
                    <a href="{{ url('/blood/donors?group='.urlencode($grp)) }}" class="blood-group-chip">
                        {{ $grp }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="row g-4">
            <!-- Left: Urgent Requests -->
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-4 px-1">
                    <div>
                        <h5 class="fw-bold mb-0 text-main lang" data-en="Urgent Blood Needs" data-bn="জরুরী রক্তের আবেদন">জরুরী রক্তের আবেদন</h5>
                        <p class="text-sub small fw-medium mt-1 mb-0 lang" data-en="Patients critically requiring blood right now" data-bn="বর্তমানে যাদের তাৎক্ষণিক রক্ত প্রয়োজন">বর্তমানে যাদের তাৎক্ষণিক রক্ত প্রয়োজন</p>
                    </div>
                    <a href="{{ url('/blood/requests') }}" class="desktop-subtle-link lang" data-en="View All Requests →" data-bn="সকল আবেদন →">সকল আবেদন →</a>
                </div>

                <div class="row g-3 g-xl-4 mb-4">
                    @forelse($bloodRequests as $req)
                        <div class="col-md-6">
                            <div class="desktop-request-clean-card p-4 h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="desktop-blood-badge">{{ $req->blood_group }}</span>
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-3 py-1 small fw-bold">
                                            {{ $req->bags_needed }} <span class="lang" data-en="Bags • Urgent" data-bn="ব্যাগ প্রয়োজন • জরুরী">Bags • Urgent</span>
                                        </span>
                                    </div>
                                    <h6 class="fw-bold text-main mb-1 text-truncate" style="font-size: 1rem;">{{ $req->hospital_name }}</h6>
                                    <div class="text-sub small mb-3">
                                        <div><i class="fa-solid fa-user me-1 text-danger"></i> {{ $req->patient_name }}</div>
                                        <div class="mt-1"><i class="fa-regular fa-clock me-1"></i> {{ \Carbon\Carbon::parse($req->created_at)->diffForHumans() }}</div>
                                    </div>
                                </div>
                                <div class="d-flex gap-2 pt-3 border-top mt-3">
                                    <a href="tel:{{ $req->phone }}" class="btn btn-dark btn-sm rounded-pill w-100 fw-semibold py-2">
                                        <i class="fa-solid fa-phone me-1"></i> <span class="lang" data-en="Call Contact" data-bn="কল করুন">Call Contact</span>
                                    </a>
                                    <a href="{{ url('/blood/requests') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-2">
                                        <span class="lang" data-en="Details" data-bn="বিস্তারিত">Details</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 py-4 text-center">
                            <div class="p-4 rounded-4" style="background: rgba(0,0,0,0.02);">
                                <i class="fa-solid fa-heart-circle-check text-success fs-2 mb-2"></i>
                                <h6 class="fw-bold mb-1 lang" data-en="No Urgent Blood Requests" data-bn="বর্তমানে রক্তের জরুরি আবেদন নেই">বর্তমানে রক্তের জরুরি আবেদন নেই</h6>
                                <p class="text-sub small mb-3 lang" data-en="All patients currently accounted for." data-bn="সব রোগীর রক্তের চাহিদা আপাতত মেটানো হয়েছে।">সব রোগীর রক্তের চাহিদা আপাতত মেটানো হয়েছে।</p>
                                <a href="{{ route('blood.request.create') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                    <i class="fa-solid fa-plus-circle me-1"></i> <span class="lang" data-en="Post Request" data-bn="আবেদন পোস্ট করুন">আবেদন পোস্ট করুন</span>
                                </a>
                            </div>
                        </div>
                    @endforelse
                </div>

                <!-- Campaign Banner (Generous p-4 px-xl-5) -->
                <div class="desktop-campaign-clean p-4 px-xl-5">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <span class="badge bg-danger rounded-pill px-3 py-1 small fw-bold mb-2 lang" data-en="Upcoming Campaign" data-bn="আসন্ন ক্যাম্পেইন">আসন্ন ক্যাম্পেইন</span>
                            <h5 class="fw-bold text-white mb-1 lang" data-en="Mega Blood Donation Camp 2026" data-bn="মেগা ব্লাড ডোনেশন ক্যাম্প ২০২৬">মেগা ব্লাড ডোনেশন ক্যাম্প ২০২৬</h5>
                            <p class="small text-white-50 mb-0"><i class="fa-solid fa-location-dot me-1 text-danger"></i> <span class="lang" data-en="TSC Auditorium, University of Dhaka • 10-12 August" data-bn="টিএসসি অডিটোরিয়াম, ঢাকা বিশ্ববিদ্যালয় • ১০-১২ আগস্ট">টিএসসি অডিটোরিয়াম, ঢাকা বিশ্ববিদ্যালয় • ১০-১২ আগস্ট</span></p>
                        </div>
                        <a href="{{ url('/blood') }}" class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-dark text-decoration-none lang" data-en="Join Campaign" data-bn="অংশগ্রহণ করুন">
                            অংশগ্রহণ করুন
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right: Top Donors Widget & Safety Protocol -->
            <div class="col-lg-4">
                <div class="desktop-sidebar-card p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold text-main mb-0 lang" data-en="Top Donors" data-bn="শীর্ষ রক্তদাতারা">শীর্ষ রক্তদাতারা</h6>
                        <a href="{{ url('/blood/donors') }}" class="desktop-subtle-link small lang" data-en="View All" data-bn="সকল ডোনার">View All</a>
                    </div>

                    <div class="d-flex flex-column gap-3">
                        @forelse($recentDonors as $donor)
                            <div class="d-flex align-items-center gap-3 p-1">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($donor->name) }}&background=random" class="rounded-circle" style="width: 38px; height: 38px; object-fit: cover;">
                                <div class="flex-grow-1 text-truncate">
                                    <div class="fw-semibold text-main small text-truncate" style="font-size: 0.88rem;">{{ $donor->name }}</div>
                                    <div class="text-sub" style="font-size: 0.75rem;">{{ $donor->address ?? 'Bangladesh' }}</div>
                                </div>
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-2-5 py-1 small fw-bold">
                                    {{ $donor->blood_group }}
                                </span>
                            </div>
                        @empty
                            <div class="p-3 text-center text-sub small">
                                <span class="lang" data-en="No donors registered yet." data-bn="বর্তমানে কোনো রক্তদাতা তালিকাভুক্ত নেই।">বর্তমানে কোনো রক্তদাতা তালিকাভুক্ত নেই।</span>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Emergency Safety Protocol -->
                <div class="desktop-sidebar-card p-4">
                    <div class="d-flex align-items-center gap-2 mb-3 text-primary">
                        <i class="fa-solid fa-shield-halved"></i>
                        <h6 class="fw-bold mb-0 lang" data-en="Emergency Safety Protocol" data-bn="জরুরী নিরাপত্তা প্রোটোকল">জরুরী নিরাপত্তা প্রোটোকল</h6>
                    </div>
                    <ul class="small text-sub mb-0 ps-3 d-flex flex-column gap-2" style="font-size: 0.8rem; line-height: 1.5;">
                        <li class="lang" data-en="Stay calm and clearly state your exact location and landmark." data-bn="শান্ত থাকুন এবং আপনার সঠিক লোকেশন ও ল্যান্ডমার্ক জানান।">শান্ত থাকুন এবং আপনার সঠিক লোকেশন ও ল্যান্ডমার্ক জানান।</li>
                        <li class="lang" data-en="For severe fire or road accident, dial 999 immediately." data-bn="মারাত্মক অগ্নিকাণ্ড বা দুর্ঘটনায় অবিলম্বে ৯৯৯ কল দিন।">মারাত্মক অগ্নিকাণ্ড বা দুর্ঘটনায় অবিলম্বে ৯৯৯ কল দিন।</li>
                        <li class="lang" data-en="Always verify the patient's hospital and cabin before donating blood." data-bn="রক্তদানের পূর্বে রোগীর হসপিটাল ও কেবিন নিশ্চিত করুন।">রক্তদানের পূর্বে রোগীর হসপিটাল ও কেবিন নিশ্চিত করুন।</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. FIRST AID PROTOCOLS (Clean 4-Card Grid with g-4 gap) -->
    <section class="my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1 text-main lang" data-en="Emergency First Aid Protocols" data-bn="জরুরী প্রাথমিক চিকিৎসা নির্দেশিকা">জরুরী প্রাথমিক চিকিৎসা নির্দেশিকা</h4>
                <p class="text-sub small fw-medium mt-1 mb-0 lang" data-en="Life-saving steps before medical help arrives" data-bn="অ্যাম্বুলেন্স পৌঁছানোর পূর্বে জীবন বাঁচাতে যা করণীয়">অ্যাম্বুলেন্স পৌঁছানোর পূর্বে জীবন বাঁচাতে যা করণীয়</p>
            </div>
        </div>

        <div class="row g-3 g-xl-4">
            <div class="col-lg-3 col-md-6">
                <div class="desktop-first-aid-card h-100" onclick="openFirstAidModal('bleeding')">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="first-aid-icon bg-danger bg-opacity-10 text-danger">
                            <i class="fa-solid fa-droplet"></i>
                        </div>
                        <h6 class="fw-bold text-main mb-0 lang" data-en="Severe Bleeding" data-bn="তীব্র রক্তপাত বন্ধ">তীব্র রক্তপাত বন্ধ</h6>
                    </div>
                    <p class="text-sub small mb-3 lang" data-en="Apply firm direct pressure with a clean cloth and elevate the wound." data-bn="ক্ষতস্থানে সরাসরি পরিষ্কার কাপড় চেপে ধরুন এবং উঁচু করে রাখুন।" style="font-size: 0.8rem; line-height: 1.5;">ক্ষতস্থানে সরাসরি পরিষ্কার কাপড় চেপে ধরুন এবং উঁচু করে রাখুন।</p>
                    <span class="text-danger small fw-semibold lang" data-en="Learn Protocol →" data-bn="বিস্তারিত দেখুন →">বিস্তারিত দেখুন →</span>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="desktop-first-aid-card h-100" onclick="openFirstAidModal('cpr')">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="first-aid-icon bg-warning bg-opacity-10 text-warning">
                            <i class="fa-solid fa-heart-pulse"></i>
                        </div>
                        <h6 class="fw-bold text-main mb-0 lang" data-en="CPR & Cardiac Arrest" data-bn="সিপিআর ও হার্ট অ্যাটাক">সিপিআর ও হার্ট অ্যাটাক</h6>
                    </div>
                    <p class="text-sub small mb-3 lang" data-en="Perform 100-120 continuous firm chest compressions per minute." data-bn="বুকে দ্রুত প্রতি মিনিটে ১০০-১২০ বার গতিতে অবিরাম চাপ দিন।" style="font-size: 0.8rem; line-height: 1.5;">বুকে দ্রুত প্রতি মিনিটে ১০০-১২০ বার গতিতে অবিরাম চাপ দিন।</p>
                    <span class="text-warning small fw-semibold lang" data-en="Learn Protocol →" data-bn="বিস্তারিত দেখুন →">বিস্তারিত দেখুন →</span>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="desktop-first-aid-card h-100" onclick="openFirstAidModal('burn')">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="first-aid-icon bg-danger bg-opacity-10 text-danger">
                            <i class="fa-solid fa-fire"></i>
                        </div>
                        <h6 class="fw-bold text-main mb-0 lang" data-en="Burn Treatment" data-bn="পোড়া রোগীর যত্ন">পোড়া রোগীর যত্ন</h6>
                    </div>
                    <p class="text-sub small mb-3 lang" data-en="Pour cool running water for 20 minutes. Never apply ice." data-bn="পোড়া জায়গায় অবিলম্বে ২০ মিনিট সাধারণ পানি ঢালুন। বরফ নিষিদ্ধ।" style="font-size: 0.8rem; line-height: 1.5;">পোড়া জায়গায় অবিলম্বে ২০ মিনিট সাধারণ পানি ঢালুন। বরফ নিষিদ্ধ।</p>
                    <span class="text-danger small fw-semibold lang" data-en="Learn Protocol →" data-bn="বিস্তারিত দেখুন →">বিস্তারিত দেখুন →</span>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="desktop-first-aid-card h-100" onclick="openFirstAidModal('stroke')">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="first-aid-icon bg-info bg-opacity-10 text-info">
                            <i class="fa-solid fa-brain"></i>
                        </div>
                        <h6 class="fw-bold text-main mb-0 lang" data-en="Stroke Test (FAST)" data-bn="স্ট্রোক টেস্ট (FAST)">স্ট্রোক টেস্ট (FAST)</h6>
                    </div>
                    <p class="text-sub small mb-3 lang" data-en="If face droops or arm weakens, dial 999 immediately." data-bn="মুখ বেঁকে যাওয়া বা হাত অবশ হলে তৎক্ষণাৎ ৯৯৯ কল দিন।" style="font-size: 0.8rem; line-height: 1.5;">মুখ বেঁকে যাওয়া বা হাত অবশ হলে তৎক্ষণাৎ ৯৯৯ কল দিন।</p>
                    <span class="text-info small fw-semibold lang" data-en="Learn Protocol →" data-bn="বিস্তারিত দেখুন →">বিস্তারিত দেখুন →</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Transparency & Legal Safety Disclaimer (Desktop) -->
    <div class="card border-0 rounded-4 p-4 mb-4" style="background: rgba(0, 0, 0, 0.02); border: 1px solid rgba(0, 0, 0, 0.05) !important;">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center bg-secondary bg-opacity-10 text-secondary flex-shrink-0" style="width: 44px; height: 44px;">
                <i class="fa-solid fa-shield-halved fs-5"></i>
            </div>
            <div class="text-sub small" style="font-size: 0.85rem; line-height: 1.6;">
                <span class="lang" data-en="Information Notice: Proyojon is an open citizen information directory. All helpline numbers, including 999 and 333, are in the public domain. This platform is not a government or law enforcement agency." data-bn="তথ্য নির্দেশিকা: প্রয়োজন (Proyojon) একটি উন্মুক্ত নাগরিক তথ্য সহায়িকা। ৯৯৯ ও ৩৩৩ সহ সকল হটলাইন নম্বর উন্মুক্ত পাবলিক ডোমেইনের অন্তর্ভুক্ত। এই প্ল্যাটফর্ম কোনো সরকারি বা আইনপ্রয়োগকারী সংস্থা নয়।">তথ্য নির্দেশিকা: প্রয়োজন (Proyojon) একটি উন্মুক্ত নাগরিক তথ্য সহায়িকা। ৯৯৯ ও ৩৩৩ সহ সকল হটলাইন নম্বর উন্মুক্ত পাবলিক ডোমেইনের অন্তর্ভুক্ত। এই প্ল্যাটফর্ম কোনো সরকারি বা আইনপ্রয়োগকারী সংস্থা নয়।</span>
            </div>
        </div>
    </div>

</div>
</div>

<!-- Native Mobile Location Picker Bottom Sheet -->
<div class="modal fade bottom-sheet-mobile" id="locationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 p-3 pt-2" style="background: var(--nav-bg); color: var(--text-main);">
            <div class="sheet-drag-handle d-md-none mb-3"></div>
            <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-location-dot text-danger"></i>
                    <h6 class="fw-bold mb-0 lang" data-en="Select Your Location" data-bn="আপনার এলাকা নির্বাচন করুন">আপনার এলাকা নির্বাচন করুন</h6>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <!-- 1-Tap Auto GPS Button -->
            <button type="button" class="btn btn-outline-danger w-100 rounded-pill py-2.5 fw-bold d-flex align-items-center justify-content-center gap-2 mb-3 touch-press shadow-sm" onclick="bootstrap.Modal.getInstance(document.getElementById('locationModal')).hide(); setTimeout(detectUserLocation, 300);">
                <i class="fa-solid fa-location-crosshairs fs-5"></i>
                <span class="lang" data-en="Auto-Detect via Live GPS" data-bn="স্বয়ংক্রিয় লাইভ জিপিএস লোকেশন নিন">স্বয়ংক্রিয় লাইভ জিপিএস লোকেশন নিন</span>
            </button>
            
            <!-- Quick Area Grid -->
            <div class="small fw-bold text-sub mb-2 text-uppercase lang" data-en="Popular Areas" data-bn="জনপ্রিয় এলাকাসমূহ">জনপ্রিয় এলাকাসমূহ</div>
            <div class="row g-2 mb-2">
                @php
                    $quickAreas = [
                        ['id' => 'mirpur', 'name_bn' => 'মিরপুর, ঢাকা', 'name_en' => 'Mirpur, Dhaka', 'lat' => 23.8069, 'lng' => 90.3685],
                        ['id' => 'dhanmondi', 'name_bn' => 'ধানমন্ডি, ঢাকা', 'name_en' => 'Dhanmondi, Dhaka', 'lat' => 23.7461, 'lng' => 90.3742],
                        ['id' => 'gulshan', 'name_bn' => 'গুলশান, ঢাকা', 'name_en' => 'Gulshan, Dhaka', 'lat' => 23.7892, 'lng' => 90.4135],
                        ['id' => 'uttara', 'name_bn' => 'উত্তরা, ঢাকা', 'name_en' => 'Uttara, Dhaka', 'lat' => 23.8732, 'lng' => 90.3957],
                        ['id' => 'motijheel', 'name_bn' => 'মতিঝিল, ঢাকা', 'name_en' => 'Motijheel, Dhaka', 'lat' => 23.7330, 'lng' => 90.4172],
                        ['id' => 'mohammadpur', 'name_bn' => 'মোহাম্মদপুর, ঢাকা', 'name_en' => 'Mohammadpur, Dhaka', 'lat' => 23.7600, 'lng' => 90.3550],
                        ['id' => 'chattogram', 'name_bn' => 'চট্টগ্রাম', 'name_en' => 'Chattogram', 'lat' => 22.3569, 'lng' => 91.7832],
                        ['id' => 'sylhet', 'name_bn' => 'সিলেট', 'name_en' => 'Sylhet', 'lat' => 24.8949, 'lng' => 91.8687],
                    ];
                @endphp
                @foreach($quickAreas as $qa)
                    <div class="col-6">
                        <button type="button" class="btn btn-light w-100 rounded-3 text-start py-2.5 px-3 fw-semibold small touch-press d-flex align-items-center justify-content-between border" style="background: rgba(0,0,0,0.02);" onclick="selectAreaLocation('{{ $qa['id'] }}', {{ $qa['lat'] }}, {{ $qa['lng'] }}, null); bootstrap.Modal.getInstance(document.getElementById('locationModal')).hide();">
                            <span class="text-truncate me-1"><i class="fa-solid fa-location-dot text-danger me-1.5 opacity-75"></i> <span class="lang" data-en="{{ $qa['name_en'] }}" data-bn="{{ $qa['name_bn'] }}">{{ $qa['name_bn'] }}</span></span>
                            <i class="fa-solid fa-chevron-right text-muted" style="font-size: 0.65rem;"></i>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- SOS Modal -->
<div class="modal fade bottom-sheet-mobile" id="sosModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 p-4 text-center sos-modal-content">
            <div class="sheet-drag-handle d-md-none mb-3"></div>
            <div class="modal-body">
                <div class="text-danger mb-3">
                    <i class="fa-solid fa-triangle-exclamation fa-beat" style="font-size: 4rem;"></i>
                </div>
                <h4 class="fw-bold mb-2 text-main lang" data-en="Sending SOS Alert!" data-bn="এসওএস অ্যালার্ট পাঠানো হচ্ছে!">Sending SOS Alert!</h4>
                <p class="text-sub small fw-semibold mb-3 lang" data-en="Emergency broadcast will be sent to nearby users in..." data-bn="কাছের ব্যবহারকারীদের কাছে জরুরী বার্তা পাঠানো হবে...">Emergency broadcast will be sent to nearby users in...</p>

                <div id="sosNoteDisplay" class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-3 py-2 mb-3 small fw-bold" style="display: none;"></div>

                <div class="display-1 fw-900 text-danger mb-4" id="sosCountdownNumber">3</div>

                <button type="button" class="btn btn-secondary w-100 rounded-pill py-3 fw-bold lang" data-en="Cancel / Off" data-bn="বাতিল করুন" onclick="cancelSOS()">Cancel / Off</button>
            </div>
        </div>
    </div>
</div>

<script>
    // All active emergency services list from backend for zero-delay client-side proximity calculation
    window.allEmergencyServicesData = @json($allEmergencyServices);

    window.sosInterval = window.sosInterval || null;
    window.sosTimer = 3;
    window.sosModalInstance = null;
    window.currentSosNote = '';

    window.getSwalThemeOptions = function() {
        let isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        return {
            background: isDark ? '#1c1c1e' : '#ffffff',
            color: isDark ? '#ffffff' : '#111111',
            confirmButtonColor: '#ff3b30'
        };
    };

    window.triggerSOS = function() {
        let isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';
        let themeOptions = window.getSwalThemeOptions();

        let htmlContent = `
            <div class="sos-swal-wrapper">
                <label class="sos-swal-label text-main">${isBn ? 'জরুরী বার্তা বা সমস্যা লিখুন (ঐচ্ছিক):' : 'Emergency Note / Issue (Optional):'}</label>
                <input id="swalEmergencyNote" class="form-control sos-swal-input" placeholder="${isBn ? 'উদা: ছিনতাই, সড়ক দুর্ঘটনা, আগুন...' : 'e.g. Robbery, Accident, Fire...'}">
                <div class="sos-swal-subtitle text-sub">${isBn ? 'অথবা ট্যাগ বেছে নিন:' : 'Or pick a quick tag:'}</div>
                <div class="sos-swal-tags">
                    <button type="button" class="sos-tag-btn" onclick="document.getElementById('swalEmergencyNote').value='${isBn ? 'সড়ক দুর্ঘটনা' : 'Road Accident'}'">🚗 ${isBn ? 'সড়ক দুর্ঘটনা' : 'Accident'}</button>
                    <button type="button" class="sos-tag-btn" onclick="document.getElementById('swalEmergencyNote').value='${isBn ? 'ছিনতাই / হামলা' : 'Attack / Robbery'}'">⚠️ ${isBn ? 'ছিনতাই / হামলা' : 'Attack'}</button>
                    <button type="button" class="sos-tag-btn" onclick="document.getElementById('swalEmergencyNote').value='${isBn ? 'অগ্নিকাণ্ড' : 'Fire Emergency'}'">🔥 ${isBn ? 'অগ্নিকাণ্ড' : 'Fire'}</button>
                    <button type="button" class="sos-tag-btn" onclick="document.getElementById('swalEmergencyNote').value='${isBn ? 'হার্ট অ্যাটাক / স্ট্রোক' : 'Medical Emergency'}'">🏥 ${isBn ? 'হার্ট অ্যাটাক' : 'Medical'}</button>
                </div>
            </div>
        `;

        Swal.fire(Object.assign({
            title: isBn ? '🚨 প্যানিক এসওএস' : '🚨 Panic SOS',
            html: htmlContent,
            showCancelButton: true,
            confirmButtonText: isBn ? 'অ্যালার্ট শুরু করুন' : 'Start Alert',
            cancelButtonText: isBn ? 'বাতিল' : 'Cancel',
            confirmButtonColor: '#ff3b30',
            cancelButtonColor: '#6b7280',
            focusConfirm: false,
            preConfirm: () => document.getElementById('swalEmergencyNote').value
        }, themeOptions)).then((result) => {
            if (result.isConfirmed) {
                window.currentSosNote = result.value ? result.value : '';
                const noteEl = document.getElementById('sosNoteDisplay');
                if (noteEl) {
                    if (window.currentSosNote) {
                        noteEl.textContent = 'Note: ' + window.currentSosNote;
                        noteEl.style.display = 'inline-block';
                    } else {
                        noteEl.style.display = 'none';
                    }
                }
                window.sosTimer = 3;
                const countEl = document.getElementById('sosCountdownNumber');
                if (countEl) countEl.textContent = window.sosTimer;
                window.sosModalInstance = new bootstrap.Modal(document.getElementById('sosModal'));
                window.sosModalInstance.show();
                window.startSosCountdown();
            }
        });
    };

    window.startSosCountdown = function() {
        clearInterval(window.sosInterval);
        window.sosInterval = setInterval(function() {
            window.sosTimer--;
            const countEl = document.getElementById('sosCountdownNumber');
            if (countEl) countEl.textContent = window.sosTimer;
            if (window.sosTimer <= 0) {
                clearInterval(window.sosInterval);
                if (window.sosModalInstance) window.sosModalInstance.hide();
                let isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';
                Swal.fire(Object.assign({
                    title: isBn ? 'এসওএস পাঠানো হয়েছে!' : 'SOS Alert Sent!',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#ff3b30'
                }, window.getSwalThemeOptions()));
            }
        }, 1000);
    };

    window.cancelSOS = function() {
        clearInterval(window.sosInterval);
        let isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';
        Swal.fire(Object.assign({
            title: isBn ? 'অ্যালার্ট বাতিল করবেন?' : 'Cancel SOS Alert?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: isBn ? 'হ্যাঁ, বাতিল' : 'Yes, Cancel',
            cancelButtonText: isBn ? 'চালিয়ে যান' : 'Resume',
            confirmButtonColor: '#ff3b30',
            cancelButtonColor: '#6b7280'
        }, window.getSwalThemeOptions())).then((result) => {
            if (result.isConfirmed) {
                if (window.sosModalInstance) window.sosModalInstance.hide();
                Swal.fire(Object.assign({ title: isBn ? 'এসওএস বাতিল করা হয়েছে' : 'SOS Cancelled', icon: 'info', timer: 1500, showConfirmButton: false }, window.getSwalThemeOptions()));
            } else if (window.sosTimer > 0) window.startSosCountdown();
        });
    };

    // ========================================================
    // PROXIMITY SHORTLIST LOGIC (Distance calculation & update)
    // ========================================================
    window.calculateDistanceJs = function(lat1, lon1, lat2, lon2) {
        if (!lat1 || !lon1 || !lat2 || !lon2) return 9999;
        const R = 6371; // km
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return parseFloat((R * c).toFixed(1));
    };

    window.locationTranslations = {
        'mirpur': { bn: 'মিরপুর, ঢাকা', en: 'Mirpur, Dhaka' },
        'dhanmondi': { bn: 'ধানমন্ডি, ঢাকা', en: 'Dhanmondi, Dhaka' },
        'gulshan': { bn: 'গুলশান, ঢাকা', en: 'Gulshan, Dhaka' },
        'uttara': { bn: 'উত্তরা, ঢাকা', en: 'Uttara, Dhaka' },
        'motijheel': { bn: 'মতিঝিল, ঢাকা', en: 'Motijheel, Dhaka' },
        'mohammadpur': { bn: 'মোহাম্মদপুর, ঢাকা', en: 'Mohammadpur, Dhaka' },
        'chattogram': { bn: 'চট্টগ্রাম', en: 'Chattogram' },
        'sylhet': { bn: 'সিলেট', en: 'Sylhet' }
    };
    window.currentSelectedLocKey = window.currentSelectedLocKey || 'mirpur';
    window.isGpsLocation = false;

    window.selectAreaLocation = function(locKey, lat, lng, btnEl) {
        window.currentSelectedLocKey = locKey;
        window.isGpsLocation = false;
        // Toggle active chip state
        document.querySelectorAll('.nearby-loc-chip').forEach(el => el.classList.remove('active'));
        if (btnEl) {
            btnEl.classList.add('active');
        } else {
            document.querySelectorAll(`.nearby-loc-chip[data-loc="${locKey}"]`).forEach(el => el.classList.add('active'));
        }

        // Update all location texts
        let isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';
        let locMap = window.locationTranslations;
        let locationName = locMap[locKey] ? (isBn ? locMap[locKey].bn : locMap[locKey].en) : locKey;
        document.querySelectorAll('.current-location-text, .location-text').forEach(el => el.textContent = locationName);

        // Recalculate nearest units
        window.recalculateNearestUnits(lat, lng);
    };

    window.detectUserLocation = function() {
        let isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';
        if (!navigator.geolocation) {
            Swal.fire({
                title: isBn ? 'জিপিএস সেবা নেই' : 'GPS Not Available',
                text: isBn ? 'আপনার ব্রাউজারে জিপিএস সনাক্তকরণ সমর্থন করে না।' : 'Your browser does not support geolocation detection.',
                icon: 'warning',
                confirmButtonColor: '#ef4444'
            });
            return;
        }

        Swal.fire({
            title: isBn ? 'লোকেশন সনাক্ত হচ্ছে...' : 'Detecting Location...',
            text: isBn ? 'আপনার বর্তমান জিপিএস অবস্থান নেওয়া হচ্ছে' : 'Acquiring your live GPS coordinates',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        navigator.geolocation.getCurrentPosition(
            (pos) => {
                Swal.close();
                window.isGpsLocation = true;
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                document.querySelectorAll('.nearby-loc-chip').forEach(el => el.classList.remove('active'));
                const locLabel = isBn ? 'আপনার জিপিএস অবস্থান' : 'Live GPS Location';
                document.querySelectorAll('.current-location-text, .location-text').forEach(el => el.textContent = locLabel);
                window.recalculateNearestUnits(lat, lng);
            },
            (err) => {
                Swal.close();
                Swal.fire({
                    title: isBn ? 'লোকেশন পাওয়া যায়নি' : 'Location Not Found',
                    text: isBn ? 'অনুগ্রহ করে ব্রাউজারে লোকেশন পারমিশন দিন অথবা এলাকা বেছে নিন।' : 'Please allow browser location permissions or choose an area.',
                    icon: 'info',
                    confirmButtonColor: '#ef4444'
                });
            },
            { enableHighAccuracy: true, timeout: 8000, maximumAge: 0 }
        );
    };

    window.recalculateNearestUnits = function(userLat, userLng) {
        const types = ['police', 'ambulance', 'fire_service', 'hospital', 'pharmacy'];
        const services = window.allEmergencyServicesData || [];

        types.forEach(type => {
            const list = services.filter(s => s.type === type);
            if (list.length === 0) return;

            // Compute distance
            list.forEach(s => {
                s.distance_calc = window.calculateDistanceJs(userLat, userLng, parseFloat(s.lat), parseFloat(s.lng));
            });

            list.sort((a, b) => a.distance_calc - b.distance_calc);
            const nearest = list[0];

            window.updateCardElement('desktop', type, nearest);
            window.updateCardElement('mobile', type, nearest);
        });
    };

    window.updateCardElement = function(prefix, type, item) {
        if (!item) return;
        const nameEls = document.querySelectorAll(`[id="${prefix}-name-${type}"]`);
        const addrEls = document.querySelectorAll(`[id="${prefix}-addr-${type}"]`);
        const distEls = document.querySelectorAll(`[id="${prefix}-dist-${type}"]`);
        const phoneEls = document.querySelectorAll(`[id="${prefix}-phone-${type}"]`);

        let isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';

        nameEls.forEach(nameEl => {
            nameEl.dataset.nameBn = item.name_bn || item.name_en || '';
            nameEl.dataset.nameEn = item.name_en || item.name_bn || '';
            nameEl.textContent = isBn ? (item.name_bn || item.name_en) : (item.name_en || item.name_bn);
            nameEl.title = nameEl.textContent;
        });
        addrEls.forEach(addrEl => {
            let defAddr = isBn ? 'ঢাকা' : 'Dhaka';
            addrEl.innerHTML = `<i class="fa-solid fa-map-marker-alt text-danger me-1"></i> ${item.address || defAddr}`;
            addrEl.title = item.address || defAddr;
        });
        distEls.forEach(distEl => {
            distEl.dataset.distance = item.distance_calc;
            distEl.innerHTML = `<i class="fa-solid fa-route"></i> ${item.distance_calc} ${isBn ? 'কিমি' : 'km'}`;
        });
        phoneEls.forEach(phoneEl => {
            phoneEl.href = `tel:${item.phone}`;
        });
    };

    function handleHomeLangChanged(e, lang) {
        if (!lang && e && e.detail) lang = e.detail.lang;
        if (!lang) lang = localStorage.getItem('app_lang') || 'bn';
        let isBn = lang === 'bn';
        // 1. Update location text
        if (window.isGpsLocation) {
            let gpsText = isBn ? 'আপনার জিপিএস অবস্থান' : 'Live GPS Location';
            document.querySelectorAll('.current-location-text, .location-text').forEach(el => el.textContent = gpsText);
        } else if (window.locationTranslations && window.locationTranslations[window.currentSelectedLocKey]) {
            let locText = isBn ? window.locationTranslations[window.currentSelectedLocKey].bn : window.locationTranslations[window.currentSelectedLocKey].en;
            document.querySelectorAll('.current-location-text, .location-text').forEach(el => el.textContent = locText);
        }

        // 2. Update service names
        document.querySelectorAll('.service-name-val').forEach(el => {
            if (isBn && el.dataset.nameBn) {
                el.textContent = el.dataset.nameBn;
            } else if (!isBn && el.dataset.nameEn) {
                el.textContent = el.dataset.nameEn;
            }
        });

        // 3. Update distance chips
        document.querySelectorAll('.nearby-dist-chip').forEach(el => {
            if (el.dataset.distance) {
                el.innerHTML = `<i class="fa-solid fa-route"></i> ${el.dataset.distance} ${isBn ? 'কিমি' : 'km'}`;
            }
        });
    }

    if (typeof $ !== 'undefined') {
        $(document).off('appLangChanged.home').on('appLangChanged.home', handleHomeLangChanged);
    }
    document.removeEventListener('appLangChanged', handleHomeLangChanged);
    document.addEventListener('appLangChanged', handleHomeLangChanged);

    window.handleDesktopSearch = function(e) {
        e.preventDefault();
        const service = document.getElementById('desktopServiceType').value;
        const district = document.getElementById('desktopDistrict').value;
        const query = document.getElementById('desktopQuery').value.trim();

        let searchTerm = query;
        if (district) {
            searchTerm = searchTerm ? district + ' ' + searchTerm : district;
        }

        if (service === 'blood') {
            if (district) {
                window.location.href = "{{ url('/blood/donors') }}?district=" + encodeURIComponent(district);
            } else {
                window.location.href = "{{ url('/blood') }}";
            }
        } else {
            let url = "{{ url('/services') }}/" + service;
            if (searchTerm) {
                url += "?search=" + encodeURIComponent(searchTerm);
            }
            window.location.href = url;
        }
    };

    window.openFirstAidModal = function(type) {
        let isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';
        let isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        let title = '';
        let html = '';

        if (type === 'bleeding') {
            title = isBn ? '🩹 তীব্র রক্তপাত বন্ধের প্রাথমিক নিয়ম' : '🩹 Severe Bleeding Protocol';
            html = isBn ? `
                <div style="text-align: left; line-height: 1.7; font-size: 0.95rem;">
                    <p><strong>১. ক্ষতস্থানে সরাসরি চাপ দিন:</strong> পরিষ্কার গজ বা সুতি কাপড় দিয়ে ক্ষতস্থানের ওপর দু'হাত দিয়ে শক্ত করে চেপে ধরে রাখুন।</p>
                    <p><strong>২. ক্ষতস্থান উঁচুতে রাখুন:</strong> হাত বা পায়ে আঘাত হলে তা রোগীর হার্টের চেয়ে উঁচুতে তুলে রাখুন।</p>
                    <p><strong>৩. রক্তভেজা কাপড় সরাবেন না:</strong> প্রথম কাপড় ভিজে গেলে তা না সরিয়ে তার ওপর আরও কাপড় দিয়ে চাপ দিন।</p>
                    <p><strong>৪. অবিলম্বে হাসপাতালে নিন:</strong> রক্তপাত বন্ধ না হলে তাৎক্ষণিক ৯৯৯ ডায়াল করুন।</p>
                </div>
            ` : `
                <div style="text-align: left; line-height: 1.7; font-size: 0.95rem;">
                    <p><strong>1. Apply Direct Pressure:</strong> Firmly press clean gauze or sterile cloth directly onto the wound using both hands.</p>
                    <p><strong>2. Elevate Injured Limb:</strong> If an arm or leg is injured, raise it above the heart level if possible.</p>
                    <p><strong>3. Do Not Remove Blood-Soaked Cloth:</strong> Add more layers of cloth on top and maintain constant pressure.</p>
                    <p><strong>4. Seek Immediate Medical Help:</strong> Call 999 or proceed immediately to the nearest hospital emergency room.</p>
                </div>
            `;
        } else if (type === 'cpr') {
            title = isBn ? '🫀 সিপিআর (CPR) ও কার্ডিয়াক অ্যারেস্ট' : '🫀 CPR & Cardiac Emergency';
            html = isBn ? `
                <div style="text-align: left; line-height: 1.7; font-size: 0.95rem;">
                    <p><strong>১. সাড়া ও শ্বাস পরীক্ষা করুন:</strong> রোগীকে শক্ত মেঝেতে চিৎ করে শোয়ান। কাঁধে চাপ দিয়ে ডাকুন।</p>
                    <p><strong>২. তাৎক্ষণিক ৯৯৯ বা অ্যাম্বুলেন্স ডাকুন:</strong> জরুরি সাহায্য চেয়ে অন্য কাউকে কল দিতে বলুন।</p>
                    <p><strong>৩. বুকে অবিরাম চাপ (Hands-Only CPR):</strong> বুকের ঠিক মাঝখানে এক হাতের ওপর অন্য হাত রেখে প্রতি মিনিটে ১০০-১২০ বার গতিতে ২ ইঞ্চি গভীরে অবিরাম চাপুন।</p>
                    <p><strong>৪. বিরতিহীন চালিয়ে যান:</strong> অ্যাম্বুলেন্স পৌঁছানো পর্যন্ত সিপিআর বজায় রাখুন।</p>
                </div>
            ` : `
                <div style="text-align: left; line-height: 1.7; font-size: 0.95rem;">
                    <p><strong>1. Check Responsiveness:</strong> Place patient flat on their back on a firm surface. Tap shoulders and call loudly.</p>
                    <p><strong>2. Call 999 / Ambulance:</strong> Instruct someone nearby to call emergency services right away.</p>
                    <p><strong>3. Hands-Only Chest Compressions:</strong> Place hands in center of chest and push hard and fast (100–120 bpm, ~2 inches deep).</p>
                    <p><strong>4. Continue Uninterrupted:</strong> Keep performing compressions continuously until paramedics arrive or an AED is ready.</p>
                </div>
            `;
        } else if (type === 'burn') {
            title = isBn ? '🔥 আগুনে পোড়া ও দগ্ধ রোগীর যত্ন' : '🔥 Burn Care Protocol';
            html = isBn ? `
                <div style="text-align: left; line-height: 1.7; font-size: 0.95rem;">
                    <p><strong>১. বহমান স্বাভাবিক পানি ঢালুন:</strong> পোড়া অংশে অবিলম্বে কমপক্ষে ২০ মিনিট স্বাভাবিক তাপমাত্রার পানি ঢালুন।</p>
                    <p><strong>২. ভুলেও বরফ বা তেল দেবেন না:</strong> পোড়া জায়গায় বরফ, ডিম, টুথপেস্ট বা তেল ব্যবহার মারাত্মক ক্ষতি করে।</p>
                    <p><strong>৩. ফোসকা ফুটো করবেন না:</strong> চামড়ার ফোসকা কখনোই ফুটো করবেন না। পাতলা পরিষ্কার কাপড় দিয়ে আলতো ঢাকুন।</p>
                    <p><strong>৪. বার্ন ইউনিটে নিন:</strong> গভীর বা বড় পোড়ার ক্ষেত্রে দ্রুত বিশেষায়িত বার্ন ইউনিটে নিয়ে যান।</p>
                </div>
            ` : `
                <div style="text-align: left; line-height: 1.7; font-size: 0.95rem;">
                    <p><strong>1. Cool with Running Water:</strong> Immediately run cool or room-temperature water over the burn for at least 20 minutes.</p>
                    <p><strong>2. Never Use Ice or Toothpaste:</strong> Do not apply ice, eggs, butter, oil, or toothpaste as they damage burned tissue.</p>
                    <p><strong>3. Do Not Pop Blisters:</strong> Leave blisters intact to prevent infection. Cover loosely with a clean, sterile cloth.</p>
                    <p><strong>4. Proceed to Burn Unit:</strong> Seek urgent medical attention for deep, extensive, or chemical burns.</p>
                </div>
            `;
        } else if (type === 'stroke') {
            title = isBn ? '🧠 স্ট্রোক চেনার \'FAST\' জীবনরক্ষাকারী টেস্ট' : '🧠 Stroke FAST Recognition';
            html = isBn ? `
                <div style="text-align: left; line-height: 1.7; font-size: 0.95rem;">
                    <p><strong>F - Face (মুখ):</strong> রোগীকে হাসতে বলুন। মুখের একপাশ কি ঝুলে পড়ছে?</p>
                    <p><strong>A - Arms (হাত):</strong> দুটি হাত একসাথে ওপরে তুলতে বলুন। একটি হাত কি অবশ হয়ে নেমে যাচ্ছে?</p>
                    <p><strong>S - Speech (কথা):</strong> সহজ কথা বলতে বলুন। কথা কি জড়িয়ে যাচ্ছে বা বুঝতে পারছে না?</p>
                    <p><strong>T - Time (সময়):</strong> এই লক্ষণগুলোর একটিও দেখা দিলে প্রতি মিনিট অমূল্য—অবিলম্বে ৯৯৯ কল দিয়ে স্ট্রোক হাসপাতালে নিন।</p>
                </div>
            ` : `
                <div style="text-align: left; line-height: 1.7; font-size: 0.95rem;">
                    <p><strong>F - Face Drooping:</strong> Ask the person to smile. Does one side of the face droop or feel numb?</p>
                    <p><strong>A - Arm Weakness:</strong> Ask the person to raise both arms. Does one arm drift downward?</p>
                    <p><strong>S - Speech Difficulty:</strong> Ask them to repeat a simple sentence. Is their speech slurred or strange?</p>
                    <p><strong>T - Time to Call 999:</strong> If you observe any of these symptoms, call 999 immediately. Every minute saves brain cells!</p>
                </div>
            `;
        }

        Swal.fire({
            title: title,
            html: html,
            icon: 'info',
            confirmButtonText: isBn ? 'বুঝেছি (Close)' : 'Got It',
            confirmButtonColor: '#ef4444',
            background: isDark ? '#1c1c1e' : '#ffffff',
            color: isDark ? '#ffffff' : '#111111',
            customClass: { popup: 'rounded-4' }
        });
    };

    window.splideInstances = window.splideInstances || {};

    window.initMobileSplides = function() {
        if (typeof Splide === 'undefined') return;

        const splideConfigs = [
            { id: 'mobileNearbySplide', key: 'nearby' },
            { id: 'mobileBloodSplide', key: 'blood' },
            { id: 'mobileTrafficSplide', key: 'traffic' },
            { id: 'mobileMissingSplide', key: 'missing' },
            { id: 'mobileFirstAidSplide', key: 'firstaid' },
        ];

        splideConfigs.forEach(item => {
            const el = document.getElementById(item.id);
            if (!el) return;

            // Destroy previous instance cleanly
            if (window.splideInstances[item.key]) {
                try { window.splideInstances[item.key].destroy(true); } catch(e){}
                window.splideInstances[item.key] = null;
            }

            const slides = el.querySelectorAll('.splide__slide');
            if (slides.length >= 2) {
                try {
                    const inst = new Splide(el, {
                        type: 'loop',
                        perPage: 1,
                        focus: 'center',
                        padding: { left: '48px', right: '48px' },
                        gap: '12px',
                        arrows: false,
                        pagination: false,
                        drag: true,
                        flickMaxPages: 1,
                        trimSpace: false,
                        updateOnMove: true
                    });
                    inst.mount();
                    window.splideInstances[item.key] = inst;
                } catch(e) {
                    console.warn('Splide mount error for ' + item.id, e);
                }
            }
        });
    };
    window.initNearbySplide = window.initMobileSplides;

    function initHomeView() {
        window.initMobileSplides();
        if (document.getElementById('desktop-name-police') || document.getElementById('mobile-name-police')) {
            if (typeof window.recalculateNearestUnits === 'function') {
                window.recalculateNearestUnits(23.8041, 90.3667);
            }
        }
    }

    document.addEventListener('turbo:before-cache', function() {
        if (window.splideInstances) {
            Object.keys(window.splideInstances).forEach(k => {
                if (window.splideInstances[k]) {
                    try { window.splideInstances[k].destroy(true); } catch(e){}
                    window.splideInstances[k] = null;
                }
            });
        }
    });

    document.addEventListener('turbo:load', initHomeView);
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        initHomeView();
    }
</script>
@endsection