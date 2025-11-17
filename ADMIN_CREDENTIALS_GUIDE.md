# Admin Credentials Management - Complete Feature Guide

## 🎯 Overview

The **Admin Credentials Management System** is a production-ready feature for managing admin and staff login accounts in the Lamtama funeral service management application.

## ✨ Features

### Core Functionality

✅ **Create Admin/Staff Accounts** - Add new users with role assignment
✅ **Edit Credentials** - Update name, username, email, and password
✅ **Delete Accounts** - Remove accounts with safeguards (prevents deleting last admin)
✅ **View All Credentials** - Beautiful card-based grid display
✅ **Role-Based Access** - Admin (full access) or Staff (limited access)

### User Interface

✅ **Modern UI** - Gradient headers, smooth animations, professional styling
✅ **Responsive Design** - Works on desktop, tablet, and mobile
✅ **Form Validation** - Real-time validation with helpful hints
✅ **Password Strength** - Requires uppercase, lowercase, and numbers
✅ **Visual Feedback** - Success/error messages with color coding
✅ **Modals** - Non-disruptive add/edit/delete workflows

### Security Features

✅ **Password Hashing** - BCrypt encryption for all passwords
✅ **Unique Constraints** - Username and email uniqueness validation
✅ **Password Requirements** - Min 8 chars, uppercase, lowercase, numbers
✅ **Deletion Safeguards** - Prevents removing last admin account
✅ **Error Handling** - Graceful handling of database errors

## 📁 File Structure

```
app/Http/Controllers/Admin/
├── CredentialController.php          # Main controller for CRUD operations

resources/views/admin/credentials/
├── index.blade.php                   # Main credentials management page

routes/
├── web.php                            # Routes for credentials management

resources/views/layouts/
├── admin.blade.php                   # Sidebar link added

config/
└── (no changes)

database/
└── (no migration needed - uses existing users table)
```

## 🔑 Key Routes

| Method | Route                     | Action               |
| ------ | ------------------------- | -------------------- |
| GET    | `/admin/credentials`      | List all credentials |
| POST   | `/admin/credentials`      | Store new credential |
| PUT    | `/admin/credentials/{id}` | Update credential    |
| DELETE | `/admin/credentials/{id}` | Delete credential    |

## 💻 How to Use

### Creating First Admin Account

1. **Start the Application**

    ```
    Open http://127.0.0.1:8000/admin/credentials
    ```

2. **Click "Add Admin" Button**

    - Opens a modal form

3. **Fill in the Form**

    - **Full Name**: e.g., "John Administrator"
    - **Username**: e.g., "john_admin" (3-50 chars, alphanumeric)
    - **Email**: e.g., "john@example.com" (must be unique)
    - **Password**: e.g., "SecurePass123" (must contain uppercase, lowercase, number, min 8 chars)
    - **Role**: Select "Admin" or "Staff"

4. **Click "Save Credentials"**
    - Account is created and password is hashed
    - Success message appears
    - New credential card appears in the grid

### Logging In

1. Go to `http://127.0.0.1:8000/login`
2. Enter Username
3. Enter Password
4. Click "Masuk ke Sistem"

### Editing Credentials

1. Find the credential card in the grid
2. Click the **pencil icon** (edit button)
3. Modify the fields
4. Password field: Leave empty to keep current password, or enter new one
5. Click "Save Credentials"

### Deleting Credentials

1. Find the credential card in the grid
2. Click the **trash icon** (delete button)
3. Confirm deletion in the modal
4. Account is deleted permanently
5. Note: Cannot delete the last admin account

## 🎨 UI Components

### Modal Styles

-   **Gradient Header**: Purple gradient (135deg, #667eea → #764ba2)
-   **Header Text**: White, bold, clear action title
-   **Form Inputs**: Rounded corners, smooth focus transitions
-   **Password Toggle**: Eye icon to show/hide password
-   **Form Hints**: Helpful text explaining requirements

### Card Styles (Credentials Display)

-   **Background**: White with subtle border
-   **Hover Effect**: Border color changes to primary, shadow appears
-   **Info Section**: Name and role badge at top
-   **Action Buttons**: Edit (yellow) and Delete (red)
-   **Details Section**: Shows username, email, created date

### Error/Success Messages

-   **Success**: Green background (#d1fae5), green border
-   **Error**: Red background (#fee2e2), red border
-   **Alert Icon**: Visual indicator of message type

## 🔐 Password Requirements

All passwords must include:

-   ✅ Minimum 8 characters
-   ✅ At least one uppercase letter (A-Z)
-   ✅ At least one lowercase letter (a-z)
-   ✅ At least one number (0-9)

**Valid Examples:**

-   `AdminPass123`
-   `Staff@2025Pass`
-   `Secure88Cred`

**Invalid Examples:**

-   `admin` (no uppercase, no numbers, too short)
-   `PASSWORD123` (no lowercase)
-   `admin123` (no uppercase)

## 🛡️ Security Considerations

### Password Security

-   Passwords are **never shown** in plain text
-   Passwords are **hashed using bcrypt** before storing
-   Password verification uses **secure hashing** during login
-   Password update is **optional** when editing

### Account Protection

-   **Username uniqueness**: Two accounts cannot have same username
-   **Email uniqueness**: Two accounts cannot have same email
-   **Last admin protection**: Cannot delete the only admin account
-   **Role-based access**: Some features may be restricted by role

### Error Handling

-   Database errors are caught and displayed gracefully
-   Users are informed of what went wrong
-   Sensitive error details are not exposed to users

## 📊 User Roles

### Admin Role

-   **Permissions**: Full system access
-   **Can**: Access all admin features including credentials management
-   **Count**: At least 1 must exist (cannot delete all admins)

### Staff Role

-   **Permissions**: Limited access (to be defined per feature)
-   **Can**: Access assigned tasks and specific features
-   **Count**: Can delete all staff accounts if needed

## 🚨 Troubleshooting

### Issue: Database Connection Error

**Symptom**: "No connection could be made... [2002]"
**Solution**:

1. Open Laragon application
2. Click "Start" button
3. Wait for services to turn green
4. Refresh the page

### Issue: Password Validation Error

**Symptom**: "Password must contain uppercase, lowercase, and numbers"
**Solution**:

-   Include uppercase letter (A-Z)
-   Include lowercase letter (a-z)
-   Include number (0-9)
-   Make at least 8 characters long

### Issue: Username Already Taken

**Symptom**: "This username is already taken"
**Solution**:

-   Choose a different username
-   Check existing credentials before choosing a name

### Issue: Cannot Delete Admin

**Symptom**: "Cannot delete the last admin account"
**Solution**:

-   Create a new admin account first
-   Then delete the old one
-   This ensures at least one admin always exists

## 🔧 Technical Details

### Controller Methods

**index()**

-   Lists all users with role in ['admin', 'staff']
-   Orders by creation date (newest first)
-   Returns to `admin.credentials.index` view

**store(Request $request)**

-   Validates all input fields
-   Creates new user with hashed password
-   Returns redirect with success message

**update(Request $request, User $credential)**

-   Validates input with unique-except rules
-   Updates user fields
-   Optional password update
-   Returns redirect with success message

**destroy(User $credential)**

-   Checks if credential is admin/staff
-   Prevents deleting last admin
-   Deletes the user record
-   Returns redirect with success message

### Form Validation Rules

```php
'name' => 'required|string|max:255'
'username' => 'required|string|unique:users,username|min:3|max:50'
'email' => 'required|email|unique:users,email'
'password' => 'required|string|min:8|regex:/[A-Z]/|regex:/[a-z]/|regex:/[0-9]/'
'role' => 'required|in:admin,staff'
```

For updates:

```php
'username' => [
    'required',
    'string',
    Rule::unique('users', 'username')->ignore($credential->id),
]
```

## 📈 Future Enhancements

Possible improvements for future versions:

-   Two-factor authentication (2FA)
-   Password reset via email
-   Credential audit logs
-   Activity tracking per admin
-   Staff permission matrix
-   Login attempt throttling
-   Session management
-   IP whitelisting
-   Automatic password expiration
-   Single sign-on (SSO) integration

## 📚 Related Features

This feature integrates with:

-   **Login System** - Uses created credentials for authentication
-   **Admin Dashboard** - Accessible after login
-   **Order Management** - Uses staff assignments
-   **Consultation Management** - Uses staff assignments
-   **Admin Layout** - Sidebar navigation

## 💡 Best Practices

1. **Create Strong Passwords**

    - Use mix of character types
    - Avoid common words or patterns
    - Use different passwords for different accounts

2. **Manage Accounts Carefully**

    - Regularly review active accounts
    - Remove unused/old staff accounts
    - Keep track of who has admin access

3. **Security First**

    - Always use HTTPS in production
    - Keep passwords confidential
    - Regularly update passwords
    - Monitor login attempts

4. **Backup Strategy**
    - Regularly backup database
    - Document critical admin accounts
    - Test backup restoration

## 📞 Support

For issues or questions:

1. Check SETUP_GUIDE.md for setup instructions
2. Review Laravel logs at `storage/logs/laravel.log`
3. Verify database connection
4. Check .env configuration

---

**Version**: 1.0  
**Last Updated**: November 16, 2025  
**Status**: Production Ready
