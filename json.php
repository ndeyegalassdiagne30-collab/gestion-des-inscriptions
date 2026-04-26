<?php

function arrayToJson(){
    $json = file_get_contents('data.json');
    return json_decode($json, true);
}

function jsonToArray($data){
    file_put_contents('data.json', json_encode($data, JSON_PRETTY_PRINT));
}