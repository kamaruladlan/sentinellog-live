@extends('layouts.app')

@section('title', 'Log in')

@section('content')
<div class="login-wrap">
    <div class="card login-card">
        <div class="login-brand"><span class="logo">&#9670;</span> SentinelLog</div>
        <p class="muted">Security Incident Register for the IT team</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email') <div class="field-error">{{ $message }}</div> @enderror

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>

            <label class="check"><input type="checkbox" name="remember"> Remember me</label>

            <button type="submit" class="btn btn-primary btn-block">Log in</button>
        </form>
    </div>
</div>
@endsection
