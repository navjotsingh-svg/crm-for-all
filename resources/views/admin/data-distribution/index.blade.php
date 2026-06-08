@extends('adminlte::page')

@section('title', 'Data distribution')

@section('content_header')@stop

@section('css')
@include('partials.master-page-styles')
<style>
.crm-dist-page { max-width: 920px; margin: 0 auto; padding-bottom: 2rem; }

.crm-dist-kpis {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin-bottom: 1.5rem;
}
@media (max-width: 768px) {
    .crm-dist-kpis { grid-template-columns: repeat(2, 1fr); }
}

.crm-dist-kpi {
    background: #fff;
    border-radius: 18px;
    padding: 1.15rem 1.25rem;
    border: 1px solid #e8eef4;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
    display: flex;
    align-items: flex-start;
    gap: 0.85rem;
    transition: transform 0.2s, box-shadow 0.2s;
}
.crm-dist-kpi:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(15, 23, 42, 0.08);
}

.crm-dist-kpi-icon {
    width: 44px;
    height: 44px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
}
.crm-dist-kpi-icon.amber { background: linear-gradient(135deg, #fef3c7, #fde68a); color: #b45309; }
.crm-dist-kpi-icon.emerald { background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #047857; }
.crm-dist-kpi-icon.violet { background: linear-gradient(135deg, #ede9fe, #ddd6fe); color: #6d28d9; }
.crm-dist-kpi-icon.slate { background: linear-gradient(135deg, #f1f5f9, #e2e8f0); color: #475569; }

.crm-dist-kpi .kpi-label {
    font-size: 0.68rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #64748b;
    font-weight: 700;
    margin-bottom: 0.2rem;
}
.crm-dist-kpi .kpi-value {
    font-size: 1.35rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.2;
}
.crm-dist-kpi .kpi-sub {
    font-size: 0.78rem;
    color: #94a3b8;
    margin-top: 0.15rem;
}

.crm-dist-card {
    background: #fff;
    border-radius: 22px;
    border: 1px solid #e8eef4;
    box-shadow: 0 8px 32px rgba(15, 23, 42, 0.06);
    overflow: hidden;
}

.crm-dist-card-head {
    padding: 1.35rem 1.75rem;
    background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
    border-bottom: 1px solid #f1f5f9;
}

.crm-dist-toggle-wrap {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 1rem;
}

.crm-dist-toggle-wrap h2 {
    font-size: 1.05rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 0.2rem;
}

.crm-dist-toggle-wrap p {
    margin: 0;
    font-size: 0.85rem;
    color: #64748b;
}

.crm-dist-switch {
    position: relative;
    width: 52px;
    height: 28px;
    flex-shrink: 0;
}
.crm-dist-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}
.crm-dist-switch .slider {
    position: absolute;
    inset: 0;
    background: #cbd5e1;
    border-radius: 28px;
    cursor: pointer;
    transition: 0.25s;
}
.crm-dist-switch .slider::before {
    content: '';
    position: absolute;
    height: 22px;
    width: 22px;
    left: 3px;
    bottom: 3px;
    background: #fff;
    border-radius: 50%;
    transition: 0.25s;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
}
.crm-dist-switch input:checked + .slider {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
}
.crm-dist-switch input:checked + .slider::before {
    transform: translateX(24px);
}

.crm-dist-tip {
    margin: 0 1.75rem 1.25rem;
    padding: 1rem 1.15rem;
    background: linear-gradient(135deg, #eff6ff 0%, #f0f9ff 100%);
    border-radius: 14px;
    border: 1px solid #bfdbfe;
    font-size: 0.85rem;
    color: #1e40af;
    line-height: 1.55;
}
.crm-dist-tip i { opacity: 0.85; }

.crm-dist-members {
    padding: 0 1.75rem 1.5rem;
}

.crm-dist-member {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 1.15rem;
    border-radius: 16px;
    border: 1px solid #f1f5f9;
    margin-bottom: 0.65rem;
    background: #fafbfc;
    transition: border-color 0.2s, background 0.2s, opacity 0.2s;
}
.crm-dist-member.is-active {
    background: #fff;
    border-color: #e2e8f0;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
}
.crm-dist-member.is-off {
    opacity: 0.55;
}

.crm-dist-avatar {
    width: 46px;
    height: 46px;
    border-radius: 14px;
    background: linear-gradient(135deg, #1e3a5f, #3d7ab5);
    color: #fff;
    font-weight: 700;
    font-size: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.crm-dist-member-info {
    flex: 1;
    min-width: 0;
}
.crm-dist-member-info .name {
    font-weight: 700;
    color: #0f172a;
    font-size: 0.95rem;
}

.crm-dist-member-info .hint {
    font-size: 0.75rem;
    color: #94a3b8;
}

.crm-dist-weight-wrap {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-shrink: 0;
}

.crm-dist-weight-wrap label {
    font-size: 0.68rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
    font-weight: 700;
    margin: 0 0.35rem 0 0;
}

.crm-dist-weight-btn {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    background: #fff;
    color: #475569;
    font-weight: 700;
    font-size: 1.1rem;
    line-height: 1;
    cursor: pointer;
    transition: background 0.15s, border-color 0.15s;
}
.crm-dist-weight-btn:hover:not(:disabled) {
    background: #f1f5f9;
    border-color: #cbd5e1;
}
.crm-dist-weight-btn:disabled {
    opacity: 0.4;
    cursor: not-allowed;
}

.crm-dist-weight-val {
    width: 48px;
    text-align: center;
    font-weight: 800;
    font-size: 1.15rem;
    color: #1e3a5f;
    border: none;
    background: transparent;
    padding: 0;
    -moz-appearance: textfield;
}
.crm-dist-weight-val::-webkit-outer-spin-button,
.crm-dist-weight-val::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }

.crm-dist-pool-check {
    width: 22px;
    height: 22px;
    accent-color: #2563eb;
    cursor: pointer;
    flex-shrink: 0;
}

.crm-dist-actions {
    padding: 1.25rem 1.75rem 1.5rem;
    background: #f8fafc;
    border-top: 1px solid #f1f5f9;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}

.crm-dist-actions .btn-save {
    border-radius: 12px;
    padding: 0.6rem 1.5rem;
    font-weight: 600;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
}

.crm-dist-actions .btn-run {
    border-radius: 12px;
    padding: 0.6rem 1.35rem;
    font-weight: 600;
}

.crm-dist-empty {
    text-align: center;
    padding: 3rem 2rem;
    color: #64748b;
}
.crm-dist-empty i {
    font-size: 2.5rem;
    color: #cbd5e1;
    margin-bottom: 1rem;
}
</style>
@stop

@section('content')
<div class="crm-master-wrap crm-dist-page">
    @if(session('success'))
    <div class="alert crm-alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
    @endif

    <div class="crm-master-hero mb-4">
        <div class="hero-inner d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1><i class="fas fa-random mr-2"></i>Data distribution</h1>
                <p class="hero-sub mb-0">Auto-assign raw data rows to your team for qualification calls</p>
            </div>
            <a href="{{ route('data.index') }}" class="btn btn-hero"><i class="fas fa-arrow-left mr-1"></i> Data</a>
        </div>
    </div>

    <div class="crm-dist-kpis">
        <div class="crm-dist-kpi">
            <div class="crm-dist-kpi-icon amber"><i class="fas fa-user-clock"></i></div>
            <div>
                <div class="kpi-label">Unassigned</div>
                <div class="kpi-value">{{ number_format($unassignedCount) }}</div>
                <div class="kpi-sub">Unassigned data rows</div>
            </div>
        </div>
        <div class="crm-dist-kpi">
            <div class="crm-dist-kpi-icon {{ $enabled ? 'emerald' : 'slate' }}"><i class="fas fa-{{ $enabled ? 'check-circle' : 'pause-circle' }}"></i></div>
            <div>
                <div class="kpi-label">Auto assign</div>
                <div class="kpi-value">{{ $enabled ? 'On' : 'Off' }}</div>
                <div class="kpi-sub">Every {{ $intervalMinutes }} min</div>
            </div>
        </div>
        <div class="crm-dist-kpi">
            <div class="crm-dist-kpi-icon violet"><i class="fas fa-user-check"></i></div>
            <div>
                <div class="kpi-label">Up next</div>
                <div class="kpi-value" style="font-size:1.05rem;">{{ $nextAssignee['name'] ?? '—' }}</div>
                <div class="kpi-sub">Next in rotation</div>
            </div>
        </div>
        <div class="crm-dist-kpi">
            <div class="crm-dist-kpi-icon slate"><i class="fas fa-history"></i></div>
            <div>
                <div class="kpi-label">Last run</div>
                <div class="kpi-value" style="font-size:1rem;">
                    @if($lastRunAt){{ \Carbon\Carbon::parse($lastRunAt)->diffForHumans() }}@else—@endif
                </div>
                @if($lastAssignedName)
                <div class="kpi-sub">→ {{ $lastAssignedName }}</div>
                @endif
            </div>
        </div>
    </div>

    @if($members === [])
    <div class="crm-dist-card">
        <div class="crm-dist-empty">
            <i class="fas fa-users d-block"></i>
            <p class="mb-2 font-weight-bold text-dark">No active staff yet</p>
            <p class="small mb-3">Add sales agents first, then configure how imported data is shared.</p>
            <a href="{{ route('staff.index') }}" class="btn btn-primary btn-sm rounded-pill px-4">Manage staff</a>
        </div>
    </div>
    @else
    <form method="POST" action="{{ route('data-distribution.update') }}" id="distForm">
        @csrf
        @method('PUT')

        <div class="crm-dist-card mb-3">
            <div class="crm-dist-card-head">
                <div class="crm-dist-toggle-wrap">
                    <div>
                        <h2>Automatic distribution</h2>
                        <p>Assign unassigned data rows to your team on a rotating schedule</p>
                    </div>
                    <label class="crm-dist-switch mb-0" title="Enable auto distribution">
                        <input type="checkbox" id="distribution_enabled" name="distribution_enabled" value="1"
                            {{ old('distribution_enabled', $enabled) ? 'checked' : '' }}>
                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            <div class="crm-dist-tip">
                <i class="fas fa-lightbulb mr-2"></i>
                <strong>Weight</strong> controls share per cycle — e.g. weights <strong>3 · 2 · 1</strong> means three data rows to your top performer, then two, then one, then the pattern repeats. Rows stay in Data until converted to Leads.
            </div>

            <div class="crm-dist-members">
                @foreach($members as $i => $m)
                @php $initial = strtoupper(mb_substr($m['name'], 0, 1)); @endphp
                <div class="crm-dist-member {{ old("members.{$i}.included", $m['included']) ? 'is-active' : 'is-off' }}" data-member-row>
                    <input type="hidden" name="members[{{ $i }}][user_id]" value="{{ $m['user_id'] }}">
                    <input type="checkbox" name="members[{{ $i }}][included]" value="1" class="crm-dist-pool-check crm-dist-include"
                        {{ old("members.{$i}.included", $m['included']) ? 'checked' : '' }}
                        aria-label="Include {{ $m['name'] }} in pool">
                    <div class="crm-dist-avatar">{{ $initial }}</div>
                    <div class="crm-dist-member-info">
                        <div class="name">{{ $m['name'] }}</div>
                        <div class="hint">Data rows per rotation slot</div>
                    </div>
                    <div class="crm-dist-weight-wrap">
                        <label>Weight</label>
                        <button type="button" class="crm-dist-weight-btn crm-dist-minus" tabindex="-1" aria-label="Decrease weight">−</button>
                        <input type="number" name="members[{{ $i }}][weight]" class="crm-dist-weight-val crm-dist-weight"
                            min="1" max="10" value="{{ old("members.{$i}.weight", $m['weight']) }}"
                            {{ old("members.{$i}.included", $m['included']) ? '' : 'disabled' }}>
                        <button type="button" class="crm-dist-weight-btn crm-dist-plus" tabindex="-1" aria-label="Increase weight">+</button>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="crm-dist-actions">
                <button type="submit" class="btn btn-primary btn-save">
                    <i class="fas fa-save mr-1"></i> Save settings
                </button>
            </div>
        </div>
    </form>

    <form method="POST" action="{{ route('data-distribution.run') }}"
        onsubmit="return confirm('Assign all unassigned data rows now using the current rotation?');">
        @csrf
        <div class="crm-dist-card">
            <div class="crm-dist-actions" style="border-top:none;background:#fff;">
                <div>
                    <strong class="d-block text-dark mb-1"><i class="fas fa-bolt text-warning mr-1"></i> Run immediately</strong>
                    <span class="text-muted small">Skip the wait — distribute all queued data rows now</span>
                </div>
                <button type="submit" class="btn btn-success btn-run" {{ !$enabled ? 'disabled' : '' }}>
                    <i class="fas fa-play mr-1"></i> Distribute now
                </button>
            </div>
        </div>
    </form>
    @endif
</div>
@stop

@section('js')
<script>
(function () {
    function clamp(n) { return Math.min(10, Math.max(1, n)); }

    document.querySelectorAll('[data-member-row]').forEach(function (row) {
        var cb = row.querySelector('.crm-dist-include');
        var input = row.querySelector('.crm-dist-weight');
        var minus = row.querySelector('.crm-dist-minus');
        var plus = row.querySelector('.crm-dist-plus');

        function sync() {
            var on = cb.checked;
            input.disabled = !on;
            minus.disabled = !on;
            plus.disabled = !on;
            row.classList.toggle('is-active', on);
            row.classList.toggle('is-off', !on);
        }

        cb.addEventListener('change', sync);

        minus.addEventListener('click', function () {
            if (input.disabled) return;
            input.value = clamp(parseInt(input.value, 10) - 1 || 1);
        });
        plus.addEventListener('click', function () {
            if (input.disabled) return;
            input.value = clamp(parseInt(input.value, 10) + 1 || 1);
        });
        input.addEventListener('change', function () {
            input.value = clamp(parseInt(input.value, 10) || 1);
        });

        sync();
    });
})();
</script>
@stop
