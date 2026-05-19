<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current = basename($_SERVER['PHP_SELF']);
?>
<header>
    <div class="logo">
        <img src="logo.png" alt="Logo InovaMed">
        <span>InovaMed</span>
    </div>
    <nav>
        <a href="index.php" class="<?php echo ($current == 'index.php') ? 'active' : ''; ?>">INÍCIO</a>
        <a href="sobre.php" class="<?php echo ($current == 'sobre.php') ? 'active' : ''; ?>">SOBRE</a>
        <a href="agendar.php" class="<?php echo ($current == 'agendar.php') ? 'active' : ''; ?>">AGENDAR</a>
        
        <?php if (isset($_SESSION["id_usuario"]) && !empty($_SESSION["id_usuario"])): ?>
            <a href="logout.php" class="btn-sair-menu" style="color: #dc3545; font-weight: bold;">SAIR</a>
        <?php else: ?>
            <a href="login.php" class="<?php echo ($current == 'login.php') ? 'active' : ''; ?>">LOGIN</a>
        <?php endif; ?>
    </nav>
</header>