<?php
session_start();
include "../config/database.php";

$sql = "
SELECT
    mr.request_id,
    mr.quantity,
    mr.status,
    mr.request_date,
    m.material_name,
    u.fullname
FROM material_requests mr
JOIN materials m
ON mr.material_id = m.material_id
JOIN users u
ON mr.requested_by = u.user_id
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

        .btn-back:hover {
            background: rgba(255,255,255,0.22);
        }

        .btn-back i { font-size: 20px; }

        /* MAIN */
        .main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem;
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
            margin-bottom: 2rem;
        }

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
            min-width: 700px;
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

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #f1f8f1;
        }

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

        /* STATUS BADGE */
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

        /* ACTION BUTTONS */
        .action-wrap {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: 2px solid transparent;
            transition: background 0.15s, border-color 0.15s;
            white-space: nowrap;
        }

        .btn-action i { font-size: 17px; }

        .btn-approve {
            background: #e8f5e9;
            color: #2e7d32;
            border-color: #a5d6a7;
        }

        .btn-approve:hover {
            background: #c8e6c9;
            border-color: #2e7d32;
        }

        .btn-reject {
            background: #ffebee;
            color: #c62828;
            border-color: #ffcdd2;
        }

        .btn-reject:hover {
            background: #ffcdd2;
            border-color: #c62828;
        }

        .btn-release {
            background: #e3f2fd;
            color: #1565c0;
            border-color: #90caf9;
        }

        .btn-release:hover {
            background: #bbdefb;
            border-color: #1565c0;
        }

        .no-action {
            font-size: 13px;
            color: #bbb;
            font-style: italic;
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

        .empty-state p { font-size: 17px; }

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
    <a href="../warehousing/dashboard.php" class="btn-back">
        <i class="ti ti-arrow-left" aria-hidden="true"></i>
        Back to Dashboard
    </a>
</nav>

<!-- MAIN -->
<main class="main">

    <h1 class="page-title">Material Requests</h1>
    <p class="page-sub">Review and act on incoming material requests from engineers.</p>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Engineer</th>
                    <th>Material</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($row['fullname']); ?></strong>
                    </td>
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

                    <td>
                        <div class="action-wrap">
                            <?php if ($row['status'] == 'Pending'): ?>
                                <a href="approve_request.php?id=<?php echo $row['request_id']; ?>" class="btn-action btn-approve"
                                   onclick="return confirm('Approve this request?');">
                                    <i class="ti ti-check" aria-hidden="true"></i>
                                    Approve
                                </a>
                                <a href="reject_request.php?id=<?php echo $row['request_id']; ?>" class="btn-action btn-reject"
                                   onclick="return confirm('Reject this request?');">
                                    <i class="ti ti-x" aria-hidden="true"></i>
                                    Reject
                                </a>
                            <?php elseif ($row['status'] == 'Approved'): ?>
                                <a href="release_stock.php?id=<?php echo $row['request_id']; ?>" class="btn-action btn-release"
                                   onclick="return confirm('Release materials for this request?');">
                                    <i class="ti ti-send" aria-hidden="true"></i>
                                    Release Materials
                                </a>
                            <?php else: ?>
                                <span class="no-action">No action needed</span>
                            <?php endif; ?>
                        </div>
                    </td>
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