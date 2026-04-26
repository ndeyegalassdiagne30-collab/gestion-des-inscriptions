<?php
require_once "etudiant.php";

function menuPrincipal(){
    echo "\n1. Etudiants\n2. Formations\n3. Quitter\n";
}

function menuEtudiant(){
    while(true){
        echo "\n1. Ajouter\n2. Modifier\n3. Supprimer\n4. Lister\n5. Retour\n";

        $choix = readline("Choix : ");

        switch($choix){
            case 1:
                $e = saisieEtudiant();
                if($e) ajouterEtudiant($e);
                break;
            case 2:
                $id = readline("ID : ");
                modifierEtudiant($id);
                break;
            case 3:
                $id = readline("ID : ");
                deleteEtudiant($id);
                break;
            case 4:
                afficherEtudiants();
                break;
            case 5:
                return;
        }
    }
}