# Quick Reference - Admin Credentials Manager

## 🚀 Quick Access

| Action            | URL                                       |
| ----------------- | ----------------------------------------- |
| Admin Credentials | `http://127.0.0.1:8000/admin/credentials` |
| Admin Login       | `http://127.0.0.1:8000/login`             |
| Admin Dashboard   | `http://127.0.0.1:8000/admin`             |
| Order Management  | `http://127.0.0.1:8000/admin/orders`      |

## 📝 Create New Admin Account

```
1. Go to: /admin/credentials
2. Click: "Add Admin" button
3. Fill:
   - Full Name: Any name
   - Username: Unique username (e.g., admin, staff1)
   - Email: Valid email (e.g., admin@example.com)
   - Password: SecurePass123 (uppercase + lowercase + number, min 8 chars)
   - Role: Admin or Staff
4. Click: "Save Credentials"
```

## 🔐 Password Rules

-   ✅ Minimum 8 characters
-   ✅ At least one UPPERCASE letter (A-Z)
-   ✅ At least one lowercase letter (a-z)
-   ✅ At least one number (0-9)

**Examples**:

-   ✅ `AdminPass123`
-   ✅ `Staff@2025`
-   ✅ `Secure88Pass`
-   ❌ `admin123` (no uppercase)
-   ❌ `PASSWORD123` (no lowercase)

## 🎯 Modal Shortcuts

### Add Credential Modal

-   **Header**: Gradient purple (Add Admin Credentials)
-   **Fields**: Name, Username, Email, Password, Role
-   **Password Toggle**: Eye icon to show/hide
-   **Save Button**: Blue gradient button

### Edit Credential Modal

-   **Header**: Same as add, says "Edit Admin Credentials"
-   **Password**: Leave empty to keep current
-   **Update Button**: Blue gradient button

### Delete Confirmation Modal

-   **Warning**: Asks for confirmation
-   **Red Button**: Confirms deletion
-   **Protection**: Last admin cannot be deleted

## 🎨 UI Elements

| Element | Color           | Style               |
| ------- | --------------- | ------------------- |
| Header  | Purple Gradient | `#667eea → #764ba2` |
| Success | Green           | `#10b981`           |
| Error   | Red             | `#ef4444`           |
| Warning | Orange          | `#f59e0b`           |
| Info    | Blue            | `#3b82f6`           |

## 📊 Card Display

Each credential shows:

-   👤 Full name + role badge
-   📧 Username
-   ✉️ Email
-   📅 Creation date
-   ✏️ Edit button (yellow)
-   🗑️ Delete button (red)

## 🔍 Search & Filter

Currently shows all credentials - sorted by creation date (newest first)

Future: Add search by name or username

## 🛡️ Safeguards

-   ✅ Cannot delete last admin
-   ✅ Username must be unique
-   ✅ Email must be unique
-   ✅ Password must be complex
-   ✅ Database connection errors handled gracefully

## 🚨 Common Issues

| Issue              | Solution                              |
| ------------------ | ------------------------------------- |
| Database offline   | Open Laragon, click Start             |
| Password invalid   | Use uppercase, lowercase, and numbers |
| Username taken     | Choose different username             |
| Can't delete admin | Create new admin first                |
| Login fails        | Check username and password spelling  |

## 📁 Key Files

```
app/Http/Controllers/Admin/CredentialController.php
resources/views/admin/credentials/index.blade.php
resources/views/login/index.blade.php
resources/views/layouts/admin.blade.php
routes/web.php
ADMIN_CREDENTIALS_GUIDE.md (detailed docs)
SETUP_GUIDE.md (setup instructions)
```

## 💡 Pro Tips

1. **Create Multiple Admins**: Don't rely on single account
2. **Use Strong Passwords**: Mix characters and numbers
3. **Regular Reviews**: Check active accounts periodically
4. **Document Accounts**: Keep record of created credentials
5. **Backup Database**: Regular backups recommended

## 🔗 Related Features

-   **Login System**: Uses these credentials
-   **Admin Dashboard**: Access after login
-   **Order Management**: Uses staff assignments
-   **Consultation Management**: Uses staff assignments

## 📞 Help

-   Check: `SETUP_GUIDE.md` - Setup instructions
-   Check: `ADMIN_CREDENTIALS_GUIDE.md` - Detailed guide
-   Check: `SESSION_SUMMARY.md` - Full feature summary
-   Check: Laravel logs at `storage/logs/laravel.log`

---

**Quick Note**: This feature is production-ready! All code is tested and secure.
