@include('partials.master-page-styles')

@php
    $isAdmin = $isAdmin ?? (auth()->user()->role === 'admin');
    $canManageLeads = $canManageLeads ?? auth()->user()->canManageAllLeads();
@endphp

<div class="crm-master-wrap">
    <div class="crm-master-hero">
        <div class="hero-inner">
            <div>
                <h1><i class="fas fa-calendar-check mr-2"></i>Follow-ups</h1>
                <p class="hero-sub">Track pending calls and scheduled touchpoints</p>
            </div>
            <a href="{{ $isAdmin ? route('all-leads.create') : route('leads.create') }}" class="btn btn-hero">
                <i class="fas fa-plus mr-1"></i> Add lead
            </a>
        </div>
    </div>

    <div class="crm-master-stats">
        <div class="crm-master-stat">
            <div class="label">Overdue</div>
            <div class="value text-danger">{{ $stats['overdue'] }}</div>
        </div>
        <div class="crm-master-stat">
            <div class="label">Due today</div>
            <div class="value text-warning">{{ $stats['today'] }}</div>
        </div>
        <div class="crm-master-stat">
            <div class="label">Pending total</div>
            <div class="value">{{ $stats['pending'] }}</div>
        </div>
    </div>

    <div class="crm-master-filter">
        <form method="GET" action="{{ $isAdmin ? route('all-follow-up') : route('follow-up') }}">
            <div class="row align-items-end">
                <div class="col-md-3 col-6 mb-2 mb-md-0">
                    <label class="filter-label">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name or phone">
                </div>
                <div class="col-md-2 col-6 mb-2 mb-md-0">
                    <label class="filter-label">When</label>
                    <select name="date" class="form-control custom-select">
                        <option value="due" {{ request('date', 'due') === 'due' ? 'selected' : '' }}>Due &amp; overdue</option>
                        <option value="today" {{ request('date') === 'today' ? 'selected' : '' }}>Today only</option>
                        <option value="overdue" {{ request('date') === 'overdue' ? 'selected' : '' }}>Overdue</option>
                        <option value="upcoming" {{ request('date') === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="week" {{ request('date') === 'week' ? 'selected' : '' }}>Next 7 days</option>
                        <option value="all" {{ request('date') === 'all' ? 'selected' : '' }}>All dates</option>
                    </select>
                </div>
                <div class="col-md-2 col-6 mb-2 mb-md-0">
                    <label class="filter-label">Status</label>
                    <select name="status" class="form-control custom-select">
                        <option value="">All statuses</option>
                        @foreach($statusOptions as $opt)
                        <option value="{{ $opt }}" {{ request('status') === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 col-6 mb-2 mb-md-0">
                    <label class="filter-label">Show</label>
                    <select name="show" class="form-control custom-select">
                        <option value="pending" {{ request('show', 'pending') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ request('show') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="all" {{ request('show') === 'all' ? 'selected' : '' }}>All</option>
                    </select>
                </div>
                @if($canManageLeads)
                <div class="col-md-2 col-6 mb-2 mb-md-0">
                    <label class="filter-label">Owner</label>
                    <select name="user_id" class="form-control custom-select">
                        <option value="">All staff</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div class="col-md-{{ $canManageLeads ? '1' : '3' }} col-12 text-md-right">
                    <button type="submit" class="btn btn-primary btn-filter"><i class="fas fa-filter mr-1"></i> Filter</button>
                    <a href="{{ $isAdmin ? route('all-follow-up') : route('follow-up') }}" class="btn btn-light btn-filter border">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="crm-master-table-wrap">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Lead</th>
                        <th>Phone</th>
                        <th>Follow-up date</th>
                        <th>Status</th>
                        <th>Remarks</th>
                        @if($canManageLeads)<th>Owner</th>@endif
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($followUps as $item)
                    @php
                        $lead = $item->lead;
                        $dateClass = $item->complete ? 'done' : ($item->follow_up_date->isPast() && ! $item->follow_up_date->isToday() ? 'overdue' : ($item->follow_up_date->isToday() ? 'today' : 'upcoming'));
                    @endphp
                    <tr>
                        <td>
                            <a href="{{ $isAdmin ? route('all-leads.show', $lead->id) : route('leads.show', $lead->id) }}" class="font-weight-bold text-dark">
                                {{ $lead->name ?? 'N/A' }}
                            </a>
                            @if($lead->email)
                            <br><small class="text-muted">{{ $lead->email }}</small>
                            @endif
                        </td>
                        <td>{{ $lead->phone ?? '—' }}</td>
                        <td>
                            <span class="crm-date-pill {{ $dateClass }}">
                                <i class="far fa-calendar-alt"></i>
                                {{ $item->follow_up_date->format('M d, Y') }}
                            </span>
                        </td>
                        <td>@include('partials.lead-status-badge', ['status' => $lead->status])</td>
                        <td><span class="text-muted">{{ Str::limit($item->remark ?? '—', 40) }}</span></td>
                        @if($canManageLeads)
                        <td>{{ $lead->user->name ?? $item->user->name ?? '—' }}</td>
                        @endif
                        <td class="text-right text-nowrap">
                            <a href="{{ $isAdmin ? route('all-leads.show', $lead->id) : route('leads.show', $lead->id) }}" class="btn btn-sm btn-outline-info crm-btn-icon" title="View"><i class="fas fa-eye"></i></a>
                            <button type="button" class="btn btn-sm btn-outline-primary crm-btn-icon js-lead-edit-drawer" title="Edit"
                                data-lead-id="{{ $lead->id }}" data-lead-name="{{ $lead->name }}"><i class="fas fa-edit"></i></button>
                            @if(! $item->complete)
                            <a href="{{ $isAdmin ? route('admin-complete-follow-up', $item->id) : route('complete-follow-up', $item->id) }}" class="btn btn-sm btn-outline-success crm-btn-icon" title="Complete"><i class="fas fa-check"></i></a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ $canManageLeads ? 7 : 6 }}" class="text-center py-5">
                            <div class="crm-empty-state">
                                <i class="fas fa-calendar-times d-block"></i>
                                <p class="mb-0">No follow-ups match your filters</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($followUps->hasPages())
        <div class="table-footer">
            <span class="text-muted small">Showing {{ $followUps->firstItem() }}–{{ $followUps->lastItem() }} of {{ $followUps->total() }}</span>
            {{ $followUps->links() }}
        </div>
        @endif
    </div>
</div>

@include('partials.lead-edit-drawer', ['isAdmin' => $isAdmin])
