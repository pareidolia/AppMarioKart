<div class ="container">
    <h1 class="text-center"><?= $unObjet->getNom(); ?></h1>
    <br/>

    <div id="principalDetail" style="text-align: center">
        <img src="images/assets/objets/<?= $unObjet->getImageUrl() ?>" alt="Photo de l'objet"/>
        <br/><br/>
        <table class="table <-50 mx-auto">
            <thead>
                <tr>
                    <th>Infos</th>
                    <th>Stats</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th scope="row" class="text-start">Effet</th>
                    <td class="text-start"><?= $unObjet->getEffet(); ?></td>
                </tr>
                <tr>
                    <th scope="row" class="text-start">Rareté</th>
                    <th scope="text-start"><?= $unObjet->getRarete(); ?></th>
                </tr>
            </tbody>
        </table>
    </div>
</div>