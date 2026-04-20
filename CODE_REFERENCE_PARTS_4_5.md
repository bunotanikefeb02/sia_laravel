# Code Reference: Parts 4 & 5 - Avatar Implementation

## Where to Find the Code

### **File: `resources/views/profile/edit.blade.php`**
This is the main form that displays Parts 4 & 5

### **File: `app/Http/Controllers/ProfileController.php`**
This handles the backend logic for avatar management

---

## Part 4: Preset Avatar Selection - Code

### **Blade Template Code (Profile Edit Form)**

```blade
<!-- Avatar Section - Lines 35-70 -->
<div style="background-color: white; padding: 1.5rem; border-radius: 0.5rem; border: 1px solid var(--gray-200); margin-bottom: 1.5rem;">
    <h2 style="font-size: 1.25rem; font-weight: 600; color: #111827; margin-bottom: 1.5rem;">Your Avatar</h2>

    <!-- Current Avatar Display -->
    @if ($user->avatar && file_exists(public_path('images/avatars/' . $user->avatar)))
        <div style="margin-bottom: 1.5rem;">
            <p style="color: #6b7280; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem;">Current Avatar:</p>
            <img src="{{ asset('images/avatars/' . $user->avatar) }}" alt="{{ $user->name }}" 
                 style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary);">
        </div>
    @endif

    <!-- PART 4: PRESET AVATARS SECTION -->
    <div style="margin-bottom: 1.5rem;">
        <p style="color: #6b7280; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.75rem;">Choose a Preset Avatar:</p>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(80px, 1fr)); gap: 1rem;">
            @foreach ($avatars as $avatar)
                <label style="cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 0.5rem;">
                    <!-- Avatar Image -->
                    <img src="{{ asset('images/avatars/' . $avatar) }}" alt="{{ $avatar }}" 
                         style="width: 80px; height: 80px; border-radius: 50%; border: 3px solid transparent; transition: border-color 0.2s;">
                    
                    <!-- Radio Button -->
                    <input type="radio" name="avatar_preset" value="{{ $avatar }}" 
                           {{ $user->avatar === $avatar ? 'checked' : '' }} 
                           style="cursor: pointer;">
                    
                    <!-- Label Text -->
                    <span style="font-size: 0.75rem; color: #6b7280; text-align: center;">
                        {{ ucfirst(str_replace('-', ' ', str_replace('.svg', '', $avatar))) }}
                    </span>
                </label>
            @endforeach
        </div>
    </div>
```

### **What This Code Does:**

1. **Displays Current Avatar (if exists)**
   - Checks if user has avatar in database
   - Shows avatar image 120px x 120px
   - Adds blue border (primary color)

2. **Shows Preset Avatar Options**
   - Loops through 3 avatars: avatar-1.svg, avatar-2.svg, avatar-3.svg
   - Each shown as 80px x 80px image
   - Radio button for selection (name="avatar_preset")
   - User-friendly label (removes .svg and dashes)
   - Pre-selects current avatar if user already chose one

3. **Form Field Name: `avatar_preset`**
   - This is sent to server when form submitted
   - Contains filename: "avatar-1.svg", "avatar-2.svg", or "avatar-3.svg"

---

## Part 5: Custom File Upload - Code

### **Blade Template Code (Profile Edit Form)**

```blade
<!-- PART 5: CUSTOM FILE UPLOAD SECTION -->
<div>
    <p style="color: #6b7280; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.75rem;">
        Or Upload Your Own Avatar:
    </p>
    
    <!-- Drag & Drop Upload Box -->
    <div style="padding: 1.5rem; border: 2px dashed var(--gray-300); border-radius: 0.5rem; 
                text-align: center; cursor: pointer; transition: all 0.2s;" id="dropZone">
        
        <!-- Hidden File Input -->
        <input type="file" id="avatar" name="avatar" 
               accept="image/jpeg,image/png,image/jpg,image/gif" 
               style="display: none;">
        
        <!-- Upload Icon -->
        <svg style="width: 2.5rem; height: 2.5rem; color: var(--gray-400); margin: 0 auto 0.5rem;" 
             fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        
        <!-- Instructions -->
        <p style="color: #6b7280; margin: 0;">
            Click to upload or drag and drop
        </p>
        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0.5rem 0 0 0;">
            PNG, JPG, GIF up to 2MB
        </p>
    </div>

    <!-- Error Messages (if validation fails) -->
    @error('avatar')
        <p style="color: var(--red-600); font-size: 0.875rem; margin-top: 0.25rem;">
            {{ $message }}
        </p>
    @enderror

    <!-- Selected File Name Display -->
    <p id="fileName" style="color: #6b7280; font-size: 0.875rem; margin-top: 0.5rem; display: none;"></p>

    <!-- Delete Custom Avatar Button (if custom avatar exists) -->
    @if ($user->avatar && strpos($user->avatar, 'avatar-' . $user->id) !== false)
        <form action="{{ route('profile.deleteAvatar') }}" method="POST" style="display: inline; margin-top: 1rem;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" 
                    style="padding: 0.4rem 0.8rem; font-size: 0.875rem;">
                Delete Custom Avatar
            </button>
        </form>
    @endif
</div>
```

### **What This Code Does:**

1. **File Input Element**
   - `name="avatar"` - Form field name
   - `accept="image/..."` - Allows only image files
   - Hidden by default (display: none)

2. **Drag & Drop Zone**
   - id="dropZone" - Used by JavaScript
   - Dashed border (visual indicator)
   - Click-friendly cursor
   - Displays upload icon and instructions

3. **File Name Display**
   - id="fileName" - Updates via JavaScript
   - Shows: "Selected: filename.png"
   - Hidden until file selected

4. **Delete Button**
   - Only shows if user uploaded custom file
   - Uses DELETE method to remove file
   - Route: profile.deleteAvatar
   - Button class: "btn btn-danger"

---

## Part 5: JavaScript for Drag & Drop

### **Blade Template Code (Profile Edit Form)**

```javascript
<!-- JavaScript for File Upload Interaction -->
<script>
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('avatar');
    const fileName = document.getElementById('fileName');

    // Click to select file
    dropZone.addEventListener('click', () => fileInput.click());

    // Drag over effect
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.style.borderColor = 'var(--primary)';
        dropZone.style.backgroundColor = 'rgba(59, 130, 246, 0.05)';
    });

    // Drag leave effect
    dropZone.addEventListener('dragleave', () => {
        dropZone.style.borderColor = 'var(--gray-300)';
        dropZone.style.backgroundColor = 'transparent';
    });

    // Drop file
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

    // Update displayed file name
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
```

### **What This JavaScript Does:**

1. **Click Handler**
   - User clicks dashed box
   - Triggers file input click
   - File browser dialog opens

2. **Drag Over**
   - User drags file over box
   - Border changes to blue (primary color)
   - Background gets light blue tint

3. **Drag Leave**
   - User drags file away
   - Border returns to gray
   - Background returns to normal

4. **Drop Handler**
   - User drops file in box
   - File is assigned to input
   - updateFileName() called

5. **Update File Name**
   - Shows "Selected: filename.png"
   - Border stays blue
   - Ready to submit

---

## Backend Code: ProfileController

### **File: `app/Http/Controllers/ProfileController.php`**

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Show the form for editing the authenticated user's profile.
     */
    public function edit()
    {
        // PART 4: Get list of preset avatars
        $avatars = [
            'avatar-1.svg',
            'avatar-2.svg',
            'avatar-3.svg',
        ];

        return view('profile.edit', [
            'user' => Auth::user(),
            'avatars' => $avatars,  // Passes to Blade template
        ]);
    }

    /**
     * Update the authenticated user's profile.
     * Handles BOTH Part 4 (preset) and Part 5 (custom upload)
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validate input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'avatar_preset' => 'nullable|string|in:avatar-1.svg,avatar-2.svg,avatar-3.svg',
        ]);

        // Update name and email
        $user->name = $validated['name'];
        $user->email = $validated['email'];

        // PART 5: Handle custom file upload
        if ($request->hasFile('avatar')) {
            // Delete old custom avatar if exists
            if ($user->avatar && !str_contains($user->avatar, 'avatar-')) {
                $oldPath = public_path('images/avatars/' . $user->avatar);
                if (file_exists($oldPath)) {
                    unlink($oldPath);  // Delete old file
                }
            }

            // Save new file
            $file = $request->file('avatar');
            $filename = 'avatar-' . $user->id . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/avatars'), $filename);
            $user->avatar = $filename;
        }
        // PART 4: Handle preset avatar selection
        elseif ($request->filled('avatar_preset')) {
            $user->avatar = $validated['avatar_preset'];
        }

        $user->save();

        return redirect()->route('dashboard')->with('success', 'Profile updated successfully!');
    }

    /**
     * Delete the user's custom avatar.
     */
    public function deleteAvatar()
    {
        $user = Auth::user();

        // Only delete if it's custom upload (not preset)
        if ($user->avatar && !str_contains($user->avatar, 'avatar-')) {
            $path = public_path('images/avatars/' . $user->avatar);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $user->avatar = null;
        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Avatar deleted successfully!');
    }
}
```

### **Code Logic Flow:**

#### **For Part 4 (Preset):**
```
User selects preset avatar → Form submitted with avatar_preset=avatar-1.svg
   ↓
Controller validates avatar_preset value
   ↓
Saves 'avatar-1.svg' to database users.avatar column
   ↓
Redirects to dashboard with success message
```

#### **For Part 5 (Custom Upload):**
```
User selects custom image → Form submitted with avatar file
   ↓
Controller validates file (image, max 2MB, PNG/JPG/GIF)
   ↓
Generates unique filename: avatar-[userId]-[timestamp].png
   ↓
Moves file to public/images/avatars/
   ↓
Saves filename to database users.avatar column
   ↓
If old custom file exists, deletes it
   ↓
Redirects to dashboard with success message
```

---

## Routes Code

### **File: `routes/web.php`**

```php
// Profile routes - Avatar management
Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
Route::delete('/profile/avatar', [ProfileController::class, 'deleteAvatar'])->name('profile.deleteAvatar');
```

### **Routes Breakdown:**

| Method | URL | Controller | Function | Purpose |
|--------|-----|-----------|----------|---------|
| GET | /profile/edit | ProfileController | edit() | Display form |
| PUT | /profile/update | ProfileController | update() | Save changes (Part 4 & 5) |
| DELETE | /profile/avatar | ProfileController | deleteAvatar() | Delete custom avatar |

---

## Data Flow Diagram

### **Part 4: Preset Avatar Selection**

```
┌─────────────────────────────────────────────────────────────┐
│ User Visit: http://localhost:8000/profile/edit              │
└──────────────────────────┬──────────────────────────────────┘
                           ↓
┌─────────────────────────────────────────────────────────────┐
│ ProfileController.edit()                                     │
│  - Get preset avatars: [avatar-1.svg, avatar-2.svg, ...]    │
│  - Pass to Blade template                                    │
└──────────────────────────┬──────────────────────────────────┘
                           ↓
┌─────────────────────────────────────────────────────────────┐
│ Blade Template (edit.blade.php)                              │
│  - Loop through $avatars array                               │
│  - Display 3 radio buttons with avatar images                │
│  - Input name="avatar_preset"                                │
└──────────────────────────┬──────────────────────────────────┘
                           ↓
┌─────────────────────────────────────────────────────────────┐
│ User Action: Select Green Avatar & Click Save               │
│  - Form submits via PUT to /profile/update                   │
│  - Sends: avatar_preset = "avatar-2.svg"                     │
└──────────────────────────┬──────────────────────────────────┘
                           ↓
┌─────────────────────────────────────────────────────────────┐
│ ProfileController.update()                                   │
│  - Validates avatar_preset is one of allowed values          │
│  - Saves 'avatar-2.svg' to users.avatar column               │
│  - Calls: $user->save()                                      │
└──────────────────────────┬──────────────────────────────────┘
                           ↓
┌─────────────────────────────────────────────────────────────┐
│ Database Updated                                             │
│  UPDATE users SET avatar = 'avatar-2.svg' WHERE id = 1       │
└──────────────────────────┬──────────────────────────────────┘
                           ↓
┌─────────────────────────────────────────────────────────────┐
│ Redirect to Dashboard                                        │
│  - Avatar now shows as green in header                       │
│  - Success message: "Profile updated successfully!"          │
└─────────────────────────────────────────────────────────────┘
```

### **Part 5: Custom File Upload**

```
┌──────────────────────────────────────────────────────────────┐
│ User Upload: Select custom image & Click Save                │
│  - Selects file: myprofile.png (1.5MB)                       │
│  - Form submits via PUT to /profile/update                   │
│  - Sends: avatar = [file contents]                           │
└────────────────────────┬─────────────────────────────────────┘
                         ↓
┌──────────────────────────────────────────────────────────────┐
│ ProfileController.update()                                    │
│  - Validates file is image, < 2MB, PNG/JPG/GIF              │
│  - Generates filename: avatar-1-1713607655.png               │
│  - Moves file to: public/images/avatars/avatar-1-1713607... │
│  - Deletes old custom file if exists                         │
│  - Saves filename to users.avatar column                     │
└────────────────────────┬─────────────────────────────────────┘
                         ↓
┌──────────────────────────────────────────────────────────────┐
│ Database Updated                                              │
│  UPDATE users SET avatar = 'avatar-1-1713607655.png'...      │
└────────────────────────┬─────────────────────────────────────┘
                         ↓
┌──────────────────────────────────────────────────────────────┐
│ File System Updated                                           │
│  File saved: C:\Dev\project_name\public\images\avatars\      │
│             avatar-1-1713607655.png                           │
└────────────────────────┬─────────────────────────────────────┘
                         ↓
┌──────────────────────────────────────────────────────────────┐
│ Redirect to Dashboard                                         │
│  - Avatar now shows custom image in header                   │
│  - Success message: "Profile updated successfully!"          │
└──────────────────────────────────────────────────────────────┘
```

---

## Files Summary

| File | Lines | Purpose | Part |
|------|-------|---------|------|
| profile/edit.blade.php | 35-70 | Display preset avatars | Part 4 |
| profile/edit.blade.php | 72-140 | Display upload form | Part 5 |
| profile/edit.blade.php | 142-200 | JavaScript for drag-drop | Part 5 |
| ProfileController.php | 10-25 | Get presets & show form | Part 4 |
| ProfileController.php | 32-65 | Handle preset selection | Part 4 |
| ProfileController.php | 32-80 | Handle file upload | Part 5 |
| ProfileController.php | 83-95 | Delete custom avatar | Part 5 |
| routes/web.php | 16-18 | Define routes | Part 4 & 5 |

---

## Now You Know:
- ✅ Where the code is
- ✅ What each line does
- ✅ How form data flows
- ✅ How files are handled
- ✅ How database is updated

**Go to http://localhost:8000/profile/edit and see it in action!** ☕
