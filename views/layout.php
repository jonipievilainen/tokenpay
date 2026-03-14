<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TokenPay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f1419;
            --surface: #1a2332;
            --surface2: #243044;
            --accent: #00c853;
            --accent-dim: #00a843;
            --danger: #ff5252;
            --danger-dim: #e04848;
            --text: #e8edf4;
            --text-muted: #8b9cb8;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            padding: 1rem;
        }
        .container { max-width: 420px; margin: 0 auto; }
        .card {
            background: var(--surface);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border: 1px solid var(--surface2);
        }
        h1 { font-size: 1.5rem; margin-bottom: 1rem; }
        h2 { font-size: 1.25rem; margin-bottom: 0.75rem; color: var(--text-muted); }
        input[type="number"], input[type="text"] {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            border: 1px solid var(--surface2);
            background: var(--bg);
            color: var(--text);
            font-size: 1rem;
            margin-bottom: 0.75rem;
        }
        input:focus { outline: none; border-color: var(--accent); }
        .btn {
            display: inline-block;
            padding: 0.75rem 1.25rem;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            text-align: center;
            transition: transform .1s, box-shadow .15s;
        }
        .btn:active { transform: scale(0.98); }
        .btn-primary {
            background: var(--accent);
            color: var(--bg);
            width: 100%;
        }
        .btn-primary:hover { background: var(--accent-dim); box-shadow: 0 4px 12px rgba(0,200,83,.3); }
        .btn-secondary {
            background: var(--surface2);
            color: var(--text);
        }
        .btn-secondary:hover { background: #2d3d52; }
        .btn-block { display: block; width: 100%; margin-bottom: 0.5rem; }
        .error { color: var(--danger); margin-bottom: 0.75rem; font-size: 0.9rem; }
        .success { color: var(--accent); margin-bottom: 0.75rem; font-size: 0.9rem; }
        .nav-back { margin-bottom: 1rem; }
        .nav-back a { color: var(--text-muted); text-decoration: none; font-size: 0.9rem; }
        .nav-back a:hover { color: var(--accent); }
        .balance { font-size: 1.75rem; font-weight: 700; color: var(--accent); margin-bottom: 1rem; }
        .tx-in { color: var(--accent); }
        .tx-out { color: var(--danger); }
        .tx-list { list-style: none; }
        .tx-list li {
            padding: 0.6rem 0;
            border-bottom: 1px solid var(--surface2);
            font-size: 0.95rem;
        }
        .tx-list li:last-child { border-bottom: none; }
        #qr-canvas { display: none; }
        .qr-placeholder {
            background: var(--bg);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            margin: 1rem 0;
        }
        .qr-placeholder img { max-width: 100%; border-radius: 8px; }
        #scanner-container { margin: 1rem 0; border-radius: 12px; overflow: hidden; }
        #reader { border: none !important; }
        #reader video { border-radius: 12px; }
    </style>
</head>
<body>
<div class="container">
    <?php if ($viewFile !== 'login' && $viewFile !== 'menu'): ?>
    <div class="nav-back"><a href="?page=menu">← Valikko</a></div>
    <?php endif; ?>
    <?php if ($message === 'siirto_ok'): ?>
    <p class="success">Tokenit lähetetty onnistuneesti.</p>
    <?php endif; ?>
    <?php if (!empty($transferError)): ?>
    <p class="error"><?= htmlspecialchars($transferError) ?></p>
    <?php endif; ?>
    <?php require __DIR__ . '/' . $viewFile . '.php'; ?>
</div>
</body>
</html>
