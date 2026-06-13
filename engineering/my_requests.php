<?php
session_start();
include "../config/database.php";

$user_id = $_SESSION['user_id'];

$sql = "
SELECT
    mr.*,
    m.material_name
FROM material_requests mr
JOIN materials m
ON mr.material_id = m.material_id
WHERE requested_by = '$user_id'
ORDER BY request_date DESC
";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOHECO I - My Requests</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: #f0f7f0;
            font-family: Arial, sans-serif;
            font-size: 17px;
            color: #1a1a1a;
        }

        /* TOP NAV */
        .topbar {
            background: #1b5e20;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        .topbar-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .topbar-brand img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,0.4);
            object-fit: contain;
            background: #fff;
        }

        .topbar-brand-text .coop-name {
            font-size: 15px;
            font-weight: 700;
            color: #ffffff;
        }

        .topbar-brand-text .coop-sub {
            font-size: 12px;
            color: rgba(255,255,255,0.65);
        }

        .btn-back {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.12);
            color: #ffffff;
            border: 2px solid rgba(255,255,255,0.35);
            border-radius: 8px;
            padding: 10px 20px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.15s;
        }

        .btn-back:hover { background: rgba(255,255,255,0.22); }
        .btn-back i { font-size: 20px; }

        /* MAIN */
        .main {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 26px;
            font-weight: 700;
            color: #1b5e20;
            margin-bottom: 4px;
        }

        .page-sub {
            font-size: 15px;
            color: #555;
        }

        .btn-new {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #2e7d32;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 13px 24px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.15s;
            white-space: nowrap;
        }

        .btn-new:hover { background: #1b5e20; }
        .btn-new i { font-size: 22px; }

        /* TABLE CARD */
        .table-card {
            background: #ffffff;
            border-radius: 14px;
            border: 2px solid #c8e6c9;
            overflow: hidden;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 560px;
        }

        thead {
            background: #2e7d32;
        }

        thead th {
            padding: 16px 20px;
            text-align: left;
            font-size: 15px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 0.3px;
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1.5px solid #e8f5e9;
            transition: background 0.1s;
        }

        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #f1f8f1; }

        tbody td {
            padding: 16px 20px;
            font-size: 16px;
            color: #1a1a1a;
            vertical-align: middle;
        }

        .td-qty {
            font-weight: 700;
            color: #1b5e20;
            font-size: 17px;
        }

        .td-date {
            color: #666;
            font-size: 14px;
            white-space: nowrap;
        }

        /* STATUS BADGES */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge i { font-size: 15px; }

        .badge-pending {
            background: #fff8e1;
            color: #f57f17;
            border: 1.5px solid #ffe082;
        }

        .badge-approved {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1.5px solid #a5d6a7;
        }

        .badge-rejected {
            background: #ffebee;
            color: #c62828;
            border: 1.5px solid #ffcdd2;
        }

        .badge-released {
            background: #e3f2fd;
            color: #1565c0;
            border: 1.5px solid #90caf9;
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #888;
        }

        .empty-state i {
            font-size: 56px;
            color: #c8e6c9;
            margin-bottom: 1rem;
            display: block;
        }

        .empty-state p { font-size: 17px; margin-bottom: 1.25rem; }

        .btn-empty {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #2e7d32;
            color: #fff;
            border-radius: 10px;
            padding: 12px 24px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.15s;
        }

        .btn-empty:hover { background: #1b5e20; }

        /* FOOTER */
        .footer {
            text-align: center;
            margin-top: 3rem;
            font-size: 13px;
            color: #999;
        }
    </style>
</head>
<body>

<!-- TOP NAV -->
<nav class="topbar">
    <div class="topbar-brand">
        <img src="https://boheco1.com/wp-content/uploads/2024/04/boheco-1-1024x1012-1.png" alt="BOHECO I Logo">
        <div class="topbar-brand-text">
            <div class="coop-name">BOHECO I</div>
            <div class="coop-sub">Bohol I Electric Cooperative, Inc.</div>
        </div>
    </div>
    <a href="../engineering/dashboard.php" class="btn-back">
        <i class="ti ti-arrow-left" aria-hidden="true"></i>
        Back to Dashboard
    </a>
</nav>

<!-- MAIN -->
<main class="main">

    <div class="page-header">
        <div>
            <h1 class="page-title">My Requests</h1>
            <p class="page-sub">Track the status of your material requests.</p>
        </div>
        <a href="request_material.php" class="btn-new">
            <i class="ti ti-plus" aria-hidden="true"></i>
            New Request
        </a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Material</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['material_name']); ?></td>
                    <td class="td-qty"><?php echo htmlspecialchars($row['quantity']); ?></td>

                    <td>
                        <?php if ($row['status'] == 'Pending'): ?>
                            <span class="badge badge-pending">
                                <i class="ti ti-clock" aria-hidden="true"></i>
                                Pending
                            </span>
                        <?php elseif ($row['status'] == 'Approved'): ?>
                            <span class="badge badge-approved">
                                <i class="ti ti-circle-check" aria-hidden="true"></i>
                                Approved
                            </span>
                        <?php elseif ($row['status'] == 'Released'): ?>
                            <span class="badge badge-released">
                                <i class="ti ti-send" aria-hidden="true"></i>
                                Released
                            </span>
                        <?php else: ?>
                            <span class="badge badge-rejected">
                                <i class="ti ti-circle-x" aria-hidden="true"></i>
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>
                        <?php endif; ?>
                    </td>

                    <td class="td-date">
                        <i class="ti ti-calendar" aria-hidden="true" style="font-size:15px; vertical-align:-2px; margin-right:4px; color:#aaa;"></i>
                        <?php echo htmlspecialchars($row['request_date']); ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <i class="ti ti-clipboard-off" aria-hidden="true"></i>
                            <p>You have not submitted any requests yet.</p>
                            <a href="request_material.php" class="btn-empty">
                                <i class="ti ti-plus" aria-hidden="true"></i>
                                Submit Your First Request
                            </a>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <p class="footer">&copy; <?php echo date('Y'); ?> Bohol I Electric Cooperative, Inc. &middot; Tubigon, Bohol</p>

</main>

</body>
</html>