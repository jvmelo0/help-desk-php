<?php 
    require_once "acess_validator.php";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>App Help Desk</title>
    <link rel="stylesheet" href="styles/global.css">
    <link rel="icon" type="image/x-icon" href="img/headset-icon.png">
    <script src="https://kit.fontawesome.com/96bfc23902.js" crossorigin="anonymous"></script>
</head>
<body>
    <nav class="navbar">
        <div class="header">
            <h1>
                <i class="fa-solid fa-headset"></i> HELP DESK
            </h1>
            <h2 class="logout">
                <a class="nav-link" href="logoff.php">
                    SAIR <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </a>
            </h2>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="menu">
                <div class="menu-header">
                    <h3>Menu</h3>
                </div>
                <div class="menu-body">
                    <a class="help-button" href="open_help.php">
                        <i id="i-button" class="fa-solid fa-file-pen fa-2xl"></i>
                    </a>
                    <a class="help-button" href="get_help.php">
                        <i id="i-button" class="fa-solid fa-magnifying-glass fa-2xl"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>