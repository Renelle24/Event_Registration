<?php
require_once 'includes/db.php';
include 'includes/header.php';

// ============================================================
// FILTER BY EVENT NAME (spec: filter by Event's Name)
// ============================================================
$filterEvent = '';
$results     = null;
$summary     = null;

if (isset($_POST['filter'])) {
    $filterEvent = $conn->real_escape_string(trim($_POST['filterEvent']));
}

// Fetch all event names for dropdown
$eventNames = $conn->query("SELECT evCode, evName FROM Events ORDER BY evName");

if ($filterEvent !== '') {
    // ---- MAIN QUERY: Registration records matching event name ----
    $results = $conn->query("
        SELECT 
            e.evName,
            CONCAT(p.partFName, ' ', p.partLName) AS participantName,
            r.regDate,
            r.regFPaid,
            r.regPMode,
            e.evRFee,
            p.partDRate,
            (e.evRFee * p.partDRate / 100) AS discountAmount
        FROM Registration r
        JOIN Participants p ON r.partID = p.partID
        JOIN Events e ON p.evCode = e.evCode
        WHERE e.evName LIKE '%$filterEvent%'
        ORDER BY r.regDate DESC
    ");

    // ---- AGGREGATE SUMMARY ----
    // COUNT() - number of records
    // SUM()   - total registration fees paid
    // (a * evRFee) - b  →  total amount of discounts
    //   where a = partDRate/100, b = regFPaid  (interpreted as: SUM(evRFee * partDRate / 100))
    $summary = $conn->query("
        SELECT 
            COUNT(r.regCode)                        AS totalCount,
            SUM(r.regFPaid)                         AS totalFeesPaid,
            SUM(e.evRFee * p.partDRate / 100)       AS totalDiscounts
        FROM Registration r
        JOIN Participants p ON r.partID = p.partID
        JOIN Events e ON p.evCode = e.evCode
        WHERE e.evName LIKE '%$filterEvent%'
    ")->fetch_assoc();
}
?>

<div class="container">
    <div class="page-title">📊 Events Registration Monitoring</div>

    <!-- FILTER FORM -->
    <div class="card">
        <div class="card-title">🔍 Filter by Event's Name</div>
        <form method="POST">
            <div class="search-bar">
                <div class="form-group" style="flex:1;">
                    <label>Event Name</label>
                    <input type="text" name="filterEvent" placeholder="Type event name to filter..."
                           value="<?= htmlspecialchars($filterEvent) ?>">
                </div>
                <div class="form-group" style="min-width:200px;">
                    <label>Or pick from list</label>
                    <select onchange="document.querySelector('[name=filterEvent]').value = this.value">
                        <option value="">-- Quick Select --</option>
                        <?php if ($eventNames): while ($ev = $eventNames->fetch_assoc()): ?>
                            <option value="<?= htmlspecialchars($ev['evName']) ?>"
                                <?= ($filterEvent == $ev['evName']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($ev['evName']) ?>
                            </option>
                        <?php endwhile; endif; ?>
                    </select>
                </div>
                <button type="submit" name="filter" class="btn btn-primary">🔍 Filter</button>
                <a href="monitoring.php" class="btn btn-secondary">Clear</a>
            </div>
        </form>
    </div>

    <?php if (isset($_POST['filter'])): ?>

    <!-- AGGREGATE SUMMARY CARDS -->
    <?php if ($summary): ?>
    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-label">COUNT() — # of Records</div>
            <div class="stat-value"><?= $summary['totalCount'] ?? 0 ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">SUM() — Total Fees Paid</div>
            <div class="stat-value" style="font-size:1.6rem; color:var(--success);">
                ₱<?= number_format($summary['totalFeesPaid'] ?? 0, 2) ?>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-label">(a×evRFee)−b — Total Discounts</div>
            <div class="stat-value" style="font-size:1.6rem; color:var(--warning);">
                ₱<?= number_format($summary['totalDiscounts'] ?? 0, 2) ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- RESULTS TABLE -->
    <div class="card">
        <div class="card-title">
            📋 Results for: <span style="color:var(--accent);">"<?= htmlspecialchars($filterEvent) ?>"</span>
        </div>

        <?php if ($filterEvent === ''): ?>
            <div class="alert alert-info">ℹ️ Enter an event name above to filter registration records.</div>
        <?php elseif (!$results || $results->num_rows === 0): ?>
            <div class="alert alert-danger">❌ No registration records found for "<strong><?= htmlspecialchars($filterEvent) ?></strong>".</div>
        <?php else: ?>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <!-- (h) headers as per spec -->
                        <th>Event's Name [h]</th>
                        <th>Participant's Full Name</th>
                        <th>Registration Date</th>
                        <th>Registration Fee Paid</th>
                        <th>Orig. Fee</th>
                        <th>Discount %</th>
                        <th>Discount Amount</th>
                        <th>Payment Mode</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $i = 1;
                $prevEvent = '';
                while ($row = $results->fetch_assoc()):
                    // Group header by event name
                    $isNewEvent = ($row['evName'] !== $prevEvent);
                    $prevEvent  = $row['evName'];
                ?>
                    <?php if ($isNewEvent): ?>
                    <tr>
                        <td colspan="9" style="background:var(--accent2); color:var(--text); font-family:'Syne',sans-serif; font-weight:700; padding:10px 16px; font-size:0.85rem;">
                            📅 <?= htmlspecialchars($row['evName']) ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($row['evName']) ?></td>
                        <td><?= htmlspecialchars($row['participantName']) ?></td>
                        <td><?= date('M d, Y', strtotime($row['regDate'])) ?></td>
                        <td><strong style="color:var(--success);">₱<?= number_format($row['regFPaid'], 2) ?></strong></td>
                        <td>₱<?= number_format($row['evRFee'], 2) ?></td>
                        <td><span class="badge badge-accent"><?= $row['partDRate'] ?>%</span></td>
                        <td style="color:var(--warning);">₱<?= number_format($row['discountAmount'], 2) ?></td>
                        <td><span class="badge badge-muted"><?= $row['regPMode'] ?></span></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr style="background:rgba(233,69,96,0.08); font-weight:700; border-top:2px solid var(--accent);">
                        <td colspan="4" style="padding:12px 16px; font-family:'Syne',sans-serif; color:var(--accent);">
                            AGGREGATES
                        </td>
                        <td style="padding:12px 16px; color:var(--success);">
                            SUM: ₱<?= number_format($summary['totalFeesPaid'] ?? 0, 2) ?>
                        </td>
                        <td colspan="2"></td>
                        <td style="padding:12px 16px; color:var(--warning);">
                            SUM: ₱<?= number_format($summary['totalDiscounts'] ?? 0, 2) ?>
                        </td>
                        <td style="padding:12px 16px;">
                            COUNT: <?= $summary['totalCount'] ?? 0 ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <?php endif; ?>
    </div>

    <?php else: ?>
        <div class="alert alert-info" style="text-align:center; padding:32px;">
            📊 Use the filter above to display registration monitoring data.<br>
            <small style="color:var(--muted);">Results will show COUNT(), SUM(), and total discounts using aggregate functions.</small>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
