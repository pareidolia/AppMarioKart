<?php
global $racine;

include "$racine/modele/ModeleCircuitDAO.php";
$modeleCircuit = new ModeleCircuitDAO(Connexion::getInstance());
$modeleCup = new ModeleCupDAO(Connexion::getInstance());
$lesDifficultes = Difficulte::cases();

    if(isset($_POST['nom']) && isset($_POST['difficulte']) && isset($_POST['longueur']) && isset($_POST['imageUrl']) && isset($_POST['idCup']))
    {
        $nom = $_POST['nom'];
        $difficulte = $_POST['difficulte'];
        $longueur = filter_var($_POST['longueur'], FILTER_VALIDATE_INT);
        $imageUrl = $_POST['imageUrl'];
        $idCup = filter_var($_POST['idCup'], FILTER_VALIDATE_INT);

        try
        {
            if(empty($_POST['nom']) || empty($_POST['difficulte']) || empty($_POST['longueur']) || empty($_POST['imageUrl']) || empty($_POST['idCup']))
            {
                echo "Veuillez bien remplir " . '<span style="color:#FF0000;text-align:center;">' . "tous les champs." . '</span>';
            }
            else
            {
                if($modeleCup::getCupById($idCup) != null)
                {
                    $modeleCircuit->addCircuit(new Circuit($nom, $difficulte, $longueur, $imageUrl), $modeleCup::findById($idCup));
                    echo "Le Circuit " . '<span style="color:#FF0000;text-align:center;">'. $nom .'</span>' . " a bien été crée !";
                }
                else
                {
                    echo "La coupe ayant le numéro " . '<span style="color:#FF0000;text-align:center;">'. $idCup .'</span>' . " n'existe pas !";
                }
            }
        }
        catch(Exception $error)
        {
            echo "Le circuit " . '<span style="color:#FF0000;text-align:center;">'. $nom .'</span>' . " existe déjà !";
        }
    }


?>


<body>
    <div class="container">
        <h3>CRUD Circuit</h3>
        <div class="creation">
            <form class="creer" method="POST">
                <div>
                    <label>Nom :</label>
                    <input type="text" name="nom">
                </div>
                <div>
                    <label>Difficulte :</label>
                    <select name="difficulte" placeholder="Ex : Léger...">
                    <?php
                    foreach($lesDifficultes as $uneDifficulte)
                    {
                        $nomDifficulte = $uneDifficulte->value;
                        echo "<option value='$nomDifficulte'>$nomDifficulte</option>";
                    }
                    ?>
                    </select>
                </div>
                <div>
                    <label>longueur :</label>
                    <input type="text" name="longueur">
                </div>
                <div>
                    <label>Coupe :</label>
                    <input type="text" name="idCup">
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