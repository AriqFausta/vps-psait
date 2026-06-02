<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Login — MyCompany</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet" />
    <style>
        :root {
            --black: #0a0a0a;
            --dark: #141414;
            --gray-dark: #2a2a2a;
            --gray-mid: #555;
            --gray-light: #999;
            --gray-border: #e0e0e0;
            --gray-bg: #f5f5f5;
            --white: #ffffff;
            --accent: #c8c8c8;
            --danger: #d32f2f;
            --success: #4caf7d;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: "DM Sans", sans-serif;
            background: #1B222B;
            color: var(--white);
            min-height: 100vh;
            display: flex;
            overflow: hidden;
        }

        .left-panel {
            flex: 1;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3rem;
            overflow: hidden;
        }

        .left-panel::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.025) 1px, transparent 1px);
            background-size: 80px 80px;
        }

        .bg-text {
            position: absolute;
            bottom: -2rem;
            left: -1rem;
            font-family: "Playfair Display", serif;
            font-size: clamp(6rem, 15vw, 16rem);
            font-weight: 900;
            color: rgba(255,255,255,0.03);
            line-height: 1;
            pointer-events: none;
            letter-spacing: -0.05em;
            white-space: nowrap;
        }

        .left-logo {
            position: relative;
            z-index: 2;
            font-family: "Playfair Display", serif;
            font-size: 1.8rem;
            font-weight: 900;
            color: var(--white);
            letter-spacing: -0.02em;
            animation: fadeUp 0.8s ease both;
        }

        .left-content {
            position: relative;
            z-index: 2;
            animation: fadeUp 0.8s 0.2s ease both;
        }

        .left-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
            color: var(--accent);
            padding: 0.4rem 1rem;
            border-radius: 100px;
            font-size: 0.75rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
        }

        .left-title {
            font-family: "Playfair Display", serif;
            font-size: clamp(2rem, 3.5vw, 3rem);
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: -0.03em;
            margin-bottom: 1rem;
        }

        .left-desc {
            color: rgba(255,255,255,0.4);
            font-size: 0.95rem;
            line-height: 1.7;
            font-weight: 300;
            max-width: 380px;
        }

        .left-footer {
            position: relative;
            z-index: 2;
            font-size: 0.75rem;
            color: rgba(255,255,255,0.2);
            letter-spacing: 0.06em;
            animation: fadeUp 0.8s 0.4s ease both;
        }

        .right-panel {
            width: 480px;
            flex-shrink: 0;
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            position: relative;
        }

        .login-box {
            width: 100%;
            max-width: 360px;
            animation: fadeUp 0.8s 0.1s ease both;
        }

        .login-header {
            margin-bottom: 2.5rem;
        }

        .login-eyebrow {
            font-size: 0.72rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gray-light);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .login-eyebrow::before {
            content: "";
            display: block;
            width: 24px;
            height: 1px;
            background: var(--gray-light);
        }

        .login-title {
            font-family: "Playfair Display", serif;
            font-size: 2rem;
            font-weight: 900;
            color: var(--black);
            letter-spacing: -0.03em;
            line-height: 1.1;
        }

        .login-subtitle {
            margin-top: 0.5rem;
            font-size: 0.88rem;
            color: var(--gray-mid);
            font-weight: 300;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            margin-bottom: 1.2rem;
        }

        .form-group label {
            font-size: 0.72rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--gray-mid);
            font-weight: 500;
        }

        .input-wrap {
            position: relative;
        }

        .form-group input {
            width: 100%;
            padding: 0.9rem 1.1rem;
            border: 1px solid var(--gray-border);
            border-radius: 4px;
            font-family: "DM Sans", sans-serif;
            font-size: 0.95rem;
            color: var(--black);
            background: var(--gray-bg);
            transition: all 0.25s ease;
            outline: none;
        }

        .form-group input:focus {
            border-color: var(--black);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(0,0,0,0.06);
        }

        .form-group input.error {
            border-color: var(--danger);
            background: #fff5f5;
        }

        .form-group input.error:focus {
            box-shadow: 0 0 0 3px rgba(211,47,47,0.08);
        }

        .toggle-pass {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            color: var(--gray-light);
            padding: 0;
            transition: color 0.2s;
        }

        .toggle-pass:hover { color: var(--black); }

        .field-error {
            font-size: 0.72rem;
            color: var(--danger);
            margin-top: 0.2rem;
            display: none;
        }

        .field-error.show { display: block; }

        .login-alert {
            padding: 0.85rem 1rem;
            border-radius: 4px;
            font-size: 0.85rem;
            margin-bottom: 1.2rem;
            display: none;
            align-items: center;
            gap: 0.6rem;
        }

        .login-alert.show { display: flex; }

        .login-alert.error {
            background: #fff0f0;
            border: 1px solid rgba(211,47,47,0.2);
            color: var(--danger);
        }

        .login-alert.success {
            background: #f0fff7;
            border: 1px solid rgba(76,175,125,0.2);
            color: var(--success);
        }

        .login-btn {
            width: 100%;
            padding: 1rem;
            background: #1B222B;
            color: var(--white);
            border: none;
            border-radius: 4px;
            font-family: "DM Sans", sans-serif;
            font-size: 0.9rem;
            font-weight: 500;
            letter-spacing: 0.06em;
            cursor: pointer;
            transition: all 0.25s ease;
            margin-top: 0.5rem;
        }

        .login-btn:hover:not(:disabled) {
            background: var(--gray-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .login-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .login-footer {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--gray-border);
            font-size: 0.78rem;
            color: var(--gray-light);
            text-align: center;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 900px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; }
        }

        @media (max-width: 480px) {
            .right-panel { padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="left-panel">
        <div class="left-logo">
            <img src="{{ asset('assets/navbar-logo.png') }}" alt="MyCompany Logo" class="navbar-logo button-small" />
        </div>
        <div class="left-content">
            <div class="left-tag">Admin Panel</div>
            <h1 class="left-title">Manage Your<br /><em style="font-style: italic; color: var(--accent);">Digital</em> Presence</h1>
            <p class="left-desc">Control your website content, portfolio, services, and messages — all from one place.</p>
        </div>
        <div class="left-footer">&copy; 2026 Madana Innotech. All rights reserved.</div>
        <div class="bg-text">ADMIN</div>
    </div>

    <div class="right-panel">
        <div class="login-box">
            <div class="login-header">
                <div class="login-eyebrow">Secure Access</div>
                <h2 class="login-title">Welcome<br />Back.</h2>
                <p class="login-subtitle">Sign in to your admin dashboard.</p>
            </div>

            @if($errors->has('login'))
                <div class="login-alert error show">
                    <span>✕</span>
                    <span>{{ $errors->first('login') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.authenticate') }}">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" value="{{ old('email') }}" required />
                    @error('email')
                        <div class="field-error show">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <input type="password" id="password" name="password" placeholder="Enter your password" required />
                        <button type="button" class="toggle-pass" id="togglePass" tabindex="-1">👁</button>
                    </div>
                    @error('password')
                        <div class="field-error show">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="login-btn">Sign In →</button>
            </form>

            <div class="login-footer">
                MyCompany Admin &nbsp;·&nbsp; v1.0
            </div>
        </div>
    </div>

    <script>
        document.getElementById('togglePass').addEventListener('click', function() {
            const input = document.getElementById('password');
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            this.textContent = isPassword ? '🙈' : '👁';
        });
    </script>
</body>
</html>
