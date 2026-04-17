<?php 
    require_once "acess_validator.php";

    $tickets = array();

    $file = fopen('file.hd', 'r');

    while(!feof($file)) {
        $register = fgets($file);
        $tickets[] = $register;
    }

    fclose($file);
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
            <div class="get-help">
                <div class="get-help-header">
                    <h3>Consultar Chamado</h3>
                </div>

                <div class="get-help-body">

                    <?php foreach($tickets as $ticket) { ?>

                        <?php 
                            $ticket_data = explode('#', $ticket);

                            if($_SESSION['profile_id'] == 2){
                                
                                if($_SESSION['id'] != $ticket_data[0]){
                                    continue;   
                                }
                            }

                            if(count($ticket_data) < 3){
                                continue;
                            }
                        ?>
                        <div class="help-body">
                            <h4 class="help-title"><?=$ticket_data[1]?></h4>
                            <h5 class="help-subtitle"><?=$ticket_data[2]?></h5>
                            <p class="help-text"><?=$ticket_data[3]?></p>
                        </div>

                    <?php } ?>

                    <a href="home.php">
                        <button class="back-button2">Voltar</button>
                    </a>
                </div>

            </div>
        </div>
    </div>

</body>
</html>