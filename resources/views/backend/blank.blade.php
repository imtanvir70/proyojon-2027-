@extends('backend.master')
@section('title','Demo Blade')

@section('css')


@endsection

@section('content')
<div class="card p-3 p-md-4 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bold mb-0">Demo Blade</h3>
                <small class="text-muted">Manage system roles</small>
            </div>

            <button class="btn btn-success"
                    data-bs-toggle="modal"
                    data-bs-target="#modal"
                    id="addBtn">
               <i class="fa-solid fa-plus fa-fade"></i> Add New
            </button>
        </div>
    </div>

    <div class="card p-3 p-md-4 table-card">
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered align-middles" style="width: 100%;">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Name</th>
                        <th width="100">Status</th>
                        <th>Created</th>
                        <th width="220" style="text-align: center">Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

<!-- MODAL -->
<div class="modal fade" id="modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">

            <div class="modal-header border-0">
                <h5 class="fw-bold mb-0" id="title">Add Designation</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <form id="form">
                    @csrf
                    <input type="hidden" id="id">

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" id="name" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select id="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <button class="btn btn-info w-100">
                        Save
                    </button>

                </form>

            </div>

        </div>
    </div>
</div>

@endsection


@section('js')

<script>
$(function () {

    $.ajaxSetup({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
    });

    // FIX: prevent reinitialise error
    if ($.fn.DataTable.isDataTable('table')) {
        $('table').DataTable().clear().destroy();
    }

    let table = $('table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "/designations",

        columns: [
            {data: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'name', name: 'name'},
            {data: 'status', name: 'status'},
            {data: 'created_at', name: 'created_at'},
            {data: 'action', orderable: false, searchable: false}
        ],
    });


});
</script>

@endsection
