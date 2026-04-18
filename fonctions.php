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