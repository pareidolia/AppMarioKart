<?php
global $racine;

include "$racine/modele/ModeleObjetDAO.php";
$modeleObjet = new ModeleObjetDAO(Connexion::getInstance());
$lesRaretes = Rarete::cases();

    if(isset($_POST['nom']) && isset($_POST['effet']) && isset($_POST['rarete']) && isset($_POST['imageUrl']))
    {
        $nom = $_POST['nom'];
        $effet = $_POST['effet'];
        $rarete = $_POST['rarete'];
        $imageUrl = $_POST['imageUrl'];

        try
        {
            if(empty($_POST['nom']) || empty($_POST['effet']) || empty($_POST['rarete']) || empty($_POST['imageUrl']))
            {
                echo "Veuillez bien remplir " . '<span style="color:#FF0000;text-align:center;">' . "tous les champs." . '</span>';
            }
            else
            {
                $modeleObjet->addObjet(new Objet($nom, $effet, $rarete, $imageUrl));
                echo "L'objet " . '<span style="color:#FF0000;text-align:center;">'. $nom .'</span>' . " a bien été crée !";
            }
        }
        catch(Exception $error)
        {
            echo "L'objet " . '<span style="color:#FF0000;text-align:center;">'. $nom .'</span>' . " existe déjà !";
        }
    }
?>

<body>
    <div class="container">
        <h3>CRUD Objet</h3>
        <div class="creation">
            <form class="creer" method="POST">
                <div>
                    <label>Nom : </label>
                    <input type="text" name="nom">
                </div>
                <div>
                    <label>Effet : </label>
                    <input type="text" name="effet">
                </div>
                <div>
                    <label>Rarete : </label>
                    <select name="rarete" placeholder="Ex : Léger...">
                    <?php
                    foreach($lesRaretes as $uneRarete)
                    {
                        $nomRarete = $uneRarete->value;
                        echo "<option value='$nomRarete'>$nomRarete</option>";
                    }
                    ?>
                    </select>
                </div>
                <div>
                    <label>Image : </label>
                    <input type="file" name="imageUrl">
                </div>
                <div style="grid-column: span 2; text-align:center;">
                    <button type="submit">Créer</button>
                </div>
            </form>
        </div>
    </div>
</body>