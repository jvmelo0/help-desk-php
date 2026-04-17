<?php require_once "acess_validator.php" ?>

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
            <div class="open-help">
                <div class="open-help-header">
                    <h3>Abrir Chamado</h3>
                </div>
                <div class="open-help-body">
                    <div class="row">
                            <form method="post" action="register_help.php">
                                <div class="form-group">
                                    <input name="title" type="text" class="form-control" placeholder="Título">
                                </div> 
                                <div class="form-group">
                                    <label>Categoria</label>
                                    <select name="category" class="form-control">
                                        <option>Criação Usuário</option>
                                        <option>Impressora</option>
                                        <option>Hardware</option>
                                        <option>Software</option>
                                        <option>Rede</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Descrição</label>
                                    <textarea name="description" class="form-control" rows="3"></textarea>
                                </div>
                                <div class="form-button">
                                    <button class="back-button"><a href="home.php">Voltar</a></button>
                                    <button class="open-button">Abrir</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</body>
</html>