<?php
include 'conexao.php';
$mensagem = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $cpf = $_POST["cpf"];
    $data_nascimento = $_POST["nascimento"];
    $email = $_POST["email"];
    $tell = $_POST["tell"];
    $senha = password_hash($_POST["senha"], PASSWORD_DEFAULT);
    $sql = "INSERT INTO usuarios 
        (nome, cpf, data_nascimento, email, senha, tell)
        VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $nome, $cpf, $data_nascimento, $email, $senha, $tell);

    if ($stmt->execute()) {
        $mensagem = "Cadastro realizado com sucesso!";
    } else {
        $mensagem = "Erro ao cadastrar: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InovaMed - Cadastro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'menu.php'; ?>
<div class="form-box">
    <h1>Cadastrar-se</h1>
    <?php if ($mensagem != ""): ?>
        <p style="text-align:center; color:green; margin-bottom:15px;">
            <?php echo $mensagem; ?>
        </p>
    <?php endif; ?>
    <form method="POST">
    <label>Nome</label>
    <input type="text" name="nome" required>
    <label>CPF</label>
    <input type="text" name="cpf" required>
    <label>Data de Nascimento</label>
    <input type="date" name="nascimento" required>
    <label>E-mail</label>
    <input type="email" name="email" required>
    <label>Telefone para contato</label>
    <input type="text" name="tell" required>
    <label>Criar Senha</label>
    <input type="password" id="senha" name="senha" required>
    <label>Confirmar Senha</label>
    <input type="password" id="confirmarSenha" name="confirmarSenha" onkeyup="validarSenha()" required>
    <p id="mensagemSenha"></p>
    <button type="submit">Enviar</button>
</form>
    <p class="link-centro">
        Já tem conta? <a href="login.php">Entrar</a>
    </p>
</div>
<?php include 'rodape.php'; ?>
<script>
function validarSenha() {
    let senha = document.getElementById("senha").value;
    let confirmar = document.getElementById("confirmarSenha").value;
    let mensagem = document.getElementById("mensagemSenha");
    if (senha !== confirmar) {
        mensagem.innerHTML = "As senhas estão diferentes!";
        mensagem.style.color = "red";
    } else {
        mensagem.innerHTML = "Senhas iguais!";
        mensagem.style.color = "green";
    }
}
</script>
</body>
</html>
