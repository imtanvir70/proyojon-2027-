@extends('backend.master')
@section('title', 'Emergency Hotlines Management')

@section('content')
<div class="card p-3 p-md-4 mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-0">National Emergency Hotlines</h3>
            <small class="text-muted">Control all emergency call lines, icons, and descriptions displayed on frontend homepage</small>
        </div>
        <button class="btn btn-primary" onclick="addModal()">
           <i class="fa-solid fa-plus fa-fade me-1"></i> Add Hotline
        </button>
    </div>
</div>

<div class="card p-3 p-md-4 table-card">
    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered align-middle w-100" id="dataTable">
            <thead class="bg-light">
                <tr>
                    <th width="40">#</th>
                    <th width="120">Hotline Number</th>
                    <th>Title (EN / BN)</th>
                    <th>Description (EN / BN)</th>
                    <th width="70" class="text-center">Order</th>
                    <th width="80" class="text-center">Status</th>
                    <th width="120" class="text-center">Action</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="hotlineModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header border-bottom">
                <h5 class="fw-bold mb-0 text-primary" id="modalTitle">Add Hotline</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="hotlineForm">
                    @csrf
                    <input type="hidden" id="id" name="id">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Dial Number (English) <span class="text-danger">*</span></label>
                            <input type="text" name="number" id="number" class="form-control" placeholder="e.g. 999" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Dial Number (Bangla)</label>
                            <input type="text" name="number_bn" id="number_bn" class="form-control" placeholder="যেমন: ৯৯৯">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Title (English) <span class="text-danger">*</span></label>
                            <input type="text" name="name_en" id="name_en" class="form-control" placeholder="e.g. National Emergency" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Title (Bangla) <span class="text-danger">*</span></label>
                            <input type="text" name="name_bn" id="name_bn" class="form-control" placeholder="যেমন: জাতীয় জরুরি সেবা" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Short Description (English)</label>
                            <input type="text" name="desc_en" id="desc_en" class="form-control" placeholder="e.g. Police, Fire, Ambulance">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Short Description (Bangla)</label>
                            <input type="text" name="desc_bn" id="desc_bn" class="form-control" placeholder="যেমন: পুলিশ, অ্যাম্বুলেন্স, ফায়ার">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Color Theme</label>
                            <select name="color_class" id="color_class" class="form-select">
                                <option value="danger">Red (Danger - 999)</option>
                                <option value="primary">Blue (Govt Info - 333)</option>
                                <option value="warning">Amber (Helpline - 109)</option>
                                <option value="success">Green (Health - 16263)</option>
                                <option value="info">Cyan (Info)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Desktop Tint Style</label>
                            <select name="tint_class" id="tint_class" class="form-select">
                                <option value="tint-red">Red Tint (tint-red)</option>
                                <option value="tint-blue">Blue Tint (tint-blue)</option>
                                <option value="tint-amber">Amber Tint (tint-amber)</option>
                                <option value="tint-green">Green Tint (tint-green)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">FontAwesome Icon Class</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light" id="hotlineIconPreview"><i class="fa-solid fa-phone"></i></span>
                                <input type="text" name="icon" id="icon" class="form-control" value="fa-solid fa-phone" placeholder="fa-solid fa-phone-volume">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Sort Order</label>
                            <input type="number" name="sort_order" id="sort_order" class="form-control" value="0">
                        </div>

                        <div class="col-12 pt-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                                <label class="form-check-label fw-bold" for="is_active">Active (Visible on Homepage)</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4" id="btnSubmit">Save Hotline</button>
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
        ajax: "{{ route('admin.hotlines.index') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'number_badge', name: 'number_badge', orderable: false, searchable: false },
            { 
                data: null, 
                render: function(data) {
                    return '<div><strong>' + data.name_en + '</strong></div><div class="text-muted small">' + data.name_bn + '</div>';
                }
            },
            { 
                data: null, 
                render: function(data) {
                    return '<div class="small">' + (data.desc_en || '-') + ' / ' + (data.desc_bn || '-') + '</div>';
                }
            },
            { data: 'sort_order', name: 'sort_order', className: 'text-center' },
            { data: 'status', name: 'status', orderable: false, searchable: false, className: 'text-center' },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
        ]
    });

    $('#icon').on('input', function() {
        let cls = $(this).val();
        $('#hotlineIconPreview i').attr('class', cls);
    });

    window.addModal = function() {
        $('#id').val('');
        $('#hotlineForm')[0].reset();
        $('#is_active').prop('checked', true);
        $('#modalTitle').text('Add Emergency Hotline');
        $('#hotlineIconPreview i').attr('class', 'fa-solid fa-phone');
        $('#hotlineModal').modal('show');
    };

    window.editData = function(id) {
        $.get("{{ url('admin/hotlines/edit') }}/" + id, function(res) {
            $('#id').val(res.id);
            $('#number').val(res.number);
            $('#number_bn').val(res.number_bn);
            $('#name_en').val(res.name_en);
            $('#name_bn').val(res.name_bn);
            $('#desc_en').val(res.desc_en);
            $('#desc_bn').val(res.desc_bn);
            $('#icon').val(res.icon);
            $('#hotlineIconPreview i').attr('class', res.icon);
            $('#color_class').val(res.color_class);
            $('#tint_class').val(res.tint_class);
            $('#sort_order').val(res.sort_order);
            $('#is_active').prop('checked', res.is_active == 1);
            $('#modalTitle').text('Edit Hotline: ' + res.number);
            $('#hotlineModal').modal('show');
        });
    };

    $('#hotlineForm').submit(function(e) {
        e.preventDefault();
        let id = $('#id').val();
        let url = id ? "{{ url('admin/hotlines/update') }}/" + id : "{{ route('admin.hotlines.store') }}";
        
        let btn = $('#btnSubmit');
        btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Saving...');

        $.ajax({
            url: url,
            type: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                $('#hotlineModal').modal('hide');
                table.ajax.reload(null, false);
                Swal.fire({ icon: 'success', title: 'Success', text: res.message, timer: 1500, showConfirmButton: false });
                btn.prop('disabled', false).text('Save Hotline');
            },
            error: function(xhr) {
                let msg = 'Something went wrong!';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    msg = Object.values(xhr.responseJSON.errors)[0][0];
                }
                Swal.fire({ icon: 'error', title: 'Validation Error', text: msg });
                btn.prop('disabled', false).text('Save Hotline');
            }
        });
    });

    window.toggleStatus = function(id) {
        $.post("{{ url('admin/hotlines/toggle-status') }}/" + id, { _token: '{{ csrf_token() }}' }, function(res) {
            table.ajax.reload(null, false);
            Swal.fire({ icon: 'success', title: 'Updated', text: res.message, timer: 1200, showConfirmButton: false });
        }).fail(function() {
            table.ajax.reload(null, false);
            Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to update status!' });
        });
    };

    window.deleteData = function(id) {
        Swal.fire({
            title: 'Delete this hotline?',
            text: "This hotline will be removed from the homepage.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ url('admin/hotlines/delete') }}/" + id,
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
