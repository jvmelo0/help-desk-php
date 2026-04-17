<?php
    session_start();

    $user_authenticated = false;
    $user_id = null;
    $user_profile_id = null;
    
    $users_app = array(
        array('id' => 1, 'email' => 'adm@teste.com', 'password' => '1234', 'profile_id' => 1),
        array('id' => 2,'email' => 'user@teste.com', 'password' => '1234', 'profile_id' => 1),
        array('id' => 3, 'email' => 'joao@teste.com', 'password' => '1234', 'profile_id' => 2),
        array('id' => 4, 'email' => 'maria@teste.com', 'password' => '1234', 'profile_id' => 2),
    );

    foreach($users_app as $user){
        if($user['email'] == $_POST['email'] && $user['password'] == $_POST['password']){
            $user_authenticated = true;
            $user_id = $user['id'];
            $user_profile_id = $user['profile_id'];
        }
    }

    if($user_authenticated) {
        $_SESSION['authenticated'] = 'TRUE';
        $_SESSION['id'] = $user_id;
        $_SESSION['profile_id'] = $user_profile_id;
        header('Location: home.php');
    } else {
        $_SESSION['authenticated'] = 'FALSE';
        header('Location: index.php?login=error');
    }
?>