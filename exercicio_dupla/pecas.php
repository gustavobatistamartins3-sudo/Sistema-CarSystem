<?php
require 'config.php';
$pageTitle = 'Peças';
require 'navbar.php';

$categorias = $pdo->query('SELECT * FROM categorias ORDER BY nome')->fetchAll();

$catId = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

if ($catId > 0) {
    $stmt = $pdo->prepare('SELECT p.*, c.nome AS categoria FROM pecas p LEFT JOIN categorias c ON p.idcategoria = c.id WHERE p.idcategoria = ? ORDER BY p.nomepeca');
    $stmt->execute([$catId]);
} else {
    $stmt = $pdo->query('SELECT p.*, c.nome AS categoria FROM pecas p LEFT JOIN categorias c ON p.idcategoria = c.id ORDER BY p.nomepeca');
}
$pecas = $stmt->fetchAll();
?>

<style>
    .page-header {
        padding: 64px 2rem 40px;
        max-width: 1100px;
        margin: auto;
    }
    .page-header .section-label {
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

    /* FILTROS */
    .filtros {
        max-width: 1100px;
        margin: 0 auto 36px;
        padding: 0 2rem;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .filtro-btn {
        padding: 8px 20px;
        border-radius: 100px;
        border: 1px solid var(--border);
        background: transparent;
        color: var(--muted);
        font-family: 'Manrope', sans-serif;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
    }
    .filtro-btn:hover { border-color: var(--accent); color: var(--accent); }
    .filtro-btn.ativo { background: var(--accent); border-color: var(--accent); color: white; }

    /* GRID PEÇAS */
    .pecas-grid {
        max-width: 1100px;
        margin: auto;
        padding: 0 2rem 80px;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 20px;
    }
    .peca-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 16px;
        overflow: hidden;
        transition: transform 0.25s, border-color 0.25s;
    }
    .peca-card:hover {
        transform: translateY(-5px);
        border-color: rgba(9,132,227,0.4);
    }
    .peca-card img {
        width: 100%;
        height: 190px;
        object-fit: cover;
        filter: brightness(0.9);
        transition: filter 0.25s;
    }
    .peca-card:hover img { filter: brightness(1); }
    .peca-card .info {
        padding: 16px 18px;
    }
    .peca-card .info h4 {
        font-size: 15px;
        font-weight: 700;
        color: var(--text);
        margin-bottom: 10px;
    }
    .peca-card .tags {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .tag {
        font-size: 11px;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 100px;
        letter-spacing: 0.4px;
    }
    .tag-cat { background: rgba(9,132,227,0.12); color: var(--accent); }
    .tag-qtd { background: rgba(255,255,255,0.06); color: var(--muted); }
    .tag-qtd.ok { background: rgba(39,174,96,0.12); color: #27ae60; }
    .tag-qtd.baixo { background: rgba(225,114,9,0.12); color: var(--accent2); }

    .empty-state {
        grid-column: 1 / -1;
        padding: 80px 20px;
        text-align: center;
        color: var(--muted);
    }
    .empty-state i { font-size: 48px; opacity: 0.3; display: block; margin-bottom: 12px; }
</style>

<div class="page-header">
    <p class="section-label">Catálogo</p>
    <h1>Peças Disponíveis</h1>
</div>

<div class="filtros">
    <a href="pecas.php" class="filtro-btn <?php echo $catId === 0 ? 'ativo' : ''; ?>">Todas</a>
    <?php foreach ($categorias as $c): ?>
    <a href="pecas.php?cat=<?php echo $c['id']; ?>" class="filtro-btn <?php echo $catId === $c['id'] ? 'ativo' : ''; ?>">
        <?php echo htmlspecialchars($c['nome']); ?>
    </a>
    <?php endforeach; ?>
</div>

<div class="pecas-grid">
    <?php if (count($pecas) === 0): ?>
    <div class="empty-state">
        <i class="bi bi-box-seam"></i>
        <p>Nenhuma peça encontrada.</p>
    </div>
    <?php else: ?>
        <?php foreach ($pecas as $p): ?>
        <div class="peca-card">
            <img src="admin/img/pecas-img/<?php echo htmlspecialchars($p['fotopeca']); ?>" alt="<?php echo htmlspecialchars($p['nomepeca']); ?>">
            <div class="info">
                <h4><?php echo htmlspecialchars($p['nomepeca']); ?></h4>
                <div class="tags">
                    <?php if (!empty($p['categoria'])): ?>
                    <span class="tag tag-cat"><?php echo htmlspecialchars($p['categoria']); ?></span>
                    <?php endif; ?>
                    <?php if ($p['quantidade'] !== null): ?>
                    <span class="tag tag-qtd <?php echo $p['quantidade'] > 5 ? 'ok' : ($p['quantidade'] > 0 ? 'baixo' : ''); ?>">
                        <?php
                        if ($p['quantidade'] > 5) echo 'Em estoque';
                        elseif ($p['quantidade'] > 0) echo 'Últimas unidades';
                        else echo 'Indisponível';
                        ?>
                    </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require 'footer.php'; ?>
