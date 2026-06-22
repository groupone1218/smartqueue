<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Daily Reports | SmartQueue System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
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
        .reports-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Hero header - rangi ya kijani/teal kutoka code ya pili */
        .hero-reports {
            background: linear-gradient(135deg, #0f6b5e 0%, #1a8a74 100%);
            border-radius: 28px;
            padding: 1.8rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 12px 28px -8px rgba(0, 0, 0, 0.12);
            color: white;
        }

        .hero-reports h1 {
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 0.3rem;
        }

        .hero-reports p {
            opacity: 0.9;
            margin-bottom: 0;
        }

        /* Card style kama ile ya payment plan */
        .summary-card {
            background: white;
            border-radius: 24px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            border: 1px solid #eef2f8;
        }

        .summary-card h2 {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1f3e48;
            margin-bottom: 1.2rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #eef2f8;
        }

        /* Stats grid - mtindo kama stat cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .stat-item {
            background: #f8fafc;
            border-radius: 18px;
            padding: 1rem;
            text-align: center;
            transition: all 0.2s;
            border: 1px solid #eef2f8;
        }

        .stat-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: #1a6b5e;
            line-height: 1.2;
        }

        .stat-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #5a6e85;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 0.3rem;
        }

        /* Table styling */
        .table-custom {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            border: 1px solid #eef2f8;
            width: 100%;
        }

        .table-custom thead th {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 700;
            font-size: 0.85rem;
            color: #1f3e48;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 1rem;
        }

        .table-custom tbody td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid #f0f2f5;
            color: #334155;
        }

        .table-custom tbody tr:hover {
            background: #fafcff;
        }

        /* Chart cards */
        .chart-card {
            background: white;
            border-radius: 24px;
            padding: 1.5rem;
            margin-top: 1.5rem;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            border: 1px solid #eef2f8;
        }

        .chart-card h2 {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1f3e48;
            margin-bottom: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .chart-card h2 i {
            color: #1a6b5e;
        }

        canvas {
            max-height: 300px;
            width: 100%;
        }

        hr {
            border: none;
            height: 1px;
            background: linear-gradient(to right, transparent, #cbd5e1, transparent);
            margin: 1.5rem 0;
        }

        .footer-note {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
            font-size: 0.7rem;
            color: #8ba0bc;
        }
    </style>
</head>
<body>

<div class="reports-container">

    <!-- HERO - rangi ya kijani/teal kama code ya pili -->
    <div class="hero-reports">
        <h1><i class="fas fa-chart-line me-2"></i> Hospital Daily Reports</h1>
        <p><i class="far fa-calendar-alt me-1"></i> Real-time queue analytics & doctor performance dashboard</p>
    </div>

    <!-- QUEUE SUMMARY SECTION - muundo kama payment plan cards -->
    <div class="summary-card">
        <h2><i class="fas fa-chart-simple me-2 text-teal"></i> Queue Summary (Today)</h2>
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number"><?= $total ?? 0 ?></div>
                <div class="stat-label"><i class="fas fa-users me-1"></i> Total Patients</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?= $served ?? 0 ?></div>
                <div class="stat-label"><i class="fas fa-check-circle me-1 text-success"></i> Served</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?= $waiting ?? 0 ?></div>
                <div class="stat-label"><i class="fas fa-hourglass-half me-1 text-warning"></i> Waiting</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?= $called ?? 0 ?></div>
                <div class="stat-label"><i class="fas fa-bell me-1 text-info"></i> Called</div>
            </div>
        </div>
    </div>

    <!-- DOCTOR PERFORMANCE TABLE - styling fresh kama ile picha -->
    <div class="summary-card">
        <h2><i class="fas fa-user-md me-2"></i> Doctor Performance</h2>
        <div style="overflow-x: auto;">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th><i class="fas fa-stethoscope me-1"></i> Doctor Name</th>
                        <th><i class="fas fa-chalkboard-user me-1"></i> Total Served Today</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($doctorStats as $doctor): ?>
                        <?php
                        $count = \app\models\Queue::find()
                            ->where([
                                'doctor_id' => $doctor->id,
                                'status' => 'served'
                            ])
                            ->count();
                        ?>
                        <tr>
                            <td><strong><?= $doctor->name ?></strong></td>
                            <td>
                                <span class="badge" style="background: #d1fae5; color: #065f46; padding: 0.4rem 1rem; border-radius: 40px;">
                                    <i class="fas fa-user-check me-1"></i> <?= $count ?> patients
                                </span>
                             </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- HOSPITAL ANALYTICS DASHBOARD + QUEUE CHART -->
    <div class="chart-card">
        <h2><i class="fas fa-chart-bar"></i> 📊 Hospital Analytics Dashboard</h2>
        <canvas id="queueChart" height="100"></canvas>
    </div>

    <!-- TREND CHART CARD -->
    <div class="chart-card">
        <h2><i class="fas fa-chart-line"></i> 📈 Daily Queue Trend</h2>
        <canvas id="trendChart" height="100"></canvas>
    </div>

    <div class="footer-note">
        <i class="fas fa-microphone-alt me-1"></i> SmartQueue Hospital System • Daily Reports • 
        <strong>Data updated in real-time</strong>
    </div>

</div>

<!-- CHART.JS SCRIPTS - LOGIC HAIJABADILISHWA -->
<script>
// Queue Statistics Chart (Bar Chart)
const ctx = document.getElementById('queueChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Served', 'Waiting', 'Called'],
        datasets: [{
            label: 'Queue Statistics',
            data: [
                <?= $served ?? 0 ?>,
                <?= $waiting ?? 0 ?>,
                <?= $called ?? 0 ?>
            ],
            backgroundColor: [
                'green',
                'orange',
                'blue'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        }
    }
});

// Daily Queue Trend Chart (Line Chart) - LOGIC HAIJABADILISHWA
const trendLabels = <?= json_encode(array_column($trend ?? [], 'date')) ?>;
const trendData = <?= json_encode(array_column($trend ?? [], 'total')) ?>;

new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: trendLabels,
        datasets: [{
            label: 'Daily Queue Trend',
            data: trendData,
            borderColor: 'blue',
            backgroundColor: 'rgba(0,0,255,0.1)',
            tension: 0.3,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: true }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

</body>
</html>