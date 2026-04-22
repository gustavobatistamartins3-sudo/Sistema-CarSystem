<?php
$sobre = $pdo->query('SELECT * FROM sobre LIMIT 1')->fetch();
?>
<footer style="background: var(--darker); border-top: 1px solid var(--border); padding: 48px 2rem 32px; margin-top: 80px;">
    <div style="max-width: 1100px; margin: auto; display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 40px;">

        <div>
            <p style="font-family: 'Bebas Neue', sans-serif; font-size: 22px; letter-spacing: 2px; margin-bottom: 10px;">
                Car<span style="color: var(--accent);">System</span>
            </p>
            <p style="font-size: 13px; color: var(--muted); line-height: 1.7;">
                <?php echo htmlspecialchars(mb_strimwidth($sobre['descricao'] ?? '', 0, 120, '...')); ?>
            </p>
        </div>

        <div>
            <p style="font-size: 11px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; color: var(--muted); margin-bottom: 14px;">Navegação</p>
            <ul style="list-style: none; display: flex; flex-direction: column; gap: 8px;">
                <li><a href="index.php" style="font-size: 13px; color: var(--muted); transition: color 0.2s;" onmouseover="this.style.color='var(--text)'" onmouseout="this.style.color='var(--muted)'">Home</a></li>
                <li><a href="pecas.php" style="font-size: 13px; color: var(--muted); transition: color 0.2s;" onmouseover="this.style.color='var(--text)'" onmouseout="this.style.color='var(--muted)'">Peças</a></li>
                <li><a href="servicos.php" style="font-size: 13px; color: var(--muted); transition: color 0.2s;" onmouseover="this.style.color='var(--text)'" onmouseout="this.style.color='var(--muted)'">Serviços</a></li>
                <li><a href="sobre.php" style="font-size: 13px; color: var(--muted); transition: color 0.2s;" onmouseover="this.style.color='var(--text)'" onmouseout="this.style.color='var(--muted)'">Sobre</a></li>
            </ul>
        </div>

        <div>
            <p style="font-size: 11px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; color: var(--muted); margin-bottom: 14px;">Contato</p>
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <?php if (!empty($sobre['telefone'])): ?>
                <a href="https://wa.me/55<?php echo preg_replace('/\D/', '', $sobre['telefone']); ?>" style="font-size: 13px; color: var(--muted); display: flex; align-items: center; gap: 8px;" onmouseover="this.style.color='var(--text)'" onmouseout="this.style.color='var(--muted)'">
                    <i class="bi bi-whatsapp" style="color: #25d366;"></i> <?php echo htmlspecialchars($sobre['telefone']); ?>
                </a>
                <?php endif; ?>
                <?php if (!empty($sobre['email'])): ?>
                <a href="mailto:<?php echo htmlspecialchars($sobre['email']); ?>" style="font-size: 13px; color: var(--muted); display: flex; align-items: center; gap: 8px;" onmouseover="this.style.color='var(--text)'" onmouseout="this.style.color='var(--muted)'">
                    <i class="bi bi-envelope"></i> <?php echo htmlspecialchars($sobre['email']); ?>
                </a>
                <?php endif; ?>
                <?php if (!empty($sobre['endereco'])): ?>
                <p style="font-size: 13px; color: var(--muted); display: flex; align-items: flex-start; gap: 8px; margin: 0;">
                    <i class="bi bi-geo-alt" style="margin-top: 2px;"></i> <?php echo htmlspecialchars($sobre['endereco']); ?>
                </p>
                <?php endif; ?>
                <div style="display: flex; gap: 12px; margin-top: 6px;">
                    <?php if (!empty($sobre['instagram'])): ?>
                    <a href="https://instagram.com/<?php echo htmlspecialchars($sobre['instagram']); ?>" target="_blank" style="color: var(--muted); font-size: 18px;" onmouseover="this.style.color='var(--text)'" onmouseout="this.style.color='var(--muted)'"><i class="bi bi-instagram"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($sobre['facebook'])): ?>
                    <a href="https://facebook.com/<?php echo htmlspecialchars($sobre['facebook']); ?>" target="_blank" style="color: var(--muted); font-size: 18px;" onmouseover="this.style.color='var(--text)'" onmouseout="this.style.color='var(--muted)'"><i class="bi bi-facebook"></i></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
    <div style="max-width: 1100px; margin: 32px auto 0; border-top: 1px solid var(--border); padding-top: 20px; text-align: center;">
        <p style="font-size: 12px; color: var(--muted);">&copy; <?php echo date('Y'); ?> CarSystem. Todos os direitos reservados.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
