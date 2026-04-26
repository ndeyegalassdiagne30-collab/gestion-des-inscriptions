<?php
require_once "json.php";

function getAllFormations(){
    $data = arrayToJson();
    return $data['formations'] ?? [];
}

function getFormationById($id){
    $data = arrayToJson();
    foreach($data['formations'] as $formation){
        if($formation['id'] == $id){
            return $formation;
        }
    }
    return null;
}

function saisieFormation(){
    $titre = readline("Titre : ");
    $description = readline("Description : ");

    if(empty($titre)){
        echo "Titre obligatoire\n";
        return null;
    }

    $id = count(getAllFormations()) + 1;

    return [
        'id' => $id,
        'titre' => $titre,
        'description' => $description
    ];
}

function ajouterFormation($formation){
    $data = arrayToJson();
    $data['formations'][] = $formation;
    jsonToArray($data);
    echo "Formation ajoutée\n";
}

function modifierFormation($id){
    $data = arrayToJson();

    foreach($data['formations'] as $key => $formation){
        if($formation['id'] == $id){

            $titre = readline("Titre ({$formation['titre']}) : ");
            $description = readline("Description ({$formation['description']}) : ");

            $data['formations'][$key] = [
                'id' => $id,
                'titre' => !empty($titre) ? $titre : $formation['titre'],
                'description' => !empty($description) ? $description : $formation['description']
            ];

            jsonToArray($data);
            echo "Formation modifiée\n";
            return;
        }
    }

    echo "Formation introuvable\n";
}

function deleteFormation($id){
    $data = arrayToJson();

    foreach($data['formations'] as $key => $formation){
        if($formation['id'] == $id){

            $confirmation = readline("Confirmer suppression (o/N) : ");
            if(strtolower($confirmation) != 'o'){
                echo "Annulé\n";
                return;
            }

            unset($data['formations'][$key]);
            $data['formations'] = array_values($data['formations']);

            jsonToArray($data);
            echo "Formation supprimée\n";
            return;
        }
    }

    echo "Formation non trouvée\n";
}

function afficherFormations(){
    $formations = getAllFormations();

    foreach($formations as $f){
        echo "------------------\n";
        echo "ID: {$f['id']}\n";
        echo "Titre: {$f['titre']}\n";
        echo "Description: {$f['description']}\n";
    }
}