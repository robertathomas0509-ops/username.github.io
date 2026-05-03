<?php
include("conexao.php");

// Verifica se veio via POST para não dar erro de acesso direto
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $email = mysqli_real_escape_string($conexao, $_POST['email']);
    $mensagem = mysqli_real_escape_string($conexao, $_POST['mensagem']);

    $sql = "INSERT INTO contatos (nome, email, mensagem) VALUES ('$nome', '$email', '$mensagem')";

    if (mysqli_query($conexao, $sql)) {
        // Redireciona com sucesso (você pode tratar isso com um alert no contato.php depois)
        header("Location: contato.php?status=sucesso");
    } else {
        header("Location: contato.php?status=erro");
    }
} else {
    header("Location: contato.php");
}
exit();
?>