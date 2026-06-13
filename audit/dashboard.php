<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOHECO I - Audit Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: #f0f7f0;
            font-family: Arial, sans-serif;
            font-size: 17px;
            color: #1a1a1a;
        }

        .topbar {
            background: #1b5e20;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        .topbar-brand { display: flex; align-items: center; gap: 14px; }

        .topbar-brand img {
            width: 48px; height: 48px;
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,0.4);
            object-fit: contain;
            background: #fff;
        }

        .coop-name { font-size: 15px; font-weight: 700; color: #fff; letter-spacing: 0.3px; }
        .coop-sub  { font-size: 12px; color: rgba(255,255,255,0.65); }

        .btn-logout {
            display: flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,0.12);
            color: #fff;
            border: 2px solid rgba(255,255,255,0.35);
            border-radius: 8px;
            padding: 10px 20px;
            font-size: 15px; font-weight: 600;
            cursor: pointer; text-decoration: none;
            transition: background 0.15s;
        }
        .btn-logout:hover { background: rgba(255,255,255,0.22); }
        .btn-logout i { font-size: 20px; }

        .main { max-width: 960px; margin: 0 auto; padding: 2.5rem 1.5rem; }

        .welcome-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: #e8f5e9; color: #1b5e20;
            border-radius: 8px; padding: 6px 14px;
            font-size: 14px; font-weight: 600;
            margin-bottom: 1.25rem;
        }

        .page-title { font-size: 26px; font-weight: 700; color: #1b5e20; margin-bottom: 6px; }
        .page-sub   { font-size: 15px; color: #555; margin-bottom: 2rem; }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
        }

        .card {
            background: #fff;
            border-radius: 14px;
            border: 2px solid #c8e6c9;
            padding: 2rem 1.75rem;
            text-decoration: none; color: inherit;
            display: flex; flex-direction: column;
            align-items: flex-start; gap: 1rem;
            transition: border-color 0.15s, transform 0.15s, box-shadow 0.15s;
            cursor: pointer;
        }
        .card:hover {
            border-color: #2e7d32;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(46,125,50,0.15);
        }

        .card-icon {
            width: 64px; height: 64px;
            border-radius: 14px;
            background: #e8f5e9;
            display: flex; align-items: center; justify-content: center;
        }
        .card-icon i { font-size: 32px; color: #2e7d32; }
        .card-label  { font-size: 20px; font-weight: 700; color: #1a1a1a; line-height: 1.3; }
        .card-desc   { font-size: 14px; color: #666; line-height: 1.5; }
        .card-arrow  { margin-top: auto; font-size: 22px; color: #2e7d32; }

        .footer { text-align: center; margin-top: 3rem; font-size: 13px; color: #999; }
    </style>
</head>
<body>

<nav class="topbar">
    <div class="topbar-brand">
        <img src="https://theboholtribune.com/wp-content/uploads/2022/10/boheco1.png" alt="BOHECO I Logo">
        <div>
            <div class="coop-name">BOHECO I</div>
            <div class="coop-sub">Bohol I Electric Cooperative, Inc.</div>
        </div>
    </div>
    <a href="../auth/logout.php" class="btn-logout">
        <i class="ti ti-logout" aria-hidden="true"></i>
        Log Out
    </a>
</nav>

<main class="main">

    <div class="welcome-badge">
        <i class="ti ti-user-check" aria-hidden="true"></i>
        Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?>
    </div>

    <h1 class="page-title">Audit Dashboard</h1>
    <p class="page-sub">Select an action below to get started.</p>

    <div class="cards">

        <a href="transactions.php" class="card">
            <div class="card-icon">
                <i class="ti ti-arrows-exchange" aria-hidden="true"></i>
            </div>
            <div>
                <div class="card-label">Stock Transactions</div>
                <div class="card-desc">View and audit all stock movement and transaction records.</div>
            </div>
            <i class="ti ti-arrow-right card-arrow" aria-hidden="true"></i>
        </a>

        <a href="requests.php" class="card">
            <div class="card-icon">
                <i class="ti ti-clipboard-list" aria-hidden="true"></i>
            </div>
            <div>
                <div class="card-label">Material Requests</div>
                <div class="card-desc">Review and verify submitted material requests.</div>
            </div>
            <i class="ti ti-arrow-right card-arrow" aria-hidden="true"></i>
        </a>

        <a href="reports.php" class="card">
            <div class="card-icon">
                <i class="ti ti-report-analytics" aria-hidden="true"></i>
            </div>
            <div>
                <div class="card-label">Reports</div>
                <div class="card-desc">Generate and export audit reports and summaries.</div>
            </div>
            <i class="ti ti-arrow-right card-arrow" aria-hidden="true"></i>
        </a>

    </div>

    <p class="footer">&copy; <?php echo date('Y'); ?> Bohol I Electric Cooperative, Inc. &middot; Tubigon, Bohol</p>

</main>
</body>
</html>