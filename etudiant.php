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
function listerEtudiants() {
    $data = lireDonnees();
    $etudiants = $data['etudiants'];
    
    clearScreen();
    afficherTitre(" LISTE DES ÉTUDIANTS");
    
    if (count($etudiants) == 0) {
        echo "\n📭 Aucun étudiant inscrit.\n";
        return;
    }
    
    echo "\n";
    echo str_repeat("=", 85) . "\n";
    echo sprintf("%-5s | %-15s | %-15s | %-30s | %-15s", "ID", "NOM", "PRÉNOM", "EMAIL", "TÉLÉPHONE");
    echo "\n" . str_repeat("-", 85) . "\n";
    
    foreach ($etudiants as $e) {
        echo sprintf("%-5s | %-15s | %-15s | %-30s | %-15s", 
            $e['id'], 
            substr($e['nom'], 0, 15), 
            substr($e['prenom'], 0, 15), 
            substr($e['email'], 0, 30),
            substr($e['telephone'] ?? 'Non renseigné', 0, 15)
        );
        echo "\n";
    }
    echo str_repeat("=", 85) . "\n";
    echo "\n Total : " . count($etudiants) . " étudiant(s)\n";
}
// 2. Ajouter un étudiant
