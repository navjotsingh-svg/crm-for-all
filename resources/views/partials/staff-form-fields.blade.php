@php
    $staff = $staff ?? null;
    $staffTypes = config('staff.types', []);
    $selectedType = old('staff_type');
    if ($selectedType === null && $staff) {
        $selectedType = \App\Models\User::staffTypeFromRoleLevel($staff->role, $staff->staff_level);
    }
    $selectedType = $selectedType ?? config('staff.default_type', 'sales_agent');
    $selectedDescription = $staffTypes[$selectedType]['description'] ?? '';
@endphp

<div class="row">
    <div class="col-md-6 form-group mb-3">
        <label>Name *</label>
        <input name="name" class="form-control" value="{{ old('name', $staff->name ?? '') }}" required>
    </div>
    <div class="col-md-6 form-group mb-3">
        <label>Email *</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $staff->email ?? '') }}" required>
    </div>
    @include('partials.password-field-with-generate', [
        'fieldName' => 'password',
        'fieldId' => 'staff_password',
        'label' => 'Password',
        'staff' => $staff ?? null,
    ])
    <div class="col-md-12 form-group mb-3">
        <label>Staff type <span class="text-danger">*</span></label>
        <select name="staff_type" id="staffTypeSelect" class="form-control custom-select" required>
            @foreach($staffTypes as $key => $type)
            <option value="{{ $key }}"
                data-description="{{ $type['description'] ?? '' }}"
                @selected($selectedType === $key)>
                {{ $type['label'] ?? $key }}
            </option>
            @endforeach
        </select>
        <small class="text-muted d-block mt-2" id="staffTypeDescription">{{ $selectedDescription }}</small>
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

@once
<script>
document.getElementById('staffTypeSelect')?.addEventListener('change', function () {
    var option = this.options[this.selectedIndex];
    var desc = document.getElementById('staffTypeDescription');
    if (desc) {
        desc.textContent = option.getAttribute('data-description') || '';
    }
});
</script>
@endonce
