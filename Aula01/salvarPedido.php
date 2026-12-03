<?php
require_once "PedidoDAO.php";
$produtoId = $_POST['produto_id'];
$quantidade = $_POST['quantidade'];

if (!$produtoId || $quantidade < 0){
    exit ('campos não preenchidos!');
}

$pedidoDAO = new PedidoDAO();
$pedidoDAO->cadastrar($produtoId, $quantidade);

header("Location: cadastrarPedido.php");
exit;
?>