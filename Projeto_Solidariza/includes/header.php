<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
$estalogado = isset($_SESSION['usuario_id']);

$primeroNome = '';
if($estalogado){
    $primeroNome = explode(' ', $_SESSION['usuario_nome']);
    $primeroNome = $primeroNome[0];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solidariza Conectando Doadores e Causa</title>
    <link rel="stylesheet" href="./assets/css/style.css">
</head>
<body>
    <header>
        <div class="cabecalho-principal">  
            <nav class="navbar">
                <div class="logo">
                    <a href=index.php>
                        <img src="./assets/img/logo.png" alt="Logo Solidariza">
                        <h1 >Solidariza</h1>
                    </a>
                </div>
                <button class="menu-toggle" aria-label="Abrir menu">
                    <span class="linha"></span>
                    <span class="linha"></span>
                    <span class="linha"></span>
                </button>
                <ul class="menu-links">
                    <li><a href="index.php">Início</a></li>
                    <li><a href="#campanhas">Campanhas</a></li>
                    <?php if($estalogado): ?>
                    <li>
                        <a href="painel.php" class="link-entrar">
                           Olá, <?php echo htmlspecialchars($primeroNome); ?>
                        </a>
                    </li>
                    <li><a href="actions/auth_logout.php">Sair</a></li>
                    <?php else: ?>
                    <li><a href="login.php" class="link-entrar">Entrar</a></li>
                    <li><a href="cadastro.php" class="btn-sustentavel">Cadastrar</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
