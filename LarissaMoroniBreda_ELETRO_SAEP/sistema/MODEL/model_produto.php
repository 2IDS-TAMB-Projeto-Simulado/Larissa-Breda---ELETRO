<?php
require_once "../config/db.php";
require_once "model_estoque.php";
require_once "model_logs.php";

class Produto {

    // Cadastrar novo produto
    public function cadastrar_produto($nome, $marca, $fornecedor, $categoria, $potencia, $consumo, $garantia, $prioridade, $fk_usu_id) {
        $conn = Database::getConnection();
        $insert = $conn->prepare("INSERT INTO PRODUTO 
            (PDT_NOME, PDT_MARCA, PDT_FORNECEDOR, PDT_CATEGORIA, PDT_POTENCIA, PDT_CONSUMO_ENERGETICO, PDT_GARANTIA, PDT_PRIORIDADE_REPOSICAO, FK_USU_ID)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $insert->bind_param("ssssddssi", $nome, $marca, $fornecedor, $categoria, $potencia, $consumo, $garantia, $prioridade, $fk_usu_id);
        $success = $insert->execute();

        if ($success) {
            $produto_id = $conn->insert_id;

            // Cria o registro no estoque com quantidade inicial 0
            $estoque = new Estoque();
            $estoque->adicionar_estoque(0, $produto_id, $fk_usu_id);

            // Log da ação
            $logs = new Logs();
            $logs->cadastrar_logs("PRODUTO <br> ID: ".$produto_id." <br> NOME: ".$nome." <br> AÇÃO: Cadastrado! <br> ID USUÁRIO: ".$fk_usu_id);
        }

        $insert->close();
        return $success;
    }

    // Listar todos os produtos
   public function listar_produtos() {
    $conn = Database::getConnection();
    $sql = "SELECT 
                P.PDT_ID,
                P.PDT_NOME,
                P.PDT_MARCA,
                P.PDT_FORNECEDOR,
                P.PDT_CATEGORIA,
                P.PDT_POTENCIA,
                P.PDT_CONSUMO_ENERGETICO,
                P.PDT_GARANTIA,
                P.PDT_PRIORIDADE_REPOSICAO,
                E.ESTOQUE_QTD,
                U.USU_NOME,
                U.USU_EMAIL
            FROM PRODUTO P
            JOIN USUARIO U ON P.FK_USU_ID = U.USU_ID
            JOIN ESTOQUE E ON P.PDT_ID = E.FK_PDT_ID  
            ORDER BY P.PDT_NOME";
    
    $result = $conn->query($sql);
    
    if ($result === false) {
        error_log("Erro SQL em listar_produtos(): " . $conn->error);
        return [];
    }

    $produtos = [];
    while ($row = $result->fetch_assoc()) {
        $produtos[] = $row;
    }
    
    return $produtos;
}

    // Excluir produto
    public function excluir_produto($produto_id, $fk_usu_id) {
        $conn = Database::getConnection();
        $delete = $conn->prepare("DELETE FROM PRODUTO WHERE PDT_ID = ?");
        $delete->bind_param("i", $produto_id);

        $logs = new Logs();
        $logs->cadastrar_logs("PRODUTO <br> ID: ".$produto_id." <br> AÇÃO: Excluído! <br> ID USUÁRIO: ".$fk_usu_id);

        $success = $delete->execute();
        $delete->close();
        return $success;
    }

    // Buscar produto pelo ID
    public function buscar_produto_pelo_id($id) {
        $conn = Database::getConnection();
        $select = $conn->prepare("SELECT 
                                    P.PDT_ID,
                                    P.PDT_NOME,
                                    P.PDT_MARCA,
                                    P.PDT_FORNECEDOR,
                                    P.PDT_CATEGORIA,
                                    P.PDT_POTENCIA,
                                    P.PDT_CONSUMO_ENERGETICO,
                                    P.PDT_GARANTIA,
                                    P.PDT_PRIORIDADE_REPOSICAO,
                                    E.ESTOQUE_QTD,
                                    U.USU_NOME,
                                    U.USU_EMAIL
                                FROM PRODUTO P
                                JOIN USUARIO U ON P.FK_USU_ID = U.USU_ID
                                JOIN ESTOQUE E ON P.PDT_ID = E.FK_PDT_ID  -- CORRIGIDO
                                WHERE P.PDT_ID = ?");
        $select->bind_param("i", $id);
        $select->execute();
        $result = $select->get_result();
        $produto = $result->fetch_assoc();
        $select->close();
        return $produto;
    }

    // Editar informações de um produto
    public function editar_produto($nome, $marca, $fornecedor, $categoria, $potencia, $consumo, $garantia, $prioridade, $produto_id, $fk_usu_id) {
        $conn = Database::getConnection();
        $update = $conn->prepare("UPDATE PRODUTO 
                                  SET PDT_NOME = ?, PDT_MARCA = ?, PDT_FORNECEDOR = ?, PDT_CATEGORIA = ?, 
                                      PDT_POTENCIA = ?, PDT_CONSUMO_ENERGETICO = ?, PDT_GARANTIA = ?, PDT_PRIORIDADE_REPOSICAO = ?
                                  WHERE PDT_ID = ?");
        $update->bind_param("ssssddssi", $nome, $marca, $fornecedor, $categoria, $potencia, $consumo, $garantia, $prioridade, $produto_id);
        $success = $update->execute();

        if ($success) {
            $logs = new Logs();
            $logs->cadastrar_logs("PRODUTO <br> ID: ".$produto_id." <br> NOME: ".$nome." <br> AÇÃO: Editado! <br> ID USUÁRIO: ".$fk_usu_id);
        }

        $update->close();
        return $success;
    }

   // Filtrar produtos por nome, marca, categoria, etc. (case-insensitive)
// Filtrar produtos por todos os atributos
public function filtrar_produto($campo) {
    $conn = Database::getConnection();
    
    $select = $conn->prepare("SELECT 
                                P.PDT_ID,
                                P.PDT_NOME,
                                P.PDT_MARCA,
                                P.PDT_FORNECEDOR,
                                P.PDT_CATEGORIA,
                                P.PDT_POTENCIA,
                                P.PDT_CONSUMO_ENERGETICO,
                                P.PDT_GARANTIA,
                                P.PDT_PRIORIDADE_REPOSICAO,
                                E.ESTOQUE_QTD,
                                U.USU_NOME,
                                U.USU_EMAIL
                            FROM PRODUTO P
                            JOIN USUARIO U ON P.FK_USU_ID = U.USU_ID
                            JOIN ESTOQUE E ON P.PDT_ID = E.FK_PDT_ID
                            WHERE P.PDT_ID LIKE ?
                               OR P.PDT_NOME LIKE ?
                               OR P.PDT_MARCA LIKE ?
                               OR P.PDT_FORNECEDOR LIKE ?
                               OR P.PDT_CATEGORIA LIKE ?
                               OR P.PDT_POTENCIA LIKE ?
                               OR P.PDT_CONSUMO_ENERGETICO LIKE ?
                               OR P.PDT_GARANTIA LIKE ?
                               OR P.PDT_PRIORIDADE_REPOSICAO LIKE ?
                               OR E.ESTOQUE_QTD LIKE ?
                            ORDER BY P.PDT_NOME");
    
    $termo = "%" . $campo . "%";
    $select->bind_param("ssssssssss", $termo, $termo, $termo, $termo, $termo, $termo, $termo, $termo, $termo, $termo);
    $select->execute();
    $result = $select->get_result();
    $produtos = $result->fetch_all(MYSQLI_ASSOC);
    $select->close();
    return $produtos;
}
}
?>
