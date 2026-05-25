<?php
global $racine;

include "$racine/modele/ModeleKartDAO.php";
$modeleKart = new ModeleKartDAO(Connexion::getInstance());
$modelePersonnage = new ModelePersonnageDAO(Connexion::getInstance());

    if(isset($_POST['nom']) && isset($_POST['vitesse']) && isset($_POST['acceleration']) && isset($_POST['maniabilite']) && isset($_POST['specifique']) && isset($_POST['idPersonnage']) && isset($_POST['imageUrl']))
    {
        $nom = $_POST['nom'];
        $categoriePoids = $_POST['categoriePoids'];
        $vitesse = filter_var($_POST['vitesse'], FILTER_VALIDATE_FLOAT);
        $acceleration = filter_var($_POST['acceleration'], FILTER_VALIDATE_FLOAT);
        $maniabilite = filter_var($_POST['maniabilite'], FILTER_VALIDATE_FLOAT);
        $specifique = filter_var($_POST['specifique'], FILTER_VALIDATE_BOOL);
        $idPersonnage = filter_var($_POST['idPersonnage'], FILTER_VALIDATE_INT);
        $imageUrl = $_POST['imageUrl'];

        try
        {
            if(empty($_POST['nom']) || empty($_POST['vitesse']) || empty($_POST['acceleration']) || empty($_POST['maniabilite']) || empty($_POST['specifique']) || isset($_POST['idPersonnage']) || empty($_POST['imageUrl']))
            {
                echo "Veuillez bien remplir " . '<span style="color:#FF0000;text-align:center;">' . "tous les champs." . '</span>';
            }
            else
            {
                $modeleKart->addKart(new Kart($nom, $vitesse, $acceleration, $maniabilite, $specifique, $idPersonnage, $imageUrl), $modelePersonnage::findById($idPersonnage));
                echo "Le personnage " . '<span style="color:#FF0000;text-align:center;">'. $nom .'</span>' . " a bien été crée !";
            }
        }
        catch(Exception $error)
        {
            echo "Le kart " . '<span style="color:#FF0000;text-align:center;">'. $nom .'</span>' . " existe déjà !";
        }
    }
?>

<body>
    <div class="container">
        <h3>CRUD Kart</h3>
        <div class="creation">
            <form class="creer" method="POST">
                <div>
                    <label>Nom :</label>
                    <input type="text" name="nom">
                </div>
                <div>
                    <label>Vitesse :</label>
                    <input type="text" name="vitesse">
                </div>
                <div>
                    <label>Accélération :</label>
                    <input type="text" name="acceleration">
                </div>
                <div>
                    <label>Maniabilité :</label>
                    <input type="text" name="maniabilite">
                </div>
                <div>
                    <label>Spécifique (0 ou 1) :</label>
                    <input type="text" name="specifique">
                </div>
                <div>
                    <label>ID Personnage :</label>
                    <input type="text" name="idPersonnage">
                </div>
                <div>
                    <label>Image :</label>
                    <input type="file" name="imageUrl">
                </div>
                <!-- Bouton sur une colonne entière -->
                <div style="grid-column: span 2; text-align:center;">
                    <button type="submit">Créer</button>
                </div>
            </form>
        </div>
    </div>