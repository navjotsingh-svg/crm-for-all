@include('partials.lead-form-styles')

<form method="POST" action="{{ $updateRoute }}" class="crm-lead-drawer-form" id="leadEditDrawerForm">
    @csrf
    @method('PUT')
    <input type="hidden" name="from_drawer" value="1">

    <div id="leadEditDrawerErrors" class="alert alert-danger d-none mb-3"></div>

    @include('partials.lead-form', [
        'lead' => $lead,
        'isAdmin' => $isAdmin,
        'dataPool' => $dataPool ?? false,
        'users' => $users,
        'projects' => $projects,
        'statuses' => $statuses,
        'sources' => $sources,
        'stages' => $stages,
        'propertyTypes' => $propertyTypes,
        'stateOptions' => $stateOptions,
        'budgetOptions' => $budgetOptions,
        'hideFollowUp' => true,
        'canManageLeads' => $canManageLeads,
        'canConvertLeads' => $canConvertLeads ?? false,
    ])

    <div class="crm-drawer-form-footer">
        <p class="text-muted small mb-0">Updated {{ $lead->updated_at->diffForHumans() }}</p>
        <div class="crm-drawer-form-btns">
            <button type="button" class="btn btn-light border js-lead-drawer-close">Cancel</button>
            <button type="submit" class="btn btn-primary" id="leadEditDrawerSubmit">
                <i class="fas fa-save mr-1"></i> Save
            </button>
        </div>
    </div>
</form>
