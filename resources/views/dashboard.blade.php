@extends('layout')

@section('title', 'Dashboard')

@section('content')
    <div style="margin-bottom: 3rem;">
        <h1 style="font-size: 2.25rem; font-weight: 700; color: #2C1810; margin-bottom: 0.5rem;">☕ Coffee Shop Dashboard</h1>
        <p style="color: #6b4423; font-size: 1rem; font-weight: 500;">Welcome back, {{ Auth::user()->name }}! Manage your coffee shop efficiently.</p>
    </div>

    <!-- Stats Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
        <!-- Your Avatar Card -->
        <div style="background: white; padding: 1.5rem; border-radius: 0.5rem; border: 2px solid #D4A574; box-shadow: 0 2px 8px rgba(43, 24, 16, 0.1); transition: all 0.2s;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p style="color: #6b4423; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Your Profile</p>
                    <p style="font-size: 1rem; font-weight: 600; color: #2C1810; margin-bottom: 1rem;">{{ Auth::user()->name }}</p>
                    <a href="{{ route('profile.edit') }}" style="display: inline-block; padding: 0.5rem 1rem; background: #8B5A3C; color: white; text-decoration: none; border-radius: 0.375rem; font-size: 0.875rem; font-weight: 500; transition: all 0.2s;">
                        Edit Profile & Avatar
                    </a>
                </div>
                <div style="background: linear-gradient(135deg, #D4A574 0%, #C9985A 100%); color: white; width: 3rem; height: 3rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; overflow: hidden; box-shadow: 0 4px 8px rgba(43, 24, 16, 0.15);">
                    @if (Auth::user()->avatar && file_exists(public_path('images/avatars/' . Auth::user()->avatar)))
                        <img src="{{ asset('images/avatars/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        👤
                    @endif
                </div>
            </div>
        </div>

        <!-- System Stats Card -->
        <div style="background: white; padding: 1.5rem; border-radius: 0.5rem; border: 2px solid #D4A574; box-shadow: 0 2px 8px rgba(43, 24, 16, 0.1); transition: all 0.2s;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p style="color: #6b4423; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">System Status</p>
                    <p style="font-size: 2.25rem; font-weight: 700; color: #16a34a;">Active</p>
                    <p style="color: #6b4423; font-size: 0.875rem; margin-top: 0.5rem;">System running smoothly</p>
                </div>
                <div style="background: #f0fdf4; color: #16a34a; width: 3rem; height: 3rem; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                    ✓
                </div>
            </div>
        </div>

        <!-- Welcome Card -->
        <div style="background: linear-gradient(135deg, #6B4423 0%, #2C1810 100%); color: white; padding: 1.5rem; border-radius: 0.5rem; border: 2px solid #D4A574; transition: all 0.2s; box-shadow: 0 4px 12px rgba(43, 24, 16, 0.2);">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p style="color: #D4A574; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Coffee Shop</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: white; margin-bottom: 0.5rem;">Welcome!</p>
                    <p style="color: rgba(255,255,255,0.9); font-size: 0.875rem;">Manage your operations</p>
                </div>
                <div style="background: rgba(212, 165, 116, 0.2); color: #D4A574; width: 3rem; height: 3rem; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                    ☕
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links Section -->
    <div style="background: white; border: 2px solid #D4A574; border-radius: 0.5rem; overflow: hidden; box-shadow: 0 2px 8px rgba(43, 24, 16, 0.1);">
        <div style="padding: 1.5rem; border-bottom: 1px solid #D4A574; background: linear-gradient(135deg, #f9fafb 0%, #F5E6D3 100%);">
            <h2 style="font-size: 1.125rem; font-weight: 600; color: #2C1810; margin: 0;">⚡ Quick Actions</h2>
        </div>
        <div style="padding: 1.5rem;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <a href="{{ route('profile.edit') }}" style="padding: 1.25rem; background: #F5E6D3; border: 2px solid #D4A574; border-radius: 0.375rem; text-decoration: none; color: #2C1810; font-weight: 500; text-align: center; transition: all 0.2s; cursor: pointer; hover: transform translateY(-2px);">
                    👤 Edit Your Profile
                </a>
                <a href="{{ route('profile.edit') }}" style="padding: 1.25rem; background: #F5E6D3; border: 2px solid #D4A574; border-radius: 0.375rem; text-decoration: none; color: #2C1810; font-weight: 500; text-align: center; transition: all 0.2s; cursor: pointer;">
                    🎨 Change Avatar
                </a>
                <a href="/" style="padding: 1.25rem; background: #F5E6D3; border: 2px solid #D4A574; border-radius: 0.375rem; text-decoration: none; color: #2C1810; font-weight: 500; text-align: center; transition: all 0.2s; cursor: pointer;">
                    🏠 Go to Home
                </a>
            </div>
        </div>
    </div>

    <!-- Footer Info -->
    <div style="margin-top: 3rem; padding: 1.5rem; background: linear-gradient(135deg, #F5E6D3 0%, #E8D7C3 100%); border: 2px solid #D4A574; border-radius: 0.5rem; text-align: center;">
        <p style="color: #2C1810; margin: 0; font-size: 0.9rem; font-weight: 500;">
            ☕ Coffee Shop Manager • Manage your shop with style • 
            <a href="{{ route('profile.edit') }}" style="color: #8B5A3C; text-decoration: none; font-weight: 600;">Customize your avatar</a>
        </p>
    </div>
@endsection
