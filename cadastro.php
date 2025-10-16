<?php
include('conexao.php'); // 1. Importa a conexão

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 2. Captura de dados do formulário
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT); // 3. Criptografa a senha
    $endereço = $_POST['endereco'];
    $cpf = $_POST['cpf'];
    $cep = $_POST['cep'];

    // 4. Comando SQL para inserir dados
    $sql = "INSERT INTO usuarios (nome, email, senha, endereco, cpf, cep)
            VALUES ('$nome', '$email', '$senha', '$endereço', '$cpf', '$cep')";
    
    // 5. Execução do comando e feedback
    if ($conn->query($sql) === TRUE) {
        //Sucesso: redireciona para a página de login
        echo "<script>alert('Cdastro realizado com sucesso!'); window.location.href='login.html';</script>";
    } else {
        echo "Erro ao cadastrar: " . $conn->error;
    }

    $conn->close(); //Fecha a conexão
}
?>