<?php

define('DATA_FILE', 'data.json');

function initData() {
    if (!file_exists(DATA_FILE)) {
        $data = [
            'formations' => [],
            'etudiants' => []
        ];
        file_put_contents(DATA_FILE, json_encode($data, JSON_PRETTY_PRINT));
    }
}
function lireDonnees() {
    initData();
    $contenu = file_get_contents(DATA_FILE);
    return json_decode($contenu, true);
}

function ecrireDonnees($data) {
    file_put_contents(DATA_FILE, json_encode($data, JSON_PRETTY_PRINT));
}

function clearScreen() {
    echo "\033[2J\033[0;0H";
}

function pause() {
    echo "\nAppuyez sur Entrée pour continuer...";
    trim(fgets(STDIN));
}
function afficherTitre($titre) {
    echo "\n========================================\n";
    echo "  $titre\n";
    echo "========================================\n";
}

function afficherErreur($message) {
    echo "\n $message\n";
}

function afficherSucces($message) {
    echo "\n $message\n";
}
?>