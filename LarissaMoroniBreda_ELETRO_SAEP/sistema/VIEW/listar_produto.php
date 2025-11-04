<?php
session_start();
require_once "./../controller/controller_produto.php"; 

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$produto = new Produto();

// Se o usuário pesquisou algo
if (isset($_POST['botao_pesquisar'])) {
    $resultados = $produto->filtrar_produto($_POST['pesquisar']);
} else {
    $resultados = $produto->listar_produtos();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">       
    <title>Lista de Produtos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f8f9fa;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        form {
            text-align: center;
            margin-bottom: 20px;
        }
        input[type="search"] {
            padding: 8px;
            width: 40%;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        input[type="submit"], button {
            padding: 8px 12px;
            margin-left: 4px;
            background-color: #007bff;
            border: none;
            border-radius: 6px;
            color: white;
            cursor: pointer;
        }
        input[type="submit"]:hover, button:hover {
            background-color: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            color: #333;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }
            th {
                display: none;
            }
            tr {
                margin-bottom: 15px;
                background-color: #fff;
                border-radius: 6px;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                padding: 10px;
            }
            td {
                border: none;
                display: flex;
                justify-content: space-between;
                padding: 8px;
            }
            td::before {
                content: attr(data-label);
                font-weight: bold;
                color: #333;
            }
        }
    </style>
</head>
<body>
    <h1>Lista de Produtos</h1>

    <form method="POST">
        <input type="search" id="pesquisar" name="pesquisar" placeholder="Pesquisar por nome, marca, categoria ou fornecedor...">
        <input type="submit" id="botao_pesquisar" name="botao_pesquisar" value="Filtrar">
    </form>
    
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Marca</th>
                <th>Fornecedor</th>
                <th>Categoria</th>
                <th>Potência</th>
                <th>Consumo Energético</th>
                <th>Garantia (meses)</th>
                <th>Prioridade de Reposição</th>
                <th>Qtd em Estoque</th>
                <th>Editar</th>
                <th>Excluir</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if (!empty($resultados)) {
            foreach ($resultados as $r) {
                echo "<tr>";
                echo "<td data-label='Nome'>".$r["PDT_NOME"]."</td>";
                echo "<td data-label='Marca'>".$r["PDT_MARCA"]."</td>";
                echo "<td data-label='Fornecedor'>".$r["PDT_FORNECEDOR"]."</td>";
                echo "<td data-label='Categoria'>".$r["PDT_CATEGORIA"]."</td>";
                echo "<td data-label='Potência'>".$r["PDT_POTENCIA"]."</td>";
                echo "<td data-label='Consumo Energético'>".$r["PDT_CONSUMO_ENERGETICO"]."</td>";
                echo "<td data-label='Garantia'>".$r["PDT_GARANTIA"]."</td>";
                echo "<td data-label='Prioridade de Reposição'>".$r["PDT_PRIORIDADE_REPOSICAO"]."</td>";
                echo "<td data-label='Qtd em Estoque'>".$r["ESTOQUE_QTD"]."</td>";
                echo "<td data-label='Editar'><a href='editar_produto.php?acao=editar_produto&id=".$r["PDT_ID"]."'>Editar</a></td>";
                echo "<td data-label='Excluir'><a href='./../controller/controller_produto.php?acao=excluir_produto&id=".$r["PDT_ID"]."' onclick=\"return confirm('Tem certeza que deseja excluir este produto?');\">Excluir</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='12' style='text-align:center;'>Nenhum produto cadastrado!</td></tr>";
        }
        ?>
        </tbody>
    </table>

    <br>
    <div style="text-align: center;">
        <a href="cadastro_produto.php"><button type="button">Cadastrar Novo Produto</button></a>
        <a href="inicial.php"><button type="button" style="background-color: #6c757d;">Voltar</button></a>
    </div>
</body>
</html>
