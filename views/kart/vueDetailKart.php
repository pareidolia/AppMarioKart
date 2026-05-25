<div class="container">
    <h1 class="text-center"><?= $unKart->getNom(); ?></h1>
    <br/>

    <div id="principalDetail" style="text-align: center">
        <img src="images/assets/karts/<?= $unKart->getImageUrl() ?>" alt="Photo du kart"/>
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
                    <th scope="row" class="text-start">Vitesse</th>
                    <td class="text-start"><?= $unKart->getVitesse(); ?></td>
                </tr>
                <tr>
                    <th scope="row" class="text-start">Accélération</th>
                    <td class="text-start"><?= $unKart->getAcceleration(); ?></td>
                </tr>
                <tr>
                    <th scope="row" class="text-start">Maniabilité</th>
                    <td class="text-start"><?= $unKart->getManiabilite(); ?></td>
                </tr>
                <tr>
                    <th scope="row" class="text-start">Personnage associé : </th>
                    <td class="text-start"><?= $personnagesStr; ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
