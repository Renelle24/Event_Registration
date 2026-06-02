<?php
require_once 'includes/db.php';
include 'includes/header.php';

// Count stats for dashboard
$totalEvents   = $conn->query("SELECT COUNT(*) as c FROM Events")->fetch_assoc()['c'];
$totalPart     = $conn->query("SELECT COUNT(*) as c FROM Participants")->fetch_assoc()['c'];
$totalReg      = $conn->query("SELECT COUNT(*) as c FROM Registration")->fetch_assoc()['c'];
$totalRevenue  = $conn->query("SELECT SUM(regFPaid) as s FROM Registration")->fetch_assoc()['s'] ?? 0;
?>

<div class="container">
    <div class="page-title">Events Registration System</div>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-label">Total Events</div>
            <div class="stat-value"><?= $totalEvents ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Participants</div>
            <div class="stat-value"><?= $totalPart ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Registrations</div>
            <div class="stat-value"><?= $totalReg ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Revenue</div>
            <div class="stat-value" style="font-size:1.5rem;">₱<?= number_format($totalRevenue, 2) ?></div>
        </div>
    </div>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(260px,1fr)); gap:16px;">

        <a href="events.php" style="text-decoration:none;">
            <div class="card" style="cursor:pointer; transition:transform 0.2s; border-color:rgba(233,69,96,0.3);"
                 onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='none'">
                <div style="font-size:2.5rem; margin-bottom:12px;">📅</div>
                <div class="card-title" style="margin:0 0 6px;">Events Management</div>
                <p style="color:var(--muted); font-size:0.875rem;">Add, search, update, delete, and view all events.</p>
            </div>
        </a>

        <a href="participants.php" style="text-decoration:none;">
            <div class="card" style="cursor:pointer; transition:transform 0.2s; border-color:rgba(15,52,96,0.6);"
                 onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='none'">
                <div style="font-size:2.5rem; margin-bottom:12px;">👥</div>
                <div class="card-title" style="margin:0 0 6px;">Participants Management</div>
                <p style="color:var(--muted); font-size:0.875rem;">Add, search, update, delete, and view all participants.</p>
            </div>
        </a>

        <a href="registration.php" style="text-decoration:none;">
            <div class="card" style="cursor:pointer; transition:transform 0.2s; border-color:rgba(76,175,130,0.3);"
                 onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='none'">
                <div style="font-size:2.5rem; margin-bottom:12px;">📝</div>
                <div class="card-title" style="margin:0 0 6px;">Participant Registration</div>
                <p style="color:var(--muted); font-size:0.875rem;">Register participant to an event. Auto-computes fee with discount.</p>
            </div>
        </a>

        <a href="monitoring.php" style="text-decoration:none;">
            <div class="card" style="cursor:pointer; transition:transform 0.2s; border-color:rgba(240,165,0,0.3);"
                 onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='none'">
                <div style="font-size:2.5rem; margin-bottom:12px;">📊</div>
                <div class="card-title" style="margin:0 0 6px;">Registration Monitoring</div>
                <p style="color:var(--muted); font-size:0.875rem;">Filter by Event Name. Shows COUNT, SUM, and total discounts.</p>
            </div>
        </a>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
