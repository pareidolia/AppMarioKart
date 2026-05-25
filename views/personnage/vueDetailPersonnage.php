<div class="container">
    <h1 class="text-center"><?= $unPersonnage->getNom(); ?></h1>
    <br/>

    <div id="principalDetail" style="text-align: center">
        <img src="images/assets/personnages/<?= $unPersonnage->getImageUrl() ?>" alt="Photo du personnage"/>
        <br/><br/>
        <table class="table w-50 mx-auto">
            <thead>
                <tr>
                    <th>Infos</th>
                    <th>Stats</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th scope="row" class="text-start">Poids</th>
                    <td class="text-start"><?= $unPersonnage->getCategoriePoids(); ?></td>
                </tr>
                <tr>
                    <th scope="row" class="text-start">Vitesse</th>
                    <td class="text-start"><?= $unPersonnage->getVitesse(); ?></td>
                </tr>
                <tr>
                    <th scope="row" class="text-start">Accélération</th>
                    <td class="text-start"><?= $unPersonnage->getAcceleration(); ?></td>
                </tr>
                <tr>
                    <th scope="row" class="text-start">Maniabilité</th>
                    <td class="text-start"><?= $unPersonnage->getManiabilite(); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
