<?php
require_once "../model/model_usuario.php";
session_start(); 

if (isset($_POST["email"]) && isset($_POST["senha"])) {

    $email = trim($_POST["email"]);
    $senha = trim($_POST["senha"]);

    $usuario = new Usuario();
    $resultado = $usuario->buscar_usuario($email, $senha);

    if ($resultado) {
        // Login bem-sucedido
        $_SESSION['usuario'] = $resultado;
        header("Location: ../view/inicial.php");
        exit();
    } else {
        // Login falhou
        $_SESSION['erro_login'] = "Email ou senha inválidos!";
        header("Location: ../view/login.php");
        exit();
    }
} else {
    // Caso o formulário não tenha sido enviado corretamente
    $_SESSION['erro_login'] = "Preencha todos os campos!";
    header("Location: ../view/login.php");
    exit();
}
?>
