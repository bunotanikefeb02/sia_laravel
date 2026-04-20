# How to Test Parts 4 & 5: Avatar Customization and Dynamic Avatar System

## Quick Navigation Guide

### **Access Points:**
- Welcome Page: http://localhost:8000
- Dashboard: http://localhost:8000/dashboard
- Profile/Avatar Manager: http://localhost:8000/profile/edit

---

## **Part 4: Customize the User Avatar (Static Avatars)**

### Step-by-Step Instructions:

#### **Step 1: Navigate to Profile Edit Page**
1. Go to http://localhost:8000/profile/edit
2. OR Click on the avatar in the top-right corner of any authenticated page

#### **Step 2: View Current Avatar**
- You'll see your current avatar displayed
- If you don't have a custom avatar, a default user icon appears

#### **Step 3: Choose from Preset Avatars**
In the "Choose a Preset Avatar" section, you'll see 3 static avatar options:

**Option 1: Coffee Brown Avatar** ☕
- File: avatar-1.svg
- Color Theme: Brown/Coffee
- Represents: Coffee-themed persona
- Action: Click the radio button to select

**Option 2: Green Avatar** 🌿
- File: avatar-2.svg
- Color Theme: Green
- Represents: Fresh/Nature persona
- Action: Click the radio button to select

**Option 3: Coral Red Avatar** 🌺
- File: avatar-3.svg
- Color Theme: Coral/Red
- Represents: Vibrant persona
- Action: Click the radio button to select

#### **Step 4: Save Your Selection**
1. Click the radio button next to your preferred avatar
2. Scroll down to "Save Changes" button
3. Click "Save Changes"
4. ✅ Your profile now displays the selected avatar!

---

## **Part 5: Make the Avatar Dynamic (File Upload)**

### Step-by-Step Instructions:

#### **Step 1: Navigate to Profile Edit Page**
- Go to http://localhost:8000/profile/edit

#### **Step 2: Upload Custom Avatar**

In the "Or Upload Your Own Avatar:" section, you have two ways to upload:

**Method A: Click to Upload**
1. Click anywhere in the dashed box
2. A file browser dialog appears
3. Select an image file (PNG, JPG, GIF, max 2MB)
4. File automatically appears in upload area

**Method B: Drag and Drop**
1. Find an image file on your computer
2. Drag it to the dashed box area
3. Drop it in the upload zone
4. File is immediately selected

#### **Step 3: Verify File Selection**
- You'll see "Selected: [filename.png]" appear below the upload box
- The box border changes to blue (indicating file ready)

#### **Step 4: Save Your Custom Avatar**
1. Click "Save Changes" button
2. The file is uploaded to: `public/images/avatars/avatar-[userId]-[timestamp].png`
3. ✅ Your custom avatar is now saved!

#### **Step 5: View Your Avatar Everywhere**
After saving, your avatar appears in:
- ✅ Top-right corner of header (all pages)
- ✅ Profile edit page
- ✅ Dashboard
- ✅ Next to your name in navigation

#### **Step 6: Delete Custom Avatar (Optional)**
If you uploaded a custom avatar:
1. A "Delete Custom Avatar" button appears
2. Click it to remove your custom upload
3. You can then select a preset avatar instead

---

## **Dynamic Avatar Feature Demonstrations**

### **Test Case 1: Different Users, Different Avatars**

**User 1: Test User**
- Email: test@example.com
- Password: password
- Avatar: avatar-1.svg (Coffee brown)
- Navigate to: http://localhost:8000/profile/edit

**User 2: Sarah Coffee**
- Email: sarah@coffee.com
- Password: password
- Avatar: avatar-2.svg (Green)
- Navigate to: http://localhost:8000/profile/edit

**User 3: Marcus Espresso**
- Email: marcus@coffee.com
- Password: password
- Avatar: avatar-3.svg (Coral red)
- Navigate to: http://localhost:8000/profile/edit

**Expected Result:** ✅ Each user displays their unique avatar

---

### **Test Case 2: Custom File Upload**

1. **Login as any user** (e.g., test@example.com)
2. **Navigate to** http://localhost:8000/profile/edit
3. **Upload a custom image:**
   - Supported formats: PNG, JPG, GIF
   - Max size: 2MB
   - Example: Your photo, logo, or custom image
4. **Click "Save Changes"**
5. **Verify:** Avatar updates in header and profile page
6. **Logout and Login:** Avatar persists in database

---

## **URL Quick Reference**

| Page | URL | Purpose |
|------|-----|---------|
| Welcome | `http://localhost:8000/` | Landing page with coffee theme |
| Dashboard | `http://localhost:8000/dashboard` | Main dashboard view |
| Profile Edit | `http://localhost:8000/profile/edit` | Avatar management page |
| Tasks | `http://localhost:8000/tasks` | Task list |
| Customers | `http://localhost:8000/customers` | Customer list |

---

## **Avatar Storage Locations**

### **Preset Avatars (Static)**
Located at: `public/images/avatars/`
- `avatar-1.svg` - Coffee brown preset
- `avatar-2.svg` - Green preset
- `avatar-3.svg` - Coral red preset

### **Custom Avatars (Dynamic)**
Located at: `public/images/avatars/`
- `avatar-[userId]-[timestamp].png` - User's custom upload
- Example: `avatar-1-1713607655.png`

### **Welcome Banner**
Located at: `public/images/`
- `coffee-shop-welcome.svg` - Welcome page coffee illustration

---

## **Testing Checklist**

### Part 4: Preset Avatar Selection
- [ ] Navigate to /profile/edit
- [ ] See 3 preset avatar options
- [ ] Select Coffee brown avatar
- [ ] Click Save Changes
- [ ] Verify avatar updates in header
- [ ] Select Green avatar
- [ ] Click Save Changes
- [ ] Verify avatar changes
- [ ] Select Coral red avatar
- [ ] Click Save Changes
- [ ] Verify avatar changes

### Part 5: Custom Avatar Upload
- [ ] Navigate to /profile/edit
- [ ] Click upload box
- [ ] Select an image file (PNG, JPG, GIF)
- [ ] See filename appear
- [ ] Click Save Changes
- [ ] Verify custom avatar appears in header
- [ ] Check avatar persists on page refresh
- [ ] Click "Delete Custom Avatar" button
- [ ] Verify it removes custom upload
- [ ] Select preset avatar again
- [ ] Click Save Changes

### Dynamic Behavior Verification
- [ ] Create/login as Test User (avatar-1)
- [ ] Create/login as Sarah (avatar-2)
- [ ] Create/login as Marcus (avatar-3)
- [ ] Verify each shows different avatar
- [ ] Upload custom avatar as one user
- [ ] Verify other users' avatars unchanged
- [ ] Verify avatar displays on all pages
- [ ] Verify avatar persists after logout/login

---

## **Common Issues & Solutions**

### **Issue: Avatar not showing in header**
**Solution:**
1. Make sure you're logged in as a user
2. Refresh the page (Ctrl+R)
3. Check that avatar file exists in `public/images/avatars/`

### **Issue: File upload shows "Required" error**
**Solution:**
1. Make sure file size is under 2MB
2. File must be PNG, JPG, GIF, or JPEG
3. Try selecting file again with proper format

### **Issue: Custom avatar not saving**
**Solution:**
1. Check that `public/images/avatars/` folder exists
2. Ensure folder has write permissions
3. Try a smaller file (under 1MB)
4. Refresh page to see if it saved

### **Issue: Avatar doesn't update after saving**
**Solution:**
1. Hard refresh browser (Ctrl+Shift+R)
2. Clear browser cache
3. Check browser console for errors (F12)

---

## **File Structure**

```
project_name/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── ProfileController.php (Handles avatar logic)
│   └── Models/
│       └── User.php (Contains avatar attribute)
├── public/
│   └── images/
│       ├── coffee-shop-welcome.svg (Part 2 banner)
│       └── avatars/
│           ├── avatar-1.svg (Part 4 preset 1)
│           ├── avatar-2.svg (Part 4 preset 2)
│           ├── avatar-3.svg (Part 4 preset 3)
│           └── avatar-[userId]-[timestamp].png (Part 5 custom uploads)
├── resources/
│   └── views/
│       ├── welcome.blade.php (Part 1 & 2)
│       ├── layout.blade.php (Part 3 & 4)
│       ├── dashboard.blade.php (Part 1 & 3)
│       └── profile/
│           └── edit.blade.php (Part 4 & 5 - AVATAR FORM)
└── routes/
    └── web.php (Routes for profile management)
```

---

## **Key Files for Parts 4 & 5**

### **ProfileController.php**
- Location: `app/Http/Controllers/ProfileController.php`
- Methods:
  - `edit()` - Shows profile form with avatar options
  - `update()` - Saves avatar (preset or upload)
  - `deleteAvatar()` - Removes custom avatar

### **Profile Edit Form**
- Location: `resources/views/profile/edit.blade.php`
- Features:
  - Name and email fields
  - 3 preset avatar selections
  - Drag-and-drop file upload
  - Delete custom avatar button
  - Save Changes button

### **Layout Header**
- Location: `resources/views/layout.blade.php` (lines 315-330)
- Displays:
  - Current user's avatar
  - User's name
  - Link to profile page

---

## **Database Schema**

### **Users Table**
```sql
id: integer (primary key)
name: string
email: string (unique)
password: string (hashed)
avatar: string (nullable) - stores filename
created_at: timestamp
updated_at: timestamp
```

**Avatar Values:**
- NULL or not set = Shows default user icon
- "avatar-1.svg" = Preset 1 (Coffee brown)
- "avatar-2.svg" = Preset 2 (Green)
- "avatar-3.svg" = Preset 3 (Coral red)
- "avatar-1-1713607655.png" = Custom upload for user 1

---

## **Summary**

### **Part 4: Static Avatar Selection ✅**
Users can choose from 3 pre-designed avatar images (preset avatars stored as SVG files)

### **Part 5: Dynamic Avatar Upload ✅**
Users can upload their own custom avatar image files, which are dynamically displayed and persisted in the database

### **Both Features Working Together:**
- Preset avatars for quick selection
- Custom upload for personalization
- All avatars display dynamically per user
- Changes persist in database
- Avatar visible throughout application

---

## **Now You're Ready to Test!**

1. ✅ Start the server: `C:\xampp\xampp\php\php.exe artisan serve`
2. ✅ Go to: http://localhost:8000/profile/edit
3. ✅ Test preset avatars (Part 4)
4. ✅ Test file upload (Part 5)
5. ✅ Verify avatars display correctly

**Enjoy your Coffee Shop Management System! ☕**
