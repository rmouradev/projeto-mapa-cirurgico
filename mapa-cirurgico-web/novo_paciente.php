<?php
require_once 'api_client.php';

$mensagem = '';
$tipoMensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mapeia os dados do formulário para o formato Java
    $dadosPaciente = [
        "registroAtendimento" => (int) $_POST['registro_atendimento'],
        "nomePaciente" => trim($_POST['nome_paciente']),
        "dataNascimento" => $_POST['data_nascimento']
    ];

    // Envia para a API
    $resultado = cadastrarPaciente(json_encode($dadosPaciente));

    if ($resultado['status'] === 201) {
        $mensagem = "Paciente cadastrado com sucesso!";
        $tipoMensagem = "sucesso";
    } else {
        $mensagem = "Erro ao cadastrar: " . htmlspecialchars($resultado['resposta']);
        $tipoMensagem = "erro";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Novo Paciente</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="main-header">
        <h1>CADASTRAR PACIENTE</h1>
        <a href="index.php" class="btn-voltar">Voltar ao Mapa</a>
    </header>

    <main class="form-container">
        <?php if ($mensagem): ?>
            <div class="alerta <?php echo $tipoMensagem; ?>">
                <?php echo $mensagem; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="novo_paciente.php" class="box-formulario">
            <div class="form-group">
                <label for="registro_atendimento">Número do Prontuário:</label>
                <input type="number" id="registro_atendimento" name="registro_atendimento" required>
            </div>

            <div class="form-group">
                <label for="nome_paciente">Nome Completo:</label>
                <input type="text" id="nome_paciente" name="nome_paciente" required>
            </div>

            <div class="form-group">
                <label for="data_nascimento">Data de Nascimento:</label>
                <input type="date" id="data_nascimento" name="data_nascimento" required>
            </div>

            <button type="submit" class="btn-agendar">Salvar Paciente</button>
        </form>
    </main>
</body>
</html>