<div class="container">
    <br/>
    <h1 class="text-center">Liste des objets</h1>
    <br/><br/>
    <div class="row">
        <div class ="col-md-8 mx-auto text-center">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Icone</th>
                        <th scope="col">Nom</th>
                        <th scope="col">Détails</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        for($i = $debut; $i < $fin; $i++)
                        {
                    ?>
                        <tr>
                            <td><img src="images/assets/objets/<?= $listeObjets[$i]->getImageUrl() ?>" alt="photo"></td>
                            <td><?= $listeObjets[$i]->getNom() ?></td>
                            <td><a class="nav-link" href="./?action=detailObjet_objet&id=<?= $listeObjets[$i]->getId() ?>"><img src="images/search.png" alt="Afficher le détail"></a></td>
                        </tr> 
                    <?php
                        }
                    ?>
                </tbody>
            </table>
            <nav aria-label="Page navigation example">
                <ul class="pagination justify-content-end">
                    <?php
                        if($precedente)
                        {
                            echo "<li class='page-item'>";
                        }
                        else
                        {
                            echo "<li class='page-item disabled'>";
                        }
                    ?>
                    <a class="page-link" href="./?action=listeObjet_objet&page=<?= $page1 - 1 ?>">Précédente</a></li>
                <li class="page-item">
                    <a class="page-link" href="./?action=listeObjet_objet&page=<?= $page1 ?>"><?= $page1 ?></a>
                </li>
                <?php
                    if($page2 <= $pagesMaximum)
                    {
                ?>
                        <li class="page-item">
                            <a class="page-link" href="./?action=listeObjet_objet&page=<?= $page2 ?>"><?= $page2 ?></a>
                        </li>
                <?php
                    }

                    if($page3 <= $pagesMaximum)
                    {
                ?>
                        <li class="page-item">
                            <a class="page-link" href="./?action=listeObjet_objet&page=<?= $page3 ?>"><?= $page3 ?></a>
                        </li>
                <?php
                    }

                    if($suivante)
                    {
                        echo "<li class='page-item'>";
                    }
                    else
                    {
                        echo "<li class='page-item disabled'>";
                    }
                ?>
                    <a class="page-link" href="./?action=listeObjet_objet&page=<?= $page3 + 1 ?>">Suivante</a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>