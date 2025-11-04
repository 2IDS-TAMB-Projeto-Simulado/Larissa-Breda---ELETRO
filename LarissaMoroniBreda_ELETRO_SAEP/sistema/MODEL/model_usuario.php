<?php
require_once "../config/db.php";

class Usuario {

    // Buscar usuário pelo e-mail e senha (sem criptografia)
    public function buscar_usuario($email, $senha) {
        $conn = Database::getConnection();

        $select = $conn->prepare("SELECT * FROM USUARIO WHERE USU_EMAIL = ? AND USU_SENHA = ?");
        $select->bind_param("ss", $email, $senha);
        $select->execute();
        $resultado = $select->get_result();
        $usuario = $resultado->fetch_assoc();

        $select->close();
        $conn->close();

        return $usuario ? $usuario : null;
    }
}
?>
