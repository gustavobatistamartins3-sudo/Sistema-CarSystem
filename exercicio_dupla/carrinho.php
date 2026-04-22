<?php
require 'config.php';
session_start();
$pageTitle = 'Carrinho';
require 'navbar.php';

$carrinho = $_SESSION['carrinho'] ?? [];
$total = array_sum(array_map(fn($i) => $i['preco'] * $i['quantidade'], $carrinho));
?>
<style>
    .page-header { padding: 64px 2rem 40px; max-width: 800px; margin: auto; }
    .page-header .section-label { font-size: 11px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--accent); margin-bottom: 8px; }
    .page-header h1 { font-family: 'Bebas Neue', sans-serif; font-size: clamp(36px, 6vw, 64px); letter-spacing: 3px; color: var(--text); }
    .cart-wrap { max-width: 800px; margin: 0 auto; padding: 0 2rem 80px; }
    .cart-item { background: var(--surface); border: 1px solid var(--border); border-radius: 14px; padding: 18px 20px; display: flex; align-items: center; gap: 16px; margin-bottom: 12px; transition: border-color 0.2s; }
    .cart-item:hover { border-color: rgba(9,132,227,0.3); }
    .cart-item .nome { flex: 1; font-size: 15px; font-weight: 700; color: var(--text); }
    .cart-item .unit-price { font-size: 13px; color: var(--muted); white-space: nowrap; }
    .cart-item .qtd-ctrl { display: flex; align-items: center; gap: 8px; }
    .qtd-btn { width: 30px; height: 30px; border-radius: 8px; border: 1px solid var(--border); background: transparent; color: var(--text); font-size: 16px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background 0.2s; }
    .qtd-btn:hover { background: var(--border); }
    .qtd-val { font-size: 14px; font-weight: 700; min-width: 20px; text-align: center; }
    .cart-item .subtotal { font-size: 16px; font-weight: 700; color: var(--accent); min-width: 80px; text-align: right; }
    .cart-item .btn-remove { background: none; border: none; color: var(--muted); font-size: 18px; cursor: pointer; transition: color 0.2s; padding: 4px; }
    .cart-item .btn-remove:hover { color: #e74c3c; }
    .cart-summary { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 24px 28px; margin-top: 20px; }
    .cart-summary .row-total { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--border); font-size: 14px; color: var(--muted); }
    .cart-summary .row-total:last-of-type { border-bottom: none; padding-top: 14px; }
    .cart-summary .row-total .val { font-weight: 700; color: var(--text); }
    .cart-summary .grand-total { font-size: 22px; font-weight: 700; color: var(--accent); }
    .btn-checkout { display: block; width: 100%; padding: 14px; border-radius: 10px; border: none; background: var(--accent); color: white; font-family: 'Manrope', sans-serif; font-size: 15px; font-weight: 700; cursor: pointer; margin-top: 20px; transition: background 0.2s, transform 0.15s; text-align: center; text-decoration: none; }
    .btn-checkout:hover { background: #0773c5; transform: translateY(-2px); color: white; }
    .btn-continuar { display: block; text-align: center; margin-top: 12px; font-size: 13px; color: var(--muted); text-decoration: none; transition: color 0.2s; }
    .btn-continuar:hover { color: var(--text); }
    .empty-cart { text-align: center; padding: 80px 20px; color: var(--muted); }
    .empty-cart i { font-size: 56px; opacity: 0.25; display: block; margin-bottom: 16px; }
    .empty-cart a { display: inline-block; margin-top: 20px; padding: 12px 28px; border-radius: 10px; background: var(--accent); color: white; font-family: 'Manrope', sans-serif; font-weight: 700; font-size: 14px; text-decoration: none; transition: background 0.2s; }
    .empty-cart a:hover { background: #0773c5; }
</style>

<div class="page-header">
    <p class="section-label">Compras</p>
    <h1>Seu Carrinho</h1>
</div>

<div class="cart-wrap">
    <?php if (empty($carrinho)): ?>
    <div class="empty-cart">
        <i class="bi bi-cart-x"></i>
        <p>Seu carrinho está vazio.</p>
        <a href="pecas.php">Ver Peças</a>
    </div>
    <?php else: ?>

    <div id="cart-items">
        <?php foreach ($carrinho as $item): ?>
        <div class="cart-item" id="item-<?php echo $item['id']; ?>">
            <div class="nome">
                <?php echo htmlspecialchars($item['nome']); ?>
                <div class="unit-price">R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?> / un.</div>
            </div>
            <div class="qtd-ctrl">
                <button class="qtd-btn" onclick="atualizarQtd(<?php echo $item['id']; ?>, -1)">−</button>
                <span class="qtd-val" id="qtd-<?php echo $item['id']; ?>"><?php echo $item['quantidade']; ?></span>
                <button class="qtd-btn" onclick="atualizarQtd(<?php echo $item['id']; ?>, 1)">+</button>
            </div>
            <div class="subtotal" id="sub-<?php echo $item['id']; ?>">
                R$ <?php echo number_format($item['preco'] * $item['quantidade'], 2, ',', '.'); ?>
            </div>
            <button class="btn-remove" onclick="removerItem(<?php echo $item['id']; ?>)" title="Remover">
                <i class="bi bi-trash3"></i>
            </button>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="cart-summary">
        <div class="row-total">
            <span>Subtotal</span>
            <span class="val" id="resumo-subtotal">R$ <?php echo number_format($total, 2, ',', '.'); ?></span>
        </div>
        <div class="row-total">
            <span>Frete</span>
            <span class="val" style="color: #27ae60;">Grátis</span>
        </div>
        <div class="row-total">
            <span style="font-size:16px; font-weight:700; color: var(--text);">Total</span>
            <span class="grand-total" id="resumo-total">R$ <?php echo number_format($total, 2, ',', '.'); ?></span>
        </div>
    </div>

    <a href="checkout.php" class="btn-checkout">
        <i class="bi bi-lock-fill me-2"></i>Finalizar Pedido
    </a>
    <a href="pecas.php" class="btn-continuar">← Continuar comprando</a>

    <?php endif; ?>
</div>

<script>
const precos = {
    <?php foreach ($carrinho as $item): ?>
    <?php echo $item['id']; ?>: <?php echo number_format($item['preco'], 2, '.', ''); ?>,
    <?php endforeach; ?>
};

function atualizarQtd(id, delta) {
    const el = document.getElementById('qtd-' + id);
    const nova = Math.max(0, parseInt(el.textContent) + delta);

    fetch('opcart.php?acao=atualizar', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'id=' + id + '&quantidade=' + nova
    })
    .then(r => r.json())
    .then(data => {
        if (nova === 0) {
            document.getElementById('item-' + id).remove();
        } else {
            el.textContent = nova;
            const sub = precos[id] * nova;
            document.getElementById('sub-' + id).textContent = 'R$ ' + sub.toFixed(2).replace('.', ',');
        }
        atualizarResumo(data);
        if (data.total_itens === 0) location.reload();
    });
}

function removerItem(id) {
    fetch('opcart.php?acao=remover', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'id=' + id
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('item-' + id).remove();
        atualizarResumo(data);
        if (data.total_itens === 0) location.reload();
    });
}

function atualizarResumo(data) {
    const val = 'R$ ' + data.total_valor;
    document.getElementById('resumo-subtotal').textContent = val;
    document.getElementById('resumo-total').textContent = val;
}
</script>

<?php require 'footer.php'; ?>
