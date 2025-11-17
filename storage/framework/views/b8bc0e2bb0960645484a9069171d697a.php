<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('header', 'Dashboard'); ?>

<?php $__env->startPush('styles'); ?>
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  .dashboard-container {
    padding: 0;
  }

  /* Spacing */
  .section {
    margin-bottom: 2rem;
  }

  .kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
  }

  .kpi-card {
    background: white;
    border-radius: 8px;
    padding: 1.2rem;
    border: 1px solid #e5e7eb;
    transition: all 0.25s ease;
    position: relative;
  }

  .kpi-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: var(--accent, #667eea);
    border-radius: 8px 8px 0 0;
  }

  .kpi-card:hover {
    border-color: var(--accent, #667eea);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    transform: translateY(-1px);
  }

  .kpi-icon {
    font-size: 1.5rem;
    margin-bottom: 0.4rem;
  }

  .kpi-title {
    font-size: 0.75rem;
    color: #9ca3af;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    margin-bottom: 0.3rem;
  }

  .kpi-value {
    font-size: 1.4rem;
    font-weight: 700;
    color: #1a202c;
  }

  /* Filter Section */
  .filter-card {
    background: white;
    border-radius: 8px;
    padding: 1.2rem;
    border: 1px solid #e5e7eb;
    margin-bottom: 1.5rem;
  }

  .filter-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    flex-wrap: wrap;
    gap: 0.75rem;
  }

  .filter-title {
    font-size: 0.95rem;
    font-weight: 700;
    color: #1a202c;
  }

  .download-btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s ease;
    font-size: 0.8rem;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
  }

  .download-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.25);
  }

  .filter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 0.75rem;
    margin-bottom: 0.75rem;
  }

  .form-field {
    display: flex;
    flex-direction: column;
  }

  .form-label {
    font-size: 0.75rem;
    font-weight: 600;
    color: #1a202c;
    margin-bottom: 0.3rem;
  }

  .form-input {
    padding: 0.5rem 0.75rem;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    font-size: 0.85rem;
    transition: all 0.2s ease;
    font-family: inherit;
  }

  .form-input:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.1);
  }

  .form-actions {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
  }

  .btn {
    padding: 0.5rem 1rem;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: all 0.2s ease;
    font-size: 0.8rem;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
  }

  .btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
  }

  .btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.25);
  }

  .btn-outline {
    background: white;
    color: #6b7280;
    border: 1px solid #e5e7eb;
  }

  .btn-outline:hover {
    background: #f9fafb;
    border-color: #d1d5db;
  }

  /* Table Styles */
  .table-card {
    background: white;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    overflow: hidden;
    margin-bottom: 1.5rem;
  }

  .table-header {
    background: #f8f9fa;
    padding: 1rem;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .table-title {
    font-size: 0.95rem;
    font-weight: 700;
    color: #1a202c;
  }

  .table-icon {
    font-size: 1.2rem;
  }

  .table-container {
    overflow-x: auto;
  }

  .table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.85rem;
  }

  .table thead th {
    background: #f8f9fa;
    padding: 0.75rem 1rem;
    text-align: left;
    font-weight: 600;
    color: #6b7280;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    border-bottom: 1px solid #e5e7eb;
  }

  .table tbody td {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid #f3f4f6;
    color: #4b5563;
  }

  .table tbody tr:hover {
    background: #f9fafb;
  }

  .table tbody tr:last-child td {
    border-bottom: none;
  }

  .badge {
    display: inline-block;
    padding: 0.3rem 0.6rem;
    border-radius: 4px;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: capitalize;
  }

  .badge.pending {
    background: #fef3c7;
    color: #92400e;
  }

  .badge.confirmed {
    background: #dbeafe;
    color: #1e40af;
  }

  .badge.completed {
    background: #dcfce7;
    color: #166534;
  }

  .badge.canceled {
    background: #fee2e2;
    color: #991b1b;
  }

  .badge.scheduled {
    background: #e9d5ff;
    color: #6b21a8;
  }

  /* Grid Layout for Bottom Sections */
  .bottom-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 1.5rem;
    margin-bottom: 1.5rem;
  }

  /* Empty State */
  .empty-state {
    text-align: center;
    padding: 2rem 1rem;
    color: #9ca3af;
    font-size: 0.85rem;
  }

  .empty-state-icon {
    font-size: 2rem;
    margin-bottom: 0.5rem;
  }

  /* Quick Actions */
  .quick-actions {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
  }

  .action-btn {
    text-align: center;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }

  /* Status Items */
  .status-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid #f3f4f6;
  }

  .status-item:last-child {
    border-bottom: none;
  }

  .status-label {
    font-weight: 600;
    color: #1a202c;
    font-size: 0.9rem;
  }

  .status-value {
    color: #6b7280;
    font-size: 0.8rem;
  }

  /* Pagination */
  .pagination-container {
    padding: 1rem;
    text-align: center;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .kpi-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 0.75rem;
    }

    .kpi-value {
      font-size: 1.1rem;
    }

    .filter-grid {
      grid-template-columns: 1fr;
    }

    .filter-header {
      flex-direction: column;
      align-items: flex-start;
    }

    .bottom-grid {
      grid-template-columns: 1fr;
    }

    .form-actions {
      flex-direction: column;
    }

    .btn {
      width: 100%;
    }

    .table {
      font-size: 0.75rem;
    }

    .table thead th,
    .table tbody td {
      padding: 0.5rem 0.75rem;
    }
  }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="dashboard-container">

  <!-- KPI Section -->
  <div class="section">
    <div class="kpi-grid">
      <div class="kpi-card" style="--accent:#3b82f6;">
        <div class="kpi-icon">📦</div>
        <div class="kpi-title">Orders</div>
        <div class="kpi-value"><?php echo e(number_format($totalOrders ?? 0)); ?></div>
      </div>
      <div class="kpi-card" style="--accent:#10b981;">
        <div class="kpi-icon">💰</div>
        <div class="kpi-title">Revenue</div>
        <div class="kpi-value">Rp <?php echo e(number_format($totalRevenue ?? 0, 0, ',', '.')); ?></div>
      </div>
      <div class="kpi-card" style="--accent:#8b5cf6;">
        <div class="kpi-icon">👥</div>
        <div class="kpi-title">Customers</div>
        <div class="kpi-value"><?php echo e(number_format($totalCustomers ?? 0)); ?></div>
      </div>
      <div class="kpi-card" style="--accent:#f59e0b;">
        <div class="kpi-icon">📋</div>
        <div class="kpi-title">Packages</div>
        <div class="kpi-value"><?php echo e(number_format($totalPackages ?? 0)); ?></div>
      </div>
      <div class="kpi-card" style="--accent:#ef4444;">
        <div class="kpi-icon">🚑</div>
        <div class="kpi-title">Ambulances</div>
        <div class="kpi-value"><?php echo e(number_format($totalAmbulances ?? 0)); ?></div>
      </div>
      <div class="kpi-card" style="--accent:#1f2937;">
        <div class="kpi-icon">⚱️</div>
        <div class="kpi-title">Coffins</div>
        <div class="kpi-value"><?php echo e(number_format($totalCoffins ?? 0)); ?></div>
      </div>
      <div class="kpi-card" style="--accent:#14b8a6;">
        <div class="kpi-icon">🕯️</div>
        <div class="kpi-title">Funerals</div>
        <div class="kpi-value"><?php echo e(number_format($totalFunerals ?? 0)); ?></div>
      </div>
      <div class="kpi-card" style="--accent:#f472b6;">
        <div class="kpi-icon">💬</div>
        <div class="kpi-title">Consultations</div>
        <div class="kpi-value"><?php echo e(number_format($totalConsultations ?? 0)); ?></div>
      </div>
    </div>
  </div>

  <!-- Filter Section -->
  <div class="section">
    <div class="filter-card">
      <div class="filter-header">
        <span class="filter-title">Filter & Search</span>
        <a href="<?php echo e(route('admin.dashboard.export', request()->query())); ?>" class="download-btn">
          <i class="fas fa-download"></i> Export CSV
        </a>
      </div>

      <form method="GET" action="<?php echo e(route('admin.dashboard')); ?>">
        <div class="filter-grid">
          <div class="form-field">
            <label class="form-label">Customer</label>
            <input type="text" name="customer" class="form-input" placeholder="Search..." value="<?php echo e($filters['customer'] ?? ''); ?>">
          </div>
          <div class="form-field">
            <label class="form-label">Order ID</label>
            <input type="text" name="order_id" class="form-input" placeholder="e.g., 123" value="<?php echo e($filters['order_id'] ?? ''); ?>">
          </div>
          <div class="form-field">
            <label class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-input" value="<?php echo e($filters['start_date'] ?? ''); ?>">
          </div>
          <div class="form-field">
            <label class="form-label">End Date</label>
            <input type="date" name="end_date" class="form-input" value="<?php echo e($filters['end_date'] ?? ''); ?>">
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-search"></i> Filter
          </button>
          <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-outline">
            <i class="fas fa-redo"></i> Reset
          </a>
        </div>
      </form>
    </div>
  </div>

  <!-- Sales Table -->
  <div class="section">
    <div class="table-card">
      <div class="table-header">
        <span class="table-icon">💳</span>
        <span class="table-title">Recent Sales</span>
      </div>
      <div class="table-container">
        <?php if(isset($sales) && $sales->count()): ?>
          <table class="table">
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Date</th>
                <th>Customer</th>
                <th>Package</th>
                <th>Status</th>
                <th>Total</th>
              </tr>
            </thead>
            <tbody>
              <?php $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                  <td><strong>#<?php echo e($o->id); ?></strong></td>
                  <td><?php echo e(optional($o->created_at)->format('d M Y')); ?></td>
                  <td><?php echo e($o->customer->name ?? 'N/A'); ?></td>
                  <td><?php echo e($o->package->name ?? 'N/A'); ?></td>
                  <td>
                    <?php $s = strtolower($o->status ?? ''); ?>
                    <span class="badge <?php echo e(in_array($s, ['pending','confirmed','completed']) ? $s : 'canceled'); ?>"><?php echo e(ucfirst($o->status ?? 'unknown')); ?></span>
                  </td>
                  <td><strong>Rp <?php echo e(number_format($o->total_price ?? 0, 0, ',', '.')); ?></strong></td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
          </table>
        <?php else: ?>
          <div class="empty-state">
            <div class="empty-state-icon">📭</div>
            <p>No sales found</p>
          </div>
        <?php endif; ?>
      </div>
      <?php if(isset($sales) && $sales->count()): ?>
        <div class="pagination-container">
          <?php echo e($sales->links()); ?>

        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Recent Orders & Consultations -->
  <div class="bottom-grid">
    <div class="table-card">
      <div class="table-header">
        <span class="table-icon">📬</span>
        <span class="table-title">Recent Orders</span>
      </div>
      <div class="table-container">
        <?php if(isset($recentOrders) && $recentOrders->count()): ?>
          <table class="table">
            <thead>
              <tr>
                <th>Customer</th>
                <th>Package</th>
                <th>Status</th>
                <th>Total</th>
              </tr>
            </thead>
            <tbody>
              <?php $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                  <td><strong><?php echo e($order->customer->name ?? 'N/A'); ?></strong></td>
                  <td><?php echo e($order->package->name ?? 'N/A'); ?></td>
                  <td>
                    <?php $s = strtolower($order->status ?? ''); ?>
                    <span class="badge <?php echo e(in_array($s, ['pending','confirmed','completed']) ? $s : 'canceled'); ?>"><?php echo e(ucfirst($order->status ?? 'unknown')); ?></span>
                  </td>
                  <td>Rp <?php echo e(number_format($order->total_price ?? 0, 0, ',', '.')); ?></td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
          </table>
        <?php else: ?>
          <div class="empty-state">
            <div class="empty-state-icon">📦</div>
            <p>No recent orders</p>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="table-card">
      <div class="table-header">
        <span class="table-icon">📞</span>
        <span class="table-title">Consultations</span>
      </div>
      <div class="table-container">
        <?php if(isset($recentConsultations) && $recentConsultations->count()): ?>
          <table class="table">
            <thead>
              <tr>
                <th>Customer</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <?php $__currentLoopData = $recentConsultations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $consultation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                  <td><strong><?php echo e($consultation->customer->name ?? 'N/A'); ?></strong></td>
                  <td><?php echo e(Str::limit($consultation->subject, 30)); ?></td>
                  <td>
                    <?php $s = strtolower($consultation->status ?? ''); ?>
                    <span class="badge <?php echo e(in_array($s, ['completed','scheduled']) ? $s : ($s === 'pending' ? 'pending' : 'canceled')); ?>"><?php echo e(ucfirst($consultation->status ?? 'unknown')); ?></span>
                  </td>
                  <td><?php echo e(optional($consultation->created_at)->format('d M Y')); ?></td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
          </table>
        <?php else: ?>
          <div class="empty-state">
            <div class="empty-state-icon">💬</div>
            <p>No consultations</p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Quick Actions & Status -->
  <div class="bottom-grid">
    <div class="table-card">
      <div class="table-header">
        <span class="table-icon">⚡</span>
        <span class="table-title">Actions</span>
      </div>
      <div style="padding: 1rem;">
        <div class="quick-actions">
          <a href="<?php echo e(route('admin.orders.create')); ?>" class="btn btn-primary action-btn">
            <i class="fas fa-plus"></i> Create Order
          </a>
          <a href="<?php echo e(route('admin.customers.create')); ?>" class="btn btn-outline action-btn">
            <i class="fas fa-user-plus"></i> Add Customer
          </a>
          <a href="<?php echo e(route('admin.packages.create')); ?>" class="btn btn-outline action-btn">
            <i class="fas fa-box"></i> Add Package
          </a>
        </div>
      </div>
    </div>

    <div class="table-card">
      <div class="table-header">
        <span class="table-icon">🔧</span>
        <span class="table-title">Status</span>
      </div>
      <div style="padding: 1rem;">
        <div class="status-item">
          <span class="status-label">Database</span>
          <span class="badge completed">✓</span>
        </div>
        <div class="status-item">
          <span class="status-label">Server</span>
          <span class="badge confirmed">✓</span>
        </div>
        <div class="status-item">
          <span class="status-label">Last Backup</span>
          <span class="status-value"><?php echo e(now()->format('d M Y')); ?></span>
        </div>
      </div>
    </div>
  </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\lamtama-app\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>