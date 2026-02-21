<?php
include 'conexao.php';

// Verifica se os dados foram enviados via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int) $_POST['id'];
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $servicos = $_POST['servicos'];

    // Monta e executa o UPDATE
    $sql = "UPDATE atletas SET
                nome = '$nome',
                email = '$email',
                telefone = '$telefone',
                servicos = 'servico_id',
            WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "Registro atualizado com sucesso! <a href='listar.php'>Voltar para a lista</a>";
    } else {
        echo "Erro ao atualizar: " . $conn->error;
    }
} else {
    echo "Método de requisição inválido.";
}

$conn->close();
?>
