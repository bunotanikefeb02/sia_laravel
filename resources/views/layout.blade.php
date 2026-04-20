<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel')</title>
    <style>
        :root {
            --coffee-dark: #2C1810;
            --coffee-brown: #6B4423;
            --coffee-light: #D4A574;
            --primary: #8B5A3C;
            --primary-hover: #A0522D;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-600: #4b5563;
            --gray-900: #111827;
            --red-50: #fef2f2;
            --red-600: #dc2626;
            --green-50: #f0fdf4;
            --green-600: #16a34a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #FDF8F3 0%, #F5E6D3 50%, #E8D7C3 100%);
            min-height: 100vh;
            color: var(--gray-900);
            line-height: 1.6;
        }

        header {
            background: linear-gradient(135deg, var(--coffee-dark) 0%, var(--coffee-brown) 100%);
            box-shadow: 0 4px 12px rgba(43, 24, 16, 0.15);
            padding: 1rem 0;
            margin-bottom: 2rem;
            border-bottom: 3px solid var(--coffee-light);
        }

        .header-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #F5E6D3;
            text-decoration: none;
        }

        .profile-avatar {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 1rem;
            background-color: rgba(255, 255, 255, 0.15);
            border-radius: 0.5rem;
            transition: all 0.2s;
            text-decoration: none;
            color: #F5E6D3;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .profile-avatar:hover {
            background-color: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.4);
        }

        .avatar-image {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 50%;
            object-fit: cover;
        }

        nav {
            display: flex;
            gap: 2rem;
        }

        nav a {
            color: #F5E6D3;
            text-decoration: none;
            font-size: 0.95rem;
            transition: color 0.2s;
            font-weight: 500;
        }

        nav a:hover {
            color: var(--coffee-light);
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .alert {
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 0.5rem;
            font-size: 0.95rem;
        }

        .alert-success {
            background-color: var(--green-50);
            color: var(--green-600);
            border: 1px solid #d1e7dd;
        }

        .alert-error {
            background-color: var(--red-50);
            color: var(--red-600);
            border: 1px solid #f8d7da;
        }

        .alert ul {
            margin-left: 1.5rem;
            margin-top: 0.5rem;
        }

        .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            background-color: var(--primary);
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 0.375rem;
            cursor: pointer;
            font-size: 0.95rem;
            transition: background-color 0.2s;
        }

        .btn:hover {
            background-color: var(--primary-hover);
        }

        .btn-danger {
            background-color: var(--red-600);
        }

        .btn-danger:hover {
            background-color: #b91c1c;
        }

        .btn-secondary {
            background-color: var(--gray-600);
        }

        .btn-secondary:hover {
            background-color: #374151;
        }

        h1, h2, h3 {
            color: var(--gray-900);
            margin-bottom: 1rem;
        }

        h1 {
            font-size: 2rem;
        }

        h2 {
            font-size: 1.5rem;
        }

        form {
            background-color: white;
            padding: 1.5rem;
            border-radius: 0.5rem;
            border: 2px solid var(--coffee-light);
            box-shadow: 0 2px 8px rgba(43, 24, 16, 0.1);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--coffee-dark);
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="date"],
        textarea,
        select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--gray-300);
            border-radius: 0.375rem;
            font-size: 1rem;
            font-family: inherit;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="date"]:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(139, 90, 60, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border: 1px solid var(--gray-200);
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(43, 24, 16, 0.05);
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--gray-200);
        }

        th {
            background: linear-gradient(135deg, var(--coffee-brown) 0%, var(--coffee-dark) 100%);
            font-weight: 600;
            color: white;
        }

        tr:hover {
            background-color: var(--gray-50);
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .action-buttons a, .action-buttons button {
            padding: 0.4rem 0.8rem;
            font-size: 0.9rem;
        }

        .checkbox {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .completed {
            opacity: 0.6;
            text-decoration: line-through;
        }

        .task-info {
            background-color: white;
            padding: 2rem;
            border-radius: 0.5rem;
            border: 1px solid var(--gray-200);
        }

        .task-info h2 {
            margin-bottom: 1rem;
            color: var(--gray-900);
        }

        .task-info p {
            margin-bottom: 1.5rem;
            color: var(--gray-600);
            line-height: 1.6;
        }

        .no-tasks {
            text-align: center;
            padding: 3rem;
            color: var(--gray-600);
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                {{-- Coffee Shop Logo --}}
                <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 2.5rem; height: 2.5rem;">
                    <!-- Cup body -->
                    <rect x="6" y="6" width="14" height="12" rx="1" fill="#8B5A3C" stroke="#F5E6D3" stroke-width="1.5"/>
                    <!-- Coffee inside -->
                    <rect x="7" y="7" width="12" height="5" fill="#6B4423"/>
                    <!-- Cup handle -->
                    <path d="M20 8 Q25 8 25 14 Q25 20 20 20" stroke="#F5E6D3" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                    <!-- Saucer -->
                    <ellipse cx="13" cy="21" rx="9" ry="3" fill="#D4A574" stroke="#F5E6D3" stroke-width="1.5"/>
                    <!-- Steam -->
                    <path d="M9 4 Q9 2 10 2" stroke="#F5E6D3" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                    <path d="M14 3 Q14 1 15 1" stroke="#F5E6D3" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                    <path d="M19 4 Q19 2 20 2" stroke="#F5E6D3" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                </svg>
                <a href="{{ route('dashboard') }}" class="logo" style="text-decoration: none; margin: 0;">Coffee Shop Manager</a>
            </div>
            <div style="display: flex; align-items: center; gap: 2rem;">
                @auth
                    <nav>
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </nav>
                    
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        {{-- User Avatar Display --}}
                        <a href="{{ route('profile.edit') }}" class="profile-avatar">
                            {{-- Dynamic Avatar --}}
                            @if (Auth::user()->avatar && file_exists(public_path('images/avatars/' . Auth::user()->avatar)))
                                <img src="{{ asset('images/avatars/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="avatar-image">
                            @else
                                <svg class="avatar-image" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="8" r="4" fill="#F5E6D3"/>
                                    <path d="M6 20c0-3.3 2.7-6 6-6s6 2.7 6 6" stroke="#F5E6D3" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            @endif
                            <div>
                                <p style="margin: 0; font-weight: 500; font-size: 0.9rem; color: #F5E6D3;">{{ Auth::user()->name }}</p>
                                <p style="margin: 0; font-size: 0.8rem; color: rgba(245, 230, 211, 0.8);">Profile</p>
                            </div>
                        </a>

                        {{-- Logout Form --}}
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" style="padding: 0.5rem 1rem; background: var(--red-600); color: white; border: none; border-radius: 0.375rem; cursor: pointer; font-size: 0.875rem; font-weight: 500; transition: background-color 0.2s;">
                                Logout
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" style="padding: 0.5rem 1.5rem; background: var(--coffee-light); color: var(--coffee-dark); border-radius: 0.375rem; text-decoration: none; font-weight: 500; transition: all 0.2s;">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <div class="container">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Please correct the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
</html>
