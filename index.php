<?php

require_once "json.php";
require_once "etudiant.php";
require_once "menu.php";

if(!file_exists('data.json')){
    $initData = ['etudiants' => [], 'formations' => []];
    file_put_contents('data.json', json_encode($initData, JSON_PRETTY_PRINT));
}

do{
    menuPrincipal();
    $choix = readline("Choix : ");

    switch($choix){
        case 1:
            menuEtudiant();
            break;
        case 2:
            menuFormation();
            break;
        case 3:
            exit;
    }
} while(true);