<?php

require_once "verificarLogin.php";
require_once "ProdutoDAO.php";


// Cria um objeto da classe ProdutoDAO
$produto = new ProdutoDAO();

$informacoesProduto = $produto->listar();

// echo "<pre>";
// var_dump($informacoesProduto);
// echo"</pre>";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informações do produto</title>
</head>
<body>
    <h1>Olá, <?= $_SESSION["nome"] ?></h1>
    <br>
    <form action="sair.php" method="post">
        <button type="submit">Sair</button>
    </form>
    <hr>
    <h1>Produtos Cadastrados</h1>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Preço</th>
                <th>Quantidade</th>
                <th>Visualizar</th>
                <th>Editar</th>
                <th>Excluir</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            foreach($informacoesProduto as $produto){
            ?>
                <tr>
                    <td><?=$produto['id']?></td>
                    <td><?=$produto['nome']?></td>
                    <td><?=$produto['preco']?></td>
                    <td><?=$produto['quantidade']?></td>
                    <!-- Visualizar -->
                    <td><a href="visualizar.php?id=<?=$produto['id']?>"
                    >Visualizar</a></td>
                    <!-- Editar -->
                    <td><a href="editar.php?id=<?=$produto['id']?>">
                        Editar</a></td>
                    <!-- Exluir -->
                     <td>
                        <form action="excluir.php" method="post">
                            <input type="hidden" value="<?= $produto['id'] ?>" name="id">
                            <button type="submit">Excluir</button>             
                        </form>
                    </td>
                </tr>
            <?php
            }   
            ?>
        </tbody>
    </table>
    <br>
    <a href="cadastrar.php">Cadastrar novo produto</a>
    <br><br>
    <a href="cadastrarPedido.php">Cadastrar novo pedido</a>
</body>
</html>