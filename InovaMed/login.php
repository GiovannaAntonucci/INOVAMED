<?php
session_start();
include 'conexao.php';
$mensagem = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $senha = $_POST["senha"];
    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 1) {
        $usuario = $resultado->fetch_assoc();

        if (password_verify($senha, $usuario["senha"])) {
            $_SESSION["id_usuario"] = $usuario["id_usuario"];
            $_SESSION["nome"] = $usuario["nome"];
            header("Location: agendar.php");
            exit;
        } else {
            $mensagem = "Senha incorreta!";
        }
    } else {
        $mensagem = "Usuário não encontrado!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InovaMed - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'menu.php'; ?>
<div class="form-box">
    <h1>Entrar na sua conta</h1>
    <?php if ($mensagem != ""): ?>
        <p style="text-align:center; color:red; margin-bottom:15px; font-weight:bold;">
            <?php echo $mensagem; ?>
        </p>
    <?php endif; ?>
    <form method="POST">
        <label>E-mail</label>
        <input type="email" name="email" required>
        <label>Senha</label>
        <input type="password" name="senha" required>
        <button type="submit">Enviar</button>
    </form>
    <p class="link-centro">
        Ainda não tem conta? <a href="cadastro.php">Cadastrar-se</a>
    </p>
</div>
<?php include 'rodape.php'; ?>
</body>
</html>