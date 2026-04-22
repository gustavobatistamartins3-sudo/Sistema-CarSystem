<?php
require 'config.php';
session_start();

$carrinho = $_SESSION['carrinho'] ?? [];
if (empty($carrinho) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: pecas.php');
    exit;
}

$nome      = trim($_POST['nome'] ?? '');
$email     = trim($_POST['email'] ?? '');
$telefone  = trim($_POST['telefone'] ?? '');
$pagamento = $_POST['pagamento'] ?? 'cartao';

if (!$nome || !$email) {
    header('Location: checkout.php');
    exit;
}

$total = array_sum(array_map(fn($i) => $i['preco'] * $i['quantidade'], $carrinho));

try {
    $pdo->beginTransaction();

    // Insere o pedido
    $stmt = $pdo->prepare("INSERT INTO pedidos (nome_cliente, email, telefone, total, status) VALUES (?, ?, ?, ?, 'pendente')");
    $stmt->execute([$nome, $email, $telefone, $total]);
    $idPedido = $pdo->lastInsertId();

    // Insere os itens
    $stmtItem = $pdo->prepare("INSERT INTO pedido_itens (id_pedido, id_peca, nome_peca, preco, quantidade) VALUES (?, ?, ?, ?, ?)");
    foreach ($carrinho as $item) {
        $stmtItem->execute([$idPedido, $item['id'], $item['nome'], $item['preco'], $item['quantidade']]);
        // Decrementa o estoque
        $pdo->prepare("UPDATE pecas SET quantidade = GREATEST(0, quantidade - ?) WHERE idpeca = ?")->execute([$item['quantidade'], $item['id']]);
    }

    $pdo->commit();

    // Limpa o carrinho
    $_SESSION['carrinho'] = [];
    $_SESSION['ultimo_pedido'] = [
        'id'        => $idPedido,
        'nome'      => $nome,
        'email'     => $email,
        'total'     => $total,
        'pagamento' => $pagamento,
    ];

    header('Location: pedido_concluido.php');
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    header('Location: checkout.php?erro=1');
    exit;
}
