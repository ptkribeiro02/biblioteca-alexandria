<?php
    include("conexao.php");

    $consulta_todo = "SELECT * FROM livros";
    $resultado2 = $conexao->query($consulta_todo);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Todos os Livros</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Todos os Livros Cadastrados</h2>

    <?php if ($resultado2->num_rows > 0): ?>
        <table class="tabela-livros">
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Ano de Publicação</th>
                <th>Gênero</th>
            </tr>
            <?php while($linha = $resultado2->fetch_assoc()): ?>
                <tr>
                    <td><?= $linha["id"] ?></td>
                    <td><?= $linha["titulo"] ?></td>
                    <td><?= $linha["autor"] ?></td>
                    <td><?= $linha["ano_publicacao"] ?></td>
                    <td><?= $linha["genero"] ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Nenhum livro encontrado.</p>
    <?php endif; ?>

        
    
        
        

    <div class="botoes">
        <a href="#" class="btn-alterar">Alterar</a>
        <a href="#" class="btn-excluir">Excluir</a>
    </div>
    <br><br>
    <a href="consultarlivros.html" class="btn-voltar"> Voltar à busca</a>

        
        <a href="index.html" class="btn-inicio">🏠 Ir para o Início</a>

    


</body>
</html>
