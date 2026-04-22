<?php
require 'config.php';
$pageTitle = 'Home';
require 'navbar.php';

$banners  = $pdo->query('SELECT * FROM banners ORDER BY data_upload DESC')->fetchAll();
$servicos = $pdo->query('SELECT * FROM servicos LIMIT 3')->fetchAll();
$sobre    = $pdo->query('SELECT * FROM sobre LIMIT 1')->fetch();
?>

<style>
    /* HERO CAROUSEL */
    .hero {
        position: relative;
        width: 100%;
        height: 88vh;
        overflow: hidden;
    }
    .carousel-inner, .carousel-item { height: 100%; }
    .carousel-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: brightness(0.45);
    }
    .hero-overlay {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 2rem;
        z-index: 10;
    }
    .hero-label {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: var(--accent);
        margin-bottom: 16px;
        opacity: 0;
        animation: fadeUp 0.6s 0.2s forwards;
    }
    .hero-title {
        font-family: 'Bebas Neue', sans-serif;
        font-size: clamp(52px, 10vw, 110px);
        letter-spacing: 4px;
        line-height: 1;
        color: var(--text);
        opacity: 0;
        animation: fadeUp 0.7s 0.4s forwards;
    }
    .hero-title span { color: var(--accent); }
    .hero-sub {
        font-size: clamp(14px, 2vw, 18px);
        color: #a0aec0;
        margin-top: 16px;
        max-width: 480px;
        line-height: 1.6;
        opacity: 0;
        animation: fadeUp 0.7s 0.6s forwards;
    }
    .hero-cta {
        display: flex;
        gap: 14px;
        margin-top: 36px;
        opacity: 0;
        animation: fadeUp 0.7s 0.8s forwards;
        flex-wrap: wrap;
        justify-content: center;
    }
    .btn-primary-cs {
        background: var(--accent);
        color: white;
        border: none;
        padding: 14px 32px;
        border-radius: 8px;
        font-family: 'Manrope', sans-serif;
        font-weight: 700;
        font-size: 14px;
        letter-spacing: 0.5px;
        cursor: pointer;
        transition: background 0.2s, transform 0.15s;
        text-decoration: none;
    }
    .btn-primary-cs:hover { background: #0773c5; transform: translateY(-2px); color: white; }
    .btn-outline-cs {
        background: transparent;
        color: var(--text);
        border: 1px solid rgba(255,255,255,0.25);
        padding: 14px 32px;
        border-radius: 8px;
        font-family: 'Manrope', sans-serif;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        transition: border-color 0.2s, transform 0.15s;
        text-decoration: none;
    }
    .btn-outline-cs:hover { border-color: var(--text); transform: translateY(-2px); color: var(--text); }

    .carousel-indicators [data-bs-target] {
        width: 28px; height: 3px; border-radius: 2px;
        background: rgba(255,255,255,0.35);
        border: none;
    }
    .carousel-indicators .active { background: var(--accent); }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* HERO VAZIO */
    .hero-empty {
        height: 88vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 2rem;
        background: linear-gradient(160deg, #0d1117 0%, #0f1923 100%);
    }

    /* SEÇÃO */
    section { padding: 80px 2rem; max-width: 1100px; margin: auto; }
    .section-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--accent);
        margin-bottom: 10px;
    }
    .section-title {
        font-family: 'Bebas Neue', sans-serif;
        font-size: clamp(32px, 5vw, 52px);
        letter-spacing: 2px;
        color: var(--text);
        margin-bottom: 40px;
    }

    /* CARDS SERVIÇOS */
    .servicos-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }
    .servico-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 16px;
        overflow: hidden;
        transition: transform 0.25s, border-color 0.25s;
    }
    .servico-card:hover {
        transform: translateY(-6px);
        border-color: var(--accent);
    }
    .servico-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        filter: brightness(0.85);
        transition: filter 0.25s;
    }
    .servico-card:hover img { filter: brightness(1); }
    .servico-card .card-body {
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .servico-card .card-body h4 {
        font-size: 16px;
        font-weight: 700;
        color: var(--text);
    }
    .servico-card .card-body a {
        font-size: 12px;
        color: var(--accent);
        font-weight: 600;
        white-space: nowrap;
    }

    /* STRIP SOBRE */
    .sobre-strip {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 48px;
        display: flex;
        align-items: center;
        gap: 48px;
        max-width: 1100px;
        margin: 0 auto 80px;
    }
    .sobre-strip .icon-wrap {
        width: 72px;
        height: 72px;
        border-radius: 16px;
        background: rgba(9,132,227,0.12);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 32px;
        color: var(--accent);
    }
    .sobre-strip p {
        font-size: 15px;
        color: var(--muted);
        line-height: 1.7;
        margin: 6px 0 0;
    }
    @media (max-width: 600px) {
        .sobre-strip { flex-direction: column; padding: 28px; gap: 20px; }
    }
</style>

<!-- CAROUSEL -->
<?php if (count($banners) > 0): ?>
<div class="hero">
    <div id="heroBanners" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <?php foreach ($banners as $i => $b): ?>
            <button type="button" data-bs-target="#heroBanners" data-bs-slide-to="<?php echo $i; ?>"
                <?php echo $i === 0 ? 'class="active"' : ''; ?>></button>
            <?php endforeach; ?>
        </div>
        <div class="carousel-inner">
            <?php foreach ($banners as $i => $b): ?>
            <div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?>" data-bs-interval="5000">
                <img src="admin/img/<?php echo htmlspecialchars($b['imagem']); ?>" alt="<?php echo htmlspecialchars($b['titulo'] ?? 'Banner'); ?>">
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="hero-overlay">
        <p class="hero-label">Bem-vindo à</p>
        <h1 class="hero-title">Car<span>System</span></h1>
        <p class="hero-sub"><?php echo htmlspecialchars(mb_strimwidth($sobre['descricao'] ?? 'Sua oficina de confiança.', 0, 100, '...')); ?></p>
        <div class="hero-cta">
            <a href="servicos.php" class="btn-primary-cs">Ver Serviços</a>
            <a href="sobre.php" class="btn-outline-cs">Quem somos</a>
        </div>
    </div>
</div>
<?php else: ?>
<div class="hero-empty">
    <p class="hero-label">Bem-vindo à</p>
    <h1 class="hero-title" style="font-family:'Bebas Neue',sans-serif;font-size:clamp(52px,10vw,110px);letter-spacing:4px;line-height:1;color:var(--text);">Car<span style="color:var(--accent);">System</span></h1>
    <p class="hero-sub" style="font-size:18px;color:#a0aec0;margin-top:16px;max-width:480px;line-height:1.6;">
        <?php echo htmlspecialchars($sobre['descricao'] ?? 'Sua oficina de confiança.'); ?>
    </p>
    <div style="display:flex;gap:14px;margin-top:36px;">
        <a href="servicos.php" class="btn-primary-cs">Ver Serviços</a>
        <a href="sobre.php" class="btn-outline-cs">Quem somos</a>
    </div>
</div>
<?php endif; ?>

<!-- SERVIÇOS EM DESTAQUE -->
<?php if (count($servicos) > 0): ?>
<section>
    <p class="section-label">O que fazemos</p>
    <h2 class="section-title">Serviços em Destaque</h2>
    <div class="servicos-grid">
        <?php foreach ($servicos as $s): ?>
        <div class="servico-card">
            <img src="admin/img/<?php echo htmlspecialchars($s['fotoservico']); ?>" alt="<?php echo htmlspecialchars($s['nomeservico']); ?>">
            <div class="card-body">
                <h4><?php echo htmlspecialchars($s['nomeservico']); ?></h4>
                <a href="servicos.php">Ver todos →</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- STRIP SOBRE -->
<?php if (!empty($sobre['telefone']) || !empty($sobre['endereco'])): ?>
<div style="padding: 0 2rem;">
<div class="sobre-strip">
    <div class="icon-wrap"><i class="bi bi-telephone-fill"></i></div>
    <div>
        <h3 style="font-family:'Bebas Neue',sans-serif;font-size:26px;letter-spacing:1px;"><?php echo htmlspecialchars($sobre['nome'] ?? 'CarSystem'); ?></h3>
        <?php if (!empty($sobre['telefone'])): ?>
        <p><i class="bi bi-whatsapp" style="color:#25d366;margin-right:6px;"></i><?php echo htmlspecialchars($sobre['telefone']); ?></p>
        <?php endif; ?>
        <?php if (!empty($sobre['endereco'])): ?>
        <p><i class="bi bi-geo-alt" style="margin-right:6px;"></i><?php echo htmlspecialchars($sobre['endereco']); ?></p>
        <?php endif; ?>
    </div>
    <?php if (!empty($sobre['telefone'])): ?>
    <a href="https://wa.me/55<?php echo preg_replace('/\D/', '', $sobre['telefone']); ?>" class="btn-primary-cs" style="margin-left:auto;white-space:nowrap;" target="_blank">
        <i class="bi bi-whatsapp me-2"></i>Falar conosco
    </a>
    <?php endif; ?>
</div>
</div>
<?php endif; ?>

<?php require 'footer.php'; ?>
