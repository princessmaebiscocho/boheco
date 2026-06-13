<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../auth/login.php");
    exit;
}

$where = "";

if (isset($_GET['from']) && isset($_GET['to']) &&
    $_GET['from'] != '' && $_GET['to'] != '') {
    $from = mysqli_real_escape_string($conn, $_GET['from']);
    $to   = mysqli_real_escape_string($conn, $_GET['to']);
    $where = "WHERE DATE(st.transaction_date) BETWEEN '$from' AND '$to'";
}

$sql = "
SELECT
    st.transaction_id,
    m.material_name,
    u.fullname,
    st.transaction_type,
    st.quantity,
    st.transaction_date
FROM stock_transactions st
JOIN materials m ON st.material_id = m.material_id
JOIN users u ON st.user_id = u.user_id
$where
ORDER BY st.transaction_date DESC
";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOHECO I - Transaction Reports</title>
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

        .btn-print {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #2e7d32;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 11px 22px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s;
            white-space: nowrap;
        }
        .btn-print:hover { background: #1b5e20; }
        .btn-print i { font-size: 18px; }

        /* FILTER BAR */
        .filter-bar {
            background: #fff;
            border: 2px solid #c8e6c9;
            border-radius: 14px;
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: flex-end;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .filter-group label {
            font-size: 13px;
            font-weight: 700;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .filter-group input[type="date"] {
            border: 2px solid #c8e6c9;
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 15px;
            color: #1a1a1a;
            background: #f9fdf9;
            outline: none;
            transition: border-color 0.15s;
        }

        .filter-group input[type="date"]:focus {
            border-color: #2e7d32;
        }

        .btn-search {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #2e7d32;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 11px 22px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s;
            white-space: nowrap;
        }
        .btn-search:hover { background: #1b5e20; }
        .btn-search i { font-size: 18px; }

        .btn-clear {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #fff;
            color: #888;
            border: 2px solid #c8e6c9;
            border-radius: 8px;
            padding: 11px 18px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
            white-space: nowrap;
        }
        .btn-clear:hover { background: #f1f8f1; color: #1b5e20; }
        .btn-clear i { font-size: 18px; }

        /* TABLE */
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
        .badge-in  { background: #e8f5e9; color: #1b5e20; }
        .badge-out { background: #fff3e0; color: #e65100; }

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
            .filter-bar { flex-direction: column; align-items: stretch; }
        }

        /* ========== PRINT STYLES ========== */
        @media print {

            /* Hide everything except the report */
            .topbar,
            .filter-bar,
            .btn-print,
            .footer { display: none !important; }

            body {
                background: #fff;
                font-size: 13px;
            }

            .main { padding: 0; max-width: 100%; }

            /* Print header */
            .print-header {
                display: flex !important;
                align-items: center;
                gap: 14px;
                margin-bottom: 1.25rem;
                padding-bottom: 1rem;
                border-bottom: 2px solid #1b5e20;
            }

            .print-header img {
                width: 52px;
                height: 52px;
            }

            .print-header-text .org { font-size: 16px; font-weight: 700; color: #1b5e20; }
            .print-header-text .sub { font-size: 12px; color: #555; }

            .page-header { margin-bottom: 0.75rem; }
            .page-title  { font-size: 18px; color: #1b5e20; }
            .page-sub    { font-size: 12px; }

            /* Date range line under title when filtered */
            .print-range {
                display: block !important;
                font-size: 12px;
                color: #555;
                margin-top: 2px;
            }

            /* Table resets for print */
            .table-card {
                border: 1px solid #ccc;
                border-radius: 0;
            }

            thead { background: #1b5e20 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            thead th { padding: 10px 14px; font-size: 12px; color: #fff !important; }

            tbody td { padding: 9px 14px; font-size: 12px; }
            tbody tr:hover { background: none; }

            .badge { border: 1px solid currentColor; }

            /* Force page to not break inside rows */
            tr { page-break-inside: avoid; }
        }

        /* Hide print-only elements on screen */
        .print-header { display: none; }
        .print-range  { display: none; }
    </style>
</head>
<body>

<nav class="topbar">
    <div class="topbar-brand">
        <img src="https://theboholtribune.com/wp-content/uploads/2022/10/boheco1.png" alt="BOHECO I Logo">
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

    <!-- Shown only when printing -->
    <div class="print-header">
        <img src="https://boheco1.com/wp-content/uploads/2024/04/boheco-1-1024x1012-1.png" alt="BOHECO I Logo">
        <div class="print-header-text">
            <div class="org">Bohol I Electric Cooperative, Inc.</div>
            <div class="sub">Tubigon, Bohol &middot; Warehousing Division</div>
        </div>
    </div>

    <div class="page-header">
        <div>
            <h1 class="page-title">Transaction Reports</h1>
            <p class="page-sub">Filter and review stock transaction history.</p>
            <?php if (isset($_GET['from']) && $_GET['from'] != ''): ?>
                <span class="print-range">
                    Date range: <?php echo htmlspecialchars($_GET['from']); ?> &ndash; <?php echo htmlspecialchars($_GET['to']); ?>
                    &nbsp;&middot;&nbsp; Printed: <?php echo date('F j, Y'); ?>
                </span>
            <?php else: ?>
                <span class="print-range">
                    All transactions &nbsp;&middot;&nbsp; Printed: <?php echo date('F j, Y'); ?>
                </span>
            <?php endif; ?>
        </div>
        <button class="btn-print" onclick="window.print()">
            <i class="ti ti-printer" aria-hidden="true"></i>
            Print Report
        </button>
    </div>

    <!-- FILTER BAR -->
    <form method="GET" class="filter-bar">
        <div class="filter-group">
            <label for="from">From</label>
            <input
                type="date"
                id="from"
                name="from"
                value="<?php echo isset($_GET['from']) ? htmlspecialchars($_GET['from']) : ''; ?>"
            >
        </div>
        <div class="filter-group">
            <label for="to">To</label>
            <input
                type="date"
                id="to"
                name="to"
                value="<?php echo isset($_GET['to']) ? htmlspecialchars($_GET['to']) : ''; ?>"
            >
        </div>
        <button type="submit" class="btn-search">
            <i class="ti ti-search" aria-hidden="true"></i>
            Search
        </button>
        <?php if (isset($_GET['from']) && $_GET['from'] != ''): ?>
        <a href="reports.php" class="btn-clear">
            <i class="ti ti-x" aria-hidden="true"></i>
            Clear
        </a>
        <?php endif; ?>
    </form>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Material</th>
                    <th>User</th>
                    <th>Type</th>
                    <th>Quantity</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td class="td-id"><?php echo $row['transaction_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['material_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                    <td>
                        <?php
                            $type = strtolower($row['transaction_type']);
                            $badgeClass = $type === 'in' ? 'badge-in' : 'badge-out';
                        ?>
                        <span class="badge <?php echo $badgeClass; ?>">
                            <?php echo htmlspecialchars(strtoupper($row['transaction_type'])); ?>
                        </span>
                    </td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td class="td-date"><?php echo $row['transaction_date']; ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="ti ti-report-off" aria-hidden="true"></i>
                            <p>No transactions found<?php echo $where ? ' for the selected date range.' : '.'; ?></p>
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