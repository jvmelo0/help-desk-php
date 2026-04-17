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
        </div>
    </nav>
    
    <div class="container">
        <div class="row">
            <div class="login">
                <div class="login-header">
                    <h3>Login</h3>
                </div>
                <div class="login-body">
                    <form action="authenticate_login.php" method="post">
                        <div class="form-input">
                            <input name="email" type="email" placeholder="E-mail">
                        </div>
                        <div class="form-input">
                            <input name="password" type="password" placeholder="Senha">
                        </div>

                        <?php if(isset($_GET['login']) && $_GET['login'] == 'error'){?>
                            Usuário ou senha inválido(s).
                        <?php } ?>

                        <?php if(isset($_GET['login']) && $_GET['login'] == 'error2'){?>
                            Faça Login para acessar as páginas.
                        <?php } ?>

                        <button type="submit">Entrar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>