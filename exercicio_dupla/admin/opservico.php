<?php
require './config.php';

if (!empty($_POST['txt_servico'])) {
    $nome = $_POST['txt_servico'];
    $foto = $_FILES['file_foto']['name'];
    $foto = str_replace(" ", "", $foto);
    
    $foto_temp  = $_FILES['file_foto']['tmp_name'];
    $destino = "./img/$foto";
    // echo "Cardapio $cardapio <br> Foto $foto";
    }
    
// Cadastrar
if (isset($_GET['acao']) && $_GET['acao'] == 'cadastrar') {
    if (move_uploaded_file($foto_temp, $destino)) {
        $insert = $db->prepare("INSERT INTO servicos (nomeservico, fotoservico) VALUES (?, ?)");
        $insert->bindValue(1, $nome);
        $insert->bindValue(2, $foto);
        $insert->execute();

        header("Location: pgservico.php?msg=cadastrado");
    }
}

// Excluir
if (isset($_GET['acao']) && $_GET['acao'] == 'excluir') {
    // echo 'Cardapio excluido ID: '. $_GET['id'] .'<br>';
    // echo 'Foto excluida: '.$_GET['foto'];


    $nome = $_POST['txt_servico'];
    $id = $_GET['id'];
    $foto = $_GET['foto'];

    $del = $db->prepare('DELETE FROM servicos WHERE idservico = ?');
    $del->bindValue(1, $id);
    $del->execute();

    unlink("./img/$foto");

    header('Location: pgservico.php');
}

// Editar
if (isset($_GET['acao']) && $_GET['acao'] == 'editar') {

    $nome = $_POST['txt_servico'];
    $id = $_GET['id'];
    $fotodb = $_GET['foto'];

    if ($_FILES['file_foto']['size'] == 0) {
        // echo 'Sem foto';
        $edit = $db->prepare('UPDATE servicos SET nomeservico = ? WHERE idservico = ?');
        $edit->bindValue(1, $nome);
        $edit->bindValue(2, $id);
        $edit->execute();

        header('Location: pgservico.php?msg=sucesso');
    } else {
        // echo 'Tem foto';
        unlink("./img/$fotodb");

        if (move_uploaded_file($foto_temp, $destino)) {
            $edit = $db->prepare("UPDATE servicos SET nomeservico = ?, fotoservico = ? WHERE idservico = ?");
            $edit->bindValue(1, $nome);
            $edit->bindValue(2, $foto);
            $edit->bindValue(3, $id);
            $edit->execute();

            header("Location: pgservico.php?msg=sucesso");
        }
    }
}