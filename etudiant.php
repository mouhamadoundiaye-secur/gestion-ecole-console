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
function ajouterEtudiant() {
    clearScreen();
    afficherTitre(" AJOUTER UN ÉTUDIANT");
    
    echo "\n Veuillez saisir les informations :\n";
    echo "----------------------------------------\n";
    
    echo "Nom : ";
    $nom = trim(fgets(STDIN));
    
    echo "Prénom : ";
    $prenom = trim(fgets(STDIN));
    
    echo "Email : ";
    $email = trim(fgets(STDIN));
    
    echo "Téléphone : ";
    $telephone = trim(fgets(STDIN));
    
    if (empty($nom) || empty($prenom) || empty($email)) {
        afficherErreur("Nom, prénom et email sont obligatoires !");
        pause();
        return;
    }
    
    $data = lireDonnees();
    
    // Vérifier si l'email existe déjà
    foreach ($data['etudiants'] as $e) {
        if ($e['email'] == $email) {
            afficherErreur("Cet email est déjà utilisé !");
            pause();
            return;
        }
    }
    
    // Générer un nouvel ID
    $nouvelId = 1;
    if (count($data['etudiants']) > 0) {
        $dernierId = max(array_column($data['etudiants'], 'id'));
        $nouvelId = $dernierId + 1;
    }
    
    $nouvelEtudiant = [
        'id' => $nouvelId,
        'nom' => $nom,
        'prenom' => $prenom,
        'email' => $email,
        'telephone' => $telephone,
        'date_inscription' => date('Y-m-d H:i:s')
    ];
    
    $data['etudiants'][] = $nouvelEtudiant;
    ecrireDonnees($data);
    
    afficherSucces("Étudiant $prenom $nom ajouté avec succès ! (ID: $nouvelId)");
    pause();
}
