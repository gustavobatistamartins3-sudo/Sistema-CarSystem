<?php
require './config.php';

$foto      = null;
$foto_temp = null;
$destino   = null;

// Processa upload se houver arquivo
if (!empty($_FILES['file_foto']['name'])) {
    $foto      = str_replace(' ', '', $_FILES['file_foto']['name']);
    $foto_temp = $_FILES['file_foto']['tmp_name'];
    $destino   = "./img/pecas-img/$foto"; // CORRETO: subpasta pecas-img
}

$nome      = trim($_POST['txt_peca']      ?? '');
$nomemarca = trim($_POST['txt_marca']     ?? '');
$categoria = $_POST['txt_categoria']      ?? null;
$quantidade= $_POST['txt_quantidade']     ?? 0;

// Cadastrar
if (isset($_GET['acao']) && $_GET['acao'] == 'cadastrar') {
    if ($foto && move_uploaded_file($foto_temp, $destino)) {
        $insert = $db->prepare("INSERT INTO pecas (nomepeca, marcapeca, idcategoria, quantidade, fotopeca) VALUES (?, ?, ?, ?, ?)");
        $insert->bindValue(1, $nome);
        $insert->bindValue(2, $nomemarca);
        $insert->bindValue(3, $categoria);
        $insert->bindValue(4, $quantidade);
        $insert->bindValue(5, $foto);
        $insert->execute();
        header("Location: pgpecas.php?msg=cadastrado");
        exit;
    }
}

// Excluir
if (isset($_GET['acao']) && $_GET['acao'] == 'excluir') {
    $id      = (int) $_GET['id'];
    $fotodel = $_GET['foto'];

    $del = $db->prepare('DELETE FROM pecas WHERE idpeca = ?');
    $del->bindValue(1, $id);
    $del->execute();

    // CORRETO: apaga da subpasta pecas-img
    $caminho = "./img/pecas-img/$fotodel";
    if (file_exists($caminho)) {
        unlink($caminho);
    }

    header('Location: pgpecas.php?msg=excluido');
    exit;
}

// Editar
if (isset($_GET['acao']) && $_GET['acao'] == 'editar') {
    $id     = (int) $_GET['id'];
    $fotodb = $_GET['foto'];

    if (empty($_FILES['file_foto']['name'])) {
        // Sem nova foto: atualiza só os campos de texto
        $edit = $db->prepare('UPDATE pecas SET nomepeca = ?, idcategoria = ?, marcapeca = ?, quantidade = ? WHERE idpeca = ?');
        $edit->bindValue(1, $nome);
        $edit->bindValue(2, $categoria);
        $edit->bindValue(3, $nomemarca);
        $edit->bindValue(4, $quantidade);
        $edit->bindValue(5, $id);
        $edit->execute();
        header('Location: pgpecas.php?msg=sucesso');
        exit;
    } else {
        // Com nova foto: remove a antiga do caminho correto e salva a nova
        $caminho_antigo = "./img/pecas-img/$fotodb"; // CORRETO
        if (file_exists($caminho_antigo)) {
            unlink($caminho_antigo);
        }

        if (move_uploaded_file($foto_temp, $destino)) {
            $edit = $db->prepare("UPDATE pecas SET nomepeca = ?, idcategoria = ?, marcapeca = ?, quantidade = ?, fotopeca = ? WHERE idpeca = ?");
            $edit->bindValue(1, $nome);
            $edit->bindValue(2, $categoria);
            $edit->bindValue(3, $nomemarca);
            $edit->bindValue(4, $quantidade);
            $edit->bindValue(5, $foto);
            $edit->bindValue(6, $id);
            $edit->execute();
            header("Location: pgpecas.php?msg=sucesso");
            exit;
        }
    }
}
