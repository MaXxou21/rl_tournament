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
                <div class="container mx-auto max-w-5xl px-2 sm:px-6 lg:px-8">

                    <p class="uppercase font-bold leading-none">RL Winter Tournament</p>
                    <h1 class="text-5xl font-bold mb-5">Liste des matchs</h1>
                    <p class="mb-16">Vous trouverez ici, tous vos matchs durant le tournoi.</p>

                    <div class="px-4">
                        <?php // Connexion à la base de données
                        try {
                            $config = require __DIR__ . '/config/database.php';
                            $bdd = new PDO($config['dsn'], $config['user'], $config['password']);
                        } catch (PDOException $e) {
                            die('Erreur : ' . $e->getMessage());
                        }

                        // On récupère les teams
                        $sql = "SELECT id, team_name FROM teams";
                        $result = $bdd->query($sql);
                        $teams = $result->fetchAll(PDO::FETCH_ASSOC);

                        // Fonction pour générer les matchs pour une journée
                        function generateMatches($teams) {
                            $numTeams = count($teams);

                            // Vérifie si le nombre d'équipes est impair
                            if ($numTeams % 2 != 0) {
                                // Ajoute une équipe fictive (bye) pour rendre le nombre d'équipes pair
                                $teams[] = array('id' => 0, 'team_name' => 'Aucun match, il y ');
                                $numTeams++;
                            }

                            $midpoint = $numTeams / 2;
                            $schedule = array();

                            for ($round = 0; $round < $numTeams - 1; $round++) {
                                $matches = array();
                                for ($i = 0; $i < $midpoint; $i++) {
                                    $team1 = $teams[$i];
                                    $team2 = $teams[$numTeams - 1 - $i];
                                    
                                    // Vérifie si c'est un match fictif (bye)
                                    if ($team1['id'] == 0 || $team2['id'] == 0) {
                                        $matches[] = array('team1' => $team1, 'team2' => $team2, 'isBye' => true);
                                    } else {
                                        $matches[] = array('team1' => $team1, 'team2' => $team2, 'isBye' => false);
                                    }
                                }
                                $schedule[] = $matches;

                                // Effectue la rotation des équipes (sauf la première équipe)
                                $teams = array_merge(array($teams[0]), array_slice($teams, $midpoint, $midpoint), array_slice($teams, 1, $midpoint - 1));
                            }

                            return $schedule;
                        }

                        // Génère le calendrier des matchs
                        $matchSchedule = generateMatches($teams);

                        // Affiche les matchs pour chaque journée
                        foreach ($matchSchedule as $round => $matches) {
                            if ($round + 1 == 1) {
                                echo "<h2 class='text-3xl font-bold mb-4' id='team-$teamId'>" . ($round + 1) . "er Tour</h2>";
                            } else{
                                echo "<h2 class='text-3xl font-bold mb-4' id='team-$teamId'>" . ($round + 1) . "ème Tour</h2>";
                            }
                            
                            echo '<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 mb-10">';
                            foreach ($matches as $match) {
                                $team1Name = htmlspecialchars($match['team1']['team_name'], ENT_QUOTES);
                                $team2Name = htmlspecialchars($match['team2']['team_name'], ENT_QUOTES);
                                
                                if ($match['isBye']) {
                                    echo '<div class="bg-white overflow-hidden shadow rounded-lg px-4 py-4 sm:p-4 transition ease-out duration-400 hover:scale-105">';
                                        echo "$team1Name a une pause.\n";
                                    echo '</div>';
                                } else {
                                    echo '<div class="bg-white overflow-hidden shadow rounded-lg px-4 py-4 sm:p-4 transition ease-out duration-400 hover:scale-105">';
                                        echo "<p>$team1Name <b>VS</b> $team2Name</p>";
                                    echo '</div>';
                                }
                            }
                            echo '</div>';
                        }?>
                    </div>

                </div>
            </section>

            <section class="default-section" id="second-section">
                <div class="container mx-auto max-w-5xl px-2 sm:px-6 lg:px-8 text-center">
                    <h2 class="text-5xl font-bold mb-16">Trouver des adversaires</h2>
                    <div class="m-auto mb-5">
                        <label for="team-selected" class="font-bold">Sélectionnez votre équipe :</label>
                        <select class="w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6" id="team-selected">
                            <?php
                                foreach ($teams as $team) {
                                    $team_name = htmlspecialchars($team['team_name'], ENT_QUOTES);
                                    echo "<option value='$team_name'>$team_name</option>";
                                }
                            ?>
                        </select>
                    </div>
                    
                    <button class="btn btn-secondary mb-10" onclick="teamFinder" id="random-team-button">Rechercher</button>
                    <div class="flex hidden" id="team-container">
                        <div class="w-auto bg-white overflow-hidden shadow rounded-lg px-4 py-5 sm:p-6 m-auto">
                            <p>Votre adversaire sera l'équipe : <b id="insert-team"></b></p>
                        </div>
                    </div>
                </div>
            </section>

        </article>
        <?php include("./src/includes/footer.php"); ?>
        <script src="/src/js/includes.js"></script>
        <script src="/src/js/team_finder.js"></script>
    </body>
</html>