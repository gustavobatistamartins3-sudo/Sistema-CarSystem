<?php
require 'config.php';
$pageTitle = 'Sobre';
require 'navbar.php';

$sobre = $pdo->query('SELECT * FROM sobre LIMIT 1')->fetch();
?>

<style>
    .sobre-hero {
        padding: 80px 2rem 64px;
        max-width: 800px;
        margin: auto;
        text-align: center;
    }
    .section-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--accent);
        margin-bottom: 12px;
    }
    .sobre-hero h1 {
        font-family: 'Bebas Neue', sans-serif;
        font-size: clamp(40px, 7vw, 72px);
        letter-spacing: 3px;
        color: var(--text);
        margin-bottom: 20px;
    }
    .sobre-hero .descricao {
        font-size: 17px;
        color: #8b98a5;
        line-height: 1.8;
        max-width: 620px;
        margin: auto;
    }

    /* DIVIDER */
    .divider {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 2rem;
        border: none;
        border-top: 1px solid var(--border);
    }

    /* CONTATO GRID */
    .contato-section {
        max-width: 1100px;
        margin: auto;
        padding: 64px 2rem;
    }
    .contato-section h2 {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 36px;
        letter-spacing: 2px;
        color: var(--text);
        margin-bottom: 32px;
    }
    .contato-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 16px;
    }
    .contato-item {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 22px 24px;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        transition: border-color 0.2s;
        text-decoration: none;
        color: inherit;
    }
    a.contato-item:hover { border-color: var(--accent); }
    .contato-item .ic {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .contato-item .ic.blue  { background: rgba(9,132,227,0.12);  color: var(--accent); }
    .contato-item .ic.green { background: rgba(37,211,102,0.12); color: #25d366; }
    .contato-item .ic.geo   { background: rgba(225,114,9,0.12);  color: var(--accent2); }
    .contato-item .ic.mail  { background: rgba(9,132,227,0.12);  color: var(--accent); }
    .contato-item .text p:first-child {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: 4px;
    }
    .contato-item .text p:last-child {
        font-size: 14px;
        font-weight: 600;
        color: var(--text);
        margin: 0;
        line-height: 1.4;
    }

    /* REDES */
    .redes-section {
        background: var(--surface);
        border-top: 1px solid var(--border);
        border-bottom: 1px solid var(--border);
        padding: 48px 2rem;
        text-align: center;
    }
    .redes-section h3 {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 28px;
        letter-spacing: 2px;
        color: var(--text);
        margin-bottom: 24px;
    }
    .redes-links {
        display: flex;
        justify-content: center;
        gap: 16px;
        flex-wrap: wrap;
    }
    .rede-btn {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 24px;
        border-radius: 10px;
        border: 1px solid var(--border);
        background: transparent;
        color: var(--text);
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
    }
    .rede-btn.ig:hover  { border-color: #e1306c; color: #e1306c; }
    .rede-btn.fb:hover  { border-color: #1877f2; color: #1877f2; }
    .rede-btn i { font-size: 18px; }
</style>

<!-- HERO -->
<div class="sobre-hero">
    <p class="section-label">Quem somos</p>
    <h1><?php echo htmlspecialchars($sobre['nome'] ?? 'CarSystem'); ?></h1>
    <?php if (!empty($sobre['descricao'])): ?>
    <p class="descricao"><?php echo nl2br(htmlspecialchars($sobre['descricao'])); ?></p>
    <?php endif; ?>
</div>

<hr class="divider">

<!-- CONTATO -->
<div class="contato-section">
    <h2>Entre em contato</h2>
    <div class="contato-grid">

        <?php if (!empty($sobre['telefone'])): ?>
        <a href="https://wa.me/55<?php echo preg_replace('/\D/', '', $sobre['telefone']); ?>" class="contato-item" target="_blank">
            <div class="ic green"><i class="bi bi-whatsapp"></i></div>
            <div class="text">
                <p>WhatsApp</p>
                <p><?php echo htmlspecialchars($sobre['telefone']); ?></p>
            </div>
        </a>
        <?php endif; ?>

        <?php if (!empty($sobre['email'])): ?>
        <a href="mailto:<?php echo htmlspecialchars($sobre['email']); ?>" class="contato-item">
            <div class="ic mail"><i class="bi bi-envelope-fill"></i></div>
            <div class="text">
                <p>E-mail</p>
                <p><?php echo htmlspecialchars($sobre['email']); ?></p>
            </div>
        </a>
        <?php endif; ?>

        <?php if (!empty($sobre['endereco'])): ?>
        <div class="contato-item">
            <div class="ic geo"><i class="bi bi-geo-alt-fill"></i></div>
            <div class="text">
                <p>Endereço</p>
                <p><?php echo htmlspecialchars($sobre['endereco']); ?></p>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<!-- REDES SOCIAIS -->
<?php if (!empty($sobre['instagram']) || !empty($sobre['facebook'])): ?>
<div class="redes-section">
    <h3>Nos siga nas redes</h3>
    <div class="redes-links">
        <?php if (!empty($sobre['instagram'])): ?>
        <a href="https://instagram.com/<?php echo htmlspecialchars($sobre['instagram']); ?>" class="rede-btn ig" target="_blank">
            <i class="bi bi-instagram"></i> @<?php echo htmlspecialchars($sobre['instagram']); ?>
        </a>
        <?php endif; ?>
        <?php if (!empty($sobre['facebook'])): ?>
        <a href="https://facebook.com/<?php echo htmlspecialchars($sobre['facebook']); ?>" class="rede-btn fb" target="_blank">
            <i class="bi bi-facebook"></i> <?php echo htmlspecialchars($sobre['facebook']); ?>
        </a>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<?php require 'footer.php'; ?>
