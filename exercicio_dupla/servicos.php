<?php
require 'config.php';
$pageTitle = 'Serviços';
require 'navbar.php';

$servicos = $pdo->query('SELECT * FROM servicos ORDER BY nomeservico')->fetchAll();
$sobre    = $pdo->query('SELECT * FROM sobre LIMIT 1')->fetch();
?>

<style>
    .page-header {
        padding: 64px 2rem 48px;
        max-width: 1100px;
        margin: auto;
    }
    .section-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--accent);
        margin-bottom: 8px;
    }
    .page-header h1 {
        font-family: 'Bebas Neue', sans-serif;
        font-size: clamp(36px, 6vw, 64px);
        letter-spacing: 3px;
        color: var(--text);
    }

    .servicos-grid {
        max-width: 1100px;
        margin: auto;
        padding: 0 2rem 80px;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 24px;
    }
    .servico-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 20px;
        overflow: hidden;
        transition: transform 0.25s, border-color 0.25s, box-shadow 0.25s;
    }
    .servico-card:hover {
        transform: translateY(-6px);
        border-color: rgba(9,132,227,0.35);
        box-shadow: 0 20px 40px rgba(0,0,0,0.4);
    }
    .servico-card .img-wrap {
        position: relative;
        overflow: hidden;
        height: 220px;
    }
    .servico-card .img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: brightness(0.75);
        transition: transform 0.4s, filter 0.3s;
    }
    .servico-card:hover .img-wrap img {
        transform: scale(1.05);
        filter: brightness(0.9);
    }
    .servico-card .img-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 80px;
        background: linear-gradient(to top, rgba(22,27,34,0.95), transparent);
    }
    .servico-card .card-body {
        padding: 20px 22px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .servico-card .card-body h3 {
        font-size: 17px;
        font-weight: 700;
        color: var(--text);
        line-height: 1.3;
    }
    .servico-card .card-body .icon-btn {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: rgba(9,132,227,0.12);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--accent);
        font-size: 18px;
        flex-shrink: 0;
    }

    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 80px 20px;
        color: var(--muted);
    }
    .empty-state i { font-size: 48px; opacity: 0.3; display: block; margin-bottom: 12px; }

    /* CTA */
    .cta-section {
        background: var(--surface);
        border-top: 1px solid var(--border);
        padding: 64px 2rem;
        text-align: center;
    }
    .cta-section h2 {
        font-family: 'Bebas Neue', sans-serif;
        font-size: clamp(28px, 4vw, 44px);
        letter-spacing: 2px;
        color: var(--text);
        margin-bottom: 12px;
    }
    .cta-section p {
        font-size: 15px;
        color: var(--muted);
        margin-bottom: 28px;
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
        cursor: pointer;
        transition: background 0.2s, transform 0.15s;
        text-decoration: none;
        display: inline-block;
    }
    .btn-primary-cs:hover { background: #0773c5; transform: translateY(-2px); color: white; }
</style>

<div class="page-header">
    <p class="section-label">O que oferecemos</p>
    <h1>Nossos Serviços</h1>
</div>

<div class="servicos-grid">
    <?php if (count($servicos) === 0): ?>
    <div class="empty-state">
        <i class="bi bi-wrench-adjustable"></i>
        <p>Nenhum serviço cadastrado ainda.</p>
    </div>
    <?php else: ?>
        <?php foreach ($servicos as $s): ?>
        <div class="servico-card">
            <div class="img-wrap">
                <img src="admin/img/<?php echo htmlspecialchars($s['fotoservico']); ?>" alt="<?php echo htmlspecialchars($s['nomeservico']); ?>">
                <div class="img-overlay"></div>
            </div>
            <div class="card-body">
                <h3><?php echo htmlspecialchars($s['nomeservico']); ?></h3>
                <div class="icon-btn"><i class="bi bi-wrench-adjustable"></i></div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php if (!empty($sobre['telefone'])): ?>
<div class="cta-section">
    <h2>Agende seu serviço</h2>
    <p>Entre em contato pelo WhatsApp e tire suas dúvidas.</p>
    <a href="https://wa.me/55<?php echo preg_replace('/\D/', '', $sobre['telefone']); ?>" class="btn-primary-cs" target="_blank">
        <i class="bi bi-whatsapp me-2"></i>Falar pelo WhatsApp
    </a>
</div>
<?php endif; ?>

<?php require 'footer.php'; ?>
