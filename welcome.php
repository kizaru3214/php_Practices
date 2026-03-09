<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome — Connect</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #0a0a0f;
            --surface: #111118;
            --border: rgba(255,255,255,0.07);
            --accent: #6c63ff;
            --accent2: #ff6584;
            --text: #f0f0f5;
            --muted: #6b6b80;
        }

        body {
            background: var(--bg);
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            overflow: hidden;
        }

        body::before, body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.12;
            animation: drift 14s ease-in-out infinite alternate;
            pointer-events: none;
        }
        body::before {
            width: 600px; height: 600px;
            background: var(--accent);
            top: -200px; left: -200px;
        }
        body::after {
            width: 450px; height: 450px;
            background: var(--accent2);
            bottom: -150px; right: -150px;
            animation-delay: -7s;
        }

        @keyframes drift {
            from { transform: translate(0,0) scale(1); }
            to   { transform: translate(50px, 40px) scale(1.1); }
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 3rem;
            width: 100%;
            max-width: 460px;
            text-align: center;
            position: relative;
            animation: popIn 0.6s cubic-bezier(0.16,1,0.3,1) both;
        }

        @keyframes popIn {
            from { opacity: 0; transform: scale(0.94) translateY(20px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }

        .card::before {
            content: '';
            position: absolute;
            inset: -1px;
            border-radius: 24px;
            background: linear-gradient(135deg, rgba(108,99,255,0.25), transparent 50%, rgba(255,101,132,0.15));
            z-index: -1;
        }

        .avatar {
            width: 72px; height: 72px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1.5rem;
            box-shadow: 0 8px 30px rgba(108,99,255,0.3);
            animation: bounceIn 0.7s cubic-bezier(0.16,1,0.3,1) 0.2s both;
        }

        @keyframes bounceIn {
            from { opacity: 0; transform: scale(0.5); }
            to   { opacity: 1; transform: scale(1); }
        }

        .greeting {
            font-family: 'Syne', sans-serif;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: var(--accent);
            margin-bottom: 0.5rem;
        }

        h2 {
            font-family: 'Syne', sans-serif;
            font-size: 2.2rem;
            font-weight: 800;
            letter-spacing: -1.5px;
            line-height: 1.1;
            margin-bottom: 0.75rem;
        }

        h2 span {
            background: linear-gradient(90deg, var(--accent), var(--accent2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .description {
            color: var(--muted);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 2.5rem;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1px;
            background: var(--border);
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .stat {
            background: var(--surface);
            padding: 1rem 0.5rem;
        }

        .stat-value {
            font-family: 'Syne', sans-serif;
            font-size: 1.4rem;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .stat-label {
            font-size: 0.75rem;
            color: var(--muted);
            margin-top: 2px;
        }

        .logout-btn {
            display: inline-block;
            width: 100%;
            padding: 0.9rem;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: 12px;
            color: var(--muted);
            text-decoration: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: border-color 0.2s, color 0.2s, background 0.2s;
        }

        .logout-btn:hover {
            border-color: rgba(248,113,113,0.4);
            color: #f87171;
            background: rgba(248,113,113,0.05);
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="avatar">👋</div>
        <p class="greeting">You're in</p>
        <h2>Hello, <span><?php echo htmlspecialchars($_SESSION["username"]); ?></span></h2>
        <p class="description">You've successfully signed in to your account. Everything is ready and waiting for you.</p>

        <div class="stats">
            <div class="stat">
                <div class="stat-value">✓</div>
                <div class="stat-label">Verified</div>
            </div>
            <div class="stat">
                <div class="stat-value">🔒</div>
                <div class="stat-label">Secure</div>
            </div>
            <div class="stat">
                <div class="stat-value">⚡</div>
                <div class="stat-label">Active</div>
            </div>
        </div>

        <a href="login.php" class="logout-btn">Sign out</a>
    </div>
</body>
</html>