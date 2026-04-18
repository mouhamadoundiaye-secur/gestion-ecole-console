<?php

require_once 'fonctions.php';

// Menu principal des étudiants
function menuEtudiants() {
    while (true) {
        clearScreen();
        afficherTitre(" GESTION DES ÉTUDIANTS");
        
        echo "\n";
        echo "1.  Lister tous les étudiants\n";
        echo "2. Ajouter un étudiant\n";
        echo "3.  Modifier un étudiant\n";
        echo "4. Supprimer un étudiant\n";
        echo "5.  Retour au menu principal\n";
        echo "\n Votre choix : ";
        
        $choix = trim(fgets(STDIN));
        
        switch ($choix) {
            case '1':
                 listerEtudiants();
                 pause();
                break;
            case '2':
                ajouterEtudiant();
                break;
            case '3':
                modifierEtudiant();
                break;
            case '4':
                supprimerEtudiant();
                break;
            case '5':
                return;
            default:
                afficherErreur("Choix invalide !");
                pause();
        }
    }
}
// 

