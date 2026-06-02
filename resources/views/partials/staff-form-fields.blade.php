<div class="row">
    <div class="col-md-6 form-group mb-3">
        <label>Name *</label>
        <input name="name" class="form-control" value="{{ old('name', $staff->name ?? '') }}" required>
    </div>
    <div class="col-md-6 form-group mb-3">
        <label>Email *</label>
        <input name="email" type="email" class="form-control" value="{{ old('email', $staff->email ?? '') }}" required>
    </div>
    @include('partials.password-field-with-generate', [
        'fieldName' => 'password',
        'fieldId' => 'staff_password',
        'label' => 'Password',
        'staff' => $staff ?? null,
    ])
    <div class="col-md-6 form-group mb-3">
        <label>Role</label>
        <select name="role" class="form-control custom-select" required>
            <option value="staff" @selected(old('role', $staff->role ?? 'staff') === 'staff')>Sales Executive</option>
            <option value="sales_manager" @selected(old('role', $staff->role ?? 'staff') === 'sales_manager')>Sales Manager (manage all leads)</option>
        </select>
    </div>
    <div class="col-md-6 form-group mb-3">
        <label>Permission level</label>
        <select name="staff_level" class="form-control custom-select">
            @foreach(config('staff.levels', []) as $key => $label)
            <option value="{{ $key }}" @selected(old('staff_level', $staff->staff_level ?? config('staff.default_level', 'agent')) === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <small class="text-muted">Senior staff can view and assign all company leads.</small>
    </div>
    @if(isset($staff))
    <div class="col-md-6 form-group mb-3 d-flex align-items-end">
        <div class="form-check">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" @checked(old('is_active', $staff->is_active))>
            <label class="form-check-label" for="is_active">Active</label>
        </div>
    </div>
    @endif
</div>
