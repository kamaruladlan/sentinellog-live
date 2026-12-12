@extends('layouts.app')

@section('title', 'Incidents')

@section('content')
<div class="page-head">
    <h1>Incident Register</h1>
    <a href="{{ route('incidents.create') }}" class="btn btn-primary">+ Record Incident</a>
</div>

<form method="GET" action="{{ route('incidents.index') }}" class="card filters">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search title, reference no. or asset">
    <select name="status">
        <option value="">All statuses</option>
        @foreach (\App\Models\Incident::STATUSES as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
        @endforeach
    </select>
    <select name="severity">
        <option value="">All severities</option>
        @foreach (\App\Models\Incident::SEVERITIES as $s)
            <option value="{{ $s }}" @selected(request('severity') === $s)>{{ $s }}</option>
        @endforeach
    </select>
    <select name="category_id">
        <option value="">All categories</option>
        @foreach ($categories as $c)
            <option value="{{ $c->id }}" @selected((string) request('category_id') === (string) $c->id)>{{ $c->name }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn">Search</button>
    <a href="{{ route('incidents.index') }}" class="btn btn-link">Clear</a>
</form>

<div class="card table-card">
    <table class="table">
        <thead>
        <tr>
            <th>Ref. No.</th>
            <th>Title</th>
            <th>Category</th>
            <th>Severity</th>
            <th>Status</th>
            <th>Detected</th>
            <th class="right">Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($incidents as $incident)
            <tr>
                <td class="mono">{{ $incident->reference_no }}</td>
                <td><a href="{{ route('incidents.show', $incident) }}">{{ $incident->title }}</a></td>
                <td>{{ $incident->category->name }}</td>
                <td><span class="badge sev-{{ strtolower($incident->severity) }}">{{ $incident->severity }}</span></td>
                <td><span class="badge status-{{ strtolower($incident->status) }}">{{ $incident->status }}</span></td>
                <td class="nowrap">{{ $incident->date_detected->format('d M Y') }}</td>
                <td class="right actions">
                    <a href="{{ route('incidents.show', $incident) }}" class="btn btn-sm">View</a>
                    <a href="{{ route('incidents.edit', $incident) }}" class="btn btn-sm">Edit</a>
                    @if (auth()->user()->isLead())
                        <form method="POST" action="{{ route('incidents.destroy', $incident) }}"
                              onsubmit="return confirm('Delete incident {{ $incident->reference_no }}? This cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty">No incidents found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="pager">
    <span class="muted small">Showing {{ $incidents->firstItem() ?? 0 }}–{{ $incidents->lastItem() ?? 0 }} of {{ $incidents->total() }}</span>
    <span>
        @if ($incidents->previousPageUrl()) <a class="btn btn-sm" href="{{ $incidents->previousPageUrl() }}">&larr; Prev</a> @endif
        @if ($incidents->nextPageUrl()) <a class="btn btn-sm" href="{{ $incidents->nextPageUrl() }}">Next &rarr;</a> @endif
    </span>
</div>
@endsection
