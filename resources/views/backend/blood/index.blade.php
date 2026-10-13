@extends('backend.master')
@section('title', 'Blood Donors Management')

@section('content')
<div class="card p-3 p-md-4 mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold mb-0"><i class="fa-duotone fa-solid fa-droplet text-danger me-2"></i>Blood Donors</h3>
            <small class="text-muted">Manage registered blood donors and community members</small>
        </div>
        <button class="btn btn-primary" onclick="addModal()">
           <i class="fa-solid fa-plus fa-fade"></i> Add Donor
        </button>
    </div>
</div>

<div class="card p-3 p-md-4 table-card">
    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered align-middle w-100" id="dataTable">
            <thead class="bg-light">
                <tr>
                    <th width="50">#</th>
                    <th>Name</th>
                    <th width="100">Group</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Last Donation</th>
                    <th width="100">Status</th>
                    <th width="100" class="text-center">Action</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<div class="modal fade" id="modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 bg-light">
                <h5 class="fw-bold mb-0" id="title">Add Blood Donor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="form">
                    @csrf
                    <input type="hidden" id="id" name="id">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Donor Name</label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Blood Group</label>
                        <select name="blood_group" id="blood_group" class="form-select" required>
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
                    <div class="mb-3">
                        <label class="form-label fw-bold">Phone Number</label>
                        <input type="text" name="phone" id="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Address</label>
                        <textarea name="address" id="address" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Last Donation Date</label>
                        <input type="date" name="last_donation_date" id="last_donation_date" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status</label>
                        <select id="is_active" name="is_active" class="form-select">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" id="btnSubmit">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(function () {
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    if ($.fn.DataTable.isDataTable('#dataTable')) {
        $('#dataTable').DataTable().clear().destroy();
    }

    let table = $('#dataTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ url('admin/blood-donors') }}",
        columns: [
            {data: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'name', name: 'name'},
            {data: 'blood_group', name: 'blood_group'},
            {data: 'phone', name: 'phone'},
            {data: 'address', name: 'address'},
            {data: 'last_donation_date', name: 'last_donation_date'},
            {data: 'status', name: 'status'},
            {data: 'action', orderable: false, searchable: false, className: 'text-center'}
        ],
    });

    window.addModal = function() {
        $('#id').val('');
        $('#form')[0].reset();
        $('#title').text('Add Blood Donor');
        $('#modal').modal('show');
    }

    window.editData = function(id) {
        $.get("{{ url('admin/blood-donors') }}/" + id + "/edit", function(res) {
            $('#id').val(res.id);
            $('#name').val(res.name);
            $('#blood_group').val(res.blood_group);
            $('#phone').val(res.phone);
            $('#address').val(res.address);
            $('#last_donation_date').val(res.last_donation_date);
            $('#is_active').val(res.is_active);
            $('#title').text('Edit Blood Donor');
            $('#modal').modal('show');
        });
    }

    $('#form').submit(function(e) {
        e.preventDefault();
        let id = $('#id').val();
        let url = id ? "{{ url('admin/blood-donors') }}/" + id + "/update" : "{{ url('admin/blood-donors/store') }}";
        
        let btn = $('#btnSubmit');
        btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Saving...');

        $.ajax({
            url: url,
            type: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                $('#modal').modal('hide');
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
                    url: "{{ url('admin/blood-donors') }}/" + id + "/delete",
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