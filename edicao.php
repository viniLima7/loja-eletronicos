<?php

require 'config.php';

$stmt = $conexao->prepare('SELECT * FROM produtos WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();

$produto = $stmt->get_result()->fetch_assoc();

$stmt->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto - Loja de Eletronicos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Editar Produto</h1>

        <form method="POST" action="editar.php" class="formulario">
            <input type="hidden" name="id" value="<?php $produto['id'] ?>">

            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" value="<?php $produto['nome'] ?>" required>

            <label for="categoria">Categoria</label>
            <input type="text" id="categoria" name="categoria" value="<?php $produto['categoria'] ?>" required>

            <label for="preco">Preco</label>
            <input type="text" id="preco" name="preco" value="<?php $produto['preco'] ?>" required>

            <label for="quantidade_estoque">Quantidade em estoque</label>
            <input type="number" id="quantidade_estoque" name="quantidade_estoque" min="0"
                   value="<?php $produto['quantidade_estoque'] ?>" required>

            <div class="botoes">
                <button type="submit" class="botao azul" onclick="return confirm('Cofirmar as alterações?')">Salvar</button>
                <a href="index.php" class="botao cinza">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>