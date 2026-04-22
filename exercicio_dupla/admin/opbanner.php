<?php
require 'config.php';

$titulo = isset($_POST['titulo']) ? trim($_POST['titulo']) : '';

if ($_FILES['file_foto']['size'] != 0) {
    $foto = $_FILES['file_foto']['name'];
    $foto = str_replace(' ', '', $foto);
    $foto_temp = $_FILES['file_foto']['tmp_name'];
    $destino = "img/$foto";
}

// Cadastrar
if (isset($_GET['acao']) && $_GET['acao'] == 'cadastrar') {
    if (move_uploaded_file($foto_temp, $destino)) {
        $insert = $db->prepare("INSERT INTO banners (titulo, imagem) VALUES (?, ?)");
        $insert->bindValue(1, $titulo ?: null);
        $insert->bindValue(2, $foto);
        $insert->execute();
        header("Location: pgbanner.php");
    }
}

// Excluir
if (isset($_GET['acao']) && $_GET['acao'] == 'excluir') {
    $id   = (int) $_GET['id'];
    $foto = $_GET['foto'];

    $del = $db->prepare('DELETE FROM banners WHERE id = ?');
    $del->bindValue(1, $id);
    $del->execute();

    $caminho = "./img/$foto";
    if (file_exists($caminho)) {
        unlink($caminho);
    }

    header('Location: pgbanner.php');
}

// Editar
if (isset($_GET['acao']) && $_GET['acao'] == 'editar') {
    $id     = (int) $_GET['id'];
    $fotodb = $_GET['foto'];

    if ($_FILES['file_foto']['size'] == 0) {
        // Só atualiza o título, mantém a imagem
        $edit = $db->prepare("UPDATE banners SET titulo = ? WHERE id = ?");
        $edit->bindValue(1, $titulo ?: null);
        $edit->bindValue(2, $id);
        $edit->execute();
    } else {
        $caminho = "./img/$fotodb";
        if (file_exists($caminho)) {
            unlink($caminho);
        }
        if (move_uploaded_file($foto_temp, $destino)) {
            $edit = $db->prepare("UPDATE banners SET titulo = ?, imagem = ? WHERE id = ?");
            $edit->bindValue(1, $titulo ?: null);
            $edit->bindValue(2, $foto);
            $edit->bindValue(3, $id);
            $edit->execute();
        }
    }

    header("Location: pgbanner.php");
}
