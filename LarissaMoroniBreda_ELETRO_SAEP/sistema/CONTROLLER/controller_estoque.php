<?php
session_start();
require_once "../model/model_estoque.php";

if (isset($_POST['botao_atualizar'])) {

    // Define nova quantidade conforme a ação (entrada ou saída)
    if ($_POST['acao_estoque'] == "entrada") {
        $nova_qtd = $_POST['estoque_qtd'] + $_POST['qtd_aumentar_diminuir'];
    } elseif ($_POST['acao_estoque'] == "saida") {
        $nova_qtd = $_POST['estoque_qtd'] - $_POST['qtd_aumentar_diminuir'];

        // Evita valores negativos
        if ($nova_qtd < 0) {
            $nova_qtd = 0;
        }

        // Aviso de estoque baixo
        if ($nova_qtd <= 5) {
            echo "<script>alert('Estoque do produto está baixo!');</script>";
        }
    }

    $estoque = new Estoque();
    $success = $estoque->atualizar_estoque(
    $nova_qtd,
    $_POST["produto_id"], 
    $_SESSION['usuario']['USU_ID'],
    $_POST["data_movimento"]
);


    // Mensagem de retorno
    if ($success) {
        echo "<script>
                alert('Estoque atualizado com sucesso!');
                window.location.href = './../view/gestao_estoque.php';
              </script>";
    } else {
        echo "<script>
                alert('Falha ao atualizar o estoque!');
                window.location.href = './../view/gestao_estoque.php';
              </script>";
    }
}
?>
