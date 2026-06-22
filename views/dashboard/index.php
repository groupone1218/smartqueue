<?php

$user = \Yii::$app->user->identity;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Dashboard | SmartQueue</title>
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

        /* Container styling */
        .dashboard-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Hero header - rangi ya kijani/teal kutoka code ya pili */
        .hero-dashboard {
            background: linear-gradient(135deg, #0f6b5e 0%, #1a8a74 100%);
            border-radius: 28px;
            padding: 2rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 12px 28px -8px rgba(0, 0, 0, 0.12);
            color: white;
        }

        .hero-dashboard h1 {
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .hero-dashboard p {
            opacity: 0.9;
            margin-bottom: 0;
        }

        /* Welcome card - muundo kama payment plan card */
        .welcome-card {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
            border: 1px solid #eef2f8;
        }

        /* User info grid */
        .user-info {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .info-row {
            display: flex;
            align-items: center;
            padding: 1rem;
            background: #f8fafc;
            border-radius: 18px;
            transition: all 0.2s;
            border: 1px solid #eef2f8;
        }

        .info-row:hover {
            transform: translateX(5px);
            border-color: #1a8a74;
            box-shadow: 0 4px 12px rgba(26, 138, 116, 0.1);
        }

        .info-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #0f6b5e 0%, #1a8a74 100%);
            border-radius: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1.2rem;
        }

        .info-icon i {
            font-size: 1.4rem;
            color: white;
        }

        .info-content {
            flex: 1;
        }

        .info-label {
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #5a6e85;
            margin-bottom: 0.2rem;
        }

        .info-value {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1f3e48;
        }

        /* Role badge styling */
        .role-badge {
            display: inline-block;
            padding: 0.25rem 1rem;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .role-doctor {
            background: #dbeafe;
            color: #1e40af;
        }

        .role-receptionist {
            background: #fef3c7;
            color: #b45309;
        }

        .role-admin {
            background: #d1fae5;
            color: #065f46;
        }

        .role-default {
            background: #e2e8f0;
            color: #475569;
        }

        /* Quick actions section */
        .quick-actions {
            background: white;
            border-radius: 24px;
            padding: 1.5rem;
            margin-top: 1rem;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            border: 1px solid #eef2f8;
        }

        .quick-actions h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1f3e48;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #eef2f8;
        }

        .actions-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 0.8rem;
        }

        .action-btn {
            border-radius: 40px;
            padding: 0.6rem 1.3rem;
            font-weight: 500;
            font-size: 0.85rem;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .action-btn:hover {
            transform: translateY(-2px);
        }

        /* Footer */
        .footer-note {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
            font-size: 0.7rem;
            color: #8ba0bc;
        }

        @media (max-width: 600px) {
            .info-row {
                flex-direction: column;
                text-align: center;
            }
            .info-icon {
                margin-right: 0;
                margin-bottom: 0.8rem;
            }
            .hero-dashboard h1 {
                font-size: 1.4rem;
            }
        }
    </style>
</head>
<body>

<div class="dashboard-container">

    <!-- HERO - rangi ya kijani/teal kama code ya pili -->
    <div class="hero-dashboard">
        <h1>
            <i class="fas fa-chart-line me-2"></i> Hospital Dashboard
        </h1>
        <p>
            <i class="fas fa-tachometer-alt me-1"></i> SmartQueue Management System • Overview
        </p>
    </div>

    <!-- WELCOME CARD - muundo kama payment plan card -->
    <div class="welcome-card">
        <div class="user-info">
            <!-- Username row -->
            <div class="info-row">
                <div class="info-icon">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="info-content">
                    <div class="info-label">
                        <i class="fas fa-user me-1"></i> Welcome
                    </div>
                    <div class="info-value">
                        <?= $user->username ?>
                    </div>
                </div>
            </div>

            <!-- Role row -->
            <div class="info-row">
                <div class="info-icon">
                    <i class="fas fa-id-badge"></i>
                </div>
                <div class="info-content">
                    <div class="info-label">
                        <i class="fas fa-shield-alt me-1"></i> Role / Access Level
                    </div>
                    <div class="info-value">
                        <?php 
                            $roleClass = 'role-default';
                            if($user->role == 'doctor') $roleClass = 'role-doctor';
                            elseif($user->role == 'receptionist') $roleClass = 'role-receptionist';
                            elseif($user->role == 'admin') $roleClass = 'role-admin';
                        ?>
                        <span class="role-badge <?= $roleClass ?>">
                            <i class="fas 
                                <?= $user->role == 'doctor' ? 'fa-stethoscope' : ($user->role == 'receptionist' ? 'fa-headset' : 'fa-crown') ?> 
                                me-1"></i>
                            <?= ucfirst($user->role) ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- QUICK ACTIONS SECTION - navigation based on role -->
    <div class="quick-actions">
        <h3>
            <i class="fas fa-bolt text-warning me-2"></i> Quick Navigation
        </h3>
        <div class="actions-grid">
            <?php if ($user->role == 'receptionist'): ?>
                <a href="?r=receptionist-dashboard/index" class="action-btn" style="background: #0f6b5e; color: white;">
                    <i class="fas fa-user-plus"></i> Register Patient
                </a>
                <a href="?r=queue/index" class="action-btn" style="background: #1a8a74; color: white;">
                    <i class="fas fa-clipboard-list"></i> View Queue
                </a>
            <?php elseif ($user->role == 'doctor'): ?>
                <a href="?r=doctor-dashboard/index" class="action-btn" style="background: #0f6b5e; color: white;">
                    <i class="fas fa-stethoscope"></i> My Queue
                </a>
                <a href="?r=queue/index" class="action-btn" style="background: #1a8a74; color: white;">
                    <i class="fas fa-clipboard-list"></i> All Queues
                </a>
            <?php elseif ($user->role == 'admin'): ?>
                <a href="?r=report/index" class="action-btn" style="background: #0f6b5e; color: white;">
                    <i class="fas fa-chart-line"></i> Reports
                </a>
                <a href="?r=queue/index" class="action-btn" style="background: #1a8a74; color: white;">
                    <i class="fas fa-clipboard-list"></i> Manage Queue
                </a>
            <?php endif; ?>
            
            <!-- Common actions for all roles -->
            <a href="?r=site/logout" class="action-btn" style="background: #ef4444; color: white;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer-note">
        <i class="fas fa-microphone-alt me-1"></i> SmartQueue Hospital System • Dashboard • 
        <strong><?= date('l, F j, Y') ?></strong>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>