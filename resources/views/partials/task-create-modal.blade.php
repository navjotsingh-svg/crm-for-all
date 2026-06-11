@php
    $taskAssignableUsers = $taskAssignableUsers ?? collect();
    $defaultOwnerId = $defaultOwnerId ?? auth()->id();
    $canAssignOthers = $canAssignOthers ?? auth()->user()->canManageAllLeads();
    $storeRoute = $storeRoute ?? route('tasks.store');
    $redirectAfter = $redirectAfter ?? null;
    $reminderOptions = config('lead_tasks.reminder_options', []);
@endphp

<div class="modal fade crm-task-modal" id="createTaskModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width:520px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Create Task</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="createTaskForm">
                @csrf
                <div class="modal-body">
                    <p class="text-muted small mb-3" id="createTaskLeadSummary">Select leads from the list first.</p>
                    <div id="createTaskLeadIds"></div>

                    <div class="form-group">
                        <label for="task_subject">Subject <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="task_subject" name="subject" required maxlength="255" placeholder="e.g. Follow-up call">
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="task_due_date">Due date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="task_due_date" name="due_date" required value="{{ now()->format('Y-m-d') }}">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="task_due_time">Due time <span class="text-danger">*</span></label>
                            <input type="time" class="form-control" id="task_due_time" name="due_time" required value="{{ now()->addHour()->format('H:00') }}">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="task_priority">Priority</label>
                            <select class="form-control" id="task_priority" name="priority">
                                @foreach(config('lead_tasks.priorities') as $key => $label)
                                <option value="{{ $key }}" @selected($key === 'normal')>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="task_status">Status</label>
                            <select class="form-control" id="task_status" name="status">
                                @foreach(config('lead_tasks.statuses') as $key => $label)
                                @if($key !== 'completed')
                                <option value="{{ $key }}" @selected($key === 'not_started')>{{ $label }}</option>
                                @endif
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="task_user_id">Owner</label>
                        <select class="form-control" id="task_user_id" name="user_id" @disabled(! $canAssignOthers)>
                            @foreach($taskAssignableUsers as $u)
                            <option value="{{ $u->id }}" @selected($u->id == $defaultOwnerId)>{{ $u->name }}</option>
                            @endforeach
                        </select>
                        @unless($canAssignOthers)
                        <input type="hidden" name="user_id" value="{{ $defaultOwnerId }}">
                        @endunless
                    </div>

                    <div class="form-group mb-2">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="task_reminder_enabled" name="reminder_enabled" value="1" checked>
                            <label class="custom-control-label" for="task_reminder_enabled">Reminder</label>
                        </div>
                    </div>

                    <div class="form-group" id="taskReminderOptions">
                        <label for="task_reminder_minutes">Remind me</label>
                        <select class="form-control" id="task_reminder_minutes" name="reminder_minutes_before">
                            @foreach($reminderOptions as $minutes => $label)
                            <option value="{{ $minutes }}" @selected($minutes == config('lead_tasks.default_reminder_minutes', 10))>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-0">
                        <label for="task_description">Description</label>
                        <textarea class="form-control" id="task_description" name="description" rows="3" placeholder="Optional notes"></textarea>
                    </div>

                    <div class="alert alert-danger d-none mt-3 mb-0" id="createTaskError"></div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light border" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="createTaskSubmit" style="border-radius:10px;font-weight:600;">
                        <i class="fas fa-check mr-1"></i> Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
window.crmOpenCreateTaskModal = function (leadIds) {
    var modal = $('#createTaskModal');
    var ids = (leadIds || []).map(String);
    var container = document.getElementById('createTaskLeadIds');
    var summary = document.getElementById('createTaskLeadSummary');

    if (container) {
        container.innerHTML = '';
        ids.forEach(function (id) {
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'lead_ids[]';
            input.value = id;
            container.appendChild(input);
        });
    }

    if (summary) {
        summary.textContent = ids.length
            ? (ids.length + ' lead' + (ids.length === 1 ? '' : 's') + ' selected — one task per lead will be created.')
            : 'No leads selected — task will not be linked to a lead.';
    }

    modal.modal('show');
};

(function () {
    var form = document.getElementById('createTaskForm');
    if (!form) return;

    var storeUrl = @json($storeRoute);
    var redirectAfter = @json($redirectAfter);
    var token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    var reminderToggle = document.getElementById('task_reminder_enabled');
    var reminderOptions = document.getElementById('taskReminderOptions');
    var errorBox = document.getElementById('createTaskError');
    var submitBtn = document.getElementById('createTaskSubmit');

    function syncReminder() {
        if (!reminderOptions || !reminderToggle) return;
        reminderOptions.style.display = reminderToggle.checked ? '' : 'none';
    }
    reminderToggle?.addEventListener('change', syncReminder);
    syncReminder();

    document.querySelectorAll('.js-open-create-task').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var preset = btn.getAttribute('data-lead-ids');
            var ids = preset ? preset.split(',').filter(Boolean) : window.crmGetSelectedLeadIds?.() || [];
            window.crmOpenCreateTaskModal(ids);
        });
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (errorBox) errorBox.classList.add('d-none');

        var leadInputs = form.querySelectorAll('input[name="lead_ids[]"]');
        if (!leadInputs.length) {
            if (errorBox) {
                errorBox.textContent = 'Select at least one lead from the list.';
                errorBox.classList.remove('d-none');
            }
            return;
        }

        submitBtn.disabled = true;
        var body = new FormData(form);
        body.set('reminder_enabled', reminderToggle?.checked ? '1' : '0');

        fetch(storeUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: body
        })
        .then(function (r) {
            return r.json().then(function (data) {
                if (!r.ok) throw data;
                return data;
            });
        })
        .then(function () {
            $('#createTaskModal').modal('hide');
            if (redirectAfter) {
                window.location.href = redirectAfter;
            } else {
                window.location.reload();
            }
        })
        .catch(function (err) {
            var msg = err?.message || err?.errors?.lead_ids?.[0] || err?.errors?.subject?.[0] || 'Could not create task.';
            if (errorBox) {
                errorBox.textContent = msg;
                errorBox.classList.remove('d-none');
            }
        })
        .finally(function () {
            submitBtn.disabled = false;
        });
    });
})();
</script>
