@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-head">
    <h1>Dashboard</h1>
    <a href="{{ route('incidents.create') }}" class="btn btn-primary">+ Record Incident</a>
</div>

<div class="stats">
    <div class="stat"><div class="stat-num">{{ $total }}</div><div class="stat-label">Total incidents</div></div>
    @foreach ($byStatus as $status => $count)
        <a class="stat" href="{{ route('incidents.index', ['status' => $status]) }}">
            <div class="stat-num">{{ $count }}</div>
            <div class="stat-label"><span class="badge status-{{ strtolower($status) }}">{{ $status }}</span></div>
        </a>
    @endforeach
</div>

<div class="grid-2">
    <div class="card">
        <h2>By severity</h2>
        @php $max = max(1, max($bySeverity)); @endphp
        @foreach ($bySeverity as $severity => $count)
            <div class="bar-row">
                <span class="bar-label">{{ $severity }}</span>
                <span class="bar-track"><span class="bar sev-{{ strtolower($severity) }}" style="width: {{ $count / $max * 100 }}%"></span></span>
                <span class="bar-count">{{ $count }}</span>
            </div>
        @endforeach
    </div>

    <div class="card">
        <h2>Needs attention</h2>
        <p class="muted small">Open or investigating incidents rated High or Critical</p>
        @forelse ($urgent as $incident)
            <a class="list-row" href="{{ route('incidents.show', $incident) }}">
                <span class="badge sev-{{ strtolower($incident->severity) }}">{{ $incident->severity }}</span>
                <span class="list-title">{{ $incident->reference_no }} &middot; {{ $incident->title }}</span>
                <span class="muted small">{{ $incident->date_detected->format('d M Y') }}</span>
            </a>
        @empty
            <p class="muted">Nothing urgent right now.</p>
        @endforelse
    </div>
</div>
@endsection
