<?php
require_once 'includes/db.php';
include 'includes/header.php';

$msg = '';

// ============================================================
// REGISTER PARTICIPANT TO EVENT
// ============================================================
if (isset($_POST['add_registration'])) {
    $partID   = intval($_POST['partID']);
    $regDate  = $conn->real_escape_string($_POST['regDate']);
    $regPMode = $conn->real_escape_string(trim($_POST['regPMode']));

    // Get the participant's event fee and discount rate to compute regFPaid
    $partData = $conn->query("
        SELECT p.partDRate, e.evRFee
        FROM Participants p
        JOIN Events e ON p.evCode = e.evCode
        WHERE p.partID = $partID
    ")->fetch_assoc();

    if ($partData) {
        // Formula from spec: regFPaid = evRFee - partDRate  (fee minus discount rate amount)
        // Interpreted as: regFPaid = evRFee - (evRFee * partDRate / 100)
        $evRFee    = floatval($partData['evRFee']);
        $discount  = floatval($partData['partDRate']);
        $regFPaid  = $evRFee - ($evRFee * $discount / 100);

        $sql = "INSERT INTO Registration (partID, regDate, regFPaid, regPMode) VALUES ($partID,'$regDate',$regFPaid,'$regPMode')";
        if ($conn->query($sql)) {
            $msg = ['type'=>'success', 'text'=>"✅ Registered! Fee paid: ₱" . number_format($regFPaid, 2) . " (after {$discount}% discount on ₱" . number_format($evRFee, 2) . ")"];
        } else {
            $msg = ['type'=>'danger', 'text'=>'❌ Error: ' . $conn->error];
        }
    } else {
        $msg = ['type'=>'danger', 'text'=>'❌ Participant not found.'];
    }
}

// ============================================================
// DELETE REGISTRATION
// ============================================================
if (isset($_GET['delete'])) {
    $regCode = intval($_GET['delete']);
    if ($conn->query("DELETE FROM Registration WHERE regCode=$regCode")) {
        $msg = ['type'=>'success', 'text'=>'🗑️ Registration deleted.'];
    } else {
        $msg = ['type'=>'danger',  'text'=>'❌ Error: ' . $conn->error];
    }
}

// Fetch participants for dropdown
$participantsDropdown = $conn->query("
    SELECT p.partID, p.partFName, p.partLName, p.partDRate, e.evName, e.evRFee
    FROM Participants p
    LEFT JOIN Events e ON p.evCode = e.evCode
    ORDER BY p.partLName, p.partFName
");

// Fetch all registrations - latest to oldest (spec requirement)
$registrations = $conn->query("
    SELECT r.*, 
           CONCAT(p.partLName, ', ', p.partFName) AS fullName,
           p.partDRate,
           e.evName,
           e.evRFee
    FROM Registration r
    JOIN Participants p ON r.partID = p.partID
    JOIN Events e ON p.evCode = e.evCode
    ORDER BY r.regDate DESC
");

// For fee preview - build participant data as JSON for JS
$partList = [];
if ($participantsDropdown && $participantsDropdown->num_rows > 0) {
    while ($p = $participantsDropdown->fetch_assoc()) {
        $partList[$p['partID']] = [
            'evName'    => $p['evName'],
            'evRFee'    => floatval($p['evRFee']),
            'partDRate' => floatval($p['partDRate']),
        ];
    }
}
// Reset pointer
$participantsDropdown = $conn->query("
    SELECT p.partID, p.partFName, p.partLName, p.partDRate, e.evName, e.evRFee
    FROM Participants p
    LEFT JOIN Events e ON p.evCode = e.evCode
    ORDER BY p.partLName, p.partFName
");
?>

<div class="container">
    <div class="page-title">📝 Participant Registration</div>

    <?php if ($msg): ?>
        <div class="alert alert-<?= $msg['type'] ?>"><?= $msg['text'] ?></div>
    <?php endif; ?>

    <!-- REGISTRATION FORM -->
    <div class="card">
        <div class="card-title">➕ Register Participant to an Event</div>
        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Select Participant</label>
                    <select name="partID" required id="partSelect" onchange="computeFee()">
                        <option value="">-- Select Participant --</option>
                        <?php if ($participantsDropdown): while ($p = $participantsDropdown->fetch_assoc()): ?>
                            <option value="<?= $p['partID'] ?>"
                                    data-fee="<?= $p['evRFee'] ?>"
                                    data-rate="<?= $p['partDRate'] ?>"
                                    data-event="<?= htmlspecialchars($p['evName']) ?>">
                                <?= htmlspecialchars($p['partLName'] . ', ' . $p['partFName']) ?>
                                (<?= htmlspecialchars($p['evName'] ?? 'No Event') ?>)
                            </option>
                        <?php endwhile; endif; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Registration Date</label>
                    <input type="date" name="regDate" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="form-group">
                    <label>Payment Mode</label>
                    <select name="regPMode" required>
                        <option value="">-- Select Mode --</option>
                        <option value="Cash">Cash</option>
                        <option value="Card">Card</option>
                        <option value="Online">Online</option>
                    </select>
                </div>
            </div>

            <!-- Fee Preview -->
            <div id="feePreview" style="display:none; margin-top:16px;">
                <div class="alert alert-info" id="feeDetails"></div>
            </div>

            <div class="btn-group">
                <button type="submit" name="add_registration" class="btn btn-primary">📝 Register</button>
            </div>
        </form>
    </div>

    <!-- REGISTRATION RECORDS -->
    <div class="card">
        <div class="card-title">📋 Registration Records (Latest to Oldest)</div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Reg Code</th>
                        <th>Participant</th>
                        <th>Event</th>
                        <th>Reg. Date</th>
                        <th>Orig. Fee</th>
                        <th>Discount %</th>
                        <th>Fee Paid</th>
                        <th>Payment</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $i = 1;
                if ($registrations && $registrations->num_rows > 0):
                    while ($row = $registrations->fetch_assoc()):
                        $savings = floatval($row['evRFee']) - floatval($row['regFPaid']);
                ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><span class="badge badge-muted"><?= $row['regCode'] ?></span></td>
                        <td><?= htmlspecialchars($row['fullName']) ?></td>
                        <td><?= htmlspecialchars($row['evName']) ?></td>
                        <td><?= date('M d, Y', strtotime($row['regDate'])) ?></td>
                        <td>₱<?= number_format($row['evRFee'], 2) ?></td>
                        <td><span class="badge badge-accent"><?= $row['partDRate'] ?>%</span></td>
                        <td><strong style="color:var(--success);">₱<?= number_format($row['regFPaid'], 2) ?></strong></td>
                        <td><span class="badge badge-muted"><?= $row['regPMode'] ?></span></td>
                        <td>
                            <a href="registration.php?delete=<?= $row['regCode'] ?>" class="btn btn-sm btn-danger"
                               onclick="return confirm('Delete this registration?')">🗑️</a>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="10" style="text-align:center; color:var(--muted); padding:32px;">No registrations yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function computeFee() {
    const sel = document.getElementById('partSelect');
    const opt = sel.options[sel.selectedIndex];
    const preview = document.getElementById('feePreview');
    const details = document.getElementById('feeDetails');

    if (!opt.value) { preview.style.display = 'none'; return; }

    const fee    = parseFloat(opt.getAttribute('data-fee'))  || 0;
    const rate   = parseFloat(opt.getAttribute('data-rate')) || 0;
    const evName = opt.getAttribute('data-event');
    const discount    = fee * rate / 100;
    const feePaid     = fee - discount;

    details.innerHTML = `
        <strong>💡 Fee Computation for: ${evName}</strong><br>
        Original Fee: <strong>₱${fee.toFixed(2)}</strong> &nbsp;|&nbsp;
        Discount: <strong>${rate}% (₱${discount.toFixed(2)})</strong> &nbsp;|&nbsp;
        <span style="color:var(--success);">Fee to Pay: <strong>₱${feePaid.toFixed(2)}</strong></span>
    `;
    preview.style.display = 'block';
}
</script>

<?php include 'includes/footer.php'; ?>
