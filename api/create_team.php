<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

// Connect to database
$destinataire  =    'mysql:host=localhost;dbname=RL_Winter_Tournament;port=3306'; 
$utilisateur   =    '*****';
$motPasse      =    '***SUPPRIME***'; 
$bdd = new PDO($destinataire, $utilisateur, $motPasse);

// get posted data
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->team_name) && !empty($data->player_1) && !empty($data->player_2)){
    $team_name = $data->team_name;
    $player_1 = $data->player_1;
    $player_2 = $data->player_2;

    $sql = "INSERT INTO teams (team_name, player_1, player_2) VALUES ('$team_name', '$player_1', '$player_2')";
    $bdd->exec($sql);
    http_response_code(201);
    echo json_encode(array("message" => "Team created"));
}else{
    http_response_code(400);
    echo json_encode(array("message" => "Data incomplete"));
}
?>