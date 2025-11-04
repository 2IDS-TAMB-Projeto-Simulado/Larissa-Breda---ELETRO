<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario'])) {
    // Se não estiver logado, redireciona para o login com aviso
    $_SESSION['erro_login'] = "Você precisa fazer login para acessar o sistema!";
    header("Location: login.php");
    exit();
}

// Dados do usuário logado
$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Página Inicial - Sistema de Estoque</title>
      <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9fafc;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-top: 20px;
        }

        h3 {
            text-align: center;
            color: #333;
        }

        .menu-container {
            width: 90%;
            max-width: 600px;
            margin: 40px auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            padding: 25px;
        }

        hr {
            border: none;
            height: 1px;
            background-color: #e0e0e0;
            margin: 20px 0;
        }

        ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        li {
            margin: 0;
        }

        a {
            display: inline-block;
            text-decoration: none;
            background-color: #1e88e5;
            color: white;
            padding: 10px 18px;
            border-radius: 4px;
            transition: 0.3s;
            font-weight: 500;
        }

        a:hover {
            background-color: #1565c0;
        }

        .logout {
            background-color: #e53935;
        }

        .logout:hover {
            background-color: #c62828;
        }

        @media (max-width: 600px) {
            ul {
                flex-direction: column;
                align-items: center;
            }

            a {
                width: 80%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <h1>Bem-vindo(a), <?php echo htmlspecialchars($usuario['USU_NOME']); ?>!</h1>

    <hr>

    <h3>Menu de Navegação</h3>
    <ul>
        <li><a href="gestao_estoque.php">Gestão de Estoque</a></li>
        <li><a href="./listar_produto.php">Lista de Produtos</a></li>
        <li><a href="?logout=true">Sair</a></li>
    </ul>

    <?php
    // Logout
    if (isset($_GET['logout'])) {
        session_destroy();
        header("Location: login.php?logout=true");
        exit();
    }
    ?>
</body>
</html>
