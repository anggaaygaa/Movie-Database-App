@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <h1 class="auth-title">Create Account</h1>
        <p class="auth-subtitle">Join CineVerse and start exploring movies</p>

        @if ($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <div class="form-group">
                <label class="form-label" for="name">Full Name</label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       class="form-input @error('name') error @enderror" 
                       value="{{ old('name') }}" 
                       required 
                       autofocus
                       placeholder="Enter your name">
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       class="form-input @error('email') error @enderror" 
                       value="{{ old('email') }}" 
                       required
                       placeholder="Enter your email">
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       class="form-input @error('password') error @enderror" 
                       required
                       placeholder="Create a password (min. 8 characters)">
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirm Password</label>
                <input type="password" 
                       id="password_confirmation" 
                       name="password_confirmation" 
                       class="form-input" 
                       required
                       placeholder="Confirm your password">
            </div>

            <button type="submit" class="form-submit">
                <i class="fas fa-user-plus"></i>
                Create Account
            </button>
        </form>

        <p class="auth-link">
            Already have an account? <a href="{{ route('login') }}">Sign in</a>
        </p>
    </div>
</div>
@endsection
