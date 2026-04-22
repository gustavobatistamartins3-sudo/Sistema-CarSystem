<?php
require 'config.php';
session_start();

$carrinho = $_SESSION['carrinho'] ?? [];
if (empty($carrinho)) {
    header('Location: pecas.php');
    exit;
}

$total = array_sum(array_map(fn($i) => $i['preco'] * $i['quantidade'], $carrinho));

$pageTitle = 'Checkout';
require 'navbar.php';
?>
<style>
    .checkout-wrap { max-width: 900px; margin: 0 auto; padding: 60px 2rem 80px; display: grid; grid-template-columns: 1fr 380px; gap: 32px; }
    @media (max-width: 768px) { .checkout-wrap { grid-template-columns: 1fr; } }
    h2 { font-family: 'Bebas Neue', sans-serif; font-size: 28px; letter-spacing: 2px; color: var(--text); margin-bottom: 20px; }
    .form-card { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 28px; }
    .form-group { margin-bottom: 18px; }
    .form-group label { display: block; font-size: 12px; font-weight: 700; letter-spacing: 0.8px; text-transform: uppercase; color: var(--muted); margin-bottom: 8px; }
    .form-group input, .form-group select {
        width: 100%; padding: 11px 14px; border-radius: 10px;
        border: 1px solid var(--border); background: var(--dark);
        color: var(--text); font-family: 'Manrope', sans-serif; font-size: 14px;
        outline: none; transition: border-color 0.2s;
    }
    .form-group input:focus, .form-group select:focus { border-color: var(--accent); }
    .form-group input::placeholder { color: #4a5568; }
    .section-divider { font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--muted); margin: 24px 0 16px; padding-bottom: 8px; border-bottom: 1px solid var(--border); }

    /* Pagamento */
    .payment-methods { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; margin-bottom: 20px; }
    .pm-option { display: none; }
    .pm-label {
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        gap: 6px; padding: 14px 8px; border-radius: 10px;
        border: 1px solid var(--border); cursor: pointer;
        font-size: 12px; font-weight: 600; color: var(--muted);
        transition: all 0.2s; text-align: center;
    }
    .pm-label i { font-size: 22px; }
    .pm-option:checked + .pm-label { border-color: var(--accent); color: var(--accent); background: rgba(9,132,227,0.08); }

    /* Campos condicionais */
    .pm-fields { display: none; }
    .pm-fields.active { display: block; }

    .card-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

    /* Resumo lateral */
    .summary-card { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 24px; position: sticky; top: 80px; }
    .summary-item { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; padding: 10px 0; border-bottom: 1px solid var(--border); font-size: 13px; }
    .summary-item:last-of-type { border-bottom: none; }
    .summary-item .s-nome { color: var(--muted); flex: 1; }
    .summary-item .s-qtd { color: var(--muted); font-size: 11px; }
    .summary-item .s-val { font-weight: 700; color: var(--text); white-space: nowrap; }
    .summary-total { display: flex; justify-content: space-between; align-items: center; margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--border); }
    .summary-total span:first-child { font-size: 14px; font-weight: 700; }
    .summary-total .val-total { font-size: 22px; font-weight: 700; color: var(--accent); }
    .btn-pay { display: block; width: 100%; margin-top: 20px; padding: 14px; border-radius: 10px; border: none; background: var(--accent); color: white; font-family: 'Manrope', sans-serif; font-size: 15px; font-weight: 700; cursor: pointer; transition: background 0.2s, transform 0.15s; }
    .btn-pay:hover { background: #0773c5; transform: translateY(-2px); }
    .secure-badge { display: flex; align-items: center; justify-content: center; gap: 6px; margin-top: 12px; font-size: 12px; color: var(--muted); }
    .secure-badge i { color: #27ae60; }

    /* PIX */
    .pix-info { background: rgba(39,174,96,0.08); border: 1px solid rgba(39,174,96,0.25); border-radius: 10px; padding: 16px; font-size: 13px; color: var(--muted); line-height: 1.6; }
    .pix-info strong { color: var(--text); }

    /* Boleto */
    .boleto-info { background: rgba(225,114,9,0.08); border: 1px solid rgba(225,114,9,0.25); border-radius: 10px; padding: 16px; font-size: 13px; color: var(--muted); line-height: 1.6; }
    .boleto-info strong { color: var(--text); }
</style>

<div class="checkout-wrap">
    <!-- FORMULÁRIO -->
    <div>
        <h2>Finalizar Pedido</h2>
        <form action="opcheckout.php" method="post" id="form-checkout">

            <div class="form-card">
                <div class="section-divider">Dados pessoais</div>
                <div class="form-group">
                    <label>Nome completo</label>
                    <input type="text" name="nome" placeholder="João da Silva" required>
                </div>
                <div class="card-row">
                    <div class="form-group">
                        <label>E-mail</label>
                        <input type="email" name="email" placeholder="joao@email.com" required>
                    </div>
                    <div class="form-group">
                        <label>Telefone / WhatsApp</label>
                        <input type="text" name="telefone" placeholder="(11) 99999-9999">
                    </div>
                </div>

                <div class="section-divider">Forma de pagamento</div>

                <div class="payment-methods">
                    <div>
                        <input type="radio" name="pagamento" id="pm-cartao" value="cartao" class="pm-option" checked onchange="togglePM()">
                        <label for="pm-cartao" class="pm-label">
                            <i class="bi bi-credit-card-2-front"></i> Cartão
                        </label>
                    </div>
                    <div>
                        <input type="radio" name="pagamento" id="pm-pix" value="pix" class="pm-option" onchange="togglePM()">
                        <label for="pm-pix" class="pm-label">
                            <i class="bi bi-qr-code"></i> Pix
                        </label>
                    </div>
                    <div>
                        <input type="radio" name="pagamento" id="pm-boleto" value="boleto" class="pm-option" onchange="togglePM()">
                        <label for="pm-boleto" class="pm-label">
                            <i class="bi bi-upc-scan"></i> Boleto
                        </label>
                    </div>
                </div>

                <!-- Cartão -->
                <div class="pm-fields active" id="fields-cartao">
                    <div class="form-group">
                        <label>Número do cartão</label>
                        <input type="text" name="cartao_numero" placeholder="0000 0000 0000 0000" maxlength="19" id="cartao-num">
                    </div>
                    <div class="form-group">
                        <label>Nome no cartão</label>
                        <input type="text" name="cartao_nome" placeholder="JOAO DA SILVA" style="text-transform: uppercase;">
                    </div>
                    <div class="card-row">
                        <div class="form-group">
                            <label>Validade</label>
                            <input type="text" name="cartao_validade" placeholder="MM/AA" maxlength="5" id="cartao-val">
                        </div>
                        <div class="form-group">
                            <label>CVV</label>
                            <input type="text" name="cartao_cvv" placeholder="000" maxlength="4">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Parcelas</label>
                        <select name="parcelas">
                            <option value="1">1x de R$ <?php echo number_format($total, 2, ',', '.'); ?> (sem juros)</option>
                            <option value="2">2x de R$ <?php echo number_format($total / 2, 2, ',', '.'); ?> (sem juros)</option>
                            <option value="3">3x de R$ <?php echo number_format($total / 3, 2, ',', '.'); ?> (sem juros)</option>
                        </select>
                    </div>
                </div>

                <!-- Pix -->
                <div class="pm-fields" id="fields-pix">
                    <div class="pix-info">
                        <strong>Como funciona:</strong> ao confirmar o pedido, você receberá um QR Code Pix para pagamento imediato. O pedido é liberado em instantes após a confirmação automática.
                    </div>
                </div>

                <!-- Boleto -->
                <div class="pm-fields" id="fields-boleto">
                    <div class="boleto-info">
                        <strong>Atenção:</strong> o boleto tem vencimento em 3 dias úteis. O pedido será processado após a confirmação do pagamento pelo banco, em até 2 dias úteis.
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- RESUMO -->
    <div>
        <h2>Resumo</h2>
        <div class="summary-card">
            <?php foreach ($carrinho as $item): ?>
            <div class="summary-item">
                <span class="s-nome"><?php echo htmlspecialchars($item['nome']); ?></span>
                <span class="s-qtd">×<?php echo $item['quantidade']; ?></span>
                <span class="s-val">R$ <?php echo number_format($item['preco'] * $item['quantidade'], 2, ',', '.'); ?></span>
            </div>
            <?php endforeach; ?>
            <div class="summary-total">
                <span>Total</span>
                <span class="val-total">R$ <?php echo number_format($total, 2, ',', '.'); ?></span>
            </div>
            <button class="btn-pay" onclick="document.getElementById('form-checkout').submit()">
                <i class="bi bi-lock-fill me-2"></i>Confirmar Pedido
            </button>
            <div class="secure-badge">
                <i class="bi bi-shield-check"></i> Pagamento seguro e criptografado
            </div>
        </div>
    </div>
</div>

<script>
function togglePM() {
    ['cartao','pix','boleto'].forEach(m => {
        document.getElementById('fields-' + m).classList.remove('active');
    });
    const sel = document.querySelector('input[name="pagamento"]:checked').value;
    document.getElementById('fields-' + sel).classList.add('active');
}

// Máscara cartão
document.getElementById('cartao-num').addEventListener('input', function() {
    this.value = this.value.replace(/\D/g,'').replace(/(.{4})/g,'$1 ').trim().slice(0,19);
});
// Máscara validade
document.getElementById('cartao-val').addEventListener('input', function() {
    this.value = this.value.replace(/\D/g,'').replace(/^(\d{2})(\d)/,'$1/$2').slice(0,5);
});
</script>

<?php require 'footer.php'; ?>
