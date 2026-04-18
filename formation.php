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
function listerFormations() {
    $data = lireDonnees();
    $formations = $data['formations'];
    
    clearScreen();
    afficherTitre(" LISTE DES FORMATIONS");
    
    if (count($formations) == 0) {
        echo "\n📭 Aucune formation disponible.\n";
        return;
    }
    
    echo "\n";
    echo str_repeat("=", 70) . "\n";
    echo sprintf("%-5s | %-30s | %-15s | %-10s", "ID", "TITRE", "DURÉE", "PLACES");
    echo "\n" . str_repeat("-", 70) . "\n";
    
    foreach ($formations as $f) {
        echo sprintf("%-5s | %-30s | %-15s | %-10s", 
            $f['id'], 
            substr($f['titre'], 0, 30), 
            $f['duree'], 
            $f['places']
        );
        echo "\n";
    }
    echo str_repeat("=", 70) . "\n";
    echo "\nTotal : " . count($formations) . " formation(s)\n";
}
function ajouterFormation() {
    clearScreen();
    afficherTitre("JOUTER UNE FORMATION");
    
    echo "\n Veuillez saisir les informations :\n";
    echo "----------------------------------------\n";
    
    echo "Titre : ";
    $titre = trim(fgets(STDIN));
    
    echo "Description : ";
    $description = trim(fgets(STDIN));
    
    echo "Durée (ex: 3 ans, 6 mois) : ";
    $duree = trim(fgets(STDIN));
    
    echo "Nombre de places : ";
    $places = trim(fgets(STDIN));
    
    if (empty($titre) || empty($description) || empty($duree) || empty($places)) {
        afficherErreur("Tous les champs sont obligatoires !");
        pause();
        return;
    }
    
    $data = lireDonnees();
    
    // Générer un nouvel ID
    $nouvelId = 1;
    if (count($data['formations']) > 0) {
        $dernierId = max(array_column($data['formations'], 'id'));
        $nouvelId = $dernierId + 1;
    }
    
    $nouvelleFormation = [
        'id' => $nouvelId,
        'titre' => $titre,
        'description' => $description,
        'duree' => $duree,
        'places' => $places,
        'date_creation' => date('Y-m-d H:i:s')
    ];
    
    $data['formations'][] = $nouvelleFormation;
    ecrireDonnees($data);
    
    afficherSucces("Formation '$titre' ajoutée avec succès ! (ID: $nouvelId)");
    pause();
}
function modifierFormation() {
    clearScreen();
    afficherTitre(" MODIFIER UNE FORMATION");
    
    // D'abord afficher la liste pour que l'utilisateur voie les ID
    listerFormations();
    
    echo "\n Entrez l'ID de la formation à modifier : ";
    $id = trim(fgets(STDIN));
    
    if (!is_numeric($id)) {
        afficherErreur("ID invalide !");
        pause();
        return;
    }
    
    $data = lireDonnees();
    $index = -1;
    
    foreach ($data['formations'] as $i => $f) {
        if ($f['id'] == $id) {
            $index = $i;
            break;
        }
    }
    
    if ($index == -1) {
        afficherErreur("Formation non trouvée !");
        pause();
        return;
    }
    
    $formation = $data['formations'][$index];
    
    echo "\nLaissez vide pour garder la valeur actuelle.\n";
    echo "----------------------------------------\n";
    
    echo "Titre actuel ({$formation['titre']}) : ";
    $titre = trim(fgets(STDIN));
    if (!empty($titre)) $formation['titre'] = $titre;
    
    echo "Description actuelle ({$formation['description']}) : ";
    $description = trim(fgets(STDIN));
    if (!empty($description)) $formation['description'] = $description;
    
    echo "Durée actuelle ({$formation['duree']}) : ";
    $duree = trim(fgets(STDIN));
    if (!empty($duree)) $formation['duree'] = $duree;
    
    echo "Places actuelles ({$formation['places']}) : ";
    $places = trim(fgets(STDIN));
    if (!empty($places)) $formation['places'] = $places;
    
    $formation['date_modification'] = date('Y-m-d H:i:s');
    $data['formations'][$index] = $formation;
    ecrireDonnees($data);
    
    afficherSucces("Formation modifiée avec succès !");
    pause();
}
function supprimerFormation() {
    clearScreen();
    afficherTitre(" SUPPRIMER UNE FORMATION");
    
    // D'abord afficher la liste pour que l'utilisateur voie les ID
    listerFormations();
    
    echo "\n Entrez l'ID de la formation à supprimer : ";
    $id = trim(fgets(STDIN));
    
    if (!is_numeric($id)) {
        afficherErreur("ID invalide !");
        pause();
        return;
    }
    
    $data = lireDonnees();
    $index = -1;
    $titre = "";
    
    foreach ($data['formations'] as $i => $f) {
        if ($f['id'] == $id) {
            $index = $i;
            $titre = $f['titre'];
            break;
        }
    }
    
    if ($index == -1) {
        afficherErreur("Formation non trouvée !");
        pause();
        return;
    }
    
    // Confirmation
    echo "\n Êtes-vous sûr de vouloir supprimer la formation '$titre' ?\n";
    echo "Tapez 'OUI' pour confirmer : ";
    $confirmation = trim(fgets(STDIN));
    
    if ($confirmation == 'OUI') {
        array_splice($data['formations'], $index, 1);
        ecrireDonnees($data);
        afficherSucces("Formation supprimée avec succès !");
    } else {
        afficherErreur("Suppression annulée.");
    }
    
    pause();
}
?>


