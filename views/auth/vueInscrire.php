<?php
include('modele/ModeleUserDAO.php');
$modeleUser = new ModeleUserDAO(Connexion::getInstance());

    if(isset($_POST['login']) && isset($_POST['mdp']))
    {
        $username = $_POST['login'];
        $password = $_POST['mdp'];
        
        try
        {
            if(empty($_POST['login']) || empty($_POST['mdp']))
            {
                echo "Veuillez bien remplir " . '<span style="color:#FF0000;text-align:center;">' . "tous les champs." . '</span>';
            }
            else
            {
                if(strlen($password) < 4)
                {
                    echo "Votre mot de passe doit contenir minimum " . '<span style="color:#FF0000;text-align:center;">' . "4" . '</span>' . " caractères.";
                }
                else
                {
                    $modeleUser->addUser(new User($username, $password));
                    $user = $modeleUser->getByLogin($username);
                    header("Location: ./?action=connecter_auth");
                }
            }
        }
        catch(Exception $error)
        {
            echo "L'utilisateur " . '<span style="color:#FF0000;text-align:center;">'. $username .'</span>' . " existe déjà !";
        }
    }

?>

<body>
    <div class="container">
        <h3>Inscription</h3>
        <div class="authentification">
            <form class="authentifier" method="POST">
                <label>Login :</label>
                <input name="login" type="text"/>
                <br>
                <label>Mot de passe :</label>
                <input name="mdp" type="password"/>
                <br>
                <button type="submit">S'inscrire</button>
            </form>
        </div>
    </div>