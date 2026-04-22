<?php
session_start();
header('Content-Type: application/json');

$acao = $_GET['acao'] ?? '';

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

if ($acao === 'adicionar') {
    $id    = (int)$_POST['id'];
    $nome  = trim($_POST['nome']);
    $preco = (float)$_POST['preco'];

    if ($id > 0 && $preco > 0) {
        if (isset($_SESSION['carrinho'][$id])) {
            $_SESSION['carrinho'][$id]['quantidade']++;
        } else {
            $_SESSION['carrinho'][$id] = [
                'id'         => $id,
                'nome'       => $nome,
                'preco'      => $preco,
                'quantidade' => 1,
            ];
        }
    }
}

if ($acao === 'remover') {
    $id = (int)$_POST['id'];
    unset($_SESSION['carrinho'][$id]);
}

if ($acao === 'atualizar') {
    $id  = (int)$_POST['id'];
    $qtd = (int)$_POST['quantidade'];
    if ($qtd <= 0) {
        unset($_SESSION['carrinho'][$id]);
    } elseif (isset($_SESSION['carrinho'][$id])) {
        $_SESSION['carrinho'][$id]['quantidade'] = $qtd;
    }
}

if ($acao === 'limpar') {
    $_SESSION['carrinho'] = [];
}

$total_itens = array_sum(array_column($_SESSION['carrinho'], 'quantidade'));
$total_valor = array_sum(array_map(fn($i) => $i['preco'] * $i['quantidade'], $_SESSION['carrinho']));

echo json_encode([
    'ok'          => true,
    'total_itens' => $total_itens,
    'total_valor' => number_format($total_valor, 2, ',', '.'),
    'carrinho'    => array_values($_SESSION['carrinho']),
]);
