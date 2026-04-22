<?php
require 'config.php';

if (isset($_GET['acao']) && $_GET['acao'] == 'salvar') {

    $id        = (int) $_GET['id'];
    $nome      = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $telefone  = trim($_POST['telefone']);
    $email     = trim($_POST['email']);
    $endereco  = trim($_POST['endereco']);
    $instagram = trim($_POST['instagram']);
    $facebook  = trim($_POST['facebook']);

    $edit = $db->prepare("
        UPDATE sobre SET
            nome       = ?,
            descricao  = ?,
            telefone   = ?,
            email      = ?,
            endereco   = ?,
            instagram  = ?,
            facebook   = ?
        WHERE id = ?
    ");
    $edit->bindValue(1, $nome);
    $edit->bindValue(2, $descricao ?: null);
    $edit->bindValue(3, $telefone  ?: null);
    $edit->bindValue(4, $email     ?: null);
    $edit->bindValue(5, $endereco  ?: null);
    $edit->bindValue(6, $instagram ?: null);
    $edit->bindValue(7, $facebook  ?: null);
    $edit->bindValue(8, $id);
    $edit->execute();

    header('Location: pgsobre.php?salvo=1');
    exit;
}
