@php
    $isAdmin = $isAdmin ?? (auth()->user()->role === 'admin');
    $editFormRoute = $isAdmin ? 'all-leads.edit-form' : 'leads.edit-form';
    $editFormUrlTemplate = preg_replace('#/\d+/edit-form#', '/__ID__/edit-form', route($editFormRoute, 1));
    $openLeadEditId = session('open_lead_edit');
@endphp

<div id="leadEditDrawer" class="crm-lead-drawer" aria-hidden="true">
    <div class="crm-lead-drawer-backdrop js-lead-drawer-close" tabindex="-1"></div>
    <aside class="crm-lead-drawer-panel" role="dialog" aria-labelledby="leadEditDrawerTitle">
        <div class="crm-lead-drawer-header">
            <div>
                <h2 id="leadEditDrawerTitle" class="crm-lead-drawer-title">Edit lead</h2>
                <p class="crm-lead-drawer-sub mb-0" id="leadEditDrawerSubtitle"></p>
            </div>
            <button type="button" class="crm-lead-drawer-close js-lead-drawer-close" aria-label="Close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="crm-lead-drawer-body" id="leadEditDrawerBody">
            <div class="crm-lead-drawer-loading text-center py-5 text-muted">
                <i class="fas fa-spinner fa-spin fa-2x mb-2"></i>
                <p class="mb-0">Loading…</p>
            </div>
        </div>
    </aside>
</div>

@once
@push('css')
<style>
.crm-lead-drawer {
    position: fixed;
    inset: 0;
    z-index: 1050;
    pointer-events: none;
    visibility: hidden;
    transition: visibility 0.25s;
}
.crm-lead-drawer.is-open {
    pointer-events: auto;
    visibility: visible;
}
.crm-lead-drawer-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(15, 23, 42, 0.45);
    opacity: 0;
    transition: opacity 0.25s;
}
.crm-lead-drawer.is-open .crm-lead-drawer-backdrop {
    opacity: 1;
}
.crm-lead-drawer-panel {
    position: absolute;
    top: 0;
    right: 0;
    height: 100%;
    width: min(520px, 92vw);
    max-width: 100%;
    background: #fff;
    box-shadow: -12px 0 40px rgba(15, 23, 42, 0.15);
    display: flex;
    flex-direction: column;
    transform: translateX(100%);
    transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1);
}
.crm-lead-drawer.is-open .crm-lead-drawer-panel {
    transform: translateX(0);
}
.crm-lead-drawer-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1rem;
    padding: 1.15rem 1.25rem;
    border-bottom: 1px solid #f1f5f9;
    background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
    flex-shrink: 0;
}
.crm-lead-drawer-title {
    font-size: 1.15rem;
    font-weight: 800;
    color: #0f172a;
    margin: 0;
}
.crm-lead-drawer-sub {
    font-size: 0.82rem;
    color: #64748b;
}
.crm-lead-drawer-close {
    width: 38px;
    height: 38px;
    border: none;
    border-radius: 10px;
    background: #f1f5f9;
    color: #475569;
    cursor: pointer;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.15s;
}
.crm-lead-drawer-close:hover {
    background: #e2e8f0;
    color: #0f172a;
}
.crm-lead-drawer-body {
    flex: 1;
    overflow-y: auto;
    padding: 1rem 1.25rem 1.5rem;
    -webkit-overflow-scrolling: touch;
}
.crm-lead-drawer-form .crm-form-section {
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
}
.crm-lead-drawer-form .crm-form-section-header {
    margin-bottom: 0.75rem;
}
.crm-lead-drawer-form .crm-form-section-title {
    font-size: 0.95rem;
}
.crm-lead-drawer-form .crm-form-section-desc {
    display: none;
}
.crm-lead-drawer-form .row > [class*="col-md-"] {
    flex: 0 0 100%;
    max-width: 100%;
}
.crm-drawer-form-footer {
    position: sticky;
    bottom: 0;
    background: #fff;
    border-top: 1px solid #f1f5f9;
    padding: 1rem 0 0;
    margin-top: 1rem;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
}
.crm-drawer-form-btns {
    display: flex;
    gap: 0.5rem;
}
.crm-drawer-form-btns .btn {
    border-radius: 10px;
    font-weight: 600;
}
body.crm-lead-drawer-open {
    overflow: hidden;
}
</style>
@endpush
@push('js')
<script>
(function () {
    var drawer = document.getElementById('leadEditDrawer');
    var body = document.getElementById('leadEditDrawerBody');
    var subtitle = document.getElementById('leadEditDrawerSubtitle');
    if (!drawer || !body) return;

    var editFormTemplate = @json($editFormUrlTemplate);

    function editFormUrl(leadId) {
        return editFormTemplate.replace('__ID__', encodeURIComponent(String(leadId)));
    }

    function closeDrawer() {
        drawer.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('crm-lead-drawer-open');
    }

    function openDrawer() {
        drawer.classList.add('is-open');
        drawer.setAttribute('aria-hidden', 'false');
        document.body.classList.add('crm-lead-drawer-open');
    }

    function showLoading() {
        body.innerHTML = '<div class="crm-lead-drawer-loading text-center py-5 text-muted">' +
            '<i class="fas fa-spinner fa-spin fa-2x mb-2"></i><p class="mb-0">Loading…</p></div>';
    }

    function bindDrawerForm() {
        var form = document.getElementById('leadEditDrawerForm');
        if (!form) return;

        form.querySelectorAll('.js-lead-drawer-close').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                closeDrawer();
            });
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var errBox = document.getElementById('leadEditDrawerErrors');
            var submitBtn = document.getElementById('leadEditDrawerSubmit');
            if (errBox) {
                errBox.classList.add('d-none');
                errBox.innerHTML = '';
            }
            if (submitBtn) submitBtn.disabled = true;

            var fd = new FormData(form);
            var token = document.querySelector('meta[name="csrf-token"]');

            fetch(form.action, {
                method: 'POST',
                body: fd,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-Lead-Edit-Drawer': '1',
                    'X-CSRF-TOKEN': token ? token.getAttribute('content') : ''
                },
                credentials: 'same-origin'
            })
            .then(function (r) {
                return r.json().then(function (data) {
                    if (!r.ok) throw { status: r.status, data: data };
                    return data;
                });
            })
            .then(function (data) {
                closeDrawer();
                if (data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    window.location.reload();
                }
            })
            .catch(function (err) {
                if (submitBtn) submitBtn.disabled = false;
                var msg = 'Could not save. Please check the form.';
                if (err.data) {
                    if (err.data.message) {
                        msg = err.data.message;
                    } else if (err.data.errors) {
                        msg = Object.values(err.data.errors).flat().join('<br>');
                    }
                }
                if (errBox) {
                    errBox.innerHTML = msg;
                    errBox.classList.remove('d-none');
                } else {
                    alert(msg.replace(/<br>/g, '\n'));
                }
            });
        });
    }

    window.openLeadEditDrawer = function (leadId, leadName) {
        showLoading();
        if (subtitle) subtitle.textContent = leadName || '';
        openDrawer();

        fetch(editFormUrl(leadId), {
            headers: {
                'Accept': 'text/html',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        })
        .then(function (r) {
            if (!r.ok) throw new Error('load failed');
            return r.text();
        })
        .then(function (html) {
            body.innerHTML = html;
            bindDrawerForm();
        })
        .catch(function () {
            body.innerHTML = '<p class="text-danger">Could not load the form. <a href="#" class="js-lead-drawer-close">Close</a></p>';
            body.querySelector('.js-lead-drawer-close')?.addEventListener('click', function (e) {
                e.preventDefault();
                closeDrawer();
            });
        });
    };

    document.querySelectorAll('.js-lead-drawer-close').forEach(function (el) {
        el.addEventListener('click', closeDrawer);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
            closeDrawer();
        }
    });

    document.addEventListener('click', function (e) {
        var trigger = e.target.closest('.js-lead-edit-drawer');
        if (!trigger) return;
        e.preventDefault();
        var id = trigger.getAttribute('data-lead-id');
        var name = trigger.getAttribute('data-lead-name') || '';
        if (id) window.openLeadEditDrawer(id, name);
    });

    @if($openLeadEditId)
    window.addEventListener('DOMContentLoaded', function () {
        window.openLeadEditDrawer(@json($openLeadEditId), '');
    });
    @endif
})();
</script>
@endpush
@endonce
