<?php
include 'modele/ModeleUserDAO.php';
$modeleUser = new ModeleUserDAO(Connexion::getInstance());

if(isset($_POST['login']) && isset($_POST['mdp']))
{
    $username = $_POST['login'];
    $password = $_POST['mdp'];

    $user = $modeleUser->getByLogin($username);
    
    if($user !== null)
    {
        if(password_verify($password, $user->getPassword()))
        {
            $_SESSION['login'] = $user->getLogin();
            $_SESSION['logged_in'] = true;
            header("Location: ./?action=defaut");
        }
        else
        {
            echo "Nom d'utilisateur ou de mot de passe incorrect";
        }
    }
    else
    {
        echo "L'utilisateur " . '<span style="color:#FF0000;text-align:center;">'. $username .'</span>' . " n'existe pas !";
    }
}

?>

<body>
    <div class="container">
        <h3>Connexion</h3>
        <div class="authentification">
            <form class="authentifier" method="POST">
                <label>Login :</label>
                <input name="login" type="text"/>
                <br>
                <label>Mot de passe :</label>
                <input name="mdp" type="password"/>
                <br>
                <a href="./?action=reset_auth">Mot de passe oublié ?</a>
                <button type="submit">Se connecter</button>
            </form>
        </div>
    </div>