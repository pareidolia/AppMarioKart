<?php
global $racine;

include "$racine/modele/ModeleCupDAO.php";
$modeleCup = new ModeleCupDAO(Connexion::getInstance());

    if(isset($_POST['nom']) && isset($_POST['imageUrl']))
    {
        $nom = $_POST['nom'];
        $imageUrl = $_POST['imageUrl'];

        try
        {
            if(empty($_POST['nom']) || empty($_POST['imageUrl']))
            {
                echo "Veuillez bien remplir " . '<span style="color:#FF0000;text-align:center;">' . "tous les champs." . '</span>';
            }
            else
            {
                $modeleCup->addCup(new Cup($nom, $imageUrl));
                echo "La coupe " . '<span style="color:#FF0000;text-align:center;">'. $nom .'</span>' . " a bien été créée !";
            }
        }
        catch(Exception $error)
        {
            echo "La coupe " . '<span style="color:#FF0000;text-align:center;">'. $nom .'</span>' . " existe déjà !";
        }
    }

?>

<body>
    <div class="container">
        <h3>CRUD Cup</h3>
        <div class="creation">
            <form class="creer" method="POST">
                <div>
                    <label>Nom :</label>
                    <input type="text" name="nom">
                </div>
                <div>
                    <label>Image :</label>
                    <input type="file" name="imageUrl">
                </div>
                <div style="grid-column: span 2; text-align:center;">
                    <button type="submit">Créer</button>
                </div>
            </form>
        </div>
    </div>