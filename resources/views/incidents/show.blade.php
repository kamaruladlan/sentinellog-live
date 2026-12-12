@extends('layouts.app')

@section('title', $incident->reference_no)

@section('content')
<div class="page-head">
    <h1><span class="mono">{{ $incident->reference_no }}</span> &middot; {{ $incident->title }}</h1>
    <div class="actions">
        <a href="{{ route('incidents.edit', $incident) }}" class="btn">Edit</a>
        @if (auth()->user()->isLead())
            <form method="POST" action="{{ route('incidents.destroy', $incident) }}"
                  onsubmit="return confirm('Delete incident {{ $incident->reference_no }}? This cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        @endif
    </div>
</div>

<div class="card">
    <dl class="details">
        <dt>Severity</dt><dd><span class="badge sev-{{ strtolower($incident->severity) }}">{{ $incident->severity }}</span></dd>
        <dt>Status</dt><dd><span class="badge status-{{ strtolower($incident->status) }}">{{ $incident->status }}</span></dd>
        <dt>Category</dt><dd>{{ $incident->category->name }}</dd>
        <dt>Affected asset</dt><dd>{{ $incident->affected_asset }}</dd>
        <dt>Date detected</dt><dd>{{ $incident->date_detected->format('d M Y') }}</dd>
        <dt>Reported by</dt><dd>{{ $incident->reporter->name }}</dd>
        <dt>Recorded on</dt><dd>{{ $incident->created_at->format('d M Y, h:i A') }}</dd>
        <dt>Last updated</dt><dd>{{ $incident->updated_at->format('d M Y, h:i A') }}</dd>
    </dl>

    <h2>Description</h2>
    <p class="pre">{{ $incident->description }}</p>

    <h2>Action taken</h2>
    <p class="pre">{{ $incident->action_taken ?: 'No action recorded yet.' }}</p>
</div>

<p><a href="{{ route('incidents.index') }}">&larr; Back to Incident Register</a></p>
@endsection
