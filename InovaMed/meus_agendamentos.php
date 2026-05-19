<?php
session_start();
var_dump($_SESSION);
include 'conexao.php';
$mensagem = "";
$tipo_mensagem = "";
if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}
$id_usuario = $_SESSION["id_usuario"];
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
$sql_busca = "SELECT id_agendamento, especialidade, data_agendamento, horario FROM agendamentos WHERE id_usuario = ? ORDER BY data_agendamento ASC, horario ASC";
$stmt_busca = $conn->prepare($sql_busca);
$stmt_busca->bind_param("i", $id_usuario);
$stmt_busca->execute();
$resultado = $stmt_busca->get_result();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InovaMed - Meus Agendamentos</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            font-family: Arial, sans-serif;
        }
        h1 {
            color: #001f3f;
            text-align: center;
            margin-bottom: 30px;
        }
        .alerta { 
            padding: 10px; 
            margin-bottom: 15px; 
            border-radius: 5px; 
            text-align: center; 
            font-weight: bold; 
        }
        .alerta.sucesso { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alerta.erro { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .tabela-agendamentos {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .tabela-agendamentos th, .tabela-agendamentos td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .tabela-agendamentos th {
            background-color: #001f3f;
            color: white;
        }
        .tabela-agendamentos tr:hover {
            background-color: #f5f5f5;
        }
        .btn-acao {
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            display: inline-block;
            margin-right: 5px;
        }
        .btn-remarcar {
            background-color: #17a2b8;
            color: white;
        }
        .btn-remarcar:hover { background-color: #138496; }
        .btn-cancelar {
            background-color: #dc3545;
            color: white;
        }
        .btn-cancelar:hover { background-color: #bd2130; }  
        .nenhum-agendamento {
            text-align: center;
            color: #666;
            padding: 20px;
            font-style: italic;
        }
    </style>
</head>
<body>
<?php include 'menu.php'; ?>
<div class="container">
    <h1>Meus Agendamentos</h1>
    <?php if ($mensagem != ""): ?>
        <div class="alerta <?php echo $tipo_mensagem; ?>">
            <?php echo $mensagem; ?>
        </div>
    <?php endif; ?>

    <?php if ($resultado->num_rows > 0): ?>
        <table class="tabela-agendamentos">
            <thead>
                <tr>
                    <th>Especialidade</th>
                    <th>Data</th>
                    <th>Horário</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['especialidade']; ?></td>
                        <td><?php echo date("d/m/Y", strtotime($row['data_agendamento'])); ?></td>
                        <td><?php echo substr($row['horario'], 0, 5); ?></td>
                        <td>
                            <a href="remarcar.php?id=<?php echo $row['id_agendamento']; ?>" class="btn-acao btn-remarcar">Remarcar</a>
                            
                            <a href="meus_agendamentos.php?cancelar=<?php echo $row['id_agendamento']; ?>" 
                               class="btn-acao btn-cancelar" 
                               onclick="return confirm('Tem certeza que deseja cancelar esta consulta?');">
                               Cancelar
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="nenhum-agendamento">Você não possui nenhuma consulta agendada no momento.</p>
    <?php endif; ?>
</div>
</body>
</html>