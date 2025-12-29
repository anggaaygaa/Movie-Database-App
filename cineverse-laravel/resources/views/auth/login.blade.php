@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <h1 class="auth-title">Welcome Back</h1>
        <p class="auth-subtitle">Sign in to your account to continue</p>

        @if ($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       class="form-input @error('email') error @enderror" 
                       value="{{ old('email') }}" 
                       required 
                       autofocus
                       placeholder="Enter your email">
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       class="form-input @error('password') error @enderror" 
                       required
                       placeholder="Enter your password">
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem;">
                <input type="checkbox" 
                       id="remember" 
                       name="remember" 
                       style="width: 18px; height: 18px;">
                <label for="remember" style="color: var(--text-secondary); cursor: pointer;">Remember me</label>
            </div>

            <button type="submit" class="form-submit">
                <i class="fas fa-sign-in-alt"></i>
                Sign In
            </button>
        </form>

        <p class="auth-link">
            Don't have an account? <a href="{{ route('register') }}">Create one</a>
        </p>
    </div>
</div>
@endsection
