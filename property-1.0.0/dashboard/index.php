<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
?>
<?php
$page_title = "Dashboard";
$current_page = basename(__FILE__);
require "header.php";
$properties = count_rows($conn, 'properties');
$users = count_rows($conn, 'users');
$inquiries = count_rows($conn, 'property_bookings');
$agent_count_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'agent'");
$agents = $agent_count_query ? (int) mysqli_fetch_assoc($agent_count_query)['total'] : 0;
$recent = [];
$q = mysqli_query($conn, "SELECT * FROM properties ORDER BY property_id DESC LIMIT 6");
if ($q)
    while ($r = mysqli_fetch_assoc($q))
        $recent[] = $r;
?>
<div class="mb-4">
    <div class="eyebrow">Property Overview</div>
    <h1 class="page-title">Good morning, <?= e($_SESSION['name'] ?? 'Admin') ?> 👋</h1>
    <div class="muted">Track listings, leads and property performance from one place.</div>
</div>
<section class="dashboard-hero mb-4">
    <div class="dashboard-hero-copy">
        <span class="dashboard-hero-kicker"><i class="bi bi-stars"></i> Portfolio spotlight</span>
        <h2>Make every listing count.</h2>
        <p>Keep your property catalogue polished, discoverable and ready for the next enquiry.</p>
        <a href="addproperty.php" class="btn btn-light dashboard-hero-action"><i class="bi bi-plus-lg me-1"></i>Add
            Property</a>
    </div>
    <div class="dashboard-hero-image" role="img" aria-label="Modern property exterior"></div>
    <div class="dashboard-hero-metric"><strong><?= number_format($properties) ?></strong><span>active records</span></div>
</section>
<div class="row g-3 mb-4">
    <?php foreach ([
        ['Total Properties', $properties, 'bi-buildings-fill'],
        ['Registered Users', $users, 'bi-people-fill'],
        ['New Inquiries', $inquiries, 'bi-chat-left-dots-fill'],
        ['Agents', $agents, 'bi-person-badge-fill']
    ] as $s): ?>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat">
                <div class="stat-icon"><i class="bi <?= $s[2] ?>"></i></div>
                <h3><?= number_format($s[1]) ?></h3>
                <div class="muted small"><?= $s[0] ?></div>
                <div class="trend mt-2"><i class="bi bi-arrow-up-right"></i> Live database count</div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<div class="row g-4 mb-4">
    <div class="col-xl-8">
        <div class="panel">
            <div class="d-flex justify-content-between mb-3">
                <div>
                    <div class="panel-title">Property Performance</div>
                    <div class="muted small">Listings added over the last 6 months</div>
                </div><span class="badge bg-light text-dark">Live</span>
            </div>
            <div class="chart-box"><canvas id="performanceChart"></canvas></div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="panel h-100">
            <div class="panel-title mb-1">Property Status</div>
            <div class="muted small mb-3">Current listing distribution</div>
            <div class="chart-box"><canvas id="statusChart"></canvas></div>
        </div>
    </div>
</div>
<div class="row g-4 mb-4">
    <div class="col-xl-6">
        <div class="panel">
            <div class="panel-title mb-1">Property Type</div>
            <div class="muted small mb-3">Listings by category</div>
            <div class="chart-box"><canvas id="typeChart"></canvas></div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="panel">
            <div class="panel-title mb-1">Quick Actions</div>
            <div class="muted small mb-3">Manage your property business</div>
            <div class="row g-2">
                <div class="col-6"><a href="properties.php" class="btn btn-outline-dark w-100 py-3"><i
                            class="bi bi-house-add me-1"></i>Manage Properties</a></div>
                <div class="col-6"><a href="users.php" class="btn btn-outline-dark w-100 py-3"><i
                            class="bi bi-person-plus me-1"></i>Manage Users</a></div>
                <div class="col-6"><a href="inquiries.php" class="btn btn-outline-dark w-100 py-3"><i
                            class="bi bi-chat-dots me-1"></i>View Inquiries</a></div>
                <div class="col-6"><a href="reports.php" class="btn btn-gold w-100 py-3"><i
                            class="bi bi-graph-up me-1"></i>View Reports</a></div>
            </div>
        </div>
    </div>
</div>
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <div class="panel-title">Recent Properties</div>
            <div class="muted small">Latest listings added to the platform</div>
        </div><a href="properties.php" class="btn btn-sm btn-gold">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Property</th>
                    <th>Location</th>
                    <th>Price</th>
                    <th>Type</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$recent): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 muted">No properties found.</td>
                    </tr><?php endif; ?>
                <?php foreach ($recent as $r):
                    $status = strtolower($r['status'] ?? 'active'); ?>
                    <tr>
                        <td><strong><?= e($r['title'] ?? $r['property_name'] ?? 'Property') ?></strong></td>
                        <td><?= e('-') ?></td>
                        <td>₹<?= e('0') ?></td>
                        <td><?= e($r['purpose'] ?? '-') ?></td>
                        <td><span
                                class="badge-status <?= ($status === 'sold' ? 'sold-b' : ($status === 'rented' ? 'rent-b' : ($status === 'pending' ? 'pending-b' : 'active-b'))) ?>"><?= e(ucfirst($status)) ?></span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<script>
    Chart.defaults.font.family = "DM Sans, sans-serif";
    Chart.defaults.color = '#718492';

    new Chart(document.getElementById('performanceChart'), {
        type: 'line',
        data: {
            labels: ['Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug'],
            datasets: [{
                label: 'Listings',
                data: [12, 19, 15, 27, 24, 32],
                tension: .42,
                fill: true,
                borderColor: '#238b8d',
                backgroundColor: (context) => {
                    const chart = context.chart;
                    const { ctx, chartArea } = chart;
                    if (!chartArea) return 'rgba(35,139,141,.12)';
                    const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                    gradient.addColorStop(0, 'rgba(58,166,160,.30)');
                    gradient.addColorStop(1, 'rgba(58,166,160,.02)');
                    return gradient;
                },
                borderWidth: 3,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#238b8d',
                pointBorderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { display: false },
                tooltip: { backgroundColor: '#102a43', padding: 12, cornerRadius: 10, displayColors: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    border: { display: false },
                    ticks: { precision: 0, padding: 8 },
                    grid: { color: 'rgba(113,132,146,.14)', drawTicks: false }
                },
                x: {
                    border: { display: false },
                    ticks: { padding: 8 },
                    grid: { display: false }
                }
            }
        }
    });
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Active', 'Sold', 'Rented', 'Pending'],
            datasets: [{
                data: [62, 16, 14, 8],
                backgroundColor: ['#238b8d', '#d9a441', '#4186bd', '#d97856'],
                borderColor: '#fff',
                borderWidth: 5,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', padding: 18, boxWidth: 8, font: { size: 11, weight: '600' } } },
                tooltip: { backgroundColor: '#102a43', padding: 12, cornerRadius: 10 }
            }
        }
    });
    new Chart(document.getElementById('typeChart'), {
        type: 'bar',
        data: {
            labels: ['Apartment', 'Villa', 'House', 'Office', 'Shop', 'Land'],
            datasets: [{
                label: 'Properties',
                data: [42, 26, 21, 14, 11, 8],
                backgroundColor: ['#238b8d', '#3aa6a0', '#d9a441', '#d9b56d', '#78b9b1', '#8da8bd'],
                borderRadius: 9,
                borderSkipped: false,
                barThickness: 18
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { backgroundColor: '#102a43', padding: 12, cornerRadius: 10, displayColors: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    border: { display: false },
                    ticks: { precision: 0, padding: 8 },
                    grid: { color: 'rgba(113,132,146,.14)', drawTicks: false }
                },
                x: {
                    border: { display: false },
                    ticks: { padding: 8 },
                    grid: { display: false }
                }
            }
        }
    });
</script>
<?php require "footer.php"; ?>