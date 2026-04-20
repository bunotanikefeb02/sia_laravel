@extends('layout')

@section('title', 'Edit Profile')

@section('content')
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2.25rem; font-weight: 700; color: #111827; margin-bottom: 0.5rem;">Edit Profile</h1>
        <p style="color: #6b7280; font-size: 1rem;">Update your profile information and choose or upload your avatar.</p>
    </div>

    <!-- Profile Form -->
    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" style="max-width: 600px;">
        @csrf
        @method('PUT')

        <!-- Name Field -->
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--gray-300); border-radius: 0.375rem;">
            @error('name')
                <p style="color: var(--red-600); font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email Field -->
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--gray-300); border-radius: 0.375rem;">
            @error('email')
                <p style="color: var(--red-600); font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
            @enderror
        </div>

        <!-- Avatar Section -->
        <div style="background-color: white; padding: 1.5rem; border-radius: 0.5rem; border: 1px solid var(--gray-200); margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.25rem; font-weight: 600; color: #111827; margin-bottom: 1.5rem;">Your Avatar</h2>

            <!-- Current Avatar Display -->
            @if ($user->avatar && file_exists(public_path('images/avatars/' . $user->avatar)))
                <div style="margin-bottom: 1.5rem;">
                    <p style="color: #6b7280; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem;">Current Avatar:</p>
                    <img src="{{ asset('images/avatars/' . $user->avatar) }}" alt="{{ $user->name }}" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary);">
                    @if (strpos($user->avatar, 'avatar-' . $user->id) !== false)
                        <form action="{{ route('profile.deleteAvatar') }}" method="POST" style="display: inline; margin-top: 1rem;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 0.4rem 0.8rem; font-size: 0.875rem;">Delete Custom Avatar</button>
                        </form>
                    @endif
                </div>
            @endif

            <!-- Preset Avatars -->
            <div style="margin-bottom: 1.5rem;">
                <p style="color: #6b7280; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.75rem;">Choose a Preset Avatar:</p>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(80px, 1fr)); gap: 1rem;">
                    @foreach ($avatars as $avatar)
                        <label style="cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 0.5rem;">
                            <img src="{{ asset('images/avatars/' . $avatar) }}" alt="{{ $avatar }}" style="width: 80px; height: 80px; border-radius: 50%; border: 3px solid transparent; transition: border-color 0.2s;">
                            <input type="radio" name="avatar_preset" value="{{ $avatar }}" {{ $user->avatar === $avatar ? 'checked' : '' }} style="cursor: pointer;">
                            <span style="font-size: 0.75rem; color: #6b7280; text-align: center;">{{ ucfirst(str_replace('-', ' ', str_replace('.svg', '', $avatar))) }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Custom Avatar Upload -->
            <div>
                <p style="color: #6b7280; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.75rem;">Or Upload Your Own Avatar:</p>
                <div style="padding: 1.5rem; border: 2px dashed var(--gray-300); border-radius: 0.5rem; text-align: center; cursor: pointer; transition: all 0.2s;" id="dropZone">
                    <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png,image/jpg,image/gif" style="display: none;">
                    <svg style="width: 2.5rem; height: 2.5rem; color: var(--gray-400); margin: 0 auto 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <p style="color: #6b7280; margin: 0;">Click to upload or drag and drop</p>
                    <p style="color: #9ca3af; font-size: 0.875rem; margin: 0.5rem 0 0 0;">PNG, JPG, GIF up to 2MB</p>
                </div>
                @error('avatar')
                    <p style="color: var(--red-600); font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
                <p id="fileName" style="color: #6b7280; font-size: 0.875rem; margin-top: 0.5rem; display: none;"></p>
            </div>
        </div>

        <!-- Submit Button -->
        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn" style="padding: 0.75rem 1.5rem; font-size: 1rem;">Save Changes</button>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary" style="padding: 0.75rem 1.5rem; font-size: 1rem; text-decoration: none; display: inline-block;">Cancel</a>
        </div>
    </form>

    <script>
        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('avatar');
        const fileName = document.getElementById('fileName');

        // Click to select file
        dropZone.addEventListener('click', () => fileInput.click());

        // Drag and drop
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.style.borderColor = 'var(--primary)';
            dropZone.style.backgroundColor = 'rgba(59, 130, 246, 0.05)';
        });

        dropZone.addEventListener('dragleave', () => {
            dropZone.style.borderColor = 'var(--gray-300)';
            dropZone.style.backgroundColor = 'transparent';
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.style.borderColor = 'var(--gray-300)';
            dropZone.style.backgroundColor = 'transparent';

            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                updateFileName();
            }
        });

        // Handle file input change
        fileInput.addEventListener('change', updateFileName);

        function updateFileName() {
            if (fileInput.files.length > 0) {
                fileName.textContent = 'Selected: ' + fileInput.files[0].name;
                fileName.style.display = 'block';
                dropZone.style.borderColor = 'var(--primary)';
            } else {
                fileName.style.display = 'none';
                dropZone.style.borderColor = 'var(--gray-300)';
            }
        }
    </script>
@endsection
