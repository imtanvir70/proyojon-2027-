@extends('backend.master')
@php
    $serviceName = ucfirst(str_replace('_', ' ', $type));
    if($type == 'police') $serviceName = 'Police Station';
@endphp
@section('title', $serviceName . ' Management')

@section('css')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
<style>
    .modal-content { border-radius: 12px; border: none; }
    .form-control, .form-select { border-radius: 6px; padding: 0.35rem 0.6rem; font-size: 0.85rem; border: 1px solid var(--bs-border-color); }
    .form-control:focus, .form-select:focus { border-color: var(--bs-primary); box-shadow: 0 0 0 0.2rem rgba(var(--bs-primary-rgb), 0.15); }
    .form-label { font-size: 0.8rem; font-weight: 600; margin-bottom: 0.2rem; }
    #map { height: 260px; border-radius: 6px; border: 1px solid var(--bs-border-color); width: 100%; z-index: 1; }
    .leaflet-control-geocoder-form input { color: #000 !important; }
    textarea.form-control { min-height: 90px !important; }
    .leaflet-control-geocoder-alternatives { max-height: 160px; overflow-y: auto; }
</style>
@endsection

@section('content')
<div class="card p-3 p-md-4 mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold mb-0 text-capitalize">{{ str_replace('_', ' ', $type) }} Management</h3>
            <small class="text-muted">Manage system records efficiently</small>
        </div>
        <button class="btn btn-primary" onclick="addModal()">
           <i class="fa-solid fa-plus fa-fade"></i> Add {{ $serviceName }}
        </button>
    </div>
</div>

<div class="card p-3 p-md-4 table-card">
    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered align-middle w-100" id="dataTable">
            <thead class="bg-light">
                <tr>
                    <th width="50">#</th>
                    <th>Name (EN)</th>
                    <th>Name (BN)</th>
                    @if($type == 'blood_donor')
                    <th>Blood Group</th>
                    @endif
                    <th>Phone</th>
                    <th>Status</th>
                    <th width="120" class="text-center">Action</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content shadow-lg">
            <div class="modal-header border-bottom">
                <h5 class="fw-bold mb-0 text-primary" id="title">Add Record</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-3 py-3">
                <form id="form">
                    @csrf
                    <input type="hidden" id="id" name="id">
                    
                    <div class="row g-2">
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Name (English)</label>
                            <input type="text" name="name_en" id="name_en" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Name (Bangla)</label>
                            <input type="text" name="name_bn" id="name_bn" class="form-control">
                        </div>

                        @if($type == 'blood_donor')
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Blood Group</label>
                            <select name="blood_group" id="blood_group" class="form-select">
                                <option value="">Select Group</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                            </select>
                        </div>
                        @endif

                        <div class="col-md-6 mb-2">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" id="phone" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Status</label>
                            <select id="is_active" name="is_active" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Address</label>
                            <textarea name="address" id="address" class="form-control" rows="1" style="height: 34px; resize: none;"></textarea>
                        </div>
                        
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Location Map</label>
                            <div id="map"></div>
                        </div>

                        <div class="col-md-6 mb-2">
                            <label class="form-label">Latitude</label>
                            <input type="text" name="lat" id="lat" class="form-control">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Longitude</label>
                            <input type="text" name="lng" id="lng" class="form-control">
                        </div>
                    </div>
                    <div class="mt-3 pt-2 border-top text-end">
                        <button type="button" class="btn btn-light btn-sm px-3 me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm px-4 fw-bold" id="btnSubmit">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
<script>
$(function () {
    let serviceTitle = "{{ $serviceName }}";
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    if ($.fn.DataTable.isDataTable('#dataTable')) {
        $('#dataTable').DataTable().clear().destroy();
    }

    let columns = [
        {data: 'DT_RowIndex', orderable: false, searchable: false},
        {data: 'name_en', name: 'name_en'},
        {data: 'name_bn', name: 'name_bn'},
    ];

    @if($type == 'blood_donor')
    columns.push({data: 'blood_group', name: 'blood_group'});
    @endif

    columns.push(
        {data: 'phone', name: 'phone'},
        {data: 'status', name: 'status'},
        {data: 'action', orderable: false, searchable: false, className: 'text-center'}
    );

    let table = $('#dataTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ url('admin/service/' . $type) }}",
        columns: columns,
    });

    let map, marker;

    $('#staticBackdrop').on('shown.bs.modal', function () {
        if (!map) {
            map = L.map('map').setView([23.8103, 90.4125], 12);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19
            }).addTo(map);

            L.Control.geocoder({
                geocoder: L.Control.Geocoder.nominatim({
                    geocodingQueryParams: {
                        countrycodes: 'bd'
                    }
                }),
                defaultMarkGeocode: false
            })
            .on('markgeocode', function(e) {
                var latlng = e.geocode.center;
                map.setView(latlng, 16);
                setMarker(latlng.lat, latlng.lng);
            }).addTo(map);

            map.on('click', function(e) {
                setMarker(e.latlng.lat, e.latlng.lng);
            });

            $(document).on('mouseenter', '.leaflet-control-geocoder-alternatives', function() {
                map.scrollWheelZoom.disable();
            }).on('mouseleave', '.leaflet-control-geocoder-alternatives', function() {
                map.scrollWheelZoom.enable();
            });
        }
        
        setTimeout(() => map.invalidateSize(), 100);

        let lat = $('#lat').val();
        let lng = $('#lng').val();
        if (lat && lng) {
            setMarker(lat, lng);
            map.setView([lat, lng], 15);
        } else {
            if(marker) { map.removeLayer(marker); marker = null; }
            map.setView([23.8103, 90.4125], 12);
        }
    });

    function setMarker(lat, lng) {
        $('#lat').val(lat);
        $('#lng').val(lng);
        if (marker) {
            marker.setLatLng([lat, lng]);
        } else {
            marker = L.marker([lat, lng]).addTo(map);
        }
    }

    $('#lat, #lng').on('keyup change', function() {
        let lat = parseFloat($('#lat').val());
        let lng = parseFloat($('#lng').val());
        
        if (!isNaN(lat) && !isNaN(lng) && map) {
            map.setView([lat, lng], 15);
            setMarker(lat, lng);
        }
    });

    window.addModal = function() {
        $('#id').val('');
        $('#form')[0].reset();
        $('#title').text('Add ' + serviceTitle);
        if(marker) { map.removeLayer(marker); marker = null; }
        $('#staticBackdrop').modal('show');
    }

    window.editData = function(id) {
        $.get("{{ url('admin/service/edit') }}/" + id, function(res) {
            $('#id').val(res.id);
            $('#name_en').val(res.name_en);
            $('#name_bn').val(res.name_bn);
            $('#blood_group').val(res.blood_group);
            $('#phone').val(res.phone);
            $('#address').val(res.address);
            $('#lat').val(res.lat);
            $('#lng').val(res.lng);
            $('#is_active').val(res.is_active);
            $('#title').text('Edit ' + serviceTitle);
            $('#staticBackdrop').modal('show');
        });
    }

    $('#form').submit(function(e) {
        e.preventDefault();
        let id = $('#id').val();
        let url = id ? "{{ url('admin/service/update') }}/" + id : "{{ url('admin/service/' . $type . '/store') }}";
        
        let btn = $('#btnSubmit');
        btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Saving...');

        $.ajax({
            url: url,
            type: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                $('#staticBackdrop').modal('hide');
                table.ajax.reload(null, false);
                Swal.fire({ icon: 'success', title: 'Success', text: res.message, timer: 1500, showConfirmButton: false });
                btn.prop('disabled', false).text('Save Changes');
            },
            error: function() {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong!' });
                btn.prop('disabled', false).text('Save Changes');
            }
        });
    });

    window.approveData = function(id) {
        Swal.fire({
            title: 'Verify & Publish?',
            text: "This service will become visible on the public directory.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, Verify & Publish!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ url('admin/service/approve') }}/" + id,
                    type: 'POST',
                    success: function(res) {
                        table.ajax.reload(null, false);
                        Swal.fire({ icon: 'success', title: 'Published!', text: res.message, timer: 1500, showConfirmButton: false });
                    }
                });
            }
        });
    }

    window.deleteData = function(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ url('admin/service/delete') }}/" + id,
                    type: 'DELETE',
                    success: function(res) {
                        table.ajax.reload(null, false);
                        Swal.fire({ icon: 'success', title: 'Deleted!', text: res.message, timer: 1500, showConfirmButton: false });
                    }
                });
            }
        });
    }
});
</script>
@endsection