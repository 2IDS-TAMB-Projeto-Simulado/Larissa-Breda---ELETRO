<?php
require_once "../config/db.php";

class Logs {

    public function cadastrar_logs($descricao) {
        $conn = Database::getConnection();

        try {
            $descricao = substr($descricao, 0, 255);

            $insert = $conn->prepare("INSERT INTO LOGS (LOG_DESCRICAO, LOG_DATA_HORA) VALUES (?, NOW())");
            $insert->bind_param("s", $descricao);

            $success = $insert->execute();

            $insert->close();

            return $success;
        } catch (Exception $e) {
            error_log("Erro ao cadastrar log: " . $e->getMessage());
            return false;
        }
    }
}

?>
