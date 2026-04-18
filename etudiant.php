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
function modifierEtudiant() {
    clearScreen();
    afficherTitre(" MODIFIER UN ÉTUDIANT");
    
    // D'abord afficher la liste pour que l'utilisateur voie les ID
    listerEtudiants();
    
    echo "\nEntrez l'ID de l'étudiant à modifier : ";
    $id = trim(fgets(STDIN));
    
    if (!is_numeric($id)) {
        afficherErreur("ID invalide !");
        pause();
        return;
    }
    
    $data = lireDonnees();
    $index = -1;
    
    foreach ($data['etudiants'] as $i => $e) {
        if ($e['id'] == $id) {
            $index = $i;
            break;
        }
    }
    
    if ($index == -1) {
        afficherErreur("Étudiant non trouvé !");
        pause();
        return;
    }
    
    $etudiant = $data['etudiants'][$index];
    
    echo "\nLaissez vide pour garder la valeur actuelle.\n";
    echo "----------------------------------------\n";
    
    echo "Nom actuel ({$etudiant['nom']}) : ";
    $nom = trim(fgets(STDIN));
    if (!empty($nom)) $etudiant['nom'] = $nom;
    
    echo "Prénom actuel ({$etudiant['prenom']}) : ";
    $prenom = trim(fgets(STDIN));
    if (!empty($prenom)) $etudiant['prenom'] = $prenom;
    
    echo "Email actuel ({$etudiant['email']}) : ";
    $email = trim(fgets(STDIN));
    if (!empty($email)) {
        foreach ($data['etudiants'] as $i => $e) {
            if ($e['email'] == $email && $i != $index) {
                afficherErreur("Cet email est déjà utilisé par un autre étudiant !");
                pause();
                return;
            }
        }
        $etudiant['email'] = $email;
    }
    
    // echo "Téléphone actuel ({$etudiant['telephone'] ?? 'Non renseigné'}) : ";
    // $telephone = trim(fgets(STDIN));
    // if (!empty($telephone)) $etudiant['telephone'] = $telephone;
    
    $etudiant['date_modification'] = date('Y-m-d H:i:s');
    $data['etudiants'][$index] = $etudiant;
    ecrireDonnees($data);
    
    afficherSucces("Étudiant modifié avec succès !");
    pause();
}
function supprimerEtudiant() {
    clearScreen();
    afficherTitre(" SUPPRIMER UN ÉTUDIANT");
    
    // D'abord afficher la liste pour que l'utilisateur voie les ID
    listerEtudiants();
    
    echo "\n Entrez l'ID de l'étudiant à supprimer : ";
    $id = trim(fgets(STDIN));
    
    if (!is_numeric($id)) {
        afficherErreur("ID invalide !");
        pause();
        return;
    }
    
    $data = lireDonnees();
    $index = -1;
    $nom = "";
    $prenom = "";
    
    foreach ($data['etudiants'] as $i => $e) {
        if ($e['id'] == $id) {
            $index = $i;
            $nom = $e['nom'];
            $prenom = $e['prenom'];
            break;
        }
    }
    
    if ($index == -1) {
        afficherErreur("Étudiant non trouvé !");
        pause();
        return;
    }
    
    echo "\n Êtes-vous sûr de vouloir supprimer l'étudiant '$prenom $nom' ?\n";
    echo "Tapez 'OUI' pour confirmer : ";
    $confirmation = trim(fgets(STDIN));
    
    if ($confirmation == 'OUI') {
        array_splice($data['etudiants'], $index, 1);
        ecrireDonnees($data);
        afficherSucces("Étudiant supprimé avec succès !");
    } else {
        afficherErreur("Suppression annulée.");
    }
    
    pause();
}
?>