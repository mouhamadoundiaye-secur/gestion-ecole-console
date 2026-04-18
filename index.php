<?php
require_once 'fonctions.php';
require_once 'formation.php';
require_once 'etudiant.php';

while (true) {
    clearScreen();
    afficherTitre(" GESTION ÉCOLE");
    
    echo "\n";
    echo "1. Gérer les formations\n";
    echo "2. Gérer les étudiants\n";
    echo "3. Quitter\n";
    echo "\n Votre choix : ";
    
    $choix = trim(fgets(STDIN));
    
    switch ($choix) {
        case '1':
            menuFormations();
            break;
        case '2':
            menuEtudiants();
            break;
        case '3':
            echo "\n Au revoir !\n";
            exit(0);
        default:
            echo "\n Choix invalide !\n";
            pause();
    }
}
?>