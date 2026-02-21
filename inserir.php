<?php
include 'conexao.php'; // Fornece a $conexao

// Captura os dados do formulário
$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$servicos = $_POST['servicos']; // Agora terá um ID (ex: 1, 2, 3...)

// SQL de inserção
$sql = "INSERT INTO clientes (nome, email, telefone, servico_id)
        VALUES ('$nome', '$email', '$telefone', '$servicos')";

// 
// CORREÇÃO AQUI:
// O 'alert' foi removido daqui.
//

// Executa
if ($conexao->query($sql) === TRUE) { 
    // SÓ MOSTRE O SUCESSO DEPOIS QUE O IF CONFIRMAR
    echo "<script>alert ('Cadastro feito com Sucesso!');</script>";
    echo "Enviado com sucesso! Aguarde nosso retorno no seu email.";
    // Opcional: Redireciona o usuário de volta
    // echo "<script>window.location.href = 'index.php';</script>";
} else {
    // Se der erro, mostre o erro do MySQL
    echo "Erro ao enviar:" . $conexao->error;
}

$conexao->close();
?>