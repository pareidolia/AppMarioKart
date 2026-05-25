<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <!-- Lien vers l'URL Bootstrap -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
        <link rel="stylesheet" href="main.css">        
        <title></title>
    </head>
    <body>
        <nav class="navbar navbar-dark bg-dark">
            <a class="navbar-brand" href="./?action=defaut">Accueil</a>
            
            <img src="images/arrivee.png" alt="Mario Kart">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExample01" aria-controls="navbarsExample01" aria-expanded="true" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarsExample01">
              <ul class="navbar-nav mr-auto">
                
              <?php

              if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'])
              {
                $session = implode(" ", $_SESSION);
                $admin = explode(" ", $session);
                
                echo '<li class="nav-item">
                  <a class="nav-link" href="./?action=listePersonnage_personnage&page=1">Liste des personnages</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="./?action=listeObjet_objet&page=1">Liste des objets</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="./?action=listeKart_kart&page=1">Liste des karts</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="./?action=listeCup_cup&page=1">Liste des circuits par coupe</a>
                </li>
                  <a class="nav-link" href="./?action=deconnecter_auth">Se Deconnecter</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="./?action=supprimer_auth">Supprimer un compte</a>
                </li>';
                if($admin[0] === "n7")
                {
                  echo '<li class="nav-item">
                    <a class="nav-link" href="./?action=crud_crud">CRUD</a>
                  </li>';
                }
                
              }
              else
              {
                echo '<li class="nav-item">
                  <a class="nav-link" href="./?action=inscrire_auth">S\'inscrire</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="./?action=connecter_auth">Se Connecter</a>
                </li>';
              }?>
                
              </ul>
              
            </div>
          </nav>
    
        <div class="container-fluid">