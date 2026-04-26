<?php
require_once "json.php";

function getAllEtudiants(){
    $data = arrayToJson();
    return $data['etudiants'] ?? [];
}

function getEtudiantById($id){
    $data = arrayToJson();
    foreach($data['etudiants'] as $etudiant){
        if($etudiant['id'] == $id){
            return $etudiant;
        }
    }
    return null;
}

function validerEmail($email){
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function uniciteEmail($email){
    $etudiants = getAllEtudiants();
    foreach($etudiants as $etudiant){
        if($etudiant['email'] == $email){
            return false;
        }
    }
    return true;
}

function saisieEtudiant(){
    $nom = readline("Nom : ");
    $prenom = readline("Prenom : ");
    $email = readline("Email : ");

    if(empty($nom) || empty($prenom)){
        echo "Nom et prénom obligatoires\n";
        return null;
    }

    if(!validerEmail($email)){
        echo "Email invalide\n";
        return null;
    }

    if(!uniciteEmail($email)){
        echo "Email déjà utilisé\n";
        return null;
    }

    $id = count(getAllEtudiants()) + 1;

    return [
        'id' => $id,
        'nom' => $nom,
        'prenom' => $prenom,
        'email' => $email
    ];
}

function ajouterEtudiant($etudiant){
    $data = arrayToJson();
    $data['etudiants'][] = $etudiant;
    jsonToArray($data);
    echo "Étudiant ajouté avec succès\n";
}

function modifierEtudiant($id){
    $data = arrayToJson();

    foreach($data['etudiants'] as $key => $etudiant){
        if($etudiant['id'] == $id){

            $nom = readline("Nom ({$etudiant['nom']}) : ");
            $prenom = readline("Prenom ({$etudiant['prenom']}) : ");
            $email = readline("Email ({$etudiant['email']}) : ");

            $data['etudiants'][$key] = [
                'id' => $id,
                'nom' => !empty($nom) ? $nom : $etudiant['nom'],
                'prenom' => !empty($prenom) ? $prenom : $etudiant['prenom'],
                'email' => !empty($email) ? $email : $etudiant['email']
            ];

            jsonToArray($data);
            echo "Étudiant modifié\n";
            return;
        }
    }

    echo "Étudiant introuvable\n";
}

function deleteEtudiant($id){
    $data = arrayToJson();

    foreach($data['etudiants'] as $key => $etudiant){
        if($etudiant['id'] == $id){

            $confirmation = readline("Confirmer suppression (o/N) : ");
            if(strtolower($confirmation) != 'o'){
                echo "Annulé\n";
                return;
            }

            unset($data['etudiants'][$key]);
            $data['etudiants'] = array_values($data['etudiants']);

            jsonToArray($data);
            echo "Supprimé\n";
            return;
        }
    }

    echo "Étudiant non trouvé\n";
}

function afficherEtudiants(){
    $etudiants = getAllEtudiants();

    foreach($etudiants as $e){
        echo "------------------\n";
        echo "ID: {$e['id']}\n";
        echo "Nom: {$e['nom']}\n";
        echo "Prenom: {$e['prenom']}\n";
        echo "Email: {$e['email']}\n";
    }
}