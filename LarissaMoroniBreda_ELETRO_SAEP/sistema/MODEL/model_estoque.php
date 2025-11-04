<?php
require_once "../config/db.php";
require_once "model_logs.php";

class Estoque {

    // Adicionar itens ao estoque
    public function adicionar_estoque($quantidade, $fk_pdt_id, $fk_usu_id) {
        $conn = Database::getConnection();
        $insert = $conn->prepare("INSERT INTO ESTOQUE (ESTOQUE_QTD, FK_PDT_ID) VALUES (?, ?)");
        $insert->bind_param("ii", $quantidade, $fk_pdt_id);
        $success = $insert->execute();

        if ($success) {
            $logs = new Logs();
            $logs->cadastrar_logs("PRODUTO ID: " . $fk_pdt_id . " <br> AÇÃO: Estoque adicionado <br> QTD: " . $quantidade . " <br> ID USUÁRIO: " . $fk_usu_id);
        }

        $insert->close();
        return $success;
    }

    // Atualizar quantidade de estoque existente
    public function atualizar_estoque($quantidade, $fk_pdt_id, $fk_usu_id, $data_movimento) {
    $conn = Database::getConnection();
    $update = $conn->prepare("UPDATE ESTOQUE 
                              SET ESTOQUE_QTD = ?, ESTOQUE_DATA_MOVIMENTO = ? 
                              WHERE FK_PDT_ID = ?");
    $update->bind_param("isi", $quantidade, $data_movimento, $fk_pdt_id);
    $success = $update->execute();

    if ($success) {
        $logs = new Logs();
        $logs->cadastrar_logs(
            "PRODUTO ID: " . $fk_pdt_id . 
            " <br> AÇÃO: Estoque atualizado <br> NOVA QTD: " . $quantidade . 
            " <br> DATA MOVIMENTO: " . $data_movimento . 
            " <br> ID USUÁRIO: " . $fk_usu_id
        );
    }

    $update->close();
    return $success;
}

}
?>
