# Lamtama App - Setup Guide

## Database Connection Issue Resolution

If you're seeing "No connection could be made because the target machine actively refused it (Connection: mysql, SQL...)" errors, follow these steps:

### Step 1: Start Laragon Services

**Option A: Using Laragon GUI** (Recommended)

1. Open Laragon application from: `C:\laragon\laragon.exe`
2. Click the "Start" button or press the power icon
3. Wait for all services to turn green (Apache, MySQL, etc.)
4. Refresh your browser

**Option B: Using Command Prompt (Admin)**

```powershell
# Run Command Prompt as Administrator
net start MySQL80
net start Apache2.4
```

### Step 2: Verify MySQL is Running

```powershell
# Check if MySQL port is listening
netstat -ano | findstr :3306

# Or check service status
Get-Service MySQL80
```

### Step 3: Access the Admin Credentials Manager

Once MySQL is running:

1. **Create First Admin Account:**

    - Go to: `http://127.0.0.1:8000/admin/credentials`
    - Click "Add Admin"
    - Fill in:
        - Full Name: e.g., "System Administrator"
        - Username: e.g., "admin"
        - Email: e.g., "admin@example.com"
        - Password: Must contain uppercase, lowercase, and numbers (min 8 chars)
        - Role: Select "Admin"
    - Click "Save Credentials"

2. **Login to Admin Dashboard:**
    - Go to: `http://127.0.0.1:8000/login`
    - Enter username and password
    - Click Login

### Step 4: Feature Overview

**Admin Dashboard** - View KPIs and sales information

-   Orders, Revenue, Customers, Packages, Ambulances, Coffins, Funerals, Consultations

**Order Management** (`/admin/orders`)

-   View all orders with filtering
-   Verify orders with staff assignment
-   Delete orders with confirmation

**Consultation Management** (`/admin/consultations`)

-   View consultation requests
-   Assign to staff members
-   Track status and scheduling

**Admin Credentials** (`/admin/credentials`)

-   Add new admin/staff accounts
-   Edit existing credentials
-   Delete accounts (with safeguards)
-   View all login credentials

**Other Admin Features:**

-   Customers Management
-   Package Management
-   Coffin Management
-   Funeral Services Management
-   Ambulance Management
-   Teams Management
-   Contact Requests
-   Testimonials Management
-   FAQ Management

### Step 5: Troubleshooting

**Problem: Still getting database connection errors**

-   Verify MySQL service is running: `Get-Service MySQL80`
-   Check if port 3306 is open: `netstat -ano | findstr :3306`
-   Check .env file for correct database credentials:
    ```
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=LamtamaDB
    DB_USERNAME=root
    DB_PASSWORD=
    ```

**Problem: Can't login with new credentials**

-   Make sure password contains uppercase, lowercase, and numbers
-   Check that username is unique (not already taken)
-   Verify email is unique

**Problem: Laragon won't start**

-   Right-click `C:\laragon\laragon.exe` → Run as Administrator
-   Check Windows Services: Services.msc → Find MySQL80 → Check status
-   Restart your computer

### Step 6: Testing Admin Credentials Feature

1. Create multiple admin accounts with different roles
2. Try logging in with each account
3. Edit an admin's name or email
4. View the credentials list
5. Delete a non-critical account

### Admin Account Requirements

-   **Username**: 3-50 characters, alphanumeric, unique
-   **Email**: Valid email format, unique
-   **Password**: Min 8 chars, must include:
    -   Uppercase letter (A-Z)
    -   Lowercase letter (a-z)
    -   Number (0-9)

Example valid password: `SecurePass123`

### Security Notes

-   Passwords are automatically hashed using bcrypt
-   Only admins can access credential management
-   The last admin account cannot be deleted
-   All changes are logged in the database

## Features Created in This Session

✅ **Admin Credentials Management System**

-   Add new admin/staff login accounts
-   Edit existing credentials
-   Delete accounts with confirmation
-   Beautiful card-based UI
-   Gradient headers and modern styling
-   Form validation with helpful hints
-   Password visibility toggle
-   Role-based access (Admin or Staff)

✅ **Order Verification Modal**

-   Minimalist design (no Order ID section)
-   Clean flow: Status → Notes → Staff Assignment
-   Verified button (green) in orders table
-   Delete button (red) in orders table
-   Delete confirmation before removal

✅ **Dashboard Enhancements**

-   Recent consultations widget
-   Sales information with filters
-   KPI cards for all metrics
-   Export functionality

## Database Schema

The application uses the following key tables:

-   `users` - Admin/staff credentials (username, email, password, role)
-   `orders` - Customer orders with status tracking
-   `consultations` - Consultation requests from customers
-   `customers` - Customer information
-   `packages` - Service packages
-   And many more...

## Next Steps

1. Start MySQL and verify connection
2. Create your first admin account
3. Login to the admin dashboard
4. Explore all management features
5. Create additional staff accounts as needed

For questions or issues, check the Laravel logs at: `storage/logs/laravel.log`
