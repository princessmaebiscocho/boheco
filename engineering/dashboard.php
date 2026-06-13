<?php
session_start();

if (
    !isset($_SESSION['user_id'])
    ||
    $_SESSION['role_id'] != 2
) {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOHECO I - Engineering Dashboard</title>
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

        .btn-logout {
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

        .btn-logout:hover {
            background: rgba(255,255,255,0.22);
        }

        .btn-logout i { font-size: 20px; }

        /* MAIN */
        .main {
            max-width: 960px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem;
        }

        /* WELCOME BANNER */
        .welcome-banner {
            background: #ffffff;
            border: 2px solid #c8e6c9;
            border-radius: 14px;
            padding: 1.5rem 2rem;
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 2rem;
        }

        .welcome-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #e8f5e9;
            border: 2px solid #a5d6a7;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .welcome-avatar i {
            font-size: 30px;
            color: #2e7d32;
        }

        .welcome-text .greeting {
            font-size: 14px;
            color: #888;
            margin-bottom: 2px;
        }

        .welcome-text .name {
            font-size: 22px;
            font-weight: 700;
            color: #1b5e20;
        }

        .welcome-text .role {
            font-size: 13px;
            color: #aaa;
            margin-top: 2px;
        }

        /* SECTION TITLE */
        .section-title {
            font-size: 26px;
            font-weight: 700;
            color: #1b5e20;
            margin-bottom: 4px;
        }

        .section-sub {
            font-size: 15px;
            color: #555;
            margin-bottom: 2rem;
        }

        /* CARDS */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
        }

        .card {
            background: #ffffff;
            border-radius: 14px;
            border: 2px solid #c8e6c9;
            padding: 2rem 1.75rem;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
            transition: border-color 0.15s, transform 0.15s, box-shadow 0.15s;
        }

        .card:hover {
            border-color: #2e7d32;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(46, 125, 50, 0.15);
        }

        .card:focus {
            outline: 3px solid #2e7d32;
            outline-offset: 3px;
        }

        .card-icon {
            width: 64px;
            height: 64px;
            border-radius: 14px;
            background: #e8f5e9;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-icon i {
            font-size: 32px;
            color: #2e7d32;
        }

        .card-label {
            font-size: 20px;
            font-weight: 700;
            color: #1a1a1a;
            line-height: 1.3;
        }

        .card-desc {
            font-size: 14px;
            color: #666;
            line-height: 1.5;
        }

        .card-arrow {
            margin-top: auto;
            font-size: 22px;
            color: #2e7d32;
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
    <a href="../auth/logout.php" class="btn-logout">
        <i class="ti ti-logout" aria-hidden="true"></i>
        Log Out
    </a>
</nav>

<!-- MAIN -->
<main class="main">

    <!-- WELCOME BANNER -->
    <div class="welcome-banner">
        <div class="welcome-avatar">
            <i class="ti ti-hard-hat" aria-hidden="true"></i>
        </div>
        <div class="welcome-text">
            <p class="greeting">Welcome back,</p>
            <p class="name"><?php echo htmlspecialchars($_SESSION['fullname']); ?></p>
            <p class="role">Engineering Department</p>
        </div>
    </div>

    <h1 class="section-title">Engineering Dashboard</h1>
    <p class="section-sub">Select an action below to get started.</p>

    <div class="cards">

        <a href="request_material.php" class="card">
            <div class="card-icon">
                <i class="ti ti-clipboard-plus" aria-hidden="true"></i>
            </div>
            <div>
                <div class="card-label">Request Materials</div>
                <div class="card-desc">Submit a new request for materials needed for your project.</div>
            </div>
            <i class="ti ti-arrow-right card-arrow" aria-hidden="true"></i>
        </a>

        <a href="my_requests.php" class="card">
            <div class="card-icon">
                <i class="ti ti-clipboard-list" aria-hidden="true"></i>
            </div>
            <div>
                <div class="card-label">My Requests</div>
                <div class="card-desc">Track the status of your previously submitted material requests.</div>
            </div>
            <i class="ti ti-arrow-right card-arrow" aria-hidden="true"></i>
        </a>

    </div>

    <p class="footer">&copy; <?php echo date('Y'); ?> Bohol I Electric Cooperative, Inc. &middot; Tubigon, Bohol</p>

</main>

</body>
</html>