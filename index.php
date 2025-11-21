<?php
$_nome = isset($_POST["nome"]) ?
    $_POST["nome"] : "Sem definicao";

if (isset($_POST["email"])) {
    $_email = $_POST["email"];
} else {
    $_email = "Sem definicao";
    echo "nome " . $_nome . "<br>";
    echo "email : " . $_email . "<br>";
}



?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Login - PHP</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <style>
        body {
            padding: 0;
            margin: 0;
            background-image: url('https://siecon.com.br/wp-content/uploads/2022/09/img_heca.jpg');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            overflow-x: hidden;
            font-family: Arial, Helvetica, sans-serif;
        }

        * {
            padding: 0;
            margin: 0;
            position: relative;
            top: 25%;
            --primary-color1: #191970;
            --primary-color2: #ffffff;
        }

        .container {
            background-color: #483D8B;
            max-width: 340px;
            height: 56vh;
            border-radius: 16px;
            position: relative;
            left: 38%;
            top: -40px;
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            position: relative;
            top: 29px;
        }

        form {
            text-align: center;
            display: flex;
            flex-direction: column;
        }

        label {
            position: relative;
            text-align: left;
            left: 14%;
            top: -56px;
        }

        input {
            max-width: 260px;
            width: 250px;
            margin: 0 auto;
            display: block;
            height: 4vh;
            border-radius: 13px;
            margin-bottom: 11px;
            position: relative;
            top: -50px;
        }

        .inputcadastro {
            cursor: pointer;
            margin-top: 7px;
            height: 5vh;
            background-color: var(--primary-color1);
            color: var(--primary-color2);
            border: none;
        }
    </style>

    <div class="container">
        <h1>Tela de Login</h1>


        <form action="index.php" method="post">
            <label for="nome">Nome Completo</label>
            <input type="text" name="nome" id="nome" />

            <label for="email">Email</label>
            <input type="text" name="email" id="email" />

            <input type="submit" value="Enviar Cadastro" class="inputcadastro" />
        </form>

    </div>

</body>

</html>