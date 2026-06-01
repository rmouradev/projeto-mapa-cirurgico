<?php
require_once 'api_client.php';

// Captura a data selecionada ou assume o dia de hoje
$dataSelecionada = isset($_GET['data']) ? $_GET['data'] : date('Y-m-d');

// Consome a API Java
$mapaCirurgico = obterMapaCirurgicoDoDia($dataSelecionada);

// Agrupa as cirurgias por sala para facilitar a exibição no grid
$salas = [];
foreach ($mapaCirurgico as $agendamento) {
    $nomeSala = $agendamento['sala']['descricao'];
    $salas[$nomeSala][] = $agendamento;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel do Centro Cirúrgico</title>
    <link rel="stylesheet" href="css/style.css">
    <meta http-equiv="refresh" content="30">
</head>
<body>

    <header class="main-header">
        <h1>MAPA CIRÚRGICO DIÁRIO</h1>
        <form method="GET" class="date-filter">
            <label for="data">Filtrar Data:</label>
            <input type="date" id="data" name="data" value="<?php echo $dataSelecionada; ?>" onchange="this.form.submit()">
        </form>
    </header>

    <main class="dashboard-grid">
        <?php if (empty($salas)): ?>
            <div class="no-data">Nenhuma cirurgia agendada para esta data.</div>
        <?php else: ?>
            <?php foreach ($salas as $nomeSala => $cirurgias): ?>
                <section class="sala-card">
                    <h2 class="sala-titulo"><?php echo htmlspecialchars($nomeSala); ?></h2>
                    
                    <div class="cirurgias-lista">
                        <?php foreach ($cirurgias as $c): ?>
                            <?php 
                                // Formata as datas vindas do Java (ISO LocalDateTime)
                                $inicio = new DateTime($c['dataHoraInicio']);
                                $fim = new DateTime($c['dataHoraFim']);
                                $statusClass = strtolower($c['status']);
                            ?>
                            <div class="cirurgia-item <?php echo $statusClass; ?>">
                                <div class="horario">
                                    <?php echo $inicio->format('H:i'); ?> - <?php echo $fim->format('H:i'); ?>
                                </div>
                                <div class="detalhes">
                                    <h3><?php echo htmlspecialchars($c['paciente']['nomePaciente']); ?></h3>
                                    <p><strong>Reg:</strong> <?php echo $c['paciente']['registroAtendimento']; ?></p>
                                    <p><strong>Médico:</strong> <?php echo htmlspecialchars($c['cirurgiaoResponsavel']); ?></p>
                                </div>
                                <span class="badge-status"><?php echo $c['status']; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>

</body>
</html>