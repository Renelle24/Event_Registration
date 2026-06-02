<?php
// ============================================================
// SHARED LAYOUT - header
// Usage: include 'includes/header.php'; at top of each page
// ============================================================
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events Registration System</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:   #1a1a2e;
            --accent:    #e94560;
            --accent2:   #0f3460;
            --surface:   #16213e;
            --card:      #1e2a45;
            --text:      #e8eaf6;
            --muted:     #8892b0;
            --success:   #4caf82;
            --warning:   #f0a500;
            --danger:    #e94560;
            --border:    rgba(255,255,255,0.08);
            --radius:    12px;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--primary);
            color: var(--text);
            min-height: 100vh;
        }
        /* ---- NAVBAR ---- */
        nav {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            display: flex;
            align-items: center;
            height: 64px;
            position: sticky; top:0; z-index:100;
            box-shadow: 0 4px 24px rgba(0,0,0,0.3);
        }
        .nav-brand {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.2rem;
            color: var(--accent);
            text-decoration: none;
            letter-spacing: -0.5px;
            flex-shrink: 0;
        }
        .nav-brand span { color: var(--text); }
        .nav-links {
            display: flex;
            gap: 4px;
            margin-left: 40px;
            list-style: none;
            flex-wrap: wrap;
        }
        .nav-links a {
            color: var(--muted);
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        .nav-links a:hover { color: var(--text); background: var(--border); }
        .nav-links a.active { color: var(--accent); background: rgba(233,69,96,0.12); }

        /* ---- MAIN CONTAINER ---- */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 32px 24px;
        }
        .page-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .page-title::before {
            content: '';
            display: block;
            width: 4px;
            height: 28px;
            background: var(--accent);
            border-radius: 2px;
        }

        /* ---- CARDS ---- */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
            margin-bottom: 24px;
        }
        .card-title {
            font-family: 'Syne', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 16px;
        }

        /* ---- FORMS ---- */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group label {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 10px 14px;
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            transition: border-color 0.2s;
            outline: none;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--accent);
        }
        .form-group select option { background: var(--surface); }

        /* ---- BUTTONS ---- */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 20px;
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            text-decoration: none;
        }
        .btn-primary { background: var(--accent); color: #fff; }
        .btn-primary:hover { background: #c73652; transform: translateY(-1px); }
        .btn-secondary { background: var(--accent2); color: #fff; }
        .btn-secondary:hover { background: #0a2a4a; }
        .btn-success { background: var(--success); color: #fff; }
        .btn-success:hover { background: #3a9068; }
        .btn-danger { background: transparent; color: var(--danger); border: 1px solid var(--danger); }
        .btn-danger:hover { background: rgba(233,69,96,0.15); }
        .btn-sm { padding: 5px 12px; font-size: 0.8rem; }
        .btn-group { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 16px; }

        /* ---- TABLES ---- */
        .table-wrapper { overflow-x: auto; border-radius: var(--radius); }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
        }
        thead th {
            background: var(--accent2);
            color: var(--text);
            padding: 12px 16px;
            text-align: left;
            font-family: 'Syne', sans-serif;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }
        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.15s;
        }
        tbody tr:hover { background: rgba(255,255,255,0.03); }
        tbody td { padding: 11px 16px; color: var(--text); vertical-align: middle; }
        tbody tr:last-child { border-bottom: none; }

        /* ---- ALERTS ---- */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 0.875rem;
        }
        .alert-success { background: rgba(76,175,130,0.15); border: 1px solid var(--success); color: var(--success); }
        .alert-danger  { background: rgba(233,69,96,0.15);  border: 1px solid var(--danger);  color: var(--danger);  }
        .alert-info    { background: rgba(15,52,96,0.5);    border: 1px solid var(--accent2);  color: #90caf9; }

        /* ---- STAT BADGES ---- */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-accent  { background: rgba(233,69,96,0.2);  color: var(--accent); }
        .badge-success { background: rgba(76,175,130,0.2); color: var(--success); }
        .badge-muted   { background: rgba(136,146,176,0.2); color: var(--muted); }

        /* ---- STAT CARDS (index) ---- */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }
        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px 24px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .stat-card .stat-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--muted);
        }
        .stat-card .stat-value {
            font-family: 'Syne', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            color: var(--accent);
        }

        /* ---- SEARCH BAR ---- */
        .search-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 16px;
            align-items: flex-end;
            flex-wrap: wrap;
        }
        .search-bar .form-group { flex: 1; min-width: 180px; }
    </style>
</head>
<body>
<nav>
    <a class="nav-brand" href="index.php">ERS <span>System</span></a>
    <ul class="nav-links">
        <li><a href="index.php"            class="<?= $currentPage=='index.php'        ? 'active':'' ?>">🏠 Home</a></li>
        <li><a href="events.php"           class="<?= $currentPage=='events.php'       ? 'active':'' ?>">📅 Events</a></li>
        <li><a href="participants.php"     class="<?= $currentPage=='participants.php' ? 'active':'' ?>">👥 Participants</a></li>
        <li><a href="registration.php"     class="<?= $currentPage=='registration.php' ? 'active':'' ?>">📝 Registration</a></li>
        <li><a href="monitoring.php"       class="<?= $currentPage=='monitoring.php'   ? 'active':'' ?>">📊 Monitoring</a></li>
    </ul>
</nav>
