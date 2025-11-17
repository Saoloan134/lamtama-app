@extends('layouts.admin')

@section('title', 'Admin Credentials Setup')
@section('header', 'Admin Credentials Setup Guide')

@push('styles')
<style>
    .setup-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .setup-card {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border-left: 4px solid #667eea;
    }

    .setup-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: #1a202c;
    }

    .setup-text {
        font-size: 1rem;
        line-height: 1.6;
        color: #6b7280;
        margin-bottom: 1rem;
    }

    .code-block {
        background: #f3f4f6;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 1rem;
        margin: 1rem 0;
        font-family: 'Courier New', monospace;
        font-size: 0.9rem;
        overflow-x: auto;
    }

    .steps {
        list-style: none;
        padding: 0;
        margin: 1rem 0;
    }

    .steps li {
        padding: 0.75rem 0;
        padding-left: 2rem;
        position: relative;
        color: #6b7280;
    }

    .steps li::before {
        content: attr(data-step);
        position: absolute;
        left: 0;
        width: 1.5rem;
        height: 1.5rem;
        background: #667eea;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.8rem;
    }

    .btn-navigate {
        display: inline-block;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        margin-top: 1rem;
    }

    .btn-navigate:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }

    .feature-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-top: 1.5rem;
    }

    .feature-item {
        background: linear-gradient(135deg, #f8f9ff 0%, #f0f4ff 100%);
        padding: 1.5rem;
        border-radius: 12px;
        border: 1px solid #e0e7ff;
    }

    .feature-icon {
        font-size: 2rem;
        margin-bottom: 0.75rem;
    }

    .feature-title {
        font-weight: 600;
        color: #1a202c;
        margin-bottom: 0.5rem;
    }

    .feature-text {
        font-size: 0.9rem;
        color: #6b7280;
    }

    .status-badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-size: 0.9rem;
        font-weight: 600;
        margin: 1rem 0;
    }

    .status-ready {
        background: #d1fae5;
        color: #065f46;
        border-left: 3px solid #10b981;
    }

    .status-coming {
        background: #fef3c7;
        color: #92400e;
        border-left: 3px solid #f59e0b;
    }
</style>
@endpush

@section('content')
<div class="setup-container">
    <!-- Header Card -->
    <div class="setup-card">
        <div class="setup-title">🎉 Admin Credentials Management System</div>
        <p class="setup-text">
            Your admin credentials management system is now fully installed and ready to use! This powerful feature allows you to create, edit, and manage admin and staff user accounts with professional UI and robust security.
        </p>
        <span class="status-badge status-ready">✓ Ready to Use</span>
    </div>

    <!-- Features Card -->
    <div class="setup-card">
        <div class="setup-title">✨ Key Features</div>
        <div class="feature-grid">
            <div class="feature-item">
                <div class="feature-icon">👤</div>
                <div class="feature-title">Add Admin Accounts</div>
                <div class="feature-text">Create new admin and staff user accounts with validation and security checks.</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">✏️</div>
                <div class="feature-title">Edit Credentials</div>
                <div class="feature-text">Modify admin details, roles, and passwords easily from a beautiful UI.</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🔐</div>
                <div class="feature-title">Security</div>
                <div class="feature-text">Password hashing, validation, and role-based access control built-in.</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🗑️</div>
                <div class="feature-title">Delete with Safety</div>
                <div class="feature-text">Confirmation dialogs and prevention of deleting the last admin account.</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📱</div>
                <div class="feature-title">Responsive Design</div>
                <div class="feature-text">Works perfectly on desktop, tablet, and mobile devices.</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">⚡</div>
                <div class="feature-title">Fast & Smooth</div>
                <div class="feature-text">Modal-based UI with smooth animations and professional styling.</div>
            </div>
        </div>
    </div>

    <!-- How to Use Card -->
    <div class="setup-card">
        <div class="setup-title">📖 How to Use</div>
        <p class="setup-text">Follow these simple steps to start managing admin credentials:</p>
        <ul class="steps">
            <li data-step="1">Navigate to <strong>Admin Credentials</strong> from the sidebar menu</li>
            <li data-step="2">Click the <strong>Add Admin</strong> button</li>
            <li data-step="3">Fill in the form with:
                <div style="margin-top: 0.5rem; margin-left: 1rem;">
                    • Full Name<br>
                    • Username (unique, alphanumeric)<br>
                    • Email (unique)<br>
                    • Password (min 8 chars: uppercase, lowercase, numbers)<br>
                    • Role (Admin or Staff)
                </div>
            </li>
            <li data-step="4">Click <strong>Save Credentials</strong></li>
            <li data-step="5">New account is ready to login!</li>
        </ul>
    </div>

    <!-- Security Features Card -->
    <div class="setup-card">
        <div class="setup-title">🔒 Security Features</div>
        <div class="setup-text">
            Your credentials management system includes multiple security layers:
        </div>
        <ul class="steps">
            <li data-step="✓">Passwords are hashed using bcrypt (irreversible)</li>
            <li data-step="✓">Unique username and email validation</li>
            <li data-step="✓">Password strength requirements enforced</li>
            <li data-step="✓">Role-based access control (Admin/Staff)</li>
            <li data-step="✓">Delete confirmation to prevent accidents</li>
            <li data-step="✓">Cannot delete the last admin account</li>
        </ul>
    </div>

    <!-- Database Setup Card -->
    <div class="setup-card" style="border-left-color: #f59e0b;">
        <div class="setup-title">🗄️ Database Setup</div>
        <p class="setup-text">
            To use this feature with persistent data, ensure your MySQL database is running and migrations are executed.
        </p>
        <div class="code-block">
# Run database migrations (creates/updates tables)<br>
php artisan migrate<br>
<br>
# If you need to reset everything<br>
php artisan migrate:fresh<br>
        </div>
        <p class="setup-text" style="margin-top: 1rem;">
            The credentials management system uses the standard Laravel <code style="background: #f0f0f0; padding: 0.25rem 0.5rem; border-radius: 4px;">users</code> table with role-based filtering.
        </p>
    </div>

    <!-- Example Data Card -->
    <div class="setup-card">
        <div class="setup-title">📝 Example Credentials</div>
        <p class="setup-text">Here's an example of how to add your first admin account:</p>
        <div class="code-block">
Full Name: John Administrator<br>
Username: john_admin<br>
Email: john@company.com<br>
Password: SecurePass123<br>
Role: Admin<br>
        </div>
        <p class="setup-text" style="color: #f59e0b; margin-top: 1rem;">
            ⚠️ Password Requirements: Minimum 8 characters, must include uppercase letters, lowercase letters, and numbers
        </p>
    </div>

    <!-- Next Steps Card -->
    <div class="setup-card" style="border-left-color: #10b981; background: linear-gradient(135deg, #f0fdf4 0%, #f0fdf4 100%);">
        <div class="setup-title">🚀 Next Steps</div>
        <ul class="steps">
            <li data-step="1">Ensure your MySQL database is running</li>
            <li data-step="2">Run migrations: <code style="background: white; padding: 0.25rem 0.5rem; border-radius: 4px;">php artisan migrate</code></li>
            <li data-step="3">Navigate to the credentials page</li>
            <li data-step="4">Add your first admin account</li>
            <li data-step="5">Start managing your application!</li>
        </ul>
        
        <a href="{{ route('admin.credentials.index') }}" class="btn-navigate">
            → Go to Admin Credentials Management
        </a>
    </div>
</div>
@endsection
