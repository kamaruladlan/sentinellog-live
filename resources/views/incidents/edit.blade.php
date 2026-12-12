@extends('layouts.app')

@section('title', 'Update ' . $incident->reference_no)

@section('content')
<div class="page-head">
    <h1>Update Incident <span class="mono muted">{{ $incident->reference_no }}</span></h1>
</div>

<form method="POST" action="{{ route('incidents.update', $incident) }}" class="card">
    @csrf
    @method('PUT')
    @include('incidents._form')

    <div class="form-actions">
        <a href="{{ route('incidents.show', $incident) }}" class="btn btn-link">Cancel</a>
        <button type="submit" class="btn btn-primary">Save Changes</button>
    </div>
</form>
@endsection
