<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "../model/model_produto.php";

// CADASTRAR PRODUTO
if (isset($_POST["cadastrar_produto"])) {
    $produto = new Produto();
    $resultado = $produto->cadastrar_produto(
        $_POST["pdt_nome"],
        $_POST["pdt_marca"],
        $_POST["pdt_fornecedor"],
        $_POST["pdt_categoria"],
        $_POST["pdt_potencia"],
        $_POST["pdt_consumo_energetico"],
        $_POST["pdt_garantia"],
        $_POST["pdt_prio_reposicao"],
        $_SESSION['usuario']["USU_ID"]
    );

    if ($resultado) {
        echo "<script>
                alert('Produto cadastrado com sucesso!');
                window.location.href='../VIEW/listar_produto.php';
              </script>";
    } else {
        echo "<script>
                alert('Erro ao cadastrar produto!');
                window.location.href='../VIEW/listar_produto.php';
              </script>";
    }
    exit();
}

// BUSCAR DADOS PARA EDITAR PRODUTO
else if (isset($_GET["acao"]) && $_GET["acao"] == "editar_produto") {
    $produto = new Produto();
    $resultados = $produto->buscar_produto_pelo_id($_GET["id"]);

    if (!empty($resultados)) {
        $produto_editar = $resultados;
    } else {
        echo "<script>
                alert('Produto não encontrado!');
                window.location.href='listar_produto.php';
              </script>";
        exit();
    }
}

// EDITAR PRODUTO
if (isset($_POST["editar_produto"])) {
    $produto = new Produto();
    $resultado = $produto->editar_produto(
        $_POST["pdt_nome"],
        $_POST["pdt_marca"],
        $_POST["pdt_fornecedor"],
        $_POST["pdt_categoria"],
        $_POST["pdt_potencia"],
        $_POST["pdt_consumo_energetico"],
        $_POST["pdt_garantia"],
        $_POST["pdt_prio_reposicao"],
        $_GET["id"],
        $_SESSION['usuario']["USU_ID"]
    );

    if ($resultado) {
        echo "<script>
                alert('Produto atualizado com sucesso!');
                window.location.href='../view/listar_produto.php';
              </script>";
    } else {
        echo "<script>
                alert('Erro ao atualizar produto!');
                window.location.href='../view/listar_produto.php';
              </script>";
    }
    exit();
}

// EXCLUIR PRODUTO
else if (isset($_GET["acao"]) && $_GET["acao"] == "excluir_produto") {
    $produto = new Produto();
    $resultado = $produto->excluir_produto($_GET["id"], $_SESSION['usuario']['USU_ID']);

    if ($resultado) {
        echo "<script>
                alert('Produto excluído com sucesso!');
                window.location.href='../view/listar_produto.php';
              </script>";
    } else {
        echo "<script>
                alert('Erro ao excluir produto!');
                window.location.href='../view/listar_produto.php';
              </script>";
    }
    exit();
}
?>
