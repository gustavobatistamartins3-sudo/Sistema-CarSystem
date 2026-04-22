<?php
require 'config.php';
session_start();

$pedido = $_SESSION['ultimo_pedido'] ?? null;
if (!$pedido) {
    header('Location: index.php');
    exit;
}

unset($_SESSION['ultimo_pedido']);

$pageTitle = 'Pedido Confirmado';
require 'navbar.php';

$icones = [
    'cartao' => ['bi-credit-card-2-front', '#0984e3', 'Pagamento no cartão será processado em instantes.'],
    'pix'    => ['bi-qr-code', '#27ae60', 'Realize o pagamento Pix para confirmar seu pedido.'],
    'boleto' => ['bi-upc-scan', '#e17209', 'O boleto foi gerado. Vencimento em 3 dias úteis.'],
];
$pm = $icones[$pedido['pagamento']] ?? $icones['cartao'];
?>
<style>
    .confirm-wrap { max-width: 600px; margin: 80px auto; padding: 0 2rem 80px; text-align: center; }
    .check-circle { width: 80px; height: 80px; border-radius: 50%; background: rgba(39,174,96,0.12); border: 2px solid rgba(39,174,96,0.3); display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; font-size: 36px; color: #27ae60; }
    .confirm-wrap h1 { font-family: 'Bebas Neue', sans-serif; font-size: 48px; letter-spacing: 3px; color: var(--text); margin-bottom: 8px; }
    .confirm-wrap .sub { font-size: 15px; color: var(--muted); line-height: 1.6; max-width: 400px; margin: 0 auto 32px; }
    .pedido-card { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 24px 28px; text-align: left; margin-bottom: 20px; }
    .pedido-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--border); font-size: 14px; }
    .pedido-row:last-child { border-bottom: none; }
    .pedido-row .label { color: var(--muted); }
    .pedido-row .val { font-weight: 700; color: var(--text); }
    .pedido-row .val.accent { color: var(--accent); font-size: 20px; }
    .pm-badge { display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 8px; font-size: 13px; font-weight: 700; }
    .pm-info { border-radius: 12px; padding: 16px 20px; font-size: 13px; color: var(--muted); line-height: 1.6; margin-bottom: 28px; border: 1px solid; }
    .btn-home { display: inline-block; padding: 13px 32px; border-radius: 10px; background: var(--accent); color: white; font-family: 'Manrope', sans-serif; font-weight: 700; font-size: 14px; text-decoration: none; transition: background 0.2s; }
    .btn-home:hover { background: #0773c5; color: white; }
    .btn-pecas { display: inline-block; margin-left: 12px; padding: 13px 32px; border-radius: 10px; border: 1px solid var(--border); color: var(--muted); font-family: 'Manrope', sans-serif; font-weight: 700; font-size: 14px; text-decoration: none; transition: all 0.2s; }
    .btn-pecas:hover { border-color: var(--text); color: var(--text); }
</style>

<div class="confirm-wrap">
    <div class="check-circle"><i class="bi bi-check-lg"></i></div>
    <h1>Pedido Confirmado!</h1>
    <p class="sub">Obrigado, <strong><?php echo htmlspecialchars(explode(' ', $pedido['nome'])[0]); ?></strong>! Seu pedido foi recebido e está sendo processado.</p>

    <div class="pedido-card">
        <div class="pedido-row">
            <span class="label">Nº do pedido</span>
            <span class="val">#<?php echo str_pad($pedido['id'], 5, '0', STR_PAD_LEFT); ?></span>
        </div>
        <div class="pedido-row">
            <span class="label">E-mail de confirmação</span>
            <span class="val"><?php echo htmlspecialchars($pedido['email']); ?></span>
        </div>
        <div class="pedido-row">
            <span class="label">Forma de pagamento</span>
            <span class="val">
                <span class="pm-badge" style="background: rgba(<?php echo $pm[1] === '#0984e3' ? '9,132,227' : ($pm[1] === '#27ae60' ? '39,174,96' : '225,114,9'); ?>,0.12); color: <?php echo $pm[1]; ?>">
                    <i class="bi <?php echo $pm[0]; ?>"></i>
                    <?php echo ucfirst($pedido['pagamento']); ?>
                </span>
            </span>
        </div>
        <div class="pedido-row">
            <span class="label">Total pago</span>
            <span class="val accent">R$ <?php echo number_format($pedido['total'], 2, ',', '.'); ?></span>
        </div>
    </div>

    <div class="pm-info" style="background: rgba(<?php echo $pm[1] === '#0984e3' ? '9,132,227' : ($pm[1] === '#27ae60' ? '39,174,96' : '225,114,9'); ?>,0.06); border-color: rgba(<?php echo $pm[1] === '#0984e3' ? '9,132,227' : ($pm[1] === '#27ae60' ? '39,174,96' : '225,114,9'); ?>,0.2);">
        <i class="bi <?php echo $pm[0]; ?>" style="color: <?php echo $pm[1]; ?>; margin-right: 8px;"></i>
        <?php echo $pm[2]; ?>
    </div>

    <a href="index.php" class="btn-home">Voltar para Home</a>
    <a href="pecas.php" class="btn-pecas">Ver mais peças</a>
</div>

<?php require 'footer.php'; ?>
