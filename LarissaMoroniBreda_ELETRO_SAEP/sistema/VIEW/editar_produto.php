<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "./../controller/controller_produto.php";

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">       
    <title>Editar Produto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            padding: 40px;
            color: #333;
        }
        h1 {
            text-align: center;
            color: #004aad;
        }
        form {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.15);
        }
        label {
            font-weight: bold;
        }
        input[type="text"],
        input[type="number"],
        input[type="date"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        input[type="submit"], button {
            background-color: #004aad;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover, button:hover {
            background-color: #00357a;
        }
        .voltar {
            display: block;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <h1>Editar Produto</h1>

    <form action="" method="POST">
        <label>Nome:</label>
        <input type="text" name="pdt_nome" value="<?php echo $produto_editar['PDT_NOME']; ?>" required>

        <label>Marca:</label>
        <input type="text" name="pdt_marca" value="<?php echo $produto_editar['PDT_MARCA']; ?>" required>

        <label>Fornecedor:</label>
        <input type="text" name="pdt_fornecedor" value="<?php echo $produto_editar['PDT_FORNECEDOR']; ?>" required>

        <label>Categoria:</label>
        <input type="text" name="pdt_categoria" value="<?php echo $produto_editar['PDT_CATEGORIA']; ?>" required>

        <label>Potência (W):</label>
        <input type="number" step="0.01" name="pdt_potencia" value="<?php echo $produto_editar['PDT_POTENCIA']; ?>" required>

        <label>Consumo Energético (kWh):</label>
        <input type="number" step="0.01" name="pdt_consumo_energetico" value="<?php echo $produto_editar['PDT_CONSUMO_ENERGETICO']; ?>" required>

        <label>Garantia (meses):</label>
        <input type="number" name="pdt_garantia" value="<?php echo $produto_editar['PDT_GARANTIA']; ?>" required>

        <label>Prioridade de Reposição:</label>
        <input type="text" name="pdt_prio_reposicao" value="<?php echo $produto_editar['PDT_PRIORIDADE_REPOSICAO']; ?>" required>

        <input type="submit" name="editar_produto" value="Salvar Alterações">
    </form>

    <div class="voltar">
        <a href="listar_produto.php"><button>Voltar</button></a>
    </div>
</body>
</html>
