@extends('backend.master')
@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <h3 class="fw-bold mb-0">Dashboard Overview</h3>
        <small class="text-muted">Proyojon System Analytics</small>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card p-4 border-0 shadow-sm text-center" style="border-radius: 16px;">
            <div class="text-primary mb-3"><i class="fa-duotone fa-building-shield fa-3x"></i></div>
            <h2 class="fw-bold text-primary mb-1">{{ $police }}</h2>
            <p class="text-muted mb-0 fw-semibold">Police Stations</p>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card p-4 border-0 shadow-sm text-center" style="border-radius: 16px;">
            <div class="text-danger mb-3"><i class="fa-duotone fa-fire-extinguisher fa-3x"></i></div>
            <h2 class="fw-bold text-danger mb-1">{{ $fire }}</h2>
            <p class="text-muted mb-0 fw-semibold">Fire Services</p>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card p-4 border-0 shadow-sm text-center" style="border-radius: 16px;">
            <div class="text-success mb-3"><i class="fa-duotone fa-truck-medical fa-3x"></i></div>
            <h2 class="fw-bold text-success mb-1">{{ $ambulance }}</h2>
            <p class="text-muted mb-0 fw-semibold">Ambulances</p>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card p-4 border-0 shadow-sm text-center" style="border-radius: 16px;">
            <div class="text-info mb-3"><i class="fa-duotone fa-droplet fa-3x"></i></div>
            <h2 class="fw-bold text-info mb-1">{{ $blood }}</h2>
            <p class="text-muted mb-0 fw-semibold">Blood Donors</p>
        </div>
    </div>
</div>
@endsection