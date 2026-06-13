<?php
session_start();
include "../config/database.php";

$result = mysqli_query(
    $conn,
    "SELECT * FROM materials"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOHECO I - Materials Inventory</title>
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
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s;
        }

        .btn-back:hover {
            background: rgba(255,255,255,0.22);
        }

        .btn-back i {
            font-size: 20px;
        }

        /* MAIN */
        .main {
            max-width: 1100px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.75rem;
        }

        .page-title {
            font-size: 26px;
            font-weight: 700;
            color: #1b5e20;
        }

        .page-sub {
            font-size: 15px;
            color: #555;
            margin-top: 4px;
        }

        .btn-add {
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
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s;
            white-space: nowrap;
        }

        .btn-add:hover {
            background: #1b5e20;
        }

        .btn-add i {
            font-size: 22px;
        }

        /* TABLE CARD */
        .table-card {
            background: #ffffff;
            border-radius: 14px;
            border: 2px solid #c8e6c9;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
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

        .td-id {
            color: #888;
            font-size: 14px;
            width: 80px;
        }

        .td-qty {
            font-weight: 700;
            color: #1b5e20;
            font-size: 17px;
        }

        /* ACTION BUTTONS */
        .action-wrap {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn-edit,
        .btn-delete {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            border: 2px solid transparent;
            transition: background 0.15s, border-color 0.15s;
            white-space: nowrap;
        }

        .btn-edit {
            background: #e8f5e9;
            color: #2e7d32;
            border-color: #c8e6c9;
        }

        .btn-edit:hover {
            background: #c8e6c9;
            border-color: #2e7d32;
        }

        .btn-delete {
            background: #ffebee;
            color: #c62828;
            border-color: #ffcdd2;
        }

        .btn-delete:hover {
            background: #ffcdd2;
            border-color: #c62828;
        }

        .btn-edit i,
        .btn-delete i {
            font-size: 18px;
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

        .empty-state p {
            font-size: 17px;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            margin-top: 3rem;
            font-size: 13px;
            color: #999;
        }

        /* RESPONSIVE */
        @media (max-width: 680px) {
            thead th:nth-child(1),
            tbody td:nth-child(1) {
                display: none;
            }
            .btn-edit span,
            .btn-delete span {
                display: none;
            }
            .btn-edit,
            .btn-delete {
                padding: 9px 12px;
            }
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

    <div class="page-header">
        <div>
            <h1 class="page-title">Materials Inventory</h1>
            <p class="page-sub">All materials currently in the warehouse.</p>
        </div>
        <a href="create.php" class="btn-add">
            <i class="ti ti-plus" aria-hidden="true"></i>
            Add Material
        </a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Material Name</th>
                    <th>Quantity</th>
                    <th>Unit</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td class="td-id"><?php echo htmlspecialchars($row['material_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['material_name']); ?></td>
                    <td class="td-qty"><?php echo htmlspecialchars($row['quantity']); ?></td>
                    <td><?php echo htmlspecialchars($row['unit']); ?></td>
                    <td>
                        <div class="action-wrap">
                            <a href="edit.php?id=<?php echo $row['material_id']; ?>" class="btn-edit">
                                <i class="ti ti-pencil" aria-hidden="true"></i>
                                <span>Edit</span>
                            </a>
                            <a href="delete.php?id=<?php echo $row['material_id']; ?>" class="btn-delete"
                               onclick="return confirm('Are you sure you want to delete this material?');">
                                <i class="ti ti-trash" aria-hidden="true"></i>
                                <span>Delete</span>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="ti ti-box-off" aria-hidden="true"></i>
                            <p>No materials found. Click <strong>Add Material</strong> to get started.</p>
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