@php
    $columnCatalog = $columnCatalog ?? [];
    $listColumns = $listColumns ?? [];
    $activeColumnKeys = collect($listColumns)->pluck('key')->all();
    $columnsSaveRoute = $columnsSaveRoute ?? route('leads.list-columns.update');
    $columnsResetRoute = $columnsResetRoute ?? route('leads.list-columns.reset');
    $catalogByKey = collect($columnCatalog)->keyBy('key');
    $orderedPickerColumns = collect($activeColumnKeys)
        ->map(fn ($key) => $catalogByKey->get($key))
        ->filter()
        ->merge($catalogByKey->except($activeColumnKeys)->values())
        ->values()
        ->all();
@endphp

<button type="button" class="btn btn-sm btn-link text-secondary crm-columns-btn px-2" data-toggle="modal" data-target="#leadColumnsModal" title="Choose columns">
    <i class="fas fa-columns mr-1"></i> Columns
</button>

<div class="modal fade" id="leadColumnsModal" tabindex="-1" role="dialog" aria-labelledby="leadColumnsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width:480px;">
        <div class="modal-content crm-columns-modal">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title font-weight-bold" id="leadColumnsModalLabel">Manage columns</h5>
                    <p class="text-muted small mb-0">Choose which fields appear in your leads list. Drag to reorder.</p>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body pt-3">
                <ul class="crm-columns-list" id="leadColumnsList">
                    @foreach($orderedPickerColumns as $col)
                    @php
                        $isActive = in_array($col['key'], $activeColumnKeys, true);
                        $isRequired = ! empty($col['required']);
                    @endphp
                    <li class="crm-columns-item {{ $isActive ? 'is-active' : '' }}"
                        data-key="{{ $col['key'] }}"
                        draggable="{{ $isActive && ! $isRequired ? 'true' : 'false' }}">
                        <span class="crm-columns-drag" title="Drag to reorder">
                            <i class="fas fa-grip-vertical"></i>
                        </span>
                        <label class="crm-columns-check mb-0">
                            <input type="checkbox"
                                class="js-column-toggle"
                                value="{{ $col['key'] }}"
                                {{ $isActive ? 'checked' : '' }}
                                {{ $isRequired ? 'disabled checked' : '' }}>
                            <span>{{ $col['label'] }}</span>
                            @if($isRequired)
                            <small class="text-muted ml-1">(required)</small>
                            @endif
                        </label>
                    </li>
                    @endforeach
                </ul>
                <div class="crm-columns-alert alert d-none mt-3 mb-0" role="alert"></div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-link text-muted js-columns-reset">Reset to default</button>
                <button type="button" class="btn btn-light border" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary js-columns-save" style="border-radius:10px;font-weight:600;">
                    <i class="fas fa-check mr-1"></i> Save layout
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.crm-columns-btn {
    border-radius: 4px;
    font-weight: 500;
    font-size: 0.8125rem;
    text-decoration: none !important;
}
.crm-columns-btn:hover {
    color: #111827 !important;
    background: #f3f4f6;
}
.crm-columns-modal {
    border-radius: 16px;
    border: none;
    box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
}
.crm-columns-list {
    list-style: none;
    margin: 0;
    padding: 0;
    max-height: 420px;
    overflow-y: auto;
}
.crm-columns-item {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    padding: 0.65rem 0.75rem;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    margin-bottom: 0.5rem;
    background: #f8fafc;
    transition: background 0.15s, opacity 0.15s, border-color 0.15s;
}
.crm-columns-item.is-active {
    background: #fff;
    border-color: #bfdbfe;
}
.crm-columns-item:not(.is-active) {
    opacity: 0.72;
}
.crm-columns-item.is-dragging {
    opacity: 0.45;
}
.crm-columns-item.is-drag-over {
    border-color: #3b82f6;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.15);
}
.crm-columns-drag {
    color: #94a3b8;
    cursor: grab;
    width: 18px;
    text-align: center;
    flex-shrink: 0;
}
.crm-columns-item:not(.is-active) .crm-columns-drag {
    visibility: hidden;
}
.crm-columns-check {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex: 1;
    cursor: pointer;
    font-size: 0.9rem;
    font-weight: 500;
    color: #0f172a;
}
.crm-columns-check input {
    width: 1rem;
    height: 1rem;
    accent-color: #2563eb;
}
.crm-list-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 0.5rem;
}
.crm-list-toolbar-actions {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
</style>

<script>
(function () {
    var list = document.getElementById('leadColumnsList');
    var modal = document.getElementById('leadColumnsModal');
    if (!list || !modal) return;

    var saveUrl = @json($columnsSaveRoute);
    var resetUrl = @json($columnsResetRoute);
    var token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    var alertBox = modal.querySelector('.crm-columns-alert');
    var dragKey = null;

    function showAlert(message, type) {
        if (!alertBox) return;
        alertBox.textContent = message;
        alertBox.className = 'crm-columns-alert alert mt-3 mb-0 alert-' + (type || 'danger');
        alertBox.classList.remove('d-none');
    }

    function hideAlert() {
        if (!alertBox) return;
        alertBox.classList.add('d-none');
    }

    function activeItems() {
        return Array.from(list.querySelectorAll('.crm-columns-item.is-active'));
    }

    function selectedKeys() {
        return activeItems().map(function (item) {
            return item.getAttribute('data-key');
        });
    }

    function syncItemState(item) {
        var checkbox = item.querySelector('.js-column-toggle');
        var active = checkbox && checkbox.checked;
        item.classList.toggle('is-active', active);
        item.setAttribute('draggable', active && !checkbox.disabled ? 'true' : 'false');
    }

    list.querySelectorAll('.js-column-toggle').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            var item = checkbox.closest('.crm-columns-item');
            if (!item) return;
            syncItemState(item);
            hideAlert();
        });
    });

    list.addEventListener('dragstart', function (e) {
        var item = e.target.closest('.crm-columns-item');
        if (!item || item.getAttribute('draggable') !== 'true') {
            e.preventDefault();
            return;
        }
        dragKey = item.getAttribute('data-key');
        item.classList.add('is-dragging');
        e.dataTransfer.effectAllowed = 'move';
    });

    list.addEventListener('dragend', function () {
        dragKey = null;
        list.querySelectorAll('.crm-columns-item').forEach(function (item) {
            item.classList.remove('is-dragging', 'is-drag-over');
        });
    });

    list.addEventListener('dragover', function (e) {
        e.preventDefault();
        var item = e.target.closest('.crm-columns-item');
        if (!item || !item.classList.contains('is-active')) return;
        list.querySelectorAll('.crm-columns-item').forEach(function (el) {
            el.classList.toggle('is-drag-over', el === item);
        });
    });

    list.addEventListener('drop', function (e) {
        e.preventDefault();
        var target = e.target.closest('.crm-columns-item');
        var source = dragKey ? list.querySelector('.crm-columns-item[data-key="' + dragKey + '"]') : null;
        if (!source || !target || source === target || !target.classList.contains('is-active')) return;
        var items = Array.from(list.children);
        if (items.indexOf(source) < items.indexOf(target)) {
            target.after(source);
        } else {
            target.before(source);
        }
        list.querySelectorAll('.crm-columns-item').forEach(function (item) {
            item.classList.remove('is-drag-over');
        });
    });

    function postJson(url, body) {
        return fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(body)
        }).then(function (r) {
            return r.json().then(function (data) {
                if (!r.ok) throw data;
                return data;
            });
        });
    }

    modal.querySelector('.js-columns-save')?.addEventListener('click', function () {
        hideAlert();
        var keys = selectedKeys();
        if (!keys.length) {
            showAlert('Select at least one column.', 'warning');
            return;
        }

        var btn = this;
        btn.disabled = true;

        postJson(saveUrl, { columns: keys })
            .then(function () {
                window.location.reload();
            })
            .catch(function (err) {
                var msg = err?.message || err?.errors?.columns?.[0] || 'Could not save column layout.';
                showAlert(msg, 'danger');
            })
            .finally(function () {
                btn.disabled = false;
            });
    });

    modal.querySelector('.js-columns-reset')?.addEventListener('click', function () {
        hideAlert();
        var btn = this;
        btn.disabled = true;

        postJson(resetUrl, {})
            .then(function () {
                window.location.reload();
            })
            .catch(function () {
                showAlert('Could not reset columns.', 'danger');
            })
            .finally(function () {
                btn.disabled = false;
            });
    });
})();
</script>
