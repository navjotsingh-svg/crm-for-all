<div class="modal fade" id="deleteStaffModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 shadow">
            <form method="POST" id="deleteStaffForm" action="">
                @csrf
                @method('DELETE')
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-user-minus text-danger mr-1"></i> Remove staff member</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">You are about to remove <strong id="deleteStaffName"></strong>.</p>
                    <p class="text-muted small mb-3">Their CRM data must be transferred to another team member before deletion.</p>

                    <div class="bg-light rounded p-3 mb-3 small" id="deleteStaffDataSummary" style="display:none;">
                        <div class="font-weight-bold mb-1">Data to transfer</div>
                        <ul class="mb-0 pl-3" id="deleteStaffDataList"></ul>
                    </div>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold" for="transfer_to">Transfer data to</label>
                        <select name="transfer_to" id="transfer_to" class="form-control" required>
                            <option value="">Select staff member…</option>
                            @foreach($staffMembers as $member)
                            <option value="{{ $member->id }}" data-name="{{ $member->name }}">{{ $member->name }} ({{ $member->email }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger"><i class="fas fa-trash mr-1"></i> Transfer &amp; remove</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('js')
<script>
(function () {
    const modal = $('#deleteStaffModal');
    const form = document.getElementById('deleteStaffForm');
    const nameEl = document.getElementById('deleteStaffName');
    const summary = document.getElementById('deleteStaffDataSummary');
    const list = document.getElementById('deleteStaffDataList');
    const select = document.getElementById('transfer_to');
    const staffData = @json($staffDataCounts ?? []);

    document.querySelectorAll('.btn-delete-staff').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const staffId = btn.dataset.staffId;
            const staffName = btn.dataset.staffName;
            const destroyUrl = btn.dataset.destroyUrl;

            nameEl.textContent = staffName;
            form.action = destroyUrl;

            Array.from(select.options).forEach(function (opt) {
                opt.hidden = opt.value === staffId;
            });
            select.value = '';

            const counts = staffData[staffId] || {};
            const labels = { leads: 'Leads', tasks: 'Tasks', follow_ups: 'Follow-ups', calls: 'Calls', visits: 'Site visits', notes: 'Notes', attachments: 'Attachments', activity_logs: 'Activity logs' };
            list.innerHTML = '';
            let hasData = false;
            Object.keys(labels).forEach(function (key) {
                if ((counts[key] || 0) > 0) {
                    hasData = true;
                    const li = document.createElement('li');
                    li.textContent = labels[key] + ': ' + counts[key];
                    list.appendChild(li);
                }
            });
            summary.style.display = hasData ? 'block' : 'none';

            modal.modal('show');
        });
    });
})();
</script>
@endpush
