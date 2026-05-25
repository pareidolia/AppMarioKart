<?php
include 'modele/ModeleUserDAO.php';
$modeleUser = new ModeleUserDAO(Connexion::getInstance());

    if(isset($_POST['login']) && $_POST['newMdp'])
    {
        $username = $_POST['login'];
        $newPassword = $_POST['newMdp'];
        $confirmation = $_POST['confirmation'];

        try
        {
            if(empty($_POST['login']) || empty($_POST['newMdp']) || empty($_POST['confirmation']))
            {
                echo "Veuillez bien remplir " . '<span style="color:#FF0000;text-align:center;">' . "tous les champs." . '</span>';
            }
            else
            {
                if(strlen($newPassword) < 4)
                {
                    echo "Votre nouveau mot de passe doit contenir minimum " . '<span style="color:#FF0000;text-align:center;">' . "4" . '</span>' . " caractères.";
                }
                else
                {
                    if($newPassword !== $confirmation)
                    {
                        echo "Les 2 mots de passe " . '<span style="color:#FF0000;text-align:center;">' . "ne correspondent pas !" . '</span>';
                    }
                    else
                    {
                        $modeleUser->editUser(new User($username, $newPassword));

                        $user = $modeleUser->getByLogin($username);
                        header("Location: ./?action=connecter_auth");

                    }
                }
            }
        }
        catch(Exception $error)
        {
            echo "L'utilisateur " . '<span style="color:#FF0000;text-align:center;">'. $username .'</span>' . " n'existe pas !";
        }
        

    }

?>

<body>
    <div class="container">
        <h3>Réinitialisation du mot de passe</h3>
        <div class="authentification">
            <form class="authentifier" method="POST">
                <label>Login :</label>
                <input name="login" type="text"/>
                <br>
                <label>Nouveau mot de passe :</label>
                <input name="newMdp" type="password"/>
                <br>
                <label>Confirmation du nouveau mot de passe :</label>
                <input name="confirmation" type="password"/>
                <br>
                <button type="submit">Modifier</button>
            </form>
        </div>
    </div>
</body>
</html>