<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' — CarSystem' : 'CarSystem'; ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --dark:    #0d1117;
            --darker:  #080c10;
            --surface: #161b22;
            --border:  #21262d;
            --accent:  #0984e3;
            --accent2: #e17209;
            --text:    #e6edf3;
            --muted:   #7d8590;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: var(--dark);
            color: var(--text);
            font-family: 'Manrope', sans-serif;
        }
        a { text-decoration: none; color: inherit; }

        /* NAV */
        .cs-nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(13,17,23,0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            padding: 0 2rem;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .cs-nav .logo {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 26px;
            letter-spacing: 2px;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .cs-nav .logo span {
            color: var(--accent);
        }
        .cs-nav .logo i {
            font-size: 22px;
            color: var(--accent);
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
            list-style: none;
        }
        .nav-links a {
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.5px;
            color: var(--muted);
            text-transform: uppercase;
            transition: color 0.2s;
        }
        .nav-links a:hover,
        .nav-links a.active {
            color: var(--text);
        }
        .nav-links a.active {
            border-bottom: 2px solid var(--accent);
            padding-bottom: 2px;
        }
        .nav-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--text);
            font-size: 22px;
            cursor: pointer;
        }
        @media (max-width: 768px) {
            .nav-links { display: none; flex-direction: column; position: absolute; top: 64px; left: 0; width: 100%; background: var(--darker); padding: 1rem 2rem; gap: 16px; border-bottom: 1px solid var(--border); }
            .nav-links.open { display: flex; }
            .nav-toggle { display: block; }
        }
    </style>
</head>
<body>

<nav class="cs-nav">
    <a href="index.php" class="logo">
        <i class="bi bi-gear-wide-connected"></i>Car<span>System</span>
    </a>
    <button class="nav-toggle" onclick="document.querySelector('.nav-links').classList.toggle('open')">
        <i class="bi bi-list"></i>
    </button>
    <ul class="nav-links">
        <li><a href="index.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'class="active"' : ''; ?>>Home</a></li>
        <li><a href="pecas.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'pecas.php') ? 'class="active"' : ''; ?>>Peças</a></li>
        <li><a href="servicos.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'servicos.php') ? 'class="active"' : ''; ?>>Serviços</a></li>
        <li><a href="sobre.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'sobre.php') ? 'class="active"' : ''; ?>>Sobre</a></li>
    </ul>
</nav>
