<?php
    include("conexao.php");

    // Recebe o termo buscado
    $consulta = $_POST["genero"] ?? "";

    // Escapa o termo de busca para evitar SQL Injection
    $consulta_segura = $conexao->real_escape_string($consulta);

    // Monta a consulta SQL
    $sql = "SELECT * FROM livros WHERE genero LIKE '%$consulta_segura%'";
    $resultado = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Livros genero</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Resultado da Consulta</h2>

    <?php if (empty($consulta)): ?>
        <p style="color: red; font-weight: bold;">Campo de busca vazio. Por favor, insira um título para buscar.</p>

    <?php elseif ($resultado && $resultado->num_rows > 0): ?>
        <table class="tabela-livros">
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Ano de Publicação</th>
                <th>Gênero</th>
            </tr>
            <?php while ($linha = $resultado->fetch_assoc()): ?>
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
        <p>Nenhum livro encontrado com o título "<strong><?= htmlspecialchars($consulta) ?></strong>".</p>
    <?php endif; ?>

    <br><br>
    <a href="consultarlivros.html" class="btn-voltar"> Voltar à busca</a>

        <br><br>
        <a href="index.html" class="btn-inicio">🏠 Ir para o Início</a>

</body>
</html>
