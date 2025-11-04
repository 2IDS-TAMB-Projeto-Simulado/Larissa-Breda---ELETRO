<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">       
    <title>Cadastro de Produtos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f8f8;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        form {
            background-color: #fff;
            max-width: 600px;
            margin: 0 auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        label {
            font-weight: bold;
            color: #444;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        input[type=submit], button {
            background-color: #007BFF;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type=submit]:hover, button:hover {
            background-color: #0056b3;
        }
        a button {
            background-color: #6c757d;
        }
        a button:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <h1>Cadastro de Produtos</h1>

    <form action="./../controller/controller_produto.php" method="POST">
        <label>Nome do Produto:</label>
        <input type="text" id="pdt_nome" name="pdt_nome" placeholder="Ex: Geladeira Frost Free" required>

        <label>Marca:</label>
        <input type="text" id="pdt_marca" name="pdt_marca" placeholder="Ex: Brastemp, Samsung..." required>

        <label>Fornecedor:</label>
        <input type="text" id="pdt_fornecedor" name="pdt_fornecedor" placeholder="Nome do fornecedor..." required>

        <label>Categoria:</label>
        <input type="text" id="pdt_categoria" name="pdt_categoria" placeholder="Ex: Geladeira, Micro-ondas, TV..." required>

        <label>Potência (em Watts):</label>
        <input type="number" id="pdt_potencia" name="pdt_potencia" step="0.01" placeholder="Ex: 1500" required>

        <label>Consumo Energético (kWh/mês):</label>
        <input type="number" id="pdt_consumo_energetico" name="pdt_consumo_energetico" step="0.01" placeholder="Ex: 30" required>

        <label>Garantia (em meses):</label>
        <input type="number" id="pdt_garantia" name="pdt_garantia" placeholder="Ex: 12" required>

        <label>Prioridade de Reposição:</label>
        <select id="pdt_prio_reposicao" name="pdt_prio_reposicao" required>
            <option value="">Selecione...</option>
            <option value="Alta">Alta</option>
            <option value="Média">Média</option>
            <option value="Baixa">Baixa</option>
        </select>

        <input type="submit" id="cadastrar_produto" name="cadastrar_produto" value="Cadastrar">
    </form>

    <br>
    <div style="text-align:center;">
        <a href="inicial.php"><button>Voltar</button></a>
    </div>
</body>
</html>
