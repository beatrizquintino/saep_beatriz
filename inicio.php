<?php
session_start();

if (!isste($_SESSION["conectado"])|| $_SESSION["conectado"] != true) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=10.">
    <title>Document</title>
</head>

<body>
    <h3> Bem vindo, 
        <?php
        echo $_SESSION["nome_professor"];
        ?>
    </h3>

    <a href="sair.php">
        <input type="buton" value="sair" event="sair.php">
    </a>

    <br>

    <button type="submit">Cadastrar turma</button>


    listar turma
</body>

</html>