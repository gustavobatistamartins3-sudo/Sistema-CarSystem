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
            <span>Serviço atualizado com sucesso!</span>
        </div>

    <?php } ?>

    <?php

    if (isset($_GET['msg']) && $_GET['msg'] == 'cadastrado') {

    ?>
        <div class="alert alert-success card-cadastro-sucess" id="card-cadastro-sucess" role="alert">
            <span>Lista de serviços atualizado com sucesso!</span>
        </div>

    <?php } ?>

    <div class="container mt-3">
        <!-- Botão Modal Cadastro - Inicio -->
        <div id="secondary-header">
            <h2>Seus Serviços</h2>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ModalCadastrar">
                Cadastrar Serviço
            </button>
        </div>

        <!-- Modal Cadastro -->
        <div class="modal fade" id="ModalCadastrar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Cadastro de Serviços</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <form action="opservico.php?acao=cadastrar" method="post" enctype="multipart/form-data">

                            <div class="mb-3">
                                <label class="form-label">Nome do Serviço</label>
                                <input type="text" class="form-control" placeholder="Digite o nome da peça" name="txt_servico" required>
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
            $lista = $db->query('SELECT * FROM servicos');

            while ($linha = $lista->fetch(PDO::FETCH_ASSOC)) {
            ?>

                <div class="card">

                    <img src="./img/<?php echo $linha['fotoservico'] ?>" draggable="false">

                    <div class="info">
                        <h3><?php echo $linha['nomeservico']; ?></h3>

                        <div class="tags">
                            <span class="categoria">
                                ID: 
                                <?php echo $linha['idservico']; ?>
                            </span>
                        </div>
                    </div>

                    <div class="acoes">

                        <button type="button" data-bs-toggle="modal" data-bs-target="#ModalEditar<?php echo $linha['idservico']; ?>">
                            Editar
                        </button>

                        <button type="button" data-bs-toggle="modal" data-bs-target="#ModalExcluir<?php echo $linha['idservico']; ?>">
                            Excluir
                        </button>

                    </div>

                </div>

                <!-- Modal Excluir Inicio -->
                <div class="modal fade" id="ModalExcluir<?php echo $linha['idservico']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Deseja excluir este serviço?</h1> 
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body mx-auto"> 
                                <a href="opservico.php?acao=excluir&id=<?php echo $linha['idservico']; ?>&foto=<?php echo $linha['fotoservico']; ?>" class="btn btn-danger">Sim</a> 
                                <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">Não</button> </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Excluir Fim -->

                <!-- Modal Editar Inicio -->
                <div class="modal fade" id="ModalEditar<?php echo $linha['idservico']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Edição de Serviços</h1> <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="opservico.php?acao=editar&id=<?php echo $linha['idservico'] ?>&foto=<?php echo $linha['fotoservico'] ?>" method="post" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label class="form-label">Nome do Serviço</label>
                                        <input type="text" class="form-control" value="<?php echo $linha['nomeservico']; ?>" name="txt_servico" required>
                                    </div>

                                    <div class="mb-3"> <label class="form-label">Foto</label> <input class="form-control" type="file" name="file_foto"> </div>
                                    <div class="modal-footer"> <button type="submit" class="btn btn-primary">Editar Serviço</button> </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div> <!-- Modal Editar Fim -->

            <?php } ?>

        </div>



        <!-- Listagem - FIM -->

    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <script>
        let cardCadastroSucess = document.querySelector('#card-cadastro-sucess');
        let cardEditSucess = document.querySelector('#card-edit-sucess');

        setTimeout(() => {
            cardEditSucess.style.display = 'none'
        }, 5000);

        setTimeout(() => {
            cardCadastroSucess.style.display = 'none'
        }, 5000);
    </script>
</body>

</html>