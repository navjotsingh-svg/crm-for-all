@include('partials.master-page-styles')
@include('partials.leads-page-styles')

<style>
#leadsAjaxRoot.is-ajax-loading {
    opacity: 0.55;
    pointer-events: none;
    transition: opacity 0.15s ease;
}
</style>

@php
    $isAdmin = $isAdmin ?? (auth()->user()->role === 'admin');
    $leadsIndexRoute = $isAdmin ? route('all-leads.index') : route('leads.index');
    $tasksStoreRoute = route('tasks.store');
    $taskAssignableUsers = $taskAssignableUsers ?? collect();
@endphp

<div class="crm-master-wrap crm-zoho-leads-module">
    @if(session('success'))
    <div class="alert crm-alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0" style="border-radius:12px;">
        <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
    @endif

    <div id="leadsAjaxRoot">
        @include('partials.leads-list-body')
    </div>
</div>

<script>
(function () {
    var leadsIndexPath = @json(parse_url($leadsIndexRoute, PHP_URL_PATH));
    var filterStorageKey = 'crmLeadsFilterOpen';
    var searchTimer;
    var filterPanelEscapeBound = false;

    function isLeadsIndexUrl(href) {
        try {
            var url = new URL(href, window.location.origin);
            if (url.origin !== window.location.origin) return false;
            return url.pathname === leadsIndexPath || url.pathname === leadsIndexPath + '/';
        } catch (e) {
            return false;
        }
    }

    function buildLeadsFilterUrl() {
        var form = document.getElementById('leadsFilterForm');
        if (!form) return window.location.href;
        var url = new URL(form.action, window.location.origin);
        var fd = new FormData(form);
        fd.forEach(function (value, key) {
            if (value !== null && String(value) !== '') {
                url.searchParams.set(key, value);
            }
        });
        return url.toString();
    }

    window.crmLoadLeadsList = function (url, pushState) {
        var root = document.getElementById('leadsAjaxRoot');
        if (!root || root.dataset.loading === '1') return;

        var filterWasOpen = document.getElementById('leadFilterSplit')?.classList.contains('is-filter-open');
        root.dataset.loading = '1';
        root.classList.add('is-ajax-loading');

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            },
            credentials: 'same-origin'
        })
        .then(function (r) {
            if (!r.ok) throw new Error('Request failed');
            return r.text();
        })
        .then(function (html) {
            var doc = new DOMParser().parseFromString(html, 'text/html');
            var fresh = doc.getElementById('leadsAjaxRoot');
            if (!fresh) throw new Error('Invalid response');
            root.innerHTML = fresh.innerHTML;
            if (pushState !== false) {
                history.pushState({ leadsFilter: true }, '', url);
            }
            window.crmInitLeadsListContent(filterWasOpen);
        })
        .catch(function () {
            window.location.href = url;
        })
        .finally(function () {
            delete root.dataset.loading;
            root.classList.remove('is-ajax-loading');
        });
    };

    function applyLeadsFilters() {
        window.crmLoadLeadsList(buildLeadsFilterUrl());
    }

    function bindLeadsFilterForm() {
        var form = document.getElementById('leadsFilterForm');
        if (!form || form.dataset.ajaxBound === '1') return;
        form.dataset.ajaxBound = '1';

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            applyLeadsFilters();
        });

        form.querySelectorAll('.crm-filter-auto').forEach(function (el) {
            el.addEventListener('change', applyLeadsFilters);
        });

        var setFormField = function (name, value) {
            var el = form.querySelector('[name="' + name + '"]');
            if (!el) {
                el = document.createElement('input');
                el.type = 'hidden';
                el.name = name;
                form.appendChild(el);
            }
            el.value = value || '';
        };

        var syncFieldChecks = function (name, value) {
            form.querySelectorAll('.crm-filter-check[data-name="' + name + '"]').forEach(function (cb) {
                cb.checked = value !== '' && String(cb.dataset.value) === String(value);
            });
        };

        var syncQuickChecks = function () {
            form.querySelectorAll('.crm-filter-quick-check').forEach(function (cb) {
                var params = JSON.parse(cb.dataset.params || '{}');
                var active = Object.keys(params).length > 0;
                Object.keys(params).forEach(function (key) {
                    var el = form.querySelector('[name="' + key + '"]');
                    if (!el || String(el.value) !== String(params[key])) {
                        active = false;
                    }
                });
                cb.checked = active;
            });
        };

        form.querySelectorAll('.crm-filter-check').forEach(function (cb) {
            cb.addEventListener('change', function () {
                var name = cb.dataset.name;
                if (cb.checked) {
                    form.querySelectorAll('.crm-filter-check[data-name="' + name + '"]').forEach(function (other) {
                        if (other !== cb) other.checked = false;
                    });
                    setFormField(name, cb.dataset.value);
                } else {
                    setFormField(name, '');
                }
                syncQuickChecks();
                applyLeadsFilters();
            });
        });

        form.querySelectorAll('.crm-filter-quick-check').forEach(function (cb) {
            cb.addEventListener('change', function () {
                var params = JSON.parse(cb.dataset.params || '{}');
                if (cb.checked) {
                    Object.keys(params).forEach(function (key) {
                        form.querySelectorAll('.crm-filter-quick-check').forEach(function (other) {
                            if (other === cb) return;
                            var otherParams = JSON.parse(other.dataset.params || '{}');
                            if (Object.prototype.hasOwnProperty.call(otherParams, key)) {
                                other.checked = false;
                            }
                        });
                    });
                    Object.keys(params).forEach(function (key) {
                        setFormField(key, params[key]);
                        syncFieldChecks(key, params[key]);
                    });
                } else {
                    Object.keys(params).forEach(function (key) {
                        setFormField(key, '');
                        syncFieldChecks(key, '');
                    });
                }
                applyLeadsFilters();
            });
        });

        var searchInput = form.querySelector('.crm-filter-auto-search');
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimer);
                searchInput.classList.add('is-filtering');
                searchTimer = setTimeout(function () {
                    searchInput.classList.remove('is-filtering');
                    applyLeadsFilters();
                }, 550);
            });
        }
    }

    function bindLeadsFilterPanel(restoreOpen) {
        var toggle = document.getElementById('leadFilterToggle');
        var split = document.getElementById('leadFilterSplit');
        var backdrop = document.getElementById('leadFilterBackdrop');
        var closeBtn = document.getElementById('leadFilterClose');
        if (!split) return;

        var setFilterOpen = function (open, persist) {
            split.classList.toggle('is-filter-open', open);
            if (toggle) {
                toggle.classList.toggle('is-active', open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
            if (backdrop) backdrop.classList.toggle('is-open', open);
            document.body.classList.toggle('crm-leads-filter-open', open && window.innerWidth < 992);
            if (persist !== false) {
                try { sessionStorage.setItem(filterStorageKey, open ? '1' : '0'); } catch (e) {}
            }
        };

        if (restoreOpen) {
            setFilterOpen(true, false);
        } else if (!split.classList.contains('is-filter-open')) {
            try {
                if (sessionStorage.getItem(filterStorageKey) === '1') setFilterOpen(true, false);
            } catch (e) {}
        }

        if (toggle && toggle.dataset.panelBound !== '1') {
            toggle.dataset.panelBound = '1';
            toggle.addEventListener('click', function () {
                setFilterOpen(!split.classList.contains('is-filter-open'));
            });
        }
        if (backdrop && backdrop.dataset.panelBound !== '1') {
            backdrop.dataset.panelBound = '1';
            backdrop.addEventListener('click', function () { setFilterOpen(false); });
        }
        if (closeBtn && closeBtn.dataset.panelBound !== '1') {
            closeBtn.dataset.panelBound = '1';
            closeBtn.addEventListener('click', function () { setFilterOpen(false); });
        }

        if (!filterPanelEscapeBound) {
            filterPanelEscapeBound = true;
            document.addEventListener('keydown', function (e) {
                var currentSplit = document.getElementById('leadFilterSplit');
                if (e.key === 'Escape' && currentSplit?.classList.contains('is-filter-open')) {
                    currentSplit.classList.remove('is-filter-open');
                    document.getElementById('leadFilterToggle')?.classList.remove('is-active');
                    document.getElementById('leadFilterBackdrop')?.classList.remove('is-open');
                    document.body.classList.remove('crm-leads-filter-open');
                    try { sessionStorage.setItem(filterStorageKey, '0'); } catch (err) {}
                }
            });
        }
    }

    function bindLeadsSelection() {
        var bar = document.getElementById('leadSelectionBar');
        var countEl = document.getElementById('selectedLeadCount');
        var selectAll = document.getElementById('selectAllLeads');

        function selectedBoxes() {
            return Array.from(document.querySelectorAll('#leadsAjaxRoot .js-lead-select:checked'));
        }

        window.crmGetSelectedLeadIds = function () {
            return selectedBoxes().map(function (cb) { return cb.value; });
        };

        function syncSelectionUi() {
            var count = selectedBoxes().length;
            if (countEl) countEl.textContent = String(count);
            if (bar) bar.classList.toggle('is-visible', count > 0);
            if (selectAll) {
                var all = document.querySelectorAll('#leadsAjaxRoot .js-lead-select');
                selectAll.checked = all.length > 0 && count === all.length;
                selectAll.indeterminate = count > 0 && count < all.length;
            }
        }

        function syncRowHighlight(cb) {
            var row = cb.closest('tr');
            if (row) row.classList.toggle('is-selected', cb.checked);
        }

        document.querySelectorAll('#leadsAjaxRoot .js-lead-select').forEach(function (cb) {
            if (cb.dataset.selectionBound === '1') return;
            cb.dataset.selectionBound = '1';
            cb.addEventListener('change', function () {
                syncRowHighlight(cb);
                syncSelectionUi();
            });
            syncRowHighlight(cb);
        });

        if (selectAll && selectAll.dataset.selectionBound !== '1') {
            selectAll.dataset.selectionBound = '1';
            selectAll.addEventListener('change', function () {
                document.querySelectorAll('#leadsAjaxRoot .js-lead-select').forEach(function (cb) {
                    cb.checked = selectAll.checked;
                    syncRowHighlight(cb);
                });
                syncSelectionUi();
            });
        }

        var clearBtn = document.querySelector('#leadsAjaxRoot .js-clear-lead-selection');
        if (clearBtn && clearBtn.dataset.selectionBound !== '1') {
            clearBtn.dataset.selectionBound = '1';
            clearBtn.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelectorAll('#leadsAjaxRoot .js-lead-select').forEach(function (cb) {
                    cb.checked = false;
                    syncRowHighlight(cb);
                });
                if (selectAll) { selectAll.checked = false; selectAll.indeterminate = false; }
                syncSelectionUi();
            });
        }

        var bulkForm = document.getElementById('bulk-assign-leads');
        if (bulkForm && bulkForm.dataset.selectionBound !== '1') {
            bulkForm.dataset.selectionBound = '1';
            bulkForm.addEventListener('submit', function (e) {
                var ids = window.crmGetSelectedLeadIds();
                if (!ids.length) {
                    e.preventDefault();
                    alert('Select at least one lead.');
                    return;
                }
                if (!bulkForm.querySelector('select[name="user_id"]')?.value) {
                    e.preventDefault();
                    alert('Select an agent to assign.');
                }
            });
        }

        syncSelectionUi();
    }

    function bindLeadStatusSelects() {
        var statusClassMap = {
            'New': 'status-new',
            'Not connected': 'status-muted',
            'Cold': 'status-cold',
            'Exploring': 'status-exploring',
            'Interested': 'status-interested',
            'Ready to Invest': 'status-hot',
            'Site Visit': 'status-visit',
            'Negotiation': 'status-negotiation',
            'Booked': 'status-booked',
            'On Hold': 'status-hold',
            'Dead': 'status-dead'
        };
        var token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        document.querySelectorAll('#leadsAjaxRoot .crm-status-select').forEach(function (sel) {
            if (sel.dataset.statusBound === '1') return;
            sel.dataset.statusBound = '1';
            var previous = sel.value;
            sel.addEventListener('change', function () {
                var url = sel.getAttribute('data-update-url');
                if (!url || !token) return;

                sel.disabled = true;
                sel.classList.add('is-updating');

                var body = new FormData();
                body.append('status', sel.value);
                body.append('_token', token);

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: body
                })
                .then(function (r) {
                    if (!r.ok) throw new Error('Request failed');
                    return r.json();
                })
                .then(function () {
                    previous = sel.value;
                    var tone = statusClassMap[sel.value] || 'status-default';
                    sel.className = 'crm-status-select ' + tone + ' is-saved';
                    setTimeout(function () { sel.classList.remove('is-saved'); }, 1200);
                })
                .catch(function () {
                    sel.value = previous;
                    alert('Could not update status. Please try again.');
                })
                .finally(function () {
                    sel.disabled = false;
                    sel.classList.remove('is-updating');
                });
            });
        });
    }

    function bindCreateTaskButtons() {
        document.querySelectorAll('#leadsAjaxRoot .js-open-create-task').forEach(function (btn) {
            if (btn.dataset.taskBound === '1') return;
            btn.dataset.taskBound = '1';
            btn.addEventListener('click', function () {
                var preset = btn.getAttribute('data-lead-ids');
                var ids = preset ? preset.split(',').filter(Boolean) : window.crmGetSelectedLeadIds?.() || [];
                window.crmOpenCreateTaskModal(ids);
            });
        });
    }

    function bindRefreshButton() {
        var refreshBtn = document.getElementById('leadsRefreshBtn');
        if (!refreshBtn || refreshBtn.dataset.refreshBound === '1') return;
        refreshBtn.dataset.refreshBound = '1';
        refreshBtn.addEventListener('click', function () {
            window.crmLoadLeadsList(window.location.href, false);
        });
    }

    window.crmInitLeadsListContent = function (restoreFilterOpen) {
        bindLeadsFilterForm();
        bindLeadsFilterPanel(restoreFilterOpen);
        bindLeadsSelection();
        bindLeadStatusSelects();
        bindCreateTaskButtons();
        bindRefreshButton();
    };

    var ajaxRoot = document.getElementById('leadsAjaxRoot');
    if (ajaxRoot) {
        ajaxRoot.addEventListener('click', function (e) {
            var link = e.target.closest('a');
            if (!link || !ajaxRoot.contains(link)) return;
            if (link.target === '_blank' || link.hasAttribute('download')) return;
            if (!isLeadsIndexUrl(link.href)) return;
            e.preventDefault();
            window.crmLoadLeadsList(link.href);
        });

        window.addEventListener('popstate', function () {
            if (document.getElementById('leadsAjaxRoot')) {
                window.crmLoadLeadsList(window.location.href, false);
            }
        });

        window.crmInitLeadsListContent(false);
    }
})();
</script>

@include('partials.lead-edit-drawer', ['isAdmin' => $isAdmin])
@include('partials.task-create-modal', [
    'taskAssignableUsers' => $taskAssignableUsers,
    'defaultOwnerId' => auth()->id(),
    'canAssignOthers' => auth()->user()->canManageAllLeads(),
    'storeRoute' => $tasksStoreRoute,
    'redirectAfter' => null,
])
@include('partials.task-styles')
