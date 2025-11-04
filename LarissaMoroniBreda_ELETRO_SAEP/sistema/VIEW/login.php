<?php 
session_start();

if (isset($_GET['logout'])) {
    session_destroy();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">       
    <title>Login - Sistema de Estoque</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9fafc;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .login-box {
            width: 340px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            padding: 25px 30px;
        }

        h1 {
            text-align: center;
            color: #333;
            font-size: 20px;
            margin-bottom: 18px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        label {
            font-size: 14px;
            color: #333;
            font-weight: 500;
            margin-bottom: 2px;
        }

        input[type="email"],
        input[type="password"] {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
            outline: none;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #1e88e5;
        }

        input[type="submit"] {
            background-color: #1e88e5;
            color: #fff;
            border: none;
            border-radius: 4px;
            padding: 9px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 5px;
        }

        input[type="submit"]:hover {
            background-color: #1565c0;
        }

        .alerta {
            text-align: center;
            color: #e53935;
            font-size: 14px;
            margin-top: 10px;
            font-weight: 500;
        }

        @media (max-width: 480px) {
            .login-box {
                width: 90%;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h1>Login - Sistema de Estoque</h1>

        <form action="../controller/controller_usuario.php" method="POST">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Digite seu email..." required>

            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" placeholder="Digite sua senha..." required>

            <input type="submit" value="Entrar">
        </form>

        <?php
        if (isset($_SESSION['erro_login'])) {
            echo "<p class='alerta'>" . htmlspecialchars($_SESSION['erro_login']) . "</p>";
            unset($_SESSION['erro_login']);
        }
        ?>
    </div>
</body>
</html>
