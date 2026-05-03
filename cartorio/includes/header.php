<?php $pagina = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?php echo $titulo ?? "Cartório"; ?></title>
    <link rel="stylesheet" href="css/utils.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
        }

        header {
            background: #000;
            padding: 30px;
            text-align: center;
            border-bottom: 1px solid #333;
            position: relative;
            z-index: 1001;
        }

        nav {
            background: #161b22;
            padding: 15px;
            text-align: center;

            position: sticky;
            top: 0;
            z-index: 1002;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            margin: 0 15px;
            font-weight: 600;
        }

        nav a.ativo {
            color: #00c6ff;
            border-bottom: 2px solid #00c6ff;
        }

        /* 👇 resolve o conteúdo invadindo */
        .main-content {
            padding-top: 30px;
        }
    </style>
</head>
<body>

<header>
    <h1><?php echo $titulo ?? "Cartório"; ?></h1>
</header>

<nav>
    <a href="index.php" class="<?= $pagina == 'index.php' ? 'ativo' : '' ?>">Início</a>
    <a href="servicos.php" class="<?= $pagina == 'servicos.php' ? 'ativo' : '' ?>">Serviços</a>
    <a href="horarios.php" class="<?= $pagina == 'horarios.php' ? 'ativo' : '' ?>">Horários</a>
    <a href="contato.php" class="<?= $pagina == 'contato.php' ? 'ativo' : '' ?>">Contato</a>
</nav>