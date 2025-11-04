<?php
session_start();
require_once "./../controller/controller_produto.php"; 

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

$produto = new Produto();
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
    <title>Gestão de Estoque - Eletrodomésticos</title>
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

        form {
            text-align: center;
            margin: 20px 0;
        }

        input[type="search"], input[type="number"], input[type="date"], select {
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input[type="submit"], button {
            padding: 8px 14px;
            border: none;
            border-radius: 4px;
            background-color: #1e88e5;
            color: #fff;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="submit"]:hover, button:hover {
            background-color: #1565c0;
        }

        .tabela-container {
            width: 95%;
            max-width: 1200px;
            margin: 0 auto;
            overflow-x: auto; /* Permite rolagem horizontal se necessário */
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        table {
            width: 80%;
            border-collapse: collapse;
            min-width: 900px; /* Evita quebrar o layout */
        }

        th, td {
            padding:3px;
            border: 1px solid #e0e0e0;
            text-align: center;
            font-size: 14px;
        }

        th {
            background-color: #f2f4f8;
            font-weight: 600;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #eef3f9;
        }

        .voltar {
            text-align: center;
            margin: 30px 0;
        }

        @media (max-width: 768px) {
            th, td {
                padding: 8px;
                font-size: 13px;
            }

            input[type="number"], input[type="date"], select {
                width: 100px;
            }

            input[type="search"] {
                width: 60%;
            }
        }
    </style>
</head>
<body>
    <h1>Gestão de Estoque - Eletrodomésticos</h1>

    <form method="POST">
        <input type="search" id="pesquisar" name="pesquisar" placeholder="Pesquisar produto...">
        <input type="submit" id="botao_pesquisar" name="botao_pesquisar" value="Filtrar">
    </form>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Marca</th>
            <th>Fornecedor</th>
            <th>Categoria</th>
            <th>Potência (W)</th>
            <th>Consumo Energético (kWh)</th>
            <th>Garantia</th>
            <th>Prioridade de Reposição</th>
            <th>Quantidade em Estoque</th>
            <th>Ação</th>
            <th>Quantidade</th>
            <th>Data da Movimentação</th>
            <th>Atualizar Estoque</th>
        </tr>

        <?php
        if (!empty($resultados)) {
            foreach($resultados as $r) {
                echo "<form method='POST' action='./../controller/controller_estoque.php'>";
                echo "<tr>";  
                echo "<td><input type='number' name='produto_id' id='produto_id' value='".$r["PDT_ID"]."' readonly></td>";
                echo "<td>".$r["PDT_NOME"]."</td>";
                echo "<td>".$r["PDT_MARCA"]."</td>";
                echo "<td>".$r["PDT_FORNECEDOR"]."</td>";
                echo "<td>".$r["PDT_CATEGORIA"]."</td>";
                echo "<td>".$r["PDT_POTENCIA"]."</td>";
                echo "<td>".$r["PDT_CONSUMO_ENERGETICO"]."</td>";
                echo "<td>".$r["PDT_GARANTIA"]."</td>";
                echo "<td>".$r["PDT_PRIORIDADE_REPOSICAO"]."</td>";
                echo "<td><input type='number' name='estoque_qtd' id='estoque_qtd' value='".$r["ESTOQUE_QTD"]."' readonly></td>";
                echo "<td>
                        <select id='acao_estoque' name='acao_estoque' required>
                            <option value=''>Selecione...</option>
                            <option value='entrada'>Entrada</option>
                            <option value='saida'>Saída</option>
                        </select>
                      </td>";
                echo "<td><input type='number' id='qtd_aumentar_diminuir' name='qtd_aumentar_diminuir' min='0' required></td>";
                echo "<td><input type='date' id='data_movimento' name='data_movimento' required></td>";
                echo "<td><input type='submit' id='botao_atualizar' name='botao_atualizar' value='Atualizar Estoque'></td>";
                echo "</tr>";    
                echo "</form>";                        
            }
        } else {
            echo "<tr><th colspan='13'>Nenhum produto encontrado!</th></tr>";
        }
        ?>
    </table>

    <br><br>
    <div style="text-align:center;">
        <a href="inicial.php"><button type="button">Voltar</button></a>
    </div>
</body>
</html>
