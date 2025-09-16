<?php
session_start();

if (!isset($_SESSION["conectado"]) || $_SESSION["conectado"] != true) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar turmas</title>
</head>

<body>
    <h3>
        Bem-vindo,
        <?php
        echo $_SESSION["nome_professor"];
        ?>
    </h3>

    <br>
    <br>

    <h2>Cadastrar turma:</h2>
    <br>
    <br>

    <form action="inserir_turma.php" method="POST">
        <label>Nome:</label>
        <input type="text" name="nomeTurma">

        <input type="submit" value="Inserir">
    </form>
</body>

</html>