<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Bem-vindo</title>
</head>

<body>
    <h1>
        <?php
        if (isset($_GET['nome'])) {
            $nome = $_GET['nome'];
            echo "Bem vindo(a), " . $nome . "!";
        }
        ?>
    </h1>
</body>

</html>