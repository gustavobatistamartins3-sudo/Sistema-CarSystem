<?php
require 'menu.php';
require 'config.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarSystem - Sobre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { background-color: #1e272e; font-family: 'Poppins', sans-serif; color: #f5f6fa; min-height: 100dvh; }
        #secondary-header { display: flex; align-items: center; justify-content: space-between; height: 50px; margin-bottom: 28px; }
        #secondary-header h2 { font-family: 'Inter', sans-serif; }
        .sobre-card { background-color: #12171b; border: 2px solid #2d3436; border-radius: 20px; padding: 28px 32px; max-width: 1200px; margin: auto; }
        .form-label { font-size: 13px; color: #a4b0be; font-family: 'Manrope', sans-serif; font-weight: 600; margin-bottom: 6px; }
        .form-label i { margin-right: 6px; opacity: 0.7; }
        .form-control, .form-control:focus { background-color: #1e272e; border: 1px solid #2d3436; color: #f5f6fa; border-radius: 10px; font-family: 'Manrope', sans-serif; font-size: 14px; box-shadow: none; }
        .form-control:focus { border-color: #0984e3; }
        .form-control::placeholder { color: #636e72; }
        textarea.form-control { resize: vertical; min-height: 110px; }
        .section-divider { border-color: #2d3436; margin: 24px 0; }
        .section-title { font-size: 11px; font-family: 'Manrope', sans-serif; font-weight: 700; letter-spacing: 1.2px; color: #636e72; text-transform: uppercase; margin-bottom: 16px; }
        .btn-salvar { background-color: #0984e3; border: none; border-radius: 10px; padding: 11px 32px; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 15px; color: white; transition: 0.3s; }
        .btn-salvar:hover { background-color: #0773c5; color: white; }
        .alert-success-custom { background-color: #12c12fc8; color: #f5f6fa; border: none; border-radius: 10px; font-family: 'Manrope', sans-serif; font-size: 14px; margin-bottom: 20px; }
        .input-group-text { background-color: #1e272e; border: 1px solid #2d3436; border-right: none; color: #636e72; border-radius: 10px 0 0 10px; font-size: 13px; }
        .input-group .form-control { border-left: none; border-radius: 0 10px 10px 0; }
        .ultima-atualizacao { font-size: 12px; color: #636e72; font-family: 'Manrope', sans-serif; margin-top: 16px; }
    </style>
</head>
<body>

    <div class="container mt-3">

        <div id="secondary-header">
            <h2><i class="bi bi-info-circle me-2"></i>Sobre</h2>
        </div>

        <?php if (isset($_GET['salvo'])): ?>
        <div class="alert alert-success-custom d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-check-circle-fill"></i> Informações atualizadas com sucesso.
        </div>
        <?php endif; ?>

        <?php
        $sobre = $db->query('SELECT * FROM sobre LIMIT 1')->fetch(PDO::FETCH_ASSOC);
        ?>

        <div class="sobre-card">
            <form action="opsobre.php?acao=salvar&id=<?php echo $sobre['id']; ?>" method="post">

                <p class="section-title">Identidade</p>

                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-building"></i>Nome da oficina</label>
                    <input class="form-control" type="text" name="nome"
                        value="<?php echo htmlspecialchars($sobre['nome'] ?? ''); ?>"
                        placeholder="Ex: CarSystem Oficina" required>
                </div>

                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-text-paragraph"></i>Descrição / história</label>
                    <textarea class="form-control" name="descricao"
                        placeholder="Conte um pouco sobre a oficina..."><?php echo htmlspecialchars($sobre['descricao'] ?? ''); ?></textarea>
                </div>

                <hr class="section-divider">
                <p class="section-title">Contato</p>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label"><i class="bi bi-telephone"></i>Telefone / WhatsApp</label>
                        <input class="form-control" type="text" name="telefone"
                            value="<?php echo htmlspecialchars($sobre['telefone'] ?? ''); ?>"
                            placeholder="(11) 99999-9999">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label"><i class="bi bi-envelope"></i>E-mail</label>
                        <input class="form-control" type="email" name="email"
                            value="<?php echo htmlspecialchars($sobre['email'] ?? ''); ?>"
                            placeholder="contato@oficina.com.br">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-geo-alt"></i>Endereço</label>
                    <input class="form-control" type="text" name="endereco"
                        value="<?php echo htmlspecialchars($sobre['endereco'] ?? ''); ?>"
                        placeholder="Rua, número, bairro — Cidade/UF">
                </div>

                <hr class="section-divider">
                <p class="section-title">Redes sociais</p>

                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-instagram"></i>Instagram</label>
                    <div class="input-group">
                        <span class="input-group-text">instagram.com/</span>
                        <input class="form-control" type="text" name="instagram"
                            value="<?php echo htmlspecialchars($sobre['instagram'] ?? ''); ?>"
                            placeholder="nomedapagina">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-facebook"></i>Facebook</label>
                    <div class="input-group">
                        <span class="input-group-text">facebook.com/</span>
                        <input class="form-control" type="text" name="facebook"
                            value="<?php echo htmlspecialchars($sobre['facebook'] ?? ''); ?>"
                            placeholder="nomedapagina">
                    </div>
                </div>

                <hr class="section-divider">

                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <button type="submit" class="btn-salvar">
                        <i class="bi bi-floppy2-fill me-2"></i>Salvar alterações
                    </button>
                    <?php if (!empty($sobre['atualizado_em'])): ?>
                    <span class="ultima-atualizacao">
                        <i class="bi bi-clock me-1"></i>
                        Última atualização: <?php echo date('d/m/Y \à\s H:i', strtotime($sobre['atualizado_em'])); ?>
                    </span>
                    <?php endif; ?>
                </div>

            </form>
        </div>

        <div style="height: 48px;"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
