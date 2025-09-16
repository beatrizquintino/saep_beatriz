<?php
    require_once("bd.php");

    session_start();
    
    $nome = $_POST['nomeTurma'] ?? '';

    $stmt = $conn->prepare("INSERT INTO atividade (descricao, fk_professor) VALUES (?, ?)");

    if ($stmt) {
        $stmt->bind_param("si", $nome, $_SESSION['id_professor']);

        if ($stmt->execute()) {

            header("Location: inicio.php");
            exit;
        } else {
            echo"Erro ao inserir: " . $stmt->error;
        }

        $stmt->close();

    } else {
        echo "Erro na preparação do statement: ". $conn->error;
    }

    $conn->close();
?>