<?php
require_once 'api_client.php';

$mensagem = '';
$tipoMensagem = '';

// Se o formulário foi enviado (Método POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Mapeamento dos dados do formulário PHP para o formato exigido pelo Java
    $dadosDaCirurgia = [
        "paciente" => [
            "registroAtendimento" => (int) $_POST['registro_atendimento']
        ],
        "sala" => [
            "idSala" => (int) $_POST['id_sala']
        ],
        "dataHoraInicio" => $_POST['data_hora_inicio'],
        "dataHoraFim" => $_POST['data_hora_fim'],
        "cirurgiaoResponsavel" => trim($_POST['cirurgiao_responsavel'])
    ];

    // 2. Converte o array PHP para uma string JSON
    $jsonPayload = json_encode($dadosDaCirurgia);

    // 3. Dispara a requisição para a API Java
    $resultado = agendarCirurgia($jsonPayload);

    // 4. Tratamento da Resposta do Java
    if ($resultado['status'] === 201) { // 201 = Created (Criado com sucesso)
        $mensagem = "Cirurgia agendada com sucesso!";
        $tipoMensagem = "sucesso";
    } else {
        // Se a API retornou 400, exibe a mensagem de erro que programamos no Service do Java (ex: Choque de horário)
        $mensagem = "Erro ao agendar: " . htmlspecialchars($resultado['resposta']);
        $tipoMensagem = "erro";
    }
}

// Busca as salas para montar o dropdown do formulário
$salasDisponiveis = obterSalasAtivas();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Novo Agendamento - Centro Cirúrgico</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header class="main-header">
        <h1>AGENDAR NOVA CIRURGIA</h1>
        <a href="index.php" class="btn-voltar">Voltar ao Mapa</a>
    </header>

    <main class="form-container">
        
        <?php if ($mensagem): ?>
            <div class="alerta <?php echo $tipoMensagem; ?>">
                <?php echo $mensagem; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="novo_agendamento.php" class="box-formulario">
            
            <div class="form-group">
                <label for="registro_atendimento">Nº do Prontuário do Paciente:</label>
                <input type="number" id="registro_atendimento" name="registro_atendimento" required placeholder="Ex: 12345">
            </div>

            <div class="form-group">
                <label for="id_sala">Sala Cirúrgica:</label>
                <select id="id_sala" name="id_sala" required>
                    <option value="">Selecione a sala...</option>
                    <?php foreach ($salasDisponiveis as $sala): ?>
                        <option value="<?php echo $sala['idSala']; ?>">
                            <?php echo htmlspecialchars($sala['descricao']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group row">
                <div class="col">
                    <label for="data_hora_inicio">Início Previsto:</label>
                    <input type="datetime-local" id="data_hora_inicio" name="data_hora_inicio" required>
                </div>
                <div class="col">
                    <label for="data_hora_fim">Término Previsto:</label>
                    <input type="datetime-local" id="data_hora_fim" name="data_hora_fim" required>
                </div>
            </div>

            <div class="form-group">
                <label for="cirurgiao_responsavel">Cirurgião Responsável:</label>
                <input type="text" id="cirurgiao_responsavel" name="cirurgiao_responsavel" required placeholder="Nome do médico">
            </div>

            <button type="submit" class="btn-agendar">Confirmar Agendamento</button>
        </form>
    </main>

</body>
</html>