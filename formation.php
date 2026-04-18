<?php
require_once 'fonctions.php';

// Menu principal des formations
function menuFormations() {
    while (true) {
        clearScreen();
        afficherTitre("GESTION DES FORMATIONS");
        
        echo "\n";
        echo "1. Lister toutes les formations\n";
        echo "2.  Ajouter une formation\n";
        echo "3.  Modifier une formation\n";
        echo "4.  Supprimer une formation\n";
        echo "5.  Retour au menu principal\n";
        echo "\n Votre choix : ";
        
        $choix = trim(fgets(STDIN));
        
        switch ($choix) {
            case '1':
                 listerFormations();
                pause();
                break;
            case '2':
                ajouterFormation();
                break;
            case '3':
                modifierFormation();
                break;
            case '4':
                supprimerFormation();
                break;
            case '5':
                return;
            default:
                afficherErreur("Choix invalide !");
                pause();
        }
    }
}