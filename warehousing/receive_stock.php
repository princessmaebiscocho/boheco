<?php
session_start();
include "../config/database.php";

if ($_SESSION['role_id'] != 1)
{
    header("Location: ../auth/login.php");
    exit;
}

$materials = mysqli_query(
    $conn,
    "SELECT * FROM materials"
);

$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $material_id = $_POST['material_id'];
    $quantity = $_POST['quantity'];
    $remarks = $_POST['remarks'];
    $user_id = $_SESSION['user_id'];

    mysqli_query(
        $conn,
        "UPDATE materials
         SET quantity = quantity + $quantity
         WHERE material_id = $material_id"
    );

    mysqli_query(
        $conn,
        "INSERT INTO stock_transactions
        (
            material_id,
            user_id,
            transaction_type,
            quantity,
            remarks
        )
        VALUES
        (
            '$material_id',
            '$user_id',
            'Received',
            '$quantity',
            '$remarks'
        )"
    );

    $success = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOHECO I - Receive Stocks</title>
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

        .btn-back i {
            font-size: 20px;
        }

        /* MAIN */
        .main {
            max-width: 680px;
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

        /* SUCCESS BANNER */
        .alert-success {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #e8f5e9;
            border: 2px solid #a5d6a7;
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 1.75rem;
            font-size: 16px;
            font-weight: 600;
            color: #1b5e20;
        }

        .alert-success i {
            font-size: 26px;
            color: #2e7d32;
            flex-shrink: 0;
        }

        /* FORM CARD */
        .form-card {
            background: #ffffff;
            border-radius: 14px;
            border: 2px solid #c8e6c9;
            padding: 2rem 2rem;
        }

        .field-group {
            margin-bottom: 1.5rem;
        }

        .field-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
            font-weight: 700;
            color: #2e7d32;
            margin-bottom: 8px;
        }

        .field-label i {
            font-size: 20px;
        }

        select,
        input[type="number"],
        textarea {
            width: 100%;
            padding: 13px 16px;
            border: 2px solid #c8e6c9;
            border-radius: 10px;
            font-size: 17px;
            color: #1a1a1a;
            background: #f9fdf9;
            outline: none;
            font-family: Arial, sans-serif;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        select:focus,
        input[type="number"]:focus,
        textarea:focus {
            border-color: #2e7d32;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.12);
        }

        textarea {
            resize: vertical;
            min-height: 110px;
            line-height: 1.6;
        }

        .hint {
            font-size: 13px;
            color: #888;
            margin-top: 5px;
        }

        .divider {
            border: none;
            border-top: 1.5px solid #e8f5e9;
            margin: 1.75rem 0;
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: #2e7d32;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: background 0.15s;
        }

        .btn-submit:hover {
            background: #1b5e20;
        }

        .btn-submit:active {
            transform: scale(0.98);
        }

        .btn-submit i {
            font-size: 24px;
        }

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

    <h1 class="page-title">Receive Stocks</h1>
    <p class="page-sub">Fill in the details below to record incoming stock.</p>

    <?php if ($success): ?>
    <div class="alert-success">
        <i class="ti ti-circle-check" aria-hidden="true"></i>
        Stocks successfully received and recorded.
    </div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST">

            <div class="field-group">
                <label class="field-label" for="material_id">
                    <i class="ti ti-box" aria-hidden="true"></i>
                    Material
                </label>
                <select name="material_id" id="material_id" required>
                    <option value="" disabled selected>-- Select a material --</option>
                    <?php while ($row = mysqli_fetch_assoc($materials)): ?>
                    <option value="<?php echo $row['material_id']; ?>">
                        <?php echo htmlspecialchars($row['material_name']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="field-group">
                <label class="field-label" for="quantity">
                    <i class="ti ti-packages" aria-hidden="true"></i>
                    Quantity
                </label>
                <input
                    type="number"
                    name="quantity"
                    id="quantity"
                    min="1"
                    placeholder="Enter quantity received"
                    required
                >
                <p class="hint">Enter the number of units being received.</p>
            </div>

            <div class="field-group">
                <label class="field-label" for="remarks">
                    <i class="ti ti-notes" aria-hidden="true"></i>
                    Remarks
                </label>
                <textarea
                    name="remarks"
                    id="remarks"
                    placeholder="Optional notes about this delivery..."
                ></textarea>
            </div>

            <hr class="divider">

            <button type="submit" class="btn-submit">
                <i class="ti ti-truck-delivery" aria-hidden="true"></i>
                Receive Stocks
            </button>

        </form>
    </div>

    <p class="footer">&copy; <?php echo date('Y'); ?> Bohol I Electric Cooperative, Inc. &middot; Tubigon, Bohol</p>

</main>

</body>
</html>