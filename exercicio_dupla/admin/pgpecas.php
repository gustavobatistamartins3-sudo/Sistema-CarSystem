<?php
require './menu.php';
require './config.php';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Restaurante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="pgpecas-body">


    <?php

    if (isset($_GET['msg']) && $_GET['msg'] == 'sucesso') {

    ?>
        <div class="alert alert-success card-edit-sucess" id="card-edit-sucess" role="alert">
            <span>Peça atualizada com sucesso!</span>
        </div>

    <?php } ?>

    <?php

    if (isset($_GET['msg']) && $_GET['msg'] == 'cadastrado') {

    ?>
        <div class="alert alert-success card-cadastro-sucess" id="card-cadastro-sucess" role="alert">
            <span>Peça cadastrada com sucesso!</span>
        </div>

    <?php } ?>

    <?php

    if (isset($_GET['msg']) && $_GET['msg'] == 'excluido') {

    ?>
        <div class="alert alert-success card-cadastro-sucess" id="card-excluido-sucess" role="alert">
            <span>Peça excluída com sucesso!</span>
        </div>

    <?php } ?>


    <div class="container mt-3">
        <!-- Botão Modal Cadastro - Inicio -->
        <div id="secondary-header">
            <h2 class="mt-4 mx-4 my-4">Suas Peças</h2>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ModalCadastrar">
                Cadastrar Peças
            </button>
        </div>

        <!-- Modal Cadastro -->
        <div class="modal fade" id="ModalCadastrar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Cadastro de Categorias</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <form action="oppecas.php?acao=cadastrar" method="post" enctype="multipart/form-data">

                            <div class="mb-3">
                                <label class="form-label">Nome da Peça</label>
                                <input type="text" class="form-control" placeholder="Digite o nome da peça" name="txt_peca" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Selecione a Categoria</label>
                                <select class="form-select" name="txt_categoria">
                                    <?php

                                    $showcategoria = $db->query('SELECT * FROM categorias ORDER BY nome');
                                    while ($linhacategoria = $showcategoria->fetch(PDO::FETCH_ASSOC)) {
                                    ?>

                                        <option value="<?php echo $linhacategoria['id']; ?>"><?php echo $linhacategoria['nome']; ?></option>

                                    <?php } ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Selecione a Quantidade</label>
                                <br>
                                <input type="number" name="txt_quantidade" placeholder="Digite uma quantidade" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Marca da Peça</label>
                                <input type="text" name="txt_marca" placeholder="Digite a marca da peça" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Foto</label>
                                <input class="form-control" type="file" name="file_foto" required>
                            </div>


                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Cadastrar Nova Peça</button>
                            </div>
                        </form>

                    </div>

                </div>
            </div>
        </div>


        <!-- Listagem - Inicio -->

        <div class="container-cards">

            <?php
            $lista = $db->query('SELECT p.*, c.nome FROM pecas p JOIN categorias c ON p.idcategoria = c.id ORDER BY nomepeca ASC;');

            $dados = $lista->fetchAll(PDO::FETCH_ASSOC);

            foreach ($dados as $linha) {
            ?>

                <div class="card">

                    <img src="./img/pecas-img/<?php echo $linha['fotopeca']; ?>" draggable="false">

                    <div class="info">
                        <h3><?php echo $linha['nomepeca']; ?></h3>

                        <div class="tags">
                            <span class="categoria">
                                <?php echo $linha['nome']; ?>
                            </span>
                            <span class="categoria">
                                Marca: <?php echo $linha['marcapeca']; ?>
                            </span>
                        </div>
                        <div class="quantidade">
                            <span>
                                Quantidade: <?php echo $linha['quantidade'] ?>
                            </span>
                        </div>
                    </div>

                    <div class="acoes">

                        <button type="button" data-bs-toggle="modal" data-bs-target="#ModalEditar<?php echo $linha['idpeca']; ?>">
                            Editar
                        </button>

                        <button type="button" data-bs-toggle="modal" data-bs-target="#ModalExcluir<?php echo $linha['idpeca']; ?>">
                            Excluir
                        </button>

                    </div>

                </div>

                <!-- Modal Excluir Inicio -->
                <div class="modal fade" id="ModalExcluir<?php echo $linha['idpeca']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Deseja excluir a peça?</h1> <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body mx-auto"> <a href="oppecas.php?acao=excluir&id=<?php echo $linha['idpeca']; ?>&foto=<?php echo $linha['fotopeca']; ?>" class="btn btn-danger">Sim</a> <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">Não</button> </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Excluir Fim -->

                <!-- Modal Editar Inicio -->
                <div class="modal fade" id="ModalEditar<?php echo $linha['idpeca']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Edição de Peças</h1> <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="oppecas.php?acao=editar&id=<?php echo $linha['idpeca'] ?>&foto=<?php echo $linha['fotopeca'] ?>&quantidade=<?php echo $linha['quantidade']; ?>" method="post" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label class="form-label">Nome da Peça</label>
                                        <input type="text" class="form-control" value="<?php echo $linha['nomepeca']; ?>" name="txt_peca" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="form-label">Selecione a Categoria da Peça</label>
                                        <select class="form-select" name="txt_categoria">
                                            <?php
                                            $showcategoria = $db->query('SELECT * FROM categorias ORDER BY nome');
                                            while ($linhacategoria = $showcategoria->fetch(PDO::FETCH_ASSOC)) {
                                            ?>
                                                <option value="<?php echo $linhacategoria['id']; ?>" <?php if ($linhacategoria['id'] == $linha['idcategoria']) echo 'selected'; ?>>
                                                    <?php echo $linhacategoria['nome']; ?>
                                                </option>

                                            <?php } ?>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Marca da Peça</label>
                                        <input type="text" name="txt_marca" placeholder="Digite a marca da peça" class="form-control" value="<?php echo $linha['marcapeca']; ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Selecione a Quantidade</label>
                                        <br>
                                        <input type="number" name="txt_quantidade" value="<?php echo $linha['quantidade'] ?>" class="form-control" required>
                                    </div>


                                    <div class="mb-3"> <label class="form-label">Foto</label> <input class="form-control" type="file" name="file_foto"> </div>
                                    <div class="modal-footer"> <button type="submit" class="btn btn-primary">Editar Categoria</button> </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div> <!-- Modal Editar Fim -->

            <?php } ?>

            <?php if(count($dados) == 0){ ?>

                <div class="container-warn">
                    <p class="warning-zero-pecas">Você não tem nenhuma peça cadastrada!</p>
                </div>

            <?php } ?>

        </div>



        <!-- Listagem - FIM -->

    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <script>
        // Oculta alertas automaticamente após 5s (com verificação para evitar erro quando não existem)
        ['card-edit-sucess', 'card-cadastro-sucess', 'card-excluido-sucess'].forEach(id => {
            const el = document.getElementById(id);
            if (el) setTimeout(() => el.style.display = 'none', 5000);
        });
    </script>
</body>

</html>