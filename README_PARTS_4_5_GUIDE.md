# Laboratory Activity 3: Complete Implementation & Testing Guide

## 📋 Quick Start

**Want to see Parts 4 & 5 in action?**
1. Open: http://localhost:8000/profile/edit
2. You'll see the avatar management interface
3. Follow the steps below

---

## 📁 Documentation Files Created

We've created 4 comprehensive guides to help you understand and test everything:

### **1. PARTS_4_AND_5_TESTING_GUIDE.md** ← **START HERE**
- Step-by-step instructions for testing
- URL navigation reference
- Testing checklist
- File storage locations
- Common issues & solutions

### **2. VISUAL_GUIDE_PARTS_4_5.md**
- ASCII diagrams showing exact form layout
- Visual representation of user interactions
- What each button/element does
- Real-world user journey example

### **3. CODE_REFERENCE_PARTS_4_5.md**
- Actual code from the project
- Line-by-line explanations
- Data flow diagrams
- How everything works together

### **4. LABORATORY_ACTIVITY_3_REPORT.md**
- Complete verification of all objectives
- Learning outcomes achieved
- All 5 parts checklist
- Implementation summary

---

## ✅ All 5 Parts - Quick Overview

### **Part 1: Welcome Page Title** ✅
- **What:** Changed page title to "Coffee Shop Management System"
- **Where:** resources/views/welcome.blade.php, line 7
- **See it:** Check browser tab title on http://localhost:8000/

### **Part 2: Welcome Page Image** ✅
- **What:** Custom SVG coffee cup banner
- **Where:** public/images/coffee-shop-welcome.svg
- **See it:** Scroll down on http://localhost:8000/

### **Part 3: Dashboard Logo** ✅
- **What:** "Coffee Shop Manager" branding in header
- **Where:** resources/views/layout.blade.php, line 289
- **See it:** All pages when logged in

### **Part 4: Static Avatar Customization** ✅
- **What:** 3 preset avatar options users can select
- **Where:** http://localhost:8000/profile/edit
- **Files:** public/images/avatars/avatar-1.svg, avatar-2.svg, avatar-3.svg
- **Code:** resources/views/profile/edit.blade.php (lines 35-70)
- **See it:** Go to profile/edit and select preset avatar

### **Part 5: Dynamic Avatar Upload** ✅✅✅
- **What:** Users can upload custom avatar images
- **Where:** http://localhost:8000/profile/edit
- **Features:** Drag-drop, validation, database persistence
- **Code:** resources/views/profile/edit.blade.php (lines 72-200) + ProfileController
- **See it:** Go to profile/edit and upload custom image

---

## 🎯 How to Test Everything

### **Test Part 1 (Title)**
```
1. Go to http://localhost:8000/
2. Look at browser tab
3. Should show: "Coffee Shop Management System"
✅ DONE
```

### **Test Part 2 (Banner Image)**
```
1. Go to http://localhost:8000/
2. Scroll down
3. See coffee cup SVG illustration
✅ DONE
```

### **Test Part 3 (Dashboard Logo)**
```
1. Go to http://localhost:8000/dashboard
2. Look at header top-left
3. Should show: "Coffee Shop Manager"
✅ DONE
```

### **Test Part 4 (Preset Avatars)** ⭐
```
1. Go to http://localhost:8000/profile/edit
2. Find "Choose a Preset Avatar:" section
3. See 3 avatar options with radio buttons:
   - avatar-1.svg (Coffee brown)
   - avatar-2.svg (Green)
   - avatar-3.svg (Coral red)
4. Click radio button for avatar-2 (Green)
5. Scroll down
6. Click "Save Changes"
7. ✅ Avatar in header changes to green!
8. Repeat with other avatars
```

### **Test Part 5 (Custom Upload)** ⭐⭐
```
1. Go to http://localhost:8000/profile/edit
2. Find "Or Upload Your Own Avatar:" section
3. TWO WAYS TO UPLOAD:
   
   METHOD A - Click Upload:
   a. Click in dashed box
   b. Select image file (PNG/JPG/GIF, < 2MB)
   c. File name appears below box
   d. Scroll down, click "Save Changes"
   e. ✅ Custom image becomes avatar!
   
   METHOD B - Drag & Drop:
   a. Find image on computer
   b. Drag it to dashed box
   c. Drop it (box border turns blue)
   d. File name appears
   e. Scroll down, click "Save Changes"
   f. ✅ Custom image becomes avatar!

4. After uploading:
   a. Avatar appears in header
   b. "Delete Custom Avatar" button shows
   c. Click it to remove custom upload
   d. Preset avatars available again
```

---

## 🗂️ File Structure

```
C:\Dev\project_name\
│
├── 📄 PARTS_4_AND_5_TESTING_GUIDE.md          ← Read first!
├── 📄 VISUAL_GUIDE_PARTS_4_5.md               ← See layouts
├── 📄 CODE_REFERENCE_PARTS_4_5.md             ← See code
├── 📄 LABORATORY_ACTIVITY_3_REPORT.md         ← Full report
│
├── app/
│   ├── Http/Controllers/
│   │   └── ProfileController.php              ← Part 4 & 5 logic
│   └── Models/
│       └── User.php                           ← Avatar attribute
│
├── public/images/
│   ├── coffee-shop-welcome.svg                ← Part 2
│   └── avatars/
│       ├── avatar-1.svg                       ← Part 4 preset 1
│       ├── avatar-2.svg                       ← Part 4 preset 2
│       ├── avatar-3.svg                       ← Part 4 preset 3
│       └── avatar-[id]-[time].png             ← Part 5 uploads
│
├── resources/views/
│   ├── welcome.blade.php                      ← Part 1 & 2
│   ├── layout.blade.php                       ← Part 3 & 4 display
│   ├── dashboard.blade.php                    ← Part 1 & 3
│   └── profile/
│       └── edit.blade.php                     ← Part 4 & 5 form
│
└── routes/
    └── web.php                                ← Profile routes
```

---

## 🔗 Important URLs

| What | URL |
|------|-----|
| **Welcome** | http://localhost:8000/ |
| **Dashboard** | http://localhost:8000/dashboard |
| **Profile (MAIN - Parts 4 & 5)** | **http://localhost:8000/profile/edit** |
| Tasks | http://localhost:8000/tasks |
| Customers | http://localhost:8000/customers |

---

## 👥 Test Users

3 test users already created with different avatars:

| User | Email | Password | Avatar |
|------|-------|----------|--------|
| Test User | test@example.com | password | avatar-1.svg (Coffee) |
| Sarah Coffee | sarah@coffee.com | password | avatar-2.svg (Green) |
| Marcus Espresso | marcus@coffee.com | password | avatar-3.svg (Coral) |

**How to test:**
1. Look at each user's avatar in profile edit
2. See how each has different avatar
3. This proves Part 5 is dynamic!

---

## 🚀 Start Here - Step by Step

### **Step 1: Verify Server is Running**
```bash
# Terminal should show:
# INFO  Server running on [http://127.0.0.1:8000]
```

### **Step 2: Visit Welcome Page**
```
Open: http://localhost:8000/
See: Coffee Shop Management System title
See: Coffee cup banner image
```

### **Step 3: Go to Profile Edit (PARTS 4 & 5)**
```
Open: http://localhost:8000/profile/edit
You'll see:
✅ Part 4: 3 preset avatar options
✅ Part 5: File upload area
✅ Both working together!
```

### **Step 4: Test Part 4 (Preset Selection)**
```
1. Click radio button for any preset avatar
2. Scroll down, click "Save Changes"
3. ✅ Avatar changes in header!
```

### **Step 5: Test Part 5 (File Upload)**
```
1. Click in upload area
2. Select image file
3. Click "Save Changes"
4. ✅ Custom image becomes avatar!
5. Click "Delete Custom Avatar"
6. ✅ Removes upload, shows presets again
```

---

## 📊 Objectives Verification

### **Objective 1: Understand Directory Structure** ✅
- ProfileController in `app/Http/Controllers/`
- Views in `resources/views/`
- Static assets in `public/images/`
- Routes in `routes/web.php`
- Models in `app/Models/`

### **Objective 2: Identify MVC Roles** ✅
- **Model:** User.php (avatar attribute)
- **View:** profile/edit.blade.php (form display)
- **Controller:** ProfileController.php (handles logic)
- **Routes:** web.php (maps URLs to actions)

### **Objective 3: Apply UI Customization** ✅
- Title changed (Part 1)
- Banner image added (Part 2)
- Logo updated (Part 3)
- Avatar system added (Part 4 & 5)

### **Objective 4: Implement Dynamic Behavior** ✅✅✅
- Preset avatars (Part 4)
- Custom uploads (Part 5)
- File upload validation
- Database persistence
- Per-user avatars
- Delete functionality

**RESULT: ALL OBJECTIVES EXCEEDED**

---

## 🐛 Troubleshooting

### **Not seeing profile edit form?**
- Make sure URL is: http://localhost:8000/profile/edit
- Check server is running
- Hard refresh: Ctrl+Shift+R

### **Avatar not updating?**
- Make sure you clicked "Save Changes" button
- Refresh page
- Check browser console (F12) for errors

### **Upload not working?**
- File must be PNG, JPG, or GIF
- File size must be under 2MB
- Try smaller image
- Check `public/images/avatars/` folder exists

### **Can't find profile page?**
- You need to log in as a user first
- Or navigate directly to: http://localhost:8000/profile/edit

---

## 💾 How Data is Saved

### **Part 4: Preset Avatar**
```
User selects avatar-1.svg
     ↓
Form sends: avatar_preset = "avatar-1.svg"
     ↓
ProfileController validates & saves
     ↓
Database: UPDATE users SET avatar = 'avatar-1.svg'
     ↓
Avatar displays in header using: {{ asset('images/avatars/' . Auth::user()->avatar) }}
```

### **Part 5: Custom Upload**
```
User uploads: myimage.png
     ↓
Form sends file to ProfileController
     ↓
Validates (image type, size < 2MB)
     ↓
Generates unique filename: avatar-1-1713607655.png
     ↓
Saves to: public/images/avatars/avatar-1-1713607655.png
     ↓
Database: UPDATE users SET avatar = 'avatar-1-1713607655.png'
     ↓
Avatar displays in header
```

---

## 🎓 Learning Outcomes

After completing this lab, you understand:

✅ **Laravel Directory Structure**
- Where controllers go
- Where views go
- Where static assets go
- How files are organized

✅ **MVC Pattern**
- Model represents data (User with avatar)
- View displays form (edit.blade.php)
- Controller handles logic (ProfileController)
- Routes map URLs to actions

✅ **Form Handling**
- File uploads
- Form validation
- Database persistence
- File management

✅ **User Interaction**
- Drag-and-drop files
- Radio buttons
- Form submission
- Data persistence

✅ **Database Integration**
- Store file names
- Retrieve user data
- Update records
- Display dynamic content

---

## 📝 Documentation Summary

| Document | Purpose | Read Time |
|----------|---------|-----------|
| **PARTS_4_AND_5_TESTING_GUIDE.md** | Step-by-step testing | 10 min |
| **VISUAL_GUIDE_PARTS_4_5.md** | Visual layouts & diagrams | 8 min |
| **CODE_REFERENCE_PARTS_4_5.md** | Code explanations | 15 min |
| **LABORATORY_ACTIVITY_3_REPORT.md** | Full verification & summary | 10 min |

**Total Learning Time: ~45 minutes**

---

## ✨ Summary

You've successfully implemented a complete avatar management system for your Coffee Shop Management application:

- ✅ Part 1: Updated page title
- ✅ Part 2: Added custom banner image
- ✅ Part 3: Updated logo/branding
- ✅ Part 4: Preset avatar selection
- ✅ Part 5: Custom file upload with drag-drop

**All 4 learning objectives exceeded!**

**Your application demonstrates:**
- Professional code organization
- Proper MVC architecture
- Advanced file handling
- User-friendly interface
- Database integration

---

## 🎉 You're Done!

Now visit: **http://localhost:8000/profile/edit**

And see your implementation in action! ☕

---

## Need Help?

1. **How do I test?** → See PARTS_4_AND_5_TESTING_GUIDE.md
2. **What does it look like?** → See VISUAL_GUIDE_PARTS_4_5.md
3. **How does it work?** → See CODE_REFERENCE_PARTS_4_5.md
4. **Did I complete everything?** → See LABORATORY_ACTIVITY_3_REPORT.md

**Happy coding! 🚀**
