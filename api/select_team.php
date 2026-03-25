<?php
// get ID of the account to be edited
$id = isset($_GET['id']) ? $_GET['id'] : '';

// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Connect to database
$destinataire  =    'mysql:host=localhost;dbname=RL_Winter_Tournament;port=3306';
$utilisateur   =    '*****';
$motPasse      =    '***SUPPRIME***';
$bdd = new PDO($destinataire, $utilisateur, $motPasse);


if(!empty($id)){
    // results array
    $result_arr=array();
    // préparation de la requête
    $requete = $bdd->prepare("SELECT * FROM `teams` WHERE `id` = :id");
    // Exécution de la requête
    $requete->execute(array('id' => $id));

    // check if more than 0 record found
    if($requete->rowCount()>0){
        while ($row = $requete->fetch(PDO::FETCH_ASSOC)){
            extract($row);
            $team_item=array(
                "id" => $id,
                "team_name" => $team_name,
                "player_1" => $player_1,
                "player_2" => $player_2
            );
            array_push($result_arr, $team_item);
        }
        // set response code - 200 OK
        http_response_code(200);
    }else{
        // set response code - 404 Not found
        http_response_code(404);
        // tell the user no formulas found
        $result_arr="No teams found.";
    }
} else {
    // results array
    $result_arr=array();
    // préparation de la requête
    $requete = $bdd->prepare("SELECT * FROM `teams`");
    // Exécution de la requête
    $requete->execute();

    // check if more than 0 record found
    if($requete->rowCount()>0){
        // formulas array
        $result_arr=array();
        while ($row = $requete->fetch(PDO::FETCH_ASSOC)){
            extract($row);
            $team_item=array(
                "id" => $id,
                "team_name" => $team_name,
                "player_1" => $player_1,
                "player_2" => $player_2
            );
            array_push($result_arr, $team_item);
        }
        // set response code - 200 OK
        http_response_code(200);
    }else{
        // set response code - 404 Not found
        http_response_code(404);
        // tell the user no formulas found
        $result_arr="No teams found.";
    }
}

// show formulas data in json format
echo json_encode($result_arr);