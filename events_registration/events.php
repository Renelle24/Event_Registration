<?php
require_once 'includes/db.php';
include 'includes/header.php';

$msg = '';

// ============================================================
// ADD EVENT
// ============================================================
if (isset($_POST['add_event'])) {
    $evName  = $conn->real_escape_string(trim($_POST['evName']));
    $evDate  = $conn->real_escape_string($_POST['evDate']);
    $evVenue = $conn->real_escape_string(trim($_POST['evVenue']));
    $evRFee  = floatval($_POST['evRFee']);

    $sql = "INSERT INTO Events (evName, evDate, evVenue, evRFee) VALUES ('$evName','$evDate','$evVenue','$evRFee')";
    if ($conn->query($sql)) {
        $msg = ['type'=>'success', 'text'=>'✅ Event added successfully!'];
    } else {
        $msg = ['type'=>'danger',  'text'=>'❌ Error: ' . $conn->error];
    }
}

// ============================================================
// UPDATE EVENT
// ============================================================
if (isset($_POST['update_event'])) {
    $evCode  = intval($_POST['evCode']);
    $evName  = $conn->real_escape_string(trim($_POST['evName']));
    $evDate  = $conn->real_escape_string($_POST['evDate']);
    $evVenue = $conn->real_escape_string(trim($_POST['evVenue']));
    $evRFee  = floatval($_POST['evRFee']);

    $sql = "UPDATE Events SET evName='$evName', evDate='$evDate', evVenue='$evVenue', evRFee='$evRFee' WHERE evCode=$evCode";
    if ($conn->query($sql)) {
        $msg = ['type'=>'success', 'text'=>'✅ Event updated successfully!'];
    } else {
        $msg = ['type'=>'danger',  'text'=>'❌ Error: ' . $conn->error];
    }
}

// ============================================================
// DELETE EVENT
// ============================================================
if (isset($_GET['delete'])) {
    $evCode = intval($_GET['delete']);
    if ($conn->query("DELETE FROM Events WHERE evCode=$evCode")) {
        $msg = ['type'=>'success', 'text'=>'🗑️ Event deleted.'];
    } else {
        $msg = ['type'=>'danger',  'text'=>'❌ Cannot delete: ' . $conn->error];
    }
}

// ============================================================
// SEARCH / FETCH for editing
// ============================================================
$search    = '';
$editEvent = null;

if (isset($_GET['edit'])) {
    $editCode  = intval($_GET['edit']);
    $editEvent = $conn->query("SELECT * FROM Events WHERE evCode=$editCode")->fetch_assoc();
}

if (isset($_POST['search_event'])) {
    $search = $conn->real_escape_string(trim($_POST['search']));
}

// Fetch events
$whereClause = $search ? "WHERE evName LIKE '%$search%' OR evVenue LIKE '%$search%'" : '';
$events = $conn->query("SELECT * FROM Events $whereClause ORDER BY evDate DESC");
?>

<div class="container">
    <div class="page-title">📅 Events Management</div>

    <?php if ($msg): ?>
        <div class="alert alert-<?= $msg['type'] ?>"><?= $msg['text'] ?></div>
    <?php endif; ?>

    <!-- ADD / EDIT FORM -->
    <div class="card">
        <div class="card-title"><?= $editEvent ? '✏️ Edit Event' : '➕ Add New Event' ?></div>
        <form method="POST">
            <?php if ($editEvent): ?>
                <input type="hidden" name="evCode" value="<?= $editEvent['evCode'] ?>">
            <?php endif; ?>
            <div class="form-grid">
                <div class="form-group">
                    <label>Event Name</label>
                    <input type="text" name="evName" required placeholder="e.g. Tech Summit 2025"
                           value="<?= $editEvent ? htmlspecialchars($editEvent['evName']) : '' ?>">
                </div>
                <div class="form-group">
                    <label>Event Date</label>
                    <input type="date" name="evDate" required
                           value="<?= $editEvent ? $editEvent['evDate'] : '' ?>">
                </div>
                <div class="form-group">
                    <label>Venue</label>
                    <input type="text" name="evVenue" required placeholder="e.g. UC Main Auditorium"
                           value="<?= $editEvent ? htmlspecialchars($editEvent['evVenue']) : '' ?>">
                </div>
                <div class="form-group">
                    <label>Registration Fee (₱)</label>
                    <input type="number" step="0.01" name="evRFee" required placeholder="0.00"
                           value="<?= $editEvent ? $editEvent['evRFee'] : '' ?>">
                </div>
            </div>
            <div class="btn-group">
                <?php if ($editEvent): ?>
                    <button type="submit" name="update_event" class="btn btn-success">💾 Update Event</button>
                    <a href="events.php" class="btn btn-secondary">✖ Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add_event" class="btn btn-primary">➕ Add Event</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- SEARCH -->
    <div class="card">
        <div class="card-title">🔍 Search Events</div>
        <form method="POST">
            <div class="search-bar">
                <div class="form-group" style="flex:1;">
                    <label>Search by Name or Venue</label>
                    <input type="text" name="search" placeholder="Enter keyword..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <button type="submit" name="search_event" class="btn btn-secondary">Search</button>
                <a href="events.php" class="btn btn-secondary">Clear</a>
            </div>
        </form>

        <!-- TABLE -->
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Code</th>
                        <th>Event Name</th>
                        <th>Date</th>
                        <th>Venue</th>
                        <th>Reg. Fee</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $i = 1;
                if ($events && $events->num_rows > 0):
                    while ($row = $events->fetch_assoc()):
                ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><span class="badge badge-muted"><?= $row['evCode'] ?></span></td>
                        <td><?= htmlspecialchars($row['evName']) ?></td>
                        <td><?= date('M d, Y', strtotime($row['evDate'])) ?></td>
                        <td><?= htmlspecialchars($row['evVenue']) ?></td>
                        <td>₱<?= number_format($row['evRFee'], 2) ?></td>
                        <td>
                            <a href="events.php?edit=<?= $row['evCode'] ?>" class="btn btn-sm btn-secondary">✏️ Edit</a>
                            <a href="events.php?delete=<?= $row['evCode'] ?>" class="btn btn-sm btn-danger"
                               onclick="return confirm('Delete this event? This will also delete related records.')">🗑️ Delete</a>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="7" style="text-align:center; color:var(--muted); padding:32px;">No events found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
