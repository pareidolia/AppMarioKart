<div class="container">
    <h1 class="text-center"><?= $unCircuit->getNom(); ?></h1>
    <br/>

    <div id="principalDetail" style="text-align: center">
        <img src="images/assets/races/<?= $unCircuit->getImageUrl() ?>" alt="Photo du circuit"/>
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
                    <th scope="row" class="text-start">Difficulte</th>
                    <td class="text-start"><?= $unCircuit->getDifficulte(); ?></td>
                </tr>
                <tr>
                    <th scope="row" class="text-start">Longueur</th>
                    <td class="text-start"><?= $unCircuit->getLongueur(); ?> mètres</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
