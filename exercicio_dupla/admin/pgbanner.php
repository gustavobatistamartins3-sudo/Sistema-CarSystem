<?php
require 'menu.php';
require 'config.php';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarSystem - Banners</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            background-color: #1e272e;
            font-family: 'Poppins', sans-serif;
            color: #f5f6fa;
            min-height: 100dvh;
        }
        #secondary-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 50px;
            margin-bottom: 20px;
        }
        #secondary-header h2 {
            font-family: 'Inter', sans-serif;
        }
        .btn-add {
            background-color: #12171b;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 500;
            color: #f5f6fa;
            transition: 0.3s;
        }
        .btn-add:hover {
            background-color: #161c21;
            color: #f5f6fa;
        }
        .container-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
            padding-bottom: 40px;
        }
        .banner-card {
            background-color: #1e272e;
            border: 2px solid #12171b;
            border-radius: 20px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .banner-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-bottom: 2px solid #12171b;
        }
        .banner-card .card-info {
            padding: 14px 16px;
            flex: 1;
        }
        .banner-card .card-info h5 {
            font-size: 15px;
            font-family: 'Manrope', sans-serif;
            font-weight: 600;
            margin-bottom: 4px;
            color: #f5f6fa;
        }
        .banner-card .card-info small {
            font-size: 12px;
            color: #a4b0be;
            font-family: 'Manrope', sans-serif;
        }
        .banner-card .acoes {
            display: flex;
            gap: 8px;
            padding: 12px 16px;
            border-top: 1px solid #12171b;
        }
        .acoes .btn-edit {
            background-color: #8c930d;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        .acoes .btn-del {
            background-color: #c1121f;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            color: #a4b0be;
        }
        .empty-state i {
            font-size: 48px;
            display: block;
            margin-bottom: 12px;
            opacity: 0.4;
        }
        /* Modal */
        .modal-content {
            background-color: #1e272e;
            border: 2px solid #12171b;
            color: #f5f6fa;
        }
        .modal-header {
            border-bottom: 1px solid #12171b;
        }
        .modal-footer {
            border-top: 1px solid #12171b;
        }
        .btn-close {
            background-color: #f5f6fa;
        }
        .form-label {
            font-size: 14px;
            color: #a4b0be;
            font-family: 'Manrope', sans-serif;
        }
        .form-control {
            background-color: #12171b;
            border: 1px solid #2d3436;
            color: #f5f6fa;
            border-radius: 10px;
        }
        .form-control:focus {
            background-color: #12171b;
            border-color: #0984e3;
            color: #f5f6fa;
            box-shadow: none;
        }
        .btn-primary {
            background-color: #0984e3;
            border: none;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #0773c5;
        }
        .btn-danger {
            background-color: #c1121f;
            border: none;
            border-radius: 10px;
        }
        .badge-id {
            display: inline-block;
            background-color: #12171b;
            color: #a4b0be;
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 6px;
            font-family: 'Manrope', sans-serif;
        }
    </style>
</head>

<body>

    <div class="container mt-3">

        <div id="secondary-header">
            <h2><i class="bi bi-image me-2"></i>Banners</h2>

            <button type="button" class="btn-add" data-bs-toggle="modal" data-bs-target="#ModalCadastrar">
                <i class="bi bi-plus-lg me-1"></i> Adicionar Banner
            </button>
        </div>

        <!-- Modal Cadastro -->
        <div class="modal fade" id="ModalCadastrar" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Cadastro de Banner</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>
                    <div class="modal-body">
                        <form action="opbanner.php?acao=cadastrar" method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Título (opcional)</label>
                                <input class="form-control" type="text" name="titulo" placeholder="Ex: Promoção de Freios — Julho">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Imagem do Banner</label>
                                <input class="form-control" type="file" name="file_foto" accept="image/*" required>
                            </div>
                            <div class="modal-footer px-0 pb-0">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-primary">Cadastrar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grid de Banners -->
        <div class="container-cards">

            <?php
            $lista = $db->query('SELECT * FROM banners ORDER BY data_upload DESC');
            $total = $lista->rowCount();

            if ($total === 0):
            ?>
                <div class="empty-state">
                    <i class="bi bi-image-alt"></i>
                    <p>Nenhum banner cadastrado ainda.<br>Clique em "Adicionar Banner" para começar.</p>
                </div>
            <?php else: ?>

                <?php while ($linha = $lista->fetch(PDO::FETCH_ASSOC)): ?>

                <div class="banner-card">
                    <img src="./img/<?php echo htmlspecialchars($linha['imagem']); ?>" alt="Banner <?php echo $linha['id']; ?>">
                    <div class="card-info">
                        <h5><?php echo $linha['titulo'] ? htmlspecialchars($linha['titulo']) : 'Sem título'; ?></h5>
                        <small>
                            <span class="badge-id">#<?php echo $linha['id']; ?></span>
                            &nbsp;Enviado em <?php echo date('d/m/Y', strtotime($linha['data_upload'])); ?>
                        </small>
                    </div>
                    <div class="acoes">
                        <button class="btn-edit" data-bs-toggle="modal" data-bs-target="#ModalEditar<?php echo $linha['id']; ?>">
                            <i class="bi bi-pencil-fill"></i> Editar
                        </button>
                        <button class="btn-del" data-bs-toggle="modal" data-bs-target="#ModalExcluir<?php echo $linha['id']; ?>">
                            <i class="bi bi-trash3-fill"></i> Excluir
                        </button>
                    </div>
                </div>

                <!-- Modal Excluir -->
                <div class="modal fade" id="ModalExcluir<?php echo $linha['id']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Excluir banner?</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                            </div>
                            <div class="modal-body text-center">
                                <p style="font-size:14px; color:#a4b0be;">Esta ação não pode ser desfeita.</p>
                            </div>
                            <div class="modal-footer justify-content-center">
                                <a href="opbanner.php?acao=excluir&id=<?php echo $linha['id']; ?>&foto=<?php echo urlencode($linha['imagem']); ?>" class="btn btn-danger">Sim, excluir</a>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Editar -->
                <div class="modal fade" id="ModalEditar<?php echo $linha['id']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Editar Banner</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                            </div>
                            <div class="modal-body">
                                <form action="opbanner.php?acao=editar&id=<?php echo $linha['id']; ?>&foto=<?php echo urlencode($linha['imagem']); ?>" method="post" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label class="form-label">Título</label>
                                        <input class="form-control" type="text" name="titulo" value="<?php echo htmlspecialchars($linha['titulo'] ?? ''); ?>" placeholder="Ex: Promoção de Suspensão">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nova imagem <small style="color:#a4b0be;">(deixe vazio para manter a atual)</small></label>
                                        <input class="form-control" type="file" name="file_foto" accept="image/*">
                                    </div>
                                    <div class="modal-footer px-0 pb-0">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-primary">Salvar alterações</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <?php endwhile; ?>
            <?php endif; ?>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
