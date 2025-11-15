<?php
require_once 'config.php';
redirectIfNotLogged();

if (!function_exists('redirectIfNotLogged')) {
    function redirectIfNotLogged() {}
}
if (!class_exists('Database')) {
    class Database {
        public function getConnection() {
            return new MockPDO();
        }
    }
    class MockPDO {
        public function prepare($query) { return $this; }
        public function execute() {}
        public function fetch(int $fetch_style = 0) { return ['count' => rand(50, 200)]; }
        public function fetchAll() { 
            return [
                ['id' => 1, 'incident_type' => 'pothole-repair', 'location' => 'Main St', 'status' => 'pending', 'submitted_at' => date('Y-m-d H:i:s', strtotime('-1 day'))],
                ['id' => 2, 'incident_type' => 'waste-collection', 'location' => 'Oak Ave', 'status' => 'resolved', 'submitted_at' => date('Y-m-d H:i:s', strtotime('-2 days'))]
            ];
        }
    }
}

$database = new Database();
$db = $database->getConnection();


$stats = [];
$queries = [
    'total_incidents' => "SELECT COUNT(*) as count FROM incidents",
    'resolved_incidents' => "SELECT COUNT(*) as count FROM incidents WHERE status = 'resolved'",
    'pending_incidents' => "SELECT COUNT(*) as count FROM incidents WHERE status = 'pending'"
];

foreach ($queries as $key => $query) {
    $stmt = $db->prepare($query);
    $stmt->execute();
    $stats[$key] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
}


$recent_incidents_query = "SELECT * FROM incidents ORDER BY submitted_at DESC LIMIT 5";
$recent_incidents_stmt = $db->prepare($recent_incidents_query);
$recent_incidents_stmt->execute();
$recent_incidents = $recent_incidents_stmt->fetchAll(PDO::FETCH_ASSOC);

$trends_query = "SELECT DATE_FORMAT(submitted_at,'%Y-%m') AS month, COUNT(*) AS count
                 FROM incidents 
                 WHERE submitted_at >= DATE_SUB(NOW(),INTERVAL 12 MONTH)
                 GROUP BY month ORDER BY month ASC";
$trends_stmt = $db->prepare($trends_query);
$trends_stmt->execute();
$trends_data = $trends_stmt->fetchAll(PDO::FETCH_ASSOC);
$types_query = "SELECT incident_type, COUNT(*) AS count
                FROM incidents GROUP BY incident_type ORDER BY count DESC";
$types_stmt = $db->prepare($types_query);
$types_stmt->execute();
$incident_types = $types_stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Analytics Dashboard - Municipality Incident Reporting";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="style.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="dashboard-page">

<?php include 'header.php'; ?>

<div class="dashboard-container">
<br>
<?php include 'sidebar.php'; ?>

<div class="main-content">

    <header class="dashboard-header">
        <div class="header-left"><h1>Analytics Dashboard</h1></div>

        <div class="header-right">
            <div class="search-box">
                <input type="text" placeholder="Search analytics reports...">
                <button>🔍</button>
            </div>
            <div class="header-controls">
                Filter By<br>
                <select class="period-select">
                    <option>Last 30 Days</option>
                    <option>Last 7 Days</option>
                    <option>Last 90 Days</option>
                </select>
                <button class="generate-report-btn">Generate Report</button>
            </div>
            <div class="user-profile">👤</div>
        </div>
    </header>

    <?php include 'weatherwo.php'; ?>
    <br>


    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Incidents Reported</h3>
            <div class="stat-number"><?php echo $stats['total_incidents']; ?></div>
            <div class="stat-change">Compared to last month (+15%)</div>
        </div>
        <div class="stat-card">
            <h3>Incidents Resolved</h3>
            <div class="stat-number green"><?php echo $stats['resolved_incidents']; ?></div>
            <div class="stat-change">Compared to last month (+10%)</div>
        </div>
        <div class="stat-card">
            <h3>Pending Incidents</h3>
            <div class="stat-number red"><?php echo $stats['pending_incidents']; ?></div>
            <div class="stat-change">Awaiting resolution</div>
        </div>
    </div>

    <div class="charts-section">

        <div class="chart-container">
            <h3>Incident Trends (Last 12 Months)</h3>
            <canvas id="trendsChart"></canvas>
        </div>

        <div class="chart-container">
            <h3>Incident Types Distribution</h3>
            <canvas id="typesChart"></canvas>
        </div>

    </div>

    <div class="operational-section">
        <h2>Recent Incident Alerts</h2>
        <div class="operational-grid">
            <div class="recent-alerts">
                <table class="alerts-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Type</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Reported On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_incidents as $incident): ?>
                        <tr>
                            <td>#<?php echo str_pad($incident['id'], 5, '0', STR_PAD_LEFT); ?></td>
                            <td><?php echo ucfirst(str_replace('-', ' ', $incident['incident_type'])); ?></td>
                            <td><?php echo $incident['location']; ?></td>
                            <td>
                                <span class="status-<?php echo $incident['status']; ?>">
                                    <?php echo ucfirst($incident['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('Y-m-d', strtotime($incident['submitted_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div><!-- main-content -->
</div><!-- dashboard-container -->

<script src="script.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const trendsData = <?php echo json_encode($trends_data); ?>;
    const tctx = document.getElementById('trendsChart').getContext('2d');

    new Chart(tctx, {
        type: 'line',
        data: {
            labels: trendsData.map(item => item.month),
            datasets: [{
                label: 'Incidents',
                data: trendsData.map(item => item.count),
                borderColor: '#4a7c59',
                backgroundColor: 'rgba(74,124,89,0.15)',
                tension: 0.4,
                fill: true
            }]
        },
        options: { responsive: true }
    });

    const typesData = <?php echo json_encode($incident_types); ?>;
    const ctx2 = document.getElementById('typesChart').getContext('2d');

    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: typesData.map(i => i.incident_type.replace('-', ' ')),
            datasets: [{
                data: typesData.map(i => i.count),
                backgroundColor: ['#ac0606ff','#0663a1ff','#ac7e08ff','#023838ff','#3b1c77ff','#0f7b03ff']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });

});
</script>

</body>
</html>

<?php include "footer.html"; ?>
