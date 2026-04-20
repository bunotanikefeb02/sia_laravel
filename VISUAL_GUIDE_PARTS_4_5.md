# Visual Guide: Parts 4 & 5 - Avatar Management Interface

## What You'll See on the Profile Edit Page

### **URL: http://localhost:8000/profile/edit**

```
┌─────────────────────────────────────────────────────────────────┐
│                     Edit Profile                                │
│  Update your profile information and choose or upload your      │
│  avatar.                                                        │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ Name                                                            │
│ ┌─────────────────────────────────────────────────────────────┐ │
│ │ Test User                                                   │ │
│ └─────────────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ Email                                                           │
│ ┌─────────────────────────────────────────────────────────────┐ │
│ │ test@example.com                                            │ │
│ └─────────────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────────┘

╔═════════════════════════════════════════════════════════════════╗
║                      Your Avatar                               ║
║─────────────────────────────────────────────────────────────────║
║                                                                 ║
║  Current Avatar:                                                ║
║   ┌──────┐                                                      ║
║   │ ☕   │  (Coffee brown avatar displayed)                    ║
║   └──────┘                                                      ║
║                                                                 ║
╠═════════════════════════════════════════════════════════════════╣
║  Choose a Preset Avatar:                                        ║
║                                                                 ║
║  ┌──────┐    ┌──────┐    ┌──────┐                             ║
║  │ ☕   │    │ 🌿   │    │ 🌺   │                             ║
║  │Coffee│    │Green │    │ Coral│                             ║
║  │Brown │    │      │    │ Red  │                             ║
║  │ ◉    │    │ ○    │    │ ○    │  (Radio buttons)           ║
║  └──────┘    └──────┘    └──────┘                             ║
║                                                                 ║
╠═════════════════════════════════════════════════════════════════╣
║  Or Upload Your Own Avatar:                                     ║
║                                                                 ║
║  ┌─────────────────────────────────────────────────────────┐   ║
║  │                                                         │   ║
║  │              [+] Click to upload                        │   ║
║  │           or drag and drop                              │   ║
║  │                                                         │   ║
║  │      PNG, JPG, GIF up to 2MB                            │   ║
║  │                                                         │   ║
║  └─────────────────────────────────────────────────────────┘   ║
║                                                                 ║
║  Selected: [your-image.png]  (appears after file selected)     ║
║                                                                 ║
║  ┌────────────────────┐                                        ║
║  │ Delete Custom Avatar│  (if custom avatar exists)            ║
║  └────────────────────┘                                        ║
║                                                                 ║
╚═════════════════════════════════════════════════════════════════╝

┌─────────────────────────────────────────────────────────────────┐
│ ┌───────────────────┐  ┌──────────────────┐                    │
│ │  Save Changes     │  │  Cancel          │                    │
│ └───────────────────┘  └──────────────────┘                    │
└─────────────────────────────────────────────────────────────────┘
```

---

## Part 4: Preset Avatar Selection Interface

### **Location on Page:** Below "Your Avatar" section

```
╔═══════════════════════════════════════════════════════════════╗
║         Choose a Preset Avatar:                              ║
╠═══════════════════════════════════════════════════════════════╣
║                                                               ║
║  ┌─────────────────┐  ┌─────────────────┐  ┌──────────────┐ ║
║  │    ☕ Coffee    │  │    🌿 Green     │  │   🌺 Coral   │ ║
║  │                 │  │                 │  │              │ ║
║  │     Brown       │  │                 │  │     Red      │ ║
║  │   Avatar SVG    │  │   Avatar SVG    │  │  Avatar SVG  │ ║
║  │                 │  │                 │  │              │ ║
║  │   ◉ Selected    │  │   ○ Not sel.    │  │  ○ Not sel.  │ ║
║  │  (Radio Button) │  │  (Radio Button) │  │(Radio Button)│ ║
║  └─────────────────┘  └─────────────────┘  └──────────────┘ ║
║   avatar-1.svg        avatar-2.svg         avatar-3.svg      ║
║                                                               ║
╚═══════════════════════════════════════════════════════════════╝
```

### **What Happens:**
1. Click radio button under avatar you want
2. Button changes from ○ to ◉ (filled circle)
3. Scroll down and click "Save Changes"
4. ✅ Avatar updates in header and dashboard

---

## Part 5: Custom File Upload Interface

### **Location on Page:** Below "Choose a Preset Avatar" section

```
╔═══════════════════════════════════════════════════════════════╗
║        Or Upload Your Own Avatar:                             ║
╠═══════════════════════════════════════════════════════════════╣
║                                                               ║
║  ┌─────────────────────────────────────────────────────────┐ ║
║  │                                                         │ ║
║  │                        [+]                              │ ║
║  │                                                         │ ║
║  │         Click to upload or drag and drop                │ ║
║  │                                                         │ ║
║  │            PNG, JPG, GIF up to 2MB                      │ ║
║  │                                                         │ ║
║  └─────────────────────────────────────────────────────────┘ ║
║   (Dashed border, interactive)                                ║
║                                                               ║
║  Selected: your-custom-image.png                              ║
║  (This line appears after file is selected)                   ║
║                                                               ║
║  ┌────────────────────────────────┐                          ║
║  │ Delete Custom Avatar           │                          ║
║  │ (Button appears if custom exists)                         │
║  └────────────────────────────────┘                          ║
║                                                               ║
╚═══════════════════════════════════════════════════════════════╝
```

### **User Interactions - Two Ways:**

#### **Method 1: Click Upload**
```
Step 1: User clicks in the dashed box area
        ↓
Step 2: File browser dialog opens (like Windows File Explorer)
        ↓
Step 3: User selects image file (PNG/JPG/GIF)
        ↓
Step 4: File selected, name appears below box
        ↓
Step 5: User clicks "Save Changes"
        ↓
Step 6: File uploaded to: public/images/avatars/avatar-[id]-[time].png
```

#### **Method 2: Drag & Drop**
```
Step 1: User finds image file on computer
        ↓
Step 2: User drags file to dashed box
        ↓
Step 3: User releases (drops) file in box
        ↓
Step 4: File name appears, box border turns blue
        ↓
Step 5: User clicks "Save Changes"
        ↓
Step 6: File uploaded to: public/images/avatars/avatar-[id]-[time].png
```

---

## How Avatar Displays After Saving

### **In Header (Top-Right Corner)**
```
┌────────────────────────────────────────────────────────────────┐
│ Dashboard    Tasks    Customers                                │
│                               ┌────────────────────────────┐   │
│                               │  ☕                         │   │
│                               │  Test User                 │   │
│                               │  Profile                   │   │
│                               └────────────────────────────┘   │
└────────────────────────────────────────────────────────────────┘
```

### **On Dashboard Page**
```
┌────────────────────────────────────────────────────────────────┐
│ Coffee Shop Dashboard                                          │
│ Welcome back! Monitor your orders...                           │
│                                                                │
│ User Avatar: ☕ (displayed in header)                         │
│                                                                │
│ [Stats Cards and Content...]                                  │
└────────────────────────────────────────────────────────────────┘
```

### **On Profile Edit Page**
```
Current Avatar:

    ☕
  (120px)

Displays selected or uploaded avatar
```

---

## Expected Results After Each Action

### **After Selecting Preset Avatar:**
```
Action: Select Green avatar (avatar-2.svg) and click Save
Result:
✅ Radio button shows as selected (filled circle)
✅ Avatar in "Current Avatar" section changes to green
✅ Avatar in header changes to green
✅ Success message appears: "Profile updated successfully!"
✅ Changes persisted in database
```

### **After Uploading Custom Avatar:**
```
Action: Upload custom image and click Save
Result:
✅ File appears in list as "Selected: myimage.png"
✅ Avatar in "Current Avatar" section shows uploaded image
✅ Avatar in header changes to custom image
✅ "Delete Custom Avatar" button appears
✅ Success message: "Profile updated successfully!"
✅ File saved to: public/images/avatars/avatar-1-1713607655.png
✅ Database avatar field updated with filename
```

### **After Deleting Custom Avatar:**
```
Action: Click "Delete Custom Avatar" button
Result:
✅ Custom file removed from server
✅ Database avatar field reset
✅ "Delete Custom Avatar" button disappears
✅ Preset avatars available for selection again
✅ Success message: "Avatar deleted successfully!"
```

---

## Real-World Example: User Journey

### **Sarah's Avatar Workflow:**

**Day 1: Initial Setup**
```
Sarah visits: http://localhost:8000/profile/edit
Sees: 3 preset avatars
Chooses: Green avatar (avatar-2.svg)
Clicks: Save Changes
Result: ✅ Profile shows green avatar everywhere
```

**Day 7: Personalization**
```
Sarah returns to: http://localhost:8000/profile/edit
Decides: Custom photo would be better
Uploads: Her coffee shop photo (sarah-photo.jpg)
Clicks: Save Changes
Result: ✅ Custom photo becomes avatar
        ✅ Old green avatar deleted
        ✅ Photo displays in header
```

**Day 30: Change Mind**
```
Sarah goes back to: http://localhost:8000/profile/edit
Wants: Something simpler
Clicks: Delete Custom Avatar
Chooses: Coral red avatar (avatar-3.svg)
Clicks: Save Changes
Result: ✅ Custom photo removed
        ✅ Coral avatar active
        ✅ All changes saved in database
```

---

## Quick Reference: What Each Part Shows

| Part | What's Visible | Where | How to Test |
|------|----------------|-------|-----------|
| **Part 1** | "Coffee Shop Management System" title | Welcome page | Check browser tab title |
| **Part 2** | Coffee cup banner image | Welcome page | Scroll down on welcome page |
| **Part 3** | "Coffee Shop Manager" logo | Header (all pages) | Look at top-left header text |
| **Part 4** | 3 preset avatar options | /profile/edit page | Go to profile edit, select avatars |
| **Part 5** | File upload form + avatar display | /profile/edit page | Upload custom image, see it update |

---

## Navigation Shortcuts

| Go To | Action |
|-------|--------|
| Welcome Page | http://localhost:8000/ |
| Dashboard | http://localhost:8000/dashboard |
| **Profile (PARTS 4 & 5)** | **http://localhost:8000/profile/edit** |
| Tasks | http://localhost:8000/tasks |
| Customers | http://localhost:8000/customers |

---

## Still Not Seeing Something?

### Check these things:
1. ✅ Make sure artisan server is running: `C:\xampp\xampp\php\php.exe artisan serve`
2. ✅ Server should show: "INFO Server running on http://127.0.0.1:8000"
3. ✅ Hard refresh browser: Ctrl+Shift+R (or Cmd+Shift+R on Mac)
4. ✅ Check URL is exactly: http://localhost:8000/profile/edit
5. ✅ Check console for errors: Press F12 to open Developer Tools

---

## Summary

**Part 4 (Preset Avatars):** ✅ Shows 3 selectable avatar images
**Part 5 (Custom Upload):** ✅ Shows file upload form with drag-and-drop

**Both visible at:** http://localhost:8000/profile/edit
**Test all features:** Select preset → Save → Upload custom → Save → Delete → Repeat
