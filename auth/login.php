<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOHECO I - Warehouse Management System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: url('https://theboholtribune.com/wp-content/uploads/2025/08/BOHECCO.png') center/cover no-repeat; position: relative;
            font-family: Arial, sans-serif;
        }

        .login-card {
            background: #ffffff;
            border-radius: 12px;
            width: 100%;
            max-width: 780px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.35); position: relative; z-index: 1;
            display: flex;
            overflow: hidden;
        }

        /* LEFT - Form */
        .form-side {
            padding: 2.5rem 2rem;
            flex: 1;
        }

        .form-title {
            font-size: 20px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0 0 4px;
        }

        .form-sub {
            font-size: 12px;
            color: #777;
            margin: 0 0 1.75rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .field-label {
            font-size: 13px;
            font-weight: 500;
            color: #444;
            margin-bottom: 5px;
            display: block;
        }

        .field-group {
            margin-bottom: 1rem;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap .ti {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            color: #aaa;
            pointer-events: none;
        }

        .input-wrap input {
            width: 100%;
            padding: 10px 12px 10px 36px;
            border: 1px solid #c8e6c9;
            border-radius: 8px;
            font-size: 14px;
            color: #1a1a1a;
            outline: none;
            background: #f9fdf9;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .input-wrap input:focus {
            border-color: #2e7d32;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.12);
        }

        .input-wrap input::placeholder {
            color: #bbb;
        }

        .toggle-pw {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #aaa;
            font-size: 16px;
            padding: 0;
            display: flex;
            align-items: center;
        }

        .toggle-pw:hover {
            color: #2e7d32;
        }

        .btn-login {
            width: 100%;
            padding: 11px;
            background: #2e7d32;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 0.5rem;
            letter-spacing: 0.3px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background 0.15s;
        }

        .btn-login:hover {
            background: #1b5e20;
        }

        .btn-login:active {
            transform: scale(0.98);
        }

        .divider {
            border: none;
            border-top: 1px solid #e8f5e9;
            margin: 1.5rem 0 1rem;
        }

        .footer-txt {
            text-align: center;
            font-size: 11px;
            color: #aaa;
        }

        /* RIGHT - Logo */
        .logo-side {
            width: 280px;
            background: linear-gradient(160deg, #1a5c2a 0%, #0f3d1c 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1.5rem;
            gap: 1rem;
        }

        .logo-side img {
            width: 190px;
            height: 190px;
            object-fit: contain;
            border-radius: 80%;
            border: 4px solid rgba(255, 255, 255, 0.25);
        }

        .logo-coop-name {
            text-align: center;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.4px;
            line-height: 1.5;
        }

        .logo-coop-sub {
            text-align: center;
            color: rgba(255, 255, 255, 0.65);
            font-size: 11px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .login-card {
                flex-direction: column-reverse;
                max-width: 380px;
            }
            .logo-side {
                width: 100%;
                padding: 2rem 1.5rem;
            }
            .logo-side img {
                width: 100px;
                height: 100px;
            }
        }
    </style>
</head>
<body>
<div style="position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:0;"></div>

<div class="login-card">

    <!-- LEFT: Form -->
    <div class="form-side">
        <p class="form-title">Welcome Back</p>
        <p class="form-sub">Warehouse Management System</p>

        <form action="login_process.php" method="POST">

            <div class="field-group">
                <label class="field-label" for="username">Username</label>
                <div class="input-wrap">
                    <i class="ti ti-user"></i>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter your username"
                        autocomplete="username"
                        required
                    >
                </div>
            </div>

            <div class="field-group">
                <label class="field-label" for="password">Password</label>
                <div class="input-wrap">
                    <i class="ti ti-lock"></i>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        style="padding-right: 38px;"
                        required
                    >
                    <button type="button" class="toggle-pw" id="toggle-pw-btn" aria-label="Toggle password visibility" onclick="togglePassword()" style="display:none;">
                        <i class="ti ti-eye" id="eye-icon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="ti ti-login"></i>
                Log In
            </button>

        </form>

        <hr class="divider">
        <p class="footer-txt">&copy; <?php echo date('Y'); ?> Bohol I Electric Cooperative, Inc.</p>
    </div>

    <!-- RIGHT: Logo -->
    <div class="logo-side">
        <img src="https://boheco1.com/wp-content/uploads/2024/04/boheco-1-1024x1012-1.png" alt="BOHECO I Official Seal">
        <p class="logo-coop-name">Bohol I Electric<br>Cooperative, Inc.</p>
        <p class="logo-coop-sub">Tubigon, Bohol · Est. 1971</p>
    </div>

</div>

<script>
    const pwInput = document.getElementById('password');
    const toggleBtn = document.getElementById('toggle-pw-btn');

    pwInput.addEventListener('input', function() {
        toggleBtn.style.display = this.value.length > 0 ? 'flex' : 'none';
    });

    function togglePassword() {
        const pw = document.getElementById('password');
        const icon = document.getElementById('eye-icon');
        if (pw.type === 'password') {
            pw.type = 'text';
            icon.className = 'ti ti-eye-off';
        } else {
            pw.type = 'password';
            icon.className = 'ti ti-eye';
        }
    }
</script>

</body>
</html>