<?php
global $racine;

include "$racine/modele/ModelePersonnageDAO.php";
$modelePersonnage = new ModelePersonnageDAO(Connexion::getInstance());
$lesCategories = CategoriePoids::cases();

    if(isset($_POST['nom']) && isset($_POST['categoriePoids']) && isset($_POST['vitesse']) && isset($_POST['acceleration']) && isset($_POST['maniabilite']) && isset($_POST['imageUrl']))
    {
        $nom = $_POST['nom'];
        $categoriePoids = $_POST['categoriePoids'];
        $vitesse = filter_var($_POST['vitesse'], FILTER_VALIDATE_FLOAT);
        $acceleration = filter_var($_POST['acceleration'], FILTER_VALIDATE_FLOAT);
        $maniabilite = filter_var($_POST['maniabilite'], FILTER_VALIDATE_FLOAT);
        $imageUrl = $_POST['imageUrl'];

        try
        {
            if(empty($_POST['nom']) || empty($_POST['categoriePoids']) || empty($_POST['vitesse']) || empty($_POST['acceleration']) || empty($_POST['maniabilite'] || empty($_POST['imageUrl'])))
            {
                echo "Veuillez bien remplir " . '<span style="color:#FF0000;text-align:center;">' . "tous les champs." . '</span>';
            }
            else
            {
                $modelePersonnage->addPersonnage(new Personnage($nom, $categoriePoids, $vitesse, $acceleration, $maniabilite, $imageUrl));
                echo "Le personnage " . '<span style="color:#FF0000;text-align:center;">'. $nom .'</span>' . " a bien été crée !";
            }
        }
        catch(Exception $error)
        {
            echo "Le personnage " . '<span style="color:#FF0000;text-align:center;">'. $nom .'</span>' . " existe déjà !";
        }
    }
?>

<body>
    <div class="container">
        <h3>CRUD Personnage</h3>
        <div class="creation">
            <form class="creer" method="POST">
                <div>
                    <label>Nom :</label>
                    <input type="text" name="nom">
                </div>
                <div>
                    <label>Poids :</label>
                    <select name="categoriePoids" placeholder="Ex : Léger...">
                    <?php
                    foreach($lesCategories as $uneCategorie)
                    {
                        $nomCategorie = $uneCategorie->value;
                        echo "<option value='$nomCategorie'>$nomCategorie</option>";
                    }
                    ?>
                    </select>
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