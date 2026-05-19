<?php
if (!ob_start()) {
    ob_start();
}
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["id_usuario"]) || empty($_SESSION["id_usuario"]) || $_SESSION["id_usuario"] == null) {
    ob_clean(); 
    header("Location: login.php");
    exit(); 
}
include 'conexao.php';

$id_usuario = $_SESSION["id_usuario"];
$mensagem = "";
$tipo_mensagem = ""; 

if (isset($_GET['cancelar'])) {
    $id_agendamento = $_GET['cancelar'];

    $sql_delete = "DELETE FROM agendamentos WHERE id_agendamento = ? AND id_usuario = ?";
    $stmt_delete = $conn->prepare($sql_delete);
    $stmt_delete->bind_param("ii", $id_agendamento, $id_usuario);

    if ($stmt_delete->execute()) {
        $mensagem = "Consulta cancelada com sucesso!";
        $tipo_mensagem = "sucesso";
    } else {
        $mensagem = "Erro ao cancelar consulta: " . $conn->error;
        $tipo_mensagem = "erro";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $especialidade = $_POST["especialidade"];
    $medico = $_POST["medico"];
    $data = $_POST["data"];
    $horario = $_POST["horario"]; 

    $horarios_permitidos = ["08:00", "09:00", "10:00", "11:00", "13:00", "14:00", "15:00", "16:00", "17:00"];

    if ($data < date("Y-m-d")) {
        $mensagem = "Erro ao agendar: Não é possível agendar em datas passadas.";
        $tipo_mensagem = "erro";
    } 
    elseif (!in_array($horario, $horarios_permitidos)) {
        $mensagem = "Erro ao agendar: Selecione um horário comercial válido.";
        $tipo_mensagem = "erro";
    } 
    else {
        $sql_verifica = "SELECT * FROM agendamentos WHERE medico = ? AND data_agendamento = ? AND horario = ?";
        $stmt_verifica = $conn->prepare($sql_verifica);
        $stmt_verifica->bind_param("sss", $medico, $data, $horario);
        $stmt_verifica->execute();
        $resultado = $stmt_verifica->get_result();

        if ($resultado->num_rows > 0) {
            $mensagem = "Erro ao agendar: Este médico já tem um compromisso neste horário.";
            $tipo_mensagem = "erro";
        } else {
            $sql_insert = "INSERT INTO agendamentos (id_usuario, especialidade, medico, data_agendamento, horario) VALUES (?, ?, ?, ?, ?)";
            $stmt_insert = $conn->prepare($sql_insert);
            $stmt_insert->bind_param("issss", $id_usuario, $especialidade, $medico, $data, $horario);

            if ($stmt_insert->execute()) {
                $mensagem = "Agendamento realizado com sucesso!";
                $tipo_mensagem = "sucesso";
            } else {
                $mensagem = "Erro ao agendar: " . $conn->error;
                $tipo_mensagem = "erro";
            }
        }
    }
}

$sql_busca = "SELECT id_agendamento, especialidade, medico, data_agendamento, horario FROM agendamentos WHERE id_usuario = ? ORDER BY data_agendamento ASC, horario ASC";
$stmt_busca = $conn->prepare($sql_busca);
$stmt_busca->bind_param("i", $id_usuario);
$stmt_busca->execute();
$resultado_consultas = $stmt_busca->get_result();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InovaMed - Agendar</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-box { 
            max-width: 450px !important; 
            margin: 20px auto !important; 
            padding: 25px; 
            background: #fff; 
            border-radius: 8px; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.05); 
        }

        .alerta { padding: 10px; margin-bottom: 15px; border-radius: 5px; text-align: center; font-weight: bold; }
        .alerta.sucesso { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alerta.erro { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        
        .form-group { margin-bottom: 12px; } 
        .form-group label { display: block; margin-bottom: 4px; font-weight: bold; color: #001f3f; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        
        .btn-enviar { width: 100%; padding: 12px; background-color: #17a2b8; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 16px; margin-top: 10px; }
        .btn-enviar:hover { background-color: #138496; }
        h1, h2 { color: #001f3f; text-align: center; margin-bottom: 15px; }

        .box-consultas { 
            max-width: 800px !important; 
            margin: 30px auto !important; 
            padding: 20px; 
            background: #fff; 
            border-radius: 8px; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.05); 
        }
        
        .tabela { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .tabela th, .tabela td { padding: 12px 10px; text-align: left; border-bottom: 1px solid #ddd; font-size: 14px; }
        .tabela th { background-color: #001f3f; color: white; font-weight: bold; }
        
        .btn-cancelar { padding: 6px 12px; background-color: #dc3545; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 12px; display: inline-block; }
        .btn-cancelar:hover { background-color: #bd2130; }
        .sem-consulta { text-align: center; color: #777; font-style: italic; padding: 15px; }
    </style>
</head>
<body>

<?php include 'menu.php'; ?>

<div class="form-box">
    <h1>Novo Agendamento</h1>

    <?php if ($mensagem != ""): ?>
        <div class="alerta <?php echo $tipo_mensagem; ?>">
            <?php echo $mensagem; ?>
        </div>
    <?php endif; ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        <div class="form-group">
            <label for="especialidade">Especialidade</label>
            <select name="especialidade" id="especialidade" required onchange="atualizarMedicos()">
                <option value="" disabled selected>Selecione</option>
                <option value="Cardiologia">Cardiologia</option>
                <option value="Clínico Geral">Clínico Geral</option>
                <option value="Dermatologia">Dermatologia</option>
                <option value="Endocrinologia">Endocrinologia</option>
                <option value="Neurologia">Neurologia</option>
                <option value="Oftalmologia">Oftalmologia</option>
                <option value="Ortopedia">Ortopedia</option>
                <option value="Pediatria">Pediatria</option>
                <option value="Urologia">Urologia</option>
            </select>
        </div>

        <div class="form-group">
            <label for="medico">Médico(a)</label>
            <select name="medico" id="medico" required>
                <option value="" disabled selected>Selecione a especialidade</option>
            </select>
        </div>

        <div class="form-group">
            <label for="data">Data</label>
            <input type="date" name="data" id="data" required>
        </div>

        <div class="form-group">
            <label for="horario">Horário</label>
            <select name="horario" id="horario" required>
                <option value="" disabled selected>Selecione um horário</option>
                <optgroup label="Manhã">
                    <option value="08:00">08:00</option>
                    <option value="09:00">09:00</option>
                    <option value="10:00">10:00</option>
                    <option value="11:00">11:00</option>
                </optgroup>
                <optgroup label="Tarde">
                    <option value="13:00">13:00</option>
                    <option value="14:00">14:00</option>
                    <option value="15:00">15:00</option>
                    <option value="16:00">16:00</option>
                    <option value="17:00">17:00</option>
                </optgroup>
            </select>
        </div>

        <button type="submit" class="btn-enviar">Enviar</button>
    </form>
</div>
<div class="box-consultas">
    <h2>Minhas Consultas Agendadas</h2>
    
    <?php if ($resultado_consultas->num_rows > 0): ?>
        <table class="tabela">
            <thead>
                <tr>
                    <th>Especialidade</th>
                    <th>Médico(a)</th>
                    <th>Data</th>
                    <th>Horário</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $resultado_consultas->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['especialidade']; ?></td>
                        <td><?php echo $row['medico']; ?></td>
                        <td><?php echo date("d/m/Y", strtotime($row['data_agendamento'])); ?></td>
                        <td><?php echo substr($row['horario'], 0, 5); ?></td>
                        <td>
                            <a href="agendar.php?cancelar=<?php echo $row['id_agendamento']; ?>" 
                               class="btn-cancelar" 
                               onclick="return confirm('Deseja realmente cancelar esta consulta?');">
                               Cancelar
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="sem-consulta">Você não tem nenhuma consulta marcada no momento.</p>
    <?php endif; ?>
</div>

<script>
const medicosPorEspecialidade = {
    "Cardiologia": ["Dr. Roberto Carlos", "Dra. Ana Maria"],
    "Clínico Geral": ["Dr. João Silva", "Dra. Patrícia Lima"],
    "Dermatologia": ["Dr. Carlos Souza", "Dra. Mariana Costa"],
    "Endocrinologia": ["Dr. Ricardo Alves", "Dra. Beatriz Santos"],
    "Neurologia": ["Dr. Fernando Henrique", "Dra. Camila Oliveira"],
    "Oftalmologia": ["Dr. André Melo", "Dra. Juliana Rocha"],
    "Ortopedia": ["Dr. Marcos Frota", "Dra. Sandra Ribeiro"],
    "Pediatria": ["Dr. Lucas Martins", "Dra. Fernanda Lima"],
    "Urologia": ["Dr. Gabriel Neves", "Dra. Letícia Xavier"]
};

function atualizarMedicos() {
    const especialidadeSelect = document.getElementById("especialidade");
    const medicoSelect = document.getElementById("medico");
    const especialidadeSelecionada = especialidadeSelect.value;

    medicoSelect.innerHTML = '<option value="" disabled selected>Selecione o médico</option>';
    if (especialidadeSelecionada && medicosPorEspecialidade[especialidadeSelecionada]) {
        medicosPorEspecialidade[especialidadeSelecionada].forEach(medico => {
            const option = document.createElement("option");
            option.value = medico;
            option.textContent = medico;
            medicoSelect.appendChild(option);
        });
    }
}
</script>
</body>
</html>