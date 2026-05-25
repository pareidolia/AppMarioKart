<?php

if($_SESSION['logged_in'])
{
    $_SESSION['logged_in'] = false;
    header("Location: ./?action=defaut");
    echo "Déconnexion réussie !";
}
else
{
    echo "La déconnexion n'a pas pu aboutir !";
}