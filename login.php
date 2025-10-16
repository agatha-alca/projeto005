<?php
session_start(); // 1. Inicia a sessão
include ('conexao.php');

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // 2. Busca o usuário pelo email
    $sql = "SELECT * FROM usuarios WHERE email = '$email'";
    $resultado = $conn->query($sql);

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();

        // 3. Verifica se a senha criptografada está correta
        if (password_verify($senha, $usuario['senha'])){

            // 4. Login bem sucedido: cria a sessão
            $_SESSION['usuario'] = $usuario['nome'];
            echo "<script>alert('Login realizado com sucesso!'); window.location.href='index.html';</script>";
        } else {
            echo "<script>alert('Senha incorreta!'); window.location.href='login.html';</script>";
        }
    } else {
        echo "<script>alert('Usuário não encontrado!'); window.location.href='login.html';</script>";
    }

    $conn->close();
}
?>