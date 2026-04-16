<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In — Gardentic Admin</title>
    <meta name="description" content="Sign in to the Gardentic Admin control center.">

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f0f4f0;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* ---- Left panel ---- */
        .left-panel {
            background: #00450d;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: space-between;
            padding: 48px;
            color: white;
            position: relative;
            overflow: hidden;
        }
        .left-panel::before {
            content: '';
            position: absolute;
            width: 480px;
            height: 480px;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
            bottom: -120px;
            left: -80px;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
            top: -60px;
            right: -60px;
        }
        .logo-mark {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 1;
        }
        .logo-icon {
            width: 44px;
            height: 44px;
            background: rgba(255,255,255,0.15);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }
        .logo-text h1 {
            font-family: 'Manrope', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: white;
        }
        .logo-text span {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: rgba(255,255,255,0.5);
        }
        .hero-text {
            position: relative;
            z-index: 1;
        }
        .hero-text h2 {
            font-family: 'Manrope', sans-serif;
            font-size: 36px;
            font-weight: 800;
            line-height: 1.15;
            color: white;
            margin-bottom: 16px;
        }
        .hero-text p {
            font-size: 15px;
            color: rgba(255,255,255,0.6);
            line-height: 1.7;
            max-width: 340px;
        }
        .badge-row {
            display: flex;
            gap: 10px;
            position: relative;
            z-index: 1;
        }
        .badge {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 100px;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 600;
            color: rgba(255,255,255,0.8);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* ---- Right panel ---- */
        .right-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px;
            background: #f8faf7;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
        }
        .login-card .card-title {
            font-family: 'Manrope', sans-serif;
            font-size: 26px;
            font-weight: 800;
            color: #0a3320;
            margin-bottom: 6px;
        }
        .login-card .card-sub {
            font-size: 14px;
            color: #7a8a80;
            margin-bottom: 32px;
        }

        /* Error alert */
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 14px;
            padding: 12px 16px;
            margin-bottom: 20px;
            color: #991b1b;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Form elements */
        .field { margin-bottom: 18px; }
        .field label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #2a3f32;
            margin-bottom: 8px;
        }
        .field .input-wrap {
            position: relative;
        }
        .field .input-wrap .icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            color: #94a3b8;
            pointer-events: none;
            font-family: 'Material Symbols Outlined';
            font-weight: normal;
            font-style: normal;
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .field input {
            width: 100%;
            height: 48px;
            border: 1.5px solid #dde5da;
            border-radius: 14px;
            padding: 0 16px 0 44px;
            font-size: 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 500;
            color: #1a3a2a;
            background: white;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .field input:focus {
            border-color: #00450d;
            box-shadow: 0 0 0 4px rgba(0,69,13,0.08);
        }

        /* Remember row */
        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
        }
        .remember-row input[type="checkbox"] {
            width: 16px;
            height: 16px;
            border: 1.5px solid #c8d4c5;
            border-radius: 5px;
            accent-color: #00450d;
            cursor: pointer;
        }
        .remember-row label {
            font-size: 13px;
            color: #5a6e60;
            font-weight: 500;
            cursor: pointer;
        }

        /* Submit button */
        .btn-submit {
            width: 100%;
            height: 50px;
            background: #00450d;
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 15px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-submit:hover { background: #003a0b; }
        .btn-submit:active { transform: scale(0.98); }

        /* Responsive */
        @media (max-width: 768px) {
            body { grid-template-columns: 1fr; }
            .left-panel { display: none; }
            .right-panel { background: white; }
        }
    </style>
</head>
<body>

    {{-- Left: Branding Panel --}}
    <div class="left-panel">
        <div class="logo-mark">
            <div class="logo-icon">🌿</div>
            <div class="logo-text">
                <h1>Gardentic Admin</h1>
                <span>The Digital Greenhouse</span>
            </div>
        </div>

        <div class="hero-text">
            <h2>Your greenhouse,<br>under control.</h2>
            <p>Manage products, orders, customers, and analytics — all from one clean, powerful dashboard.</p>
        </div>

        <div class="badge-row">
            <div class="badge"><span>📦</span> Orders</div>
            <div class="badge"><span>🌱</span> Products</div>
            <div class="badge"><span>📊</span> Analytics</div>
        </div>
    </div>

    {{-- Right: Login Form --}}
    <div class="right-panel">
        <div class="login-card">
            <h2 class="card-title">Welcome back</h2>
            <p class="card-sub">Sign in to the admin control center.</p>

            @if($errors->any())
                <div class="alert-error">
                    <span class="material-symbols-outlined" style="font-size:18px">error</span>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="field">
                    <label for="email">Email address</label>
                    <div class="input-wrap">
                        <span class="icon">mail</span>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="admin@gardentic.com">
                    </div>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <span class="icon">lock</span>
                        <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
                    </div>
                </div>

                <div class="remember-row">
                    <input type="checkbox" id="remember" name="remember" value="1">
                    <label for="remember">Keep me signed in</label>
                </div>

                <button type="submit" class="btn-submit">
                    <span class="material-symbols-outlined" style="font-size:18px;font-variation-settings:'FILL' 0">login</span>
                    Sign In to Dashboard
                </button>
            </form>
        </div>
    </div>

</body>
</html>
