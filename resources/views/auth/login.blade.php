@extends('layout')

@section('title', 'Login')

@section('content')
    <div style="max-width: 400px; margin: 4rem auto; padding: 2rem; background: white; border-radius: 0.5rem; border: 1px solid #e5e7eb;">
        <h1 style="font-size: 1.875rem; font-weight: 700; text-align: center; margin-bottom: 2rem; color: #111827;">
            ☕ Coffee Shop Manager
        </h1>
        <p style="text-align: center; color: #6b7280; margin-bottom: 2rem;">Sign in to your account</p>

        @if ($errors->any())
            <div style="background: #fee; color: #c00; padding: 0.75rem; border-radius: 0.375rem; margin-bottom: 1rem; border: 1px solid #fcc;">
                @foreach ($errors->all() as $error)
                    <p style="margin: 0; font-size: 0.875rem;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div style="margin-bottom: 1.5rem;">
                <label for="email" style="display: block; margin-bottom: 0.5rem; color: #374151; font-weight: 500;">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required 
                       style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; font-size: 1rem; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 2rem;">
                <label for="password" style="display: block; margin-bottom: 0.5rem; color: #374151; font-weight: 500;">Password</label>
                <input type="password" id="password" name="password" required 
                       style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; font-size: 1rem; box-sizing: border-box;">
            </div>

            <button type="submit" style="width: 100%; padding: 0.75rem; background: #3b82f6; color: white; border: none; border-radius: 0.375rem; font-weight: 600; font-size: 1rem; cursor: pointer; transition: background 0.2s;">
                Sign In
            </button>
        </form>

        <div style="margin-top: 1.5rem; text-align: center; padding-top: 1.5rem; border-top: 1px solid #e5e7eb;">
            <p style="color: #6b7280; font-size: 0.875rem;">
                Don't have an account? 
                <a href="{{ route('register') }}" style="color: #3b82f6; text-decoration: none; font-weight: 600;">Create one</a>
            </p>
        </div>
    </div>
@endsection
