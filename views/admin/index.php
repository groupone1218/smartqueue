<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartQueue Hospital System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        body {
            background: #f0f4f9;
            padding: 2rem 0 3rem 0;
        }

        /* HERO - Rangi kutoka code ya pili (gradient ya kijani/teal) */
        .hero-custom {
            background: linear-gradient(135deg, #0f6b5e 0%, #1a8a74 100%);
            border-radius: 28px;
            padding: 2rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 12px 28px -8px rgba(0, 0, 0, 0.12);
            border: 1px solid rgba(255,255,255,0.1);
        }

        .hero-custom h1 {
            font-weight: 700;
            letter-spacing: -0.3px;
        }

        .hero-custom p {
            opacity: 0.9;
            font-weight: 400;
        }

        /* Stat Cards */
        .stat-card-custom {
            background: white;
            border: none;
            border-radius: 20px;
            padding: 1.2rem 0.8rem;
            text-align: center;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
            border: 1px solid #eef2f8;
        }

        .stat-card-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
        }

        .stat-card-custom h5 {
            font-size: 0.85rem;
            font-weight: 600;
            color: #5a6e85;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 0.75rem;
        }

        .stat-card-custom h2 {
            font-size: 2.2rem;
            font-weight: 800;
            color: #1a6b5e;
            margin: 0;
            line-height: 1.2;
        }

        /* Quick Actions wrapper */
        .quick-actions-wrapper {
            background: white;
            border-radius: 20px;
            padding: 1.2rem 1.5rem;
            margin: 1.8rem 0 1.8rem 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
            border: 1px solid #eef2f8;
        }

        .quick-actions-wrapper h4 {
            font-weight: 700;
            font-size: 1.2rem;
            color: #1f3e48;
            margin-bottom: 1rem;
        }

        /* Buttons styling */
        .btn-custom-action {
            border-radius: 40px;
            padding: 0.6rem 1.4rem;
            font-weight: 500;
            font-size: 0.85rem;
            transition: all 0.2s;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .btn-custom-action i {
            margin-right: 6px;
        }

        /* Queue card */
        .queue-card {
            background: white;
            border-radius: 24px;
            padding: 1.2rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.04);
            border: 1px solid #eef2f8;
            margin-top: 1rem;
        }

        .queue-card h4 {
            font-weight: 700;
            font-size: 1.2rem;
            color: #1f3e48;
            margin-bottom: 0;
        }

        .queue-header {
            border-bottom: 2px solid #eef2f8;
            padding-bottom: 0.75rem;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        /* Table styling */
        .table-custom {
            margin-bottom: 0;
        }

        .table-custom thead th {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 600;
            font-size: 0.8rem;
            color: #4a5c6c;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 1rem;
        }

        .table-custom tbody td {
            padding: 0.9rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f0f2f5;
            font-weight: 500;
        }

        /* Badge status */
        .badge-status {
            padding: 0.4rem 1rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.7rem;
            letter-spacing: 0.3px;
        }

        .badge-waiting {
            background: #fef3c7;
            color: #b45309;
        }

        .badge-consultation {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-completed {
            background: #d1fae5;
            color: #065f46;
        }

        /* Footer */
        .footer-note {
            text-align: center;
            margin-top: 2.5rem;
            padding-top: 1.2rem;
            border-top: 1px solid #e2e8f0;
            font-size: 0.7rem;
            color: #8ba0bc;
        }

        @media (max-width: 768px) {
            .stat-card-custom h2 {
                font-size: 1.6rem;
            }
            .hero-custom {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>

<div class="container mt-4">

    <!-- HERO - Rangi ya kijani/teal kutoka code ya pili -->
    <div class="hero-custom text-white">
        <h1><i class="fas fa-hospital-user me-2"></i>  SmartQueue Hospital System</h1>
        <p class="mb-0">Real-time hospital queue management dashboard</p>
        <small class="d-block mt-2 opacity-75"><i class="far fa-clock me-1"></i> Live patient flow • Real-time updates</small>
    </div>

    <!-- STATS CARDS -->
    <div class="row text-center g-4">
        <div class="col-md-3 col-6">
            <div class="stat-card-custom">
                <h5><i class="fas fa-user-md me-1 text-success"></i> Doctors</h5>
                <h2><?= $doctors ?? 24 ?></h2>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card-custom">
                <h5><i class="fas fa-users me-1 text-primary"></i>  Patients</h5>
                <h2><?= $patients ?? 847 ?></h2>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card-custom">
                <h5><i class="fas fa-list-ol me-1 text-warning"></i>  Queue</h5>
                <h2><?= $queue ?? 32 ?></h2>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card-custom">
                <h5><i class="fas fa-hourglass-half me-1 text-danger"></i>  Waiting</h5>
                <h2><?= $waiting ?? 18 ?></h2>
            </div>
        </div>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="quick-actions-wrapper">
        <h4><i class="fas fa-bolt text-warning me-2"></i>  Quick Actions</h4>
        <div>
            <a href="?r=queue/create" class="btn btn-success btn-custom-action">
                <i class="fas fa-plus-circle"></i> Add Patient
            </a>
            <a href="?r=queue/index" class="btn btn-primary btn-custom-action">
                <i class="fas fa-clipboard-list"></i> View Queue
            </a>
            <a href="?r=report/index" class="btn btn-warning btn-custom-action text-dark">
                <i class="fas fa-chart-line"></i>  Reports
            </a>
        </div>
    </div>

    <!-- LIVE QUEUE -->
    <div class="queue-card">
        <div class="queue-header">
            <h4><i class="fas fa-ticket-alt me-2 text-teal"></i> 🎟 Latest Queue</h4>
            <small class="text-muted"><i class="fas fa-sync-alt me-1"></i> Real-time updates</small>
        </div>
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>Token Number</th>
                        <th>Current Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($latestQueue)): ?>
                        <?php foreach ($latestQueue as $q): ?>
                            <tr>
                                <td class="fw-bold">#<?= htmlspecialchars(is_object($q) ? $q->token_number : $q['token_number']) ?></td>
                                <td>
                                    <?php 
                                        $status = is_object($q) ? $q->status : $q['status'];
                                        $statusLower = strtolower($status);
                                        $badgeClass = 'badge-waiting';
                                        if($statusLower == 'waiting') $badgeClass = 'badge-waiting';
                                        elseif($statusLower == 'in consultation' || $statusLower == 'consultation') $badgeClass = 'badge-consultation';
                                        elseif($statusLower == 'completed' || $statusLower == 'done') $badgeClass = 'badge-completed';
                                    ?>
                                    <span class="badge-status <?= $badgeClass ?>">
                                        <?= ucfirst($status) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="2" class="text-center text-muted py-4">
                                <i class="fas fa-inbox me-2"></i> No patients in queue at the moment
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-3 pt-2 text-end border-top">
            <small class="text-muted"><i class="fas fa-chart-simple me-1"></i> Total active: <?= $queue ?? 0 ?> patients waiting</small>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer-note">
        <i class="fas fa-microphone-alt me-1"></i> SmartQueue Hospital System • Live Queue Management • 
        <strong>Updated in real-time</strong>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>