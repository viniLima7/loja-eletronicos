<?php

require 'config.php';

$produtos = $conexao->query('SELECT * FROM produtos');

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loja de Eletronicos - Produtos</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>Produtos - Loja de Eletronicos</h1>

        <table>
            <tr>
                <th>Nome</th>
                <th>Categoria</th>
                <th>Preco</th>
                <th>Estoque</th>
                <th>Acoes</th>
            </tr>

            <?php while ($produto = $produtos->fetch_assoc()) {?>
                <tr>
                    <td><?php $produto['id']?></td>
                    <td><?php $produto['nome']?></td>
                    <td>R$ <?php $produto['categoria']?></td>
                    <td><?php $produto['preco']?></td>
                    <td><?php $produto['quantidade_estoque']?></td>
                    <td class="acoes">
                        <a class="botao azul" href="editar.php?id=<?php $produto['id']?>">Editar</a>

                        <a class="botao vermelho" href="excluir.php?id=<?php $produto['id']?>" onclick="return confirm('Deseja realmente excluir este produto?');"> Excluir</a>
                    </td>
                </tr>
            <?php
            } 
            ?>
        </table>
    </div>
</body>

</html>