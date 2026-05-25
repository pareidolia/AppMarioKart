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
        if (password_verify($password, $user->getPassword()))
        {
            $_SESSION['login'] = $user->getLogin();
            $_SESSION['logged_in'] = false;
        
            header("Location: ./?action=defaut");
            $modeleUser->deleteUser(new User($username, $password));
        }
        else
        {
            echo "Nom d'utilisateur ou mot de passe incorrect.";
        }
    }
    else
    {
        echo "L'utilisateur " . '<span style="color:#FF0000;text-align:center;">'. $username .'</span>' . " que vous essayez de supprimer n'existe pas !";
    }
}

?>

<body>
    <div class="container">
        <h3>Suppresion d'un compte</h3>
        <div class="authentification">
            <form class="authentifier" method="POST">
                <label>Login :</label>
                <input name="login" type="text"/>
                <br>
                <label>Mot de passe :</label>
                <input name="mdp" type="password"/>
                <br>
                <button type="submit">Supprimer</button>
            </form>
        </div>
    </div>