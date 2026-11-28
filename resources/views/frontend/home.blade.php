@extends('frontend.master')
@section('title', 'Proyojon: প্রয়োজন - বিপদের বন্ধু | জরুরি সেবা ও ব্লাড ব্যাংক')

@section('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    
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

    .text-main { color: #0f172a !important; }
    [data-theme="dark"] .text-main { color: #f8fafc !important; }
    .text-sub { color: #64748b !important; }
    [data-theme="dark"] .text-sub { color: #94a3b8 !important; }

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

    .live-alert-soft {
        background: rgba(239, 68, 68, 0.08); border-radius: 20px; padding: 14px 16px; margin-bottom: 24px;
        border: 1px solid rgba(239, 68, 68, 0.15); display: flex; align-items: center; justify-content: space-between;
    }
    [data-theme="dark"] .live-alert-soft {
        background: rgba(239, 68, 68, 0.12); border-color: rgba(239, 68, 68, 0.2);
    }

    .mobile-section-block {
        margin-bottom: 28px !important;
    }
    .mobile-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px !important;
    }
    .mobile-section-header .section-title {
        font-weight: 800;
        font-size: 1.15rem;
        letter-spacing: -0.3px;
        margin-bottom: 0;
        line-height: 1.2;
    }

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

    .stat-card-box { padding: 16px 8px; text-align: center; border-radius: 18px; }
    .stat-value { font-size: 1.45rem; font-weight: 900; line-height: 1.1; }
    .stat-label { font-size: 0.65rem; font-weight: 700; text-transform: uppercase; margin-top: 6px; letter-spacing: 0.4px; }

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

    .mobile-touch-carousel {
        display: flex !important;
        flex-wrap: nowrap !important;
        overflow-x: auto !important;
        scroll-snap-type: x mandatory !important;
        -webkit-overflow-scrolling: touch !important;
        scrollbar-width: none !important;
        margin-left: -12px !important;
        margin-right: -12px !important;
        padding-left: calc(50% - 128px) !important;
        padding-right: calc(50% - 128px) !important;
        gap: 12px !important;
        padding-bottom: 12px !important;
    }
    .mobile-touch-carousel::-webkit-scrollbar {
        display: none !important;
        height: 0 !important;
    }
    .mobile-touch-carousel > * {
        flex-shrink: 0 !important;
        width: 280px !important;
        scroll-snap-align: center !important;
        scroll-snap-stop: always !important;
        box-sizing: border-box !important;
    }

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
        padding-bottom: 12px;
    }
    .nearby-splide .splide__list,
    .mobile-app-splide .splide__list {
        display: flex;
        align-items: stretch;
        padding: 0 !important;
        margin: 0 !important;
        list-style: none !important;
    }
    @media (max-width: 575.98px) {
        .nearby-splide .splide__slide,
        .mobile-app-splide .splide__slide {
            opacity: 0.85;
            transform: scale(0.95);
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.28s ease;
            height: auto;
            box-sizing: border-box;
        }
        .nearby-splide .splide__slide.is-active,
        .mobile-app-splide .splide__slide.is-active {
            opacity: 1 !important;
            transform: scale(1) !important;
        }
    }
    @media (min-width: 576px) {
        .nearby-splide .splide__slide,
        .mobile-app-splide .splide__slide {
            opacity: 1;
            transform: none;
            height: auto;
            box-sizing: border-box;
        }
    }

    .campaign-card {
        background: url('https://images.unsplash.com/photo-1615461066159-fea0960485d5?q=80&w=600&auto=format&fit=crop') center/cover;
        border-radius: 24px; padding: 24px; position: relative; overflow: hidden; color: #fff;
        box-shadow: 0 8px 30px rgba(0,0,0,0.12); border: none;
    }
    .campaign-card::before { content: ''; position: absolute; inset: 0; background: linear-gradient(to right, rgba(15,23,42,0.9), rgba(15,23,42,0.4)); }

    .nearby-section-container {
        background: #ffffff;
        border-radius: 28px;
        padding: 28px 24px;
        border: 1px solid rgba(226, 232, 240, 0.85);
        box-shadow: 
            0 1px 3px rgba(15, 23, 42, 0.02),
            0 24px 50px -12px rgba(15, 23, 42, 0.05);
        position: relative;
        overflow: hidden;
        margin-bottom: 1.5rem;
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

    .nearby-chips-scroll {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        scrollbar-width: none;
        -webkit-overflow-scrolling: touch;
        scroll-behavior: smooth;
        margin-left: -12px;
        margin-right: -12px;
        padding: 2px 14px 8px 14px;
        mask-image: linear-gradient(to right, black 0%, black calc(100% - 24px), transparent 100%);
        -webkit-mask-image: linear-gradient(to right, black 0%, black calc(100% - 24px), transparent 100%);
        transition: mask-image 0.15s ease, -webkit-mask-image 0.15s ease;
    }
    .nearby-chips-scroll::-webkit-scrollbar {
        display: none;
    }
    .nearby-loc-chip {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.08);
        color: #475569; font-size: 0.8rem; font-weight: 600;
        padding: 6px 14px; border-radius: 100px; cursor: pointer;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1); text-decoration: none;
        display: inline-flex; align-items: center; gap: 5px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
        flex-shrink: 0;
        white-space: nowrap;
        scroll-snap-align: center;
        user-select: none;
        -webkit-tap-highlight-color: transparent;
    }
    .nearby-loc-chip:active {
        transform: scale(0.95);
    }
    .nearby-loc-chip:hover {
        background: #f8fafc; border-color: rgba(15, 23, 42, 0.14); color: #0f172a;
    }
    .nearby-loc-chip.active {
        background: #DC2626 !important;
        color: #ffffff !important; border-color: #DC2626 !important;
        box-shadow: 0 4px 14px rgba(220, 38, 38, 0.35);
    }
    [data-theme="dark"] .nearby-loc-chip {
        background: #1D222E; border: 1px solid rgba(255, 255, 255, 0.08); color: #94a3b8;
        box-shadow: none;
    }
    [data-theme="dark"] .nearby-loc-chip:hover {
        background: #252B3B; border-color: rgba(255, 255, 255, 0.16); color: #ffffff;
    }
    [data-theme="dark"] .nearby-loc-chip.active {
        background: #DC2626 !important;
        border-color: #DC2626 !important;
        color: #ffffff !important;
        box-shadow: 0 4px 14px rgba(220, 38, 38, 0.4);
    }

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

    .gps-hero-card {
        background: linear-gradient(135deg, #fff5f5 0%, #ffffff 100%);
        border: 1.5px solid #fecdd3;
        box-shadow: 0 4px 16px rgba(239, 68, 68, 0.08);
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .gps-hero-card:hover {
        border-color: #fca5a5;
        box-shadow: 0 6px 20px rgba(239, 68, 68, 0.12);
    }
    .gps-hero-card:active {
        transform: scale(0.98);
    }
    .gps-icon-wrapper {
        width: 42px;
        height: 42px;
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.35);
    }
    [data-theme="dark"] .gps-hero-card {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.12) 0%, rgba(30, 41, 59, 0.6) 100%);
        border-color: rgba(239, 68, 68, 0.3);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
    }
    .area-card-btn {
        border-color: #e2e8f0 !important;
        background: #ffffff !important;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .area-card-btn:hover {
        border-color: #cbd5e1 !important;
        transform: translateY(-1px);
    }
    .area-card-btn.active-area-card {
        border-color: #ef4444 !important;
        background: #fef2f2 !important;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.12) !important;
    }
    [data-theme="dark"] .area-card-btn {
        border-color: rgba(255, 255, 255, 0.08) !important;
        background: #1e293b !important;
    }
    [data-theme="dark"] .area-card-btn:hover {
        border-color: rgba(255, 255, 255, 0.16) !important;
    }
    [data-theme="dark"] .area-card-btn.active-area-card {
        border-color: #ef4444 !important;
        background: rgba(239, 68, 68, 0.14) !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4) !important;
    }

    @keyframes radar-rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .radar-scanner {
        transform-origin: 80px 80px;
        animation: radar-rotate 2.4s linear infinite;
    }
    @keyframes radar-pulse-out {
        0% { r: 16px; opacity: 1; stroke-width: 1.5; }
        100% { r: 68px; opacity: 0; stroke-width: 0.5; }
    }
    .radar-ring-1 {
        animation: radar-pulse-out 2s cubic-bezier(0.2, 0.8, 0.4, 1) infinite;
    }
    .radar-ring-2 {
        animation: radar-pulse-out 2s cubic-bezier(0.2, 0.8, 0.4, 1) 0.65s infinite;
    }
    .radar-ring-3 {
        animation: radar-pulse-out 2s cubic-bezier(0.2, 0.8, 0.4, 1) 1.3s infinite;
    }
    @keyframes satellite-rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .satellite-orbit {
        transform-origin: 80px 80px;
        animation: satellite-rotate 5s linear infinite reverse;
    }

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
            border: 1px solid rgba(15, 23, 42, 0.06);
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
            background: #1D222E;
            border: 1px solid rgba(255, 255, 255, 0.06);
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.3);
        }
        [data-theme="dark"] .desktop-hero-secondary-btn:hover {
            background: #242a38;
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

        .desktop-hero-card {
            background-color: #ffffff;
            background-image: radial-gradient(at 100% 0%, rgba(239, 68, 68, 0.055) 0px, transparent 55%),
                              radial-gradient(at 0% 100%, rgba(59, 130, 246, 0.04) 0px, transparent 50%);
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 20px;
            box-shadow: 0 12px 32px -12px rgba(15, 23, 42, 0.06);
        }
        [data-theme="dark"] .desktop-hero-card {
            background-color: #151922;
            background-image: radial-gradient(at 100% 0%, rgba(239, 68, 68, 0.1) 0px, transparent 55%),
                              radial-gradient(at 0% 100%, rgba(59, 130, 246, 0.07) 0px, transparent 50%);
            border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.4);
        }
        .desktop-hero-trust-strip {
            border-top: 1px solid rgba(15, 23, 42, 0.06);
        }
        [data-theme="dark"] .desktop-hero-trust-strip {
            border-top-color: rgba(255, 255, 255, 0.06);
        }
        .desktop-hotline-panel {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: 0 12px 32px -12px rgba(15, 23, 42, 0.06);
        }
        [data-theme="dark"] .desktop-hotline-panel {
            background: #151922;
            border-color: rgba(255, 255, 255, 0.06);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.4);
        }
        .desktop-hotline-item {
            display: flex; flex-direction: column; justify-content: space-between;
            padding: 16px 16px; border-radius: 16px;
            background: #f8fafc;
            border: 1px solid rgba(15, 23, 42, 0.07);
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1); height: 100%;
        }
        .desktop-hotline-item:hover {
            transform: translateY(-2px);
            background: #ffffff;
            border-color: rgba(15, 23, 42, 0.14);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        }
        [data-theme="dark"] .desktop-hotline-item {
            background: #1D222E;
            border-color: rgba(255, 255, 255, 0.06);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        [data-theme="dark"] .desktop-hotline-item:hover {
            transform: translateY(-2px);
            background: #242A38;
            border-color: rgba(255, 255, 255, 0.14);
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.38);
        }
        .hotline-num { font-size: 1.55rem; font-weight: 800; letter-spacing: -0.5px; line-height: 1; margin-bottom: 4px; }
        .hotline-name { font-size: 0.88rem; font-weight: 700; line-height: 1.2; margin-bottom: 2px; }
        .hotline-desc { font-size: 0.72rem; }

        .desktop-location-badge {
            background: #ffffff; border: 1px solid rgba(15, 23, 42, 0.06);
            padding: 6px 14px; border-radius: 100px;
            font-size: 0.8rem; font-weight: 600; color: #1e293b;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
            display: inline-flex; align-items: center;
        }
        [data-theme="dark"] .desktop-location-badge {
            background: #1D222E; border: 1px solid rgba(255, 255, 255, 0.06); color: #cbd5e1;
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

        @media (min-width: 768px) {
            .eyebrow-badge {
                display: inline-flex !important;
                align-items: center !important;
                gap: 6px !important;
                padding: 5px 14px !important;
                border-radius: 999px !important;
                font-size: 0.78rem !important;
                font-weight: 700 !important;
                line-height: 1.5 !important;
                margin-top: 0 !important;
                margin-bottom: 10px !important;
            }
            .d-none.d-lg-block h1,
            .d-none.d-lg-block h2,
            .d-none.d-lg-block h3,
            .d-none.d-lg-block h4,
            .d-none.d-lg-block h5 {
                line-height: 1.35 !important;
            }
            .d-none.d-lg-block .text-sub,
            .d-none.d-lg-block p,
            .d-none.d-lg-block .badge {
                line-height: 1.5 !important;
            }
            #desktopNearbyCardsContainer .nearby-card,
            #desktopNearbyCardsContainer .desktop-all-services-card {
                background: #FFFFFF;
                border: 1px solid rgba(15, 23, 42, 0.08);
                border-radius: 16px;
                box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
            }
            [data-theme="dark"] #desktopNearbyCardsContainer .nearby-card,
            [data-theme="dark"] #desktopNearbyCardsContainer .desktop-all-services-card {
                background: #1D222E;
                border: 1px solid rgba(255, 255, 255, 0.06);
                box-shadow: 0 4px 14px rgba(0, 0, 0, 0.28);
            }
            [data-theme="dark"] .nearby-section-container,
            [data-theme="dark"] .desktop-hotline-panel,
            [data-theme="dark"] .d-none.d-lg-block .utility-card,
            [data-theme="dark"] .desktop-group-bar,
            [data-theme="dark"] .desktop-request-clean-card,
            [data-theme="dark"] .desktop-sidebar-card,
            [data-theme="dark"] .desktop-first-aid-card,
            [data-theme="dark"] .family-card-wrapper {
                background: #151922 !important;
                border: 1px solid rgba(255, 255, 255, 0.06) !important;
                border-radius: 16px !important;
            }
            [data-theme="dark"] .desktop-hotline-item,
            [data-theme="dark"] .family-step-card,
            [data-theme="dark"] .desktop-search-console {
                background: #1D222E !important;
                border: 1px solid rgba(255, 255, 255, 0.06) !important;
            }
            .desktop-traffic-panel {
                background: #ffffff;
                border: 1px solid rgba(15, 23, 42, 0.08);
                border-radius: 20px;
                padding: 28px;
                box-shadow: 0 12px 32px -12px rgba(15, 23, 42, 0.05);
            }
            [data-theme="dark"] .desktop-traffic-panel {
                background: #151922;
                border-color: rgba(255, 255, 255, 0.06);
                box-shadow: 0 20px 45px rgba(0, 0, 0, 0.4);
            }
            .desktop-traffic-clear-box {
                background: rgba(16, 185, 129, 0.055);
                border: 1px solid rgba(16, 185, 129, 0.22);
                border-radius: 16px;
            }
            [data-theme="dark"] .desktop-traffic-clear-box {
                background: rgba(16, 185, 129, 0.08);
                border-color: rgba(16, 185, 129, 0.22);
            }
            .desktop-traffic-cta-box {
                background: #f8fafc;
                border: 1px solid rgba(15, 23, 42, 0.07);
                border-radius: 16px;
            }
            [data-theme="dark"] .desktop-traffic-cta-box {
                background: #1D222E;
                border-color: rgba(255, 255, 255, 0.06);
            }
        }
        .desktop-traffic-alert-btn {
            background: rgba(245, 158, 11, 0.1);
            border: 1px solid rgba(245, 158, 11, 0.45);
            color: #b45309;
            transition: all 0.2s ease;
        }
        .desktop-traffic-alert-btn:hover {
            background: #f59e0b;
            border-color: #f59e0b;
            color: #ffffff;
        }
        [data-theme="dark"] .desktop-traffic-alert-btn {
            background: rgba(251, 191, 36, 0.12);
            border-color: rgba(251, 191, 36, 0.35);
            color: #fbbf24;
        }
        [data-theme="dark"] .desktop-traffic-alert-btn:hover {
            background: #fbbf24;
            border-color: #fbbf24;
            color: #0f172a;
        }
        .urgency-pill-badge {
            background: rgba(245, 158, 11, 0.14);
            color: #b45309;
            border: 1px solid rgba(245, 158, 11, 0.25);
        }
        [data-theme="dark"] .urgency-pill-badge {
            background: rgba(251, 191, 36, 0.14);
            color: #fbbf24;
            border-color: rgba(251, 191, 36, 0.28);
        }
        [data-theme="dark"] .desktop-request-clean-card .btn-dark {
            background: #252b3b;
            border-color: rgba(255, 255, 255, 0.12);
            color: #f8fafc;
        }
        [data-theme="dark"] .desktop-request-clean-card .btn-dark:hover {
            background: #ef4444;
            border-color: #ef4444;
            color: #ffffff;
        }
        .desktop-all-services-card {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.05) 0%, rgba(59, 130, 246, 0.06) 100%);
            border: 1px dashed rgba(239, 68, 68, 0.28);
            border-radius: 20px;
            padding: 22px 20px;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }
        .desktop-all-services-card:hover {
            transform: translateY(-3px);
            border-color: rgba(239, 68, 68, 0.55);
            box-shadow: 0 12px 28px rgba(239, 68, 68, 0.08);
        }
        [data-theme="dark"] .desktop-all-services-card {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.08) 0%, rgba(59, 130, 246, 0.08) 100%);
            border-color: rgba(248, 113, 113, 0.3);
        }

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

        .desktop-search-console {
            background: #f8fafc;
            border: 1px solid rgba(0, 0, 0, 0.07);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
            transition: all 0.25s ease;
        }
        .desktop-search-console:focus-within {
            background: #ffffff;
            border-color: rgba(239, 68, 68, 0.4);
            box-shadow: 0 4px 16px rgba(239, 68, 68, 0.08);
        }
        [data-theme="dark"] .desktop-search-console {
            background: #1D222E;
            border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
        }
        [data-theme="dark"] .desktop-search-console:focus-within {
            background: #1D222E;
            border-color: rgba(239, 68, 68, 0.5);
        }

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

        .desktop-request-clean-card {
            background: #ffffff; border-radius: 20px;
            border: 1px solid rgba(15, 23, 42, 0.06);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        [data-theme="dark"] .desktop-request-clean-card {
            background: #151922; border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
        }
        .desktop-request-clean-card:hover {
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.06); border-color: rgba(15, 23, 42, 0.12);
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
        [data-theme="dark"] .desktop-blood-badge {
            background: #dc2626;
            color: #ffffff;
        }

        .desktop-campaign-clean {
            background: #151922; border-radius: 22px;
            border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        }

        .desktop-sidebar-card {
            background: #ffffff; border-radius: 20px;
            border: 1px solid rgba(15, 23, 42, 0.06);
            box-shadow: 0 8px 26px rgba(0, 0, 0, 0.03);
        }
        [data-theme="dark"] .desktop-sidebar-card {
            background: #151922; border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: 0 8px 26px rgba(0, 0, 0, 0.35);
        }

        .desktop-first-aid-card {
            background: #ffffff; border-radius: 20px; padding: 22px 20px;
            border: 1px solid rgba(15, 23, 42, 0.06); box-shadow: 0 8px 24px rgba(0, 0, 0, 0.02);
            cursor: pointer; transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        [data-theme="dark"] .desktop-first-aid-card {
            background: #151922; border: 1px solid rgba(255, 255, 255, 0.06);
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

        .blood-group-chip {
            padding: 4px 11px; border-radius: 100px; font-size: 0.8rem; font-weight: 700;
            text-decoration: none; background: rgba(239, 68, 68, 0.05); color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.15); transition: all 0.15s ease;
        }
        [data-theme="dark"] .blood-group-chip {
            background: rgba(239, 68, 68, 0.14);
            color: #fca5a5;
            border-color: rgba(239, 68, 68, 0.28);
        }
        [data-theme="dark"] .eyebrow-badge[style*="dc2626"] {
            background: rgba(239, 68, 68, 0.16) !important;
            border-color: rgba(239, 68, 68, 0.3) !important;
            color: #fca5a5 !important;
        }
        [data-theme="dark"] .eyebrow-badge[style*="2563eb"] {
            background: rgba(59, 130, 246, 0.16) !important;
            border-color: rgba(59, 130, 246, 0.3) !important;
            color: #93c5fd !important;
        }
        .blood-group-chip:hover { background: #ef4444; color: #ffffff; transform: translateY(-1px); }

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

        .family-card-wrapper {
            background: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.06);
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
            padding: 28px 32px;
        }
        [data-theme="dark"] .family-card-wrapper {
            background: #151922;
            border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
        }
        .family-step-card {
            background: #f8fafc;
            border: 1px solid rgba(15, 23, 42, 0.06);
            border-radius: 14px;
            padding: 14px 16px;
            height: 100%;
            transition: all 0.2s ease;
        }
        .family-step-card:hover {
            border-color: rgba(15, 23, 42, 0.12);
            background: #ffffff;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }
        [data-theme="dark"] .family-step-card {
            background: #1D222E;
            border: 1px solid rgba(255, 255, 255, 0.06);
        }
        [data-theme="dark"] .family-step-card:hover {
            background: #242a38;
            border-color: rgba(255, 255, 255, 0.14);
        }
        .step-num-pill {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: #dc2626;
            color: #ffffff;
            font-weight: 800;
            font-size: 0.78rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .traffic-status-badge {
            background: #fffbeb !important;
            border: 1px solid #fde68a !important;
            color: #92400e !important;
            padding: 5px 13px !important;
            margin-bottom: 8px !important;
        }
        .traffic-status-badge i {
            color: #b45309 !important;
        }
        .traffic-status-badge span {
            color: #92400e !important;
            font-weight: 700 !important;
        }
        [data-theme="dark"] .traffic-status-badge {
            background: rgba(245, 158, 11, 0.15) !important;
            border-color: rgba(245, 158, 11, 0.35) !important;
        }
        [data-theme="dark"] .traffic-status-badge span {
            color: #fbbf24 !important;
        }
        [data-theme="dark"] .traffic-status-badge i {
            color: #f59e0b !important;
        }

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

<div class="d-lg-none">
    <div class="mobile-main-frame">
    
    <div class="row row-cols-2 mb-3" style="--bs-gutter-x: 10px; --bs-gutter-y: 10px; margin-top: 0;">
        <div class="col">
            <a href="tel:999" class="card border rounded-4 text-decoration-none h-100 shadow-2xs d-flex flex-column justify-content-between helpline-card-tile" style="padding: 14px 14px; min-height: 94px;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fw-bold text-danger" style="font-size: 1.3rem; line-height: 1;">999</span>
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width: 32px; height: 32px; background: rgba(220, 38, 38, 0.12); color: #dc2626;">
                        <i class="fa-solid fa-phone" style="font-size: 0.78rem;"></i>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-main" style="font-size: 0.85rem; line-height: 1.3; margin-bottom: 2px;">জাতীয় জরুরি সেবা</div>
                    <div class="text-sub" style="font-size: 0.7rem; line-height: 1.3;">পুলিশ • ফায়ার • অ্যাম্বুলেন্স</div>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="tel:333" class="card border rounded-4 text-decoration-none h-100 shadow-2xs d-flex flex-column justify-content-between helpline-card-tile" style="padding: 14px 14px; min-height: 94px;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fw-bold text-primary" style="font-size: 1.3rem; line-height: 1;">333</span>
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width: 32px; height: 32px; background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                        <i class="fa-solid fa-circle-info" style="font-size: 0.78rem;"></i>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-main" style="font-size: 0.85rem; line-height: 1.3; margin-bottom: 2px;">সরকারি তথ্যসেবা</div>
                    <div class="text-sub" style="font-size: 0.7rem; line-height: 1.3;">নাগরিক সেবা ও তথ্য</div>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="tel:109" class="card border rounded-4 text-decoration-none h-100 shadow-2xs d-flex flex-column justify-content-between helpline-card-tile" style="padding: 14px 14px; min-height: 94px;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fw-bold" style="color: #d97706; font-size: 1.3rem; line-height: 1;">109</span>
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width: 32px; height: 32px; background: rgba(217, 119, 6, 0.12); color: #d97706;">
                        <i class="fa-solid fa-children" style="font-size: 0.78rem;"></i>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-main" style="font-size: 0.85rem; line-height: 1.3; margin-bottom: 2px;">নারী ও শিশু সুরক্ষা</div>
                    <div class="text-sub" style="font-size: 0.7rem; line-height: 1.3;">সহায়তা ও প্রতিরোধ</div>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="tel:16263" class="card border rounded-4 text-decoration-none h-100 shadow-2xs d-flex flex-column justify-content-between helpline-card-tile" style="padding: 14px 14px; min-height: 94px;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fw-bold text-success" style="font-size: 1.3rem; line-height: 1;">16263</span>
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width: 32px; height: 32px; background: rgba(5, 150, 105, 0.12); color: #059669;">
                        <i class="fa-solid fa-stethoscope" style="font-size: 0.78rem;"></i>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-main" style="font-size: 0.85rem; line-height: 1.3; margin-bottom: 2px;">স্বাস্থ্য বাতায়ন</div>
                    <div class="text-sub" style="font-size: 0.7rem; line-height: 1.3;">২৪/৭ ডাক্তারের পরামর্শ</div>
                </div>
            </a>
        </div>
    </div>

    <div class="card border mb-4 shadow-2xs d-flex flex-row align-items-center justify-content-between family-strip-card" style="padding: 13px 16px; border-radius: 18px;">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-danger rounded-circle p-0 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px;">
                <i class="fa-solid fa-shield-heart text-white" style="font-size: 0.82rem;"></i>
            </span>
            <span class="fw-bold text-main" style="font-size: 0.88rem;">ফ্যামিলি সার্কেল (০/৬)</span>
        </div>
        <div class="d-flex align-items-center">
            <a href="{{ url('/profile') }}" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center justify-content-center gap-1" style="font-size: 0.74rem; min-height: 34px;">
                <i class="fa-solid fa-user-plus" style="font-size: 0.68rem;"></i> <span>ইনভাইট +</span>
            </a>
        </div>
    </div>

    <div class="mobile-section-block mb-4">
        <div class="mobile-section-header mb-3">
            <div>
                <h5 class="section-title text-main lang mb-0" data-en="Nearest Emergency Units" data-bn="নিকটস্থ জরুরি সেবা">নিকটস্থ জরুরি সেবা</h5>
            </div>
            <button type="button" onclick="detectUserLocation()" class="btn btn-outline-danger btn-sm rounded-pill px-2.5 py-1 fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.72rem; min-height: 32px;">
                <i class="fa-solid fa-location-arrow"></i> <span class="lang" data-en="GPS" data-bn="জিপিএস">জিপিএস</span>
            </button>
        </div>

        <div class="nearby-chips-scroll mb-3" id="nearbyChipsContainer">
            <span class="nearby-loc-chip active" data-loc="mirpur" onclick="selectAreaLocation('mirpur', 23.8069, 90.3685, this)"><span class="lang" data-en="Mirpur" data-bn="মিরপুর">মিরপুর</span></span>
            <span class="nearby-loc-chip" data-loc="dhanmondi" onclick="selectAreaLocation('dhanmondi', 23.7461, 90.3742, this)"><span class="lang" data-en="Dhanmondi" data-bn="ধানমন্ডি">ধানমন্ডি</span></span>
            <span class="nearby-loc-chip" data-loc="gulshan" onclick="selectAreaLocation('gulshan', 23.7892, 90.4135, this)"><span class="lang" data-en="Gulshan" data-bn="গুলশান">গুলশান</span></span>
            <span class="nearby-loc-chip" data-loc="uttara" onclick="selectAreaLocation('uttara', 23.8732, 90.3957, this)"><span class="lang" data-en="Uttara" data-bn="উত্তরা">উত্তরা</span></span>
            <span class="nearby-loc-chip" data-loc="motijheel" onclick="selectAreaLocation('motijheel', 23.7330, 90.4172, this)"><span class="lang" data-en="Motijheel" data-bn="মতিঝিল">মতিঝিল</span></span>
            <span class="nearby-loc-chip" data-loc="mohammadpur" onclick="selectAreaLocation('mohammadpur', 23.7600, 90.3550, this)"><span class="lang" data-en="Mohammadpur" data-bn="মোহাম্মদপুর">মোহাম্মদপুর</span></span>
        </div>

        @php
            $serviceIconMap = [
                'police' => ['icon' => 'fa-building-shield', 'color' => 'warning', 'name' => 'পুলিশ স্টেশন', 'en' => 'Police Station', 'url' => url('/services/police')],
                'ambulance' => ['icon' => 'fa-truck-medical', 'color' => 'primary', 'name' => 'অ্যাম্বুলেন্স', 'en' => 'Ambulance', 'url' => url('/services/ambulance')],
                'fire_service' => ['icon' => 'fa-fire-extinguisher', 'color' => 'danger', 'name' => 'ফায়ার সার্ভিস', 'en' => 'Fire Service', 'url' => url('/services/fire_service')],
                'hospital' => ['icon' => 'fa-hospital', 'color' => 'info', 'name' => 'হাসপাতাল', 'en' => 'Hospital', 'url' => url('/services/hospital')],
                'pharmacy' => ['icon' => 'fa-prescription-bottle-medical', 'color' => 'success', 'name' => '২৪/৭ ফার্মেসি', 'en' => '24/7 Pharmacy', 'url' => url('/services/pharmacy')],
            ];
        @endphp

        <div class="splide mobile-app-splide" id="mobileNearbySplide">
            <div class="splide__track">
                <ul class="splide__list" id="mobileNearbyCardsContainer">
                    @foreach(['ambulance', 'fire_service', 'hospital', 'pharmacy', 'police'] as $stype)
                        @php
                            $sItem = $defaultNearest[$stype] ?? null;
                            $cfg = $serviceIconMap[$stype];
                        @endphp
                        <li class="splide__slide">
                            <div class="nearby-touch-card h-100" id="mobile-card-{{ $stype }}">
                                <div class="app-card p-3 nearby-card h-100 d-flex flex-column justify-content-between" style="border-radius: 18px;">
                                    <div>
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="nearby-service-icon bg-{{ $cfg['color'] }} bg-opacity-10 text-{{ $cfg['color'] }}" style="width: 36px; height: 36px; font-size: 1rem; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="fa-solid {{ $cfg['icon'] }}"></i>
                                                </div>
                                                <span class="badge bg-light text-dark small fw-bold lang" data-en="{{ $cfg['en'] }}" data-bn="{{ $cfg['name'] }}">{{ $cfg['name'] }}</span>
                                            </div>
                                            <span class="nearby-dist-chip dist-chip-val flex-shrink-0" id="mobile-dist-{{ $stype }}">
                                                <i class="fa-solid fa-route"></i> {{ $sItem->distance_km ?? '0.5' }} কিমি
                                            </span>
                                        </div>

                                        <div class="mb-2">
                                            <h6 class="fw-bold text-main mb-1 service-name-val" id="mobile-name-{{ $stype }}" 
                                                data-name-bn="{{ $sItem->name_bn ?? $cfg['name'] }}" 
                                                data-name-en="{{ $sItem->name_en ?? $cfg['en'] }}" 
                                                title="{{ $sItem->name_bn ?? $sItem->name_en ?? $cfg['name'] }}" style="font-size: 0.9rem; line-height: 1.35; min-height: 2.35em; max-height: 2.6em; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $sItem->name_bn ?? $sItem->name_en ?? $cfg['name'] }}</h6>
                                            <small class="text-sub text-truncate d-block service-addr-val" id="mobile-addr-{{ $stype }}" style="font-size: 0.74rem;" title="{{ $sItem->address ?? 'Dhaka, Bangladesh' }}">{{ $sItem->address ?? 'Dhaka, Bangladesh' }}</small>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2 pt-2 border-top mt-auto align-items-center">
                                        <a href="tel:{{ $sItem->phone ?? '999' }}" class="btn btn-dark btn-sm rounded-pill flex-grow-1 fw-bold d-inline-flex align-items-center justify-content-center gap-1.5 service-phone-val" id="mobile-phone-{{ $stype }}" style="min-height: 42px; font-size: 0.82rem; padding: 6px 12px; white-space: nowrap;">
                                            <i class="fa-solid fa-phone"></i> <span class="lang" data-en="Call Now" data-bn="কল করুন">কল করুন</span>
                                        </a>
                                        <a href="{{ $cfg['url'] }}" class="btn btn-outline-secondary btn-sm rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px; min-width: 42px; min-height: 42px;" title="সকল তালিকা দেখুন" data-en-title="View Full Directory" data-bn-title="সকল তালিকা দেখুন">
                                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.85rem;"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <div class="mobile-section-block mb-4">
        <div class="mobile-section-header mb-3">
            <h5 class="section-title text-main lang mb-0" data-en="First Aid Quick Guide" data-bn="জরুরি প্রাথমিক চিকিৎসা নির্দেশিকা">জরুরি প্রাথমিক চিকিৎসা নির্দেশিকা</h5>
            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-0.5 small fw-bold">লাইফ সেভিং</span>
        </div>
        <div class="splide mobile-app-splide" id="mobileFirstAidSplide">
            <div class="splide__track">
                <ul class="splide__list">
                    <li class="splide__slide">
                        <div class="app-card p-3 h-100 text-start d-flex flex-column justify-content-between" onclick="openFirstAidModal('bleeding')" style="cursor: pointer; min-height: 108px; border-radius: 18px;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-danger rounded-circle p-0" style="width: 30px; height: 30px; min-width: 30px; display: inline-flex; align-items: center; justify-content: center;"><i class="fa-solid fa-droplet text-white"></i></span>
                                <span class="fw-bold text-main small lang" data-en="Severe Bleeding" data-bn="তীব্র রক্তপাত বন্ধ">তীব্র রক্তপাত বন্ধ</span>
                            </div>
                            <p class="text-sub small mb-0" style="font-size: 0.74rem; line-height: 1.4;">ক্ষতস্থানে সরাসরি চাপ দিন ও পরিষ্কার কাপড় ব্যবহার করুন</p>
                        </div>
                    </li>
                    <li class="splide__slide">
                        <div class="app-card p-3 h-100 text-start d-flex flex-column justify-content-between" onclick="openFirstAidModal('cpr')" style="cursor: pointer; min-height: 108px; border-radius: 18px;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-warning rounded-circle p-0" style="width: 30px; height: 30px; min-width: 30px; display: inline-flex; align-items: center; justify-content: center;"><i class="fa-solid fa-heart-pulse text-dark"></i></span>
                                <span class="fw-bold text-main small lang" data-en="CPR & Heart Attack" data-bn="সিপিআর ও হার্ট অ্যাটাক">সিপিআর ও হার্ট অ্যাটাক</span>
                            </div>
                            <p class="text-sub small mb-0" style="font-size: 0.74rem; line-height: 1.4;">বুকে দ্রুত প্রতি মিনিটে ১০০-১২০ বার চাপ দিন</p>
                        </div>
                    </li>
                    <li class="splide__slide">
                        <div class="app-card p-3 h-100 text-start d-flex flex-column justify-content-between" onclick="openFirstAidModal('burn')" style="cursor: pointer; min-height: 108px; border-radius: 18px;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-danger rounded-circle p-0" style="width: 30px; height: 30px; min-width: 30px; display: inline-flex; align-items: center; justify-content: center;"><i class="fa-solid fa-fire text-white"></i></span>
                                <span class="fw-bold text-main small lang" data-en="Burn Care" data-bn="পোড়া রোগীর যত্ন">পোড়া রোগীর যত্ন</span>
                            </div>
                            <p class="text-sub small mb-0" style="font-size: 0.74rem; line-height: 1.4;">পোড়া জায়গায় অবিলম্বে ২০ মিনিট সাধারণ পানি ঢালুন</p>
                        </div>
                    </li>
                    <li class="splide__slide">
                        <div class="app-card p-3 h-100 text-start d-flex flex-column justify-content-between" onclick="openFirstAidModal('stroke')" style="cursor: pointer; min-height: 108px; border-radius: 18px;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-info rounded-circle p-0" style="width: 30px; height: 30px; min-width: 30px; display: inline-flex; align-items: center; justify-content: center;"><i class="fa-solid fa-brain text-white"></i></span>
                                <span class="fw-bold text-main small lang" data-en="Stroke (FAST)" data-bn="স্ট্রোক টেস্ট (FAST)">স্ট্রোক টেস্ট (FAST)</span>
                            </div>
                            <p class="text-sub small mb-0" style="font-size: 0.74rem; line-height: 1.4;">মুখ বেঁকে যাওয়া বা হাত অবশ হলে দ্রুত ৯৯৯ কল দিন</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="mobile-section-block mb-4">
        <div class="mobile-section-header mb-3">
            <h5 class="section-title text-main lang mb-0" data-en="Platform Overview" data-bn="পরিসংখ্যান ওভারভিউ">পরিসংখ্যান ওভারভিউ</h5>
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

    <div class="mobile-section-block mb-4">
        <div class="mobile-section-header mb-3">
            <h5 class="section-title text-main lang mb-0" data-en="Service Network" data-bn="সার্ভিস ডিরেক্টরি">সার্ভিস ডিরেক্টরি</h5>
            <span class="badge bg-light text-muted border rounded-pill px-2 py-0.5 small fw-semibold">৬টি ক্যাটাগরি</span>
        </div>
        <div class="row g-2">
            <div class="col-4">
                <a href="{{ url('/services/ambulance') }}" class="app-card service-grid-card bg-blue-soft text-decoration-none">
                    <i class="fa-solid fa-truck-medical text-primary"></i>
                    <div class="service-grid-title text-main lang" data-en="Ambulance" data-bn="অ্যাম্বুলেন্স">Ambulance</div>
                    <div class="service-grid-sub text-sub">জরুরি গাড়ি</div>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/services/fire_service') }}" class="app-card service-grid-card bg-pink-soft text-decoration-none">
                    <i class="fa-solid fa-fire-extinguisher text-danger"></i>
                    <div class="service-grid-title text-main lang" data-en="Fire Service" data-bn="ফায়ার">Fire</div>
                    <div class="service-grid-sub text-sub">উদ্ধার ও আগুন</div>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/services/hospital') }}" class="app-card service-grid-card bg-cyan-soft text-decoration-none">
                    <i class="fa-solid fa-hospital text-info"></i>
                    <div class="service-grid-title text-main lang" data-en="Hospitals" data-bn="হাসপাতাল">Hospital</div>
                    <div class="service-grid-sub text-sub">২৪/৭ ইমার্জেন্সি</div>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/services/pharmacy') }}" class="app-card service-grid-card bg-green-soft text-decoration-none">
                    <i class="fa-solid fa-prescription-bottle-medical text-success"></i>
                    <div class="service-grid-title text-main lang" data-en="Pharmacy" data-bn="ফার্মেসি">Pharmacy</div>
                    <div class="service-grid-sub text-sub">২৪/৭ ঔষধ</div>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/services/police') }}" class="app-card service-grid-card bg-yellow-soft text-decoration-none">
                    <i class="fa-solid fa-building-shield text-warning"></i>
                    <div class="service-grid-title text-main lang" data-en="Police" data-bn="পুলিশ">Police</div>
                    <div class="service-grid-sub text-sub">থানা ও ফাঁড়ি</div>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/blood') }}" class="app-card service-grid-card bg-red-soft text-decoration-none">
                    <i class="fa-solid fa-droplet text-danger"></i>
                    <div class="service-grid-title text-main lang" data-en="Blood Bank" data-bn="ব্লাড ব্যাংক">Blood</div>
                    <div class="service-grid-sub text-sub">রক্তদাতা হাব</div>
                </a>
            </div>
        </div>
    </div>

    <div class="mobile-section-block mb-4">
        <div class="mobile-section-header mb-3">
            <div>
                <h5 class="section-title text-main lang mb-0" data-en="Urgent Blood Needs" data-bn="জরুরী রক্তের আবেদন">জরুরী রক্তের আবেদন</h5>
            </div>
            <a href="{{ url('/blood/requests') }}" class="text-decoration-none small text-danger fw-bold lang" data-en="View All →" data-bn="সব দেখুন →">সব দেখুন →</a>
        </div>

        @if($bloodRequests->count() > 0)
            <div class="splide mobile-app-splide mb-4" id="mobileBloodSplide" style="margin-bottom: 24px !important;">
                <div class="splide__track">
                    <ul class="splide__list">
                        @foreach($bloodRequests as $req)
                            <li class="splide__slide">
                                <div class="app-card p-3 h-100 d-flex flex-column justify-content-between text-start" style="border-radius: 18px;">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge bg-danger rounded-pill px-3 py-1 fw-bold fs-6">{{ $req->blood_group }}</span>
                                            <div class="text-end">
                                                <small class="fw-bold text-danger d-block">{{ $req->bags_needed }} ব্যাগ প্রয়োজন</small>
                                                @if($req->urgency)
                                                    <span class="badge bg-warning text-dark rounded-pill px-2 py-0.5" style="font-size: 0.65rem;">{{ $req->urgency }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <h6 class="fw-bold mb-1 text-main text-truncate" title="{{ $req->hospital_name }}" style="font-size: 0.95rem;">{{ $req->hospital_name }}</h6>
                                        <div class="text-sub small fw-semibold mb-3 text-truncate">
                                            <i class="fa-solid fa-user me-1 text-danger"></i> {{ $req->patient_name }}
                                        </div>
                                    </div>
                                    <a href="tel:{{ $req->phone }}" class="btn btn-dark w-100 rounded-pill fw-bold py-2 mt-auto d-inline-flex align-items-center justify-content-center gap-2" style="min-height: 44px; font-size: 0.85rem;">
                                        <i class="fa-solid fa-phone"></i> <span class="lang" data-en="Call Now" data-bn="কল করুন">কল করুন</span>
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @else
            <div class="app-card p-3 text-center my-2">
                <i class="fa-solid fa-heart-circle-check text-success fs-3 mb-1"></i>
                <div class="small fw-bold text-main lang" data-en="No Urgent Requests" data-bn="রক্তের জরুরি আবেদন নেই">রক্তের জরুরি আবেদন নেই</div>
            </div>
        @endif

        <div class="card border-0 rounded-4 p-3 text-white shadow-2xs mt-4 mb-2" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); margin-top: 20px !important; margin-bottom: 24px !important; border-radius: 18px !important;">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="badge bg-danger rounded-pill px-2.5 py-0.5 small fw-bold" style="font-size: 0.68rem;">
                    <i class="fa-solid fa-calendar-check me-1"></i> <span class="lang" data-en="Upcoming Campaign" data-bn="আসন্ন ক্যাম্পেইন">আসন্ন ক্যাম্পেইন</span>
                </span>
                <span class="badge bg-white bg-opacity-10 text-white rounded-pill px-2 py-0.5" style="font-size: 0.65rem;">রক্তদান</span>
            </div>
            <h6 class="fw-bold mb-1 text-white lang" style="font-size: 0.92rem; line-height: 1.35;" data-en="Mega Blood Donation Camp 2026" data-bn="মেগা ব্লাড ডোনেশন ক্যাম্প ২০২৬">মেগা ব্লাড ডোনেশন ক্যাম্প ২০২৬</h6>
            <p class="small text-white-50 mb-2.5" style="font-size: 0.72rem; line-height: 1.4;">
                <i class="fa-solid fa-location-dot me-1 text-danger"></i> <span class="lang" data-en="TSC Auditorium, University of Dhaka • 10-12 August" data-bn="টিএসসি অডিটোরিয়াম, ঢাকা বিশ্ববিদ্যালয় • ১০-১২ আগস্ট">টিএসসি অডিটোরিয়াম, ঢাকা বিশ্ববিদ্যালয় • ১০-১২ আগস্ট</span>
            </p>
            <a href="{{ url('/blood') }}" class="btn btn-light btn-sm rounded-pill py-1.5 px-3 fw-bold w-100 d-inline-flex align-items-center justify-content-center gap-1.5 lang" style="font-size: 0.78rem; min-height: 40px;" data-en="Join Campaign" data-bn="অংশগ্রহণ করুন">
                <span>অংশগ্রহণ করুন</span> <i class="fa-solid fa-arrow-right" style="font-size: 0.7rem;"></i>
            </a>
        </div>
    </div>

    <div class="mobile-section-block mb-4">
        <div class="mobile-section-header mb-3">
            <div>
                <h5 class="section-title text-main lang mb-0" data-en="Live Traffic Updates" data-bn="লাইভ ট্রাফিক আপডেট">লাইভ ট্রাফিক আপডেট</h5>
            </div>
            <a href="{{ route('traffic.index') }}" class="text-decoration-none small text-warning fw-bold lang" data-en="View All →" data-bn="সব দেখুন →">সব দেখুন →</a>
        </div>

        @if($trafficAlerts->count() > 0)
            <div class="splide mobile-app-splide mb-2" id="mobileTrafficSplide">
                <div class="splide__track">
                    <ul class="splide__list">
                        @foreach($trafficAlerts as $tAlert)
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
                                <div class="app-card p-3 h-100 d-flex flex-column justify-content-between text-start" style="border-radius: 18px;">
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
            <div class="app-card p-3 d-flex align-items-center justify-content-between my-2" style="background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.2);">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-circle-check text-success"></i>
                    <small class="fw-bold text-main lang" data-en="Roads are clear: No major traffic jams reported" data-bn="সড়ক স্বাভাবিক: বর্তমানে কোনো বড় জ্যাম নেই">সড়ক স্বাভাবিক: বর্তমানে কোনো বড় জ্যাম নেই</small>
                </div>
                <a href="{{ route('traffic.index') }}" class="small text-decoration-none fw-bold text-success lang" data-en="Check" data-bn="দেখুন">দেখুন</a>
            </div>
        @endif
    </div>

    <div class="mobile-section-block mb-4">
        <div class="mobile-section-header mb-3">
            <div>
                <h5 class="section-title text-main lang mb-0" data-en="Emergency Missing Trace" data-bn="জরুরি সন্ধান (Missing)">জরুরি সন্ধান (Missing)</h5>
            </div>
            <a href="{{ route('missing.index') }}" class="text-decoration-none small text-danger fw-bold lang" data-en="View All →" data-bn="সব দেখুন →">সব দেখুন →</a>
        </div>

        @if($missingAlerts->count() > 0)
            <div class="splide mobile-app-splide mb-2" id="mobileMissingSplide">
                <div class="splide__track">
                    <ul class="splide__list">
                        @foreach($missingAlerts as $mAlert)
                            @php
                                $isPerson = $mAlert->category === 'person';
                                $catEn = $isPerson ? 'Missing Person' : ucfirst($mAlert->category);
                                $catBn = match($mAlert->category) {
                                    'person' => 'নিখোঁজ ব্যক্তি',
                                    'vehicle' => 'যানবাহন',
                                    'pet' => 'পোষা প্রাণী',
                                    'valuable' => 'মূল্যবান বস্তু',
                                    default => $mAlert->category
                                };
                                $iconClass = match($mAlert->category) {
                                    'person' => 'fa-user',
                                    'vehicle' => 'fa-motorcycle',
                                    'pet' => 'fa-paw',
                                    'valuable' => 'fa-gem',
                                    default => 'fa-circle-question'
                                };
                            @endphp
                            <li class="splide__slide">
                                <div class="app-card p-3 h-100 d-flex flex-column justify-content-between text-start" style="border-radius: 18px;">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            @if($isPerson)
                                                <span class="badge bg-danger text-white rounded-pill px-2.5 py-0.5 small fw-bold shadow-sm" style="font-size: 0.68rem;">
                                                    <i class="fa-solid fa-triangle-exclamation me-1"></i>
                                                    <span class="lang" data-en="Missing Person" data-bn="নিখোঁজ ব্যক্তি">নিখোঁজ ব্যক্তি</span>
                                                </span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-dark border rounded-pill px-2.5 py-0.5 small fw-bold" style="font-size: 0.68rem;">
                                                    <i class="fa-solid {{ $iconClass }} me-1"></i>
                                                    <span class="lang" data-en="{{ $catEn }}" data-bn="{{ $catBn }}">{{ $catBn }}</span>
                                                </span>
                                            @endif
                                            @if($mAlert->reward)
                                                <span class="badge bg-warning text-dark rounded-pill px-2 py-0.5 small fw-bold" style="font-size: 0.65rem;">
                                                    {{ $mAlert->reward }}
                                                </span>
                                            @endif
                                        </div>

                                        <div class="mb-2">
                                            @if($mAlert->photo_path)
                                                <a href="{{ route('missing.show', $mAlert->id) }}" class="d-block mb-2">
                                                    <img src="{{ asset($mAlert->photo_path) }}" class="w-100 rounded-3 object-fit-cover shadow-sm" style="height: 112px;" alt="{{ $mAlert->title }}" loading="lazy">
                                                </a>
                                                <h6 class="fw-bold mb-1 text-main text-truncate" style="font-size: 0.9rem;">
                                                    <a href="{{ route('missing.show', $mAlert->id) }}" class="text-decoration-none text-reset">
                                                        {{ $mAlert->title }}
                                                    </a>
                                                </h6>
                                                <small class="text-sub text-truncate d-block" style="font-size: 0.72rem;">
                                                    <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $mAlert->last_seen_location }}
                                                </small>
                                            @else
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 28px; height: 28px; background: rgba(239, 68, 68, 0.1); color: #dc2626; font-size: 0.78rem;">
                                                        <i class="fa-solid {{ $iconClass }}"></i>
                                                    </span>
                                                    <h6 class="fw-bold mb-0 text-main text-truncate flex-grow-1" style="font-size: 0.9rem;">
                                                        <a href="{{ route('missing.show', $mAlert->id) }}" class="text-decoration-none text-reset">
                                                            {{ $mAlert->title }}
                                                        </a>
                                                    </h6>
                                                </div>
                                                <small class="text-sub text-truncate d-block" style="font-size: 0.72rem;">
                                                    <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $mAlert->last_seen_location }}
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2 pt-2 border-top mt-auto align-items-center">
                                        <a href="tel:{{ $mAlert->contact_phone }}" class="btn btn-outline-danger btn-sm rounded-pill px-2 py-1 fw-bold flex-grow-1 d-inline-flex align-items-center justify-content-center gap-1" style="min-height: 40px; font-size: 0.78rem;">
                                            <i class="fa-solid fa-phone"></i> <span class="lang" data-en="Call" data-bn="কল">কল</span>
                                        </a>
                                        <a href="{{ route('missing.show', $mAlert->id) }}" class="btn btn-danger btn-sm rounded-pill px-3 py-1 fw-bold text-white d-inline-flex align-items-center justify-content-center" style="min-height: 40px; font-size: 0.78rem;">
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
            <div class="app-card p-3 text-center my-2">
                <i class="fa-solid fa-shield-heart text-success fs-3 mb-1"></i>
                <div class="small fw-bold text-main lang" data-en="No Missing Reports" data-bn="নিখোঁজ রিপোর্ট নেই">নিখোঁজ রিপোর্ট নেই</div>
            </div>
        @endif
    </div>

    <div class="mobile-section-block mb-4">
        <div class="card border-0 rounded-4 p-3 mobile-info-notice-card" style="background: rgba(0, 0, 0, 0.03); border: 1px solid rgba(0, 0, 0, 0.05) !important;">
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

<div class="d-none d-lg-block site-main-container py-4">

    <section class="desktop-hero-clean py-2 mb-4">
        <div class="row align-items-stretch g-4">
            <div class="col-lg-7 d-flex">
                <div class="desktop-hero-card p-4 w-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="desktop-live-badge d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill mb-3">
                            <span class="pulse-dot"></span>
                            <span class="small fw-bold lang" data-en="Verified Citizen Emergency Directory" data-bn="উন্মুক্ত নাগরিক ডিরেক্টরি ও সহায়তা নেটওয়ার্ক">উন্মুক্ত নাগরিক ডিরেক্টরি ও সহায়তা নেটওয়ার্ক</span>
                        </div>

                        <h1 class="desktop-hero-title mb-3" style="font-size: 2.3rem; line-height: 1.28;">
                            <span class="lang" data-en="Emergency Contact in Crisis, By Your Side for Everyday Needs." data-bn="বিপদে জরুরি যোগাযোগ, প্রতিদিনের প্রয়োজনে আপনার পাশে।">বিপদে জরুরি যোগাযোগ, প্রতিদিনের প্রয়োজনে আপনার পাশে।</span>
                        </h1>

                        <p class="desktop-hero-sub text-sub mb-4" style="font-size: 0.96rem; line-height: 1.65;">
                            <span class="lang" data-en="Reliable citizen guide for nearest blood donors, ambulances, hospitals, police, and traffic updates in emergencies." data-bn="জরুরি মুহূর্তে নিকটস্থ রক্তদাতা, অ্যাম্বুলেন্স, হাসপাতাল, পুলিশ ও ট্রাফিক তথ্যের নির্ভরযোগ্য নাগরিক সহায়িকা।">জরুরি মুহূর্তে নিকটস্থ রক্তদাতা, অ্যাম্বুলেন্স, হাসপাতাল, পুলিশ ও ট্রাফিক তথ্যের নির্ভরযোগ্য নাগরিক সহায়িকা।</span>
                        </p>
                    </div>

                    <div>
                        <div class="d-flex flex-wrap gap-3 align-items-center pb-3">
                            <button type="button" onclick="triggerSOS()" class="desktop-hero-sos-btn">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span class="lang" data-en="Send Emergency SOS" data-bn="জরুরী এসওএস">জরুরী এসওএস</span>
                            </button>

                            <a href="{{ route('blood.request.create') }}" class="desktop-hero-secondary-btn">
                                <i class="fa-solid fa-droplet text-danger me-2"></i>
                                <span class="lang" data-en="Request Blood" data-bn="রক্তের আবেদন">রক্তের আবেদন</span>
                            </a>

                            <a href="{{ url('/blood/donors') }}" class="desktop-hero-ghost-btn">
                                <i class="fa-solid fa-magnifying-glass me-2"></i>
                                <span class="lang" data-en="Find Donors" data-bn="ডোনার খুঁজুন">ডোনার খুঁজুন</span>
                            </a>
                        </div>

                        <div class="desktop-hero-trust-strip pt-3 d-flex flex-wrap align-items-center gap-4 text-sub" style="font-size: 0.78rem; font-weight: 600;">
                            <span class="d-inline-flex align-items-center gap-2"><i class="fa-solid fa-circle-check text-success"></i> <span class="lang" data-en="Verified Data" data-bn="যাচাইকৃত তথ্য">যাচাইকৃত তথ্য</span></span>
                            <span class="d-inline-flex align-items-center gap-2"><i class="fa-solid fa-bolt text-warning"></i> <span class="lang" data-en="24/7 Active" data-bn="২৪/৭ সক্রিয়">২৪/৭ সক্রিয়</span></span>
                            <span class="d-inline-flex align-items-center gap-2"><i class="fa-solid fa-shield-heart text-danger"></i> <span class="lang" data-en="100% Free Citizen Aid" data-bn="সম্পূর্ণ বিনামূল্যে সেবা">সম্পূর্ণ বিনামূল্যে সেবা</span></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 d-flex">
                <div class="desktop-hotline-panel p-4 w-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                        <span class="small fw-bold text-sub text-uppercase tracking-wider lang" data-en="Emergency Helpline Directory (Public Service)" data-bn="জরুরি হেল্পলাইন ডিরেক্টরি (পাবলিক সার্ভিস)" style="font-size: 0.75rem;">জরুরি হেল্পলাইন ডিরেক্টরি (পাবলিক সার্ভিস)</span>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2.5 py-1 small fw-semibold lang" data-en="Direct Dial" data-bn="সরাসরি ডায়াল" style="font-size: 0.72rem;">সরাসরি ডায়াল</span>
                    </div>

                    <div class="row g-3 flex-grow-1">
                        <div class="col-6">
                            <a href="tel:999" class="desktop-hotline-item text-decoration-none">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="hotline-num text-danger mb-0">999</div>
                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger" style="width: 30px; height: 30px; font-size: 0.8rem;"><i class="fa-solid fa-phone"></i></span>
                                </div>
                                <div class="hotline-name text-main lang" data-en="National Emergency" data-bn="জাতীয় জরুরী সেবা">জাতীয় জরুরী সেবা</div>
                                <div class="hotline-desc text-sub lang" data-en="Police • Fire • Ambulance" data-bn="পুলিশ • ফায়ার • অ্যাম্বুলেন্স">পুলিশ • ফায়ার • অ্যাম্বুলেন্স</div>
                            </a>
                        </div>
                        
                        <div class="col-6">
                            <a href="tel:333" class="desktop-hotline-item text-decoration-none">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="hotline-num text-primary mb-0">333</div>
                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary" style="width: 30px; height: 30px; font-size: 0.8rem;"><i class="fa-solid fa-circle-info"></i></span>
                                </div>
                                <div class="hotline-name text-main lang" data-en="Citizen & Govt Info" data-bn="সরকারি তথ্যসেবা">সরকারি তথ্যসেবা</div>
                                <div class="hotline-desc text-sub lang" data-en="Relief & Citizen Services" data-bn="নাগরিক সেবা ও ত্রাণ">নাগরিক সেবা ও ত্রাণ</div>
                            </a>
                        </div>
                        
                        <div class="col-6">
                            <a href="tel:109" class="desktop-hotline-item text-decoration-none">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="hotline-num text-warning mb-0">109</div>
                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning" style="width: 30px; height: 30px; font-size: 0.8rem;"><i class="fa-solid fa-children"></i></span>
                                </div>
                                <div class="hotline-name text-main lang" data-en="Women & Child Helpline" data-bn="নারী ও শিশু সুরক্ষা">নারী ও শিশু সুরক্ষা</div>
                                <div class="hotline-desc text-sub lang" data-en="Legal & Emergency Aid" data-bn="আইনি ও তাৎক্ষণিক উদ্ধার">আইনি ও তাৎক্ষণিক উদ্ধার</div>
                            </a>
                        </div>
                        
                        <div class="col-6">
                            <a href="tel:16263" class="desktop-hotline-item text-decoration-none">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="hotline-num text-success mb-0">16263</div>
                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success" style="width: 30px; height: 30px; font-size: 0.8rem;"><i class="fa-solid fa-stethoscope"></i></span>
                                </div>
                                <div class="hotline-name text-main lang" data-en="National Health Desk" data-bn="স্বাস্থ্য বাতায়ন">স্বাস্থ্য বাতায়ন</div>
                                <div class="hotline-desc text-sub lang" data-en="24/7 Doctor Consult" data-bn="২৪/৭ ডাক্তার পরামর্শ">২৪/৭ ডাক্তার পরামর্শ</div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-4">
        <div class="family-card-wrapper">
            <div class="row align-items-stretch g-3 g-xl-4">
                <div class="col-lg-8 d-flex flex-column justify-content-between">
                    <div>
                        <div class="eyebrow-badge d-inline-flex align-items-center gap-1 mb-2" style="background: rgba(220, 38, 38, 0.08); border: 1px solid rgba(220, 38, 38, 0.2); color: #dc2626;">
                            <i class="fa-solid fa-shield-heart text-danger"></i>
                            <span class="fw-bold">মিউচুয়াল ফ্যামিলি SOS • মোবাইল অ্যাপ ফিচার</span>
                        </div>
                        <h3 class="fw-bold text-main mb-2" style="font-size: 1.35rem; line-height: 1.3;">পরিবারের ৬ জন সদস্যের সম্পূর্ণ ব্যক্তিগত নিরাপত্তা বলয়</h3>
                        <p class="text-sub mb-3" style="font-size: 0.9rem; line-height: 1.6;">
                            প্রয়োজন মোবাইল অ্যাপের মাধ্যমে পরিবার ও বন্ধুদের যুক্ত করুন। বিপদে ১-ট্যাপে সবার ফোনে বেজে উঠবে লাইভ সাইরেন, রিয়েল-টাইম জিপিএস ও ব্যাটারি লেভেল।
                        </p>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="family-step-card d-flex align-items-start gap-3">
                                <span class="step-num-pill">১</span>
                                <div>
                                    <div class="fw-bold text-main mb-1" style="font-size: 0.88rem; line-height: 1.35;">ইনভাইট কোড পাঠান</div>
                                    <div class="text-sub" style="font-size: 0.78rem; line-height: 1.45;">অ্যাপ থেকে ২৪ ঘণ্টার কোড শেয়ার করুন</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="family-step-card d-flex align-items-start gap-3">
                                <span class="step-num-pill">২</span>
                                <div>
                                    <div class="fw-bold text-main mb-1" style="font-size: 0.88rem; line-height: 1.35;">একসেপ্ট করলেই যুক্ত</div>
                                    <div class="text-sub" style="font-size: 0.78rem; line-height: 1.45;">উভয় পক্ষের সম্মতিতে নিরাপদ সার্কেল</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="family-step-card d-flex align-items-start gap-3">
                                <span class="step-num-pill">৩</span>
                                <div>
                                    <div class="fw-bold text-main mb-1" style="font-size: 0.88rem; line-height: 1.35;">লাইভ সাইরেন অ্যালার্ট</div>
                                    <div class="text-sub" style="font-size: 0.78rem; line-height: 1.45;">১-ট্যাপে উচ্চ শব্দে সাইরেন ও জিপিএস</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 d-flex">
                    <div class="family-step-card w-100 d-flex flex-column justify-content-between p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode('https://play.google.com/store/apps/details?id=proyojon.solveitbd.com') }}" alt="QR Code" class="img-fluid rounded-3 border bg-white p-1 flex-shrink-0" style="width: 76px; height: 76px;">
                            <div>
                                <h6 class="fw-bold text-main mb-1" style="font-size: 0.95rem;">প্রোয়োজন অ্যান্ড্রয়েড অ্যাপ</h6>
                                <p class="text-sub mb-0" style="font-size: 0.78rem; line-height: 1.45;">লাইভ অ্যালার্ম ও তাৎক্ষণিক জিপিএস ট্র্যাকিংয়ের জন্য আবশ্যক।</p>
                            </div>
                        </div>
                        <a href="https://play.google.com/store/apps/details?id=proyojon.solveitbd.com" target="_blank" rel="noopener noreferrer" class="btn btn-dark rounded-pill py-2 px-3 fw-bold w-100 d-inline-flex align-items-center justify-content-center gap-2" style="font-size: 0.84rem; background: #0f172a; border-color: #0f172a;">
                            <i class="fa-brands fa-google-play text-warning"></i>
                            <span>Google Play স্টোর</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="nearby-section-container mb-4">
        <div>
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <h4 class="fw-bold text-main mb-0 lang" data-en="Nearest Emergency Units" data-bn="নিকটস্থ জরুরী সেবাসমূহ">নিকটস্থ জরুরী সেবাসমূহ</h4>
                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2.5 py-1 small fw-bold lang" data-en="Live Distance" data-bn="লাইভ দূরত্ব" style="font-size: 0.75rem;">লাইভ দূরত্ব</span>
                    </div>
                    <p class="text-sub small fw-medium mb-0 lang" data-en="Top 5 verified emergency units nearest to your location:" data-bn="আপনার বর্তমান অবস্থানের সবচেয়ে কাছের ৫টি যাচাইকৃত জরুরী ইউনিট:">আপনার বর্তমান অবস্থানের সবচেয়ে কাছের ৫টি যাচাইকৃত জরুরী ইউনিট:</p>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="desktop-location-badge">
                        <i class="fa-solid fa-location-dot text-danger me-1"></i> <span class="current-location-text">{{ $defaultLocationName }}</span>
                    </span>
                    <button type="button" onclick="detectUserLocation()" class="desktop-gps-btn" title="জিপিএস দিয়ে স্বয়ংক্রিয়ভাবে নিকটস্থ সেবা খুঁজুন" data-en-title="Auto-detect nearest units via GPS" data-bn-title="জিপিএস দিয়ে স্বয়ংক্রিয়ভাবে নিকটস্থ সেবা খুঁজুন">
                        <i class="fa-solid fa-location-arrow text-danger me-1"></i> <span class="lang" data-en="GPS" data-bn="জিপিএস">জিপিএস</span>
                    </button>
                </div>
            </div>

            <div class="desktop-search-console p-2 px-3 rounded-pill mb-3">
                <form id="desktopEmergencySearchForm" onsubmit="handleDesktopSearch(event)" class="d-flex align-items-center gap-2 w-100">
                    <div class="d-flex align-items-center gap-1 flex-shrink-0" style="min-width: 175px;">
                        <i class="fa-solid fa-layer-group text-danger ms-2" style="font-size: 0.9rem;"></i>
                        <select id="desktopServiceType" class="form-select border-0 bg-transparent py-2 fw-semibold text-main shadow-none" style="font-size: 0.9rem;">
                            <option value="ambulance" data-en="Ambulance Services" data-bn="অ্যাম্বুলেন্স">অ্যাম্বুলেন্স (Ambulance)</option>
                            <option value="fire_service" data-en="Fire Stations" data-bn="ফায়ার সার্ভিস">ফায়ার সার্ভিস (Fire)</option>
                            <option value="hospital" data-en="Hospitals & ICU" data-bn="হাসপাতাল">হাসপাতাল (Hospitals)</option>
                            <option value="pharmacy" data-en="24/7 Pharmacies" data-bn="ফার্মেসি (২৪/৭)">ফার্মেসি (24/7)</option>
                            <option value="police" data-en="Police Stations" data-bn="থানা ও ফাঁড়ি">থানা ও ফাঁড়ি (Police)</option>
                            <option value="blood" data-en="Blood Banks" data-bn="ব্লাড ব্যাংক">ব্লাড ব্যাংক (Blood)</option>
                        </select>
                    </div>

                    <div class="vr my-2 opacity-25"></div>

                    <div class="d-flex align-items-center gap-1 flex-shrink-0" style="min-width: 165px;">
                        <i class="fa-solid fa-map-pin text-primary ms-1" style="font-size: 0.9rem;"></i>
                        <select id="desktopDistrict" class="form-select border-0 bg-transparent py-2 fw-semibold text-main shadow-none" style="font-size: 0.9rem;">
                            <option value="" data-en="All Divisions" data-bn="সারাদেশ (সব বিভাগ)">সারাদেশ (সব বিভাগ)</option>
                            @php
                                $divisions = [
                                    'Dhaka' => 'ঢাকা',
                                    'Chattogram' => 'চট্টগ্রাম',
                                    'Rajshahi' => 'রাজশাহী',
                                    'Khulna' => 'খুলনা',
                                    'Barishal' => 'বরিশাল',
                                    'Sylhet' => 'সিলেট',
                                    'Rangpur' => 'রংপুর',
                                    'Mymensingh' => 'ময়মনসিংহ',
                                ];
                            @endphp
                            @foreach($divisions as $divEn => $divBn)
                                <option value="{{ $divEn }}" data-en="{{ $divEn }}" data-bn="{{ $divBn }}">{{ $divBn }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="vr my-2 opacity-25"></div>

                    <div class="d-flex align-items-center gap-2 flex-grow-1">
                        <i class="fa-solid fa-magnifying-glass text-sub ms-1" style="font-size: 0.9rem;"></i>
                        <input type="text" id="desktopQuery" class="form-control border-0 bg-transparent py-2 fw-semibold text-main shadow-none" 
                            data-en-placeholder="Search by area, station or service (e.g. Mirpur, ICU)..." 
                            data-bn-placeholder="এলাকা বা নাম লিখুন (যেমন: Mirpur, Dhanmondi, ICU...)" 
                            placeholder="এলাকা বা নাম লিখুন (যেমন: Mirpur, Dhanmondi, ICU...)" style="font-size: 0.9rem;">
                    </div>

                    <button type="submit" class="btn btn-danger rounded-pill px-4 py-2 fw-semibold d-flex align-items-center gap-2 flex-shrink-0" style="font-size: 0.9rem;">
                        <span class="lang" data-en="Search" data-bn="খুঁজুন">খুঁজুন</span>
                        <i class="fa-solid fa-arrow-right" style="font-size: 0.8rem;"></i>
                    </button>
                </form>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span class="text-sub small fw-semibold me-1 lang" data-en="Area:" data-bn="এলাকা:">এলাকা:</span>
                <span class="nearby-loc-chip active" data-loc="mirpur" onclick="selectAreaLocation('mirpur', 23.8069, 90.3685, this)"><span class="lang" data-en="Mirpur" data-bn="মিরপুর">মিরপুর</span></span>
                <span class="nearby-loc-chip" data-loc="dhanmondi" onclick="selectAreaLocation('dhanmondi', 23.7461, 90.3742, this)"><span class="lang" data-en="Dhanmondi" data-bn="ধানমন্ডি">ধানমন্ডি</span></span>
                <span class="nearby-loc-chip" data-loc="gulshan" onclick="selectAreaLocation('gulshan', 23.7892, 90.4135, this)"><span class="lang" data-en="Gulshan" data-bn="গুলশান">গুলশান</span></span>
                <span class="nearby-loc-chip" data-loc="uttara" onclick="selectAreaLocation('uttara', 23.8732, 90.3957, this)"><span class="lang" data-en="Uttara" data-bn="উত্তরা">উত্তরা</span></span>
                <span class="nearby-loc-chip" data-loc="motijheel" onclick="selectAreaLocation('motijheel', 23.7330, 90.4172, this)"><span class="lang" data-en="Motijheel" data-bn="মতিঝিল">মতিঝিল</span></span>
                <span class="nearby-loc-chip" data-loc="mohammadpur" onclick="selectAreaLocation('mohammadpur', 23.7600, 90.3550, this)"><span class="lang" data-en="Mohammadpur" data-bn="মোহাম্মদপুর">মোহাম্মদপুর</span></span>
            </div>

            <div class="row row-cols-1 row-cols-md-3 g-3" id="desktopNearbyCardsContainer">
                @foreach(['ambulance', 'fire_service', 'hospital', 'pharmacy', 'police'] as $stype)
                    @php
                        $sItem = $defaultNearest[$stype] ?? null;
                        $cfg = $serviceIconMap[$stype];
                    @endphp
                    <div class="col">
                        <div class="nearby-card h-100 d-flex flex-column" id="desktop-card-{{ $stype }}">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="nearby-service-icon bg-{{ $cfg['color'] }} bg-opacity-10 text-{{ $cfg['color'] }}">
                                        <i class="fa-solid {{ $cfg['icon'] }}"></i>
                                    </div>
                                    <span class="nearby-dist-chip dist-chip-val" id="desktop-dist-{{ $stype }}">
                                        <i class="fa-solid fa-route"></i> {{ $sItem->distance_km ?? '0.5' }} কিমি
                                    </span>
                                </div>

                                <div class="text-sub fw-semibold small mb-1 lang" data-en="{{ $cfg['en'] }}" data-bn="{{ $cfg['name'] }}" style="font-size: 0.75rem; letter-spacing: 0.2px;">{{ $cfg['name'] }}</div>

                                <h6 class="fw-bold text-main mb-1 service-name-val text-truncate-2" id="desktop-name-{{ $stype }}" 
                                    data-name-bn="{{ $sItem->name_bn ?? $cfg['name'] }}" 
                                    data-name-en="{{ $sItem->name_en ?? $cfg['en'] }}" 
                                    title="{{ $sItem->name_bn ?? $sItem->name_en ?? $cfg['name'] }}" style="font-size: 0.96rem; line-height: 1.35;">
                                    {{ $sItem->name_bn ?? $sItem->name_en ?? $cfg['name'] }}
                                </h6>

                                <p class="text-sub small mb-3 service-addr-val text-truncate" id="desktop-addr-{{ $stype }}" style="font-size: 0.8rem;" title="{{ $sItem->address ?? 'Dhaka, Bangladesh' }}">
                                    <i class="fa-solid fa-map-marker-alt text-danger me-1"></i> {{ $sItem->address ?? 'Dhaka, Bangladesh' }}
                                </p>
                            </div>

                            <div class="pt-3 border-top d-flex gap-2 align-items-center mt-auto">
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
                <div class="col">
                    <div class="desktop-all-services-card h-100 d-flex flex-column">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="nearby-service-icon bg-primary bg-opacity-10 text-primary">
                                    <i class="fa-solid fa-map-location-dot"></i>
                                </div>
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.72rem;">লাইভ ম্যাপ</span>
                            </div>
                            <h6 class="fw-bold text-main mb-1" style="font-size: 0.96rem; line-height: 1.35;">সকল জরুরি সেবা ও ম্যাপ</h6>
                            <p class="text-sub small mb-3" style="font-size: 0.8rem; line-height: 1.45;">আপনার জেলার সকল হাসপাতাল, থানা, অ্যাম্বুলেন্স ও ব্লাড ব্যাংক একসাথে ম্যাপে দেখুন।</p>
                        </div>
                        <div class="pt-3 border-top d-flex gap-2 align-items-center mt-auto">
                            <a href="{{ route('map') }}" class="btn btn-primary rounded-pill w-100 py-2 fw-semibold d-flex align-items-center justify-content-center gap-2" style="font-size: 0.85rem;">
                                <i class="fa-solid fa-location-crosshairs"></i>
                                <span class="lang" data-en="Open Live Map" data-bn="লাইভ ম্যাপ দেখুন">লাইভ ম্যাপ দেখুন</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <div class="eyebrow-badge d-inline-flex align-items-center gap-1 mb-2" style="background: rgba(59, 130, 246, 0.08); border: 1px solid rgba(59, 130, 246, 0.2); color: #2563eb;">
                    <i class="fa-solid fa-heart-pulse text-primary"></i>
                    <span class="fw-bold">জরুরী প্রাথমিক চিকিৎসা</span>
                </div>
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

    <section class="mb-5">
        <div class="desktop-traffic-panel">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <div class="eyebrow-badge traffic-status-badge d-inline-flex align-items-center gap-1 mb-2">
                        <i class="fa-solid fa-traffic-light"></i>
                        <span class="lang" data-en="Live Road Conditions" data-bn="লাইভ ট্রাফিক ও সড়ক অবস্থা">লাইভ ট্রাফিক ও সড়ক অবস্থা</span>
                    </div>
                    <h4 class="fw-bold mb-1 text-main lang" data-en="Community Traffic Updates" data-bn="কমিউনিটি ট্রাফিক আপডেট">কমিউনিটি ট্রাফিক আপডেট</h4>
                    <p class="text-sub small fw-medium mt-1 mb-0 lang" data-en="Live congestion, blockades, and route alerts reported by citizens" data-bn="নাগরিকদের সরাসরি শেয়ার করা জ্যাম, সড়ক বিঘ্নতা ও বিকল্প রুটের রিয়েল-টাইম তথ্য">নাগরিকদের সরাসরি শেয়ার করা জ্যাম, সড়ক বিঘ্নতা ও বিকল্প রুটের রিয়েল-টাইম তথ্য</p>
                </div>
                <div class="d-flex gap-3 align-items-center">
                    <a href="{{ route('traffic.create') }}" class="btn desktop-traffic-alert-btn btn-sm rounded-pill px-3 py-2 fw-bold d-none d-lg-inline-flex align-items-center gap-2">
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
                    <div class="col-lg-8">
                        <div class="desktop-traffic-clear-box p-4 h-100 d-flex align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success flex-shrink-0" style="width: 46px; height: 46px; font-size: 1.25rem;">
                                    <i class="fa-solid fa-circle-check"></i>
                                </span>
                                <div>
                                    <h6 class="fw-bold text-main mb-1 lang" data-en="All Major Routes Clear" data-bn="সব সড়ক স্বাভাবিক রয়েছে">সব সড়ক স্বাভাবিক রয়েছে</h6>
                                    <p class="text-sub small mb-0 lang" data-en="No traffic blockages, waterlogging, or major accidents reported right now." data-bn="বর্তমানে কোনো সড়ক অবরোধ, দুর্ঘটনা বা তীব্র ট্রাফিকের তথ্য নেই।">বর্তমানে কোনো সড়ক অবরোধ, দুর্ঘটনা বা তীব্র ট্রাফিকের তথ্য নেই।</p>
                                </div>
                            </div>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-2 fw-bold small flex-shrink-0 lang" data-en="Routes Normal" data-bn="পথঘাট স্বাভাবিক">পথঘাট স্বাভাবিক</span>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="desktop-traffic-cta-box p-4 h-100 d-flex align-items-center justify-content-between gap-3">
                            <div>
                                <div class="fw-bold text-main mb-1" style="font-size: 0.9rem;">রাস্তায় জ্যাম বা সমস্যা দেখছেন?</div>
                                <div class="text-sub" style="font-size: 0.78rem;">অন্যদের জানাতে তাৎক্ষণিক রিপোর্ট করুন</div>
                            </div>
                            <a href="{{ route('traffic.create') }}" class="btn btn-warning rounded-pill px-3 py-2 fw-bold text-dark flex-shrink-0" style="font-size: 0.8rem;">
                                <i class="fa-solid fa-bullhorn me-1"></i> রিপোর্ট
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <div class="eyebrow-badge d-inline-flex align-items-center gap-1 mb-2" style="background: rgba(239, 68, 68, 0.08); border: 1px solid rgba(239, 68, 68, 0.2); color: #dc2626;">
                    <i class="fa-solid fa-bullhorn text-danger"></i>
                    <span class="fw-bold text-danger lang" data-en="Citizen Emergency Search" data-bn="জরুরি সন্ধান নেটওয়ার্ক">জরুরি সন্ধান নেটওয়ার্ক</span>
                </div>
                <h4 class="fw-bold mb-1 text-main lang" data-en="Missing Persons & Vehicle Trace" data-bn="নিখোঁজ ব্যক্তি ও বস্তু সন্ধান">নিখোঁজ ব্যক্তি ও বস্তু সন্ধান</h4>
                <p class="text-sub small fw-medium mt-1 mb-0 lang" data-en="Crowdsourced trace for missing persons, elderly patients, stolen vehicles, and pets" data-bn="নিখোঁজ মানুষ, ডিমেনশিয়া রোগী, চুরি হওয়া গাড়ি ও পোষা প্রাণী উদ্ধারে সাহায্য করুন">নিখোঁজ মানুষ, ডিমেনশিয়া রোগী, চুরি হওয়া গাড়ি ও পোষা প্রাণী উদ্ধারে সাহায্য করুন</p>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <a href="{{ route('missing.create') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-2 fw-bold d-none d-lg-inline-flex align-items-center gap-1">
                    <i class="fa-solid fa-plus-circle"></i> <span class="lang" data-en="Post Missing Report" data-bn="সন্ধান রিপোর্ট দিন">সন্ধান রিপোর্ট দিন</span>
                </a>
                <a href="{{ route('missing.index') }}" class="desktop-subtle-link lang" data-en="View All Cases →" data-bn="সকল সন্ধান কেস →">সকল সন্ধান কেস →</a>
            </div>
        </div>

        <div class="row g-3 g-xl-4">
            @forelse($missingAlerts as $mAlert)
                @php
                    $isPerson = $mAlert->category === 'person';
                    $catEn = $isPerson ? 'Missing Person' : ucfirst($mAlert->category);
                    $catBn = match($mAlert->category) {
                        'person' => 'নিখোঁজ ব্যক্তি',
                        'vehicle' => 'যানবাহন',
                        'pet' => 'পোষা প্রাণী',
                        'valuable' => 'মূল্যবান বস্তু',
                        default => $mAlert->category
                    };
                    $iconClass = match($mAlert->category) {
                        'person' => 'fa-user',
                        'vehicle' => 'fa-motorcycle',
                        'pet' => 'fa-paw',
                        'valuable' => 'fa-gem',
                        default => 'fa-circle-question'
                    };
                @endphp
                <div class="col-lg-4 col-md-6">
                    <div class="desktop-request-clean-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                @if($isPerson)
                                    <span class="badge bg-danger text-white rounded-pill px-3 py-1.5 small fw-bold shadow-sm">
                                        <i class="fa-solid fa-triangle-exclamation me-1"></i>
                                        <span class="lang" data-en="Missing Person" data-bn="নিখোঁজ ব্যক্তি (জরুরি)">নিখোঁজ ব্যক্তি (জরুরি)</span>
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-main border rounded-pill px-3 py-1.5 small fw-bold">
                                        <i class="fa-solid {{ $iconClass }} me-1"></i>
                                        <span class="lang" data-en="{{ $catEn }}" data-bn="{{ $catBn }}">{{ $catBn }}</span>
                                    </span>
                                @endif
                                @if($mAlert->reward)
                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1 small fw-bold">
                                        <i class="fa-solid fa-award me-1"></i> {{ $mAlert->reward }}
                                    </span>
                                @endif
                            </div>

                            <div class="mb-3">
                                    @if($mAlert->photo_path)
                                    <div class="d-flex gap-3 align-items-start">
                                        <img src="{{ asset($mAlert->photo_path) }}" class="rounded-3 object-fit-cover shadow-sm flex-shrink-0" style="width: 52px; height: 52px;" alt="{{ $mAlert->title }}">
                                        <div class="min-w-0 flex-grow-1">
                                            <h6 class="fw-bold text-main mb-1 text-truncate-2" style="font-size: 0.95rem; line-height: 1.35;">
                                                <a href="{{ route('missing.show', $mAlert->id) }}" class="text-decoration-none text-reset">
                                                    {{ $mAlert->title }}
                                                </a>
                                            </h6>
                                            <small class="text-sub text-truncate d-block">
                                                <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $mAlert->last_seen_location }}
                                            </small>
                                        </div>
                                    </div>
                                @else
                                    <div>
                                        <div class="d-flex align-items-start gap-2 mb-1">
                                            <span class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 mt-0.5" style="width: 32px; height: 32px; background: rgba(239, 68, 68, 0.1); color: #dc2626; font-size: 0.85rem;">
                                                <i class="fa-solid {{ $iconClass }}"></i>
                                            </span>
                                            <h6 class="fw-bold text-main mb-0 text-truncate-2 flex-grow-1" style="font-size: 0.95rem; line-height: 1.35;">
                                                <a href="{{ route('missing.show', $mAlert->id) }}" class="text-decoration-none text-reset">
                                                    {{ $mAlert->title }}
                                                </a>
                                            </h6>
                                        </div>
                                        <small class="text-sub text-truncate d-block">
                                            <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $mAlert->last_seen_location }}
                                        </small>
                                    </div>
                                @endif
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

    <section class="mb-5">
        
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

        @php
            $showTopDonors = ($counts['donors'] >= 5 && $recentDonors->count() >= 5);
        @endphp

        @if($showTopDonors)
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                        <div>
                            <h5 class="fw-bold mb-1 text-main lang" data-en="Urgent Blood Needs" data-bn="জরুরী রক্তের আবেদন">জরুরী রক্তের আবেদন</h5>
                            <p class="text-sub small fw-medium mt-1 mb-0 lang" data-en="Patients critically requiring blood right now" data-bn="বর্তমানে যাদের তাৎক্ষণিক রক্ত প্রয়োজন">বর্তমানে যাদের তাৎক্ষণিক রক্ত প্রয়োজন</p>
                        </div>
                        <a href="{{ url('/blood/requests') }}" class="desktop-subtle-link lang" data-en="View All Requests →" data-bn="সকল আবেদন →">সকল আবেদন →</a>
                    </div>

                    <div class="row g-3 g-xl-4">
                        @forelse($bloodRequests as $req)
                            <div class="col-md-6">
                                <div class="desktop-request-clean-card p-4 h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="desktop-blood-badge">{{ $req->blood_group }}</span>
                                            <div class="d-flex flex-wrap align-items-center justify-content-end gap-1.5">
                                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-3 py-1 small fw-bold">
                                                    {{ $req->bags_needed }} <span class="lang" data-en="Bags" data-bn="ব্যাগ প্রয়োজন">ব্যাগ প্রয়োজন</span>
                                                </span>
                                                @if($req->urgency)
                                                    <span class="badge urgency-pill-badge rounded-pill px-2.5 py-0.5 fw-semibold" style="font-size: 0.72rem;">
                                                        {{ $req->urgency }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <h6 class="fw-bold text-main mb-1 text-truncate-2" style="font-size: 0.98rem; line-height: 1.38;">{{ $req->hospital_name }}</h6>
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
                </div>

                <div class="col-lg-4">
                    <div class="desktop-sidebar-card p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-main mb-0 lang" data-en="Top Donors" data-bn="শীর্ষ রক্তদাতারা">শীর্ষ রক্তদাতারা</h6>
                            <a href="{{ url('/blood/donors') }}" class="desktop-subtle-link small lang" data-en="View All" data-bn="সকল ডোনার">View All</a>
                        </div>

                        <div class="d-flex flex-column gap-3">
                            @foreach($recentDonors as $donor)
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
                            @endforeach
                        </div>
                    </div>

                    <div class="desktop-sidebar-card p-4 mb-4">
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

                    <div class="desktop-sidebar-card p-4 text-center">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger mb-3" style="width: 48px; height: 48px; font-size: 1.25rem;">
                            <i class="fa-solid fa-hand-holding-heart"></i>
                        </div>
                        <h6 class="fw-bold text-main mb-1 lang" data-en="Become a Lifesaver" data-bn="জীবন বাঁচাতে এগিয়ে আসুন">জীবন বাঁচাতে এগিয়ে আসুন</h6>
                        <p class="text-sub small mb-3" style="font-size: 0.8rem; line-height: 1.5;">জরুরি মুহূর্তে আপনার এক ব্যাগ রক্ত বাঁচাতে পারে একটি মূল্যবান প্রাণ।</p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('blood.request.create') }}" class="btn btn-danger rounded-pill py-2 fw-semibold" style="font-size: 0.84rem;">
                                <i class="fa-solid fa-droplet me-1"></i> <span class="lang" data-en="Post Blood Request" data-bn="রক্তের আবেদন পোস্ট করুন">রক্তের আবেদন পোস্ট করুন</span>
                            </a>
                            <a href="{{ url('/blood/donors') }}" class="btn btn-outline-secondary rounded-pill py-2 fw-semibold" style="font-size: 0.84rem;">
                                <span class="lang" data-en="Browse All Donors" data-bn="সকল রক্তদাতা দেখুন">সকল রক্তদাতা দেখুন</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-4">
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
            </div>
        @else
            <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                <div>
                    <h5 class="fw-bold mb-1 text-main lang" data-en="Urgent Blood Needs" data-bn="জরুরী রক্তের আবেদন">জরুরী রক্তের আবেদন</h5>
                    <p class="text-sub small fw-medium mt-1 mb-0 lang" data-en="Patients critically requiring blood right now" data-bn="বর্তমানে যাদের তাৎক্ষণিক রক্ত প্রয়োজন">বর্তমানে যাদের তাৎক্ষণিক রক্ত প্রয়োজন</p>
                </div>
                <a href="{{ url('/blood/requests') }}" class="desktop-subtle-link lang" data-en="View All Requests →" data-bn="সকল আবেদন →">সকল আবেদন →</a>
            </div>

            <div class="row g-3 g-xl-4 mb-4">
                @forelse($bloodRequests as $req)
                    <div class="col-lg-4 col-md-6">
                        <div class="desktop-request-clean-card p-4 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="desktop-blood-badge">{{ $req->blood_group }}</span>
                                    <div class="d-flex flex-wrap align-items-center justify-content-end gap-1.5">
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-3 py-1 small fw-bold">
                                            {{ $req->bags_needed }} <span class="lang" data-en="Bags" data-bn="ব্যাগ প্রয়োজন">ব্যাগ প্রয়োজন</span>
                                        </span>
                                        @if($req->urgency)
                                            <span class="badge bg-warning bg-opacity-15 text-dark rounded-pill px-2.5 py-0.5 fw-semibold" style="font-size: 0.72rem;">
                                                {{ $req->urgency }}
                                            </span>
                                        @endif
                                    </div>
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

            <div class="row g-4 align-items-stretch">
                <div class="col-lg-6 d-flex">
                    <div class="desktop-campaign-clean p-4 p-xl-5 w-100 rounded-4 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-danger rounded-pill px-3 py-1 small fw-bold mb-2 align-self-start lang" data-en="Upcoming Campaign" data-bn="আসন্ন ক্যাম্পেইন">আসন্ন ক্যাম্পেইন</span>
                            <h5 class="fw-bold text-white mb-2 lang" data-en="Mega Blood Donation Camp 2026" data-bn="মেগা ব্লাড ডোনেশন ক্যাম্প ২০২৬">মেগা ব্লাড ডোনেশন ক্যাম্প ২০২৬</h5>
                            <p class="small text-white-50 mb-4"><i class="fa-solid fa-location-dot me-1 text-danger"></i> <span class="lang" data-en="TSC Auditorium, University of Dhaka • 10-12 August" data-bn="টিএসসি অডিটোরিয়াম, ঢাকা বিশ্ববিদ্যালয় • ১০-১২ আগস্ট">টিএসসি অডিটোরিয়াম, ঢাকা বিশ্ববিদ্যালয় • ১০-১২ আগস্ট</span></p>
                        </div>
                        <a href="{{ url('/blood') }}" class="btn btn-light rounded-pill px-4 py-2.5 fw-semibold text-dark text-decoration-none align-self-start lang" data-en="Join Campaign" data-bn="অংশগ্রহণ করুন">
                            অংশগ্রহণ করুন
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 d-flex">
                    <div class="desktop-sidebar-card p-4 p-xl-5 w-100 rounded-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-3 text-primary">
                                <i class="fa-solid fa-shield-halved"></i>
                                <h6 class="fw-bold mb-0 lang" data-en="Emergency Safety Protocol" data-bn="জরুরী নিরাপত্তা প্রোটোকল">জরুরী নিরাপত্তা প্রোটোকল</h6>
                            </div>
                            <ul class="small text-sub mb-0 ps-3 d-flex flex-column gap-2" style="font-size: 0.85rem; line-height: 1.6;">
                                <li class="lang" data-en="Stay calm and clearly state your exact location and landmark." data-bn="শান্ত থাকুন এবং আপনার সঠিক লোকেশন ও ল্যান্ডমার্ক জানান।">শান্ত থাকুন এবং আপনার সঠিক লোকেশন ও ল্যান্ডমার্ক জানান।</li>
                                <li class="lang" data-en="For severe fire or road accident, dial 999 immediately." data-bn="মারাত্মক অগ্নিকাণ্ড বা দুর্ঘটনায় অবিলম্বে ৯৯৯ কল দিন।">মারাত্মক অগ্নিকাণ্ড বা দুর্ঘটনায় অবিলম্বে ৯৯৯ কল দিন।</li>
                                <li class="lang" data-en="Always verify the patient's hospital and cabin before donating blood." data-bn="রক্তদানের পূর্বে রোগীর হসপিটাল ও কেবিন নিশ্চিত করুন।">রক্তদানের পূর্বে রোগীর হসপিটাল ও কেবিন নিশ্চিত করুন।</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </section>

</div>

<div class="modal fade bottom-sheet-mobile" id="locationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 p-3 pt-2" style="background: var(--nav-bg); color: var(--text-main); border-top-left-radius: 28px !important; border-top-right-radius: 28px !important; height: 80vh !important; max-height: 80vh !important;">
            <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                <div class="d-flex align-items-center gap-2.5">
                    <span class="rounded-circle p-0 d-inline-flex align-items-center justify-content-center shadow-2xs" style="width: 36px; height: 36px; background: linear-gradient(135deg, #fee2e2 0%, #fecdd3 100%); color: #dc2626;">
                        <i class="fa-solid fa-location-dot" style="font-size: 0.95rem;"></i>
                    </span>
                    <div>
                        <h6 class="fw-bold mb-0 lang" data-en="Select Your Location" data-bn="আপনার এলাকা নির্বাচন করুন" style="font-size: 1.02rem; letter-spacing: -0.2px;">আপনার এলাকা নির্বাচন করুন</h6>
                        <div class="text-sub mt-0.5" style="font-size: 0.7rem;">বাংলাদেশের যেকোনো জেলা বা এলাকা বেছে নিন</div>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.75rem; padding: 6px;"></button>
            </div>

            <div class="gps-hero-card mb-2.5 p-3 rounded-4 d-flex align-items-center justify-content-between touch-press cursor-pointer" onclick="bootstrap.Modal.getInstance(document.getElementById('locationModal')).hide(); setTimeout(detectUserLocation, 300);">
                <div class="d-flex align-items-center gap-2.5">
                    <div class="gps-icon-wrapper rounded-3 d-flex align-items-center justify-content-center text-white flex-shrink-0">
                        <i class="fa-solid fa-location-crosshairs fs-5"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-main" style="font-size: 0.88rem; line-height: 1.25;">
                            <span class="lang" data-en="Live GPS Auto-Detect" data-bn="লাইভ জিপিএস অটো-ডিটেক্ট">লাইভ জিপিএস অটো-ডিটেক্ট</span>
                        </div>
                        <div class="text-sub mt-0.5" style="font-size: 0.7rem;">
                            <span class="lang" data-en="Accurate distance to nearest services" data-bn="নিকটস্থ জরুরি সেবার সঠিক দূরত্ব মাপুন">নিকটস্থ জরুরি সেবার সঠিক দূরত্ব মাপুন</span>
                        </div>
                    </div>
                </div>
                <span class="badge rounded-pill bg-danger text-white px-2.5 py-1.5 fw-semibold d-inline-flex align-items-center gap-1 shadow-2xs flex-shrink-0" style="font-size: 0.72rem;">
                    <i class="fa-solid fa-bolt" style="font-size: 0.65rem;"></i>
                    <span class="lang" data-en="Locate" data-bn="সনাক্ত">সনাক্ত</span>
                </span>
            </div>

            <div class="position-relative mb-2">
                <i class="fa-solid fa-magnifying-glass position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 0.8rem; pointer-events: none;"></i>
                <input type="text" id="areaModalSearch" class="form-control rounded-pill ps-5 pe-3 py-2 border shadow-none" placeholder="জেলা বা এলাকা খুঁজুন (যেমন: বগুড়া, কুমিল্লা, মিরপুর)..." style="font-size: 0.82rem;" oninput="filterAreaCards(this.value)">
            </div>

            <div class="d-flex gap-1.5 overflow-x-auto pb-1.5 mb-2" style="scrollbar-width: none;">
                <button type="button" class="btn btn-sm btn-danger rounded-pill px-2.5 py-0.5 fw-semibold div-filter-btn active" data-div="all" onclick="filterByDivision('all', this)" style="font-size: 0.72rem; white-space: nowrap;">সব এলাকা</button>
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-2.5 py-0.5 fw-semibold div-filter-btn" data-div="Dhaka" onclick="filterByDivision('Dhaka', this)" style="font-size: 0.72rem; white-space: nowrap;">ঢাকা</button>
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-2.5 py-0.5 fw-semibold div-filter-btn" data-div="Chattogram" onclick="filterByDivision('Chattogram', this)" style="font-size: 0.72rem; white-space: nowrap;">চট্টগ্রাম</button>
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-2.5 py-0.5 fw-semibold div-filter-btn" data-div="Rajshahi" onclick="filterByDivision('Rajshahi', this)" style="font-size: 0.72rem; white-space: nowrap;">রাজশাহী</button>
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-2.5 py-0.5 fw-semibold div-filter-btn" data-div="Khulna" onclick="filterByDivision('Khulna', this)" style="font-size: 0.72rem; white-space: nowrap;">খুলনা</button>
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-2.5 py-0.5 fw-semibold div-filter-btn" data-div="Barishal" onclick="filterByDivision('Barishal', this)" style="font-size: 0.72rem; white-space: nowrap;">বরিশাল</button>
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-2.5 py-0.5 fw-semibold div-filter-btn" data-div="Sylhet" onclick="filterByDivision('Sylhet', this)" style="font-size: 0.72rem; white-space: nowrap;">সিলেট</button>
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-2.5 py-0.5 fw-semibold div-filter-btn" data-div="Rangpur" onclick="filterByDivision('Rangpur', this)" style="font-size: 0.72rem; white-space: nowrap;">রংপুর</button>
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-2.5 py-0.5 fw-semibold div-filter-btn" data-div="Mymensingh" onclick="filterByDivision('Mymensingh', this)" style="font-size: 0.72rem; white-space: nowrap;">ময়মনসিংহ</button>
            </div>

            <div class="row row-cols-2 g-2 mb-2" id="areaCardsGrid" style="max-height: calc(80vh - 270px); overflow-y: auto; scrollbar-width: thin;">
                @php
                    $allDistrictsData = [
                        ['id' => 'mirpur', 'name_bn' => 'মিরপুর', 'name_en' => 'Mirpur', 'sub_bn' => 'ঢাকা উত্তর', 'sub_en' => 'Dhaka North', 'div' => 'Dhaka', 'lat' => 23.8069, 'lng' => 90.3685, 'icon' => 'fa-building', 'bg' => '#eff6ff', 'color' => '#2563eb'],
                        ['id' => 'dhanmondi', 'name_bn' => 'ধানমন্ডি', 'name_en' => 'Dhanmondi', 'sub_bn' => 'ঢাকা দক্ষিণ', 'sub_en' => 'Dhaka South', 'div' => 'Dhaka', 'lat' => 23.7461, 'lng' => 90.3742, 'icon' => 'fa-tree-city', 'bg' => '#f0fdf4', 'color' => '#16a34a'],
                        ['id' => 'gulshan', 'name_bn' => 'গুলশান ও বনানী', 'name_en' => 'Gulshan', 'sub_bn' => 'ঢাকা উত্তর', 'sub_en' => 'Dhaka North', 'div' => 'Dhaka', 'lat' => 23.7892, 'lng' => 90.4135, 'icon' => 'fa-city', 'bg' => '#ecfeff', 'color' => '#0891b2'],
                        ['id' => 'uttara', 'name_bn' => 'উত্তরা', 'name_en' => 'Uttara', 'sub_bn' => 'ঢাকা উত্তর', 'sub_en' => 'Dhaka North', 'div' => 'Dhaka', 'lat' => 23.8732, 'lng' => 90.3957, 'icon' => 'fa-plane-departure', 'bg' => '#f5f3ff', 'color' => '#7c3aed'],
                        ['id' => 'motijheel', 'name_bn' => 'মতিঝিল', 'name_en' => 'Motijheel', 'sub_bn' => 'বাণিজ্যিক এলাকা', 'sub_en' => 'Commercial Area', 'div' => 'Dhaka', 'lat' => 23.7330, 'lng' => 90.4172, 'icon' => 'fa-landmark', 'bg' => '#fffbeb', 'color' => '#d97706'],
                        ['id' => 'mohammadpur', 'name_bn' => 'মোহাম্মদপুর', 'name_en' => 'Mohammadpur', 'sub_bn' => 'ঢাকা উত্তর', 'sub_en' => 'Dhaka North', 'div' => 'Dhaka', 'lat' => 23.7600, 'lng' => 90.3550, 'icon' => 'fa-house-chimney', 'bg' => '#fdf2f8', 'color' => '#db2777'],
                        ['id' => 'badda', 'name_bn' => 'বাড্ডা ও রামপুরা', 'name_en' => 'Badda & Rampura', 'sub_bn' => 'ঢাকা উত্তর', 'sub_en' => 'Dhaka North', 'div' => 'Dhaka', 'lat' => 23.7808, 'lng' => 90.4267, 'icon' => 'fa-road', 'bg' => '#f0f9ff', 'color' => '#0284c7'],
                        ['id' => 'old_dhaka', 'name_bn' => 'পুরান ঢাকা', 'name_en' => 'Old Dhaka', 'sub_bn' => 'ঢাকা দক্ষিণ', 'sub_en' => 'Dhaka South', 'div' => 'Dhaka', 'lat' => 23.7104, 'lng' => 90.4074, 'icon' => 'fa-archway', 'bg' => '#fff7ed', 'color' => '#ea580c'],

                        ['id' => 'dhaka', 'name_bn' => 'ঢাকা জেলা', 'name_en' => 'Dhaka', 'sub_bn' => 'ঢাকা বিভাগ', 'sub_en' => 'Dhaka Division', 'div' => 'Dhaka', 'lat' => 23.8103, 'lng' => 90.4125, 'icon' => 'fa-city', 'bg' => '#eff6ff', 'color' => '#2563eb'],
                        ['id' => 'gazipur', 'name_bn' => 'গাজীপুর', 'name_en' => 'Gazipur', 'sub_bn' => 'ঢাকা বিভাগ', 'sub_en' => 'Dhaka Division', 'div' => 'Dhaka', 'lat' => 24.0023, 'lng' => 90.4264, 'icon' => 'fa-building', 'bg' => '#eff6ff', 'color' => '#2563eb'],
                        ['id' => 'narayanganj', 'name_bn' => 'নারায়ণগঞ্জ', 'name_en' => 'Narayanganj', 'sub_bn' => 'ঢাকা বিভাগ', 'sub_en' => 'Dhaka Division', 'div' => 'Dhaka', 'lat' => 23.6238, 'lng' => 90.5000, 'icon' => 'fa-ship', 'bg' => '#eff6ff', 'color' => '#2563eb'],
                        ['id' => 'tangail', 'name_bn' => 'টাঙ্গাইল', 'name_en' => 'Tangail', 'sub_bn' => 'ঢাকা বিভাগ', 'sub_en' => 'Dhaka Division', 'div' => 'Dhaka', 'lat' => 24.2513, 'lng' => 89.9167, 'icon' => 'fa-tree-city', 'bg' => '#eff6ff', 'color' => '#2563eb'],
                        ['id' => 'narsingdi', 'name_bn' => 'নরসিংদী', 'name_en' => 'Narsingdi', 'sub_bn' => 'ঢাকা বিভাগ', 'sub_en' => 'Dhaka Division', 'div' => 'Dhaka', 'lat' => 23.9197, 'lng' => 90.7203, 'icon' => 'fa-industry', 'bg' => '#eff6ff', 'color' => '#2563eb'],
                        ['id' => 'faridpur', 'name_bn' => 'ফরিদপুর', 'name_en' => 'Faridpur', 'sub_bn' => 'ঢাকা বিভাগ', 'sub_en' => 'Dhaka Division', 'div' => 'Dhaka', 'lat' => 23.6071, 'lng' => 89.8426, 'icon' => 'fa-landmark', 'bg' => '#eff6ff', 'color' => '#2563eb'],
                        ['id' => 'kishoreganj', 'name_bn' => 'কিশোরগঞ্জ', 'name_en' => 'Kishoreganj', 'sub_bn' => 'ঢাকা বিভাগ', 'sub_en' => 'Dhaka Division', 'div' => 'Dhaka', 'lat' => 24.4449, 'lng' => 90.7766, 'icon' => 'fa-water', 'bg' => '#eff6ff', 'color' => '#2563eb'],
                        ['id' => 'manikganj', 'name_bn' => 'মানিকগঞ্জ', 'name_en' => 'Manikganj', 'sub_bn' => 'ঢাকা বিভাগ', 'sub_en' => 'Dhaka Division', 'div' => 'Dhaka', 'lat' => 23.8617, 'lng' => 90.0003, 'icon' => 'fa-road', 'bg' => '#eff6ff', 'color' => '#2563eb'],
                        ['id' => 'munshiganj', 'name_bn' => 'মুন্সীগঞ্জ', 'name_en' => 'Munshiganj', 'sub_bn' => 'ঢাকা বিভাগ', 'sub_en' => 'Dhaka Division', 'div' => 'Dhaka', 'lat' => 23.5422, 'lng' => 90.5305, 'icon' => 'fa-monument', 'bg' => '#eff6ff', 'color' => '#2563eb'],
                        ['id' => 'gopalganj', 'name_bn' => 'গোপালগঞ্জ', 'name_en' => 'Gopalganj', 'sub_bn' => 'ঢাকা বিভাগ', 'sub_en' => 'Dhaka Division', 'div' => 'Dhaka', 'lat' => 23.0051, 'lng' => 89.8266, 'icon' => 'fa-building-columns', 'bg' => '#eff6ff', 'color' => '#2563eb'],
                        ['id' => 'madaripur', 'name_bn' => 'মাদারীপুর', 'name_en' => 'Madaripur', 'sub_bn' => 'ঢাকা বিভাগ', 'sub_en' => 'Dhaka Division', 'div' => 'Dhaka', 'lat' => 23.1641, 'lng' => 90.1897, 'icon' => 'fa-bridge', 'bg' => '#eff6ff', 'color' => '#2563eb'],
                        ['id' => 'rajbari', 'name_bn' => 'রাজবাড়ী', 'name_en' => 'Rajbari', 'sub_bn' => 'ঢাকা বিভাগ', 'sub_en' => 'Dhaka Division', 'div' => 'Dhaka', 'lat' => 23.7574, 'lng' => 89.6445, 'icon' => 'fa-train', 'bg' => '#eff6ff', 'color' => '#2563eb'],
                        ['id' => 'shariatpur', 'name_bn' => 'শরীয়তপুর', 'name_en' => 'Shariatpur', 'sub_bn' => 'ঢাকা বিভাগ', 'sub_en' => 'Dhaka Division', 'div' => 'Dhaka', 'lat' => 23.2423, 'lng' => 90.3540, 'icon' => 'fa-water', 'bg' => '#eff6ff', 'color' => '#2563eb'],

                        ['id' => 'chattogram', 'name_bn' => 'চট্টগ্রাম', 'name_en' => 'Chattogram', 'sub_bn' => 'চট্টগ্রাম বিভাগ', 'sub_en' => 'Chattogram Division', 'div' => 'Chattogram', 'lat' => 22.3569, 'lng' => 91.7832, 'icon' => 'fa-ship', 'bg' => '#f0f9ff', 'color' => '#0284c7'],
                        ['id' => 'coxs_bazar', 'name_bn' => 'কক্সবাজার', 'name_en' => "Cox's Bazar", 'sub_bn' => 'চট্টগ্রাম বিভাগ', 'sub_en' => 'Chattogram Division', 'div' => 'Chattogram', 'lat' => 21.4272, 'lng' => 92.0058, 'icon' => 'fa-umbrella-beach', 'bg' => '#f0f9ff', 'color' => '#0284c7'],
                        ['id' => 'cumilla', 'name_bn' => 'কুমিল্লা', 'name_en' => 'Cumilla', 'sub_bn' => 'চট্টগ্রাম বিভাগ', 'sub_en' => 'Chattogram Division', 'div' => 'Chattogram', 'lat' => 23.4682, 'lng' => 91.1788, 'icon' => 'fa-monument', 'bg' => '#f0f9ff', 'color' => '#0284c7'],
                        ['id' => 'feni', 'name_bn' => 'ফেনী', 'name_en' => 'Feni', 'sub_bn' => 'চট্টগ্রাম বিভাগ', 'sub_en' => 'Chattogram Division', 'div' => 'Chattogram', 'lat' => 23.0159, 'lng' => 91.3976, 'icon' => 'fa-road', 'bg' => '#f0f9ff', 'color' => '#0284c7'],
                        ['id' => 'brahmanbaria', 'name_bn' => 'ব্রাহ্মণবাড়িয়া', 'name_en' => 'Brahmanbaria', 'sub_bn' => 'চট্টগ্রাম বিভাগ', 'sub_en' => 'Chattogram Division', 'div' => 'Chattogram', 'lat' => 23.9571, 'lng' => 91.1119, 'icon' => 'fa-building', 'bg' => '#f0f9ff', 'color' => '#0284c7'],
                        ['id' => 'noakhali', 'name_bn' => 'নোয়াখালী', 'name_en' => 'Noakhali', 'sub_bn' => 'চট্টগ্রাম বিভাগ', 'sub_en' => 'Chattogram Division', 'div' => 'Chattogram', 'lat' => 22.8696, 'lng' => 91.0994, 'icon' => 'fa-water', 'bg' => '#f0f9ff', 'color' => '#0284c7'],
                        ['id' => 'chandpur', 'name_bn' => 'চাঁদপুর', 'name_en' => 'Chandpur', 'sub_bn' => 'চট্টগ্রাম বিভাগ', 'sub_en' => 'Chattogram Division', 'div' => 'Chattogram', 'lat' => 23.2333, 'lng' => 90.6667, 'icon' => 'fa-fish', 'bg' => '#f0f9ff', 'color' => '#0284c7'],
                        ['id' => 'lakshmipur', 'name_bn' => 'লক্ষ্মীপুর', 'name_en' => 'Lakshmipur', 'sub_bn' => 'চট্টগ্রাম বিভাগ', 'sub_en' => 'Chattogram Division', 'div' => 'Chattogram', 'lat' => 22.9425, 'lng' => 90.8412, 'icon' => 'fa-anchor', 'bg' => '#f0f9ff', 'color' => '#0284c7'],
                        ['id' => 'rangamati', 'name_bn' => 'রাঙ্গামাটি', 'name_en' => 'Rangamati', 'sub_bn' => 'চট্টগ্রাম বিভাগ', 'sub_en' => 'Chattogram Division', 'div' => 'Chattogram', 'lat' => 22.7324, 'lng' => 92.2985, 'icon' => 'fa-mountain', 'bg' => '#f0f9ff', 'color' => '#0284c7'],
                        ['id' => 'khagrachhari', 'name_bn' => 'খাগড়াছড়ি', 'name_en' => 'Khagrachhari', 'sub_bn' => 'চট্টগ্রাম বিভাগ', 'sub_en' => 'Chattogram Division', 'div' => 'Chattogram', 'lat' => 23.1193, 'lng' => 91.9847, 'icon' => 'fa-tree', 'bg' => '#f0f9ff', 'color' => '#0284c7'],
                        ['id' => 'bandarban', 'name_bn' => 'বান্দরবান', 'name_en' => 'Bandarban', 'sub_bn' => 'চট্টগ্রাম বিভাগ', 'sub_en' => 'Chattogram Division', 'div' => 'Chattogram', 'lat' => 22.1953, 'lng' => 92.2184, 'icon' => 'fa-mountain-sun', 'bg' => '#f0f9ff', 'color' => '#0284c7'],

                        ['id' => 'rajshahi', 'name_bn' => 'রাজশাহী', 'name_en' => 'Rajshahi', 'sub_bn' => 'রাজশাহী বিভাগ', 'sub_en' => 'Rajshahi Division', 'div' => 'Rajshahi', 'lat' => 24.3745, 'lng' => 88.6042, 'icon' => 'fa-wheat-awn', 'bg' => '#fffbeb', 'color' => '#d97706'],
                        ['id' => 'bogura', 'name_bn' => 'বগুড়া', 'name_en' => 'Bogura', 'sub_bn' => 'রাজশাহী বিভাগ', 'sub_en' => 'Rajshahi Division', 'div' => 'Rajshahi', 'lat' => 24.8465, 'lng' => 89.3777, 'icon' => 'fa-monument', 'bg' => '#fffbeb', 'color' => '#d97706'],
                        ['id' => 'pabna', 'name_bn' => 'পাবনা', 'name_en' => 'Pabna', 'sub_bn' => 'রাজশাহী বিভাগ', 'sub_en' => 'Rajshahi Division', 'div' => 'Rajshahi', 'lat' => 24.0064, 'lng' => 89.2494, 'icon' => 'fa-industry', 'bg' => '#fffbeb', 'color' => '#d97706'],
                        ['id' => 'sirajganj', 'name_bn' => 'সিরাজগঞ্জ', 'name_en' => 'Sirajganj', 'sub_bn' => 'রাজশাহী বিভাগ', 'sub_en' => 'Rajshahi Division', 'div' => 'Rajshahi', 'lat' => 24.4534, 'lng' => 89.7007, 'icon' => 'fa-bridge', 'bg' => '#fffbeb', 'color' => '#d97706'],
                        ['id' => 'naogaon', 'name_bn' => 'নওগাঁ', 'name_en' => 'Naogaon', 'sub_bn' => 'রাজশাহী বিভাগ', 'sub_en' => 'Rajshahi Division', 'div' => 'Rajshahi', 'lat' => 24.7936, 'lng' => 88.9318, 'icon' => 'fa-archway', 'bg' => '#fffbeb', 'color' => '#d97706'],
                        ['id' => 'natore', 'name_bn' => 'নাটোর', 'name_en' => 'Natore', 'sub_bn' => 'রাজশাহী বিভাগ', 'sub_en' => 'Rajshahi Division', 'div' => 'Rajshahi', 'lat' => 24.4206, 'lng' => 88.9324, 'icon' => 'fa-landmark', 'bg' => '#fffbeb', 'color' => '#d97706'],
                        ['id' => 'chapai_nawabganj', 'name_bn' => 'চাঁপাইনবাবগঞ্জ', 'name_en' => 'Chapai Nawabganj', 'sub_bn' => 'রাজশাহী বিভাগ', 'sub_en' => 'Rajshahi Division', 'div' => 'Rajshahi', 'lat' => 24.5965, 'lng' => 88.2776, 'icon' => 'fa-apple-whole', 'bg' => '#fffbeb', 'color' => '#d97706'],
                        ['id' => 'joypurhat', 'name_bn' => 'জয়পুরহাট', 'name_en' => 'Joypurhat', 'sub_bn' => 'রাজশাহী বিভাগ', 'sub_en' => 'Rajshahi Division', 'div' => 'Rajshahi', 'lat' => 25.0968, 'lng' => 89.0227, 'icon' => 'fa-mountain', 'bg' => '#fffbeb', 'color' => '#d97706'],

                        ['id' => 'khulna', 'name_bn' => 'খুলনা', 'name_en' => 'Khulna', 'sub_bn' => 'খুলনা বিভাগ', 'sub_en' => 'Khulna Division', 'div' => 'Khulna', 'lat' => 22.8456, 'lng' => 89.5403, 'icon' => 'fa-tree', 'bg' => '#f0fdf4', 'color' => '#16a34a'],
                        ['id' => 'jashore', 'name_bn' => 'যশোর', 'name_en' => 'Jashore', 'sub_bn' => 'খুলনা বিভাগ', 'sub_en' => 'Khulna Division', 'div' => 'Khulna', 'lat' => 23.1664, 'lng' => 89.2081, 'icon' => 'fa-plane', 'bg' => '#f0fdf4', 'color' => '#16a34a'],
                        ['id' => 'kushtia', 'name_bn' => 'কুষ্টিয়া', 'name_en' => 'Kushtia', 'sub_bn' => 'খুলনা বিভাগ', 'sub_en' => 'Khulna Division', 'div' => 'Khulna', 'lat' => 23.9013, 'lng' => 89.1205, 'icon' => 'fa-feather', 'bg' => '#f0fdf4', 'color' => '#16a34a'],
                        ['id' => 'jhenaidah', 'name_bn' => 'ঝিনাইদহ', 'name_en' => 'Jhenaidah', 'sub_bn' => 'খুলনা বিভাগ', 'sub_en' => 'Khulna Division', 'div' => 'Khulna', 'lat' => 23.5450, 'lng' => 89.1726, 'icon' => 'fa-building', 'bg' => '#f0fdf4', 'color' => '#16a34a'],
                        ['id' => 'satkhira', 'name_bn' => 'সাতক্ষীরা', 'name_en' => 'Satkhira', 'sub_bn' => 'খুলনা বিভাগ', 'sub_en' => 'Khulna Division', 'div' => 'Khulna', 'lat' => 22.7185, 'lng' => 89.0705, 'icon' => 'fa-fish', 'bg' => '#f0fdf4', 'color' => '#16a34a'],
                        ['id' => 'bagerhat', 'name_bn' => 'বাগেরহাট', 'name_en' => 'Bagerhat', 'sub_bn' => 'খুলনা বিভাগ', 'sub_en' => 'Khulna Division', 'div' => 'Khulna', 'lat' => 22.6516, 'lng' => 89.7859, 'icon' => 'fa-mosque', 'bg' => '#f0fdf4', 'color' => '#16a34a'],
                        ['id' => 'chuadanga', 'name_bn' => 'চুয়াডাঙ্গা', 'name_en' => 'Chuadanga', 'sub_bn' => 'খুলনা বিভাগ', 'sub_en' => 'Khulna Division', 'div' => 'Khulna', 'lat' => 23.6402, 'lng' => 88.8418, 'icon' => 'fa-train', 'bg' => '#f0fdf4', 'color' => '#16a34a'],
                        ['id' => 'magura', 'name_bn' => 'মাগুরা', 'name_en' => 'Magura', 'sub_bn' => 'খুলনা বিভাগ', 'sub_en' => 'Khulna Division', 'div' => 'Khulna', 'lat' => 23.4873, 'lng' => 89.4199, 'icon' => 'fa-building', 'bg' => '#f0fdf4', 'color' => '#16a34a'],
                        ['id' => 'meherpur', 'name_bn' => 'মেহেরপুর', 'name_en' => 'Meherpur', 'sub_bn' => 'খুলনা বিভাগ', 'sub_en' => 'Khulna Division', 'div' => 'Khulna', 'lat' => 23.7622, 'lng' => 88.6318, 'icon' => 'fa-landmark', 'bg' => '#f0fdf4', 'color' => '#16a34a'],
                        ['id' => 'narail', 'name_bn' => 'নড়াইল', 'name_en' => 'Narail', 'sub_bn' => 'খুলনা বিভাগ', 'sub_en' => 'Khulna Division', 'div' => 'Khulna', 'lat' => 23.1725, 'lng' => 89.5127, 'icon' => 'fa-water', 'bg' => '#f0fdf4', 'color' => '#16a34a'],

                        ['id' => 'barishal', 'name_bn' => 'বরিশাল', 'name_en' => 'Barishal', 'sub_bn' => 'বরিশাল বিভাগ', 'sub_en' => 'Barishal Division', 'div' => 'Barishal', 'lat' => 22.7010, 'lng' => 90.3535, 'icon' => 'fa-sailboat', 'bg' => '#ecfeff', 'color' => '#0891b2'],
                        ['id' => 'patuakhali', 'name_bn' => 'পটুয়াখালী', 'name_en' => 'Patuakhali', 'sub_bn' => 'বরিশাল বিভাগ', 'sub_en' => 'Barishal Division', 'div' => 'Barishal', 'lat' => 22.3596, 'lng' => 90.3299, 'icon' => 'fa-umbrella-beach', 'bg' => '#ecfeff', 'color' => '#0891b2'],
                        ['id' => 'bhola', 'name_bn' => 'ভোলা', 'name_en' => 'Bhola', 'sub_bn' => 'বরিশাল বিভাগ', 'sub_en' => 'Barishal Division', 'div' => 'Barishal', 'lat' => 22.6859, 'lng' => 90.6482, 'icon' => 'fa-water', 'bg' => '#ecfeff', 'color' => '#0891b2'],
                        ['id' => 'pirojpur', 'name_bn' => 'পিরোজপুর', 'name_en' => 'Pirojpur', 'sub_bn' => 'বরিশাল বিভাগ', 'sub_en' => 'Barishal Division', 'div' => 'Barishal', 'lat' => 22.5841, 'lng' => 89.9720, 'icon' => 'fa-ship', 'bg' => '#ecfeff', 'color' => '#0891b2'],
                        ['id' => 'barguna', 'name_bn' => 'বরগুনা', 'name_en' => 'Barguna', 'sub_bn' => 'বরিশাল বিভাগ', 'sub_en' => 'Barishal Division', 'div' => 'Barishal', 'lat' => 22.0953, 'lng' => 90.1121, 'icon' => 'fa-anchor', 'bg' => '#ecfeff', 'color' => '#0891b2'],
                        ['id' => 'jhalokati', 'name_bn' => 'ঝালকাঠি', 'name_en' => 'Jhalokati', 'sub_bn' => 'বরিশাল বিভাগ', 'sub_en' => 'Barishal Division', 'div' => 'Barishal', 'lat' => 22.6406, 'lng' => 90.1987, 'icon' => 'fa-building', 'bg' => '#ecfeff', 'color' => '#0891b2'],

                        ['id' => 'sylhet', 'name_bn' => 'সিলেট', 'name_en' => 'Sylhet', 'sub_bn' => 'সিলেট বিভাগ', 'sub_en' => 'Sylhet Division', 'div' => 'Sylhet', 'lat' => 24.8949, 'lng' => 91.8687, 'icon' => 'fa-mug-hot', 'bg' => '#f0fdfa', 'color' => '#0d9488'],
                        ['id' => 'moulvibazar', 'name_bn' => 'মৌলভীবাজার', 'name_en' => 'Moulvibazar', 'sub_bn' => 'সিলেট বিভাগ', 'sub_en' => 'Sylhet Division', 'div' => 'Sylhet', 'lat' => 24.4829, 'lng' => 91.7774, 'icon' => 'fa-tree', 'bg' => '#f0fdfa', 'color' => '#0d9488'],
                        ['id' => 'habiganj', 'name_bn' => 'হবিগঞ্জ', 'name_en' => 'Habiganj', 'sub_bn' => 'সিলেট বিভাগ', 'sub_en' => 'Sylhet Division', 'div' => 'Sylhet', 'lat' => 24.3750, 'lng' => 91.4167, 'icon' => 'fa-leaf', 'bg' => '#f0fdfa', 'color' => '#0d9488'],
                        ['id' => 'sunamganj', 'name_bn' => 'সুনামগঞ্জ', 'name_en' => 'Sunamganj', 'sub_bn' => 'সিলেট বিভাগ', 'sub_en' => 'Sylhet Division', 'div' => 'Sylhet', 'lat' => 25.0658, 'lng' => 91.3950, 'icon' => 'fa-water', 'bg' => '#f0fdfa', 'color' => '#0d9488'],

                        ['id' => 'rangpur', 'name_bn' => 'রংপুর', 'name_en' => 'Rangpur', 'sub_bn' => 'রংপুর বিভাগ', 'sub_en' => 'Rangpur Division', 'div' => 'Rangpur', 'lat' => 25.7439, 'lng' => 89.2752, 'icon' => 'fa-sun', 'bg' => '#fff7ed', 'color' => '#ea580c'],
                        ['id' => 'dinajpur', 'name_bn' => 'দিনাজপুর', 'name_en' => 'Dinajpur', 'sub_bn' => 'রংপুর বিভাগ', 'sub_en' => 'Rangpur Division', 'div' => 'Rangpur', 'lat' => 25.6217, 'lng' => 88.6355, 'icon' => 'fa-monument', 'bg' => '#fff7ed', 'color' => '#ea580c'],
                        ['id' => 'gaibandha', 'name_bn' => 'গাইবান্ধা', 'name_en' => 'Gaibandha', 'sub_bn' => 'রংপুর বিভাগ', 'sub_en' => 'Rangpur Division', 'div' => 'Rangpur', 'lat' => 25.3288, 'lng' => 89.5408, 'icon' => 'fa-building', 'bg' => '#fff7ed', 'color' => '#ea580c'],
                        ['id' => 'kurigram', 'name_bn' => 'কুড়িগ্রাম', 'name_en' => 'Kurigram', 'sub_bn' => 'রংপুর বিভাগ', 'sub_en' => 'Rangpur Division', 'div' => 'Rangpur', 'lat' => 25.8054, 'lng' => 89.6362, 'icon' => 'fa-bridge', 'bg' => '#fff7ed', 'color' => '#ea580c'],
                        ['id' => 'nilphamari', 'name_bn' => 'নীলফামারী', 'name_en' => 'Nilphamari', 'sub_bn' => 'রংপুর বিভাগ', 'sub_en' => 'Rangpur Division', 'div' => 'Rangpur', 'lat' => 25.9318, 'lng' => 88.8560, 'icon' => 'fa-tree', 'bg' => '#fff7ed', 'color' => '#ea580c'],
                        ['id' => 'lalmonirhat', 'name_bn' => 'লালমনিরহাট', 'name_en' => 'Lalmonirhat', 'sub_bn' => 'রংপুর বিভাগ', 'sub_en' => 'Rangpur Division', 'div' => 'Rangpur', 'lat' => 25.9923, 'lng' => 89.2847, 'icon' => 'fa-train', 'bg' => '#fff7ed', 'color' => '#ea580c'],
                        ['id' => 'thakurgaon', 'name_bn' => 'ঠাকুরগাঁও', 'name_en' => 'Thakurgaon', 'sub_bn' => 'রংপুর বিভাগ', 'sub_en' => 'Rangpur Division', 'div' => 'Rangpur', 'lat' => 26.0337, 'lng' => 88.4617, 'icon' => 'fa-seedling', 'bg' => '#fff7ed', 'color' => '#ea580c'],
                        ['id' => 'panchagarh', 'name_bn' => 'পঞ্চগড়', 'name_en' => 'Panchagarh', 'sub_bn' => 'রংপুর বিভাগ', 'sub_en' => 'Rangpur Division', 'div' => 'Rangpur', 'lat' => 26.3411, 'lng' => 88.5542, 'icon' => 'fa-mountain', 'bg' => '#fff7ed', 'color' => '#ea580c'],

                        ['id' => 'mymensingh', 'name_bn' => 'ময়মনসিংহ', 'name_en' => 'Mymensingh', 'sub_bn' => 'ময়মনসিংহ বিভাগ', 'sub_en' => 'Mymensingh Division', 'div' => 'Mymensingh', 'lat' => 24.7471, 'lng' => 90.4203, 'icon' => 'fa-mountain-sun', 'bg' => '#fdf2f8', 'color' => '#db2777'],
                        ['id' => 'jamalpur', 'name_bn' => 'জামালপুর', 'name_en' => 'Jamalpur', 'sub_bn' => 'ময়মনসিংহ বিভাগ', 'sub_en' => 'Mymensingh Division', 'div' => 'Mymensingh', 'lat' => 24.9375, 'lng' => 89.9378, 'icon' => 'fa-building', 'bg' => '#fdf2f8', 'color' => '#db2777'],
                        ['id' => 'netrokona', 'name_bn' => 'নেত্রকোণা', 'name_en' => 'Netrokona', 'sub_bn' => 'ময়মনসিংহ বিভাগ', 'sub_en' => 'Mymensingh Division', 'div' => 'Mymensingh', 'lat' => 24.8709, 'lng' => 90.7279, 'icon' => 'fa-water', 'bg' => '#fdf2f8', 'color' => '#db2777'],
                        ['id' => 'sherpur', 'name_bn' => 'শেরপুর', 'name_en' => 'Sherpur', 'sub_bn' => 'শেরপুর বিভাগ', 'sub_en' => 'Sherpur Division', 'div' => 'Mymensingh', 'lat' => 25.0205, 'lng' => 90.0153, 'icon' => 'fa-tree', 'bg' => '#fdf2f8', 'color' => '#db2777'],
                    ];
                @endphp
                @foreach($allDistrictsData as $qa)
                    <div class="col area-card-item" data-div="{{ $qa['div'] }}" data-search="{{ strtolower($qa['name_bn'] . ' ' . $qa['name_en'] . ' ' . $qa['sub_bn'] . ' ' . $qa['sub_en']) }}">
                        <div class="area-card-btn card border rounded-3 p-2 text-start h-100 d-flex flex-row align-items-center justify-content-between position-relative touch-press cursor-pointer"
                             data-loc-id="{{ $qa['id'] }}"
                             data-default-bg="{{ $qa['bg'] }}"
                             data-default-color="{{ $qa['color'] }}"
                             onclick="selectAreaLocation('{{ $qa['id'] }}', {{ $qa['lat'] }}, {{ $qa['lng'] }}, null); bootstrap.Modal.getInstance(document.getElementById('locationModal')).hide();">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <div class="area-icon-box rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; background: {{ $qa['bg'] }}; color: {{ $qa['color'] }};">
                                    <i class="fa-solid {{ $qa['icon'] }}" style="font-size: 0.8rem;"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <div class="fw-bold text-main text-truncate" style="font-size: 0.78rem; line-height: 1.2;">
                                        <span class="lang" data-en="{{ $qa['name_en'] }}" data-bn="{{ $qa['name_bn'] }}">{{ $qa['name_bn'] }}</span>
                                    </div>
                                    <div class="text-sub text-truncate mt-0.5" style="font-size: 0.65rem;">
                                        <span class="lang" data-en="{{ $qa['sub_en'] }}" data-bn="{{ $qa['sub_bn'] }}">{{ $qa['sub_bn'] }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="area-status-icon flex-shrink-0 ms-1">
                                <i class="fa-solid fa-chevron-right text-muted" style="font-size: 0.65rem;"></i>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div id="noAreaResult" class="text-center py-4 d-none">
                <i class="fa-solid fa-map-location-dot text-muted fs-3 mb-2"></i>
                <div class="text-sub small">কোনো জেলা বা এলাকা পাওয়া যায়নি</div>
            </div>
        </div>
    </div>
</div>
        </div>
    </div>
</div>

<script>
    window.allEmergencyServicesData = @json($allEmergencyServices);

    window.getSwalThemeOptions = function() {
        let isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        return {
            background: isDark ? '#1c1c1e' : '#ffffff',
            color: isDark ? '#ffffff' : '#111111',
            confirmButtonColor: '#ff3b30'
        };
    };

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
        'dhaka': { bn: 'ঢাকা', en: 'Dhaka' },
        'gazipur': { bn: 'গাজীপুর', en: 'Gazipur' },
        'narayanganj': { bn: 'নারায়ণগঞ্জ', en: 'Narayanganj' },
        'tangail': { bn: 'টাঙ্গাইল', en: 'Tangail' },
        'narsingdi': { bn: 'নরসিংদী', en: 'Narsingdi' },
        'faridpur': { bn: 'ফরিদপুর', en: 'Faridpur' },
        'kishoreganj': { bn: 'কিশোরগঞ্জ', en: 'Kishoreganj' },
        'manikganj': { bn: 'মানিকগঞ্জ', en: 'Manikganj' },
        'munshiganj': { bn: 'মুন্সীগঞ্জ', en: 'Munshiganj' },
        'gopalganj': { bn: 'গোপালগঞ্জ', en: 'Gopalganj' },
        'madaripur': { bn: 'মাদারীপুর', en: 'Madaripur' },
        'rajbari': { bn: 'রাজবাড়ী', en: 'Rajbari' },
        'shariatpur': { bn: 'শরীয়তপুর', en: 'Shariatpur' },
        'chattogram': { bn: 'চট্টগ্রাম', en: 'Chattogram' },
        'coxs_bazar': { bn: 'কক্সবাজার', en: "Cox's Bazar" },
        'cumilla': { bn: 'কুমিল্লা', en: 'Cumilla' },
        'feni': { bn: 'ফেনী', en: 'Feni' },
        'brahmanbaria': { bn: 'ব্রাহ্মণবাড়িয়া', en: 'Brahmanbaria' },
        'noakhali': { bn: 'নোয়াখালী', en: 'Noakhali' },
        'chandpur': { bn: 'চাঁদপুর', en: 'Chandpur' },
        'lakshmipur': { bn: 'লক্ষ্মীপুর', en: 'Lakshmipur' },
        'rangamati': { bn: 'রাঙ্গামাটি', en: 'Rangamati' },
        'khagrachhari': { bn: 'খাগড়াছড়ি', en: 'Khagrachhari' },
        'bandarban': { bn: 'বান্দরবান', en: 'Bandarban' },
        'rajshahi': { bn: 'রাজশাহী', en: 'Rajshahi' },
        'bogura': { bn: 'বগুড়া', en: 'Bogura' },
        'pabna': { bn: 'পাবনা', en: 'Pabna' },
        'sirajganj': { bn: 'সিরাজগঞ্জ', en: 'Sirajganj' },
        'naogaon': { bn: 'নওগাঁ', en: 'Naogaon' },
        'natore': { bn: 'নাটোর', en: 'Natore' },
        'chapai_nawabganj': { bn: 'চাঁপাইনবাবগঞ্জ', en: 'Chapai Nawabganj' },
        'joypurhat': { bn: 'জয়পুরহাট', en: 'Joypurhat' },
        'khulna': { bn: 'খুলনা', en: 'Khulna' },
        'jashore': { bn: 'যশোর', en: 'Jashore' },
        'kushtia': { bn: 'কুষ্টিয়া', en: 'Kushtia' },
        'jhenaidah': { bn: 'ঝিনাইদহ', en: 'Jhenaidah' },
        'satkhira': { bn: 'সাতক্ষীরা', en: 'Satkhira' },
        'bagerhat': { bn: 'বাগেরহাট', en: 'Bagerhat' },
        'chuadanga': { bn: 'চুয়াডাঙ্গা', en: 'Chuadanga' },
        'magura': { bn: 'মাগুরা', en: 'Magura' },
        'meherpur': { bn: 'মেহেরপুর', en: 'Meherpur' },
        'narail': { bn: 'নড়াইল', en: 'Narail' },
        'barishal': { bn: 'বরিশাল', en: 'Barishal' },
        'patuakhali': { bn: 'পটুয়াখালী', en: 'Patuakhali' },
        'bhola': { bn: 'ভোলা', en: 'Bhola' },
        'pirojpur': { bn: 'পিরোজপুর', en: 'Pirojpur' },
        'barguna': { bn: 'বরগুনা', en: 'Barguna' },
        'jhalokati': { bn: 'ঝালকাঠি', en: 'Jhalokati' },
        'sylhet': { bn: 'সিলেট', en: 'Sylhet' },
        'moulvibazar': { bn: 'মৌলভীবাজার', en: 'Moulvibazar' },
        'habiganj': { bn: 'হবিগঞ্জ', en: 'Habiganj' },
        'sunamganj': { bn: 'সুনামগঞ্জ', en: 'Sunamganj' },
        'rangpur': { bn: 'রংপুর', en: 'Rangpur' },
        'dinajpur': { bn: 'দিনাজপুর', en: 'Dinajpur' },
        'gaibandha': { bn: 'গাইবান্ধা', en: 'Gaibandha' },
        'kurigram': { bn: 'কুড়িগ্রাম', en: 'Kurigram' },
        'nilphamari': { bn: 'নীলফামারী', en: 'Nilphamari' },
        'lalmonirhat': { bn: 'লালমনিরহাট', en: 'Lalmonirhat' },
        'thakurgaon': { bn: 'ঠাকুরগাঁও', en: 'Thakurgaon' },
        'panchagarh': { bn: 'পঞ্চগড়', en: 'Panchagarh' },
        'mymensingh': { bn: 'ময়মনসিংহ', en: 'Mymensingh' },
        'jamalpur': { bn: 'জামালপুর', en: 'Jamalpur' },
        'netrokona': { bn: 'নেত্রকোণা', en: 'Netrokona' },
        'sherpur': { bn: 'শেরপুর', en: 'Sherpur' },
        'mirpur': { bn: 'মিরপুর, ঢাকা', en: 'Mirpur, Dhaka' },
        'dhanmondi': { bn: 'ধানমন্ডি, ঢাকা', en: 'Dhanmondi, Dhaka' },
        'gulshan': { bn: 'গুলশান, ঢাকা', en: 'Gulshan, Dhaka' },
        'uttara': { bn: 'উত্তরা, ঢাকা', en: 'Uttara, Dhaka' },
        'motijheel': { bn: 'মতিঝিল, ঢাকা', en: 'Motijheel, Dhaka' },
        'mohammadpur': { bn: 'মোহাম্মদপুর, ঢাকা', en: 'Mohammadpur, Dhaka' },
        'badda': { bn: 'বাড্ডা, ঢাকা', en: 'Badda, Dhaka' },
        'old_dhaka': { bn: 'পুরান ঢাকা', en: 'Old Dhaka' }
    };
    window.currentSelectedLocKey = window.currentSelectedLocKey || 'mirpur';
    window.isGpsLocation = false;

    window.syncLocationModalState = function() {
        let locKey = window.currentSelectedLocKey || 'mirpur';
        document.querySelectorAll('.area-card-btn').forEach(card => {
            let locId = card.getAttribute('data-loc-id');
            let isCurrent = (locId === locKey && !window.isGpsLocation);
            card.classList.toggle('active-area-card', isCurrent);
            let statusIcon = card.querySelector('.area-status-icon');
            let iconBox = card.querySelector('.area-icon-box');
            if (statusIcon) {
                statusIcon.innerHTML = isCurrent 
                    ? '<i class="fa-solid fa-circle-check text-danger" style="font-size: 0.88rem;"></i>' 
                    : '<i class="fa-solid fa-chevron-right text-muted" style="font-size: 0.65rem;"></i>';
            }
            if (iconBox) {
                if (isCurrent) {
                    iconBox.style.background = '#ef4444';
                    iconBox.style.color = '#ffffff';
                } else {
                    iconBox.style.background = card.getAttribute('data-default-bg') || '#eff6ff';
                    iconBox.style.color = card.getAttribute('data-default-color') || '#2563eb';
                }
            }
        });
    };

    window.filterByDivision = function(divName, btnEl) {
        document.querySelectorAll('.div-filter-btn').forEach(b => {
            b.classList.remove('active', 'btn-danger');
            b.classList.add('btn-light');
        });
        if (btnEl) {
            btnEl.classList.add('active', 'btn-danger');
            btnEl.classList.remove('btn-light');
        }
        let searchInp = document.getElementById('areaModalSearch');
        if (searchInp) searchInp.value = '';
        let items = document.querySelectorAll('.area-card-item');
        let visibleCount = 0;
        items.forEach(el => {
            let itemDiv = el.getAttribute('data-div');
            let matchesDiv = (divName === 'all' || itemDiv === divName);
            if (matchesDiv) {
                el.classList.remove('d-none');
                visibleCount++;
            } else {
                el.classList.add('d-none');
            }
        });
        let noResult = document.getElementById('noAreaResult');
        if (noResult) noResult.classList.toggle('d-none', visibleCount > 0);
    };

    window.filterAreaCards = function(query) {
        query = (query || '').toLowerCase().trim();
        let activeDivBtn = document.querySelector('.div-filter-btn.active');
        let activeDiv = activeDivBtn ? activeDivBtn.getAttribute('data-div') : 'all';
        let items = document.querySelectorAll('.area-card-item');
        let visibleCount = 0;
        items.forEach(el => {
            let itemDiv = el.getAttribute('data-div');
            let name = (el.getAttribute('data-search') || '').toLowerCase();
            let matchesDiv = (query ? true : (activeDiv === 'all' || itemDiv === activeDiv));
            if (matchesDiv && (!query || name.includes(query))) {
                el.classList.remove('d-none');
                visibleCount++;
            } else {
                el.classList.add('d-none');
            }
        });
        let noResult = document.getElementById('noAreaResult');
        if (noResult) {
            noResult.classList.toggle('d-none', visibleCount > 0);
        }
    };

    window.selectAreaLocation = function(locKey, lat, lng, btnEl) {
        window.currentSelectedLocKey = locKey;
        window.isGpsLocation = false;

        document.querySelectorAll('.nearby-loc-chip').forEach(el => el.classList.remove('active'));
        if (btnEl) {
            btnEl.classList.add('active');
            try {
                btnEl.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            } catch(e){}
        } else {
            const activeEl = document.querySelector(`.nearby-loc-chip[data-loc="${locKey}"]`);
            if (activeEl) {
                document.querySelectorAll(`.nearby-loc-chip[data-loc="${locKey}"]`).forEach(el => el.classList.add('active'));
                try {
                    activeEl.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                } catch(e){}
            }
        }

        let isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';
        let locMap = window.locationTranslations;
        let locationName = locMap[locKey] ? (isBn ? locMap[locKey].bn : locMap[locKey].en) : locKey;
        document.querySelectorAll('.current-location-text, .location-text').forEach(el => el.textContent = locationName);

        if (typeof window.syncLocationModalState === 'function') {
            window.syncLocationModalState();
        }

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
            html: `
                <div class="gps-scan-container text-center py-2">
                    <div class="gps-radar-wrapper mb-3 mx-auto position-relative" style="width: 140px; height: 140px;">
                        <svg class="gps-radar-svg" viewBox="0 0 160 160" width="140" height="140">
                            <defs>
                                <radialGradient id="radarGradient" cx="80" cy="80" r="65" fx="80" fy="80" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#ef4444" stop-opacity="0.38"/>
                                    <stop offset="100%" stop-color="#ef4444" stop-opacity="0"/>
                                </radialGradient>
                                <linearGradient id="centerBeaconGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#ef4444" />
                                    <stop offset="100%" stop-color="#b91c1c" />
                                </linearGradient>
                            </defs>
                            <circle cx="80" cy="80" r="70" fill="none" stroke="rgba(239, 68, 68, 0.15)" stroke-width="1.5" stroke-dasharray="4 4" />
                            <circle cx="80" cy="80" r="50" fill="none" stroke="rgba(239, 68, 68, 0.2)" stroke-width="1.5" />
                            <circle cx="80" cy="80" r="30" fill="none" stroke="rgba(239, 68, 68, 0.28)" stroke-width="1.5" />
                            <circle class="radar-ping-ring radar-ring-1" cx="80" cy="80" r="16" fill="rgba(239, 68, 68, 0.12)" stroke="#ef4444" stroke-width="1.5" />
                            <circle class="radar-ping-ring radar-ring-2" cx="80" cy="80" r="16" fill="rgba(239, 68, 68, 0.08)" stroke="#ef4444" stroke-width="1.2" />
                            <circle class="radar-ping-ring radar-ring-3" cx="80" cy="80" r="16" fill="rgba(239, 68, 68, 0.04)" stroke="#ef4444" stroke-width="1" />
                            <line x1="80" y1="10" x2="80" y2="150" stroke="rgba(239, 68, 68, 0.18)" stroke-width="1" stroke-dasharray="3 3" />
                            <line x1="10" y1="80" x2="150" y2="80" stroke="rgba(239, 68, 68, 0.18)" stroke-width="1" stroke-dasharray="3 3" />
                            <g class="radar-scanner">
                                <path d="M 80 80 L 80 15 A 65 65 0 0 1 145 80 Z" fill="url(#radarGradient)" />
                                <line x1="80" y1="80" x2="145" y2="80" stroke="#ef4444" stroke-width="2" />
                            </g>
                            <g class="satellite-orbit">
                                <circle cx="130" cy="45" r="4.5" fill="#ef4444" />
                                <circle cx="130" cy="45" r="7.5" fill="none" stroke="#ef4444" stroke-width="1" opacity="0.6" />
                            </g>
                            <circle cx="80" cy="80" r="13" fill="url(#centerBeaconGradient)" />
                            <circle cx="80" cy="80" r="4.5" fill="#ffffff" />
                        </svg>
                    </div>
                    <div class="d-inline-flex align-items-center gap-1.5 px-3 py-1 rounded-pill bg-danger-subtle text-danger mb-2" style="font-size: 0.74rem; font-weight: 700;">
                        <span class="spinner-grow spinner-grow-sm" style="width: 8px; height: 8px;" role="status"></span>
                        <span>${isBn ? 'স্যাটেলাইট জিপিএস সংযোগ...' : 'Connecting to Satellites...'}</span>
                    </div>
                    <h5 class="fw-bold text-main mb-1" style="font-size: 1.12rem;">${isBn ? 'লাইভ লোকেশন স্ক্যান হচ্ছে' : 'Scanning Live Location'}</h5>
                    <p class="text-sub small mb-0 px-2" style="font-size: 0.8rem; line-height: 1.4;">
                        ${isBn ? 'আপনার নিখুঁত অবস্থান ও নিকটবর্তী জরুরি সেবার দূরত্ব নির্ণয় করা হচ্ছে' : 'Calculating precise distance to nearest emergency services'}
                    </p>
                </div>
            `,
            showConfirmButton: false,
            allowOutsideClick: false,
            background: document.documentElement.getAttribute('data-theme') === 'dark' ? '#18181b' : '#ffffff',
            customClass: {
                popup: 'rounded-5 border-0 shadow-lg p-3'
            }
        });

        navigator.geolocation.getCurrentPosition(
            (pos) => {
                window.isGpsLocation = true;
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                document.querySelectorAll('.nearby-loc-chip').forEach(el => el.classList.remove('active'));
                const locLabel = isBn ? 'আপনার জিপিএস অবস্থান' : 'Live GPS Location';
                document.querySelectorAll('.current-location-text, .location-text').forEach(el => el.textContent = locLabel);
                if (typeof window.syncLocationModalState === 'function') {
                    window.syncLocationModalState();
                }
                window.recalculateNearestUnits(lat, lng);

                Swal.fire({
                    html: `
                        <div class="text-center py-2">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 shadow-xs" style="width: 58px; height: 58px; background: #ecfdf5; color: #10b981;">
                                <svg viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                            </div>
                            <h5 class="fw-bold text-main mb-1" style="font-size: 1.15rem;">${isBn ? 'অবস্থান সনাক্ত সফল!' : 'Location Detected!'}</h5>
                            <p class="text-sub small mb-0" style="font-size: 0.82rem;">
                                ${isBn ? 'নিকটবর্তী সকল জরুরি সেবার দূরত্ব আপডেট করা হয়েছে' : 'Nearest emergency services updated based on your GPS'}
                            </p>
                        </div>
                    `,
                    timer: 1600,
                    showConfirmButton: false,
                    background: document.documentElement.getAttribute('data-theme') === 'dark' ? '#18181b' : '#ffffff',
                    customClass: {
                        popup: 'rounded-5 border-0 shadow-lg p-3'
                    }
                });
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

        if (window.isGpsLocation) {
            let gpsText = isBn ? 'আপনার জিপিএস অবস্থান' : 'Live GPS Location';
            document.querySelectorAll('.current-location-text, .location-text').forEach(el => el.textContent = gpsText);
        } else if (window.locationTranslations && window.locationTranslations[window.currentSelectedLocKey]) {
            let locText = isBn ? window.locationTranslations[window.currentSelectedLocKey].bn : window.locationTranslations[window.currentSelectedLocKey].en;
            document.querySelectorAll('.current-location-text, .location-text').forEach(el => el.textContent = locText);
        }

        document.querySelectorAll('.service-name-val').forEach(el => {
            if (isBn && el.dataset.nameBn) {
                el.textContent = el.dataset.nameBn;
            } else if (!isBn && el.dataset.nameEn) {
                el.textContent = el.dataset.nameEn;
            }
        });

        document.querySelectorAll('.nearby-dist-chip').forEach(el => {
            if (el.dataset.distance) {
                el.innerHTML = `<i class="fa-solid fa-route"></i> ${el.dataset.distance} ${isBn ? 'কিমি' : 'km'}`;
            }
        });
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

            if (window.splideInstances[item.key]) {
                try { window.splideInstances[item.key].destroy(true); } catch(e){}
                window.splideInstances[item.key] = null;
            }

            const slides = el.querySelectorAll('.splide__slide');
            const isMobile = window.innerWidth < 576;
            const isTablet = window.innerWidth < 768;
            if (slides.length >= 2) {
                try {
                    const inst = new Splide(el, {
                        type: 'loop',
                        perPage: isMobile ? 1 : (isTablet ? 2 : 3),
                        focus: isMobile ? 'center' : 0,
                        padding: isMobile ? { left: '12%', right: '15.6%' } : { left: '16px', right: '16px' },
                        gap: '12px',
                        arrows: false,
                        pagination: false,
                        drag: true,
                        flickMaxPages: 1,
                        trimSpace: false,
                        updateOnMove: true,
                        breakpoints: {
                            768: {
                                perPage: 2,
                                padding: { left: '16px', right: '16px' },
                            },
                            576: {
                                perPage: 1,
                                focus: 'center',
                                padding: { left: '12%', right: '15.6%' },
                            }
                        }
                    });
                    inst.mount();
                    window.splideInstances[item.key] = inst;
                } catch(e) {
                    console.warn('Splide mount error for ' + item.id, e);
                }
            } else if (slides.length === 1) {
                try {
                    const inst = new Splide(el, {
                        type: 'slide',
                        perPage: 1,
                        focus: 'center',
                        padding: isMobile ? { left: '14%', right: '14%' } : { left: '16px', right: '16px' },
                        arrows: false,
                        pagination: false,
                        drag: false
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

    window.updateNearbyChipsMask = function() {
        const c = document.getElementById('nearbyChipsContainer');
        if (!c) return;
        const sl = c.scrollLeft;
        const max = c.scrollWidth - c.clientWidth;
        const leftFade = sl > 6;
        const rightFade = sl < (max - 6);
        let mask = 'none';
        if (leftFade && rightFade) {
            mask = 'linear-gradient(to right, transparent 0%, black 20px, black calc(100% - 20px), transparent 100%)';
        } else if (leftFade) {
            mask = 'linear-gradient(to right, transparent 0%, black 20px, black 100%)';
        } else if (rightFade) {
            mask = 'linear-gradient(to right, black 0%, black calc(100% - 20px), transparent 100%)';
        }
        c.style.maskImage = mask;
        c.style.webkitMaskImage = mask;
    };

    function initHomeView() {
        window.initMobileSplides();
        if (document.getElementById('desktop-name-police') || document.getElementById('mobile-name-police')) {
            if (typeof window.recalculateNearestUnits === 'function') {
                window.recalculateNearestUnits(23.8041, 90.3667);
            }
        }
        const chipsContainer = document.getElementById('nearbyChipsContainer');
        if (chipsContainer && !chipsContainer.dataset.maskBound) {
            chipsContainer.dataset.maskBound = 'true';
            chipsContainer.addEventListener('scroll', window.updateNearbyChipsMask, { passive: true });
            window.updateNearbyChipsMask();
        }
        setTimeout(() => {
            if (window.splideInstances) {
                Object.values(window.splideInstances).forEach(inst => {
                    if (inst && typeof inst.refresh === 'function') {
                        inst.refresh();
                    }
                });
            }
            if (window.updateNearbyChipsMask) {
                window.updateNearbyChipsMask();
            }
        }, 50);
        const locModalEl = document.getElementById('locationModal');
        if (locModalEl && !locModalEl.dataset.synced) {
            locModalEl.dataset.synced = 'true';
            locModalEl.addEventListener('show.bs.modal', function() {
                if (typeof window.syncLocationModalState === 'function') {
                    window.syncLocationModalState();
                }
                let searchInp = document.getElementById('areaModalSearch');
                if (searchInp) {
                    searchInp.value = '';
                    if (typeof window.filterAreaCards === 'function') {
                        window.filterAreaCards('');
                    }
                }
            });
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
    } else {
        document.addEventListener('DOMContentLoaded', initHomeView);
    }
</script>
@endsection