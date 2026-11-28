@extends('backend.master')
@section('title', 'Service Categories Management')

@section('content')
<div class="card p-3 p-md-4 mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-0">Homepage Services & Directories</h3>
            <small class="text-muted">Control all emergency service categories, icons, and order shown on frontend homepage</small>
        </div>
        <button class="btn btn-primary" onclick="addModal()">
           <i class="fa-solid fa-plus fa-fade me-1"></i> Add Service Category
        </button>
    </div>
</div>

<div class="card p-3 p-md-4 table-card">
    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered align-middle w-100" id="dataTable">
            <thead class="bg-light">
                <tr>
                    <th width="40">#</th>
                    <th width="50">Icon</th>
                    <th>Slug / Code</th>
                    <th>Name (EN / BN)</th>
                    <th>Subtitle (EN / BN)</th>
                    <th>Link URL</th>
                    <th width="70" class="text-center">Order</th>
                    <th width="80" class="text-center">Status</th>
                    <th width="120" class="text-center">Action</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="categoryModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header border-bottom">
                <h5 class="fw-bold mb-0 text-primary" id="modalTitle">Add Service Category</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="categoryForm">
                    @csrf
                    <input type="hidden" id="id" name="id">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Slug / Unique Code <span class="text-danger">*</span></label>
                            <input type="text" name="slug" id="slug" class="form-control" placeholder="e.g. police, ambulance, oxygen" required>
                            <small class="text-muted">Used in system routing and database filtering</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Color Theme <span class="text-danger">*</span></label>
                            <select name="color" id="color" class="form-select" required>
                                <option value="primary">Primary (Blue)</option>
                                <option value="danger">Danger (Red)</option>
                                <option value="warning">Warning (Yellow/Amber)</option>
                                <option value="success">Success (Green)</option>
                                <option value="info">Info (Cyan)</option>
                                <option value="dark">Dark (Slate)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Name (English) <span class="text-danger">*</span></label>
                            <input type="text" name="name_en" id="name_en" class="form-control" placeholder="e.g. Police Stations" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Name (Bangla) <span class="text-danger">*</span></label>
                            <input type="text" name="name_bn" id="name_bn" class="form-control" placeholder="যেমন: পুলিশ ও ফাঁড়ি" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Subtitle / Tag (English)</label>
                            <input type="text" name="subtitle_en" id="subtitle_en" class="form-control" placeholder="e.g. Police & Outposts">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Subtitle / Tag (Bangla)</label>
                            <input type="text" name="subtitle_bn" id="subtitle_bn" class="form-control" placeholder="যেমন: থানা ও ফাঁড়ি">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">FontAwesome Icon Class</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light" id="iconPreview"><i class="fa-solid fa-star"></i></span>
                                <input type="text" name="icon" id="icon" class="form-control" value="fa-solid fa-star" placeholder="fa-solid fa-building-shield">
                            </div>
                            <small class="text-muted">Use FontAwesome 6 classes (e.g. fa-solid fa-truck-medical)</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Target URL Link</label>
                            <input type="text" name="link_url" id="link_url" class="form-control" placeholder="/services/police">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Sort Order (Homepage Sequence)</label>
                            <input type="number" name="sort_order" id="sort_order" class="form-control" value="0">
                        </div>

                        <div class="col-md-6 d-flex align-items-center gap-4 pt-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                                <label class="form-check-label fw-bold" for="is_active">Active on Site</label>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="show_in_nearby" id="show_in_nearby" value="1" checked>
                                <label class="form-check-label fw-bold" for="show_in_nearby">Nearby Distance</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4" id="btnSubmit">Save Service</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(document).ready(function() {
    let table = $('#dataTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.service_categories.index') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'icon_preview', name: 'icon_preview', orderable: false, searchable: false, className: 'text-center' },
            { data: 'slug', name: 'slug' },
            { 
                data: null, 
                render: function(data) {
                    return '<div><strong>' + data.name_en + '</strong></div><div class="text-muted small">' + data.name_bn + '</div>';
                }
            },
            { 
                data: null, 
                render: function(data) {
                    return '<div class="small">' + (data.subtitle_en || '-') + ' / ' + (data.subtitle_bn || '-') + '</div>';
                }
            },
            { data: 'link_url', name: 'link_url' },
            { data: 'sort_order', name: 'sort_order', className: 'text-center' },
            { data: 'status', name: 'status', orderable: false, searchable: false, className: 'text-center' },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
        ]
    });

    $('#icon').on('input', function() {
        let cls = $(this).val();
        $('#iconPreview i').attr('class', cls);
    });

    window.addModal = function() {
        $('#id').val('');
        $('#categoryForm')[0].reset();
        $('#is_active').prop('checked', true);
        $('#show_in_nearby').prop('checked', true);
        $('#modalTitle').text('Add Service Category');
        $('#iconPreview i').attr('class', 'fa-solid fa-star');
        $('#categoryModal').modal('show');
    };

    window.editData = function(id) {
        $.get("{{ url('admin/service-categories/edit') }}/" + id, function(res) {
            $('#id').val(res.id);
            $('#slug').val(res.slug);
            $('#color').val(res.color);
            $('#name_en').val(res.name_en);
            $('#name_bn').val(res.name_bn);
            $('#subtitle_en').val(res.subtitle_en);
            $('#subtitle_bn').val(res.subtitle_bn);
            $('#icon').val(res.icon);
            $('#iconPreview i').attr('class', res.icon);
            $('#link_url').val(res.link_url);
            $('#sort_order').val(res.sort_order);
            $('#is_active').prop('checked', res.is_active == 1);
            $('#show_in_nearby').prop('checked', res.show_in_nearby == 1);
            $('#modalTitle').text('Edit Service Category: ' + res.name_en);
            $('#categoryModal').modal('show');
        });
    };

    $('#categoryForm').submit(function(e) {
        e.preventDefault();
        let id = $('#id').val();
        let url = id ? "{{ url('admin/service-categories/update') }}/" + id : "{{ route('admin.service_categories.store') }}";
        
        let btn = $('#btnSubmit');
        btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Saving...');

        $.ajax({
            url: url,
            type: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                $('#categoryModal').modal('hide');
                table.ajax.reload(null, false);
                Swal.fire({ icon: 'success', title: 'Success', text: res.message, timer: 1500, showConfirmButton: false });
                btn.prop('disabled', false).text('Save Service');
            },
            error: function(xhr) {
                let msg = 'Something went wrong!';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    msg = Object.values(xhr.responseJSON.errors)[0][0];
                }
                Swal.fire({ icon: 'error', title: 'Validation Error', text: msg });
                btn.prop('disabled', false).text('Save Service');
            }
        });
    });

    window.toggleStatus = function(id) {
        $.post("{{ url('admin/service-categories/toggle-status') }}/" + id, { _token: '{{ csrf_token() }}' }, function(res) {
            table.ajax.reload(null, false);
            Swal.fire({ icon: 'success', title: 'Updated', text: res.message, timer: 1200, showConfirmButton: false });
        }).fail(function() {
            table.ajax.reload(null, false);
            Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to update status!' });
        });
    };

    window.deleteData = function(id) {
        Swal.fire({
            title: 'Delete this category?',
            text: "This category won't appear on the frontend homepage anymore.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ url('admin/service-categories/delete') }}/" + id,
                    type: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(res) {
                        table.ajax.reload(null, false);
                        Swal.fire({ icon: 'success', title: 'Deleted!', text: res.message, timer: 1500, showConfirmButton: false });
                    }
                });
            }
        });
    };
});
</script>
@endsection
