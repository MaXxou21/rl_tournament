<?php 
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");

// Connect to database
$destinataire  =    'mysql:host=localhost;dbname=RL_Winter_Tournament;port=3306'; 
$utilisateur   =    '*****';
$motPasse      =    '***SUPPRIME***'; 
$bdd = new PDO($destinataire, $utilisateur, $motPasse);

// get posted data
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->team_name)){
    $team_name = $data->team_name;
    $query = "DELETE FROM teams WHERE team_name = '$team_name'";
    $stmt = $bdd->prepare($query);
    $stmt->execute();
    $num = $stmt->rowCount();
    if($num > 0){
        http_response_code(200);
        echo json_encode(array("message" => "Team deleted"));
    } else {
        http_response_code(404);
        echo json_encode(array("message" => "Team not found."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Unable to delete team. Data is incomplete."));
}