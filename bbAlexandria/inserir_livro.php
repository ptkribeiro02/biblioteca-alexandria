<?php

    include("conexao.php");
    // pegar dados do formulario
    $titulo = $_POST["titulo"];
    $autor = $_POST["autor"];
    $ano = $_POST["ano"];
    $genero = $_POST["genero"];

    // Preparar o comando SQL
    $sql = "INSERT INTO livros (titulo, autor, ano_publicacao,genero)
            VALUES (?,?,?,?)";

    // Usando prepared statement para segurança
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ssis", $titulo, $autor, $ano, $genero);

    if($stmt->execute()){
        echo "Livro inserido com sucesso!";
    } else {
        echo "Erro ao inserir livro: " . $stmt->error;
    }
    $stmt->close();
    $conexao->close();


?>