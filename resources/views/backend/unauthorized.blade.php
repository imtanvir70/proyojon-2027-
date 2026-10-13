@extends('master')
@section('title', 'Access Denied')

@section('css')
<style>
    .error-wrapper {
        min-height: 75vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .error-card {
        background: var(--bs-body-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 24px;
        padding: 50px 40px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.05);
        text-align: center;
        max-width: 500px;
        width: 100%;
        position: relative;
        overflow: hidden;
        animation: slideUpFade 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    .icon-container {
        width: 100px;
        height: 100px;
        margin: 0 auto 30px;
        background: rgba(220, 53, 69, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        animation: floatObject 3s ease-in-out infinite;
    }
    .icon-container i {
        font-size: 40px;
        color: #dc3545;
        z-index: 2;
    }
    .icon-container::after {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: rgba(220, 53, 69, 0.2);
        animation: pulseRing 2s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
        z-index: 1;
    }
    .error-code {
        font-size: 5.5rem;
        font-weight: 900;
        line-height: 1;
        background: linear-gradient(135deg, #dc3545, #ff6b6b);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 10px;
        letter-spacing: -2px;
    }
    .error-title {
        font-weight: 800;
        font-size: 1.8rem;
        margin-bottom: 15px;
        color: var(--bs-body-color);
    }
    .error-desc {
        color: var(--bs-secondary-color);
        font-size: 1.05rem;
        margin-bottom: 35px;
        line-height: 1.6;
    }
    .btn-return {
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        border: none;
        color: #fff;
        padding: 14px 35px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.25);
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
    }
    .btn-return:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(99, 102, 241, 0.4);
        color: #fff;
    }
    
    @keyframes floatObject {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-12px); }
        100% { transform: translateY(0px); }
    }
    @keyframes pulseRing {
        0% { transform: scale(0.9); opacity: 0.8; }
        100% { transform: scale(1.6); opacity: 0; }
    }
    @keyframes slideUpFade {
        0% { opacity: 0; transform: translateY(40px) scale(0.95); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }
</style>
@endsection

@section('content')
<div class="error-wrapper">
    <div class="error-card">
        <div class="icon-container">
            <i class="fa-solid fa-shield-cat"></i>
        </div>
        
        <div class="error-code">403</div>
        <h2 class="error-title">Access Restricted</h2>
        
        <p class="error-desc">
            You don't have the necessary permissions to access this module. If you believe this is a mistake, please contact your system administrator.
        </p>
        
        <a href="{{ route('dashboard') }}" class="btn-return">
            <i class="fa-solid fa-arrow-left"></i> Return to Dashboard
        </a>
    </div>
</div>
@endsection