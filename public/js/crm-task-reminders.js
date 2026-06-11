(function () {
    if (!document.querySelector('meta[name="csrf-token"]')) return;

    var shownIds = {};
    var pollMs = 60000;

    function token() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    }

    function removePopup(id) {
        var el = document.getElementById('crm-reminder-' + id);
        if (el) el.remove();
        delete shownIds[id];
    }

    function showReminder(item) {
        if (shownIds[item.id]) return;
        shownIds[item.id] = true;

        var popup = document.createElement('div');
        popup.className = 'crm-reminder-popup';
        popup.id = 'crm-reminder-' + item.id;
        popup.innerHTML =
            '<div class="d-flex justify-content-between align-items-start mb-1">' +
            '<h4><i class="fas fa-bell text-warning mr-1"></i> Task reminder</h4>' +
            '<button type="button" class="close js-reminder-dismiss" data-id="' + item.id + '"><span>&times;</span></button>' +
            '</div>' +
            '<div class="meta"><strong>' + escapeHtml(item.subject) + '</strong>' +
            (item.lead_name ? '<br>Lead: ' + escapeHtml(item.lead_name) : '') +
            '<br>Due: ' + escapeHtml(item.due_at) + '</div>' +
            '<div class="d-flex flex-wrap gap-2">' +
            (item.lead_url ? '<a href="' + item.lead_url + '" class="btn btn-sm btn-primary">Open lead</a>' : '') +
            '<a href="' + item.tasks_url + '" class="btn btn-sm btn-outline-secondary">All tasks</a>' +
            '<button type="button" class="btn btn-sm btn-link js-reminder-dismiss" data-id="' + item.id + '">Dismiss</button>' +
            '</div>';

        document.body.appendChild(popup);

        popup.querySelectorAll('.js-reminder-dismiss').forEach(function (btn) {
            btn.addEventListener('click', function () {
                ackReminder(item.id);
            });
        });
    }

    function escapeHtml(str) {
        var d = document.createElement('div');
        d.textContent = str || '';
        return d.innerHTML;
    }

    function ackReminder(id) {
        fetch('/tasks/' + id + '/reminders/ack', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token(),
                'X-Requested-With': 'XMLHttpRequest'
            }
        }).finally(function () {
            removePopup(id);
        });
    }

    function poll() {
        fetch('/tasks/reminders/pending', {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.ok ? r.json() : { reminders: [] }; })
        .then(function (data) {
            (data.reminders || []).forEach(showReminder);
        })
        .catch(function () {});
    }

    poll();
    setInterval(poll, pollMs);
    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) poll();
    });
})();
