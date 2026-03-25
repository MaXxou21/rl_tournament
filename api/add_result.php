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

if(!empty($data->result)){
    $result = $data->result;

    $sql = "INSERT INTO results (result) VALUES ('$result')";
    $bdd->exec($sql);
    http_response_code(201);
    echo json_encode(array("message" => "result added"));
}else{
    http_response_code(400);
    echo json_encode(array("message" => "Data incomplete"));
}
?>