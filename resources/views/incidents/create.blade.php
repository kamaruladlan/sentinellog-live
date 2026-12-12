@extends('layouts.app')

@section('title', 'Record Incident')

@section('content')
<div class="page-head">
    <h1>Record Incident</h1>
</div>

<form method="POST" action="{{ route('incidents.store') }}" class="card">
    @csrf
    @include('incidents._form')

    <div class="form-actions">
        <a href="{{ route('incidents.index') }}" class="btn btn-link">Cancel</a>
        <button type="submit" class="btn btn-primary">Save Incident</button>
    </div>
</form>
@endsection
