<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../auth/login.php");
    exit;
}

$sql = "
SELECT
    mr.request_id,
    m.material_name,
    u.fullname,
    mr.quantity,
    mr.status,
    mr.request_date
FROM material_requests mr
JOIN materials m ON mr.material_id = m.material_id
JOIN users u ON mr.requested_by = u.user_id
ORDER BY mr.request_date DESC
";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOHECO I - Material Requests</title>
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

        .topbar-brand-text .coop-name { font-size: 15px; font-weight: 700; color: #fff; }
        .topbar-brand-text .coop-sub  { font-size: 12px; color: rgba(255,255,255,0.65); }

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
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s;
        }
        .btn-back:hover { background: rgba(255,255,255,0.22); }
        .btn-back i { font-size: 20px; }

        .main { max-width: 1100px; margin: 0 auto; padding: 2.5rem 1.5rem; }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.75rem;
        }

        .page-title { font-size: 26px; font-weight: 700; color: #1b5e20; }
        .page-sub   { font-size: 15px; color: #555; margin-top: 4px; }

        .table-card {
            background: #fff;
            border-radius: 14px;
            border: 2px solid #c8e6c9;
            overflow: hidden;
        }

        table { width: 100%; border-collapse: collapse; }

        thead { background: #2e7d32; }
        thead th {
            padding: 16px 20px;
            text-align: left;
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            letter-spacing: 0.3px;
        }

        tbody tr { border-bottom: 1.5px solid #e8f5e9; transition: background 0.1s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #f1f8f1; }
        tbody td { padding: 16px 20px; font-size: 16px; color: #1a1a1a; vertical-align: middle; }

        .td-id   { color: #888; font-size: 14px; width: 80px; }
        .td-date { color: #666; font-size: 14px; white-space: nowrap; }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .badge-pending  { background: #fff8e1; color: #f57f17; }
        .badge-approved { background: #e8f5e9; color: #1b5e20; }
        .badge-rejected { background: #ffebee; color: #c62828; }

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
        .empty-state p { font-size: 17px; }

        .footer { text-align: center; margin-top: 3rem; font-size: 13px; color: #999; }

        @media (max-width: 680px) {
            thead th:nth-child(1),
            tbody td:nth-child(1) { display: none; }
        }
    </style>
</head>
<body>

<nav class="topbar">
    <div class="topbar-brand">
        <img src="https://boheco1.com/wp-content/uploads/2024/04/boheco-1-1024x1012-1.png" alt="BOHECO I Logo">
        <div class="topbar-brand-text">
            <div class="coop-name">BOHECO I</div>
            <div class="coop-sub">Bohol I Electric Cooperative, Inc.</div>
        </div>
    </div>
    <a href="dashboard.php" class="btn-back">
        <i class="ti ti-arrow-left" aria-hidden="true"></i>
        Back to Dashboard
    </a>
</nav>

<main class="main">

    <div class="page-header">
        <div>
            <h1 class="page-title">Material Requests</h1>
            <p class="page-sub">Review and verify submitted material requests.</p>
        </div>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th><i class="ti ti-user" style="font-size:15px;vertical-align:-2px;margin-right:5px" aria-hidden="true"></i>Engineer</th>
                    <th><i class="ti ti-box" style="font-size:15px;vertical-align:-2px;margin-right:5px" aria-hidden="true"></i>Material</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    <th><i class="ti ti-calendar" style="font-size:15px;vertical-align:-2px;margin-right:5px" aria-hidden="true"></i>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td class="td-id"><?php echo $row['request_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                    <td><?php echo htmlspecialchars($row['material_name']); ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td>
                        <?php
                            $status = strtolower($row['status']);
                            if ($status === 'approved')     $badgeClass = 'badge-approved';
                            elseif ($status === 'rejected') $badgeClass = 'badge-rejected';
                            else                            $badgeClass = 'badge-pending';
                        ?>
                        <span class="badge <?php echo $badgeClass; ?>">
                            <?php echo htmlspecialchars(ucfirst($row['status'])); ?>
                        </span>
                    </td>
                    <td class="td-date"><?php echo $row['request_date']; ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="ti ti-clipboard-off" aria-hidden="true"></i>
                            <p>No material requests found.</p>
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