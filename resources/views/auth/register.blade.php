@extends('layout')

@section('title', 'Register')

@section('content')
    <div style="max-width: 400px; margin: 4rem auto; padding: 2rem; background: white; border-radius: 0.5rem; border: 1px solid #e5e7eb;">
        <h1 style="font-size: 1.875rem; font-weight: 700; text-align: center; margin-bottom: 0.5rem; color: #111827;">
            ☕ Coffee Shop Manager
        </h1>
        <p style="text-align: center; color: #6b7280; margin-bottom: 2rem;">Create your account</p>

        @if ($errors->any())
            <div style="background: #fee; color: #c00; padding: 0.75rem; border-radius: 0.375rem; margin-bottom: 1rem; border: 1px solid #fcc;">
                @foreach ($errors->all() as $error)
                    <p style="margin: 0; font-size: 0.875rem;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST">
            @csrf

            <div style="margin-bottom: 1.5rem;">
                <label for="name" style="display: block; margin-bottom: 0.5rem; color: #374151; font-weight: 500;">Full Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required 
                       style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; font-size: 1rem; box-sizing: border-box;">
                @error('name')
                    <p style="color: #c00; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="email" style="display: block; margin-bottom: 0.5rem; color: #374151; font-weight: 500;">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required 
                       style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; font-size: 1rem; box-sizing: border-box;">
                @error('email')
                    <p style="color: #c00; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="password" style="display: block; margin-bottom: 0.5rem; color: #374151; font-weight: 500;">Password</label>
                <input type="password" id="password" name="password" required 
                       style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; font-size: 1rem; box-sizing: border-box;">
                @error('password')
                    <p style="color: #c00; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom: 2rem;">
                <label for="password_confirmation" style="display: block; margin-bottom: 0.5rem; color: #374151; font-weight: 500;">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required 
                       style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; font-size: 1rem; box-sizing: border-box;">
            </div>

            <button type="submit" style="width: 100%; padding: 0.75rem; background: #3b82f6; color: white; border: none; border-radius: 0.375rem; font-weight: 600; font-size: 1rem; cursor: pointer; transition: background 0.2s;">
                Create Account
            </button>
        </form>

        <div style="margin-top: 1.5rem; text-align: center; padding-top: 1.5rem; border-top: 1px solid #e5e7eb;">
            <p style="color: #6b7280; font-size: 0.875rem;">
                Already have an account? 
                <a href="{{ route('login') }}" style="color: #3b82f6; text-decoration: none; font-weight: 600;">Sign In</a>
            </p>
        </div>
    </div>
@endsection
