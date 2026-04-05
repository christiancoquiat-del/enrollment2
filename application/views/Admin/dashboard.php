<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - EVSUDC Enrollment System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --info-color: #0dcaf0;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
        }
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .stat-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        .recent-activity {
            background: white;
            border-radius: 10px;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        .quick-action {
            transition: all 0.2s;
        }
        .quick-action:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <!-- Welcome Header -->
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="display-4 fw-bold text-primary mb-1">
                    <i class="fas fa-tachometer-alt me-3"></i>
                    Admin Dashboard
                </h1>
                <p class="text-muted mb-0">Welcome back, <?= htmlspecialchars($user['fullname'] ?? 'Admin') ?>!</p>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-5">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card text-white bg-primary h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-3">
                                <div class="stat-icon bg-white bg-opacity-20">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                            <div class="col-9">
                                <div class="stat-number"><?= number_format($total_users ?? 0) ?></div>
                                <div class="text-white-50">Total Users</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card text-white bg-success h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-3">
                                <div class="stat-icon bg-white bg-opacity-20">
                                    <i class="fas fa-user-graduate"></i>
                                </div>
                            </div>
                            <div class="col-9">
                                <div class="stat-number"><?= number_format($total_students ?? 0) ?></div>
                                <div class="text-white-50">Students</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card text-white bg-info h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-3">
                                <div class="stat-icon bg-white bg-opacity-20">
                                    <i class="fas fa-clipboard-list"></i>
                                </div>
                            </div>
                            <div class="col-9">
                                <div class="stat-number"><?= number_format($total_enrollments ?? 0) ?></div>
                                <div class="text-white-50">Enrollments</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card text-white bg-warning h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-3">
                                <div class="stat-icon bg-white bg-opacity-20">
                                    <i class="fas fa-book"></i>
                                </div>
                            </div>
                            <div class="col-9">
                                <div class="stat-number"><?= number_format($total_courses ?? 0) ?></div>
                                <div class="text-white-50">Courses</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Recent Activities -->
            <div class="col-xl-8 mb-4">
                <div class="card recent-activity h-100">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-history me-2"></i>Recent Activities (Last 5)</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($recent_activities)): ?>
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-clock fa-3x mb-3 opacity-50"></i>
                                <p class="mb-0">No recent activities found.</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Action</th>
                                            <th>User</th>
                                            <th>Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_activities as $activity): ?>
                                            <tr>
                                                <td><span class="badge bg-primary"><?= htmlspecialchars($activity->action ?? 'Activity') ?></span></td>
                                                <td><?= htmlspecialchars($activity->user ?? 'Unknown') ?></td>
                                                <td><small class="text-muted"><?= date('M j, Y g:i A', strtotime($activity->created_at ?? 'now')) ?></small></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="col-xl-4 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h6>
                    </div>
                    <div class="card-body">
                        <a href="<?= site_url('admin/users') ?>" class="btn btn-outline-primary quick-action w-100 mb-2">
                            <i class="fas fa-users me-2"></i>Manage Users
                        </a>
                        <a href="<?= site_url('admin/course_management') ?>" class="btn btn-outline-success quick-action w-100 mb-2">
                            <i class="fas fa-book me-2"></i>Course Management
                        </a>
                        <a href="<?= site_url('admin/admission_view') ?>" class="btn btn-outline-info quick-action w-100 mb-2">
                            <i class="fas fa-user-plus me-2"></i>Admissions
                        </a>
                        <a href="<?= site_url('admin/enrollments_management') ?>" class="btn btn-outline-warning quick-action w-100 mb-2">
                            <i class="fas fa-clipboard-check me-2"></i>Enrollments
                        </a>
                        <a href="<?= site_url('admin/notifications') ?>" class="btn btn-outline-danger quick-action w-100">
                            <i class="fas fa-bell me-2"></i>Notifications
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
