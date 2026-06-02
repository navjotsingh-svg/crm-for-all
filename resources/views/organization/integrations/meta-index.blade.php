@extends('adminlte::page')

@section('title', 'Meta integrations')

@section('content_header')
    <h1><i class="fab fa-facebook mr-2"></i>Meta lead ads — all agencies</h1>
@stop

@section('content')
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<div class="alert alert-info">
    <strong>{{ $organization->name }}</strong> — each agency has its own webhook URL
    (<code>/webhooks/meta/{agency-slug}</code>). Paste that URL in Meta Developers for that agency’s Facebook Page.
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <span class="small text-muted">Optional shared URL (routes by Page ID only):</span>
        <code class="small ml-1">{{ $sharedWebhookUrl }}</code>
    </div>
</div>

<div class="card">
    <div class="card-header"><strong>Agencies</strong></div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="thead-light">
                <tr>
                    <th>Agency</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th>Webhook URL (for Meta)</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($companies as $row)
            @php $c = $row['company']; $m = $row['meta']; @endphp
            <tr>
                <td class="font-weight-bold">{{ $c->name }}</td>
                <td><code>{{ $c->slug }}</code></td>
                <td>
                    @if($m['enabled'] && $m['page_id'] && $m['has_token'])
                    <span class="badge badge-success">Connected</span>
                    @elseif($m['enabled'])
                    <span class="badge badge-warning">Incomplete</span>
                    @else
                    <span class="badge badge-secondary">Off</span>
                    @endif
                </td>
                <td>
                    <input type="text" class="form-control form-control-sm" readonly value="{{ $row['webhook_url'] }}"
                        onclick="this.select();navigator.clipboard.writeText(this.value)">
                </td>
                <td class="text-nowrap">
                    <a href="{{ route('organization.integrations.meta.edit', $c) }}" class="btn btn-sm btn-primary">Configure</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No agencies yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop
