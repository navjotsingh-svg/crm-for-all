@extends('adminlte::page')

@section('title', 'Staff — '.$company->name)

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h1>Staff: {{ $company->name }}</h1>
    @if(app(\App\Services\StaffService::class)->canAddStaff($company))
    <a href="{{ route('organization.companies.staff.create', $company) }}" class="btn btn-primary">Add staff</a>
    @endif
</div>
@stop

@section('content')
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<a href="{{ route('organization.companies.show', $company) }}" class="btn btn-sm btn-default mb-3">&larr; Back to company</a>

<div class="card">
    <table class="table table-striped mb-0">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Staff type</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($staffMembers as $s)
        <tr>
            <td>{{ $s->name }}</td>
            <td>{{ $s->email }}</td>
            <td>{{ $s->staffTypeLabel() }}</td>
            <td>{{ $s->is_active ? 'Active' : 'Inactive' }}</td>
            <td><a href="{{ route('organization.companies.staff.edit', [$company, $s]) }}" class="btn btn-sm btn-primary">Edit</a></td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center text-muted">No staff yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@stop
