

<?php $__env->startSection('title', 'Manage Admin Credentials'); ?>
<?php $__env->startSection('header', 'Admin Credentials Management'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .credentials-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .credentials-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .add-btn-group {
        display: flex;
        gap: 0.75rem;
    }

    .btn-add-admin {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-add-admin:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }

    .credentials-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .credential-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
    }

    .credential-card:hover {
        border-color: #667eea;
        box-shadow: 0 12px 32px rgba(102, 126, 234, 0.08);
    }

    .credential-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
    }

    .credential-info {
        flex: 1;
    }

    .credential-username {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 0.25rem;
    }

    .credential-role {
        display: inline-block;
        background: #f0f4ff;
        color: #667eea;
        padding: 0.25rem 0.75rem;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: capitalize;
    }

    .credential-actions {
        display: flex;
        gap: 0.5rem;
    }

    .btn-icon {
        background: none;
        border: none;
        width: 36px;
        height: 36px;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        font-size: 1rem;
    }

    .btn-edit {
        background: #fef3c7;
        color: #92400e;
    }

    .btn-edit:hover {
        background: #fcd34d;
    }

    .btn-delete {
        background: #fee2e2;
        color: #991b1b;
    }

    .btn-delete:hover {
        background: #fecaca;
    }

    .credential-details {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 1rem;
        margin-top: 1rem;
        font-size: 0.9rem;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        border-bottom: 1px solid #e5e7eb;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        color: #6b7280;
        font-weight: 600;
    }

    .detail-value {
        color: #1a202c;
        font-family: 'Courier New', monospace;
        font-size: 0.85rem;
        word-break: break-all;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 1.5rem;
        background: white;
        border-radius: 12px;
        border: 2px dashed #e5e7eb;
    }

    .empty-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .empty-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #1a202c;
        margin-bottom: 0.5rem;
    }

    .empty-text {
        color: #6b7280;
        margin-bottom: 1.5rem;
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }

    .modal.active {
        display: flex;
    }

    .modal-content {
        background: white;
        border-radius: 16px;
        width: 90%;
        max-width: 500px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from {
            transform: translateY(-50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem;
        border-radius: 16px 16px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-title {
        font-size: 1.3rem;
        font-weight: 700;
    }

    .modal-close {
        background: none;
        border: none;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .modal-close:hover {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 8px;
    }

    .modal-body {
        padding: 2rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #1a202c;
        font-size: 0.95rem;
    }

    .form-label .required {
        color: #ef4444;
    }

    .form-input,
    .form-select {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1.5px solid #e5e7eb;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all 0.2s ease;
        font-family: inherit;
    }

    .form-input:focus,
    .form-select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-input::placeholder {
        color: #9ca3af;
    }

    .password-toggle {
        position: relative;
    }

    .password-toggle-btn {
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        color: #6b7280;
        font-size: 1rem;
    }

    .form-hint {
        font-size: 0.85rem;
        color: #6b7280;
        margin-top: 0.25rem;
    }

    .modal-footer {
        padding: 1.5rem 2rem;
        border-top: 1px solid #e5e7eb;
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }

    .btn-secondary {
        background: white;
        color: #6b7280;
        padding: 0.75rem 1.5rem;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-secondary:hover {
        background: #f9fafb;
        border-color: #d1d5db;
    }

    .alert {
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .alert-success {
        background: #d1fae5;
        color: #065f46;
        border-left: 4px solid #10b981;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border-left: 4px solid #ef4444;
    }

    @media (max-width: 768px) {
        .credentials-grid {
            grid-template-columns: 1fr;
        }

        .credentials-header {
            flex-direction: column;
            gap: 1rem;
            align-items: flex-start;
        }

        .add-btn-group {
            width: 100%;
        }

        .btn-add-admin {
            width: 100%;
            text-align: center;
        }

        .modal-content {
            width: 95%;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="credentials-container">
    <!-- Header -->
    <div class="credentials-header">
        <div>
            <h2 style="margin: 0; font-size: 1.8rem; font-weight: 700; color: #1a202c;">Admin Credentials</h2>
            <p style="color: #6b7280; margin-top: 0.5rem;">Manage admin and staff login credentials</p>
        </div>
        <div class="add-btn-group">
            <button type="button" class="btn-add-admin" onclick="openAddModal()">
                <i class="fas fa-plus"></i> Add Admin
            </button>
        </div>
    </div>

    <!-- Success/Error Messages -->
    <?php if(session('success')): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <?php echo e(session('error')); ?>

    </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <div>
            <ul style="margin: 0; padding-left: 1.5rem;">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </div>
    <?php endif; ?>

    <!-- Credentials Grid -->
    <?php if($credentials->count() > 0): ?>
    <div class="credentials-grid">
        <?php $__currentLoopData = $credentials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $credential): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="credential-card">
            <div class="credential-header">
                <div class="credential-info">
                    <div class="credential-username"><?php echo e($credential->name); ?></div>
                    <span class="credential-role"><?php echo e($credential->role); ?></span>
                </div>
                <div class="credential-actions">
                    <button type="button" class="btn-icon btn-edit" onclick="openEditModal(<?php echo e($credential->id); ?>, '<?php echo e(addslashes($credential->name)); ?>', '<?php echo e(addslashes($credential->username)); ?>', '<?php echo e(addslashes($credential->email)); ?>', '<?php echo e($credential->role); ?>')" title="Edit">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button type="button" class="btn-icon btn-delete" onclick="deleteCredential(<?php echo e($credential->id); ?>)" title="Delete">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>

            <div class="credential-details">
                <div class="detail-row">
                    <span class="detail-label">Username:</span>
                    <span class="detail-value"><?php echo e($credential->username); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Email:</span>
                    <span class="detail-value"><?php echo e($credential->email ?? 'N/A'); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Created:</span>
                    <span class="detail-value"><?php echo e($credential->created_at->format('d M Y H:i')); ?></span>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <div class="empty-icon">👤</div>
        <div class="empty-title">No Admin Credentials Yet</div>
        <p class="empty-text">Add your first admin or staff account to get started</p>
        <button type="button" class="btn-add-admin" onclick="openAddModal()">
            <i class="fas fa-plus"></i> Add Admin
        </button>
    </div>
    <?php endif; ?>
</div>

<!-- Add/Edit Modal -->
<div class="modal" id="credentialModal">
    <div class="modal-content">
        <div class="modal-header">
            <span class="modal-title" id="modalTitle">Add Admin Credentials</span>
            <button type="button" class="modal-close" onclick="closeModal()">×</button>
        </div>

        <form id="credentialForm" method="POST" action="<?php echo e(route('admin.credentials.store')); ?>">
            <?php echo csrf_field(); ?>
            <input type="hidden" id="credentialId" name="credential_id">
            <input type="hidden" id="methodField" name="_method" value="POST">

            <div class="modal-body">
                <!-- Name Field -->
                <div class="form-group">
                    <label class="form-label">
                        Full Name
                        <span class="required">*</span>
                    </label>
                    <input type="text" id="nameInput" name="name" class="form-input" placeholder="e.g., John Doe" required>
                    <p class="form-hint">Enter the full name of the admin/staff member</p>
                </div>

                <!-- Username Field -->
                <div class="form-group">
                    <label class="form-label">
                        Username
                        <span class="required">*</span>
                    </label>
                    <input type="text" id="usernameInput" name="username" class="form-input" placeholder="e.g., john_admin" required>
                    <p class="form-hint">Username for login (alphanumeric, no spaces)</p>
                </div>

                <!-- Email Field -->
                <div class="form-group">
                    <label class="form-label">
                        Email
                        <span class="required">*</span>
                    </label>
                    <input type="email" id="emailInput" name="email" class="form-input" placeholder="e.g., john@example.com" required>
                    <p class="form-hint">Email address for the admin account</p>
                </div>

                <!-- Password Field -->
                <div class="form-group">
                    <label class="form-label">
                        Password
                        <span class="required" id="passwordRequired">*</span>
                    </label>
                    <div class="password-toggle">
                        <input type="password" id="passwordInput" name="password" class="form-input" placeholder="Enter password" id="password">
                        <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility()">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <p class="form-hint" id="passwordHint">Minimum 8 characters, must include uppercase, lowercase, and numbers</p>
                </div>

                <!-- Role Field -->
                <div class="form-group">
                    <label class="form-label">
                        Role
                        <span class="required">*</span>
                    </label>
                    <select id="roleSelect" name="role" class="form-select" required>
                        <option value="">Select Role</option>
                        <option value="admin">Admin (Full Access)</option>
                        <option value="staff">Staff (Limited Access)</option>
                    </select>
                    <p class="form-hint">Admin has full system access, Staff has limited permissions</p>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn-primary">Save Credentials</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal" id="deleteConfirmModal">
    <div class="modal-content" style="max-width: 400px;">
        <div class="modal-header" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
            <span class="modal-title">Delete Credentials?</span>
            <button type="button" class="modal-close" onclick="closeDeleteModal()">×</button>
        </div>

        <div class="modal-body">
            <p style="margin: 0; color: #6b7280; line-height: 1.6;">
                Are you sure you want to delete this admin account? This action cannot be undone.
            </p>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-secondary" onclick="closeDeleteModal()">Cancel</button>
            <form id="deleteForm" method="POST" style="display: inline;">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="btn-primary" style="background: #ef4444;">Delete</button>
            </form>
        </div>
    </div>
</div>

<script>
    function openAddModal() {
        document.getElementById('modalTitle').textContent = 'Add Admin Credentials';
        document.getElementById('credentialForm').reset();
        document.getElementById('credentialId').value = '';
        document.getElementById('methodField').value = 'POST';
        document.getElementById('passwordInput').setAttribute('required', 'required');
        document.getElementById('passwordRequired').style.display = 'inline';
        document.getElementById('passwordHint').textContent = 'Minimum 8 characters, must include uppercase, lowercase, and numbers';
        document.getElementById('passwordInput').placeholder = 'Enter password';
        document.getElementById('credentialForm').action = '<?php echo e(route('admin.credentials.store')); ?>';
        document.getElementById('credentialModal').classList.add('active');
    }

    function openEditModal(id, name, username, email, role) {
        document.getElementById('modalTitle').textContent = 'Edit Admin Credentials';
        document.getElementById('credentialId').value = id;
        document.getElementById('nameInput').value = name;
        document.getElementById('usernameInput').value = username;
        document.getElementById('emailInput').value = email;
        document.getElementById('roleSelect').value = role;
        document.getElementById('passwordInput').value = '';
        document.getElementById('passwordInput').placeholder = 'Leave empty to keep current password';
        document.getElementById('passwordInput').removeAttribute('required');
        document.getElementById('passwordRequired').style.display = 'none';
        document.getElementById('passwordHint').textContent = '(Optional) Leave empty to keep current password. If changing, must be 8+ characters with uppercase, lowercase, and numbers';
        document.getElementById('methodField').value = 'PUT';
        document.getElementById('credentialForm').action = '/admin/credentials/' + id;
        document.getElementById('credentialModal').classList.add('active');
    }

    function closeModal() {
        document.getElementById('credentialModal').classList.remove('active');
    }

    function togglePasswordVisibility() {
        const input = document.getElementById('passwordInput');
        const btn = event.target.closest('.password-toggle-btn');
        const icon = btn.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    function deleteCredential(id) {
        document.getElementById('deleteForm').action = '/admin/credentials/' + id;
        document.getElementById('deleteConfirmModal').classList.add('active');
    }

    function closeDeleteModal() {
        document.getElementById('deleteConfirmModal').classList.remove('active');
    }

    // Close modal when clicking outside
    document.addEventListener('click', function(event) {
        const modal = document.getElementById('credentialModal');
        if (event.target === modal) {
            closeModal();
        }

        const deleteModal = document.getElementById('deleteConfirmModal');
        if (event.target === deleteModal) {
            closeDeleteModal();
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\lamtama-app\resources\views/admin/credentials/index.blade.php ENDPATH**/ ?>