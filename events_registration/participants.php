<?php
require_once 'includes/db.php';
include 'includes/header.php';

$msg = '';

// ============================================================
// ADD PARTICIPANT
// ============================================================
if (isset($_POST['add_participant'])) {
    $evCode    = intval($_POST['evCode']);
    $partFName = $conn->real_escape_string(trim($_POST['partFName']));
    $partLName = $conn->real_escape_string(trim($_POST['partLName']));
    $partDRate = floatval($_POST['partDRate']);

    $sql = "INSERT INTO Participants (evCode, partFName, partLName, partDRate) VALUES ($evCode,'$partFName','$partLName',$partDRate)";
    if ($conn->query($sql)) {
        $msg = ['type'=>'success', 'text'=>'✅ Participant added successfully!'];
    } else {
        $msg = ['type'=>'danger',  'text'=>'❌ Error: ' . $conn->error];
    }
}

// ============================================================
// UPDATE PARTICIPANT
// ============================================================
if (isset($_POST['update_participant'])) {
    $partID    = intval($_POST['partID']);
    $evCode    = intval($_POST['evCode']);
    $partFName = $conn->real_escape_string(trim($_POST['partFName']));
    $partLName = $conn->real_escape_string(trim($_POST['partLName']));
    $partDRate = floatval($_POST['partDRate']);

    $sql = "UPDATE Participants SET evCode=$evCode, partFName='$partFName', partLName='$partLName', partDRate=$partDRate WHERE partID=$partID";
    if ($conn->query($sql)) {
        $msg = ['type'=>'success', 'text'=>'✅ Participant updated successfully!'];
    } else {
        $msg = ['type'=>'danger',  'text'=>'❌ Error: ' . $conn->error];
    }
}

// ============================================================
// DELETE PARTICIPANT
// ============================================================
if (isset($_GET['delete'])) {
    $partID = intval($_GET['delete']);
    if ($conn->query("DELETE FROM Participants WHERE partID=$partID")) {
        $msg = ['type'=>'success', 'text'=>'🗑️ Participant deleted.'];
    } else {
        $msg = ['type'=>'danger',  'text'=>'❌ Cannot delete: ' . $conn->error];
    }
}

// ============================================================
// EDIT / SEARCH
// ============================================================
$search    = '';
$editPart  = null;

if (isset($_GET['edit'])) {
    $editID   = intval($_GET['edit']);
    $editPart = $conn->query("SELECT * FROM Participants WHERE partID=$editID")->fetch_assoc();
}

if (isset($_POST['search_participant'])) {
    $search = $conn->real_escape_string(trim($_POST['search']));
}

// Fetch events for dropdown
$eventsDropdown = $conn->query("SELECT evCode, evName FROM Events ORDER BY evName");

// Fetch participants
$whereClause = $search ? "WHERE p.partFName LIKE '%$search%' OR p.partLName LIKE '%$search%' OR e.evName LIKE '%$search%'" : '';
$participants = $conn->query("
    SELECT p.*, e.evName, e.evRFee
    FROM Participants p
    LEFT JOIN Events e ON p.evCode = e.evCode
    $whereClause
    ORDER BY p.partLName, p.partFName
");
?>

<div class="container">
    <div class="page-title">👥 Participants Management</div>

    <?php if ($msg): ?>
        <div class="alert alert-<?= $msg['type'] ?>"><?= $msg['text'] ?></div>
    <?php endif; ?>

    <!-- ADD / EDIT FORM -->
    <div class="card">
        <div class="card-title"><?= $editPart ? '✏️ Edit Participant' : '➕ Add New Participant' ?></div>
        <form method="POST">
            <?php if ($editPart): ?>
                <input type="hidden" name="partID" value="<?= $editPart['partID'] ?>">
            <?php endif; ?>
            <div class="form-grid">
                <div class="form-group">
                    <label>Event</label>
                    <select name="evCode" required>
                        <option value="">-- Select Event --</option>
                        <?php if ($eventsDropdown): while ($ev = $eventsDropdown->fetch_assoc()): ?>
                            <option value="<?= $ev['evCode'] ?>"
                                <?= ($editPart && $editPart['evCode'] == $ev['evCode']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($ev['evName']) ?>
                            </option>
                        <?php endwhile; endif; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="partFName" required placeholder="e.g. Juan"
                           value="<?= $editPart ? htmlspecialchars($editPart['partFName']) : '' ?>">
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="partLName" required placeholder="e.g. Dela Cruz"
                           value="<?= $editPart ? htmlspecialchars($editPart['partLName']) : '' ?>">
                </div>
                <div class="form-group">
                    <label>Discount Rate (%)</label>
                    <input type="number" step="0.01" min="0" max="100" name="partDRate" required placeholder="0.00"
                           value="<?= $editPart ? $editPart['partDRate'] : '0' ?>">
                </div>
            </div>
            <div class="btn-group">
                <?php if ($editPart): ?>
                    <button type="submit" name="update_participant" class="btn btn-success">💾 Update Participant</button>
                    <a href="participants.php" class="btn btn-secondary">✖ Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add_participant" class="btn btn-primary">➕ Add Participant</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- SEARCH -->
    <div class="card">
        <div class="card-title">🔍 Search Participants</div>
        <form method="POST">
            <div class="search-bar">
                <div class="form-group" style="flex:1;">
                    <label>Search by Name or Event</label>
                    <input type="text" name="search" placeholder="Enter keyword..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <button type="submit" name="search_participant" class="btn btn-secondary">Search</button>
                <a href="participants.php" class="btn btn-secondary">Clear</a>
            </div>
        </form>

        <!-- TABLE -->
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Event</th>
                        <th>Reg. Fee</th>
                        <th>Discount %</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $i = 1;
                if ($participants && $participants->num_rows > 0):
                    while ($row = $participants->fetch_assoc()):
                ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><span class="badge badge-muted"><?= $row['partID'] ?></span></td>
                        <td><?= htmlspecialchars($row['partLName'] . ', ' . $row['partFName']) ?></td>
                        <td><?= htmlspecialchars($row['evName'] ?? 'N/A') ?></td>
                        <td>₱<?= number_format($row['evRFee'] ?? 0, 2) ?></td>
                        <td><span class="badge badge-accent"><?= $row['partDRate'] ?>%</span></td>
                        <td>
                            <a href="participants.php?edit=<?= $row['partID'] ?>" class="btn btn-sm btn-secondary">✏️ Edit</a>
                            <a href="participants.php?delete=<?= $row['partID'] ?>" class="btn btn-sm btn-danger"
                               onclick="return confirm('Delete this participant?')">🗑️ Delete</a>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="7" style="text-align:center; color:var(--muted); padding:32px;">No participants found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
