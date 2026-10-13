@extends('backend.master')
@section('title', 'Role & User Management')

@section('css')
<style>
    .role-card { border-radius: 12px; transition: 0.3s; border: 1px solid var(--bs-border-color);  }
    .role-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
    .module-box { border: 1px solid var(--bs-border-color); border-radius: 12px; padding: 18px; margin-bottom: 15px;  }
    .form-switch .form-check-input { width: 2.5em; height: 1.25em; cursor: pointer; }
    .nav-tabs .nav-link { font-weight: 600; color: inherit; opacity: 0.6; border: none; padding: 12px 25px; transition: 0.3s; }
    .nav-tabs .nav-link.active { opacity: 1; border-bottom: 3px solid var(--bs-primary);  color: var(--bs-primary); }
    .transition-box { transition: all 0.3s ease-in-out; }
    .form-control, .form-select { border-radius: 8px; padding: 0.75rem 1rem; border: 1px solid var(--bs-border-color);  color: inherit; }
    .form-control:focus, .form-select:focus { box-shadow: 0 0 0 0.25rem rgba(var(--bs-primary-rgb), 0.15); border-color: var(--bs-primary); }
    .custom-label { font-size: 0.85rem; font-weight: 700; opacity: 0.7; margin-bottom: 0.4rem; text-transform: uppercase; letter-spacing: 0.5px; }
    .modal-content { border-radius: 16px; background-color: var(--bs-body-bg); color: var(--bs-body-color); }
</style>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Access Management</h3>
</div>

<ul class="nav nav-tabs mb-4 border-bottom" id="managementTabs" role="tablist">
    @if(hasPermission('roles.index'))
    <li class="nav-item" role="presentation">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#roles-tab-pane" type="button" role="tab">
            <i class="fa-solid fa-user-shield me-2"></i>Roles & Permissions
        </button>
    </li>
    @endif
    @if(hasPermission('users.store') || hasPermission('users.update') || hasPermission('users.delete'))
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ !hasPermission('roles.index') ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#users-tab-pane" type="button" role="tab">
            <i class="fa-solid fa-users me-2"></i>User Management
        </button>
    </li>
    @endif
</ul>

<div class="tab-content" id="managementTabsContent">
    @if(hasPermission('roles.index'))
    <div class="tab-pane fade show active" id="roles-tab-pane" role="tabpanel" tabindex="0">
        <div class="d-flex justify-content-end mb-4">
            @if(hasPermission('roles.sync'))
            <button class="btn btn-warning shadow-sm px-4 py-2 fw-bold me-2" id="syncBtn" style="border-radius: 8px;">
                <i class="fa-solid fa-rotate me-2"></i> Sync Routes
            </button>
            @endif
            @if(hasPermission('roles.store'))
            <button class="btn btn-primary px-4 py-2" data-bs-toggle="modal" data-bs-target="#addRoleModal" style="border-radius: 8px;">
                <i class="fa-solid fa-plus me-1"></i> Add New Role
            </button>
            @endif
        </div>

        <div class="row g-4">
            @foreach($roles as $role)
            <div class="col-md-4">
                <div class="card p-3 p-md-4 table-card shadow-sm role-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0 text-primary">{{ $role->name }}</h5>
                        @if($role->id != 1)
                        @if(hasPermission('roles.update') || hasPermission('roles.delete'))
                        <div class="dropdown">
                            <button class="btn btn-sm btn-light border-0 shadow-none" type="button" data-bs-toggle="dropdown">
                                <i class="fa-solid fa-ellipsis-vertical px-2"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm" style="border-radius: 8px;">
                                @if(hasPermission('roles.update'))
                                <li>
                                    <button class="dropdown-item py-2 editRoleBtn" data-id="{{ $role->id }}" data-name="{{ $role->name }}">
                                        <i class="fa-solid fa-pen me-2 text-secondary"></i> Edit Name
                                    </button>
                                </li>
                                @endif
                                @if(hasPermission('roles.delete'))
                                <li>
                                    <button class="dropdown-item py-2 text-danger deleteRoleBtn" data-id="{{ $role->id }}">
                                        <i class="fa-solid fa-trash me-2"></i> Delete Role
                                    </button>
                                </li>
                                @endif
                            </ul>
                        </div>
                        @endif
                        @else
                        <span class="badge bg-success px-3 py-2" style="border-radius: 8px;">Super Admin</span>
                        @endif
                    </div>
                    @if($role->id != 1)
                    @if(hasPermission('roles.permissions.update'))
                    <button class="btn btn-sm btn-outline-primary fw-bold w-100 py-2 permissionBtn" data-id="{{ $role->id }}" data-name="{{ $role->name }}" data-type="role" style="border-radius: 8px;">
                        <i class="fa-solid fa-shield-halved me-1"></i> Manage Permissions
                    </button>
                    @endif
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if(hasPermission('users.store') || hasPermission('users.update') || hasPermission('users.delete'))
    <div class="tab-pane fade {{ !hasPermission('roles.index') ? 'show active' : '' }}" id="users-tab-pane" role="tabpanel" tabindex="0">
        <div class="d-flex justify-content-end mb-4">
            @if(hasPermission('users.store'))
            <button class="btn btn-primary px-4 py-2" data-bs-toggle="modal" data-bs-target="#addUserModal" style="border-radius: 8px;">
                <i class="fa-solid fa-user-plus me-1"></i> Add New User
            </button>
            @endif
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 15px; border: 1px solid var(--bs-border-color) !important;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="border-bottom px-4 py-3 text-uppercase" style="font-size: 0.85rem; opacity: 0.7;">Name</th>
                                <th class="border-bottom py-3 text-uppercase" style="font-size: 0.85rem; opacity: 0.7;">Email</th>
                                <th class="border-bottom py-3 text-uppercase" style="font-size: 0.85rem; opacity: 0.7;">Role</th>
                                <th class="border-bottom px-4 py-3 text-end text-uppercase" style="font-size: 0.85rem; opacity: 0.7;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td class="px-4 py-3 fw-semibold">{{ $user->name }}</td>
                                <td class="py-3" style="opacity: 0.8;">{{ $user->email }}</td>
                                <td class="py-3">
                                    <span class="badge bg-info text-dark px-3 py-2" style="border-radius: 6px;">{{ $user->role_name ?? 'Custom' }}</span>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    @if($user->id != 1)
                                    @if(hasPermission('users.permissions.update'))
                                    <button class="btn btn-sm btn-outline-primary fw-bold me-1 permissionBtn" data-id="{{ $user->id }}" data-name="{{ $user->name }}" data-type="user" style="border-radius: 6px;">
                                        <i class="fa-solid fa-user-lock"></i> Custom Access
                                    </button>
                                    @endif
                                    @if(hasPermission('users.update'))
                                    <button class="btn btn-sm btn-outline-secondary fw-bold me-1 editUserBtn" data-id="{{ $user->id }}" style="border-radius: 6px;">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    @endif
                                    @if(hasPermission('users.delete'))
                                    <button class="btn btn-sm btn-outline-danger fw-bold deleteUserBtn" data-id="{{ $user->id }}" style="border-radius: 6px;">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                    @endif
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<div class="modal fade" id="addRoleModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header border-bottom">
                <h5 class="fw-bold mb-0">Create Role & Assign Permissions</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 p-md-5">
                <form id="createRoleForm">
                    @csrf
                    <div class="mb-5">
                        <label class="custom-label">Role Name</label>
                        <input type="text" name="name" class="form-control form-control-lg shadow-sm" placeholder="e.g. Sales Manager" required>
                    </div>

                    <div class="form-check mb-4 p-3 rounded" style="border: 1px solid var(--bs-border-color);">
                        <input class="form-check-input ms-1 mt-1" type="checkbox" id="checkAllCreate" style="cursor: pointer; width: 1.5em; height: 1.5em;">
                        <label class="form-check-label fw-bold ms-3" for="checkAllCreate" style="cursor: pointer; font-size: 1.1rem;">
                            Select All Permissions
                        </label>
                    </div>

                    <div class="row g-4">
                        @foreach($modules as $moduleName => $routes)
                        <div class="col-md-6 col-lg-4">
                            <div class="module-box h-100">
                                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                                    <h6 class="fw-bold mb-0 text-primary">{{ $moduleName }}</h6>
                                    <div class="form-check m-0">
                                        <input class="form-check-input group-check-create shadow-none" type="checkbox" data-module="{{ \Illuminate\Support\Str::slug($moduleName) }}" style="cursor: pointer; width: 1.3em; height: 1.3em;">
                                    </div>
                                </div>
                                @foreach($routes as $route)
                                @php $routeName = is_object($route) ? $route->route_name : $route; @endphp
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input perm-checkbox-create" type="checkbox" name="permissions[]" value="{{ $routeName }}" id="create_route_{{ str_replace('.', '_', $routeName) }}" data-module="{{ \Illuminate\Support\Str::slug($moduleName) }}">
                                    <label class="form-check-label ms-2" for="create_route_{{ str_replace('.', '_', $routeName) }}">
                                        {{ ucwords(str_replace(['.', 'index', 'store'], [' ', 'View', 'Create'], $routeName)) }}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                </form>
            </div>
            <div class="modal-footer border-top">
                <button type="submit" form="createRoleForm" class="btn btn-primary px-5 py-2 fw-bold ajax-btn" style="border-radius: 8px;">Save Role</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editRoleModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header border-bottom">
                <h5 class="fw-bold mb-0">Edit Role Name</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="editRoleForm">
                    @csrf
                    <input type="hidden" name="role_id" id="edit_role_id">
                    <div class="mb-3">
                        <label class="custom-label">Role Name</label>
                        <input type="text" name="name" id="edit_role_name" class="form-control" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-top">
                <button type="submit" form="editRoleForm" class="btn btn-primary w-100 py-2 fw-bold ajax-btn" style="border-radius: 8px;">Update Role</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addUserModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header border-bottom">
                <h5 class="fw-bold mb-0">Create New User</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 p-md-5">
                <form id="createUserForm">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6 transition-box">
                            <label class="custom-label">Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. John Doe" required>
                        </div>
                        <div class="col-md-6 transition-box">
                            <label class="custom-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="e.g. john@example.com" required>
                        </div>
                        
                        <div class="col-md-6 transition-box" id="passwordBox">
                            <label class="custom-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                        
                        <div class="col-md-6 transition-box" id="roleSelectBox">
                            <label class="custom-label">Assign Role</label>
                            <select name="role_id" id="role_id_input" class="form-select" required>
                                <option value="" selected disabled>-- Select a Role --</option>
                                @foreach($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="my-5 border-bottom"></div>

                    <div class="form-check form-switch mb-4 p-3 rounded" style="border: 1px solid var(--bs-border-color);">
                        <input class="form-check-input ms-1 mt-1" type="checkbox" id="enableCustomAccess" style="cursor: pointer; width: 2.5em; height: 1.25em;">
                        <label class="form-check-label fw-bold ms-3 mt-1 text-primary" for="enableCustomAccess" style="cursor: pointer; font-size: 1.1rem;">
                            Assign Custom Access for this User
                        </label>
                    </div>

                    <div class="d-none" id="customAccessSection">
                        <div class="form-check mb-4">
                            <input class="form-check-input mt-1" type="checkbox" id="checkAllUserCreate" style="cursor: pointer; width: 1.5em; height: 1.5em;">
                            <label class="form-check-label fw-bold ms-2 mt-1" for="checkAllUserCreate" style="cursor: pointer;">
                                Select All Permissions
                            </label>
                        </div>

                        <div class="row g-4">
                            @foreach($modules as $moduleName => $routes)
                            <div class="col-md-6 col-lg-4">
                                <div class="module-box h-100">
                                    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                                        <h6 class="fw-bold mb-0 text-primary">{{ $moduleName }}</h6>
                                        <div class="form-check m-0">
                                            <input class="form-check-input group-check-user-create shadow-none" type="checkbox" data-module="{{ \Illuminate\Support\Str::slug($moduleName) }}" style="cursor: pointer; width: 1.3em; height: 1.3em;">
                                        </div>
                                    </div>
                                    @foreach($routes as $route)
                                    @php $routeName = is_object($route) ? $route->route_name : $route; @endphp
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input perm-checkbox-user-create" type="checkbox" name="permissions[]" value="{{ $routeName }}" id="user_create_route_{{ str_replace('.', '_', $routeName) }}" data-module="{{ \Illuminate\Support\Str::slug($moduleName) }}">
                                        <label class="form-check-label ms-2" for="user_create_route_{{ str_replace('.', '_', $routeName) }}">
                                            {{ ucwords(str_replace(['.', 'index', 'store'], [' ', 'View', 'Create'], $routeName)) }}
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-top">
                <button type="submit" form="createUserForm" class="btn btn-primary px-5 py-2 fw-bold ajax-btn" style="border-radius: 8px;">Save User</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editUserModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header border-bottom">
                <h5 class="fw-bold mb-0">Edit User</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 p-md-5">
                <form id="editUserForm">
                    @csrf
                    <input type="hidden" name="user_id" id="edit_user_id_field">
                    <div class="mb-4">
                        <label class="custom-label">Full Name</label>
                        <input type="text" name="name" id="edit_name" class="form-control" placeholder="e.g. John Doe" required>
                    </div>
                    <div class="mb-4">
                        <label class="custom-label">Email Address</label>
                        <input type="email" name="email" id="edit_email" class="form-control" placeholder="e.g. john@example.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="custom-label">Password <span style="opacity: 0.6; text-transform: none;">(Leave blank to keep current)</span></label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••">
                    </div>
                    <div class="mb-4">
                        <label class="custom-label">Role</label>
                        <select name="role_id" id="edit_role_id" class="form-select">
                            <option value="">-- Select a Role --</option>
                            @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-top">
                <button type="submit" form="editUserForm" class="btn btn-primary w-100 py-2 fw-bold ajax-btn" style="border-radius: 8px;">Update User</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="permissionModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header border-bottom">
                <h5 class="fw-bold mb-0">Update Permissions: <span id="targetNameDisplay" class="text-primary"></span></h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 p-md-5">
                <form id="permissionForm">
                    @csrf
                    <input type="hidden" name="target_id" id="perm_target_id">
                    <input type="hidden" name="target_type" id="perm_target_type">
                    
                    <div class="alert alert-info d-none mb-4" id="userPermWarning" style="border-radius: 8px; border: 1px solid var(--bs-info-border-subtle);">
                        <i class="fa-solid fa-circle-info me-2"></i> Saving permissions here will create <b>User-Specific Access</b> that overrides their default Role permissions.
                    </div>

                    <div class="form-check mb-4 p-3 rounded" style="border: 1px solid var(--bs-border-color);">
                        <input class="form-check-input ms-1 mt-1" type="checkbox" id="checkAllEdit" style="cursor: pointer; width: 1.5em; height: 1.5em;">
                        <label class="form-check-label fw-bold ms-3" for="checkAllEdit" style="cursor: pointer; font-size: 1.1rem;">
                            Select All Permissions
                        </label>
                    </div>
                    
                    <div class="row g-4">
                        @foreach($modules as $moduleName => $routes)
                        <div class="col-md-6 col-lg-4">
                            <div class="module-box h-100">
                                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                                    <h6 class="fw-bold mb-0 text-primary">{{ $moduleName }}</h6>
                                    <div class="form-check m-0">
                                        <input class="form-check-input group-check-edit shadow-none" type="checkbox" data-module="{{ \Illuminate\Support\Str::slug($moduleName) }}" style="cursor: pointer; width: 1.3em; height: 1.3em;">
                                    </div>
                                </div>
                                @foreach($routes as $route)
                                @php $routeName = is_object($route) ? $route->route_name : $route; @endphp
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input perm-checkbox-edit" type="checkbox" name="permissions[]" value="{{ $routeName }}" id="edit_route_{{ str_replace('.', '_', $routeName) }}" data-module="{{ \Illuminate\Support\Str::slug($moduleName) }}">
                                    <label class="form-check-label ms-2" for="edit_route_{{ str_replace('.', '_', $routeName) }}">
                                        {{ ucwords(str_replace(['.', 'index', 'store'], [' ', 'View', 'Create'], $routeName)) }}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                </form>
            </div>
            <div class="modal-footer border-top">
                <button type="submit" form="permissionForm" class="btn btn-primary px-5 py-2 fw-bold ajax-btn" style="border-radius: 8px;">Update Permissions</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(document).ready(function() {
    
    function refreshContent() {
        $('#managementTabsContent').load(location.href + " #managementTabsContent > *");
    }

    function submitAjaxForm(formId, url, method = 'POST') {
        $(formId).on('submit', function(e) {
            e.preventDefault();
            let form = $(this);
            let btn = form.closest('.modal').find('.ajax-btn');
            let originalHtml = btn.html();
            btn.html('<i class="fa-solid fa-spinner fa-spin me-2"></i> Processing...').prop('disabled', true);

            $.ajax({
                url: url,
                type: method,
                data: form.serialize(),
                success: function(res) {
                    if(res.status == 200) {
                        form.closest('.modal').modal('hide');
                        $('.modal-backdrop').remove();
                        $('body').removeClass('modal-open').css('padding-right', '');
                        form[0].reset();
                        
                        refreshContent();

                        Swal.fire({
                            icon: 'success', title: 'Success!', text: res.message, timer: 1500, showConfirmButton: false
                        });
                    } else {
                        Swal.fire('Error', res.message, 'error');
                    }
                    btn.html(originalHtml).prop('disabled', false);
                },
                error: function() {
                    Swal.fire('Error', 'Something went wrong!', 'error');
                    btn.html(originalHtml).prop('disabled', false);
                }
            });
        });
    }

    submitAjaxForm('#createRoleForm', "{{ route('roles.store') }}");
    submitAjaxForm('#editRoleForm', "{{ route('roles.update') }}");
    submitAjaxForm('#createUserForm', "{{ route('users.store') }}");
    submitAjaxForm('#editUserForm', "{{ route('users.update') }}");

    $('#permissionForm').on('submit', function(e) {
        e.preventDefault();
        let form = $(this);
        let targetType = $('#perm_target_type').val();
        let url = targetType === 'user' ? "{{ route('users.permissions.update') }}" : "{{ route('roles.permissions.update') }}";
        
        let btn = form.closest('.modal').find('.ajax-btn');
        let originalHtml = btn.html();
        btn.html('<i class="fa-solid fa-spinner fa-spin me-2"></i> Updating...').prop('disabled', true);

        $.ajax({
            url: url,
            type: "POST",
            data: form.serialize(),
            success: function(res) {
                form.closest('.modal').modal('hide');
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open').css('padding-right', '');
                
                refreshContent();

                Swal.fire({
                    icon: 'success', title: 'Updated!', text: res.message, timer: 1500, showConfirmButton: false
                });
                btn.html(originalHtml).prop('disabled', false);
            },
            error: function() {
                Swal.fire('Error', 'Something went wrong!', 'error');
                btn.html(originalHtml).prop('disabled', false);
            }
        });
    });

    $(document).on('click', '.editRoleBtn', function() {
        $('#edit_role_id').val($(this).data('id'));
        $('#edit_role_name').val($(this).data('name'));
        $('#editRoleModal').modal('show');
    });

    $(document).on('click', '.permissionBtn', function() {
        let targetId = $(this).data('id');
        let targetName = $(this).data('name');
        let targetType = $(this).data('type'); 
        
        $('#perm_target_id').val(targetId);
        $('#perm_target_type').val(targetType);
        $('#targetNameDisplay').text(targetName + (targetType === 'user' ? ' (Individual)' : ''));
        
        $('.perm-checkbox-edit, .group-check-edit, #checkAllEdit').prop('checked', false);

        var fetchUrl = targetType === 'user' ? "{{ url('users/permissions') }}/" + targetId : "{{ url('roles/permissions') }}/" + targetId;

        if(targetType === 'user') {
            $('#userPermWarning').removeClass('d-none');
        } else {
            $('#userPermWarning').addClass('d-none');
        }

        $.get(fetchUrl, function(data) {
            data.forEach(function(route) {
                $('#edit_route_' + route.replace(/\./g, '_')).prop('checked', true);
            });
            
            if ($('.perm-checkbox-edit:checked').length === $('.perm-checkbox-edit').length && $('.perm-checkbox-edit').length > 0) {
                $('#checkAllEdit').prop('checked', true);
            }

            $('.group-check-edit').each(function() {
                let module = $(this).data('module');
                let total = $('.perm-checkbox-edit[data-module="' + module + '"]').length;
                let checked = $('.perm-checkbox-edit[data-module="' + module + '"]:checked').length;
                if(total > 0 && total === checked) {
                    $(this).prop('checked', true);
                }
            });
            
            $('#permissionModal').modal('show');
        });
    });

    $(document).on('click', '.editUserBtn', function() {
        let id = $(this).data('id');
        $.get("{{ url('users/edit') }}/" + id, function(data) {
            $('#edit_user_id_field').val(data.id);
            $('#edit_name').val(data.name);
            $('#edit_email').val(data.email);
            $('#edit_role_id').val(data.role_id);
            $('#editUserModal').modal('show');
        });
    });

    $(document).on('click', '.deleteRoleBtn', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            text: "Users with this role will lose their access!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post("{{ route('roles.delete') }}", { _token: "{{ csrf_token() }}", role_id: id }, function(res) {
                    if(res.status == 200) {
                        refreshContent();
                        Swal.fire({ icon: 'success', title: 'Deleted!', text: res.message, timer: 1500, showConfirmButton: false });
                    } else {
                        Swal.fire('Error', res.message, 'error');
                    }
                });
            }
        });
    });

    $(document).on('click', '.deleteUserBtn', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            text: "This user and their permissions will be deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post("{{ route('users.delete') }}", { _token: "{{ csrf_token() }}", user_id: id }, function(res) {
                    refreshContent();
                    Swal.fire({ icon: 'success', title: 'Deleted!', text: res.message, timer: 1500, showConfirmButton: false });
                });
            }
        });
    });

    $(document).on('click', '#syncBtn', function() {
        let btn = $(this);
        let originalHtml = btn.html();
        btn.html('<i class="fa-solid fa-spinner fa-spin me-2"></i> Syncing...').prop('disabled', true);

        $.post("{{ route('roles.sync') }}", { _token: "{{ csrf_token() }}" }, function(res) {
            refreshContent();
            Swal.fire({ icon: 'success', title: 'Synced!', text: res.message, timer: 1500, showConfirmButton: false });
        }).fail(function() {
            Swal.fire('Error', 'Something went wrong.', 'error');
            btn.html(originalHtml).prop('disabled', false);
        });
    });

    $('#checkAllCreate').change(function() {
        $('.perm-checkbox-create').prop('checked', $(this).prop('checked'));
        $('.group-check-create').prop('checked', $(this).prop('checked'));
    });

    $('.group-check-create').change(function() {
        let module = $(this).data('module');
        $('.perm-checkbox-create[data-module="' + module + '"]').prop('checked', $(this).prop('checked'));
    });

    $('#enableCustomAccess').change(function() {
        if($(this).is(':checked')) {
            $('#customAccessSection').removeClass('d-none');
            $('#roleSelectBox').addClass('d-none');
            $('#role_id_input').removeAttr('required').val('');
        } else {
            $('#customAccessSection').addClass('d-none');
            $('#roleSelectBox').removeClass('d-none');
            $('#role_id_input').attr('required', true);
            $('.perm-checkbox-user-create, .group-check-user-create, #checkAllUserCreate').prop('checked', false);
        }
    });

    $('#checkAllUserCreate').change(function() {
        $('.perm-checkbox-user-create').prop('checked', $(this).prop('checked'));
        $('.group-check-user-create').prop('checked', $(this).prop('checked'));
    });

    $('.group-check-user-create').change(function() {
        let module = $(this).data('module');
        $('.perm-checkbox-user-create[data-module="' + module + '"]').prop('checked', $(this).prop('checked'));
    });

    $('#checkAllEdit').change(function() {
        $('.perm-checkbox-edit').prop('checked', $(this).prop('checked'));
        $('.group-check-edit').prop('checked', $(this).prop('checked'));
    });

    $('.group-check-edit').change(function() {
        let module = $(this).data('module');
        $('.perm-checkbox-edit[data-module="' + module + '"]').prop('checked', $(this).prop('checked'));
    });
});
</script>
@endsection