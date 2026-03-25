<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
        <meta name="description" content="RL Winter Tournament organisation">
        <link rel="icon" type="image/png" sizes="64x64" href="/src/img/favicon.png">
        <title>RL Winter Tournament</title>
        <link href="/dist/style.css" rel="stylesheet">
        <link href="/src/css/includes.css" rel="stylesheet">
    </head>
    <body>
        <?php include("./src/includes/menu.php"); ?> 
        <article>
            <section class="default-section min-h-screen">
                <div class="container mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
                    <p class="uppercase font-bold leading-none">RL Winter Tournament</p>
                    <h1 class="text-5xl font-bold mb-5">Liste des équipes !</h1>
                    <p class="mb-10">Vous trouverez ici en direct, toutes les équipes inscrites au tournoi.</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">

                        <?php // On se connecte à la BDD
                            $destinataire  =    'mysql:host=localhost;dbname=RL_Winter_Tournament;port=3306'; 
                            $utilisateur   =    '*****';
                            $motPasse      =    '***SUPPRIME***'; 
                            $bdd = new PDO($destinataire, $utilisateur, $motPasse);

                            $sql = "SELECT * FROM teams";
                            $result = $bdd->query($sql);
                            $teams = $result->fetchAll(PDO::FETCH_ASSOC);
                            foreach($teams as $team){
                                $date = date("d/m/Y", strtotime($team['timestamp']));
                                echo '<div class="bg-white overflow-hidden shadow rounded-lg px-4 py-5 sm:p-6 transition ease-out duration-400 hover:scale-105">
                                        <div class="flex justify-between">
                                            <h2 class="text-lg leading-6 font-medium text-gray-900">'.$team['team_name'].'</h2>
                                            <p class="max-w-xl text-sm text-gray-500">'.$date.'</p>
                                        </div>
                                        <div class="flex">
                                            <p class="text-gray-500 mr-2">'.$team['player_1'].'</p>
                                            <p class="text-gray-500">'.$team['player_2'].'</p>
                                        </div>
                                    </div>';
                            }
                        ?>
                        
                    </div>
                    

                </div>
            </section>
        </article>
        <?php include("./src/includes/footer.php"); ?>
        <script src="/src/js/includes.js"></script>
    </body>
</html>
