<?php

require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$nome = $_POST['nome'];
$categoria = $_POST['categoria'];
$preco = $_POST['preco'];
$quantidade_estoque = $_POST['quantidade_estoque'];

$stmt = $conexao->prepare('INSERT INTO 
    produtos(nome, categoria, preco, quantidade_estoque)
VALUES
    (?, ?, ?, ?)

');
$stmt->bind_param('ssdi', $nome, $categoria, $preco, $quantidade_estoque);
$stmt->execute();

$stmt->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Produto - Loja de Eletronicos</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>Novo Produto</h1>

        <form method="POST" action="inserir.php" class="formulario">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" required>

            <label for="categoria">Categoria</label>
            <input type="text" id="categoria" name="categoria" required>

            <label for="preco">Preco</label>
            <input type="text" id="preco" name="preco" required>

            <label for="quantidade_estoque">Quantidade em estoque</label>
            <input type="number" id="quantidade_estoque" name="quantidade_estoque" min="0" required>

            <div class="botoes">
                <button type="submit" class="botao azul">Salvar</button>
                <a href="index.php" class="botao cinza">Cancelar</a>
            </div>
        </form>
    </div>
</body>

</html>